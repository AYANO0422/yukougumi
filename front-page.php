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


<!-- heroHead ------------------------------------------------> 
    <section id="heroHead">
      <div class="overlayer"></div>

        <video src="<?php echo get_stylesheet_directory_uri(); ?>/assets/index/img/kv_pc.mp4" autoplay loop muted playsinline>
          <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/index/img/main_kv.jpg" alt="">
        </video>

  <div class="pageTitleWrapper">
    <h2 class="pageTitle">あなたと創るミライのまちづくり</h2>

    <button
      type="button"
      class="youtubeModalBtn"
      data-youtube="https://www.youtube.com/watch?v=U8nebBEZjrk"
    >
      <img
        src="<?php echo get_stylesheet_directory_uri(); ?>/assets/index/img/mov.svg"
        alt="動画を見る"
      >
    </button>
  </div><!-- /.pageTitleWrapper -->


  <a class="scroll" href="#service">SCROLL</a>

<!-- news ------------------------------------------------> 
  <div id="news">
    <div class="newsTitle">NEWS <span>お知らせ</span></div><!-- /.newsTitle -->
      <div class="newsWrapper">
        <div class="news_area">
          <div class="newsContentWrapper">
            <?php
              if (is_user_logged_in()):
              $post_status = array( 'publish', 'future', 'draft' );
              else:
              $post_status = 'publish';
              endif;
              $args = array(
              'post_type' => array('news'), /* カスタム投稿名 */
              'posts_per_page' => 1, /* 表示する数 */
              'orderby' => '',
              'order' => 'DESC' ,//表示順を指定します。
              'post_status' => $post_status,
              );
            ?>
            <?php
              $myposts = get_posts($args);
              if (empty($myposts)) { // 記事がない時の処理
            ?>

            <?php }else{ ?>

            <div class="container newsContainer">
              <div class="row justify-content-center">
                <?php $my_query = new WP_Query( $args ); ?>
                <?php while ( $my_query->have_posts() ) : $my_query->the_post(); ?>

                <div class="col-12 newsCol">
                  <ul class="newsBox">
                    <li class="dscWrapper">
                      <div class="date"><?php the_time('Y.m.d');?></div>
                      <?php
                        $terms = get_the_terms($post->ID, 'news_cat');
                        if ( $terms ) {
                          echo '<ul class="duration">';
                          foreach ( $terms as $term ) {
                          $term_link = get_term_link( $term );
                          echo '<li><a href="'.esc_url( $term_link ).'">'.$term->name.'</a></li>';
                          }
                          echo '</ul>';
                        }
                      ?>
                      <a href="<?php the_permalink(); ?>" class="title"><?php the_title(); ?></a><!-- /.title -->
                       
                    </li><!-- /.dscWrapper -->
                  </ul><!-- /.newsBox -->
                </div><!-- /.col-12 newsCol -->
                <?php endwhile; ?>
                <?php wp_reset_postdata(); ?>
              </div><!-- /.row -->
            </div><!-- /.container -->
            <?php } ?>
          </div><!-- /.newsContentWrapper -->
          <a href="<?php echo esc_url(home_url("/news/") ); ?>" class="arrowLink">
	          <span class="arrowLinkText">お知らせ一覧</span>
	          <span class="arrowLinkArrow"></span>
          </a>

      </div>
    </div><!-- /.newsWrapper -->
  </div><!-- /#news -->

</section><!-- /#heroHead -->



<!-- lead ------------------------------------------------> 
<section id="lead">
  <div class="container">
    <div class="row justify-content-center align-items-center">
      <img class="slogan" src="<?php echo get_stylesheet_directory_uri(); ?>/assets/index/img/slogan.svg" alt="Building Tomorrow's Communities, Together.">
      <div class="tit_area">
        <div class="tit_sub">Company<span>当社について</span></div>
        <h2 class="top_tit">あなたと創る<br />ミライのまちづくり</h2>
      </div><!-- /.tit_area -->
      <div class="lead_inner">
        <p>
          神戸の街とともに歩み続けてきた株式会社友興組。<br />
          昭和32年の創業以来、総合建設業として地域の皆様に支えられながら、<br class="pc">一つひとつの仕事に誠実に向き合い、確かな信頼を積み重ねてまいりました。<br />
          建設とは、建物をつくるだけではなく、人々の暮らしを支え、<br class="pc">未来へつながる街を築く仕事だと私たちは考えています。<br />            
          「あなたと創る未来のまちづくり」をスローガンに、<br class="pc">お客様や地域の皆様とのつながりを大切にし、安全・品質・技術力を追求しながら、<br class="pc">より快適で安心できる環境づくりに取り組んでまいります。<br />
          これからも神戸の未来を支えるパートナーとして、誠実なものづくりを通じて社会に貢献し、<br class="pc">次の世代へ誇れる街づくりを目指してまいります。
        </p>
      </div><!-- /.lead_inner -->
      <div class="lead_img">
        <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/index/img/img01.jpg" alt="株式会社 友興組">
      </div><!-- /.lead_img -->
      <div class="btn_area">
        <a class="st_btn">当社について</a></li>
      </div><!-- /.btn_area -->
      

      <div class="lead_bn_area">
        <div class="container">
          <div class="row g-4">
            <div class="col-12 col-md-6">
              <a href="/page01/" class="lead_bn">
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/index/img/img02.jpg" alt="災害時建設業事業継続力">
                <span class="lead_bn__text">災害時建設業事業継続力</span>
              </a>
            </div><!-- /.col-12 col-md-6 -->
            <div class="col-12 col-md-6">
              <a href="/page02/" class="lead_bn">
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/index/img/img03.jpg" alt="環境保全への取り組み">
                <span class="lead_bn__text">環境保全への取り組み</span>
              </a>
            </div><!-- /.col-12 col-md-6 -->
          </div><!-- /.row g-4 -->
        </div><!-- /.container -->
      </div><!-- /.lead_bn_area -->

    </div><!-- /.row -->
  </div><!-- /.container -->
</section><!-- /#lead -->



<!-- flowSlide ------------------------------------------------>
<section class="flowSlide">
  <div class="flowSlide__track">
    <div class="flowSlide__group">
      <div class="flowSlide__item">
        <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/index/img/slide/slide01.jpg" alt="">
      </div>
      <div class="flowSlide__item">
        <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/index/img/slide/slide02.jpg" alt="">
      </div>
      <div class="flowSlide__item">
        <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/index/img/slide/slide03.jpg" alt="">
      </div>
      <div class="flowSlide__item">
        <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/index/img/slide/slide04.jpg" alt="">
      </div>
    </div><!-- flowSlide__group -->

    <div class="flowSlide__group">
      <div class="flowSlide__item">
        <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/index/img/slide/slide01.jpg" alt="">
      </div>
      <div class="flowSlide__item">
        <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/index/img/slide/slide02.jpg" alt="">
      </div>
      <div class="flowSlide__item">
        <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/index/img/slide/slide03.jpg" alt="">
      </div>
      <div class="flowSlide__item">
        <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/index/img/slide/slide04.jpg" alt="">
      </div>
    </div><!-- flowSlide__group -->
  </div><!-- .flowSlide__track -->
</section><!-- .flowSlide -->



<!-- service ------------------------------------------------>
<section id="service">
  <div class="container">
    <div class="row justify-content-center align-items-center">
      <div class="tit_area">
        <div class="tit_sub">SERVICE<span>事業案内</span></div>
        <h2 class="top_tit">地域の未来を支え、<br />暮らしを築く。</h2>
        <p class="top_txt">
          弊社では土木・建築・馬事事業を通じて、<br />
          安全・快適な暮らしと持続可能な地域づくりに貢献しています。
        </p>
      </div><!-- /.tit_area -->

      <div class="service_img">
        <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/index/img/service_chart.png" alt="チャート">
      </div><!-- /.service_img -->

      </div><!-- /.row -->
  </div><!-- /.container -->


      <div class="serviceList">
        <!-- 土木事業 -->
        <div class="serviceList__item">
          <div class="serviceList__image">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/index/img/service_img01.jpg" alt="土木事業">
          </div><!-- serviceList__image -->
          <div class="serviceList__content">
            <div class="serviceList__contentInner">
              <div class="serviceList__icon">
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/index/img/service_icon01.svg" alt="土木事業">
              </div><!-- serviceList__icon -->
              <p class="serviceList__en green">CIVIL ENGINEERING</p>
              <h2 class="serviceList__title">土木事業</h2>
              <p class="serviceList__text">
                当社は、長きにわたってトンネル・橋・道路・ダム・構造物道路など地域社会や人々の生活に深く携わってきました。自然環境と共存した国土の形成に大きくかかわる事業であることを念におき、設備を許さぬ姿勢で施工いたします。
              </p>
              <a href="#" class="arrowLink">
	              <span class="arrowLinkText">VIEW MORE</span>
	              <span class="arrowLinkArrow"></span>
              </a>
            </div><!-- serviceList__contentInner -->
          </div><!-- serviceList__content -->
        </div><!-- serviceList__item -->


        <!-- 建築事業 -->
        <div class="serviceList__item">
          <div class="serviceList__image order-md-2">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/index/img/service_img02.jpg" alt="建築事業">
          </div><!-- .serviceList__image .order-md-2 -->

          <div class="serviceList__content order-md-1">
            <div class="serviceList__contentInner">
              <div class="serviceList__icon">
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/index/img/service_icon02.svg" alt="建築事業">
              </div><!-- .serviceList__icon -->
              <p class="serviceList__en pink">ARCHITECTURE</p>
              <h2 class="serviceList__title">建築事業</h2>
              <p class="serviceList__text">
                地域の発展に欠かせぬ、教育・福祉・医療施設、オフィス、商業施設、工場。そしてすべての方に豊かな生活を送っていただくために、個人住宅から集合住宅に至るまで幅広い分野で要請にお応えいたします。
              </p>
              <a href="#" class="arrowLink">
	              <span class="arrowLinkText">VIEW MORE</span>
	              <span class="arrowLinkArrow"></span>
              </a>
            </div><!-- .serviceList__contentInner -->
          </div><!-- .serviceList__content .order-md-1 -->
        </div><!-- .serviceList__item -->


        <!-- 馬事事業 -->
        <div class="serviceList__item">
          <div class="serviceList__image">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/index/img/service_img03.jpg" alt="馬事事業">
          </div><!-- .serviceList__image -->
          <div class="serviceList__content">
            <div class="serviceList__contentInner">
              <div class="serviceList__icon">
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/index/img/service_icon03.svg" alt="馬事事業">
              </div><!-- .serviceList__icon -->
              <p class="serviceList__en blue">HORSE AFFAIR</p>
              <h2 class="serviceList__title">馬事事業</h2>
              <p class="serviceList__text">
                馬事に関する工事を施工いたします。馬場・厩舎・馬房・馬術競技などの物品を国内外から仕入れ、販売や施工も承っております。馬場施設の新設を定期的なメンテナンスをお考えであれば当社にお任せください。
              </p>
              <a href="#" class="arrowLink">
	              <span class="arrowLinkText">VIEW MORE</span>
	              <span class="arrowLinkArrow"></span>
              </a>
            </div><!-- .serviceList__contentInner -->
          </div><!-- .serviceList__content -->
        </div><!-- .serviceList__item -->
      </div><!-- /.serviceList -->
      <div class="btn_area">
        <a class="st_btn">事業案内</a></li>
      </div><!-- /.btn_area -->
    
  </section><!-- /#service -->


<!-- works ------------------------------------------------>
  <section class="works">
  <div class="container">
    <div class="row justify-content-center align-items-center">
      <div class="tit_area">
        <div class="tit_sub">WORKS<span>施工実績</span></div>
        <h2 class="top_tit">積み重ねた実績が、<br />信頼の証です。</h2>
        <p class="top_txt">
          地域に根ざした施工を通じて培ってきた技術と経験。<br />
          その一つひとつの実績が、安心して任せていただける品質につながっています。
        </p>
      </div><!-- /.tit_area -->

      <?php
        $works_query = new WP_Query(
          array(
          'post_type'      => 'works',
          'posts_per_page' => 3,
          'post_status'    => 'publish',
          'orderby'        => 'date',
          'order'          => 'DESC',
        )
        );
      ?>

      <?php if ( $works_query->have_posts() ) : ?>
      <div class="row works__list">
        <?php while ( $works_query->have_posts() ) : $works_query->the_post(); ?>
          <div class="col-12 col-md-4">
            <article class="works__item">
              <a href="<?php the_permalink(); ?>" class="works__link">
              <?php if ( has_post_thumbnail() ) : ?>

                <div class="works__image">

                  <?php
                    $terms = get_the_terms( get_the_ID(), 'works_cat' );

                    if ( $terms && ! is_wp_error( $terms ) ) :
                    $term = $terms[0];
                  ?>

                    <span class="works__category works__category--<?php echo esc_attr( $term->slug ); ?>">
                    <?php echo esc_html( $term->name ); ?>
                  </span>

              <?php endif; ?>


              <?php
                the_post_thumbnail(
                  'large',
                array(
                  'alt' => get_the_title(),
                )
              );  
              ?>

            </div><!-- /.works__image -->

            <?php endif; ?>
                <div class="works__body">
                  <?php
                  $terms = get_the_terms( get_the_ID(), 'works_category' );
                  if ( $terms && ! is_wp_error( $terms ) ) :
                  ?>
                    <span class="works__category"><?php echo esc_html( $terms[0]->name ); ?></span>
                  <?php endif; ?>
                  <h3 class="works__name"><?php the_title(); ?></h3>
                  <?php
                    $schedule = get_post_meta(
                      get_the_ID(),
                      'schedule',
                      true
                    );
                    if ( $schedule ) :
                    ?>
                      <time class="works__date">
                        <?php echo esc_html( $schedule ); ?>
                      </time>

                    <?php endif; ?>
                </div><!-- /.works__body -->
              </a><!-- /.works__link -->
            </article><!-- /.works__item -->
          </div><!-- /.col-12 .col-md-4 -->
        <?php endwhile; ?>
      </div><!-- /.row .works__list -->
    <?php endif; ?>
    <?php wp_reset_postdata(); ?>


      <div class="btn_area">
        <a class="st_btn">施工実績</a></li>
      </div><!-- /.btn_area -->

      </div><!-- /.row -->
  </div><!-- /.container -->
</section><!-- /#works -->


<!-- recruit ------------------------------------------------>
<section id="recruit">
  <div class="recruitKV">
    <div class="recruitKV__movie">
      <video
        autoplay
        muted
        loop
        playsinline
        poster="<?php echo get_stylesheet_directory_uri(); ?>/assets/recruit/img/kv.jpg"
      >
        <source
          src="<?php echo get_stylesheet_directory_uri(); ?>/assets/index/img/recruite_pc.mp4"
          type="video/mp4"
        >
      </video>
    </div>

    <div class="recruitKV__overlay"></div>
    <div class="recruitKV__content">
      <div class="container">
        <div class="recruitKV__heading">
          <div class="tit_area">
            <div class="tit_sub">RECRUIT<span>採用情報</span></div>
            <h2 class="top_tit">未来を築くのは、<br />あなたの一歩です。</h2>
            <p class="top_txt">
              これまで培ってきた技術と経験を次の世代へ。<br />
              未経験の方も安心して挑戦できる環境で、一緒に地域の未来を支えていきませんか。
            </p>
          </div><!-- /.tit_area -->
        </div><!-- /.recruitKV__heading --> 

        <div class="recruitKV__links">
          <a href="/recruit/" class="recruitKV__link">
            <span>採用情報</span>
          </a>
          <a href="/recruit/new-graduate/" class="recruitKV__link">
            <span class="recruitKV__badge recruitKV__badge--blue">
              新卒採用
            </span>
            <span class="recruitKV__logo recruitKV__logo--re">
              <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/index/img/recruit_re.svg" alt="RE就活キャンパス">
            </span>
          </a>
          <a href="/recruit/career/" class="recruitKV__link">
            <span class="recruitKV__badge recruitKV__badge--pink">
              中途採用
            </span>
            <span class="recruitKV__logo recruitKV__logo--en">
              <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/index/img/recruit_en.svg" alt="en転職">
            </span>
          </a>
        </div><!-- /.recruitKV__links -->
      </div><!-- /.container -->
    </div><!-- /.recruitKV__content -->
  </div><!-- /.recruitKV -->

  <div class="recruitInterview">
    <div class="container">
      <div class="recruitInterview__heading">
        <div class="tit_area">
            <div class="tit_sub">INTERVIEW<span>社員インタビュー</span></div>
          </div><!-- /.tit_area -->
      </div><!-- /.recruitInterview__heading -->
      <div class="row recruitInterview__list">
        <div class="col-12 col-md-4">
          <a href="#" class="recruitInterview__item">
            <img
              src="<?php echo get_stylesheet_directory_uri(); ?>/assets/index/img/recruit_int01.jpg"
              alt="Y.Fさん"
            >
            <div class="recruitInterview__caption">
              <span class="recruitInterview__job">施工管理</span>
              <span class="recruitInterview__name">Y.Fさん</span>
            </div><!-- /.recruitInterview__caption -->
          </a>
        </div><!-- /.col-12 .col-md-4 -->
        <div class="col-12 col-md-4">
          <a href="#" class="recruitInterview__item">
            <img
              src="<?php echo get_stylesheet_directory_uri(); ?>/assets/index/img/recruit_int02.jpg"
              alt="Y.Fさん"
            >
            <div class="recruitInterview__caption">
              <span class="recruitInterview__job">施工管理</span>
              <span class="recruitInterview__name">Y.Mさん</span>
            </div><!-- /.recruitInterview__caption -->
          </a>
        </div><!-- /.col-12 .col-md-4 -->
        <div class="col-12 col-md-4">
          <a href="#" class="recruitInterview__item">
            <img
              src="<?php echo get_stylesheet_directory_uri(); ?>/assets/index/img/recruit_int03.jpg"
              alt="Y.Fさん"
            >
            <div class="recruitInterview__caption">
              <span class="recruitInterview__job">施工管理</span>
              <span class="recruitInterview__name">S.Mさん</span>
            </div><!-- /.recruitInterview__caption -->
          </a>
        </div><!-- /.col-12 .col-md-4 -->


      </div><!-- /.row .recruitInterview__list -->
      <div class="btn_area">
        <a href="/recruit/interview/" class="st_btn">社員インタビュー</a></li>
      </div><!-- /.btn_area -->
    </div><!-- /.container -->
  </div><!-- /.recruitInterview -->
</section><!-- /#recruit -->


<!-- blog ------------------------------------------------>
<section id="blog_area">
  <div  class="blog">
  <div class="container">
    <div class="blog__head">
      <div class="tit_area">
        <div class="tit_sub">
          BLOG<span>ブログ</span>
        </div>
      </div><!-- /.tit_area -->

      <div class="blog__nav">
        <button type="button" class="blog__nav-btn blog__prev">
          <span class="blog__circle">
            <span class="blog__arrow blog__arrow--prev"></span>
          </span>
          <span class="blog__nav-text">PREV</span>
        </button>

        <button type="button" class="blog__nav-btn blog__next">
          <span class="blog__circle">
            <span class="blog__arrow blog__arrow--next"></span>
          </span>
          <span class="blog__nav-text">NEXT</span>
        </button>
      </div><!-- /.blog__nav -->
    </div><!-- /.blog__head -->
    <?php
    $blog_query = new WP_Query(
      array(
        'post_type'      => 'blog',
        'posts_per_page' => 8,
        'post_status'    => 'publish',
        'orderby'        => 'date',
        'order'          => 'DESC',
      )
    );
    ?>
    <?php if ( $blog_query->have_posts() ) : ?>
      <div class="swiper blog__slider">
        <div class="swiper-wrapper">
          <?php while ( $blog_query->have_posts() ) : $blog_query->the_post(); ?>
            <div class="swiper-slide">
              <article class="blog__item">
                <a href="<?php the_permalink(); ?>" class="blog__link">
                  <?php if ( has_post_thumbnail() ) : ?>
                    <div class="blog__image">

                      <?php
                      the_post_thumbnail(
                        'large',
                        array(
                          'alt' => get_the_title(),
                        )
                      );
                      ?>

                    </div><!-- /.blog__image -->

                  <?php endif; ?>

                  <div class="blog__body">
                    <time
                      class="blog__date"
                      datetime="<?php echo esc_attr( get_the_date( 'Y-m-d' ) ); ?>"
                    >
                      <?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?>
                    </time>
                    <h3 class="blog__title">
                      <?php the_title(); ?>
                    </h3>
                  </div><!-- /.blog__body -->
                </a><!-- /.blog__link -->
              </article><!-- /.blog__item -->
            </div><!-- /.swiper-slide -->
          <?php endwhile; ?>

        </div><!-- /.swiper-wrapper -->
      </div><!-- /.swiper .blog__slider -->
    <?php endif; ?>


    <?php wp_reset_postdata(); ?>


    <div class="btn_area">
      <a
        href="<?php echo esc_url( get_post_type_archive_link( 'blog' ) ); ?>"
        class="st_btn"
      >
        ブログ記事一覧
      </a>
    </div><!-- /.btn_area -->
  </div><!-- /.container -->
  </div><!-- /.blog -->
</section><!-- /#blog_area -->

<!-- insta ------------------------------------------------>    
<div class="insta_bn_area">
<div class="container">
  <a href="https://www.instagram.com/yuukougumi/" class="insta_bn" target="_blank" rel="noopener">
    <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/index/img/insta_bn.png" alt="当社のインスタグラムはこちら！">
    <span class="insta_bn__text">
      <img
        src="<?php echo get_stylesheet_directory_uri(); ?>/assets/common/img/icon_insta.svg"
        alt="instagram"
      >
      <span class="insta_bn__text__en">instagram</span>
      <span class="insta_bn__text__jp">当社のインスタグラムはこちら！</span>
      
    </span>
  </a>
  </div>
</div><!-- /.insta_bn_area -->


<!-- access ------------------------------------------------>     
<section id="access">
  <iframe 
    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3281.0142309819953!2d135.12583899999998!3d34.6795903!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x600085db574055b3%3A0x234da1d66e816a4b!2z5Y-L6IiI57WE!5e0!3m2!1sja!2sjp!4v1790670781570!5m2!1sja!2sjp" 
    width="100%" 
    height="450" 
    style="border:0;" 
    allowfullscreen="" 
    loading="lazy" 
    referrerpolicy="strict-origin-when-cross-origin">
  </iframe>
</section><!-- /#access -->





</main>
</div><!-- #content -->
</div><!-- #page-wrapper -->




<?php
get_footer();