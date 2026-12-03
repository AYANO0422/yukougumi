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
	  <section id="herohead">
		<div class="overlayer">
		  <div class="head_titarea">
			<div class="pageJPTitle">当社について</div><!-- /.pageJPTitle --> 
			  <h1 class="pageTitle">COMPANY</h1><!-- /.pageTitle -->
			</div><!-- /.head_titarea -->
		  </div><!-- /.overlayer -->
	  </section><!-- /#herohead -->

	  




<main id="company">
    <section id="breadcrumb">
	  <div class="container">
	    <div class="row justify-content-center">
		  <?php include_once(get_stylesheet_directory() . '/global-templates/breadcrumb.php'); ?>
	    </div><!-- /.row -->
	  </div><!-- /.container -->
  	</section><!-- /#detail -->
    <section class="companyProfile">
	    <div class="container">
        <div class="sectionTitle">
          <h1>沿革</h1>
          <span></span>
    	  </div><!-- /.sectionTitle -->

          <dl class="companyProfile__table">
            <div class="companyProfile__row history">
              <dt>昭和32年1月</dt>
              <dd>神戸市長田区駒ヶ林4丁目にて営業開始</dd>
            </div>
            <div class="companyProfile__row">
              <dt>昭和37年7月</dt>
              <dd>神戸市長田区駒ヶ林5丁目54にて友興組事務所開設</dd>
            </div>
            <div class="companyProfile__row">
              <dt>昭和42年5月</dt>
              <dd>建設業者登録を申請</dd>
            </div>
            <div class="companyProfile__row">
              <dt>昭和44年11月</dt>
              <dd>株式会社 友興組と改組【資本金　2,000,000円-】</dd>
            </div>
            <div class="companyProfile__row">
              <dt>昭和47年4月</dt>
              <dd>神戸市長田区海運町に社屋新築移転</dd>
            </div>
            <div class="companyProfile__row">
              <dt>昭和48年12月</dt>
              <dd>資本金を5,000,000円に増資</dd>
            </div>
            <div class="companyProfile__row">
              <dt>昭和52年6月</dt>
              <dd>資本金を10,000,000円に増資</dd>
            </div>
            <div class="companyProfile__row">
              <dt>昭和58年11月</dt>
              <dd>資本金を20,000,000円に増資</dd>
            </div>
            <div class="companyProfile__row">
              <dt>昭和62年11月</dt>
              <dd>資本金を30,000,000円に増資</dd>
            </div>
            <div class="companyProfile__row">
              <dt>平成6年2月</dt>
              <dd>資本金を45,000,000円に増資</dd>
            </div>
            <div class="companyProfile__row">
              <dt>平成12年9月</dt>
              <dd>副社長 安藤 文久が代表取締役に就任。</dd>
            </div>
            <div class="companyProfile__row">
              <dt>平成16年11月</dt>
              <dd>KEMS環境マネジメントシステム・ステップ2　認証取得</dd>
            </div>
            <div class="companyProfile__row">
              <dt>平成25年7月</dt>
              <dd>本社を神戸市長田区より神戸市須磨区妙法寺に移転</dd>
            </div>
            <div class="companyProfile__row">
              <dt>平成26年4月</dt>
              <dd>災害時事業継続力認定証取得</dd>
            </div>
            <div class="companyProfile__row">
              <dt>令和元年11月</dt>
              <dd>創立50周年を迎える</dd>
            </div>
            <div class="companyProfile__row">
              <dt>令和2年2月</dt>
              <dd>エコアクション21　認証取得</dd>
            </div>
          </dl>



      </div><!-- /.container -->
    </section><!-- /.companyProfile -->


	<!-- 下層ページナビ -->
  <?php include_once(get_stylesheet_directory() . '/global-templates/company-nav.php'); ?>





			


	</main><!-- /#vision -->
  </div><!-- #content -->
</div><!-- #page-wrapper -->

<?php
get_template_part('footer2');