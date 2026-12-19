<?php
/**
 * 気圧変動予測ページ（page-kiatu.php）のための仕組み
 *
 * OpenWeatherMap の API キーをブラウザに渡さないように、
 * サーバーがかわりに天気データを取ってきて、必要な数字だけを返す。
 *
 * - キーは テーマ直下の kiatu-config.php（Git管理外・ブラウザから開けない）に置く
 * - 同じ人（IPアドレス）からの呼び出し回数を制限する（キーの使い切りを防ぐ）
 * - 同じ都市の結果は30分覚えておき、外のサービスへの問い合わせを減らす
 * - 外のサービスのエラー内容やアドレス（キー入り）は、画面に出さない
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // 直接アクセス禁止
}

/**
 * kiatu-config.php から API キーを読む。無ければ空文字。
 *
 * @return string
 */
function oursle_kiatu_api_key() {
	static $key = null;
	if ( null !== $key ) {
		return $key;
	}
	$file   = get_template_directory() . '/kiatu-config.php';
	$config = is_readable( $file ) ? (array) require $file : array();
	$key    = isset( $config['OWM_API_KEY'] ) && is_string( $config['OWM_API_KEY'] ) ? $config['OWM_API_KEY'] : '';
	return $key;
}

/**
 * 都市名として受け付ける文字か確かめる（文字・数字・空白・一部の記号、40文字まで）。
 *
 * @param mixed $value 入力。
 * @return bool
 */
function oursle_kiatu_validate_city( $value ) {
	if ( ! is_string( $value ) ) {
		return false;
	}
	$value = trim( $value );
	if ( '' === $value || mb_strlen( $value ) > 40 ) {
		return false;
	}
	return (bool) preg_match( '/^[\p{L}\p{M}\p{N} ,.\'\-ー・]+$/u', $value );
}

/**
 * REST API のルートを登録する：/wp-json/oursle/v1/pressure?city=大阪
 */
function oursle_kiatu_register_route() {
	register_rest_route(
		'oursle/v1',
		'/pressure',
		array(
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => 'oursle_kiatu_rest_pressure',
			'permission_callback' => '__return_true', // だれでも使えるページなので公開。かわりに回数を制限する
			'args'                => array(
				'city' => array(
					'required'          => true,
					'type'              => 'string',
					'validate_callback' => 'oursle_kiatu_validate_city',
					'sanitize_callback' => static function ( $value ) {
						return trim( sanitize_text_field( $value ) );
					},
				),
			),
		)
	);
}
add_action( 'rest_api_init', 'oursle_kiatu_register_route' );

/**
 * 外のサービスから JSON を取ってくる。失敗したら null。
 *
 * @param string $url 取得先。
 * @return array|null
 */
function oursle_kiatu_get_json( $url ) {
	$res = wp_safe_remote_get(
		$url,
		array(
			'timeout'     => 8,
			'redirection' => 0,
		)
	);
	if ( is_wp_error( $res ) || 200 !== (int) wp_remote_retrieve_response_code( $res ) ) {
		return null;
	}
	$data = json_decode( wp_remote_retrieve_body( $res ), true );
	return is_array( $data ) ? $data : null;
}

/**
 * 気圧データを返す。
 *
 * @param WP_REST_Request $request リクエスト。
 * @return WP_REST_Response|WP_Error
 */
function oursle_kiatu_rest_pressure( WP_REST_Request $request ) {
	// 同じ人から10分に30回まで
	if ( oursle_rate_limited( 'kiatu', 30, 10 * MINUTE_IN_SECONDS ) ) {
		return new WP_Error( 'oursle_kiatu_busy', '短い時間にたくさん調べられました。少し時間をおいてから試してください。', array( 'status' => 429 ) );
	}

	$city      = $request->get_param( 'city' );
	$cache_key = 'oursle_kiatu_' . md5( mb_strtolower( $city ) );
	$cached    = get_transient( $cache_key );
	if ( is_array( $cached ) ) {
		return rest_ensure_response( $cached );
	}

	$key = oursle_kiatu_api_key();
	if ( '' === $key ) {
		return new WP_Error( 'oursle_kiatu_unavailable', '今は気圧データを取得できません。', array( 'status' => 503 ) );
	}

	// 都市名 → 緯度・経度
	$geo = oursle_kiatu_get_json(
		add_query_arg(
			array(
				'q'     => rawurlencode( $city ),
				'limit' => 1,
				'appid' => $key,
			),
			'https://api.openweathermap.org/geo/1.0/direct'
		)
	);
	if ( null === $geo ) {
		return new WP_Error( 'oursle_kiatu_upstream', '今は気圧データを取得できません。時間をおいて試してください。', array( 'status' => 502 ) );
	}
	if ( ! isset( $geo[0]['lat'], $geo[0]['lon'] ) ) {
		return new WP_Error( 'oursle_kiatu_not_found', '都市が見つかりませんでした。別の都市名を試してください。', array( 'status' => 404 ) );
	}
	$lat  = (float) $geo[0]['lat'];
	$lon  = (float) $geo[0]['lon'];
	$name = ! empty( $geo[0]['local_names']['ja'] ) ? $geo[0]['local_names']['ja'] : ( isset( $geo[0]['name'] ) ? $geo[0]['name'] : $city );

	// 5日間の予報
	$fc = oursle_kiatu_get_json(
		add_query_arg(
			array(
				'lat'   => $lat,
				'lon'   => $lon,
				'appid' => $key,
				'units' => 'metric',
				'lang'  => 'ja',
			),
			'https://api.openweathermap.org/data/2.5/forecast'
		)
	);
	if ( null === $fc || empty( $fc['list'] ) || ! is_array( $fc['list'] ) ) {
		return new WP_Error( 'oursle_kiatu_upstream', '今は気圧データを取得できません。時間をおいて試してください。', array( 'status' => 502 ) );
	}

	// 必要な数字だけを、形を確かめてから返す
	$points = array();
	foreach ( array_slice( $fc['list'], 0, 40 ) as $item ) {
		if ( ! isset( $item['dt'], $item['main']['pressure'] ) ) {
			continue;
		}
		$points[] = array(
			'dt'       => (int) $item['dt'],
			'pressure' => (float) $item['main']['pressure'],
			'temp'     => isset( $item['main']['temp'] ) ? (float) $item['main']['temp'] : null,
			'humidity' => isset( $item['main']['humidity'] ) ? (int) $item['main']['humidity'] : null,
			'weather'  => isset( $item['weather'][0]['description'] ) ? mb_substr( sanitize_text_field( $item['weather'][0]['description'] ), 0, 40 ) : '',
		);
	}
	if ( ! $points ) {
		return new WP_Error( 'oursle_kiatu_upstream', '今は気圧データを取得できません。時間をおいて試してください。', array( 'status' => 502 ) );
	}

	$result = array(
		'name'   => mb_substr( sanitize_text_field( $name ), 0, 60 ),
		'points' => $points,
	);
	set_transient( $cache_key, $result, 30 * MINUTE_IN_SECONDS );
	return rest_ensure_response( $result );
}
