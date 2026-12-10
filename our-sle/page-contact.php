<?php
/**
 * お問い合わせ
 * 元ファイル: contact.php
 * 送信処理は functions.php の oursle_handle_contact() が行います。
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // 直接アクセス禁止
}
$GLOBALS['oursle_center_id'] = 'contact';
get_header();

$contact = isset( $GLOBALS['oursle_contact'] ) ? $GLOBALS['oursle_contact'] : array( 'errors' => array(), 'old' => array(), 'sent' => false, 'mode' => 'input' );
$errors  = $contact['errors'];
$old     = $contact['old'];
$mode    = isset( $contact['mode'] ) ? $contact['mode'] : 'input';

/** 入力値の安全な出力 */
$old_val = function ( $key ) use ( $old ) {
	return isset( $old[ $key ] ) ? esc_attr( $old[ $key ] ) : '';
};
?>
      <section class="center__wrapper" aria-label="デスクトップ用ヘッダー">
        <ul class="breadcrumb__list">
          <li class="breadcrumb__item"><a class="breadcrumb__link" href="<?php echo esc_url( home_url( '/' ) ); ?>">トップページ</a></li>
          <li class="breadcrumb__item">お問い合わせ</li>
        </ul>
        <a class="logo__link pc_only" href="<?php echo esc_url( home_url( '/' ) ); ?>">
          <img class="logo" src="<?= THEME_URI ?>/assets/images/logo.webp" alt="<?php bloginfo( 'name' ); ?>">
        </a>
        <h1 class="title">お問い合わせ・ご相談</h1>
      </section>

      <?php if ( 'sent' === $mode ) : ?>
      <section class="sec01">
        <div class="sec01__flex">
          <div class="sec01__flex-item">入力</div>
          <span>
            <svg width="20" height="24" viewBox="0 0 20 24">
              <polygon points="0,0 20,12 0,24" fill="#fff" stroke="#A5FF9F" stroke-width="2" />
            </svg>
          </span>
          <div class="sec01__flex-item">確認</div>
          <span>
            <svg width="20" height="24" viewBox="0 0 20 24">
              <polygon points="0,0 20,12 0,24" fill="#fff" stroke="#A5FF9F" stroke-width="2" />
            </svg>
          </span>
          <div class="sec01__flex-item active">送信</div>
        </div>
      </section>
      <section class="sec02">
        <p class="title__text">お問い合わせありがとうございました。</p>
        <p>内容を確認のうえ、5日以内（土日祝日以外）にご返信を心がけております。<br>
        万一返信が届かない場合は、迷惑メール設定をご確認のうえ、再度お送りくださいませ。</p>
        <a class="button contact__button" href="<?php echo esc_url( home_url( '/' ) ); ?>">
          <span>トップへ戻る</span>
          <i class="fa-regular fa-circle-right fa-2xl" style="color: #71936d;"></i>
        </a>
      </section>

      <?php elseif ( 'confirm' === $mode ) : ?>
      <section class="sec01">
        <p class="title__text">ご入力内容をご確認のうえ、よろしければ「送信する」ボタンを押してください。</p>
        <div class="sec01__flex">
          <div class="sec01__flex-item">入力</div>
          <span>
            <svg width="20" height="24" viewBox="0 0 20 24">
              <polygon points="0,0 20,12 0,24" fill="#fff" stroke="#A5FF9F" stroke-width="2" />
            </svg>
          </span>
          <div class="sec01__flex-item active">確認</div>
          <span>
            <svg width="20" height="24" viewBox="0 0 20 24">
              <polygon points="0,0 20,12 0,24" fill="#fff" stroke="#A5FF9F" stroke-width="2" />
            </svg>
          </span>
          <div class="sec01__flex-item">送信</div>
        </div>
      </section>

      <section class="sec02 confirm">
        <?php if ( ! empty( $errors['_'] ) ) : ?>
          <p class="form__error" style="color:#d33;"><?php echo esc_html( $errors['_'] ); ?></p>
        <?php endif; ?>

        <table>
          <tr><th>お名前</th><td><?php echo esc_html( $old['name'] ); ?></td></tr>
          <tr><th>メールアドレス</th><td><?php echo esc_html( $old['email'] ); ?></td></tr>
          <tr><th>件名</th><td><?php echo '' !== $old['title'] ? esc_html( $old['title'] ) : '（なし）'; ?></td></tr>
          <tr><th>メッセージ</th><td><?php echo nl2br( esc_html( $old['message'] ) ); ?></td></tr>
        </table>

        <?php // novalidate の理由は入力画面のフォームのコメントを参照。 ?>
        <form action="<?php echo esc_url( get_permalink() ); ?>" method="post" class="form" novalidate>
          <?php wp_nonce_field( 'oursle_contact', 'oursle_contact_nonce' ); ?>
          <input type="hidden" name="contact_name" value="<?php echo $old_val( 'name' ); ?>">
          <input type="hidden" name="contact_email" value="<?php echo $old_val( 'email' ); ?>">
          <input type="hidden" name="contact_title" value="<?php echo $old_val( 'title' ); ?>">
          <input type="hidden" name="contact_message" value="<?php echo $old_val( 'message' ); ?>">
          <?php // reCAPTCHA の通過証を引き継ぎ、送信時に再検証する。 ?>
          <input type="hidden" name="contact_recaptcha_pass" value="<?php echo $old_val( 'recaptcha_pass' ); ?>">
          <input type="hidden" name="contact_recaptcha_time" value="<?php echo $old_val( 'recaptcha_time' ); ?>">

          <button type="submit" name="oursle_step" value="edit" class="button contact__button back">
            <i class="fa-regular fa-circle-left fa-2xl" style="color: #71936d;"></i>
            <span>修正する</span>
          </button>
          <button type="submit" name="oursle_step" value="send" class="button contact__button">
            <span>送信する</span>
            <i class="fa-regular fa-circle-right fa-2xl" style="color: #71936d;"></i>
          </button>
        </form>
      </section>

      <?php else : ?>
      <section class="sec01">
        <p class="title__text">ご相談やホームページのご感想などお気軽にお問い合わせくださいませ。</p>
        <div class="sec01__flex">
          <div class="sec01__flex-item active">入力</div>
          <span>
            <svg width="20" height="24" viewBox="0 0 20 24">
              <polygon points="0,0 20,12 0,24" fill="#fff" stroke="#A5FF9F" stroke-width="2" />
            </svg>
          </span>
          <div class="sec01__flex-item">確認</div>
          <span>
            <svg width="20" height="24" viewBox="0 0 20 24">
              <polygon points="0,0 20,12 0,24" fill="#fff" stroke="#A5FF9F" stroke-width="2" />
            </svg>
          </span>
          <div class="sec01__flex-item">送信</div>
        </div>
      </section>

      <section class="sec02">
        <?php if ( ! empty( $errors ) ) : ?>
          <p class="form__error-summary" style="color:#d33; font-weight:bold;">入力内容にエラーがあります。ご確認ください。</p>
        <?php endif; ?>
        <?php if ( ! empty( $errors['_'] ) ) : ?>
          <p class="form__error" style="color:#d33;"><?php echo esc_html( $errors['_'] ); ?></p>
        <?php endif; ?>
        <?php
        /*
         * novalidate を付けてブラウザ標準の必須チェックを止め、検証は
         * functions.php の oursle_handle_contact() に一本化している。
         * 標準の検証は、対象の入力欄が固定ヘッダーに隠れていたり画面外に
         * あったりすると吹き出しを出せず、送信を無言で拒否する。スマホでは
         * 「ボタンを押しても何も起きない」状態になり原因もわからないため。
         * required 属性は支援技術向けの意味付けとして残してある。
         */
        ?>
        <form action="<?php echo esc_url( get_permalink() ); ?>" method="post" class="form" novalidate>
          <?php wp_nonce_field( 'oursle_contact', 'oursle_contact_nonce' ); ?>
          <input type="hidden" name="oursle_step" value="confirm">
          <?php
          /*
           * スパム対策（人間には見えない項目。入力されていたらbotとみなす）。
           * 画面外へ飛ばす方法（position:absolute; left:-9999px）はブラウザから
           * 「見えている入力欄」に見えるため、スマホの自動入力が値を入れてしまい
           * 人間の送信まで弾かれることがある。hidden で完全に隠しておく。
           * name も website のような推測されやすい名前は避ける。
           */
          ?>
          <input type="text" name="contact_hp_note" tabindex="-1" autocomplete="off" value="" hidden>

          <label for="name">お名前（必須事項）</label>
          <?php if ( ! empty( $errors['name'] ) ) : ?>
            <p class="form__error" style="color:#d33; margin:0;"><?php echo esc_html( $errors['name'] ); ?></p>
          <?php endif; ?>
          <input type="text" id="name" name="contact_name" value="<?php echo $old_val( 'name' ); ?>" required>

          <label for="email">メールアドレス（必須事項）</label>
          <?php if ( ! empty( $errors['email'] ) ) : ?>
            <p class="form__error" style="color:#d33; margin:0;"><?php echo esc_html( $errors['email'] ); ?></p>
          <?php endif; ?>
          <input type="email" name="contact_email" id="email" value="<?php echo $old_val( 'email' ); ?>" required>

          <label for="title">件名</label>
          <?php if ( ! empty( $errors['title'] ) ) : ?>
            <p class="form__error" style="color:#d33; margin:0;"><?php echo esc_html( $errors['title'] ); ?></p>
          <?php endif; ?>
          <input type="text" name="contact_title" id="title" value="<?php echo $old_val( 'title' ); ?>">

          <label for="message">メッセージ（必須事項）</label>
          <?php if ( ! empty( $errors['message'] ) ) : ?>
            <p class="form__error" style="color:#d33; margin:0;"><?php echo esc_html( $errors['message'] ); ?></p>
          <?php endif; ?>
          <textarea name="contact_message" id="message" rows="4" required><?php echo esc_textarea( isset( $old['message'] ) ? $old['message'] : '' ); ?></textarea>

          <?php if ( oursle_recaptcha_enabled() ) : ?>
            <label>認証（必須事項）</label>
            <?php if ( ! empty( $errors['recaptcha'] ) ) : ?>
              <p class="form__error" style="color:#d33; margin:0;"><?php echo esc_html( $errors['recaptcha'] ); ?></p>
            <?php endif; ?>
            <div class="g-recaptcha" data-sitekey="<?php echo esc_attr( oursle_recaptcha_site_key() ); ?>"></div>
          <?php endif; ?>

          <button type="submit" class="button contact__button">
            <span>確認画面へ</span>
            <i class="fa-regular fa-circle-right fa-2xl" style="color: #71936d;"></i>
          </button>
        </form>
        <p>お問い合わせのご返信は5日以内(土日祝日以外)を心がけております。お客様のご利用環境、また迷惑メール対策等の設定により、お返事が届かない場合があります。7日経過しても返信のない場合、大変お手数をおかけしますが再度お送りいただくよう、お願い申し上げます。</p>
      </section>
      <?php endif; ?>
<?php get_footer();
