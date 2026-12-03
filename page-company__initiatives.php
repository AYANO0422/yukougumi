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
    <section class="initiatives">
	    <div class="container">
        <div class="sectionTitle">
          <h1>当社の取り組み</h1>
          <span></span>
    	  </div><!-- /.sectionTitle -->
        
        <div class="initiatives__inner">
          <h3>環境保全</h3>
          <h4>
          私どもは当社にかかわる全ての活動、<br />製品及びサービスの環境負荷を低減するために、<br />
          環境マネージメント活動を推進します
          </h4>
          
          <div class="initiatives__text">
            <p>
            私たち株式会社友興組は、2004年にKEMS環境マネジメントシステム・ステップ2の認証登録を取得いたしました。<br /><br />
            地球を取り巻く環境が年々深刻な状況になってきています。大企業や行政機関では、環境保全に対する取り組みとして 『ISO14001』の認証取得を通し、環境問題に取り組みはじめています。このことからも環境問題の対応の在り方がこれからの企業経営を左右する時代と言っても過言ではない情勢となってきました。<br />
            このような時代背景を鑑み、当社は中小企業にとってコスト的にも規格的にもやさしくわかりやすい「環境にやさしい」基準として、『KEMS環境マネジメントシステム・ステップ2』『エコアクション21』を取得しました。<br /><br />
            株式会社友興組は、環境宣言にもとづいて地球環境の保全への取り組みの目標を定め、環境保全活動を日常のものとして環境にやさしい企業として活動していこうと全社意志を一つにしています。
            </p>
          </div><!-- /.initiatives__text -->
          <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/company/img/initiatives/initiatives_img01.jpg" alt="環境保全">
          

          <div class="initiativesAbout">
            <div class="row mt-4">
              <div class="col-md-6">
                <div class="initiativesAbout__whiteback">
                  <h4>KEMSとは</h4>
                  <a href="<?php echo get_stylesheet_directory_uri(); ?>/assets/company/img/initiatives/initiatives_eco.pdf" target="_blank">
                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/company/img/initiatives/initiatives_img02.png" alt="KEMS">
                  </a>
                  <p>
                    KEMS（Kobe Environmental Management System）とは、国際規格 ISO14000の手続きを簡易化して、神戸市独自の取り組みやすい環境マネジメントシステムです。<br />
                    初級用の「STEP1」とISO14000認証を目標とした「STEP2」の2つのレベルが用意されています。<br />
                    当社では、登録組織全域における土木工事・施工管理の全ての事業活動をステップ2の登録範囲としております。
                  </p>
                </div><!-- /.initiativesAbout__whiteback -->
              </div><!-- /.col-md-6 -->
              <div class="col-md-6">
                <div class="initiativesAbout__whiteback">
                  <h4>エコアクション21とは</h4>
                  <a href="<?php echo get_stylesheet_directory_uri(); ?>/assets/company/img/initiatives/initiatives_eco.pdf" target="_blank">
                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/company/img/initiatives/initiatives_img03.png" alt="エコアクション21">
                  </a>
                  <p>
                  神戸市:KEMSの認証取得に続いて、今回エコアクション21の認証取得に向けて始動致しました。<br />
                  エコアクション21は、環境マネジメントシステム、環境パフォーマンス評価及び環境報告を一つに統合したものであり、エコアクション21に取り組むことにより、中小事業者でも自主的・積極的な環境配慮に対する取組が展開でき、かつその取組結果を「環境活動レポート」として取りまとめて公表できるようにしたものです。
                  </p>
                </div><!-- /.initiativesAbout__whiteback -->
              </div><!-- /.col-md-6 -->
            </div><!-- /.row -->
          </div><!-- /.initiativesAbout -->
        </div><!-- /.initiatives__inner -->




        <div class="initiatives__inner">
          <h3>災害時建設業事業継続力</h3>
          <h4>
          近畿地方整備局より、<br />「災害時建設業事業継続力」の認定を受けました
          </h4>
          
          <div class="initiatives__text">
            <p>
              この認定は、建設会社が備えている基礎的事業継続力を近畿地方整備局が評価し、適合した建設会社に対し認定証を発行し、その建設会社を公表することにより、建設会社における事業継続計画（BCP）の策定を促進し、もって近畿地方整備局の災害対応業務の円滑な実施と地域防災力の向上を目的として行うものです。<br />
              評価は、要領にもとづき適否を確認し、近畿地方整備局が「災害時の基礎的な事業継続力を備えている建設会社」として、適合しているとみなし、当社を認定しました。
            </p>
          </div><!-- /.initiatives__text -->
          <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/company/img/initiatives/initiatives_img04.jpg" alt="災害時建設業事業継続力">
          
        </div><!-- /.initiatives__inner -->



      </div><!-- /.container -->
    </section><!-- /.initiatives -->

    






	<!-- 下層ページナビ -->
	<?php include_once(get_stylesheet_directory() . '/global-templates/company-nav.php'); ?>




			


	</main><!-- /#vision -->
  </div><!-- #content -->
</div><!-- #page-wrapper -->

<?php
get_template_part('footer2');