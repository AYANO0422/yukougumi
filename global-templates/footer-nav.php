<footer class="footer">

  <!-- ========================================
       採用情報
  ======================================== -->
  <div class="footerRecruit">
    <div class="container-fluid px-0">
      <div class="row g-0">

        <!-- 採用情報 -->
        <div class="col-12 col-md-4">
          <a href="/recruit/" class="footerRecruit__item footerRecruit__item--recruit">
            <div class="footerRecruit__inner">
              <span class="footerRecruit__title">採用情報</span>
              <span class="footerRecruit__text">ホームページから応募する</span>
            </div><!-- /.footerRecruit__inner -->
          </a>
        </div><!-- /.col-12 col-md-4 -->

        <!-- 新卒採用 -->
        <div class="col-12 col-md-4">
          <a href="/recruit/new-graduate/" class="footerRecruit__item">
            <div class="footerRecruit__inner">
              <div class="footerRecruit__logo">
			  	<img
                  src="<?php echo get_stylesheet_directory_uri(); ?>/assets/common/img/logo_re.svg"
                  alt="Re就活 キャンパス"
              	>
              </div><!-- /.footerRecruit__logo -->

              <span class="footerRecruit__text">
                新卒採用
              </span>
            </div><!-- /.footerRecruit__inner -->
          </a>
        </div><!-- /.col-12 col-md-4 -->

        <!-- 中途採用 -->
        <div class="col-12 col-md-4">
          <a href="/recruit/career/" class="footerRecruit__item">
            <div class="footerRecruit__inner">
              <div class="footerRecruit__logo footerRecruit__logo--en">
			  	      <img
                  src="<?php echo get_stylesheet_directory_uri(); ?>/assets/common/img/logo_en.svg"
                  alt="エン転職"
              	>
              </div>
              <span class="footerRecruit__text">
                中途採用
              </span>
            </div><!-- /.footerRecruit__inner -->
          </a>
        </div><!-- /.col-12 col-md-4 -->

      </div><!-- /.row -->
    </div><!-- /.container-fluid -->
  </div><!-- /.footerRecruit -->


  <!-- ========================================
       メインフッター
  ======================================== -->
  <div class="footerMain">
    <div class="container">
      <div class="row">
        <div class="col-12 col-lg-5">
          <div class="footerCompany">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>"
               class="footerCompany__logo">
              <img
                src="<?php echo get_stylesheet_directory_uri(); ?>/assets/common/img/logo_w.svg"
                alt="株式会社 友興組"
              >
            </a>
            <address class="footerCompany__address">
              〒654-0121　神戸市須磨区妙法寺字古刹1125-1
            </address>
            <div class="footerCompany__tel">
              <span class="footerCompany__telIcon">
			  	      <img
                  src="<?php echo get_stylesheet_directory_uri(); ?>/assets/common/img/icon_tel.svg"
                  alt="tel"
                >
			        </span>
              <a href="tel:0787415800">
                078-741-5800
              </a>
              <span class="footerCompany__hours">
                【受付時間】9:00〜17:00
              </span>
            </div><!-- /.footerCompany__tel -->

            <div class="footerCompany__sns">
              <a href="https://www.instagram.com/yuukougumi/" target="_blank" rel="noopener">
			  	      <img
                  src="<?php echo get_stylesheet_directory_uri(); ?>/assets/common/img/icon_insta.svg"
                  alt="instagram"
              	>
              </a>
              <a href="https://www.facebook.com/people/%E5%8F%8B%E8%88%88%E7%B5%84%E6%9C%AC%E7%A4%BE/pfbid033XYUiY3gDDuw49PDm2KgPJwgkiPr5CxKBcAfC15qQKFrAgHSnniUNBSJysYsfXi2l/" target="_blank" rel="noopener">
			  	      <img
                  src="<?php echo get_stylesheet_directory_uri(); ?>/assets/common/img/icon_facebook.svg"
                  alt="facebook"
              	>
              </a>
            </div><!-- /.footerCompany__sns -->

            <a href="/contact/" class="footerCompany__button">
              <span>お問い合わせ</span>
            </a>
            <a href="/download/" class="footerCompany__button">
              <span class="footerCompany__downloadIcon">
			  	<img
                  src="<?php echo get_stylesheet_directory_uri(); ?>/assets/common/img/icon_dl.svg"
                  alt="download"
              	>
			  </span>
              <span>各種資料ダウンロード</span>
            </a>
            <p class="footerCompany__note">
              当社指定の請求書等、必要書類は<br>
              こちらのページよりダウンロードくださいませ。
            </p>
          </div><!-- /.footerCompany -->
        </div><!-- /.col-12 col-lg-5 -->

        <div class="col-12 col-lg-7">
          <div class="footerNav">
            <ul class="footerNav__list">
              <li>
                <a href="/"><span class="footerNav__arrow">›</span>ホーム</a>
              </li>
              <li>
              <a href="<?php echo esc_url( home_url( '/company/' ) ); ?>"><span class="footerNav__arrow">›</span>当社について</a>
                <ul>
                  <li>
                   <a href="<?php echo esc_url( home_url( '/company/vision/' ) ); ?>">経営理念・代表紹介</a>
                  </li>
                  <li>
                   <a href="<?php echo esc_url( home_url( '/company/features/' ) ); ?>">当社の特徴</a>
                  </li>
                  <li>
                   <a href="<?php echo esc_url( home_url( '/company/aboutus/' ) ); ?>">会社概要・アクセス</a>
                  </li>
                  <li>
                   <a href="<?php echo esc_url( home_url( '/company/history/' ) ); ?>">沿革</a>
                  </li>
                  <li>
                   <a href="<?php echo esc_url( home_url( '/company/initiatives/' ) ); ?>">当社の取り組み</a>
                  </li>
                </ul>
              </li>
              <li>
              <a href="<?php echo esc_url( home_url( '/news/' ) ); ?>"><span class="footerNav__arrow">›</span>お知らせ</a>
              </li>
              <li>
               <a href="<?php echo esc_url( home_url( '/works/' ) ); ?>"><span class="footerNav__arrow">›</span>施工実績</a>
              </li>
              <li>
              <a href="<?php echo esc_url( home_url( '/equipment/' ) ); ?>"><span class="footerNav__arrow">›</span>保有機器</a>
              </li>
              <li>
              <a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>"><span class="footerNav__arrow">›</span>ブログ</a>
              </li>
            </ul><!-- /.footerNav__list -->


            <ul class="footerNav__list">
              <li>
              <a href="<?php echo esc_url( home_url( '/service/' ) ); ?>"><span class="footerNav__arrow">›</span>事業案内</a>
                <ul>
                  <li>
                  <a href="<?php echo esc_url( home_url( '/service/civil/' ) ); ?>">土木事業</a>
                  </li>
                  <li>
                  <a href="<?php echo esc_url( home_url( '/service/architecture/' ) ); ?>">建築事業</a>
                  </li>
                  <li>
                  <a href="<?php echo esc_url( home_url( '/service/horse/' ) ); ?>">馬事事業</a>
                  </li>
                </ul>
              </li>
              <li>
                <a href="<?php echo esc_url( home_url( '/recruit/' ) ); ?>">
                  <span class="footerNav__arrow">›</span>採用情報</a>
                <ul>
                  <li>
                    <a href="/recruit/interview/">社員インタビュー</a>
                  </li>
                  <li>
                    <a href="/recruit/company/">社内風景</a>
                  </li>
                  <li>
                    <a href="/recruit/flow/">採用の流れ</a>
                  </li>
                  <li>
                    <a href="/recruit/requirements/">募集要項</a>
                  </li>
                </ul>
              </li>
              <li>
                <a href="/privacy/"><span class="footerNav__arrow">›</span>プライバシーポリシー</a>
              </li>
            </ul><!-- /.footerNav__list -->
          </div><!-- /.footerNav -->
        </div><!-- /.col-12 col-lg-7 -->
      </div><!-- /.row -->

      <div class="footerBottom">
        <p>(C) Yukogumi Co., Ltd.</p>
      </div>

    </div>


    <!-- ==================================
         TOPボタン
    ================================== -->

    <a href="#" class="footerTop">
      <span class="footerTop__arrow">⌃</span>
      <span class="footerTop__text">TOP</span>
    </a>

  </div>

</footer>