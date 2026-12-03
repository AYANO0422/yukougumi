<?php
/**
 * The template for displaying all single posts
 *
 * @package Understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

get_header();
$container = get_theme_mod( 'understrap_container_type' );
$post_type = get_post_type($post);
$obj = get_post_type_object($post_type);
?>


<div class="wrapper" id="single-wrapper">
	<div class="" id="content" tabindex="-1">
		<main class="site-main" id="main">
			<section id="herohead" class="subPage02">
				<div class="container">
					<div class="row justify-content-center align-items-center">
						<div class="col-12">
							<div class="pageTitleWrapper">
								<div class="pageJPTitle mincho"><?php echo esc_html(get_post_type_object(get_post_type())->description); ?></div><!-- /.pageJPTitle -->
								<h1 class="pageTitle serif"><?php echo esc_html(get_post_type_object(get_post_type())->en_title); ?></h1><!-- /.pageTitle -->
								<div class="bar"></div><!-- /.bar -->
							</div><!-- /.pageTitleWrapper -->
						</div><!-- /.col-12 -->
					</div><!-- /.row -->
				</div><!-- /.container -->

			</section><!-- /#herohead -->

			<section id="content">
				<div class="container">
					<div class="row justify-content-center align-items-center">
						<div class="col-12">
							<?php the_content(); ?>
						</div><!-- /.col-12 -->
					</div><!-- /.row -->
				</div><!-- /.container -->
			</section><!-- /#content -->


		</main>
	</div><!-- #content -->
</div><!-- #single-wrapper -->

<?php
get_footer();
