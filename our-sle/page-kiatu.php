<?php
/**
 * 気圧変動予測 | 都市名を入れると、5日間の気圧の変化をグラフで見られるページ
 * 固定ページのスラッグ: kiatu
 *
 * - サイトのほかのページと同じデザイン（ヘッダー・フッター・見出し・色）で表示する
 * - OpenWeatherMap の API キーは、ページに書かない（kiatu-config.php に置き、サーバーだけで使う）
 * - 天気データは inc/kiatu.php の /wp-json/oursle/v1/pressure から受け取る
 * - プログラムは assets/js/kiatu.js、Chart.js とあわせて functions.php で読み込む（CSP のため）
 * - 見た目は assets/css/style.css の .kiatu
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // 直接アクセス禁止
}
$GLOBALS['oursle_center_id'] = 'about__sle';
get_header();
?>
      <section class="center__wrapper" aria-label="デスクトップ用ヘッダー">
        <ul class="breadcrumb__list">
          <li class="breadcrumb__item"><a class="breadcrumb__link" href="<?php echo esc_url( home_url( '/' ) ); ?>">トップページ</a></li>
          <li class="breadcrumb__item"><a class="breadcrumb__link" href="<?php echo esc_url( home_url( '/menu-check/' ) ); ?>">調べたいこと</a></li>
          <li class="breadcrumb__item">気圧変動予測</li>
        </ul>
        <a class="logo__link pc_only" href="<?php echo esc_url( home_url( '/' ) ); ?>">
          <img class="logo" src="<?php echo esc_url( THEME_URI . '/assets/images/logo.webp' ); ?>" alt="わたしたちのSLE">
        </a>
        <h1 class="title">気圧変動予測</h1>
      </section>

      <section class="sec01">
        <p class="subtitle">天気や気圧が変わるときに、体調がゆらぐと感じることはありませんか？<br>都市名を入れると、これから5日間の気圧の変化をグラフで見られます。予定を立てるときの参考にしてください。</p>
        <div class="index">
          <h2 class="index__title">もくじ</h2>
          <ul>
            <li class="index__item">
              <a class="index__link" href="#kiatu-search">
                <div class="index__title">気圧を調べる</div>
                <div class="section__button">
                  <svg viewBox="0 0 24 24" width="20" height="20">
                    <line x1="12" y1="6" x2="12" y2="18" />
                    <polyline points="9 15 12 18 15 15" />
                  </svg>
                </div>
              </a>
            </li>
            <li class="index__item">
              <a class="index__link" href="#kiatu-howto">
                <div class="index__title">グラフの見方</div>
                <div class="section__button">
                  <svg viewBox="0 0 24 24" width="20" height="20">
                    <line x1="12" y1="6" x2="12" y2="18" />
                    <polyline points="9 15 12 18 15 15" />
                  </svg>
                </div>
              </a>
            </li>
          </ul>
        </div>
      </section>

      <section class="section kiatu" id="kiatu-search" data-endpoint="<?php echo esc_url( rest_url( 'oursle/v1/pressure' ) ); ?>">
        <h2 class="about-sle__title">
          気圧を調べる
        </h2>

        <div class="kiatu__form">
          <label class="kiatu__label" for="cityName">都市名</label>
          <input class="kiatu__input" type="text" id="cityName" maxlength="40" placeholder="例：大阪、Tokyo、New York" value="大阪" autocomplete="off">
          <p class="kiatu__note">
            入力の例<br>
            ・日本語：大阪、東京、福岡、札幌<br>
            ・英語：Tokyo、Osaka、Kyoto、Hiroshima<br>
            ・海外：London、Paris、New York、Seoul
          </p>
          <button type="button" class="button kiatu__button" id="fetchBtn">
            <span>気圧を調べる</span>
            <i class="fa-regular fa-circle-right fa-2xl" style="color: #71936d;"></i>
          </button>
        </div>

        <p class="kiatu__loading" id="loading" hidden>気圧のデータを取得しています…</p>
        <p class="kiatu__error" id="error" role="alert" hidden></p>

        <div class="kiatu__stats" id="stats" hidden>
          <div class="kiatu__stat">
            <p class="kiatu__stat-value" id="currentPressure">--</p>
            <p class="kiatu__stat-label">今の気圧（hPa）</p>
          </div>
          <div class="kiatu__stat">
            <p class="kiatu__stat-value" id="maxPressure">--</p>
            <p class="kiatu__stat-label">いちばん高い気圧（hPa）</p>
          </div>
          <div class="kiatu__stat">
            <p class="kiatu__stat-value" id="minPressure">--</p>
            <p class="kiatu__stat-label">いちばん低い気圧（hPa）</p>
          </div>
          <div class="kiatu__stat" id="pressureTrend">
            <p class="kiatu__stat-value"><span class="trend-icon">➡️</span> <span class="trend-text">--</span></p>
            <p class="kiatu__stat-label">これからの傾向</p>
          </div>
        </div>

        <div class="kiatu__chart" id="chartContainer" hidden>
          <canvas id="pressureChart" aria-label="5日間の気圧の変化のグラフ" role="img"></canvas>
        </div>
      </section>

      <section class="section" id="kiatu-howto">
        <h2 class="about-sle__title">
          グラフの見方
        </h2>
        <p class="about-sle__text">
          ・グラフは、これから5日間の気圧の予報を、3時間ごとに並べたものです。<br>
          ・<span class="under_line">オレンジ色の点</span>は、その前の時間から気圧が5hPa以上変わるところです。<br>
          ・点にふれる（タップする）と、その時間の気圧・気温・湿度・天気が見られます。<br>
          ・「これからの傾向」は、5日間の前半と後半の気圧をくらべて、上がる・下がる・あまり変わらないを表しています。<br><br>
          予報なので、実際の天気とちがうことがあります。体調がすぐれないときは、気圧のグラフだけで判断せず、主治医に相談してください。
        </p>
        <div class="syutten_wrapper">
          <p>
            気圧のデータ<br>
            <a href="https://openweathermap.org/" target="_blank" rel="noopener noreferrer">OpenWeatherMap</a>（5日間・3時間ごとの天気予報）
          </p>
        </div>
        <p class="up-dated__text">
          作成日・更新日 <time datetime="2026-12-19">2026.12.19</time>
        </p>
      </section>

      <img class="bg_blue_victor" src="<?php echo esc_url( THEME_URI . '/assets/images/background/bg-blue02.webp' ); ?>" alt="">

      <section class="pics bg-blue">
        <h2 class="pics__title">おすすめのページ</h2>
        <div class="pics__links">
          <a href="<?php echo esc_url( home_url( '/sle-life-tips/' ) ); ?>" class="pics__left-link">
            <img class="thumbnail" src="<?php echo esc_url( THEME_URI . '/assets/images/thumbnails/thumbnail_tukiau.webp' ); ?>" alt="SLEと付き合うコツのサムネイル">
            <div class="button">
              <span>つづきを読む</span>
              <i class="fa-regular fa-circle-right fa-2xl" style="color: #71936d;"></i>
            </div>
          </a>
          <a href="<?php echo esc_url( home_url( '/symptoms/' ) ); ?>" class="pics__right-link">
            <img class="thumbnail" src="<?php echo esc_url( THEME_URI . '/assets/images/thumbnails/thumbnail_shoujou.webp' ); ?>" alt="SLEの症状のサムネイル">
            <div class="button">
              <span>つづきを読む</span>
              <i class="fa-regular fa-circle-right fa-2xl" style="color: #71936d;"></i>
            </div>
          </a>
        </div>
      </section>

      <section class="concern">
        <img class="concern__top-img" src="<?php echo esc_url( THEME_URI . '/assets/images/background/bg_green03.webp' ); ?>" alt="">
        <h3 class="concern__title">いま、気になること</h3>
        <p class="concern__text">気になる言葉を押すと関連ページに飛びます</p>
        <?php get_template_part( 'template-parts/concern-tags' ); ?>
      </section>

<?php get_footer();
