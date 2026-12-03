<?php
/**
* Template Name: Exhibiting Template
* Template Post Type: post, works, page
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

?>

<style>
  body {
    color: #fff;
  }
  #herohead.subPage {
    text-align: center;
  }
  .contactAnnoWrapper {
    text-align: center;
    margin: 0px auto 40px;
  }
  .h5, h5 {
    font-size: 1.25rem;
    line-height: 1.5em;
    margin: 0 auto 3rem;
}
  #content {
    padding: 0 15px;
  }
  .red {
    color: red;
    font-size: 1.2rem;
  }
  label {
    margin: 1rem 0;
  }
  .btn-outline-primary, .wpcf7 input[type=submit] {
    --bs-btn-color: #a97a21
    --bs-btn-border-color: #a97a21;
    --bs-btn-hover-color: #fff;
    --bs-btn-hover-bg: #a97a21;
    --bs-btn-hover-border-color: #a97a21;
    --bs-btn-focus-shadow-rgb: 85, 51, 255;
    --bs-btn-active-color: #fff;
    --bs-btn-active-bg: #a97a21;
    --bs-btn-active-border-color: #a97a21;
    --bs-btn-active-shadow: inset 0 3px 5px rgba(0, 0, 0, 0.125);
    --bs-btn-disabled-color: #a97a21;
    --bs-btn-disabled-bg: transparent;
    --bs-btn-disabled-border-color: #a97a21;
    --bs-gradient: none;
    font-size: 2rem;
    padding: 2rem;
}
.btn-outline-primary, .wpcf7 input[type=submit] {
    --bs-btn-color: #a97a21;
    --bs-btn-border-color: #a97a21;
    --bs-btn-hover-color: #fff;
    --bs-btn-hover-bg: #a97a21;
    --bs-btn-hover-border-color: #a97a21;
    --bs-btn-focus-shadow-rgb: 85, 51, 255;
    --bs-btn-active-color: #fff;
    --bs-btn-active-bg: #a97a21;
    --bs-btn-active-border-color: #a97a21;
    --bs-btn-active-shadow: inset 0 3px 5px rgba(0, 0, 0, 0.125);
    --bs-btn-disabled-color: #a97a21;
    --bs-btn-disabled-bg: transparent;
    --bs-btn-disabled-border-color: #a97a21;
    --bs-gradient: none;
}
.wpcf7 input[type=text], .wpcf7 input[type=email], .wpcf7 input[type=tel], .wpcf7 textarea, .wpcf7 input[type=file] {
    font-size: 1.5rem;
}
.wpcf7 input[type=number] {
  font-size: 1.5rem;
    width: 200px;
    float: left;
}
</style>

<div id="page-wrapper">
  <div id="content" tabindex="-1">
    <main class="site-main" id="main">
      <section id="herohead" class="subPage">
        <div class="container gx-5">
          <div class="row justify-content-center align-items-center gx-5">
            <div class="col-12">
            <div class="pageTitleWrapper">
                <h1 class="pageTitle serif">EXHIBITOR</h1><!-- /.pageTitle -->
                <div class="pageJPTitle mincho">出展企業募集フォーム</div><!-- /.pageJPTitle -->
              </div><!-- /.pageTitleWrapper -->
            </div><!-- /.col-12 -->
          </div><!-- /.row -->
        </div><!-- /.container -->
      </section><!-- /#herohead -->

      <div class="container">
        <div class="row justify-content-center align-items-center">
          <div class="col-12">
            <div class="contactAnnoWrapper">
              <h5>お客様の個人情報、お寄せいただいた内容は<br class="d-none d-md-block" />弊社プライバシーポリシーに則り厳重に取扱います。<br />
              <span style="color:red">※</span>は必須項目</h5>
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