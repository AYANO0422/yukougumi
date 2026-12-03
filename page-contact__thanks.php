<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site will use a
 * different template.
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

get_header();
$the_theme = wp_get_theme();
$version = "?ver=".$the_theme->get( 'Version' );

?>

<div id="page-wrapper">
  <div id="content" tabindex="-1">
    <main class="site-main" id="main">
      <section id="herohead" class="subPage">
        <div class="container gx-5">
          <div class="row justify-content-center align-items-center gx-5">
            <div class="col-12">
            <div class="pageTitleWrapper">
                <h1 class="pageTitle serif">THANK YOU</h1><!-- /.pageTitle -->
                <div class="pageJPTitle mincho">お問い合わせありがとうございます</div><!-- /.pageJPTitle -->
              </div><!-- /.pageTitleWrapper -->
            </div><!-- /.col-12 -->
          </div><!-- /.row -->
        </div><!-- /.container -->
      </section><!-- /#herohead -->

      <section id="thanks">

      <div class="container">
        <div class="row justify-content-center align-items-center">
          <div class="col-12">

            <div class="completeTitleWrapper">

              <h5 class="completeTitle serif">お問い合わせありがとうございます</h5><!-- /.completeTitle -->
              <p>内容を確認後、担当者より折り返しご連絡をさせていただきます。</p>
            </div><!-- /.completeTitleWrapper -->
            <div class="contactAnnoWrapper">
              <h5>お客様の個人情報、お寄せいただいた内容は<br class="d-none d-md-block" />弊社プライバシーポリシーに則り厳重に取扱います。</h5>
              お問い合わせには、営業時間内に対応させていただきます。<br />
              営業時間：9:00～17:00　（土・日・祝日・年末年始・夏期休暇を除く）<br />
              <br />
              お問い合わせ内容によっては、お返事を差し上げるまでにお時間をいただく場合や、eメールではなく、お電話やお手紙でご連絡させていただく場合もございます｡また、弊社からお返事させていただくことが適当でない場合には、お返事を差し上げられない場合もございます。あらかじめご了承ください。
            </div><!-- /.contactAnnoWrapper -->


            <div class="moreBtnWrapper mx-auto">
              <a href="<?php echo esc_url(home_url("/") ); ?>" class="moreBtn">
                <div class="inner serif">top</div><!-- /.inner -->
                <svg width="36.266" height="9.478" viewBox="0 0 36.266 9.478">
                  <path d="M2521.6,2802.04h34.846l-10.69-8.588" transform="translate(-2521.603 -2793.062)" fill="none" stroke="#111" stroke-width="1" />
                </svg>
              </a><!-- /.moreBtn -->
              <div class="matt"></div><!-- /.matt -->
            </div><!-- /.btnWrapper -->


          </div><!-- /.col-12 -->
        </div><!-- /.row -->
      </div><!-- /.container -->
      </section><!-- /#thanks -->

      <?php the_content(); ?>
    
    </main>
  </div><!-- #content -->
</div><!-- #page-wrapper -->

<?php
get_footer();