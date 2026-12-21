<?php
/**
 * お薬について | SLE（全身性エリテマトーデス）を患者目線でやさしく解説
 * 元ファイル: check-sle/aboutmedicine.html
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // 直接アクセス禁止
}
$GLOBALS['oursle_center_id'] = 'aboutmedicine';
$GLOBALS['oursle_center_class'] = 'diagnosis center__column';
get_header();
?>
      <section class="center__wrapper" aria-label="デスクトップ用ヘッダー">
        <ul class="breadcrumb__list">
          <li class="breadcrumb__item"><a class="breadcrumb__link" href="<?php echo esc_url( home_url( '/' ) ); ?>">トップページ</a></li>
          <li class="breadcrumb__item"><a class="breadcrumb__link" href="<?php echo esc_url( home_url( '/menu-check/' ) ); ?>">調べたいこと</a></li>
          <li class="breadcrumb__item">お薬について</li>
        </ul>
        <a class="logo__link pc_only" href="<?php echo esc_url( home_url( '/' ) ); ?>">
          <img class="logo" src="<?= THEME_URI ?>/assets/images/logo.webp" alt="わたしたちのSLE">
        </a>
        <h1 class="title">お薬について</h1>
      </section>

      <section class="sec01">
        <p class="subtitle">
          SLEの治療に使われる薬を、種類別にまとめました。<br>
          実際にどの薬を使うかは症状や臓器の状態によって異なります。お薬のことは主治医・薬剤師に相談しましょう。
        </p>
        <div class="index">
          <h2 class="index__title">もくじ</h2>
          <ul>
            <li class="index__item">
              <a class="index__link" href="#main-medicine">
                <div class="index__title">SLEのメインとなる薬</div>
                <div class="section__button">
                  <svg viewBox="0 0 24 24" width="20" height="20">
                    <line x1="12" y1="6" x2="12" y2="18" />
                    <polyline points="9 15 12 18 15 15" />
                  </svg>
                </div>
              </a>
            </li>
            <li class="index__item">
              <a class="index__link" href="#conventional">
                <div class="index__title">従来からある薬</div>
                <div class="section__button">
                  <svg viewBox="0 0 24 24" width="20" height="20">
                    <line x1="12" y1="6" x2="12" y2="18" />
                    <polyline points="9 15 12 18 15 15" />
                  </svg>
                </div>
              </a>
            </li>
            <li class="index__item">
              <a class="index__link" href="#immunosuppressant">
                <div class="index__title">免疫抑制剤</div>
                <div class="section__button">
                  <svg viewBox="0 0 24 24" width="20" height="20">
                    <line x1="12" y1="6" x2="12" y2="18" />
                    <polyline points="9 15 12 18 15 15" />
                  </svg>
                </div>
              </a>
            </li>
            <li class="index__item">
              <a class="index__link" href="#biologics">
                <div class="index__title">生物学的製剤</div>
                <div class="section__button">
                  <svg viewBox="0 0 24 24" width="20" height="20">
                    <line x1="12" y1="6" x2="12" y2="18" />
                    <polyline points="9 15 12 18 15 15" />
                  </svg>
                </div>
              </a>
            </li>
            <li class="index__item">
              <a class="index__link" href="#supportive">
                <div class="index__title">対処療法の補助的な薬</div>
                <div class="section__button">
                  <svg viewBox="0 0 24 24" width="20" height="20">
                    <line x1="12" y1="6" x2="12" y2="18" />
                    <polyline points="9 15 12 18 15 15" />
                  </svg>
                </div>
              </a>
            </li>
            <li class="index__item">
              <a class="index__link" href="#topical">
                <div class="index__title">皮膚に塗る薬</div>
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

      <section class="section" id="main-medicine">
        <h2 class="about-sle__title">
          SLEのメインとなる薬
        </h2>
        <p class="about-sle__text">
          過剰な免疫反応をおだやかにおさえる、いまのSLE治療の中心になる薬です。
        </p>

        <div class="med-grid">
          <div class="med-card">
            <img class="med-card__img" src="<?= THEME_URI ?>/assets/images/medicine/purakenil.webp" alt="プラケニルの写真">
            <div class="med-card__head">
              <p class="med-card__kind">免疫調整剤</p>
              <p class="med-card__name">プラケニル</p>
              <p class="med-card__generic">ヒドロキシクロロキン</p>
            </div>
            <div class="med-card__body">
              <p class="med-card__text">SLEと皮膚エリテマトーデスに使われる飲み薬です。目の副作用を早く見つけるため、飲む前と飲んでいる間に眼科の検査をします。</p>
              <a class="med-card__more" href="<?php echo esc_url( home_url( '/aboutmedicine/plaquenil/' ) ); ?>">くわしく見る</a>
            </div>
          </div>
        </div>
      </section>

      <section class="section" id="conventional">
        <h2 class="about-sle__title">
          従来からある薬
        </h2>
        <p class="about-sle__text">
          以前から治療に使われてきた薬です。炎症や痛みをおさえる力が強く、今でも症状や急な悪化に合わせて使われます。
        </p>

        <div class="med-grid">
          <div class="med-card">
            <img class="med-card__img" src="<?= THEME_URI ?>/assets/images/medicine/predonizoron.webp" alt="プレドニンの写真">
            <div class="med-card__head">
              <p class="med-card__kind">ステロイド／グルココルチコイド</p>
              <p class="med-card__name">プレドニン</p>
              <p class="med-card__generic">プレドニゾロン</p>
            </div>
            <div class="med-card__body">
              <p class="med-card__text">炎症や免疫の働きをおさえる飲み薬で、SLEを含むたくさんの病気に使われます。自分の判断で急にやめたり減らしたりすると、熱・頭痛・食欲がない・力が入らないなどが出ることがあるので、主治医の指示どおりに飲みます。</p>
              <a class="med-card__more" href="<?php echo esc_url( home_url( '/aboutmedicine/steroid/' ) ); ?>">くわしく見る</a>
            </div>
          </div>
          <div class="med-card">
            <img class="med-card__img" src="<?= THEME_URI ?>/assets/images/medicine/rokisopurofen.webp" alt="ロキソニンの写真">
            <div class="med-card__head">
              <p class="med-card__kind">非ステロイド性抗炎症薬</p>
              <p class="med-card__name">ロキソニン</p>
              <p class="med-card__generic">ロキソプロフェン</p>
            </div>
            <div class="med-card__body">
              <p class="med-card__text">炎症をおさえて、痛みや熱をやわらげる飲み薬です。説明書には、副作用の無菌性髄膜炎がSLEの人に起こりやすいと書かれています。空腹のときに飲むのはさけます。</p>
              <a class="med-card__more" href="<?php echo esc_url( home_url( '/aboutmedicine/nsaid/' ) ); ?>">くわしく見る</a>
            </div>
          </div>
        </div>
      </section>

      <section class="section" id="immunosuppressant">
        <h2 class="about-sle__title">
          免疫抑制剤
        </h2>
        <p class="about-sle__text">
          免疫の働きをおさえて臓器へのダメージを防ぎ、ステロイドを減らす助けにもなる薬です。
        </p>

        <div class="med-grid">
          <div class="med-card">
            <img class="med-card__img" src="<?= THEME_URI ?>/assets/images/medicine/seruseputo.webp" alt="セルセプトの写真">
            <div class="med-card__head">
              <p class="med-card__name">セルセプト</p>
              <p class="med-card__generic">ミコフェノール酸モフェチル</p>
            </div>
            <div class="med-card__body">
              <p class="med-card__text">免疫の働きをおさえる飲み薬で、SLEではループス腎炎に使われます。おなかの赤ちゃんに影響が出るおそれがあるため、妊娠中は使えず、避妊が必要です。</p>
              <a class="med-card__more" href="<?php echo esc_url( home_url( '/aboutmedicine/cellcept/' ) ); ?>">くわしく見る</a>
            </div>
          </div>
          <div class="med-card">
            <img class="med-card__img" src="<?= THEME_URI ?>/assets/images/medicine/purogurafu.webp" alt="プログラフの写真">
            <div class="med-card__head">
              <p class="med-card__name">プログラフ</p>
              <p class="med-card__generic">タクロリムス</p>
            </div>
            <div class="med-card__body">
              <p class="med-card__text">免疫の働きをおさえる飲み薬で、ステロイドで十分に効かない、または副作用で使いにくいループス腎炎に使われます。血液の中の薬の濃さをはかりながら量を決めます。</p>
              <a class="med-card__more" href="<?php echo esc_url( home_url( '/aboutmedicine/prograph/' ) ); ?>">くわしく見る</a>
            </div>
          </div>
          <div class="med-card">
            <img class="med-card__img" src="<?= THEME_URI ?>/assets/images/medicine/imuran.webp" alt="イムランの写真">
            <div class="med-card__head">
              <p class="med-card__name">イムラン</p>
              <p class="med-card__generic">アザチオプリン</p>
            </div>
            <div class="med-card__body">
              <p class="med-card__text">免疫の働きをおさえる飲み薬で、ほかの治療で十分に効かないSLEなどに使われます。飲み始めは1〜2週間に1回、血液などの検査をします。アザニンも同じ成分の薬です。</p>
              <a class="med-card__more" href="<?php echo esc_url( home_url( '/aboutmedicine/imuran/' ) ); ?>">くわしく見る</a>
            </div>
          </div>
          <div class="med-card">
            <img class="med-card__img" src="<?= THEME_URI ?>/assets/images/medicine/metotorekisato.webp" alt="リウマトレックスの写真">
            <div class="med-card__head">
              <p class="med-card__name">リウマトレックス</p>
              <p class="med-card__generic">メトトレキサート</p>
            </div>
            <div class="med-card__body">
              <p class="med-card__text">関節リウマチなどに使われる飲み薬です。毎日ではなく、1週間のうち決められた日だけ飲みます。患者向医薬品ガイドにSLEは書かれていません。</p>
              <a class="med-card__more" href="<?php echo esc_url( home_url( '/aboutmedicine/methotrexate/' ) ); ?>">くわしく見る</a>
            </div>
          </div>
          <div class="med-card">
            <img class="med-card__img" src="<?= THEME_URI ?>/assets/images/medicine/satikan.webp" alt="サーティカンの写真">
            <div class="med-card__head">
              <p class="med-card__name">サーティカン</p>
              <p class="med-card__generic">エベロリムス</p>
            </div>
            <div class="med-card__body">
              <p class="med-card__text">免疫の働きをおさえる飲み薬です。患者向医薬品ガイドに書かれている使い道は、心臓・腎臓・肝臓の移植のあとの拒絶反応をおさえることです。</p>
              <a class="med-card__more" href="<?php echo esc_url( home_url( '/aboutmedicine/certican/' ) ); ?>">くわしく見る</a>
            </div>
          </div>
          <div class="med-card">
            <img class="med-card__img" src="<?= THEME_URI ?>/assets/images/medicine/neoral.webp" alt="ネオーラルの写真">
            <div class="med-card__head">
              <p class="med-card__name">ネオーラル</p>
              <p class="med-card__generic">シクロスポリン</p>
            </div>
            <div class="med-card__body">
              <p class="med-card__text">免疫の働きをおさえる飲み薬で、移植のあとの拒絶反応やネフローゼ症候群などに使われます。血液の中の薬の濃さをはかりながら量を調節します。患者向医薬品ガイドにSLEは書かれていません。</p>
              <a class="med-card__more" href="<?php echo esc_url( home_url( '/aboutmedicine/neoral/' ) ); ?>">くわしく見る</a>
            </div>
          </div>
          <div class="med-card">
            <img class="med-card__img" src="<?= THEME_URI ?>/assets/images/medicine/grasepter.webp" alt="グラセプターの写真">
            <div class="med-card__head">
              <p class="med-card__name">グラセプター</p>
              <p class="med-card__generic">タクロリムス</p>
            </div>
            <div class="med-card__body">
              <p class="med-card__text">プログラフと同じ成分（タクロリムス）の、1日1回朝に飲む薬です。患者向医薬品ガイドに書かれている使い道は、移植のあとの拒絶反応をおさえることです。</p>
              <a class="med-card__more" href="<?php echo esc_url( home_url( '/aboutmedicine/graceptor/' ) ); ?>">くわしく見る</a>
            </div>
          </div>
          <div class="med-card">
            <img class="med-card__img" src="<?= THEME_URI ?>/assets/images/medicine/tenteki.webp" alt="点滴のイラスト">
            <div class="med-card__head">
              <p class="med-card__name">エンドキサン</p>
              <p class="med-card__generic">シクロホスファミド</p>
            </div>
            <div class="med-card__body">
              <p class="med-card__text">ほかの治療で十分に効かないSLEなどに使われる薬です。点滴と飲み薬があります。</p>
              <a class="med-card__more" href="<?php echo esc_url( home_url( '/aboutmedicine/endoxan/' ) ); ?>">くわしく見る</a>
            </div>
          </div>
        </div>
      </section>

      <section class="section" id="biologics">
        <h2 class="about-sle__title">
          生物学的製剤
        </h2>
        <p class="about-sle__text">
          免疫の特定の働きをねらっておさえる新しいタイプの薬で、注射や点滴で投与します。
        </p>

        <div class="med-grid">
          <div class="med-card">
            <img class="med-card__img" src="<?= THEME_URI ?>/assets/images/medicine/benrista.webp" alt="ベンリスタの写真">
            <div class="med-card__head">
              <p class="med-card__name">ベンリスタ</p>
              <p class="med-card__generic">ベリムマブ</p>
            </div>
            <div class="med-card__body">
              <p class="med-card__text">「Bリンパ球刺激因子（BLyS）」にくっついて、SLEの病気の勢いをおさえる注射の薬です。ステロイドや免疫抑制剤で治療しても病気の勢いが残るときに、今の治療に足して使います。</p>
              <a class="med-card__more" href="<?php echo esc_url( home_url( '/aboutmedicine/benlysta/' ) ); ?>">くわしく見る</a>
            </div>
          </div>
          <div class="med-card">
            <img class="med-card__img" src="<?= THEME_URI ?>/assets/images/medicine/tenteki.webp" alt="サフネロー（点滴）の写真">
            <div class="med-card__head">
              <p class="med-card__name">サフネロー</p>
              <p class="med-card__generic">アニフロルマブ</p>
            </div>
            <div class="med-card__body">
              <p class="med-card__text">「I型インターフェロン」の受け皿にくっついて、SLEの病気の勢いをおさえる注射の薬です。今までの治療で十分に効かないときに、今の治療に足して使います。4週間に1回の点滴と、1週間に1回の皮下注射があります。</p>
              <a class="med-card__more" href="<?php echo esc_url( home_url( '/aboutmedicine/safneroo/' ) ); ?>">くわしく見る</a>
            </div>
          </div>
          <div class="med-card">
            <img class="med-card__img" src="<?= THEME_URI ?>/assets/images/medicine/tenteki.webp" alt="リツキサン（点滴）の写真">
            <div class="med-card__head">
              <p class="med-card__name">リツキサン</p>
              <p class="med-card__generic">リツキシマブ</p>
            </div>
            <div class="med-card__body">
              <p class="med-card__text">Bリンパ球の目印（CD20）にくっついて、Bリンパ球を減らす点滴の薬です。SLEでは、今までの治療で十分に効かないループス腎炎に使われます。</p>
              <a class="med-card__more" href="<?php echo esc_url( home_url( '/aboutmedicine/rituximab/' ) ); ?>">くわしく見る</a>
            </div>
          </div>
          <div class="med-card">
            <img class="med-card__img" src="<?= THEME_URI ?>/assets/images/medicine/akutemura.webp" alt="アクテムラの写真">
            <div class="med-card__head">
              <p class="med-card__name">アクテムラ</p>
              <p class="med-card__generic">トシリズマブ</p>
            </div>
            <div class="med-card__body">
              <p class="med-card__text">炎症を起こす「IL-6」の働きをおさえる注射の薬で、関節リウマチなどに使われます。点滴と皮下注射があります。患者向医薬品ガイドにSLEは書かれていません。</p>
              <a class="med-card__more" href="<?php echo esc_url( home_url( '/aboutmedicine/actemra/' ) ); ?>">くわしく見る</a>
            </div>
          </div>
        </div>
      </section>

      <section class="section" id="supportive">
        <h2 class="about-sle__title">
          対処療法の補助的な薬
        </h2>
        <p class="about-sle__text">
          骨を守る、血流をよくする、血小板を増やすなど、症状や副作用に合わせて使われる飲み薬です。
        </p>

        <div class="med-grid">
          <div class="med-card">
            <img class="med-card__img" src="<?= THEME_URI ?>/assets/images/medicine/rokaruto.webp" alt="ロカルトロールの写真">
            <div class="med-card__head">
              <p class="med-card__name">ロカルトロール</p>
              <p class="med-card__generic">カルシトリオール</p>
            </div>
            <div class="med-card__body">
              <p class="med-card__text">活性型ビタミンDの飲み薬です。骨粗しょう症や、慢性腎不全などでビタミンDの働きが足りないときの症状に使われます。血液のカルシウムの値を見ながら量を決めます。</p>
            </div>
          </div>
          <div class="med-card">
            <img class="med-card__img" src="<?= THEME_URI ?>/assets/images/medicine/arufaro.webp" alt="アルファロールの写真">
            <div class="med-card__head">
              <p class="med-card__name">アルファロール</p>
              <p class="med-card__generic">アルファカルシドール</p>
            </div>
            <div class="med-card__body">
              <p class="med-card__text">活性型ビタミンD3の飲み薬です。骨粗しょう症や、慢性腎不全などでビタミンDの働きが足りないときの症状に使われます。血液のカルシウムの値を見ながら量を決めます。</p>
            </div>
          </div>
          <div class="med-card">
            <img class="med-card__img" src="<?= THEME_URI ?>/assets/images/medicine/prosirin.webp" alt="プロサイリンの写真">
            <div class="med-card__head">
              <p class="med-card__name">プロサイリン</p>
              <p class="med-card__generic">ベラプロストナトリウム</p>
            </div>
            <div class="med-card__body">
              <p class="med-card__text">血液の流れをよくする飲み薬で、慢性動脈閉塞症による潰瘍・痛み・冷えや、原発性肺高血圧症に使われます。出血している人や、妊娠中の人は使えません。</p>
            </div>
          </div>
          <div class="med-card">
            <img class="med-card__img" src="<?= THEME_URI ?>/assets/images/medicine/bonaron.webp" alt="ボナロン経口ゼリーの写真">
            <div class="med-card__head">
              <p class="med-card__name">ボナロン経口ゼリー</p>
              <p class="med-card__generic">アレンドロン酸Naゼリー</p>
            </div>
            <div class="med-card__body">
              <p class="med-card__text">骨粗しょう症の薬です。週1回、朝起きたときに水（約180mL）と一緒に飲みます。飲んだあと少なくとも30分は横にならず、水以外の飲食やほかの薬もさけます。</p>
            </div>
          </div>
          <div class="med-card">
            <img class="med-card__img" src="<?= THEME_URI ?>/assets/images/medicine/rebo.webp" alt="レボレードの写真">
            <div class="med-card__head">
              <p class="med-card__name">レボレード</p>
              <p class="med-card__generic">エルトロンボパグ</p>
            </div>
            <div class="med-card__body">
              <p class="med-card__text">血小板を増やす飲み薬で、慢性特発性血小板減少性紫斑病や再生不良性貧血に使われます。1日1回、食事の前後2時間をさけた空腹のときに飲みます。</p>
            </div>
          </div>
          <div class="med-card">
            <img class="med-card__img" src="<?= THEME_URI ?>/assets/images/medicine/minodoron.webp" alt="ミノドロンの写真">
            <div class="med-card__head">
              <p class="med-card__name">ミノドロン</p>
              <p class="med-card__generic">ボノテオ錠・リカルボン錠</p>
            </div>
            <div class="med-card__body">
              <p class="med-card__text">骨粗しょう症の薬です。1日1回飲むタイプと、4週間に1回飲むタイプがあります。朝起きたときに水と一緒に飲み、少なくとも30分は横にならず、水以外の飲食やほかの薬もさけます。</p>
            </div>
          </div>
          <div class="med-card">
            <img class="med-card__img" src="<?= THEME_URI ?>/assets/images/medicine/risedoron.webp" alt="リセドロン酸Na錠の写真">
            <div class="med-card__head">
              <p class="med-card__name">リセドロン酸Na錠</p>
              <p class="med-card__generic">アクトネル・ベネット</p>
            </div>
            <div class="med-card__body">
              <p class="med-card__text">骨粗しょう症の薬です。1日1回・週1回・月1回に飲むタイプがあります。朝起きたときに水と一緒に飲み、少なくとも30分は横にならず、水以外の飲食やほかの薬もさけます。</p>
            </div>
          </div>
        </div>
      </section>

      <section class="section" id="topical">
        <h2 class="about-sle__title">
          皮膚に塗る薬
        </h2>
        <p class="about-sle__text">
          皮膚の保湿や炎症をおさえるために、患部に塗って使う外用薬です。
        </p>

        <div class="med-grid">
          <div class="med-card">
            <img class="med-card__img" src="<?= THEME_URI ?>/assets/images/medicine/hirudoido.webp" alt="ヒルドイドの写真">
            <div class="med-card__head">
              <p class="med-card__name">ヒルドイド</p>
              <p class="med-card__generic">ヘパリン類似物質</p>
            </div>
            <div class="med-card__body">
              <p class="med-card__text">乾燥肌（皮脂欠乏症）、しもやけ、ケロイド、血行障害による痛みや炎症などに使う塗り薬です。クリーム・ソフト軟膏・ローション・フォームがあります。血友病・血小板減少症・紫斑病など、血が止まりにくい病気の人は使えません。</p>
            </div>
          </div>
          <div class="med-card">
            <img class="med-card__img" src="<?= THEME_URI ?>/assets/images/medicine/antebeto.webp" alt="アンテベートの写真">
            <div class="med-card__head">
              <p class="med-card__name">アンテベート</p>
              <p class="med-card__generic">ベタメタゾン酪酸エステルプロピオン酸エステル</p>
            </div>
            <div class="med-card__body">
              <p class="med-card__text">皮膚の炎症をおさえるステロイドの塗り薬です。湿疹・皮膚炎、乾癬、慢性円板状エリテマトーデスなどに使われます。細菌・カビ・ウイルスなどによる皮膚の感染症には使えません。</p>
            </div>
          </div>
          <div class="med-card">
            <img class="med-card__img" src="<?= THEME_URI ?>/assets/images/medicine/purosuta.webp" alt="プロスタンディンの写真">
            <div class="med-card__head">
              <p class="med-card__name">プロスタンディン</p>
              <p class="med-card__generic">アルプロスタジル アルファデクス</p>
            </div>
            <div class="med-card__body">
              <p class="med-card__text">床ずれ（褥瘡）や、やけど・糖尿病などによる皮膚の潰瘍に使う軟膏です。出血している人、重い心不全の人、妊娠中の人は使えません。</p>
            </div>
          </div>
          <div class="med-card">
            <img class="med-card__img" src="<?= THEME_URI ?>/assets/images/medicine/protpic.webp" alt="プロトピックの写真">
            <div class="med-card__head">
              <p class="med-card__name">プロトピック</p>
              <p class="med-card__generic">タクロリムス水和物軟膏</p>
            </div>
            <div class="med-card__body">
              <p class="med-card__text">アトピー性皮膚炎の塗り薬です。ステロイドの塗り薬で効果が足りないときや、副作用で使えないときに使います。大人用（0.1%）は、1回5g（チューブ1本）までです。</p>
            </div>
          </div>
        </div>
        <p class="about-sle__text">
          カードの文は、患者向医薬品ガイドや電子添文（お薬の公式の説明書）をもとに書いています。くわしいページがあるお薬は、そのページの下に出典をのせています。使う量や回数は人によって違うので、必ず主治医・薬剤師の説明にしたがってください。
        </p>
        <div class="syutten_wrapper">
          <p>
            参考・出典（くわしいページがないお薬）<br>
            <a href="https://www.kegg.jp/medicus-bin/japic_med?japic_code=00001337" target="_blank" rel="noopener noreferrer">ロカルトロールカプセル 電子添文（KEGG MEDICUS）</a><br>
            <a href="https://www.kegg.jp/medicus-bin/japic_med?japic_code=00051577" target="_blank" rel="noopener noreferrer">アルファロール 電子添文（KEGG MEDICUS）</a><br>
            <a href="https://www.kegg.jp/medicus-bin/japic_med?japic_code=00013762" target="_blank" rel="noopener noreferrer">プロサイリン錠 電子添文（KEGG MEDICUS）</a><br>
            <a href="https://www.kegg.jp/medicus-bin/japic_med?japic_code=00061308" target="_blank" rel="noopener noreferrer">ボナロン経口ゼリー 電子添文（KEGG MEDICUS）</a><br>
            <a href="https://www.kegg.jp/medicus-bin/japic_med?japic_code=00059188" target="_blank" rel="noopener noreferrer">レボレード錠 電子添文（KEGG MEDICUS）</a><br>
            <a href="https://www.kegg.jp/medicus-bin/japic_med?japic_code=00056595" target="_blank" rel="noopener noreferrer">ボノテオ錠1mg 電子添文（KEGG MEDICUS）</a><br>
            <a href="https://www.kegg.jp/medicus-bin/japic_med?japic_code=00059759" target="_blank" rel="noopener noreferrer">ボノテオ錠50mg 電子添文（KEGG MEDICUS）</a><br>
            <a href="https://www.kegg.jp/medicus-bin/japic_med?japic_code=00048472" target="_blank" rel="noopener noreferrer">アクトネル錠2.5mg 電子添文（KEGG MEDICUS）</a><br>
            <a href="https://www.kegg.jp/medicus-bin/japic_med?japic_code=00052874" target="_blank" rel="noopener noreferrer">アクトネル錠17.5mg 電子添文（KEGG MEDICUS）</a><br>
            <a href="https://www.kegg.jp/medicus-bin/japic_med?japic_code=00061290" target="_blank" rel="noopener noreferrer">アクトネル錠75mg 電子添文（KEGG MEDICUS）</a><br>
            <a href="https://www.kegg.jp/medicus-bin/japic_med?japic_code=00070947" target="_blank" rel="noopener noreferrer">ヒルドイド 電子添文（KEGG MEDICUS）</a><br>
            <a href="https://www.kegg.jp/medicus-bin/japic_med?japic_code=00056326" target="_blank" rel="noopener noreferrer">アンテベート 電子添文（KEGG MEDICUS）</a><br>
            <a href="https://www.kegg.jp/medicus-bin/japic_med?japic_code=00051190" target="_blank" rel="noopener noreferrer">プロスタンディン軟膏 電子添文（KEGG MEDICUS）</a><br>
            <a href="https://www.info.pmda.go.jp/downfiles/ph/GUI/730155_2699709M1028_4_00G.pdf" target="_blank" rel="noopener noreferrer">プロトピック軟膏0.1% 患者向医薬品ガイド（2026年10月更新）</a>
          </p>
        </div>
      </section>

      <section class="category__wrapper bg-white section">
        <div class="category">
          タグ：
          <a href="<?php echo esc_url( oursle_tag_url( 'お薬' ) ); ?>">#お薬 </a>
          <a href="<?php echo esc_url( oursle_tag_url( 'ステロイド' ) ); ?>">#ステロイド </a>
          <a href="<?php echo esc_url( oursle_tag_url( '免疫抑制剤' ) ); ?>">#免疫抑制剤 </a>
          <a href="<?php echo esc_url( oursle_tag_url( '生物学的製剤' ) ); ?>">#生物学的製剤 </a>
          <a href="<?php echo esc_url( oursle_tag_url( 'プラケニル' ) ); ?>">#プラケニル </a>
          <a href="<?php echo esc_url( oursle_tag_url( '骨粗しょう症' ) ); ?>">#骨粗しょう症 </a>
          <a href="<?php echo esc_url( oursle_tag_url( '外用薬' ) ); ?>">#外用薬 </a>
        </div>
        <p class="up-dated__text">
          作成日・更新日 <time datetime="2026-12-21">2026.12.21</time>
        </p>
      </section>

      <img class="bg_blue_victor" src="<?= THEME_URI ?>/assets/images/background/bg-blue02.webp" alt="">

      <section class="pics bg-blue">
        <h2 class="pics__title">おすすめのページ</h2>
        <div class="pics__links">
          <a href="<?php echo esc_url( home_url( '/symptoms/' ) ); ?>" class="pics__left-link">
            <img class="thumbnail" src="<?= THEME_URI ?>/assets/images/thumbnails/thumbnail_shoujou.webp" alt="SLEの症状のサムネイル">
            <div class="button">
              <span>つづきを読む</span>
              <i class="fa-regular fa-circle-right fa-2xl" style="color: #71936d;"></i>
            </div>
          </a>
          <a href="<?php echo esc_url( home_url( '/diagnosis/' ) ); ?>" class="pics__right-link">
            <img class="thumbnail" src="<?= THEME_URI ?>/assets/images/thumbnails/thumbnail_sindan.webp" alt="SLEの診断のサムネイル">
            <div class="button">
              <span>つづきを読む</span>
              <i class="fa-regular fa-circle-right fa-2xl" style="color: #71936d;"></i>
            </div>
          </a>
        </div>
      </section>

      <section class="concern">
        <img class="concern__top-img" src="<?= THEME_URI ?>/assets/images/background/bg_green03.webp" alt="">
        <h3 class="concern__title">いま、気になること</h3>
        <p class="concern__text">気になる言葉を押すと関連ページに飛びます</p>
        <?php get_template_part( 'template-parts/concern-tags' ); ?>
      </section>

      
<?php get_footer();
