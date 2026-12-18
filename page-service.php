<?php
defined('ABSPATH') || exit;
get_header();

$img_path = get_stylesheet_directory_uri() . '/assets/service/img/';

$service_items = array(

    // 土木事業
    array(
        'slug'  => 'civil',
        'title' => '土木事業',
        'en'    => 'CIVIL ENGINEERING',
        'image' => 'civil.jpg',
        'icon'  => 'icon_civil.svg',
        'text'  => '当社は、長きにわたってトンネル・橋梁・道路・ダム・高速道路など、地域社会や人々の生活に深く携わる土木工事を手掛けてまいりました。自然環境と共存した国土の形成に大きく関わる事業であることを心にとめ、妥協を許さぬ姿勢で施工いたします。',
    ),

    // 建築事業
    array(
        'slug'  => 'architecture',
        'title' => '建築事業',
        'en'    => 'ARCHITECTURE',
        'image' => 'archi.jpg',
        'icon'  => 'icon_archi.svg',
        'text'  => '地域の発展に欠かせない教育・福祉・医療施設、オフィス、商業施設、工場など、すべての方に豊かな生活を送っていただくために、個人住宅から集合住宅に至るまで、幅広い分野でご要望にお応えいたします。',
    ),

    // 馬事事業
    array(
        'slug'  => 'horse',
        'title' => '馬事事業',
        'en'    => 'HORSE AFFAIR',
        'image' => 'horse.jpg',
        'icon'  => 'icon_horse.svg',
        'text'  => '馬事に関する各種工事を施工いたします。馬場柵・馬房・馬術競技などの物品を国内外から仕入れ、販売や施工も承っております。馬場施設の新設や定期的なメンテナンスをお考えであれば、当社にお任せください。',
    ),

);
?>

<div id="service-wrapper">

<section id="herohead">
<div class="overlayer">
  <div class="head_titarea">
  <div class="pageJPTitle">事業案内</div><!-- /.pageJPTitle --> 
  <h1 class="pageTitle">SERVICE</h1><!-- /.pageTitle -->
	</div><!-- /.head_titarea -->
  </div><!-- /.overlayer -->
</section><!-- /#herohead -->



    <main id="service">

	<section id="breadcrumb">
	  <div class="container">
	    <div class="row justify-content-center">
		  <?php include_once(get_stylesheet_directory() . '/global-templates/breadcrumb.php'); ?>
	    </div><!-- /.row -->
	  </div><!-- /.container -->
  	</section><!-- /#breadcrumb -->


        <!-- ========================================
             事業案内 リード文
        ========================================= -->

        <section class="serviceIntro">

            <div class="serviceIntro__inner">

                <h2 class="serviceIntro__title">
                    3つの事業を通じて、<br>
                    暮らしを支え、未来を築く。
                </h2>

                <div class="serviceIntro__text">

                    <p>
                        当社は、土木事業・建築事業・馬事事業の3つの事業を通じて、社会基盤の整備と良質な生活環境の創造に取り組み、地域の皆様が安全・安心で快適に暮らせるまちづくりに貢献してまいりました。
                    </p>

                    <p>
                        これからも、培ってきた技術力と豊富な経験を活かし、多様化する社会のニーズに誠実に応えるとともに、地域社会の持続的な発展と自然環境との調和を目指してまいります。
                    </p>

                    <p>
                        人と地域、そして未来をつなぐ企業として、住環境に関わる総合的なサービスの提供を通じ、より豊かで暮らしやすい社会の実現に向けて、全力を尽くしてまいります。
                    </p>

                </div>

            </div>

        </section><!-- /.serviceIntro -->


        <!-- ========================================
             3つの事業
        ========================================= -->

        <section class="serviceList" aria-label="事業一覧">

            <div class="serviceList__inner">

                <div class="row serviceList__row">

				<?php foreach ($service_items as $item) : ?>

<div class="col-12 col-md-6 col-lg-4 serviceList__col">

	<a href="<?php echo esc_url(home_url('/service/' . $item['slug'] . '/')); ?>"
	   class="serviceCard__link">

		<article
			id="<?php echo esc_attr($item['slug']); ?>"
			class="serviceCard serviceCard--<?php echo esc_attr($item['slug']); ?>">

			<!-- 事業写真 -->
			<div class="serviceCard__image">

				<img
					src="<?php echo esc_url($img_path . $item['image']); ?>"
					alt="<?php echo esc_attr($item['title']); ?>"
					loading="lazy">

			</div>

			<!-- 事業タイトル -->
			<div class="serviceCard__heading">

				<div class="serviceCard__icon">

					<img
						src="<?php echo esc_url($img_path . $item['icon']); ?>"
						alt=""
						loading="lazy">

				</div>

				<div class="serviceCard__en">
					<?php echo esc_html($item['en']); ?>
				</div>

				<h2 class="serviceCard__title">
					<?php echo esc_html($item['title']); ?>
				</h2>

			</div>

			<!-- 説明文 -->
			<div class="serviceCard__body">

				<p>
					<?php echo esc_html($item['text']); ?>
				</p>

			</div>

			<!-- 詳細ページへのリンク -->
			<div class="serviceCard__more">

				<span>詳しく見る</span>

				<span class="serviceCard__arrow"></span>

			</div>

		</article>

	</a>

</div>

<?php endforeach; ?>

                </div><!-- /.row -->

            </div><!-- /.serviceList__inner -->

        </section><!-- /.serviceList -->

    </main><!-- /#service -->

</div><!-- /#service-wrapper -->


<?php
get_template_part('footer2');