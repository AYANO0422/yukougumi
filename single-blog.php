<?php
defined('ABSPATH') || exit;
get_header();

$blog_archive_url = get_post_type_archive_link('blog');
$current_post_id = get_queried_object_id();
?>

<div id="single-wrapper">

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

    

    <section id="blogSingle">  

    

        <div class="container">



            <div class="row blogSingle__layout">

            <?php include_once(get_stylesheet_directory() . '/global-templates/blog-side.php'); ?>

                



                <!-- 記事エリア -->
                <main class="col-12 col-lg-9 order-1">

                    <?php while (have_posts()) : the_post(); ?>

                        <article class="blogSingle__article">

                            <!-- 投稿日・タイトル -->
                            <header class="blogSingle__header">

                                <time class="blogSingle__date"
                                      datetime="<?php echo esc_attr(get_the_date('c')); ?>">
                                    <?php echo esc_html(get_the_date('Y.m.d')); ?>
                                </time>

                                <h1 class="blogSingle__title">
                                    <?php the_title(); ?>
                                </h1>

                                <?php
$post_categories = get_the_terms(get_the_ID(), 'blog_cat');
$post_tags = get_the_terms(get_the_ID(), 'blog_tag');
?>

<div class="blogSingle__meta">

    <?php if (!empty($post_categories) && !is_wp_error($post_categories)) : ?>

        <div class="blogSingle__categories">

            <?php foreach ($post_categories as $term) :

                $term_link = get_term_link($term);

                if (is_wp_error($term_link)) {
                    continue;
                }
            ?>

                <a href="<?php echo esc_url($term_link); ?>">
                    <?php echo esc_html($term->name); ?>
                </a>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>


    <?php if (!empty($post_tags) && !is_wp_error($post_tags)) : ?>

        <div class="blogSingle__tags">

            <?php foreach ($post_tags as $term) :

                $term_link = get_term_link($term);

                if (is_wp_error($term_link)) {
                    continue;
                }
            ?>

                <a href="<?php echo esc_url($term_link); ?>">
                    #<?php echo esc_html($term->name); ?>
                </a>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</div>

                            </header>

                            <!-- アイキャッチ画像 -->
                            <?php if (has_post_thumbnail()) : ?>

                                <div class="blogSingle__image">
                                    <?php the_post_thumbnail('large'); ?>
                                </div>

                            <?php endif; ?>

                            <!-- 記事本文 -->
                            <div class="blogSingle__content">
                                <?php the_content(); ?>

                                <?php wp_link_pages(); ?>
                            </div>

                            <!-- 前後の記事 -->
                            <nav class="blogSingle__navigation"
                                 aria-label="前後の記事">

                                <div class="blogSingle__prev">
                                    <?php previous_post_link(
                                        '%link',
                                        '← PREV'
                                    ); ?>
                                </div>

                                <div class="blogSingle__next">
                                    <?php next_post_link(
                                        '%link',
                                        'NEXT →'
                                    ); ?>
                                </div>

                            </nav>

                            <!-- 一覧へ戻る -->
                            <div class="blogSingle__back">

                                <a href="<?php echo esc_url($blog_archive_url); ?>"
                                   class="blogSingle__backBtn">

                                    ブログ一覧へ戻る

                                    <span class="blogSingle__arrow"></span>

                                </a>

                            </div>

                        </article>

                    <?php endwhile; ?>

                </main>

            </div>

        </div>

    </section>

</div>

<?php
get_template_part('footer2');