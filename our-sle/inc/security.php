<?php
/**
 * セキュリティ強化
 *
 * functions.php から読み込む。ここでまとめて行うこと：
 *  1. 外部から読み込むファイル（Font Awesome / Chart.js）の指紋確認（SRI）
 *  2. セキュリティ用のHTTPヘッダー（CSP・HSTS など）
 *  3. XML-RPC（古い外部連携の窓口。総当たり攻撃に使われやすい）を止める
 *  4. ログイン名を外から調べられないようにする（REST API・投稿者ページ・oEmbed・サイトマップ）
 *  5. WordPress のバージョン表示や、使っていない古い仕組みの出力を消す
 *  6. お問い合わせフォームの連続送信の制限
 *
 * @package oursle
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // 直接アクセス禁止
}

/* -------------------------------------------------------------------------
 * 1. 外部ファイルの指紋（SRI）
 *    CDN 側でファイルが書き換えられても、ブラウザが読み込みを拒否する。
 *    バージョンを上げるときは、配布元が公表している値に書き換えること。
 * ---------------------------------------------------------------------- */

/**
 * 外部ファイルのハンドル名 => integrity の値。
 *
 * @return array
 */
function oursle_sri_hashes() {
	return array(
		// https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css
		'font-awesome' => 'sha384-/o6I2CkkWC//PSjvWC/eYN7l3xM3tJm8ZzVkCOfp//W05QcE3mlGskpoHB6XqI+B',
		// https://cdn.jsdelivr.net/npm/chart.js@3.0.0/dist/chart.min.js
		'chartjs'      => 'sha384-NrTx3UpB/Lun6R+okoctOeSXZ6oG2Zhg7qAoA+U30iygtuKUWIT/Ru6sbLN18HRi',
	);
}

/**
 * <link> / <script> タグに integrity と crossorigin を付ける。
 *
 * @param string $tag    出力されるタグ。
 * @param string $handle 登録時のハンドル名。
 * @return string
 */
function oursle_add_sri( $tag, $handle ) {
	$hashes = oursle_sri_hashes();
	if ( empty( $hashes[ $handle ] ) || false !== strpos( $tag, 'integrity=' ) ) {
		return $tag;
	}
	$attr = ' integrity="' . esc_attr( $hashes[ $handle ] ) . '" crossorigin="anonymous"';
	return preg_replace( '/<(link|script)\b/', '<$1' . $attr, $tag, 1 );
}
add_filter( 'style_loader_tag', 'oursle_add_sri', 10, 2 );
add_filter( 'script_loader_tag', 'oursle_add_sri', 10, 2 );

/* -------------------------------------------------------------------------
 * 2. セキュリティ用のHTTPヘッダー
 * ---------------------------------------------------------------------- */

/**
 * CSP（このページで読み込んでよい場所のリスト）を返す。
 * ここに無い場所のプログラムは、ブラウザが実行しない。
 * 外部のサービスを増やすときは、ここにも追加すること。
 *
 * @return string
 */
function oursle_csp() {
	$policy = array(
		'default-src'     => "'self'",
		// sha256-… … コメント欄のスパム対策プラグイン Akismet がページ内に書き出す2つのプログラム。
		//            中身がこの指紋と完全に一致するときだけ動かせる。Akismet の更新で中身が
		//            変わると止まるので、更新後はブログ記事のコメント欄を確認すること。
		'script-src'      => "'self' https://www.google.com/recaptcha/ https://www.gstatic.com/recaptcha/ https://cdn.jsdelivr.net/npm/chart.js@3.0.0/dist/chart.min.js 'sha256-tTDHel5JBjUAqCdz5EC4kcwGebIOmBZYVD8QCRiUt6I=' 'sha256-4kbXyXr12LTEX27igdbqYtj5tk6VXQZGq7izR0NEap4='",
		// style 属性を多く使っているため 'unsafe-inline' は残す（スクリプトと違い、危険は小さい）
		'style-src'       => "'self' 'unsafe-inline' https://cdnjs.cloudflare.com/ajax/libs/font-awesome/",
		'font-src'        => "'self' data: https://cdnjs.cloudflare.com/ajax/libs/font-awesome/",
		'img-src'         => "'self' data: https:",
		'connect-src'     => "'self' https://www.google.com/recaptcha/",
		'frame-src'       => 'https://www.google.com/recaptcha/ https://recaptcha.google.com/recaptcha/',
		'object-src'      => "'none'",
		'base-uri'        => "'self'",
		'form-action'     => "'self'",
		'frame-ancestors' => "'self'",
	);

	$parts = array();
	foreach ( $policy as $name => $value ) {
		$parts[] = $name . ' ' . $value;
	}
	if ( is_ssl() ) {
		$parts[] = 'upgrade-insecure-requests';
	}
	return implode( '; ', $parts );
}

/**
 * 表側のページにセキュリティ用のヘッダーを付ける。
 * （管理画面とログイン画面は WordPress 自身が必要なヘッダーを付ける）
 */
function oursle_security_headers() {
	if ( is_admin() || headers_sent() ) {
		return;
	}
	// ファイルの種類をブラウザに推測させない
	header( 'X-Content-Type-Options: nosniff' );
	// 他のサイトの枠（iframe）の中に、このサイトを表示させない（なりすまし対策）
	header( 'X-Frame-Options: SAMEORIGIN' );
	// 外部サイトへ移動するとき、どのページから来たかの詳細を渡さない
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	// カメラ・マイク・位置情報などは使わないので、すべて禁止
	header( 'Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=(), usb=(), browsing-topics=()' );
	// 別のタブ・ウィンドウから、このページを操作させない
	header( 'Cross-Origin-Opener-Policy: same-origin' );

	if ( is_ssl() ) {
		// 一度来たブラウザには、1年間かならず https で接続させる
		header( 'Strict-Transport-Security: max-age=31536000' );
	}

	// ログイン中（管理者が表側を見るとき）は管理バーが動くよう CSP を付けない
	if ( ! is_user_logged_in() ) {
		header( 'Content-Security-Policy: ' . oursle_csp() );
	}
}
add_action( 'send_headers', 'oursle_security_headers' );

/* -------------------------------------------------------------------------
 * 3. XML-RPC を止める
 *    今は使われていない古い外部連携の窓口。パスワードの総当たりに悪用されやすい。
 * ---------------------------------------------------------------------- */
add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter( 'xmlrpc_methods', '__return_empty_array' );
add_filter( 'pings_open', '__return_false' );

/**
 * xmlrpc.php へのアクセスそのものを断る（中身の処理まで進ませない）。
 */
function oursle_block_xmlrpc_request() {
	if ( defined( 'XMLRPC_REQUEST' ) && XMLRPC_REQUEST ) {
		status_header( 403 );
		nocache_headers();
		exit;
	}
}
add_action( 'init', 'oursle_block_xmlrpc_request', 0 );

/**
 * ヘッダーから XML-RPC の場所（X-Pingback）を消す。
 *
 * @param array $headers
 * @return array
 */
function oursle_remove_pingback_header( $headers ) {
	unset( $headers['X-Pingback'] );
	return $headers;
}
add_filter( 'wp_headers', 'oursle_remove_pingback_header' );

/* -------------------------------------------------------------------------
 * 4. ログイン名を外から調べられないようにする
 *    ログイン名がわかると、パスワードの総当たり攻撃がしやすくなるため。
 * ---------------------------------------------------------------------- */

/**
 * ログインしていない人には、REST API のユーザー一覧を見せない。
 *
 * @param array $endpoints
 * @return array
 */
function oursle_hide_user_endpoints( $endpoints ) {
	if ( is_user_logged_in() ) {
		return $endpoints;
	}
	foreach ( array_keys( $endpoints ) as $route ) {
		if ( 0 === strpos( $route, '/wp/v2/users' ) ) {
			unset( $endpoints[ $route ] );
		}
	}
	return $endpoints;
}
add_filter( 'rest_endpoints', 'oursle_hide_user_endpoints' );

/**
 * 投稿者ページ（/?author=1 や /author/ログイン名/）を「ページが見つかりません」にする。
 * WordPress が /author/ログイン名/ へ転送する前に止める。
 */
function oursle_block_author_pages() {
	if ( is_admin() ) {
		return;
	}
	if ( is_author() || isset( $_GET['author'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		global $wp_query;
		$wp_query->set_404();
		status_header( 404 );
		nocache_headers();
	}
}
add_action( 'template_redirect', 'oursle_block_author_pages', 1 );

/**
 * 投稿者ページへのリンクを作らない（トップページへのリンクにする）。
 *
 * @return string
 */
function oursle_author_link() {
	return home_url( '/' );
}
add_filter( 'author_link', 'oursle_author_link' );

/**
 * 埋め込み用データ（oEmbed）から投稿者名と投稿者ページを消す。
 *
 * @param array $data
 * @return array
 */
function oursle_oembed_remove_author( $data ) {
	unset( $data['author_name'], $data['author_url'] );
	return $data;
}
add_filter( 'oembed_response_data', 'oursle_oembed_remove_author' );

/**
 * WordPress 標準のサイトマップから、ユーザー一覧を外す。
 *
 * @param WP_Sitemaps_Provider|false $provider
 * @param string                     $name
 * @return WP_Sitemaps_Provider|false
 */
function oursle_sitemap_remove_users( $provider, $name ) {
	return 'users' === $name ? false : $provider;
}
add_filter( 'wp_sitemaps_add_provider', 'oursle_sitemap_remove_users', 10, 2 );

/**
 * ログイン失敗のとき、「ユーザー名が違う」「パスワードが違う」を区別しない。
 * （どちらが合っているかのヒントを与えない）
 *
 * @return string
 */
function oursle_login_errors() {
	return 'ログインできませんでした。入力内容をご確認ください。';
}
add_filter( 'login_errors', 'oursle_login_errors' );

/* -------------------------------------------------------------------------
 * 5. バージョン表示や使っていない仕組みの出力を消す
 * ---------------------------------------------------------------------- */

/**
 * <head> から不要な出力を消す。
 */
function oursle_cleanup_head() {
	// WordPress のバージョン（古いバージョンを狙う攻撃のヒントになる）
	remove_action( 'wp_head', 'wp_generator' );
	// XML-RPC 用の案内リンク
	remove_action( 'wp_head', 'rsd_link' );
	// 絵文字の変換プログラム（今のブラウザでは不要。CSP で禁止する
	// ページ内プログラムを出さないためにも外す）
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
	remove_action( 'embed_head', 'print_emoji_detection_script' );
}
add_action( 'init', 'oursle_cleanup_head' );
add_filter( 'the_generator', '__return_empty_string' );

// 「次のページの先読み」（speculation rules）を出さない。
// ページ内に書き出される設定で、CSP に指紋（sha256）があると Chrome が止めてしまうため。
// 先読みはページ移動を少し速くするだけの機能なので、外しても表示や操作は変わらない。
add_filter( 'wp_speculation_rules_configuration', '__return_null' );

/* -------------------------------------------------------------------------
 * 6. お問い合わせフォームの連続送信の制限
 * ---------------------------------------------------------------------- */

/**
 * 同じ人（IPアドレス）からの回数を数え、上限を超えたら true を返す。
 * IPアドレスはそのまま保存せず、元に戻せない形（ハッシュ）にしてから使う。
 *
 * @param string $action 数える操作の名前（confirm / send）。
 * @param int    $limit  時間内に許す回数。
 * @param int    $window 数える時間（秒）。
 * @return bool 上限を超えていれば true。
 */
function oursle_rate_limited( $action, $limit, $window ) {
	$ip    = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	$key   = 'oursle_rl_' . $action . '_' . substr( hash_hmac( 'sha256', $ip, wp_salt( 'nonce' ) ), 0, 32 );
	$count = (int) get_transient( $key );
	if ( $count >= $limit ) {
		return true;
	}
	set_transient( $key, $count + 1, $window );
	return false;
}
