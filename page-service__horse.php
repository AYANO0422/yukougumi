<?php
defined('ABSPATH') || exit;
get_header();

$img_path = get_stylesheet_directory_uri() . '/assets/service/img/horse/';


// 馬場施設工事
$horse_items = array(

    array(
        'title' => '馬場・造園工事',
        'image' => 'horse01.jpg',
        'text'  => '当社では、馬場施設の新設工事に加え、既存の馬場や競技場の維持・管理を目的としたメンテナンスにも幅広く対応しています。<br />落馬時の衝撃を軽減するエラスティックマットの設置や、排水機能の改善、造園工事による景観の向上など、安全性・機能性・美観に配慮した施工を行っています。<br />施設の用途や周辺環境に応じた適切なプランをご提案し、人と馬が安心して利用できる快適な馬場環境の整備に努めています。',
    ),

    array(
        'title' => '営繕工事',
        'image' => 'horse02.jpg',
        'text'  => '馬場競技場やトレーニングセンターなどを安全かつ快適に運営するためには、定期的な点検や補修、維持管理が欠かせません。<br />当社では、芝コースやダートコースなど、さまざまな馬場の特性に応じた営繕工事を行うとともに、厩舎などの建築物の点検・補修にも対応しています。<br />大規模な馬術競技大会に使用される本格的な競技場から、乗馬体験施設まで、豊富な施工実績を活かし、馬事施設の良好な環境の維持と安全性の向上をサポートいたします。',
    ),

);


// 馬事事業の施工実績カテゴリー
$works_term = get_term_by(
    'slug',
    'horse',
    'works_cat'
);

$works_url = get_post_type_archive_link('works');

if ($works_term && !is_wp_error($works_term)) {

    $term_url = get_term_link($works_term);

    if (!is_wp_error($term_url)) {
        $works_url = $term_url;
    }

}
?>


<div id="service-wrapper" class="serviceDetail serviceDetail--horse">


    <!-- ========================================
         共通ヒーロー
    ========================================= -->

    <section id="herohead">

        <div class="overlayer">

            <div class="head_titarea">

                <div class="pageJPTitle">
                    事業案内
                </div><!-- /.pageJPTitle -->

                <h1 class="pageTitle">
                    SERVICE
                </h1><!-- /.pageTitle -->

            </div><!-- /.head_titarea -->

        </div><!-- /.overlayer -->

    </section><!-- /#herohead -->


    <main id="serviceDetail">


        <!-- ========================================
             パンくず
        ========================================= -->

        <section id="breadcrumb">

            <div class="container">

                <div class="row justify-content-center">

                    <?php include_once(get_stylesheet_directory() . '/global-templates/breadcrumb.php'); ?>

                </div><!-- /.row -->

            </div><!-- /.container -->

        </section><!-- /#breadcrumb -->



        <!-- ========================================
             アイコン付きタイトル
        ========================================= -->

        <div class="serviceDetailTitle">

            <div class="serviceDetailTitle__icon">

                <img
                    src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/service/img/icon_horse.svg'); ?>"
                    alt=""
                >

            </div><!-- /.serviceDetailTitle__icon -->

            <div class="serviceDetailTitle__en">
                HORSE AFFAIR
            </div>

            <h2 class="serviceDetailTitle__jp">
                馬事事業
            </h2>

        </div><!-- /.serviceDetailTitle -->



        <!-- ========================================
             馬事事業紹介
        ========================================= -->

        <section class="serviceDetailIntro">

            <div class="serviceDetailIntro__inner">

                <h2 class="serviceDetailIntro__title">
                    人と馬が共に過ごす、<br>
                    安全で快適な環境を創造する。
                </h2>

                <div class="serviceDetailIntro__text">

                    <p>
                        当社の馬事事業は、馬場施設の新設・改修工事をはじめ、馬場柵や馬房の設置、馬術競技に関する各種設備の販売・施工など、馬事に関わる幅広い分野に対応しています。培ってきた施工技術と専門的な知識を活かし、人と馬の双方にとって安全で快適な環境づくりに取り組んでいます。
                    </p>

                    <p>
                        国内外からの馬事関連用品の仕入れから施工、定期的なメンテナンスまで、お客様の多様なニーズにお応えし、馬事施設のより良い環境づくりと馬事文化の発展に貢献してまいります。
                    </p>

                </div><!-- /.serviceDetailIntro__text -->

            </div><!-- /.serviceDetailIntro__inner -->

        </section><!-- /.serviceDetailIntro -->



        <!-- ========================================
             馬場施設工事
        ========================================= -->

        <section class="serviceField horseFacility">

            <div class="serviceField__inner">


                <!-- 大カテゴリタイトル -->

                <div class="serviceSectionTitle">

                    <h2 class="serviceSectionTitle__jp">
                        馬場施設工事
                    </h2>

                    <div class="serviceSectionTitle__en">
                        HORSE FACILITY CONSTRUCTION
                    </div>

                </div><!-- /.serviceSectionTitle -->



                <!-- 馬場施設工事の紹介文 -->

                <div class="horseFacility__intro">

                    <p>
                        当社は、総合馬術や障害馬術などの競技に使用される馬場施設の整備を得意としています。
                    </p>

                    <p>
                        馬場施設の施工には、一般的な施設とは異なる専門的な知識と技術が求められます。当社では、豊富な施工実績と確かな技術力を活かし、人と馬の安全性はもちろん、競技環境や機能性、美観にも配慮した施設づくりをご提案いたします。
                    </p>

                </div><!-- /.horseFacility__intro -->



                <!-- 小カテゴリ -->

                <div class="row serviceField__row">

                    <?php foreach ($horse_items as $item) : ?>

                        <div class="col-12 col-md-6 serviceField__col">

                            <article class="serviceField__card">


                                <!-- 施工写真 -->

                                <div class="serviceField__image">

                                    <img
                                        src="<?php echo esc_url($img_path . $item['image']); ?>"
                                        alt="<?php echo esc_attr($item['title']); ?>"
                                        loading="lazy"
                                    >

                                </div><!-- /.serviceField__image -->



                                <!-- 施工内容 -->

                                <div class="serviceField__body">

                                    <h3 class="serviceField__title">

                                        <?php echo esc_html($item['title']); ?>

                                    </h3>

                                    <p class="serviceField__text">

                                        <?php echo wp_kses($item['text'], array('br' => array())); ?>

                                    </p>

                                </div><!-- /.serviceField__body -->


                            </article><!-- /.serviceField__card -->

                        </div><!-- /.serviceField__col -->

                    <?php endforeach; ?>

                </div><!-- /.serviceField__row -->


            </div><!-- /.serviceField__inner -->

        </section><!-- /.horseFacility -->



        <!-- ========================================
             物品販売
        ========================================= -->

        <section class="serviceSales">

            <div class="serviceSales__inner">


                <!-- 大カテゴリタイトル -->

                <div class="serviceSectionTitle">

                    <h2 class="serviceSectionTitle__jp">
                        物品販売
                    </h2>

                    <div class="serviceSectionTitle__en">
                        EQUESTRIAN EQUIPMENT SALES
                    </div>

                </div><!-- /.serviceSectionTitle -->



                <div class="row serviceSales__row align-items-center">


                    <!-- 写真 -->

                    <div class="col-12 col-md-6">

                        <div class="serviceSales__image">

                            <img
                                src="<?php echo esc_url($img_path . 'horse03.jpg'); ?>"
                                alt="馬事関連用品"
                                loading="lazy"
                            >

                        </div><!-- /.serviceSales__image -->

                    </div><!-- /.col -->



                    <!-- 紹介文 -->

                    <div class="col-12 col-md-6">

                        <div class="serviceSales__text">

                            <p>
                                馬場施設の運営には、馬術競技用の障害物やポール、馬場柵、マット、厩舎用のパーテーションなど、さまざまな設備や物品が必要となります。
                            </p>

                            <p>
                                当社では、馬事施設に関連する各種物品を国内外から仕入れ、販売を行っています。施設の用途や規模、お客様のご要望に応じた製品をご提案し、安全で快適な馬事環境づくりをサポートいたします。
                            </p>

                            <p>
                                馬事関連用品の新規導入や交換などについても、お気軽にご相談ください。
                            </p>

                        </div><!-- /.serviceSales__text -->

                    </div><!-- /.col -->


                </div><!-- /.serviceSales__row -->


            </div><!-- /.serviceSales__inner -->

        </section><!-- /.serviceSales -->



        <!-- ========================================
             馬事事業の施工実績
        ========================================= -->

        <?php
        $horse_works = new WP_Query(array(
            'post_type'      => 'works',
            'post_status'    => 'publish',
            'posts_per_page' => 3,
            'orderby'        => 'date',
            'order'          => 'DESC',
            'no_found_rows'  => true,
            'tax_query'      => array(
                array(
                    'taxonomy' => 'works_cat',
                    'field'    => 'slug',
                    'terms'    => 'horse',
                ),
            ),
        ));
        ?>


        <?php if ($horse_works->have_posts()) : ?>

            <section class="serviceWorks">

                <div class="container">


                    <!-- タイトル -->

                    <div class="serviceSectionTitle">

                        <div class="serviceSectionTitle__en">
                            WORKS
                        </div>

                        <h2 class="serviceSectionTitle__jp">
                            馬事事業の施工実績
                        </h2>

                    </div><!-- /.serviceSectionTitle -->



                    <!-- 施工実績一覧 -->

                    <div class="row worksList_row">

                        <?php while ($horse_works->have_posts()) : ?>

                            <?php $horse_works->the_post(); ?>

                            <?php get_template_part('global-templates/works-card'); ?>

                        <?php endwhile; ?>

                    </div><!-- /.worksList_row -->



                    <!-- 一覧ボタン -->

                    <?php if ($works_url) : ?>

                        <div class="serviceWorks__more">

                            <a
                                href="<?php echo esc_url($works_url); ?>"
                                class="serviceButton"
                            >

                                施工実績一覧を見る

                                <span
                                    class="serviceButton__arrow"
                                    aria-hidden="true"
                                ></span>

                            </a>

                        </div><!-- /.serviceWorks__more -->

                    <?php endif; ?>


                </div><!-- /.container -->

            </section><!-- /.serviceWorks -->

        <?php endif; ?>

        <?php wp_reset_postdata(); ?>



        <!-- ========================================
             他の事業ページへのナビゲーション
        ========================================= -->

        <section class="serviceNavigation">

            <div class="serviceNavigation__inner">

                <div class="row serviceNavigation__row">


                    <!-- 事業案内 -->

                    <div class="col-12 col-md-4">

                        <a
                            href="<?php echo esc_url(home_url('/service/')); ?>"
                            class="serviceNavigation__link serviceNavigation__link--all"
                        >

                            <span class="serviceNavigation__en">
                                SERVICE
                            </span>

                            <span class="serviceNavigation__jp">
                                事業案内
                            </span>

                            <span
                                class="serviceNavigation__arrow"
                                aria-hidden="true"
                            ></span>

                        </a>

                    </div><!-- /.col -->



                    <!-- 土木事業 -->

                    <div class="col-12 col-md-4">

                        <a
                            href="<?php echo esc_url(home_url('/service/civil/')); ?>"
                            class="serviceNavigation__link serviceNavigation__link--civil"
                        >

                            <span class="serviceNavigation__en">
                                CIVIL ENGINEERING
                            </span>

                            <span class="serviceNavigation__jp">
                                土木事業
                            </span>

                            <span
                                class="serviceNavigation__arrow"
                                aria-hidden="true"
                            ></span>

                        </a>

                    </div><!-- /.col -->



                    <!-- 建築事業 -->

                    <div class="col-12 col-md-4">

                        <a
                            href="<?php echo esc_url(home_url('/service/architecture/')); ?>"
                            class="serviceNavigation__link serviceNavigation__link--architecture"
                        >

                            <span class="serviceNavigation__en">
                                ARCHITECTURE
                            </span>

                            <span class="serviceNavigation__jp">
                                建築事業
                            </span>

                            <span
                                class="serviceNavigation__arrow"
                                aria-hidden="true"
                            ></span>

                        </a>

                    </div><!-- /.col -->


                </div><!-- /.serviceNavigation__row -->

            </div><!-- /.serviceNavigation__inner -->

        </section><!-- /.serviceNavigation -->


    </main><!-- /#serviceDetail -->

</div><!-- /#service-wrapper -->


<?php get_template_part('footer2'); ?>