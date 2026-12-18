<?php
defined('ABSPATH') || exit;

$post_id = get_the_ID();
$works_title = get_the_title();
$works_url = get_permalink();

// アイキャッチ画像
$works_image = get_the_post_thumbnail_url($post_id, 'large');

if (!$works_image) {
    $works_image = get_stylesheet_directory_uri()
        . '/common/img/nothumbSQ.jpg';
}

// カスタムフィールド
$area = get_post_meta($post_id, 'area', true);
$schedule = get_post_meta($post_id, 'schedule', true);

// カテゴリ取得
$works_categories = get_the_terms($post_id, 'works_cat');
?>

<div class="col-6 col-lg-4 worksList_col">

    <a href="<?php echo esc_url($works_url); ?>"
       class="worksCard">

        <div class="worksCard_img">

            <img
                src="<?php echo esc_url($works_image); ?>"
                alt=""
                loading="lazy"
            >

            <?php if ($works_categories && !is_wp_error($works_categories)) : ?>

                <div class="worksCard_categories">

                    <?php foreach ($works_categories as $category) : ?>

                        <span class="worksCard_category worksCard_category--<?php echo esc_attr($category->slug); ?>">
                            <?php echo esc_html($category->name); ?>
                        </span>

                    <?php endforeach; ?>

                </div><!-- /.worksCard_categories -->

            <?php endif; ?>

            <div class="worksCard_title">

                <h2>
                    <?php echo wp_kses($works_title, array('br' => array())); ?>
                </h2>

                <span class="worksCard_arrow"
                      aria-hidden="true"></span>

            </div><!-- /.worksCard_title -->

        </div><!-- /.worksCard_img -->

        <div class="worksCard_description">

            <dl class="worksCard_info">

                <div class="worksCard_infoRow">
                    <dt>地域</dt>
                    <dd><?php echo esc_html($area); ?></dd>
                </div>

                <div class="worksCard_infoRow">
                    <dt>工期</dt>
                    <dd><?php echo esc_html($schedule); ?></dd>
                </div>

            </dl>

        </div><!-- /.worksCard_description -->

    </a><!-- /.worksCard -->

</div><!-- /.worksList_col -->