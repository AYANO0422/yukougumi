<section id="contactForm">
  <div class="container gx-5">
    <div class="row justify-content-center align-items-center gx-5">
      <div class="col-12">

      <div class="contactWrapper">


      <div class="formWrapper">
      <dl class="">
        <dt class="mincho">お問い合わせ内容 <span class="req">*</span></dt>
        <dd>
          <div class="radioBox">

						<?php echo do_shortcode('[mwform_radio name="genre" class="radioBtnItem" children="サービスについて,メディア取材について,その他" value="サービスについて" vertically="true"] ') ?>
          </div><!-- /.radioBox -->
        </dd>
      </dl>


      <dl class="">
        <dt class="mincho">会社名</dt>
        <dd><?php echo do_shortcode('[mwform_text name="company" placeholder="田中 太郎"]'); ?></dd>
      </dl>
      <dl class="">
        <dt class="mincho">お名前 <span class="req">*</span></dt>
        <dd><?php echo do_shortcode('[mwform_text name="name" placeholder="田中 太郎"]'); ?></dd>
      </dl>


      <dl class="">
        <dt class="mincho">メールアドレス <span class="req">*</span></dt>
        <dd><?php echo do_shortcode('[mwform_email name="email" placeholder="xxxxxxxx@examle.com"]'); ?></dd>
      </dl>

      <dl class="">
        <dt class="mincho">お電話番号 <span class="req">*</span></dt>
        <dd><?php echo do_shortcode('[mwform_text name="tel" placeholder="00-0000-0000"]'); ?></dd>
      </dl>
     
      <dl class="">
        <dt class="mincho">住所</dt>
        <dd><?php echo do_shortcode('[mwform_text name="address" placeholder="東京都文京区春日1-5-3-201"]'); ?></dd>
      </dl>

     
      <dl class="mb-3">
        <dt class="mincho">お問い合わせ内容 <span class="req">*</span></dt>
        <dd><?php echo do_shortcode('[mwform_textarea name="message" rows="8" placeholder="お問い合わせ内容をご記入くださいませ。"]'); ?></dd>
      </dl>
     



      <?php //echo do_shortcode('[mwform_hidden name="recaptcha-v3"]'); ?>
      <?php //echo do_shortcode('[mwform_error keys="recaptcha-v3"]'); ?>

      <div class="annoBox">
      内容を確認後、担当者より折り返しご連絡をさせていただきます。<br />
      お問い合わせ前に必ず当社の<a href="<?php echo esc_url(home_url("/privacy-policy/") ); ?>" target="_blank" rel="noopener noreferrer">プライバシーポリシー</a>をご一読ください。
      </div><!-- /.annoBox -->
  

      <div class="confirmBtnBox">
      <?php echo do_shortcode('[mwform_bconfirm class="formBtn ml-lg-0 mr-lg-auto" value="confirm"]<div class="inner">確認する</div><div class="arrow"></div>[/mwform_bconfirm]'); ?>
        <?php echo do_shortcode('[mwform_bback class="formBtn back" value="back"]<div class="inner">戻る</div><div class="arrow"></div>[/mwform_bback]'); ?>
        <?php echo do_shortcode(' [mwform_bsubmit class="formBtn" name="send" value="send"]<div class="inner">送信する</div><div class="arrow"></div>[/mwform_bsubmit]'); ?>
            </div>

      </div><!-- /.formWrapper -->


      </div><!-- /.contactWrapper -->    

            
      </div><!-- /.col-12 -->
    </div><!-- /.row -->
  </div><!-- /.container -->
</section><!-- /#contactForm -->