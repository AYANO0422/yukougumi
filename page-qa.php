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
						<h1 class="pageTitle">FAQ</h1><!-- /.pageTitle -->
						<div class="pageJPTitle">よくある質問</div><!-- /.pageJPTitle --> 
					</div>  
				</div>
			</section><!-- /#herohead -->


			<section id="faq">
				<div class="container">
					<div class="row justify-content-center">
					
            <?php
              if (is_user_logged_in()):
              $post_status = array( 'publish', 'future', 'draft' );
              else:
              $post_status = 'publish';
              endif;
              $args = array(
              'post_type' => array('faq'), /* カスタム投稿名 */
              'posts_per_page' => -1, /* 表示する数 */
              'orderby' => '',
              'order' => 'ASC' ,//表示順を指定します。
              'post_status' => $post_status,
              );
              ?>
      <?php
        $myposts = get_posts($args);
        if (empty($myposts)) { // 記事がない時の処理
      ?>

      <?php }else{ ?>


				<?php $my_query = new WP_Query( $args ); ?>
        <?php while ( $my_query->have_posts() ) : $my_query->the_post(); ?>

				<div class="accordion_area gutter">
							<div class="accordion_one">
								<div class="ac_header">
									<div class="p-faq__headinner">
										<p class="p-faq__q-txt"><?php the_title(); ?></p>
									</div><!-- /.p-faq__headinner -->
									<div class="i_box"></div>
								</div><!-- /.ac_header -->
								<div class="ac_inner">
									<div class="p-faq__bodyinner">
											<?php
                        $field = get_field('answer');
                        if($field){echo '<p class="p-faq__a-txt">'.$field.'</p>';}
                      ?>
									</div><!-- /.p-faq__bodyinner -->
								</div><!-- /.ac_inner -->
							</div><!-- /.accordion_one -->
						</div><!-- /.accordion_area .gutter -->


            <?php endwhile; ?>
            <?php wp_reset_postdata(); ?>
            </div><!-- /.row -->
        </div><!-- /.container -->
            <?php } ?>


						<h3 class="mincho">その他の大会に関するお問い合わせは、下記にてお受け付けいたしております。</h3>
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
						
						

						</div><!-- /.row -->
				</div><!-- /.container -->
			</section><!-- /#detail -->



		</main>
	</div><!-- #content -->
</div><!-- #page-wrapper -->

<?php
get_footer();