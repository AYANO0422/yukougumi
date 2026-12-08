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

	  




<div id="company">
    <section id="breadcrumb">
	  <div class="container">
	    <div class="row justify-content-center">
		  <?php include_once(get_stylesheet_directory() . '/global-templates/breadcrumb.php'); ?>
	    </div><!-- /.row -->
	  </div><!-- /.container -->
  	</section><!-- /#breadcrumb -->
    <section class="visionConcept">
	  <div class="container">
        <div class="sectionTitle">
          <h1>経営理念</h1>
          <span></span>
    	</div><!-- /.sectionTitle -->
        <div class="visionConcept__inner">
          <h2>
            街をつくる。<br>
            その先の未来をつくる。
          </h2>
          <div class="visionConcept__text">
            <p>
			  私たち友興組は、昭和32年の創業以来、「みなとまち神戸」の街づくりを支え続けてきました。<br />
			  高度経済成長期の発展、そして阪神・淡路大震災からの復興。神戸の歴史とともに歩み、その変化を現場で見つめながら、一つひとつの仕事に真摯に向き合ってきたことを誇りに思っています。<br />
			  ダンプカー一台から始まった友興組。<br />
			  その名のとおり、多くの仲間との出会いと支えによって、今日まで成長を続けてきました。
			</p>
			<p>
			  私たちは早い時期から、下請工事と元請工事の両方に対応できる体制を築き、「二刀流」の強みを磨いてきました。<br />
			  さらに、施工管理だけではなく、土木工事から建築工事までを自社で一貫して手掛けられる体制は、近畿圏でも数少ない私たちの大きな強みです。<br />
			  皆さんの中にも、ご家族や親戚が建設業に携わっているという方がいるかもしれません。私もその一人でした。<br />
			  幼い頃に遊んでいたおもちゃは、重機やダンプカーのミニカーばかり。<br />
			  休日には父に連れられ、本物の建設機械に触れたときの胸が高鳴るような感動を、今でも鮮明に覚えています。<br />
			  その憧れは自然と仕事への道につながり、私も迷うことなく建設業を選びました。<br />
			  そして今、時代や社会が大きく変わっても、この仕事には変わらない魅力があると確信しています。
			</p>
			<p>
			  自分たちが携わった道路や建物が、人々の暮らしを支え、何十年も街に残り続ける。<br />
			  仲間と力を合わせ、一つのものを創り上げる達成感。そして地域に貢献できる誇り。それこそが、この仕事の醍醐味です。<br />
			  私たちはこれからも、誠実に、堅実に、人を何よりも大切にする会社であり続けます。
			</p>
			<p>
			  10年後、「この会社で働いてよかった」「あの時この仕事を選んでよかった」と思える自分に出会えるように。<br />
			  神戸の街を、建設業界の未来を、私たちと一緒に創っていきませんか。
            </p>
          </div><!-- /.visionConcept__text -->

          <div class="visionPolicy">
            <div class="visionPolicy__content">
              <div class="policy_tit">社訓</div>
              <p>
			    私たちは創業以来、社訓である「計画・積極・努力・誠実・忍耐」をすべての仕事の基本とし、一つひとつの現場で実践してきました。<br />
			    時代の変化とともに、建設業を取り巻く環境やお客様のニーズも多様化・複雑化しています。しかし、どれほど時代が変わっても、基本を大切にする姿勢は変わりません。<br />
			    培ってきた技術と経験を礎に、新しい価値や変化にも柔軟に対応しながら、お客様の期待に応え続ける企業でありたい。そして、人と街の未来に貢献できる存在であり続けたいと考えています。
              </p>
            </div><!-- /.visionPolicy__content -->

            <div class="visionPolicy__image">
              <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/company/img/vision/policy.svg" alt="社訓">
            </div><!-- /.visionPolicy__image -->

          </div><!-- /.visionPolicy -->
        </div><!-- /.visionConcept__inner -->

      </div><!-- /.container -->
    </section><!-- /.visionConcept -->


    <section class="visionPhoto"></section>


    <!-- 代表紹介 -->
    <section class="companyMessage">
      <div class="container">
     	<div class="sectionTitle">
          <h1>代表紹介</h1>
          <span></span>
        </div><!-- /.sectionTitle -->

    	<div class="companyMessage__inner">
          <h3>より住みよい環境づくりを通じて、地域社会へ貢献する</h3>
		  <div class="companyMessage__content">
			<div class="companyMessage__text">
        	  <p>
			    株式会社友興組は、昭和32年の創業以来、多くのお客様に支えられながら、「みなとまち神戸」の街づくりに携わってまいりました。<br />
			    創業以来、私たちは社訓である「計画・積極・努力・誠実・忍耐」をすべての仕事の基本とし、一つひとつの現場に真摯に向き合い、確かな信頼と実績を積み重ねてきました。<br />
		     	近年、建設業に求められる役割やニーズは、ますます多様化・高度化しています。私たちは長年培ってきた技術や経験を大切にしながら、時代の変化にも柔軟かつ迅速に対応し、お客様の期待に応え続ける企業でありたいと考えています。<br />
				これからも社訓に込められた理念を受け継ぎ、より安全で快適な環境づくりを通じて、地域社会の発展に貢献してまいります。<br />
				今後とも変わらぬご支援、ご愛顧を賜りますよう、心よりお願い申し上げます。
              </p>
            </div><!-- /.companyMessage__text -->
            <div class="companyMessage__profile">
              <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/company/img/vision/president.jpg" alt="代表取締役 安藤 文久">
              <p class="position">代表取締役</p>
              <p class="name">安藤 文久 <span>FUMIHISA ANDO</span></p>
            </div><!-- /.companyMessage__profile -->
          </div><!-- /.companyMessage__content -->
        </div><!-- /.companyMessage__inner -->



      </div><!-- /.container -->
    </section><!-- /.companyMessage -->



	<!-- 下層ページナビ -->
	<?php include_once(get_stylesheet_directory() . '/global-templates/company-nav.php'); ?>




			


	</div><!-- /#company -->
    </main><!-- /#main -->
  </div><!-- #content -->
</div><!-- #page-wrapper -->

<?php
get_template_part('footer2');