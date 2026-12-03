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
						<h1 class="pageTitle">Freshman Tournament</h1><!-- /.pageTitle -->
						<div class="pageJPTitle">フレッシュマン大会</div><!-- /.pageJPTitle --> 
					</div>  
				</div>
			</section><!-- /#herohead -->


			<section id="freshman">
				<div class="container">
					<div class="row justify-content-center">
					<h2>出場者募集要項</h2>
            <ul>
              <li>
                <ul>
                  <li>募集人数</li>
                  <li>24名</li>
                </ul>
              </li>
              <li>
                <ul>
                  <li>参加資格</li>
                  <li>
										ご応募いただける参加資格のある方はデントリペアスクールを卒業をし、2年以内の方。<br />
										スクール卒業後の実務経験の有無は問いません。<br />
										スクール入校前に何らかの形でデントリペアに携わっていた方は卒業2年以内を満たさない為、対象外です。<br />
										あくまでも今までデントリペアに携わった事がなく、スクールに入校し卒業2年以内の方に参加資格がございます。
									</li>
                </ul>
              </li>
              <li>
                <ul>
                  <li>参加費</li>
                  <li>
										6,600円（税込）<br />
										<p>
											※支払い方法は申込受付後、メールにてご案内いたします。<br />
											※入場料別（別途チケットをお買い求めください。）
										</p>
									</li>
                </ul>
              </li>
              <li>
                <ul>
                  <li>競技内容</li>
                  <li>
										試合時間は10分間です。<br />
										ドアに作成した凹みを窓からアクセスし規定時間内に修理し、そのクオリティを競います。<br />
										ドアの凹みを１か所修復します。<br />
										凹みは15日の朝に抽選で行います。
									</li>
                </ul>
              </li>
              <li>
                <ul>
                  <li>審査</li>
                  <li>審査は2名の審査員によって行われます。</li>
                </ul>
              </li>
              <li>
                <ul>
                  <li>応募方法</li>
                  <li>
									下記ＵＲＬより応募ください。<br />このフォームからの申込のみ有効となります。<br />

									<a class="freshman_btn" href="https://form1ssl.fc2.com/form/?id=e1b08334086c97b7" target="_blank">フレッシュマン大会<br />応募フォーム</a>
									<p>
										※fc2@form.fc2.comのアドレスより自動返信メールが届きます。<br />
										迷惑メール等の対策をされている方は、メールが受信できるよう設定の確認をお願いいたします。
									</p>
									</li>
                </ul>
              </li>
							<li>
                <ul>
                  <li>振込先</li>
                  <li>
										<span>※先着24名の枠に入られた方には、個別にご連絡させて頂きます。<br />
										期日までにご入金が確認できなかった場合はキャンセルとなり、次の方へ枠が渡ってしまいますので、ご了承ください。</span>
									</p>
									</li>
                </ul>
              </li>
							<li>
                <ul>
                  <li>申込に関する<br />問い合わせ先</li>
                  <li>
										IASRE JAPAN運営事務局<br />
										（日本デントショップネットワーク／テック・トレーディング株式会社）<br />
										TEL: 072-273-5571<br />
										E-mail: <a href="mailto:info@dent-shop.com">info@dent-shop.com</a>
									</p>
									</li>
                </ul>
              </li>
            </ul>
						

					</div><!-- /.row -->
				</div><!-- /.container -->
			</section><!-- /#detail -->



		</main>
	</div><!-- #content -->
</div><!-- #page-wrapper -->

<?php
get_footer();