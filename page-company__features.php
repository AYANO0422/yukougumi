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



    <section class="companyMessage">
      <div class="container">
     	<div class="sectionTitle">
          <h1>当社の特徴</h1>
          <span></span>
        </div><!-- /.sectionTitle -->

    	<div class="companyMessage__inner">
        <h3>計画から施工完了まで、一貫した自社施工体制</h3>
		    <div class="companyMessage__content">
			    <div class="companyMessage__text">
        	  <p>
              友興組の大きな強みの一つが、計画から施工完了までを自社で一貫して対応できる施工体制です。<br />
              工事によっては、工程ごとに複数の協力会社へ発注するケースも少なくありません。しかし、その分、情報共有や連携が複雑になり、伝達ミスや工程の遅れにつながる可能性もあります。<br />
              友興組では、現場監督をはじめ、各工程の専門スタッフが連携しながら工事を進めるため、計画立案から施工、完成までをワンストップで対応することが可能です。<br />
              長年培ってきた技術力とチームワークを活かし、安全・品質・工程を徹底管理。お客様に安心してお任せいただける施工体制で、一つひとつの現場に責任を持って取り組んでいます。
            </p>
            </div><!-- /.companyMessage__text -->
            <div class="companyMessage__photo">
              <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/company/img/features/features_img1.jpg" alt="代表取締役 安藤 文久">

            </div><!-- /.companyMessage__photo -->
          </div><!-- /.companyMessage__content -->
        </div><!-- /.companyMessage__inner -->


        <div class="companyMessage__inner">
        <h3>民間工事から公共工事まで、幅広い実績</h3>
		    <div class="companyMessage__content">
          <div class="companyMessage__photo">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/company/img/features/features_img2.jpg" alt="代表取締役 安藤 文久">
          </div><!-- /.companyMessage__photo -->
			    <div class="companyMessage__text">
        	  <p>
              友興組は創業以来、民間工事を中心に数多くの施工を手がけ、確かな技術力と信頼を積み重ねてきました。<br />
              その実績が評価され、現在では国や地方自治体などが発注する公共工事にも携わり、地域のインフラ整備や街づくりにも貢献しています。<br />
              民間工事で培った柔軟な対応力と、公共工事で求められる高い品質・安全管理。その両方を兼ね備えていることが、私たちの強みです。<br />
              これからも「信用第一・安心第一」の理念を大切に、一つひとつの現場に真摯に向き合い、確かな技術と豊富な経験を活かして、お客様の期待を超える品質を提供し続けます。
            </p>
            </div><!-- /.companyMessage__text -->
            
          </div><!-- /.companyMessage__content -->
        </div><!-- /.companyMessage__inner -->
      </div><!-- /.container -->
    </section><!-- /.companyMessage -->



	<!-- 下層ページナビ -->
  <?php include_once(get_stylesheet_directory() . '/global-templates/company-nav.php'); ?>




			


	</main><!-- /#vision -->
  </div><!-- #content -->
</div><!-- #page-wrapper -->

<?php
get_template_part('footer2');