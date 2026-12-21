<?php
/**
 * SEO 出力（meta description / OGP / Twitter Card / canonical / 構造化データ）
 *
 * SEOプラグイン未導入でも、各ページに最適化したメタ情報を出力する。
 * テンプレート直書きの固定ページ（page-{slug}.php）は post_content が空のため、
 * ページ別の説明文は oursle_seo_descriptions() の台帳から取得する。
 *
 * @package oursle
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // 直接アクセス禁止
}

/**
 * サイト共通の説明文（フォールバック）。
 *
 * @return string
 */
function oursle_seo_default_description() {
	$desc = get_bloginfo( 'description' );
	if ( '' !== trim( (string) $desc ) ) {
		return $desc;
	}
	return 'わたしたちのSLEは、SLE（全身性エリテマトーデス）の症状・検査・治療・暮らしの工夫を、患者目線でやさしくまとめた情報サイトです。不安や悩みを抱える方へ、日常を少しでも楽にするヒントを届けます。';
}

/**
 * ページ別の meta description 台帳（固定ページのスラッグ => 説明文）。
 * テンプレート直書きページは本文が空のため、ここで個別に指定する。
 * 手入力の抜粋（excerpt）がある投稿・ページは、台帳より抜粋を優先する。
 *
 * @return array<string, string>
 */
function oursle_seo_descriptions() {
	return apply_filters(
		'oursle_seo_descriptions',
		array(
			// SLEについて
			'menu-sle'      => 'SLEとは・症状・合併症・診断基準・治療・社会的寛解まで、SLE（全身性エリテマトーデス）の基礎知識をまとめたもくじページです。',
			'about-sle'     => 'SLE（全身性エリテマトーデス）とはどんな病気か、原因や免疫の仕組み、膠原病との関係を、患者目線でやさしく解説します。',
			'symptoms'      => '発熱・関節痛・皮疹など、SLE（全身性エリテマトーデス）が全身・皮膚・腎臓・神経などに起こす多彩な症状を、部位別にわかりやすくまとめました。',
			'complications' => 'ループス腎炎・血栓・中枢神経症状・感染症など、SLEで起こりやすい合併症と、注意したいサインを患者目線で解説します。',
			'diagnosis'     => 'SLE（全身性エリテマトーデス）の診断基準と必要な検査を、分類基準のポイントとあわせてわかりやすく解説します。',
			'treatment'     => 'ステロイド・免疫抑制剤・生物学的製剤など、SLEの治療方法と薬の役割を、患者目線でやさしくまとめました。',
			'kiatu'         => '都市名を入れると、これから5日間の気圧の変化をグラフで見られます。天気や気圧の変化で体調がゆらぐと感じる方の、予定づくりの参考に。',
			'remission'     => 'SLEの「社会的寛解」とは何か。病気とつきあいながら自分らしく暮らすための考え方を、患者目線で解説します。',

			// 困っている
			'menu-support'  => '仕事・学校、こころ、妊娠・出産、受診の目安など、SLEで困ったときに役立つ情報をまとめたもくじページです。',
			'school-job'    => 'SLEとつきあいながら働く・学ぶための工夫。職場や学校への伝え方、通院との両立のヒントをまとめました。',
			'kokoro-care'   => 'SLEの不安やつらさとどう向き合うか。ストレスとSLEの関係や、こころのケアやメンタルを保つためのヒントを、患者目線でやさしくまとめました。',
			'sle-life-tips' => '紫外線対策や体調管理など、SLEの症状とうまく付き合いながら毎日を過ごすための生活のコツをまとめました。',
			'doctor'        => 'SLEの治療を続けるうえで大切な、主治医との信頼関係の築き方や、通院・相談のコツをまとめました。',
			'care-guide'    => 'SLEで「これは受診すべき？」と迷ったときの目安。再燃のサインや受診の判断ポイントをわかりやすく解説します。',
			'pregnancy'     => 'SLEの妊娠・出産で知っておきたいこと。計画妊娠や治療との両立、注意点を患者目線でやさしくまとめました。',
			'faq'           => '妊娠・出産、再燃、風邪をひいたとき、通院など、SLE（全身性エリテマトーデス）についてよく寄せられる質問にQ&A形式でお答えします。',

			// 調べたい
			'menu-check'    => '検査結果の見方、お薬、医療費の制度など、SLEについて調べたいことをまとめたもくじページです。',
			'results'       => '血液検査・尿検査・補体・炎症反応など、SLEの検査結果の見方と再燃の指標を、患者目線でやさしく解説します。',
			'aboutmedicine' => 'SLEの治療薬一覧。ステロイド・免疫抑制剤・生物学的製剤・プラケニルなどの種類と特徴をわかりやすくまとめました。',
			'system'        => '指定難病の医療費助成・高額療養費・自立支援医療・医療費控除など、SLEで使える医療費の制度をわかりやすく解説します。',
			'jukyuusyahyou' => '特定医療費（指定難病）受給者証でできる、医療費以外の減免やサービスを患者目線でまとめました。',
			'nanbyouteate'  => 'お住まいの市区町村で受けられる難病手当（見舞金など）の内容と、申請の流れをわかりやすくまとめました。',
			'tourokusyou'   => '難病の登録者証とは何か、取得のメリットや申請方法を、患者目線でやさしく解説します。',
			'benlysta'      => 'SLEの治療薬ベンリスタ（ベリムマブ）の効果、皮下注射の量と回数、注射する場所と痛みをやわらげるコツ、副作用や注意点を、患者向医薬品ガイドをもとにやさしくまとめました。',
			'plaquenil'     => 'SLEの治療薬プラケニル（ヒドロキシクロロキン）の効果、飲み方、目の検査、副作用や注意点を、患者向医薬品ガイドをもとにやさしくまとめました。',
			'steroid'       => 'SLEの治療で使うステロイド（プレドニゾロン）の効果、飲み方、急にやめてはいけない理由、副作用や注意点を、患者向医薬品ガイドをもとにやさしくまとめました。',
			'cellcept'      => 'ループス腎炎に使うセルセプト（ミコフェノール酸モフェチル）の効果、飲み方、妊娠と避妊の注意、副作用を、患者向医薬品ガイドをもとにやさしくまとめました。',
			'prograph'      => 'ループス腎炎に使うプログラフ（タクロリムス）の効果、飲み方、血液検査、グレープフルーツなどの注意、副作用を、患者向医薬品ガイドをもとにまとめました。',
			'graceptor'     => 'グラセプター（タクロリムス）の効果、飲み方、プログラフとの違い、注意点と副作用を、患者向医薬品ガイドをもとにやさしくまとめました。',
			'imuran'        => 'イムラン・アザニン（アザチオプリン）の効果、飲み方、検査や日光・妊娠の注意、副作用を、患者向医薬品ガイドをもとにやさしくまとめました。',
			'endoxan'       => 'SLEの治療で使うエンドキサン（シクロホスファミド）の点滴と飲み薬の使い方、避妊や検査の注意、副作用を、患者向医薬品ガイドをもとにまとめました。',
			'methotrexate'  => 'メトトレキサート（リウマトレックス）の週1回の飲み方、飲み忘れたとき、妊娠の注意、副作用を、患者向医薬品ガイドをもとにやさしくまとめました。',
			'neoral'        => 'ネオーラル（シクロスポリン）の効果、飲み方、一緒に使えない薬、血圧やグレープフルーツの注意、副作用を、患者向医薬品ガイドをもとにまとめました。',
			'certican'      => 'サーティカン（エベロリムス）の効果、飲み方、妊娠と避妊の注意、副作用を、患者向医薬品ガイドをもとにやさしくまとめました。',
			'safneroo'      => 'SLEの治療薬サフネロー（アニフロルマブ）の効果、点滴と皮下注射の量と回数、使う前の検査、感染症などの注意点を、患者向医薬品ガイドをもとにまとめました。',
			'rituximab'     => 'ループス腎炎に使うリツキサン（リツキシマブ）の点滴の回数、点滴のときの反応、B型肝炎や避妊の注意、副作用を、患者向医薬品ガイドをもとにまとめました。',
			'actemra'       => 'アクテムラ（トシリズマブ）の点滴と皮下注射の使い方、感染症に気づきにくい注意、副作用、保管方法を、患者向医薬品ガイドをもとにまとめました。',
			'nsaid'         => '痛み止めロキソニン（ロキソプロフェン）の飲み方、飲めない人、SLEの人が気をつけたい無菌性髄膜炎、副作用を、患者向医薬品ガイドと電子添文をもとにまとめました。',

			// 仲間さがし
			'menu-communication' => 'オープンチャットや運営者の紹介など、SLEの仲間とつながるための情報をまとめたページです。',
			'openchat'      => 'SLE患者どうしでつながれるLINEオープンチャットのご案内。同じ病気の仲間と、悩みや工夫を分かち合えます。',
			'about-me'      => 'サイト運営者の自己紹介。SLE患者である「わたし」が、このサイトを作った想いをお伝えします。',

			// 参加する（アンケート）
			'menu-enquete'  => 'SLE患者さんへの「あるあるアンケート」と、その結果をまとめたページです。あなたの声もぜひお寄せください。',
			'enquete01'     => 'コロナワクチンについてのアンケート結果。SLE患者さんの回答から、医師の接種許可状況・接種したワクチンの種類・副反応の有無や具体的な症状をまとめました。',
			'enquete02'     => 'SLE患者さん25名のアンケート結果。年齢・発症からの年数、プレドニンの副作用、周囲の理解、紫外線対策、コロナ感染など、治療と暮らしのリアルをまとめました。',
			'enquete03'     => 'SLE患者14名のお悩みQ&A。ムーンフェイス対策、ステロイド減薬、自己注射の痛み対策、妊娠・出産・育児、仕事、メンタル、レイノー現象など、当事者のリアルな工夫をまとめました。',
			'enquete04'     => 'SLE患者27名に聞いた「仕事」のアンケート結果。いまの働き方、職場への伝え方、体調との両立の工夫、休むときに支えになったものを当事者の声でまとめました。',

			// 入口・その他
			'first'         => 'SLEと初めて診断されて不安な方へ。まず知っておきたいことと、これからの過ごし方のヒントをまとめました。',
			'family'        => 'SLEの方を支えるご家族や身近な方へ。病気の理解や接し方のヒントを、患者目線でまとめました。',
			'doubt'         => '「SLEの疑い」と言われて不安な方へ。診断までの流れや、いま知っておきたいことをわかりやすくまとめました。',
			'contact'       => 'わたしたちのSLEへのお問い合わせフォームです。ご意見・ご感想・ご質問をお気軽にお寄せください。',
			'about-site'    => '「わたしたちのSLE」の運営方針や、掲載している情報の使い方についての注意点をまとめたページです。',
			'tags'          => 'タグから、関連するSLE（全身性エリテマトーデス）の情報ページをまとめて探せます。',
		)
	);
}

/**
 * 文字列を指定文字数（全角換算）で切り詰める。日本語向けに mb_substr を使う。
 *
 * @param string $text   元の文字列。
 * @param int    $length 最大文字数。
 * @return string
 */
function oursle_seo_trim( $text, $length = 120 ) {
	$text = trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( (string) $text ) ) );
	if ( mb_strlen( $text ) > $length ) {
		$text = mb_substr( $text, 0, $length ) . '…';
	}
	return $text;
}

/**
 * 現在表示中のページに最適な meta description を返す。
 *
 * 優先順位：手入力の抜粋 > スラッグ台帳 > 本文の抜き出し > サイト共通文。
 *
 * @return string
 */
function oursle_seo_description() {
	$default = oursle_seo_default_description();
	$desc    = '';

	if ( is_front_page() || is_home() ) {
		$desc = $default;
	} elseif ( is_singular() ) {
		$post = get_queried_object();
		if ( $post instanceof WP_Post ) {
			if ( has_excerpt( $post ) ) {
				$desc = get_the_excerpt( $post );
			} else {
				$map = oursle_seo_descriptions();
				if ( isset( $map[ $post->post_name ] ) ) {
					$desc = $map[ $post->post_name ];
				} elseif ( '' !== trim( wp_strip_all_tags( $post->post_content ) ) ) {
					$desc = strip_shortcodes( $post->post_content );
				}
			}
		}
	} elseif ( is_search() ) {
		$desc = '「' . get_search_query() . '」の検索結果です。' . $default;
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$desc = term_description();
		if ( '' === trim( wp_strip_all_tags( (string) $desc ) ) ) {
			$desc = single_term_title( '', false ) . 'に関する情報の一覧です。' . $default;
		}
	} elseif ( is_post_type_archive() || is_archive() ) {
		$desc = $default;
	}

	if ( '' === trim( wp_strip_all_tags( (string) $desc ) ) ) {
		$desc = $default;
	}

	return oursle_seo_trim( $desc, 120 );
}

/**
 * OGP / Twitter Card 用のページタイトル。区切り以降のサイト名は付けたまま使う。
 *
 * @return string
 */
function oursle_seo_title() {
	return wp_get_document_title();
}

/**
 * 現在ページの正規URL（canonical）。
 *
 * @return string
 */
function oursle_seo_canonical() {
	if ( is_front_page() ) {
		return home_url( '/' );
	}
	if ( is_singular() ) {
		$url = get_permalink( get_queried_object_id() );
		if ( $url ) {
			return $url;
		}
	}
	if ( is_category() || is_tag() || is_tax() ) {
		$url = get_term_link( get_queried_object() );
		if ( ! is_wp_error( $url ) ) {
			return $url;
		}
	}
	// その他（検索・アーカイブ等）は現在のリクエストURLを採用する。
	global $wp;
	return home_url( add_query_arg( array(), $wp->request ? trailingslashit( $wp->request ) : '' ) );
}

/**
 * OGP に使う共有画像のURL（絶対パス）。
 * 単一ページにアイキャッチがあればそれを、無ければ既定のヒーロー画像を使う。
 *
 * @return string
 */
function oursle_seo_image() {
	if ( is_singular() && has_post_thumbnail( get_queried_object_id() ) ) {
		$src = wp_get_attachment_image_url( get_post_thumbnail_id( get_queried_object_id() ), 'full' );
		if ( $src ) {
			return $src;
		}
	}
	// LINE などは WebP の OGP 画像を表示できない場合があるため、共有用は PNG を使う。
	return apply_filters( 'oursle_seo_default_image', THEME_URI . '/assets/images/ogp.png' );
}

/**
 * <head> に meta description / OGP / Twitter Card / canonical を出力する。
 */
function oursle_seo_head_meta() {
	$title       = oursle_seo_title();
	$description = oursle_seo_description();
	$canonical   = oursle_seo_canonical();
	$image       = oursle_seo_image();
	$site_name   = get_bloginfo( 'name' );
	$og_type     = ( is_singular() && ! is_front_page() ) ? 'article' : 'website';
	$locale      = get_locale() ? get_locale() : 'ja_JP';

	$tags = array();

	$tags[] = sprintf( '<meta name="description" content="%s">', esc_attr( $description ) );

	// canonical（singular は WordPress 標準の rel_canonical が出力するため重複させない）
	if ( ! is_singular() && $canonical ) {
		$tags[] = sprintf( '<link rel="canonical" href="%s">', esc_url( $canonical ) );
	}

	// Open Graph
	$tags[] = sprintf( '<meta property="og:type" content="%s">', esc_attr( $og_type ) );
	$tags[] = sprintf( '<meta property="og:title" content="%s">', esc_attr( $title ) );
	$tags[] = sprintf( '<meta property="og:description" content="%s">', esc_attr( $description ) );
	$tags[] = sprintf( '<meta property="og:url" content="%s">', esc_url( $canonical ) );
	$tags[] = sprintf( '<meta property="og:site_name" content="%s">', esc_attr( $site_name ) );
	$tags[] = sprintf( '<meta property="og:locale" content="%s">', esc_attr( $locale ) );
	$tags[] = sprintf( '<meta property="og:image" content="%s">', esc_url( $image ) );
	$tags[] = sprintf( '<meta property="og:image:alt" content="%s">', esc_attr( $site_name ) );
	// 既定の共有画像（ロゴ入りOGP画像）のときは寸法を明示し、LINE/X で確実に表示させる。
	if ( false !== strpos( $image, '/assets/images/ogp.png' ) ) {
		$tags[] = '<meta property="og:image:type" content="image/png">';
		$tags[] = '<meta property="og:image:width" content="1200">';
		$tags[] = '<meta property="og:image:height" content="630">';
	}

	// Twitter Card
	$tags[] = '<meta name="twitter:card" content="summary_large_image">';
	$tags[] = sprintf( '<meta name="twitter:title" content="%s">', esc_attr( $title ) );
	$tags[] = sprintf( '<meta name="twitter:description" content="%s">', esc_attr( $description ) );
	$tags[] = sprintf( '<meta name="twitter:image" content="%s">', esc_url( $image ) );

	echo "\n" . implode( "\n", $tags ) . "\n";
}
add_action( 'wp_head', 'oursle_seo_head_meta', 1 );

/**
 * 構造化データ（JSON-LD）を出力する。
 * トップ：WebSite（サイト内検索）＋ Organization。
 * 単一投稿・固定ページ：WebPage／Article ＋ パンくず（BreadcrumbList）。
 */
function oursle_seo_jsonld() {
	$graph     = array();
	$site_name = get_bloginfo( 'name' );
	$home      = home_url( '/' );

	if ( is_front_page() || is_home() ) {
		$graph[] = array(
			'@type'           => 'WebSite',
			'@id'             => $home . '#website',
			'url'             => $home,
			'name'            => $site_name,
			'description'     => oursle_seo_default_description(),
			'inLanguage'      => 'ja',
			'potentialAction' => array(
				'@type'       => 'SearchAction',
				'target'      => array(
					'@type'       => 'EntryPoint',
					'urlTemplate' => $home . '?s={search_term_string}',
				),
				'query-input' => 'required name=search_term_string',
			),
		);
		$graph[] = array(
			'@type' => 'Organization',
			'@id'   => $home . '#organization',
			'name'  => $site_name,
			'url'   => $home,
			'logo'  => array(
				'@type' => 'ImageObject',
				'url'   => THEME_URI . '/assets/images/logo.webp',
			),
		);
	} elseif ( is_singular() ) {
		$post = get_queried_object();
		if ( $post instanceof WP_Post ) {
			$url     = get_permalink( $post );
			$is_post = ( 'post' === $post->post_type );

			$node = array(
				'@type'         => $is_post ? 'Article' : 'WebPage',
				'@id'           => $url . '#' . ( $is_post ? 'article' : 'webpage' ),
				'url'           => $url,
				'name'          => get_the_title( $post ),
				'headline'      => get_the_title( $post ),
				'description'   => oursle_seo_description(),
				'inLanguage'    => 'ja',
				'datePublished' => get_the_date( DATE_W3C, $post ),
				'dateModified'  => get_the_modified_date( DATE_W3C, $post ),
				'isPartOf'      => array( '@id' => $home . '#website' ),
				'publisher'     => array(
					'@type' => 'Organization',
					'name'  => $site_name,
					'logo'  => array(
						'@type' => 'ImageObject',
						'url'   => THEME_URI . '/assets/images/logo.webp',
					),
				),
			);
			if ( $is_post ) {
				$node['author'] = array(
					'@type' => 'Person',
					'name'  => get_the_author_meta( 'display_name', $post->post_author ),
				);
			}
			if ( has_post_thumbnail( $post ) ) {
				$node['image'] = oursle_seo_image();
			}
			$graph[] = $node;

			// パンくず（祖先ページ → 現在ページ）
			$items     = array();
			$position  = 1;
			$items[]   = array(
				'@type'    => 'ListItem',
				'position' => $position++,
				'name'     => 'ホーム',
				'item'     => $home,
			);
			$ancestors = array_reverse( get_post_ancestors( $post ) );
			foreach ( $ancestors as $ancestor_id ) {
				$items[] = array(
					'@type'    => 'ListItem',
					'position' => $position++,
					'name'     => get_the_title( $ancestor_id ),
					'item'     => get_permalink( $ancestor_id ),
				);
			}
			$items[] = array(
				'@type'    => 'ListItem',
				'position' => $position++,
				'name'     => get_the_title( $post ),
				'item'     => $url,
			);
			$graph[] = array(
				'@type'           => 'BreadcrumbList',
				'itemListElement' => $items,
			);
		}
	}

	if ( empty( $graph ) ) {
		return;
	}

	$data = array(
		'@context' => 'https://schema.org',
		'@graph'   => $graph,
	);

	echo "\n" . '<script type="application/ld+json">'
		. wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE )
		. '</script>' . "\n";
}
add_action( 'wp_head', 'oursle_seo_jsonld', 5 );

/**
 * 検索結果に出すページタイトルの台帳（固定ページのスラッグ => タイトル）。
 * 管理画面のページ名は短いメニュー用のため、検索されやすい言葉を入れたタイトルをここで指定する。
 * 画面の見出し（h1）やメニューの文字は変わらない。サイト名「| わたしたちのSLE」は後ろに自動で付く。
 *
 * @return array<string, string>
 */
function oursle_seo_titles() {
	return apply_filters(
		'oursle_seo_titles',
		array(
			// SLEについて
			'menu-sle'      => 'SLEとは？症状・診断・治療まとめ',
			'about-sle'     => 'SLE（全身性エリテマトーデス）とは',
			'symptoms'      => 'SLE（全身性エリテマトーデス）の症状｜発熱・関節痛・皮疹など',
			'complications' => 'SLEで起こりやすい合併症｜ループス腎炎など',
			'diagnosis'     => 'SLEの診断基準と重症度分類（EULAR/ACR 2019・SLEDAI）',
			'treatment'     => 'SLEの治療｜ステロイド・免疫抑制剤・生物学的製剤',
			'kiatu'         => '気圧変動予測｜5日間の気圧の変化をグラフで確認',
			'remission'     => 'SLEの社会的寛解とは｜患者アンケート',

			// 困っている
			'menu-support'  => 'SLEで困ったときに（仕事・こころ・妊娠など）',
			'school-job'    => 'SLEと仕事・学校｜働く・学ぶための工夫',
			'kokoro-care'   => 'SLEとストレス・こころのケア｜不安やつらさとの向き合い方',
			'sle-life-tips' => 'SLEと付き合うコツ｜紫外線対策・体調管理',
			'doctor'        => 'SLEの主治医との信頼関係のつくり方',
			'care-guide'    => 'SLEの受診の目安｜再燃のサインと判断ポイント',
			'pregnancy'     => 'SLEの妊娠と出産で知っておきたいこと',
			'faq'           => 'SLEのよくある質問（再燃・風邪・妊娠・通院）',

			// 調べたい
			'menu-check'    => 'SLEの検査・お薬・医療費の制度を調べる',
			'results'       => 'SLEの血液検査の数値の見方｜尿検査・補体・炎症反応',
			'aboutmedicine' => 'SLEの治療薬一覧｜ステロイド・免疫抑制剤・プラケニル・ロキソニンなど',
			'system'        => 'SLEの難病申請と医療費の制度｜指定難病の医療費助成など',
			'jukyuusyahyou' => '指定難病の受給者証で使える割引｜駐車場・施設の減免など',
			'nanbyouteate'  => '難病手当（見舞金）とは｜SLEで受けられる市区町村の手当',
			'tourokusyou'   => '難病の登録者証とは｜メリットと申請方法',
			'benlysta'      => 'ベンリスタ（ベリムマブ）とは｜SLEの皮下注射・注射する場所・副作用',
			'plaquenil'     => 'プラケニル（ヒドロキシクロロキン）とは｜SLEの飲み方・目の検査・副作用',
			'steroid'       => 'ステロイド（プレドニゾロン）とは｜SLEの飲み方・やめ方・副作用',
			'cellcept'      => 'セルセプトとは｜ループス腎炎の飲み方・妊娠の注意・副作用',
			'prograph'      => 'プログラフ（タクロリムス）とは｜ループス腎炎の飲み方・副作用',
			'graceptor'     => 'グラセプター（タクロリムス）とは｜飲み方・注意点・副作用',
			'imuran'        => 'イムラン・アザニン（アザチオプリン）とは｜飲み方・注意点・副作用',
			'endoxan'       => 'エンドキサン（シクロホスファミド）とは｜SLEの点滴・飲み薬・副作用',
			'methotrexate'  => 'メトトレキサート（リウマトレックス）とは｜週1回の飲み方・副作用',
			'neoral'        => 'ネオーラル（シクロスポリン）とは｜飲み方・注意点・副作用',
			'certican'      => 'サーティカン（エベロリムス）とは｜飲み方・注意点・副作用',
			'safneroo'      => 'サフネロー（アニフロルマブ）とは｜SLEの点滴・皮下注射・副作用',
			'rituximab'     => 'リツキサン（リツキシマブ）とは｜ループス腎炎の点滴・副作用',
			'actemra'       => 'アクテムラ（トシリズマブ）とは｜点滴・皮下注射・副作用',
			'nsaid'         => 'ロキソニン（ロキソプロフェン）とは｜SLEの人の注意点・飲み方・副作用',

			// 仲間さがし
			'menu-communication' => 'SLEの仲間さがし｜患者どうしでつながる',
			'openchat'      => 'SLE患者のLINEオープンチャット',
			'about-me'      => '運営者について｜SLE患者の「わたし」',

			// 参加する（アンケート）
			'menu-enquete'  => 'SLE患者のあるあるアンケート',
			'enquete01'     => 'SLE患者のコロナワクチン アンケート結果（第1回）',
			'enquete02'     => 'SLE患者25名の治療と暮らし アンケート結果（第2回）',
			'enquete03'     => 'SLE患者14名のお悩みQ&A｜ベンリスタの痛み対策・ムーンフェイスなど',
			'enquete04'     => 'SLEと仕事｜患者27名に聞いた働き方・休み方・つらいとき',

			// 入口・その他
			'first'         => 'SLEと初めて診断された方へ',
			'doubt'         => 'SLEの疑いと言われた方へ',
			'family'        => 'SLEの方のご家族や身近な方へ',
		)
	);
}

/**
 * 固定ページの <title>（と OGP のタイトル）を台帳のタイトルに置き換える。
 *
 * @param array $parts wp_get_document_title() のタイトル部品。
 * @return array
 */
function oursle_seo_document_title_parts( $parts ) {
	if ( is_page() && ! is_front_page() ) {
		$post   = get_queried_object();
		$titles = oursle_seo_titles();
		if ( $post instanceof WP_Post && isset( $titles[ $post->post_name ] ) ) {
			$parts['title'] = $titles[ $post->post_name ];
		}
	}
	return $parts;
}
add_filter( 'document_title_parts', 'oursle_seo_document_title_parts' );

/**
 * リニューアル前（静的HTML時代）のアドレスを、新しいページへ 301 で転送する。
 * 例: /menu-sle/diagnosis.html → /diagnosis/
 * 検索の評価や、ほかのサイトからのリンクを新しいページに引きつぐため。
 */
function oursle_redirect_legacy_urls() {
	if ( ! is_404() ) {
		return;
	}

	$path = (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH );
	$path = '/' . trim( $path, '/' );

	// 旧サイトのフォルダ名 => 新しいもくじページ。
	$dirs = array(
		'/menu-sle'          => '/menu-sle/',
		'/support-sle'       => '/menu-support/',
		'/check-sle'         => '/menu-check/',
		'/communication-sle' => '/menu-communication/',
		'/enquete'           => '/menu-enquete/',
	);
	if ( isset( $dirs[ $path ] ) ) {
		wp_safe_redirect( home_url( $dirs[ $path ] ), 301 );
		exit;
	}

	// 旧サイトのアドレスは「/フォルダ/名前.html」か「/名前.html」の形だけ。
	if ( ! preg_match( '#^(?:/(?:menu-sle|support-sle|check-sle|communication-sle|enquete|blog))?/([a-z0-9-]+)\.html$#', $path, $m ) ) {
		return;
	}

	// ページ名が新しいサイトと違うもの。
	$special = array(
		'index'           => '/',
		'contact-confirm' => '/contact/',
		'thanks'          => '/contact/',
	);
	$slug = $m[1];
	if ( isset( $special[ $slug ] ) ) {
		wp_safe_redirect( home_url( $special[ $slug ] ), 301 );
		exit;
	}

	// それ以外は、同じ名前の公開中の固定ページがあれば転送する。
	$page = get_page_by_path( $slug );
	if ( $page instanceof WP_Post && 'publish' === $page->post_status ) {
		wp_safe_redirect( get_permalink( $page ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'oursle_redirect_legacy_urls', 0 );

/**
 * サイトマップから、別のページへ転送するだけの投稿（Page Links To で転送先を設定した投稿）を外す。
 * 同じページが二重に載ったり、転送されるアドレスが載ったりするのを防ぐ。
 *
 * @param array  $args      WP_Query の引数。
 * @param string $post_type 投稿タイプ。
 * @return array
 */
function oursle_sitemap_exclude_link_posts( $args, $post_type ) {
	if ( 'post' === $post_type || 'page' === $post_type ) {
		$args['meta_query']   = isset( $args['meta_query'] ) ? (array) $args['meta_query'] : array();
		$args['meta_query'][] = array(
			'key'     => '_links_to',
			'compare' => 'NOT EXISTS',
		);
	}
	return $args;
}
add_filter( 'wp_sitemaps_posts_query_args', 'oursle_sitemap_exclude_link_posts', 10, 2 );
