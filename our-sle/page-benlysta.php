<?php
/**
 * ベンリスタ | SLE（全身性エリテマトーデス）を患者目線でやさしく解説
 * 固定ページのスラッグ: benlysta（親ページ: お薬について aboutmedicine）
 * 元ファイル: 前サイトの page-benlysta.php（内容は下の出典で確かめて直した）
 *
 * 出典: ベンリスタ皮下注 患者向医薬品ガイド（2026年4月更新, PMDA）
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // 直接アクセス禁止
}
$GLOBALS['oursle_center_id'] = 'aboutmedicine';
$GLOBALS['oursle_center_class'] = 'diagnosis center__column';
get_header();

/**
 * もくじの1行を出力する。
 *
 * @param string $id    飛び先の id。
 * @param string $label 表示する文字。
 */
$oursle_index_item = static function ( $id, $label ) {
	?>
            <li class="index__item">
              <a class="index__link" href="#<?php echo esc_attr( $id ); ?>">
                <div class="index__title"><?php echo esc_html( $label ); ?></div>
                <div class="section__button">
                  <svg viewBox="0 0 24 24" width="20" height="20">
                    <line x1="12" y1="6" x2="12" y2="18" />
                    <polyline points="9 15 12 18 15 15" />
                  </svg>
                </div>
              </a>
            </li>
	<?php
};
?>
      <section class="center__wrapper" aria-label="デスクトップ用ヘッダー">
        <ul class="breadcrumb__list">
          <li class="breadcrumb__item"><a class="breadcrumb__link" href="<?php echo esc_url( home_url( '/' ) ); ?>">トップページ</a></li>
          <li class="breadcrumb__item"><a class="breadcrumb__link" href="<?php echo esc_url( home_url( '/menu-check/' ) ); ?>">調べたいこと</a></li>
          <li class="breadcrumb__item"><a class="breadcrumb__link" href="<?php echo esc_url( home_url( '/aboutmedicine/' ) ); ?>">お薬について</a></li>
          <li class="breadcrumb__item">ベンリスタ</li>
        </ul>
        <a class="logo__link pc_only" href="<?php echo esc_url( home_url( '/' ) ); ?>">
          <img class="logo" src="<?= THEME_URI ?>/assets/images/logo.webp" alt="わたしたちのSLE">
        </a>
        <h1 class="title">ベンリスタ</h1>
      </section>

      <section class="sec01">
        <p class="subtitle">
          ベンリスタの効果・使い方・注射する場所・注意点をまとめました。<br>
          使う量や回数は人によって違います。必ず主治医・薬剤師の説明にしたがってください。
        </p>
        <div class="med-grid med-grid--single">
          <div class="med-card med-card--wide">
            <img class="med-card__img" src="<?= THEME_URI ?>/assets/images/medicine/benrista.webp" alt="ベンリスタの写真">
            <div class="med-card__info">
              <div class="med-card__head">
                <p class="med-card__kind">生物学的製剤（皮下注射・点滴）</p>
                <p class="med-card__name">ベンリスタ</p>
                <p class="med-card__generic">ベリムマブ</p>
              </div>
              <div class="med-card__body">
                <p class="med-card__text">ステロイドや免疫抑制剤で治療しても病気の勢いが残るときに、今の治療に足して使う薬です。</p>
              </div>
            </div>
          </div>
        </div>
        <div class="index">
          <h2 class="index__title">もくじ</h2>
          <ul>
            <?php
            $oursle_index_item( 'about', 'どんな薬？' );
            $oursle_index_item( 'usage', '使い方' );
            $oursle_index_item( 'place', '注射する場所と、痛みをやわらげるコツ' );
            $oursle_index_item( 'before', '使う前に確認すること' );
            $oursle_index_item( 'during', '使っている間に気をつけること' );
            $oursle_index_item( 'side-effects', '気をつけたい副作用' );
            $oursle_index_item( 'storage', '保管と捨て方' );
            ?>
          </ul>
        </div>
      </section>

      <section class="section" id="about">
        <h2 class="about-sle__title">どんな薬？</h2>
        <p class="about-sle__text">
          ベンリスタ（一般名：ベリムマブ）は、「生物学的製剤」という種類の注射薬です。<br>
          血液の中にある「Bリンパ球刺激因子（BLyS）」というたんぱく質にくっついて、SLEの病気の勢いをおさえ、症状をよくします。
        </p>
        <p class="about-sle__text">
          ・ステロイドや免疫抑制剤で治療しても、病気の勢いが残っている人に、今の治療に足して使います。<br>
          ・ふつうは、使い始めてから6か月以内に効果が出てきます。6か月使っても効果がないときは、続けるかどうかを主治医と相談します。<br>
          ・病気を完全に治す薬ではありません。<br>
          ・この薬との関係ははっきりしていませんが、使っている人に悪性腫瘍が見つかったという報告があります。
        </p>
      </section>

      <section class="section" id="usage">
        <h2 class="about-sle__title">使い方</h2>
        <p class="about-sle__text">
          ベンリスタには、病院で受ける<span class="bold">点滴</span>と、皮膚の下に打つ<span class="bold">皮下注射</span>があります。<br>
          皮下注射には、ボタンを押すだけで打てる「オートインジェクター」と、注射器の形をした「シリンジ」があります。病院で打ち方を教わったあとは、家で自分で打つこと（自己注射）もできます。
        </p>
        <h3 class="bold">皮下注射の量と回数</h3>
        <p class="about-sle__text">
          ・大人は、ふつう1本を1週間に1回打ちます。<br>
          ・5歳以上の子どもは、体重によって1週間に1回か、2週間に1回になります。<br>
          ・点滴から皮下注射に変えるときは、最後の点滴から1〜4週間後に始めます。<br>
          量や回数は主治医が決めます。自分の判断でやめたり、量を変えたりしないでください。
        </p>
        <h3 class="bold">打ち忘れたとき</h3>
        <p class="about-sle__text">
          ・2回分を一度に打たないでください。<br>
          ・気がついたときに、1回分を打ちます。<br>
          ・そのあとは、もとの曜日に戻すか、その日から1週間に1回（子どもは決められた間隔）で打ちます。
        </p>
      </section>

      <section class="section" id="place">
        <h2 class="about-sle__title">注射する場所と、痛みをやわらげるコツ</h2>
        <p class="about-sle__text">
          ・打つ場所は、<span class="bold">お腹</span>か<span class="bold">太もも</span>です。<br>
          ・毎回、同じ場所に打たないようにします。<br>
          ・皮膚が敏感なところ、内出血しているところ、赤くなっているところ、硬くなっているところには打ちません。<br>
          ・やせていて太ももの脂肪がとても少ない人は、太ももではなくお腹に打ちます。<br>
          どこに打つかは、主治医と相談して決めましょう。
        </p>
        <h3 class="bold">痛みをやわらげるコツ</h3>
        <p class="about-sle__text">
          ・打つ前に冷蔵庫から箱ごと出して、30分ほど置いて常温に戻します。冷たいままより、痛みや不快感がやわらぐことがあります。<br>
          ・電子レンジやお湯などで温めたり、直射日光の当たるところに置いたりしないでください。<br>
          ・12時間以上、常温に置いたままになったものは使わないでください。<br>
          ・打ったあとは、注射したところをもまずに、軽くおさえます。
        </p>
        <p class="about-sle__text">
          ほかの患者さんの「痛み対策」の工夫は、あるあるアンケート第3回のQ3にまとめています。
        </p>
        <a class="button contact__button" href="<?php echo esc_url( home_url( '/enquete03/' ) ); ?>">
          <span>アンケート第3回を見る</span>
          <i class="fa-regular fa-circle-right fa-2xl" style="color: #71936d;"></i>
        </a>
      </section>

      <section class="section" id="before">
        <h2 class="about-sle__title">使う前に確認すること</h2>
        <h3 class="bold">使えない人</h3>
        <p class="about-sle__text">
          ・前にベンリスタに含まれる成分で、アレルギーのような反応（過敏症）が出たことがある人<br>
          ・重い感染症にかかっている人<br>
          ・治療が必要な結核にかかっている人
        </p>
        <h3 class="bold">使う前に、主治医に伝えてほしい人</h3>
        <p class="about-sle__text">
          ・感染症にかかっている、またはその疑いがある人<br>
          ・結核にかかったことがある、またはその疑いがある人<br>
          ・B型肝炎ウイルスを持っている、または前に感染したことがある人<br>
          ・うつ病・うつ状態がある（あった）人、死にたいと強く思ったことがある人<br>
          ・間質性肺炎にかかったことがある人<br>
          ・妊娠している、または妊娠しているかもしれない人<br>
          ・授乳中の人
        </p>
        <h3 class="bold">使う前の検査</h3>
        <p class="about-sle__text">
          自己抗体があるかどうかの血液検査、結核の検査（胸のレントゲンなど）、B型肝炎ウイルスの血液検査をしてから使い始めます。
        </p>
      </section>

      <section class="section" id="during">
        <h2 class="about-sle__title">使っている間に気をつけること</h2>
        <p class="about-sle__text">
          ・<span class="bold">感染症</span>：かかりやすくなることがあります。熱、寒気、体のだるさが出たら、すぐに主治医に連絡しましょう。<br>
          ・<span class="bold">結核</span>：咳が続く、寝汗、体重が減る、微熱などがあれば、すぐに主治医へ。使っている間は、定期的に胸のレントゲンなどの検査をします。<br>
          ・<span class="bold">B型肝炎</span>：B型肝炎ウイルスを持っている人や、前に感染したことがある人は、ウイルスがまた活発になることがあるため、定期的に血液検査をします。体のだるさ、吐き気、食欲がない、白目や皮膚が黄色くなる、尿の色が濃いなどがあれば、すぐに主治医に連絡してください。<br>
          ・<span class="bold">生ワクチン</span>：使っている間は、BCG・はしか・風疹・水ぼうそう・おたふくかぜなどの生ワクチンは打てません。必要なときは主治医に相談してください。<br>
          ・<span class="bold">気持ちの変化</span>：うつ状態や、死にたい気持ちになることがあります。眠れない、不安が強いなどの変化があれば、すぐに主治医に連絡してください。<br>
          ・<span class="bold">妊娠・授乳</span>：妊娠している人、妊娠を希望する人、授乳中の人は、主治医に相談してください。妊娠を希望してベンリスタをやめるときは、やめてから少なくとも4か月間は避妊が必要です。<br>
          ・<span class="bold">ほかの病院・薬局</span>：ほかの病院にかかるときや、薬局で薬を買うときは、ベンリスタを使っていることを伝えましょう。
        </p>
      </section>

      <section class="section" id="side-effects">
        <h2 class="about-sle__title">気をつけたい副作用</h2>
        <p class="about-sle__text">
          次のような重い副作用が出ることがあります。いくつかの症状が同じころに出たときは、すぐに主治医か薬剤師に相談してください。
        </p>
        <h3 class="bold">重いアレルギー反応（過敏症）</h3>
        <p class="about-sle__text">
          寒気、ふらつき、汗、発熱、意識がぼんやりする、唇のまわりのはれ、息苦しさ、かゆみ、じんましん、発疹など。<br>
          あとから遅れて出ることもあります（全身のかゆみ、声が出にくい、くしゃみ、のどのかゆみ、動悸など）。
        </p>
        <h3 class="bold">感染症</h3>
        <p class="about-sle__text">発熱、寒気、体のだるさ</p>
        <h3 class="bold">進行性多巣性白質脳症（PML）</h3>
        <p class="about-sle__text">けいれん、意識がぼんやりする・なくなる、しゃべりにくい、物忘れ、手足のまひ</p>
        <h3 class="bold">間質性肺炎</h3>
        <p class="about-sle__text">咳、息切れ、息苦しさ、発熱</p>
        <h3 class="bold">うつ病・死にたい気持ち</h3>
        <p class="about-sle__text">うつ状態が長く続いて毎日の生活に困る、死にたいと考える</p>
        <p class="about-sle__text">
          自分で注射したあとに副作用かもしれない症状が出たときや、注射を続けられないと感じたときは、使うのをやめて、主治医か薬剤師に連絡してください。
        </p>
      </section>

      <section class="section" id="storage">
        <h2 class="about-sle__title">保管と捨て方</h2>
        <p class="about-sle__text">
          ・冷蔵庫（2〜8℃）で、凍らせないように保管します。光にも当てないようにします。<br>
          ・子どもの手の届かないところに置きましょう。<br>
          ・ほかの人に渡してはいけません。余ったときは、病院や薬局に相談してください。<br>
          ・使い終わったオートインジェクターやシリンジは、病院の指示どおりに捨てます。
        </p>
        <p class="about-sle__text">
          <span class="under_line">※このページは一般的な情報です。くわしくは、主治医・薬剤師に相談してください。</span>
        </p>
        <div class="syutten_wrapper">
          <p>
            参考・出典<br>
            <a href="https://www.info.pmda.go.jp/downfiles/ph/GUI/340278_3999445G1027_1_00G.pdf" target="_blank" rel="noopener noreferrer">ベンリスタ皮下注 患者向医薬品ガイド（2026年4月更新）</a><br>
            <a href="https://www.pmda.go.jp/RMP/www/340278/d3b97440-7458-48f1-90e8-b416ebca1ad0/340278_3999445D1020_02_003RMPm.pdf" target="_blank" rel="noopener noreferrer">ベンリスタ皮下注 オートインジェクターの使い方（PMDA 掲載資料）</a>
          </p>
        </div>
      </section>

      <section class="category__wrapper bg-white section">
        <div class="category">
          タグ：
          <a href="<?php echo esc_url( oursle_tag_url( 'お薬' ) ); ?>">#お薬 </a>
          <a href="<?php echo esc_url( oursle_tag_url( '生物学的製剤' ) ); ?>">#生物学的製剤 </a>
          <a href="<?php echo esc_url( oursle_tag_url( 'ベンリスタ' ) ); ?>">#ベンリスタ </a>
          <a href="<?php echo esc_url( oursle_tag_url( '自己注射' ) ); ?>">#自己注射 </a>
        </div>
        <p class="up-dated__text">
          作成日・更新日 <time datetime="2026-12-21">2026.12.21</time>
        </p>
      </section>

      <img class="bg_blue_victor" src="<?= THEME_URI ?>/assets/images/background/bg-blue02.webp" alt="">

      <section class="pics bg-blue">
        <h2 class="pics__title">おすすめのページ</h2>
        <div class="pics__links">
          <a href="<?php echo esc_url( home_url( '/treatment/' ) ); ?>" class="pics__left-link">
            <img class="thumbnail" src="<?= THEME_URI ?>/assets/images/thumbnails/thumbnail_kusuri.webp" alt="SLEの治療のサムネイル">
            <div class="button">
              <span>つづきを読む</span>
              <i class="fa-regular fa-circle-right fa-2xl" style="color: #71936d;"></i>
            </div>
          </a>
          <a href="<?php echo esc_url( home_url( '/enquete03/' ) ); ?>" class="pics__right-link">
            <img class="thumbnail" src="<?= THEME_URI ?>/assets/images/thumbnails/thumbnail_anke-to3.webp" alt="あるあるアンケート第3回のサムネイル">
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
