<?php
defined('ABSPATH') || exit;
get_header();

$img_path = get_stylesheet_directory_uri() . '/assets/service/img/civil/';

// 施工分野
$civil_items = array(

    array(
        'title' => '土木工事',
        'image' => 'civil01.jpg',
        'text'  => '当社は、公共事業から民間事業まで、幅広い分野において豊富な施工実績を有しています。<br />土木工事は、地域の社会基盤を整備し、人々の暮らしや経済活動を支える重要な事業です。長年にわたり培ってきた経験と確かな技術力を活かし、安全性と品質を追求するとともに、地域に密着した施工を通じて、より快適で豊かな生活環境の創造に貢献してまいります。',
    ),

    array(
        'title' => '舗装工事',
        'image' => 'civil02.jpg',
        'text'  => '舗装工事は、人や車両が安全かつ快適に通行するための基盤となる重要な工事です。<br />当社では、長年の施工実績を通じて培った知識と技術を活かし、安全性・耐久性に優れた舗装工事を行っています。迅速かつ丁寧な施工を心掛け、地域の交通環境の向上と、快適な暮らしを支える道路づくりに努めています。',
    ),

    array(
        'title' => '河川工事',
        'image' => 'civil03.jpg',
        'text'  => '堤防や床止めなどの河川工事は、水害を未然に防ぎ、地域の皆様の生命と暮らしを守る重要な役割を担っています。また、河川は人々に安らぎを与えるとともに、多様な生物を育む貴重な自然環境でもあります。<br />当社では、治水機能の向上はもちろん、周辺環境や生態系、景観にも十分に配慮し、安全性と自然環境の調和を目指した施工に取り組んでいます。',
    ),

    array(
        'title' => '橋梁工事',
        'image' => 'civil04.jpg',
        'text'  => '橋梁は、人と地域をつなぎ、交通の利便性を高める社会基盤であるとともに、地域の象徴となる重要な構造物です。<br />当社では、人や車両が通行する上部工から、橋台や橋脚などの構造物を支える下部工まで、幅広い橋梁工事に対応しています。豊富な経験と確かな施工技術により、安全性と耐久性を追求し、将来にわたって安心して利用できる交通基盤の整備に貢献しています。',
    ),

    array(
        'title' => '治山・法面工事',
        'image' => 'civil05.jpg',
        'text'  => '道路や住宅地の整備に伴って生じる人工斜面や自然斜面は、適切な対策を施すことで、土砂崩れや斜面崩壊などの災害リスクを軽減することができます。<br />当社では、地形や地質、周辺環境の特性を踏まえた治山・法面工事を行い、斜面の安定化と自然環境の保全に努めています。確かな技術による防災・減災対策を通じて、地域の皆様が安心して暮らせる環境づくりを支えています。',
    ),

    array(
        'title' => '宅地造成工事',
        'image' => 'civil06.jpg',
        'text'  => '公共施設や集合住宅、個人住宅など、さまざまな土地利用の目的に応じた宅地造成工事を手掛けています。また、土地の荒廃防止や災害復旧を目的とした造成工事にも対応しています。<br />当社では、計画・設計から施工まで一貫した対応が可能です。関係法令や条例を遵守し、土地の特性や周辺環境に配慮しながら、安全で良質な生活環境の基盤となる土地づくりを行っています。',
    ),

    array(
        'title' => '管更生工事',
        'image' => 'civil07.jpg',
        'text'  => 'ガス管や上下水道管などのライフラインは、人々の暮らしや社会活動を支える重要な設備です。<br />当社では、地上からの大規模な掘削を伴わずに既設管路を補強・更生する技術を有し、管路の機能回復と長寿命化に取り組んでいます。周辺環境や地域生活への影響を抑えながら、老朽化対策や災害時のライフライン確保にも対応し、安心で持続可能な社会基盤の維持に貢献しています。',
    ),

    array(
        'title' => '災害復旧工事',
        'image' => 'civil08.jpg',
        'text'  => '地震や台風、豪雨などの自然災害から地域の暮らしを守り、被災した社会基盤を復旧することは、建設業が担う重要な使命の一つです。<br />当社では、街路や幹線道路の整備、砂防施設や堤防の新設・補修、地下通路関連の工事など、幅広い施工を通じて災害復旧および防災・減災対策に取り組んでいます。これまで培ってきた技術と経験を活かし、地域の早期復興と災害に強いまちづくりに貢献してまいります。',
    ),

);

// 土木事業の施工実績カテゴリー
$works_term = get_term_by(
    'slug',
    'civil',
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
     class="serviceDetail serviceDetail--civil">

    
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
        <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/service/img/icon_civil.svg'); ?>" alt="">
    </div>

    <div class="serviceDetailTitle__en">
        CIVIL ENGINEERING
    </div>

    <h2 class="serviceDetailTitle__jp">
        土木事業
    </h2>

</div><!-- /.serviceDetailTitle -->

        <!-- ========================================
             土木事業紹介
        ========================================= -->

        <section class="serviceDetailIntro">

            <div class="serviceDetailIntro__inner">

                <h2 class="serviceDetailIntro__title">
                    確かな技術で社会基盤を築き、<br>
                    地域の安全と暮らしを支える。
                </h2>

                <div class="serviceDetailIntro__text">

                    <p>
                        当社の土木事業は、道路・橋梁・河川・宅地造成などの社会基盤整備から、災害復旧工事に至るまで、幅広い分野にわたります。長年にわたり培ってきた豊富な経験と確かな技術力を活かし、一つひとつの工事に誠実に向き合いながら、安全管理・品質管理・法令遵守を徹底しています。
                    </p>

                    <p>
                        地域の暮らしを支える社会基盤の整備を通じて、自然環境との調和を図りながら、安全・安心で持続可能なまちづくりに貢献してまいります。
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

                    <?php foreach ($civil_items as $item) : ?>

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
             土木事業の施工実績
        ========================================= -->

        <?php
$civil_works = new WP_Query(array(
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
            'terms'    => 'civil',
        ),
    ),
));
?>

<?php if ($civil_works->have_posts()) : ?>

    <section class="serviceWorks">

        <div class="container">

            <div class="serviceSectionTitle">
                <div class="serviceSectionTitle__en">
                    WORKS
                </div>
                <h2 class="serviceSectionTitle__jp">
                    土木事業の施工実績
                </h2>
            </div>

            <div class="row worksList_row">

                <?php while ($civil_works->have_posts()) : ?>
                    <?php $civil_works->the_post(); ?>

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

                        <a href="<?php echo esc_url(home_url('/service/architecture/')); ?>"
                           class="serviceNavigation__link serviceNavigation__link--architecture">

                            <span class="serviceNavigation__en">
                                ARCHITECTURE
                            </span>

                            <span class="serviceNavigation__jp">
                                建築事業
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