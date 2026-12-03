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
						<h1 class="pageTitle">Ticket</h1><!-- /.pageTitle -->
						<div class="pageJPTitle">チケット</div><!-- /.pageJPTitle --> 
					</div>  
				</div>
			</section><!-- /#herohead -->


			<section id="detail">
				<div class="container">
					<div class="row justify-content-center">
						<div class="col-12 col-md-6 detailCol">
							<h2 class="con_tit">前売り券</h2>
							<ul class="price">
								<li>
									<ul>
										<li>1日券</li>
										<li>2,500円（税込）</li>
									</ul>
								</li>
								<li>
									<ul>
										<li>2日券</li>
										<li>4,500円（税込）</li>
									</ul>
								</li>
							</ul>
							<p>※15歳以下は無料となっております。</p>

						</div><!-- /.col-12 .col-md-6 .detailCol-->
						<div class="col-12 col-md-6 detailCol">
						<h2 class="con_tit">当日券</h2>
						<ul class="price">
								<li>
									<ul>
										<li>1日券</li>
										<li>3,000円（税込）</li>
									</ul>
								</li>
								<li>
									<ul>
										<li>2日券</li>
										<li>5,000円（税込）</li>
									</ul>
								</li>
							</ul>
							<p>※15歳以下は無料となっております。</p>
						</div><!-- /.col-12 .col-md-6 .detailCol-->

						<div class="detailCol">
							<h2 class="con_tit">購入方法</h2>
							<h3>ファミリーマートで発券する場合</h3>
							<p class="text_center">下記よりお手続きください。買い方の手順は<a href="https://www.ticketpay.jp/support_page.php?id=1" target="_blank">こちら。</a></p>
							<ul class="detail_btn">
								<li><a href="https://www.ticketpay.jp/booking/?event_id=49539" class="view_btn" target="_blank">1日券はこちら</a></li>
								<li><a href="https://www.ticketpay.jp/booking/?event_id=49538" class="view_btn" target="_blank">2日券はこちら</a></li>
							</ul>


							<h3>日本デントショップツールズのサイトで購入する場合</h3>
							<ul class="detail_btn">
								<li><a href="https://dent-tool.shop-pro.jp/?mode=grp&gid=2942837" class="view_btn" target="_blank">Dent Shop Tools</a></li>
							</ul>

							<p class="text_center">※当日券は会場のみご購入いただけます。</p>
						</div><!-- /.detailCol-->


						<div class="detailCol">
							<h2 class="con_tit">注意事項</h2>
							<ul class="note">
								<li>購入後に券種の変更をする等、チケット購入後の変更には対応しておりません。</li>
								<li>いかなる場合でも、チケットの返金、再発行は出来ません。</li>
								<li>購入者本人のみ有効となります。他人に貸与、譲渡してはいけません。</li>
								<li>ご入場前に半券を切り離すと無効となります。</li>
								<li>ファミリーマートの電子チケットでご購入された方は、ご入場前に「入場する」をクリックすると当日確認できませんので無効となります。ご注意ください。</li>
								<li>オークション等、転売は禁止されております。トラブルに関しては一切責任を負いかねます。</li>
								<li>不可抗力により表示日時の展示会を中止する場合は、所定の期間内に払い戻しいたします。その際、交通費や宿泊費の補償はいたしかねます。</li>
							</ul>
						</div><!-- /.detailCol-->


						<div class="detailCol">
							<h2 class="con_tit">チケット購入に関するお問い合わせ</h2>
							<h4>IASRE JAPAN日本事務局<br />（日本デントショップネットワーク／テック・トレーディング株式会社）</h4>
							<p>
								〒593-8312<br />
								大阪府堺市西区草部750-6<br />
								TEL. 072-273-5571<br />
								FAX. 072-273-5572<br />
								E-mail. <a href="mailto:info@dent-shop.com">info@dent-shop.com</a><br />
								担当者  藤井<br /><br />
								※会場への直接の問い合わせはご遠慮ください。
							</p>
						</div><!-- /.detailCol-->
						
						

					</div><!-- /.row -->
				</div><!-- /.container -->
			</section><!-- /#detail -->



		</main>
	</div><!-- #content -->
</div><!-- #page-wrapper -->

<?php
get_footer();