<?php
defined('ABSPATH') || exit;
get_header();
?>

<div id="archive-wrapper">

<section id="herohead">
		<div class="overlayer">
		  <div class="head_titarea">
			<div class="pageJPTitle">ブログ</div><!-- /.pageJPTitle --> 
			  <h1 class="pageTitle">BLOG</h1><!-- /.pageTitle -->
			</div><!-- /.head_titarea -->
		  </div><!-- /.overlayer -->
	  </section><!-- /#herohead -->

    <section id="breadcrumb">
	  <div class="container">
	    <div class="row justify-content-center">
		  <?php include_once(get_stylesheet_directory() . '/global-templates/breadcrumb.php'); ?>
	    </div><!-- /.row -->
	  </div><!-- /.container -->
  	</section><!-- /#breadcrumb -->

    <section id="blogArchive">

        <div class="container">

        <?php if (is_tax(array('blog_cat', 'blog_tag'))) : ?>

<div class="blogArchive__filter">

    <h2 class="blogArchive__filterTitle">

        <?php if (is_tax('blog_tag')) : ?>
            #
        <?php endif; ?>

        <?php single_term_title(); ?>

    </h2>

    <a href="<?php echo esc_url(get_post_type_archive_link('blog')); ?>">
        すべての記事を表示 →
    </a>

</div>

<?php endif; ?>

            <?php if (have_posts()) : ?>

                <div class="row blogArchive__list">

                    <?php while (have_posts()) : the_post(); ?>

                        <article class="col-6 col-md-4 blogArchive__item">

                            <a href="<?php the_permalink(); ?>"
                               class="blogArchive__link">

                                <div class="blogArchive__image">

                                    <?php if (has_post_thumbnail()) : ?>

                                        <?php the_post_thumbnail('large'); ?>

                                    <?php else : ?>

                                        <div class="blogArchive__noimage">
                                            NO IMAGE
                                        </div>

                                    <?php endif; ?>

                                </div>

                                <div class="blogArchive__body">

                                    <time class="blogArchive__date"
                                          datetime="<?php echo esc_attr(get_the_date('c')); ?>">
                                        <?php echo get_the_date('Y.m.d'); ?>
                                    </time>

                                    <h2 class="blogArchive__title">
                                        <?php the_title(); ?>
                                    </h2>

                                </div>

                            </a>

                        </article>

                    <?php endwhile; ?>

                </div>

                <div class="blogArchive__pagination">
                    <?php understrap_pagination(); ?>
                </div>

            <?php else : ?>

                <p class="blogArchive__empty">
                    現在、ブログ記事はありません。
                </p>

            <?php endif; ?>

        </div>

    </section>

</div>

<?php
get_template_part('footer2');