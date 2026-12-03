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
						<h1 class="pageTitle">Privacy policy</h1><!-- /.pageTitle -->
						<div class="pageJPTitle">プライバシーポリシー</div><!-- /.pageJPTitle --> 
					</div>  
				</div>
			</section><!-- /#herohead -->
        

      <section id="policy">
        <div class="container">
          <div class="row justify-content-center align-items-center">
            <div class="col-12">
              <div class="policyWrapper">
                <div class="dscBox">「IASRE JAPAN」（以下当大会）では、個人情報に関する法令およびその他の規範を遵守し、お客様の大切な個人情報の保護に万全を尽くします。</div><!-- /.dscBox -->
                <br />
                <h3 class="con_tit">個人情報の収集について</h3>
                <div class="dscBox">当社では、次のような場合に必要な範囲で個人情報を収集することがあります。</div><!-- /.dscBox -->
                <ul>
                  <li>● 当大会へのお問い合わせ時</li>
                  <li>● 当大会へのお申し込み時</li>
                </ul>
                <br />
                <h3 class="con_tit">個人情報の利用目的について</h3><!-- /.mincho -->
                <div class="dscBox">当大会は、お客様から収集した個人情報を次の目的で利用いたします。</div><!-- /.dscBox -->
                <ul>
                  <li>● お客様への連絡のため</li>
                  <li>● お客様からのお問い合わせに対する回答のため</li>
                  <li>● お客様へのサービス提供のため</li>
                  <li>● 当大会リーフレットへの記載のため</li>
                </ul>
                <br />
                <h3 class="con_tit">個人情報の第三者への提供について</h3><!-- /.mincho -->
                <div class="dscBox">当大会では、お客様より取得した個人情報を第三者に開示または提供することはありません。<br />ただし、次の場合は除きます。</div><!-- /.dscBox -->
                <ul>
                  <li>● ご本人の同意がある場合</li>
                  <li>● 警察からの要請など、官公署からの要請の場合</li>
                  <li>● 法律の適用を受ける場合</li>
                </ul>
                <br />
                <h3 class="con_tit">個人情報の開示、訂正等について</h3><!-- /.mincho -->
                <div class="dscBox">当大会は、お客様ご本人からの自己情報の開示、訂正、削除等のお求めがあった場合は、確実に応じます。</div><!-- /.dscBox -->
                <br />
                <h3 class="con_tit">個人情報保護に関するお問い合わせ先</h3><!-- /.mincho -->
                <div class="dscBox">
                TEL. 072-273-5571　FAX. 072-273-5572<br />
                E-mail. <a href="mailto:info@dent-shop.com">info@dent-shop.com</a><br />
                IASRE JAPAN日本事務局（日本デントショップネットワーク／テック・トレーディング株式会社）
                </div><!-- /.dscBox -->

              </div><!-- /.policyWrapper -->
            </div><!-- /.col-12 -->
          </div><!-- /.row -->
        </div><!-- /.container -->
      </section>
    
    </main>
  </div><!-- #content -->
</div><!-- #page-wrapper -->

<?php
get_footer();