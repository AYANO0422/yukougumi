<?php 
  $the_theme = wp_get_theme();
  $version = "?ver=".$the_theme->get( 'Version' );
?>

<section id="contactSection">
  <div class="container">
    <div class="row justify-content-center align-items-center">
      <div class="col-12">
        <a class="contactBtnWrapper" href="<?php echo esc_url(home_url("/contact/") ); ?>">
          <div class="inner mincho">
            <h4 class="contactTitle">CONTACT</h4><!-- /.contactTitle -->
            <div class="dscBox">まずはお気軽にお問い合わせください</div><!-- / -->
          </div><!-- /.inner -->
          <div class="arrow">
            <svg width="60" height="60" viewBox="0 0 60 60">
              <g transform="translate(0.162)">
                <g transform="translate(-0.162)" fill="#b73a5a" stroke="#b73a5a" stroke-width="3">
                  <circle cx="30" cy="30" r="30" stroke="none" />

                </g>
                <path d="M2521.6,2802.04h24.864l-7.628-8.588" transform="translate(-2504.103 -2767.952)" fill="none" stroke="#fdfdfd" stroke-width="3" />
              </g>
            </svg>
          </div><!-- /.arrow -->
        </a><!-- /.contactSectionWrapper -->
      </div><!-- /.col-12 -->
    </div><!-- /.row -->
  </div><!-- /.container -->
</section><!-- /#contactSection -->