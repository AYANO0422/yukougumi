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
          <h1>会社概要</h1>
          <span></span>
    	  </div><!-- /.sectionTitle -->

          <dl class="companyProfile__table">
            <div class="companyProfile__row">
              <dt>商号</dt>
              <dd>株式会社友興組</dd>
            </div>
            <div class="companyProfile__row">
              <dt>所在地</dt>
              <dd>神戸市須磨区妙法寺字廿苅1125-1</dd>
            </div>
            <div class="companyProfile__row">
              <dt>TEL</dt>
              <dd><a href="tel:0787415800">078-741-5800</a></dd>
            </div>
            <div class="companyProfile__row">
              <dt>FAX</dt>
              <dd>078-741-6611</dd>
            </div>
            <div class="companyProfile__row">
              <dt>創業</dt>
              <dd>昭和32年1月</dd>
            </div>
            <div class="companyProfile__row">
              <dt>創立</dt>
              <dd>昭和44年11月</dd>
            </div>
            <div class="companyProfile__row">
              <dt>資本金</dt>
              <dd>¥45,000,000-</dd>
            </div>
            <div class="companyProfile__row">
              <dt>代表者</dt>
              <dd>代表取締役　安藤文久</dd>
            </div>
          </dl>




          <h3>営業種目</h3>
          <div class="businessContent__inner">
            <ul>
                <li>一般土木工事</li>
                <li>橋梁工事</li>
                <li>河川工事</li>
                <li>治山砂防工事</li>
                <li>下水道工事</li>
                <li>法面保護工事</li>
            </ul>
            <ul>
                <li>宅地造成工事</li>
                <li>圃場整備工事</li>
                <li>各種建築工事</li>
                <li>解体斫り工事</li>
                <li>基礎杭打工事</li>
                <li>運動施設工事</li>
            </ul>
            <ul>
                <li>河川運河浚渫工事</li>
                <li>上水道工事</li>
                <li>鳶・土工工事</li>
                <li>その他重機作業</li>
                <li>推進工事</li>
                <li>各種舗装工事</li>
            </ul>
          </div><!-- /.businessContent__inner -->


          <h3>主要取引先銀行</h3>
          <div class="businessContent__inner">
            <ul>
              <li>りそな銀行</li>
              <li>三菱UFJ銀行</li>
            </ul>
            <ul>
              <li>三井住友銀行</li>
              <li>兵庫信用金庫</li>
              
            </ul>
            <ul>
            <li>神戸信用金庫</li>
            </ul>
          </div><!-- /.businessContent__inner -->


          <h3>加入所属団体</h3>
          <div class="businessContent__inner2">
            <ul>
              <li>兵庫県建設業協会</li>
              <li>神戸市建設協力会</li>
              <li>神戸商工会議所</li>
              <li>一般社団法人建設専門工事業雇用推進協会</li>
            </ul>
            <ul>
              <li>兵庫県産業資源循環協会</li>
              <li>須磨納税協会</li>
              <li>FFT工法協会</li>
            </ul>
          </div><!-- /.businessContent__inner2 -->



          <h3>加入所属団体</h3>
          <div class="businessContent__inner2">
            <h4>官公庁</h4>
              <ul>
                <li>兵庫県</li>
                <li>神戸市</li>
                <li>芦屋市</li>
                <li>明石市</li>
              </ul>
              <ul>
                <li>三木市</li>
                <li>播磨町</li>
                <li>近畿地方整備局</li>
                <li>その他官庁工事</li>
              </ul>
            </div><!-- /.businessContent__inner2 -->


            <div class="businessContent__inner">
            <h4>民間 <span>（五十音順）</span></h4>
              <ul>
                <li>青木あすなろ建設（株）</li>
                <li>明石土建（株）</li>
                <li>（株）淺沼組</li>
                <li>アドバン建設（株）</li>
                <li>（株）伊吹工務店</li>
                <li>（株）大木工務店</li>
                <li>各所大学馬術部</li>
                <li>各所民間馬術クラブ</li>
                <li>信建設（株）</li>
                <li>神東建設（株）</li>
                <li>明和工務店水ingエンジニアリング（株）</li>
              </ul>
              <ul>
                <li>（株）錢高組</li>
                <li>（株）ソネック</li>
                <li>大昭建設（株）</li>
                <li>大鉄工業（株）</li>
                <li>高松建設（株）</li>
                <li>（株）谷工務店</li>
                <li>TSP太陽（株）</li>
                <li>ティエムワン（同）</li>
                <li>徳倉建設（株）</li>
                <li>戸田建設（株）</li>
                <li>戸田ビルパートナーズ（株）</li>
              </ul>
              <ul>
                <li>日本国土開発（株）</li>
                <li>（株）日本コムダック</li>
                <li>藤原建設（株）</li>
                <li>（株）フナビキ工務店</li>
                <li>松尾建設（株）</li>
                <li>丸藤建設（株）</li>
                <li>溝口建設（株）</li>
                <li>（株）村上工務店</li>
                <li>（株）明和工務店</li>
                <li>（株）四ツ橋組</li>
                <li>（株）菱和建設</li>
              </ul>
            </div><!-- /.businessContent__inner2 -->
          

      </div><!-- /.container -->
    </section><!-- /.companyProfile -->

    
    <section id="access">
      <div class="container">
        <div class="sectionTitle">
          <h1>アクセス</h1>
          <span></span>
        </div>
        <div class="row align-items-center">
          <div class="col-md-6">
            <div class="accessMap">
              <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3281.0142309819953!2d135.12583899999998!3d34.6795903!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x600085db574055b3%3A0x234da1d66e816a4b!2z5Y-L6IiI57WE!5e0!3m2!1sja!2sjp!4v1790670781570!5m2!1sja!2sjp"
                width="100%"
                height="400"
                style="border:0;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="strict-origin-when-cross-origin">
              </iframe>
            </div><!-- /.accessMap -->
          </div><!-- /.col-md-6 -->
          <div class="col-md-6">
            <div class="accessInfo">
              <h2>株式会社 友興組</h2>
              <div class="accessInfo__item">
                <span>ADDRESS</span>
                <p>〒654-0121 神戸市須磨区妙法寺字廿苅1125-1</p>
              </div><!-- /.accessInfo__item -->
              <div class="accessInfo__item">
                <span>TEL</span>
                <p>
                  <a href="tel:0787415800">078-741-5800</a>
                </p>
              </div><!-- /.accessInfo__item -->
            </div><!-- /.accessInfo -->
          </div><!-- /.col-md-6 -->
        </div><!-- /.row -->
      </div><!-- /.container -->
    </section><!-- /#access -->







	<!-- 下層ページナビ -->
  <?php include_once(get_stylesheet_directory() . '/global-templates/company-nav.php'); ?>





			


	</main><!-- /#vision -->
  </div><!-- #content -->
</div><!-- #page-wrapper -->

<?php
get_template_part('footer2');