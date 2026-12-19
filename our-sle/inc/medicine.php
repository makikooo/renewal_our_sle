<?php
/**
 * お薬ごとのページ（/aboutmedicine/{slug}/）の共通部品
 *
 * 各ページ（page-{slug}.php）は、薬の情報を配列で渡して oursle_med_render() を呼ぶだけにする。
 * 見た目は「お薬について」とベンリスタのページにそろえる。
 *
 * 薬の情報は、必ず公式の資料（PMDA の患者向医薬品ガイドなど）で1文ずつ確かめてから書くこと。
 *
 * @package oursle
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // 直接アクセス禁止
}

/**
 * お薬ごとのページの一覧（スラッグ => 管理画面のページ名）。
 * 親ページは「お薬について」（aboutmedicine）。
 *
 * @return array<string, string>
 */
function oursle_medicine_pages() {
	return array(
		'benlysta'     => 'ベンリスタ',
		'plaquenil'    => 'プラケニル',
		'steroid'      => 'ステロイド（プレドニゾロン）',
		'cellcept'     => 'セルセプト',
		'prograph'     => 'プログラフ',
		'graceptor'    => 'グラセプター',
		'imuran'       => 'イムラン・アザニン（アザチオプリン）',
		'endoxan'      => 'エンドキサン',
		'methotrexate' => 'メトトレキサート（リウマトレックス）',
		'neoral'       => 'ネオーラル',
		'certican'     => 'サーティカン',
		'safneroo'     => 'サフネロー',
		'rituximab'    => 'リツキサン',
		'actemra'      => 'アクテムラ',
		'nsaid'        => 'ロキソニン',
	);
}

/**
 * 管理画面を開いたときに、まだないお薬のページを「下書き」で作る。
 * 公開は、内容を確かめてから管理画面で行う。
 * 一度作ったあとは、一覧が変わったときだけ確かめ直す。
 */
function oursle_ensure_medicine_pages() {
	if ( ! current_user_can( 'publish_pages' ) ) {
		return;
	}
	$pages = oursle_medicine_pages();
	$hash  = md5( wp_json_encode( $pages ) );
	if ( get_option( 'oursle_medicine_pages_hash' ) === $hash ) {
		return;
	}
	$parent = get_page_by_path( 'aboutmedicine' );
	if ( ! $parent instanceof WP_Post ) {
		return;
	}
	foreach ( $pages as $slug => $title ) {
		if ( get_page_by_path( 'aboutmedicine/' . $slug, OBJECT, 'page' ) ) {
			continue;
		}
		wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'draft',
				'post_title'   => $title,
				'post_name'    => $slug,
				'post_parent'  => $parent->ID,
				'post_content' => '',
			)
		);
	}
	update_option( 'oursle_medicine_pages_hash', $hash, false );
}
add_action( 'admin_init', 'oursle_ensure_medicine_pages' );

/**
 * 本文の部品を出力する。
 * 部品の形: array( 'h3', '見出し' ) / array( 'p', 'HTML' ) / array( 'list', array( 'HTML', ... ) )
 *           / array( 'note', 'HTML' ) / array( 'button', 'URL', 'ボタンの文字' )
 *
 * @param array $block 部品。
 */
function oursle_med_block( array $block ) {
	switch ( $block[0] ) {
		case 'h3':
			echo '<h3 class="bold">' . esc_html( $block[1] ) . "</h3>\n";
			break;
		case 'p':
			echo '<p class="about-sle__text">' . wp_kses_post( $block[1] ) . "</p>\n";
			break;
		case 'list':
			$items = array_map(
				static function ( $item ) {
					return '・' . wp_kses_post( $item );
				},
				$block[1]
			);
			echo '<p class="about-sle__text">' . implode( "<br>\n", $items ) . "</p>\n";
			break;
		case 'note':
			echo '<p class="about-sle__text"><span class="under_line">' . wp_kses_post( $block[1] ) . "</span></p>\n";
			break;
		case 'button':
			echo '<a class="button contact__button" href="' . esc_url( $block[1] ) . '"><span>' . esc_html( $block[2] ) . '</span>'
				. '<i class="fa-regular fa-circle-right fa-2xl" style="color: #71936d;"></i></a>' . "\n";
			break;
	}
}

/**
 * お薬ごとのページの本文を出力する（get_header() と get_footer() の間で呼ぶ）。
 *
 * @param array $m 薬の情報。
 *   name, generic, kind, image（assets/images/medicine/ の中のファイル名。なければ空）, card_text,
 *   sections（array( id, title, blocks )）, sources（array( 文字, URL )）, tags, updated（Y-m-d）,
 *   related（array( URL, サムネイルのファイル名, alt ) を2つ）
 */
function oursle_med_render( array $m ) {
	$updated = $m['updated'];
	?>
      <section class="center__wrapper" aria-label="デスクトップ用ヘッダー">
        <ul class="breadcrumb__list">
          <li class="breadcrumb__item"><a class="breadcrumb__link" href="<?php echo esc_url( home_url( '/' ) ); ?>">トップページ</a></li>
          <li class="breadcrumb__item"><a class="breadcrumb__link" href="<?php echo esc_url( home_url( '/menu-check/' ) ); ?>">調べたいこと</a></li>
          <li class="breadcrumb__item"><a class="breadcrumb__link" href="<?php echo esc_url( home_url( '/aboutmedicine/' ) ); ?>">お薬について</a></li>
          <li class="breadcrumb__item"><?php echo esc_html( $m['name'] ); ?></li>
        </ul>
        <a class="logo__link pc_only" href="<?php echo esc_url( home_url( '/' ) ); ?>">
          <img class="logo" src="<?php echo esc_url( THEME_URI . '/assets/images/logo.webp' ); ?>" alt="わたしたちのSLE">
        </a>
        <h1 class="title"><?php echo esc_html( $m['name'] ); ?></h1>
      </section>

      <section class="sec01">
        <p class="subtitle">
          <?php echo esc_html( $m['name'] ); ?>の効果・使い方・注意点をまとめました。<br>
          使う量や回数は人によって違います。必ず主治医・薬剤師の説明にしたがってください。
        </p>
        <div class="med-grid med-grid--single">
          <div class="med-card med-card--wide">
            <?php if ( ! empty( $m['image'] ) ) : ?>
            <img class="med-card__img" src="<?php echo esc_url( THEME_URI . '/assets/images/medicine/' . $m['image'] ); ?>" alt="<?php echo esc_attr( $m['name'] . 'の写真' ); ?>">
            <?php endif; ?>
            <div class="med-card__info">
              <div class="med-card__head">
                <p class="med-card__kind"><?php echo esc_html( $m['kind'] ); ?></p>
                <p class="med-card__name"><?php echo esc_html( $m['name'] ); ?></p>
                <p class="med-card__generic"><?php echo esc_html( $m['generic'] ); ?></p>
              </div>
              <div class="med-card__body">
                <p class="med-card__text"><?php echo wp_kses_post( $m['card_text'] ); ?></p>
              </div>
            </div>
          </div>
        </div>
        <div class="index">
          <h2 class="index__title">もくじ</h2>
          <ul>
            <?php foreach ( $m['sections'] as $section ) : ?>
            <li class="index__item">
              <a class="index__link" href="#<?php echo esc_attr( $section[0] ); ?>">
                <div class="index__title"><?php echo esc_html( $section[1] ); ?></div>
                <div class="section__button">
                  <svg viewBox="0 0 24 24" width="20" height="20">
                    <line x1="12" y1="6" x2="12" y2="18" />
                    <polyline points="9 15 12 18 15 15" />
                  </svg>
                </div>
              </a>
            </li>
            <?php endforeach; ?>
          </ul>
        </div>
      </section>

	<?php foreach ( $m['sections'] as $i => $section ) : ?>
      <section class="section" id="<?php echo esc_attr( $section[0] ); ?>">
        <h2 class="about-sle__title"><?php echo esc_html( $section[1] ); ?></h2>
		<?php
		foreach ( $section[2] as $block ) {
			oursle_med_block( $block );
		}
		if ( count( $m['sections'] ) - 1 === $i ) :
			?>
        <p class="about-sle__text"><span class="under_line">※このページは一般的な情報です。くわしくは、主治医・薬剤師に相談してください。</span></p>
        <div class="syutten_wrapper">
          <p>
            参考・出典<br>
			<?php
			$links = array();
			foreach ( $m['sources'] as $source ) {
				$links[] = '<a href="' . esc_url( $source[1] ) . '" target="_blank" rel="noopener noreferrer">' . esc_html( $source[0] ) . '</a>';
			}
			echo implode( "<br>\n", $links ); // phpcs:ignore WordPress.Security.EscapeOutput -- 上で1つずつエスケープ済み
			?>
          </p>
        </div>
		<?php endif; ?>
      </section>
	<?php endforeach; ?>

      <section class="category__wrapper bg-white section">
        <div class="category">
          タグ：
          <?php foreach ( $m['tags'] as $tag ) : ?>
          <a href="<?php echo esc_url( oursle_tag_url( $tag ) ); ?>">#<?php echo esc_html( $tag ); ?> </a>
          <?php endforeach; ?>
        </div>
        <p class="up-dated__text">
          作成日・更新日 <time datetime="<?php echo esc_attr( $updated ); ?>"><?php echo esc_html( str_replace( '-', '.', $updated ) ); ?></time>
        </p>
      </section>

      <img class="bg_blue_victor" src="<?php echo esc_url( THEME_URI . '/assets/images/background/bg-blue02.webp' ); ?>" alt="">

      <section class="pics bg-blue">
        <h2 class="pics__title">おすすめのページ</h2>
        <div class="pics__links">
          <?php foreach ( $m['related'] as $j => $rel ) : ?>
          <a href="<?php echo esc_url( home_url( $rel[0] ) ); ?>" class="<?php echo 0 === $j ? 'pics__left-link' : 'pics__right-link'; ?>">
            <img class="thumbnail" src="<?php echo esc_url( THEME_URI . '/assets/images/thumbnails/' . $rel[1] ); ?>" alt="<?php echo esc_attr( $rel[2] ); ?>">
            <div class="button">
              <span>つづきを読む</span>
              <i class="fa-regular fa-circle-right fa-2xl" style="color: #71936d;"></i>
            </div>
          </a>
          <?php endforeach; ?>
        </div>
      </section>

      <section class="concern">
        <img class="concern__top-img" src="<?php echo esc_url( THEME_URI . '/assets/images/background/bg_green03.webp' ); ?>" alt="">
        <h3 class="concern__title">いま、気になること</h3>
        <p class="concern__text">気になる言葉を押すと関連ページに飛びます</p>
        <?php get_template_part( 'template-parts/concern-tags' ); ?>
      </section>
	<?php
}
