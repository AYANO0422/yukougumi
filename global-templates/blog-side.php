<!-- サイドメニュー -->
<aside class="col-12 col-lg-3 order-2">

<div class="blogSidebar">

    <!-- ブログ一覧 
    <div class="blogSidebar__box">

        <div class="blogSidebar__heading">
            BLOG
            <span>ブログ</span>
        </div>

        <a href="<?php echo esc_url($blog_archive_url); ?>"
           class="blogSidebar__all">
            ブログ一覧
        </a>

    </div>-->


    <!-- カテゴリー -->
    <?php
    $blog_categories = get_terms(array(
        'taxonomy'   => 'blog_cat',
        'hide_empty' => true,
        'orderby'    => 'name',
        'order'      => 'ASC',
    ));

    $current_categories = wp_get_post_terms(
        $current_post_id,
        'blog_cat',
        array('fields' => 'ids')
    );

    if (is_wp_error($current_categories)) {
        $current_categories = array();
    }
    ?>

    <?php if (!empty($blog_categories) && !is_wp_error($blog_categories)) : ?>

        <div class="blogSidebar__box">

            <h2 class="blogSidebar__heading">
                CATEGORY
                <span>カテゴリー</span>
            </h2>

            <ul class="blogSidebar__category">

                <?php foreach ($blog_categories as $term) :

                    $term_link = get_term_link($term);

                    if (is_wp_error($term_link)) {
                        continue;
                    }

                    $active = in_array(
                        $term->term_id,
                        $current_categories
                    ) ? 'is-active' : '';
                ?>

                    <li class="<?php echo esc_attr($active); ?>">

                        <a href="<?php echo esc_url($term_link); ?>">

                            <span class="blogSidebar__categoryName">
                                <?php echo esc_html($term->name); ?>
                            </span>

                            <span class="blogSidebar__count">
                                <?php echo esc_html($term->count); ?>
                            </span>

                        </a>

                    </li>

                <?php endforeach; ?>

            </ul>

        </div>

    <?php endif; ?>


    <!-- タグ -->
    <?php
    $blog_tags = get_terms(array(
        'taxonomy'   => 'blog_tag',
        'hide_empty' => true,
        'orderby'    => 'name',
        'order'      => 'ASC',
    ));

    $current_tags = wp_get_post_terms(
        $current_post_id,
        'blog_tag',
        array('fields' => 'ids')
    );

    if (is_wp_error($current_tags)) {
        $current_tags = array();
    }
    ?>

    <?php if (!empty($blog_tags) && !is_wp_error($blog_tags)) : ?>

        <div class="blogSidebar__box">

            <h2 class="blogSidebar__heading">
                TAG
                <span>タグ</span>
            </h2>

            <ul class="blogSidebar__tags">

                <?php foreach ($blog_tags as $term) :

                    $term_link = get_term_link($term);

                    if (is_wp_error($term_link)) {
                        continue;
                    }

                    $active = in_array(
                        $term->term_id,
                        $current_tags
                    ) ? 'is-active' : '';
                ?>

                    <li class="<?php echo esc_attr($active); ?>">

                        <a href="<?php echo esc_url($term_link); ?>">
                            #<?php echo esc_html($term->name); ?>
                        </a>

                    </li>

                <?php endforeach; ?>

            </ul>

        </div>

    <?php endif; ?>


    <!-- 最新の記事 -->
    <div class="blogSidebar__box">

        <h2 class="blogSidebar__heading">
            RECENT POSTS
            <span>最新の記事</span>
        </h2>

        <?php
        $recent_blogs = new WP_Query(array(
            'post_type'      => 'blog',
            'post_status'    => 'publish',
            'posts_per_page' => 5,
            'orderby'        => 'date',
            'order'          => 'DESC',
            'no_found_rows'  => true,
        ));
        ?>

        <?php if ($recent_blogs->have_posts()) : ?>

            <ul class="blogSidebar__list">

                <?php while ($recent_blogs->have_posts()) :
                    $recent_blogs->the_post();

                    $active = (
                        get_the_ID() === $current_post_id
                    ) ? 'is-active' : '';
                ?>

                    <li class="blogSidebar__item <?php echo esc_attr($active); ?>">

                        <a href="<?php the_permalink(); ?>"
                           <?php if ($active) : ?>
                               aria-current="page"
                           <?php endif; ?>>

                            <time class="blogSidebar__date"
                                  datetime="<?php echo esc_attr(get_the_date('c')); ?>">
                                <?php echo esc_html(get_the_date('Y.m.d')); ?>
                            </time>

                            <span class="blogSidebar__name">
                                <?php the_title(); ?>
                            </span>

                        </a>

                    </li>

                <?php endwhile; ?>

            </ul>

        <?php endif; ?>

        <?php wp_reset_postdata(); ?>

    </div>

</div>

</aside>