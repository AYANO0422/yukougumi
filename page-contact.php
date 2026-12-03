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
                <h1 class="pageTitle serif">CONTACT</h1><!-- /.pageTitle -->
                <div class="pageJPTitle mincho">お問い合わせ</div><!-- /.pageJPTitle -->
              </div><!-- /.pageTitleWrapper -->
            </div><!-- /.col-12 -->
          </div><!-- /.row -->
        </div><!-- /.container -->
      </section><!-- /#herohead -->

      <div class="container">
        <div class="row justify-content-center align-items-center">
          <div class="col-12">
            <div class="contactAnnoWrapper">
              <h5>お客様の個人情報、お寄せいただいた内容は<br class="d-none d-md-block" />弊社プライバシーポリシーに則り厳重に取扱います。</h5>
            お問い合わせには、営業時間内に対応させていただきます。<br />
            営業時間：9:00～17:00　（土・日・祝日・年末年始・夏期休暇を除く）<br />
            <br />
            お問い合わせ内容によっては、お返事を差し上げるまでにお時間をいただく場合や、eメールではなく、お電話やお手紙でご連絡させていただく場合もございます｡また、弊社からお返事させていただくことが適当でない場合には、お返事を差し上げられない場合もございます。あらかじめご了承ください。
            </div><!-- /.contactAnnoWrapper -->
          </div><!-- /.col-12 -->
        </div><!-- /.row -->
      </div><!-- /.container -->


      <?php the_content(); ?>
    
    </main>
  </div><!-- #content -->
</div><!-- #page-wrapper -->

<?php
get_footer();