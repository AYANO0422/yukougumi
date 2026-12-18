<?php
defined('ABSPATH') || exit;
get_header();

$img_path = get_stylesheet_directory_uri() . '/assets/service/img/architecture/';

// 施工分野
$architecture_items = array(

    array(
        'title' => '建築一式工事',
        'image' => 'architecture01.jpg',
        'text'  => '学校や医療施設などの公共性が求められる建築物から、デザイン性や快適性を重視する商業施設、機能性や動線計画が重要となる工場まで、幅広い建築工事に対応しています。<br />当社では、豊富な施工実績と培ってきた技術力を活かし、お客様の多様なニーズや施設の用途に応じた最適なプランをご提案いたします。安全性・品質・快適性を追求し、より豊かな空間づくりに取り組んでいます。',
    ),

    array(
        'title' => '仮設足場工事',
        'image' => 'architecture02.jpg',
        'text'  => '建築物や構造物の施工、外壁塗装などに必要となる仮設足場や養生シートの設置を行っています。仮設足場は、作業に携わる人々の安全を確保し、工事を円滑に進めるための重要な設備です。<br />当社では、現場の状況や施工内容に応じた適切な足場の設置を行い、安全管理を徹底しています。作業員の安全を守るとともに、円滑な工程管理を通じて、お客様の利益と信頼につながる丁寧な施工を心掛けています。',
    ),

    array(
        'title' => '土工事',
        'image' => 'architecture03.jpg',
        'text'  => '土工事は、建築物や構造物の施工に伴う掘削、土砂の運搬などを行う工事であり、建物の基礎や地下構造物を築くための重要な工程です。<br />当社では、地形や地質、地下水などの現場条件を十分に把握し、必要に応じて排水や土留めなどの対策を講じています。綿密な施工計画と適切な工程管理により、安全で確実な施工を行い、建築物を支える強固な基盤づくりに努めています。',
    ),

    array(
        'title' => '外構工事',
        'image' => 'architecture04.jpg',
        'text'  => '外構工事は、フェンスや門扉、駐車スペース、植栽など、建築物の周辺環境を整備する工事です。建物の印象を高めるだけでなく、安全性や利便性、快適性を向上させる重要な役割を担っています。<br />当社では、石材やタイル、コンクリートをはじめ、排水設備や配管、植栽などに関する幅広い知識と技術を活かし、建築物や周辺環境との調和に配慮した施工を行っています。機能性と景観を兼ね備えた、快適な空間づくりをご提案いたします。',
    ),

);


// 建築事業の施工実績カテゴリー
$works_term = get_term_by(
    'slug',
    'archi',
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


<div id="service-wrapper"
     class="serviceDetail serviceDetail--architecture">

    
<section id="herohead">
<div class="overlayer">
  <div class="head_titarea">
  <div class="pageJPTitle">事業案内</div><!-- /.pageJPTitle --> 
  <h1 class="pageTitle">SERVICE</h1><!-- /.pageTitle -->
	</div><!-- /.head_titarea -->
  </div><!-- /.overlayer -->
</section><!-- /#herohead -->


    <main id="serviceDetail">


        <section id="breadcrumb">
            <div class="container">
                <div class="row justify-content-center">
                    <?php include_once(get_stylesheet_directory() . '/global-templates/breadcrumb.php'); ?>
                </div><!-- /.row -->
            </div><!-- /.container -->
        </section><!-- /#breadcrumb -->

        <div class="serviceDetailTitle">

    <div class="serviceDetailTitle__icon">
        <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/service/img/icon_archi.svg'); ?>" alt="">
    </div>

    <div class="serviceDetailTitle__en">
        ARCHITECTURE
    </div>

    <h2 class="serviceDetailTitle__jp">
        建築事業
    </h2>

</div><!-- /.serviceDetailTitle -->


        <!-- ========================================
             建築事業紹介
        ========================================= -->

        <section class="serviceDetailIntro">

            <div class="serviceDetailIntro__inner">

                <h2 class="serviceDetailIntro__title">
                    多様なニーズに応える建築で、<br>
                    快適で豊かな空間を創造する。
                </h2>

                <div class="serviceDetailIntro__text">

                    <p>
                        当社の建築事業は、教育施設や医療・福祉施設、オフィス、商業施設、工場、住宅など、幅広い分野における建築工事を手掛けています。長年にわたり培ってきた豊富な経験と確かな技術力を活かし、建築物の用途やお客様の多様なニーズに応じた施工を行っています。安全性や品質はもちろん、機能性・快適性・デザイン性にも配慮し、一つひとつの工事に誠実に取り組んでいます。
                    </p>

                    <p>
                        人々が集い、働き、暮らす空間を創造する企業として、周辺環境との調和を図りながら、地域社会の発展とより豊かな生活環境の実現に貢献してまいります。
                    </p>

                </div>

            </div>

        </section><!-- /.serviceDetailIntro -->


        <!-- ========================================
             主な施工分野
        ========================================= -->

        <section class="serviceField">

            <div class="serviceField__inner">

                <div class="serviceSectionTitle">

                    <h2 class="serviceSectionTitle__jp">
                        主な施工分野
                    </h2>

                    <div class="serviceSectionTitle__en">
                        CONSTRUCTION FIELD
                    </div>

                </div>


                <div class="row serviceField__row">

                    <?php foreach ($architecture_items as $item) : ?>

                        <div class="col-6 col-md-4 col-lg-3 serviceField__col">

                            <article class="serviceField__card">

                                <div class="serviceField__image">

                                    <img
                                        src="<?php echo esc_url($img_path . $item['image']); ?>"
                                        alt="<?php echo esc_attr($item['title']); ?>"
                                        loading="lazy">

                                </div>

                                <div class="serviceField__body">

                                    <h3 class="serviceField__title">

                                        <?php echo esc_html($item['title']); ?>

                                    </h3>

                                    <p class="serviceField__text">
                                        <?php echo wp_kses($item['text'], array('br' => array())); ?>
                                    </p>

                                </div>

                            </article>

                        </div>

                    <?php endforeach; ?>

                </div>

            </div>

        </section><!-- /.serviceField -->


        <!-- ========================================
             建築事業の施工実績
        ========================================= -->

        <?php
        $architecture_works = new WP_Query(array(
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
                    'terms'    => 'archi',
                ),
            ),
        ));
        ?>


        <?php if ($architecture_works->have_posts()) : ?>

            <section class="serviceWorks">

                <div class="container">

                    <div class="serviceSectionTitle">

                        <div class="serviceSectionTitle__en">
                            WORKS
                        </div>

                        <h2 class="serviceSectionTitle__jp">
                            建築事業の施工実績
                        </h2>

                    </div>


                    <div class="row worksList_row">

                        <?php while ($architecture_works->have_posts()) : ?>

                            <?php $architecture_works->the_post(); ?>

                            <?php get_template_part('global-templates/works-card'); ?>

                        <?php endwhile; ?>

                    </div><!-- /.worksList_row -->


                    <?php if ($works_url) : ?>

                        <div class="serviceWorks__more">

                            <a href="<?php echo esc_url($works_url); ?>"
                               class="serviceButton">

                                施工実績一覧を見る

                                <span class="serviceButton__arrow"
                                      aria-hidden="true"></span>

                            </a>

                        </div>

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


                    <div class="col-12 col-md-4">

                        <a href="<?php echo esc_url(home_url('/service/')); ?>"
                           class="serviceNavigation__link serviceNavigation__link--all">

                            <span class="serviceNavigation__en">
                                SERVICE
                            </span>

                            <span class="serviceNavigation__jp">
                                事業案内
                            </span>

                            <span class="serviceNavigation__arrow"></span>

                        </a>

                    </div>


                    <div class="col-12 col-md-4">

                        <a href="<?php echo esc_url(home_url('/service/civil/')); ?>"
                           class="serviceNavigation__link serviceNavigation__link--civil">

                            <span class="serviceNavigation__en">
                                CIVIL ENGINEERING
                            </span>

                            <span class="serviceNavigation__jp">
                                土木事業
                            </span>

                            <span class="serviceNavigation__arrow"></span>

                        </a>

                    </div>


                    <div class="col-12 col-md-4">

                        <a href="<?php echo esc_url(home_url('/service/horse/')); ?>"
                           class="serviceNavigation__link serviceNavigation__link--horse">

                            <span class="serviceNavigation__en">
                                HORSE AFFAIR
                            </span>

                            <span class="serviceNavigation__jp">
                                馬事事業
                            </span>

                            <span class="serviceNavigation__arrow"></span>

                        </a>

                    </div>

                </div>

            </div>

        </section><!-- /.serviceNavigation -->


    </main><!-- /#serviceDetail -->

</div><!-- /#service-wrapper -->


<?php get_template_part('footer2'); ?>