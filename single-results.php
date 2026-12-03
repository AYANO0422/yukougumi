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

<div id="single-wrapper">
	<div class="" id="content" tabindex="-1">
		<main class="site-main" id="main">
			<section id="herohead">
				<div class="overlayer">
					<div class="head_titarea">
						<h1 class="pageTitle">Results</h1><!-- /.pageTitle -->
						<div class="pageJPTitle">過去のイベント実績</div><!-- /.pageJPTitle --> 
					</div>  
				</div>
			</section><!-- /#herohead -->


			<?php 
			if (has_post_thumbnail()):
				$thumb_src = wp_get_attachment_image_src(get_post_thumbnail_id(get_the_ID()), 'large');
			else:
				$thumb_src[0] = get_stylesheet_directory_uri().'/assets/common/img/nothumbSQ.jpg';
			endif;

			$postTerms = get_the_terms($post->ID,'results_cat');

			?>

			<section id="results">
			<div class="container gx-5">
				<div class="row justify-content-center align-items-center">
					<div class="col-12">					
						<div class="columnContentWrapper">
						<ul class="link_area">

							<?php
    						// カスタム投稿タイプ 'results' の記事を取得
								$args = array(
									'post_type' => 'results',
									'posts_per_page' => -1, // 表示する記事数。-1にするとすべて表示
								);

								$results_query = new WP_Query($args);
								if ($results_query->have_posts()) :
								while ($results_query->have_posts()) : $results_query->the_post(); 
        				// 現在のページのURLと記事のURLを比較
								if (get_permalink() === get_permalink(get_queried_object_id())) : ?>
									<li class="button current-page"><?php the_title(); ?></li>
								<?php else : ?>
									<li class="button"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
								<?php endif;
									endwhile;
									wp_reset_postdata(); // 投稿データのリセット
								else : ?>
								<p>記事が見つかりませんでした。</p>
							<?php endif; ?>
						</ul><!-- /.link_area -->



						
						
							<div class="titleInfoWrapper">
								<h2 class="title mincho">
									第<?php the_field('counter'); ?>回<br />
									IASRE JAPAN <?php the_field('year'); ?>
								</h2>
								<p class="date"><?php the_field('date'); ?></p>
							</div><!-- /.titleInfoWrapper -->
						</div><!-- /.columnContentWrapper -->
					</div><!-- /.col-12 -->
				</div><!-- /.row -->
			</div><!-- /.container -->


			<div class="container gx-5">
				<div class="row justify-content-center align-items-center">
					<div class="col-12">
						<ul class="ranking1">
							<li>							
								<img class="ranking_no" src="<?php echo get_stylesheet_directory_uri(); ?>/assets/results/img/results_02.svg">
								<img class="image" src="<?php $group_field = get_field('player2'); echo $group_field['image2']; ?>" >
								<div class="dscWrapper">
									<h3><?php $group_field = get_field('player2'); echo $group_field['name2']; ?></h3>
									<p class="affiliation"><?php $group_field = get_field('player2'); echo $group_field['affiliation2']; ?></p>
									<?php 
										$group_field = get_field('player2');
										$flag_image_url = $group_field['flag2']; // 画像URLを取得
										$flag_image_id = attachment_url_to_postid($flag_image_url); // 画像のIDを取得
										$flag_image_title = get_the_title($flag_image_id); // 画像タイトルを取得
									?>
									<img class="flag" src="<?php echo esc_url($flag_image_url); ?>" alt="<?php echo esc_attr($flag_image_title); ?>">
									<p class="country"><?php echo esc_html($flag_image_title); ?></p>
								</div>
							</li>
							<li>						
								<img class="ranking_no" src="<?php echo get_stylesheet_directory_uri(); ?>/assets/results/img/results_01.svg">
								<img class="image" src="<?php $group_field = get_field('player1'); echo $group_field['image1']; ?>" >
								<div class="dscWrapper">
									<h3><?php $group_field = get_field('player1'); echo $group_field['name1']; ?></h3>
									<p class="affiliation"><?php $group_field = get_field('player1'); echo $group_field['affiliation1']; ?></p>
									<?php 
										$group_field = get_field('player1');
										$flag_image_url = $group_field['flag1']; // 画像URLを取得
										$flag_image_id = attachment_url_to_postid($flag_image_url); // 画像のIDを取得
										$flag_image_title = get_the_title($flag_image_id); // 画像タイトルを取得
									?>
									<img class="flag" src="<?php echo esc_url($flag_image_url); ?>" alt="<?php echo esc_attr($flag_image_title); ?>">
									<p class="country"><?php echo esc_html($flag_image_title); ?></p>
								</div>			
							</li>
							<li>
								<img class="ranking_no" src="<?php echo get_stylesheet_directory_uri(); ?>/assets/results/img/results_03.svg">
								<img class="image" src="<?php $group_field = get_field('player3'); echo $group_field['image3']; ?>" >
								<div class="dscWrapper">
									<h3><?php $group_field = get_field('player3'); echo $group_field['name3']; ?></h3>
									<p class="affiliation"><?php $group_field = get_field('player3'); echo $group_field['affiliation3']; ?></p>
									<?php 
										$group_field = get_field('player3');
										$flag_image_url = $group_field['flag3']; // 画像URLを取得
										$flag_image_id = attachment_url_to_postid($flag_image_url); // 画像のIDを取得
										$flag_image_title = get_the_title($flag_image_id); // 画像タイトルを取得
									?>
									<img class="flag" src="<?php echo esc_url($flag_image_url); ?>" alt="<?php echo esc_attr($flag_image_title); ?>">
									<p class="country"><?php echo esc_html($flag_image_title); ?></p>
								</div>				
							</li>
						</ul>
						<ul class="ranking2">
						<?php 
								$group_field = get_field('player4'); 
								if (!empty($group_field['name4'])) : // 名前フィールドが空でない場合のみ以下を表示
							?>
							<li>
								<ul>
									<li>4位</li>	
									<li><h3><?php echo esc_html($group_field['name4']); ?></h3></li>
									<li><p class="affiliation"><?php echo esc_html($group_field['affiliation4'] ?? ''); ?></p></li>
									<li>
										<?php 
											if (!empty($group_field['flag4'])) : // フラグ画像が存在する場合のみ以下を表示
											$flag_image_url = $group_field['flag4'];
											$flag_image_id = attachment_url_to_postid($flag_image_url);
											$flag_image_title = get_the_title($flag_image_id);
										?>
										<img class="flag" src="<?php echo esc_url($flag_image_url); ?>" alt="<?php echo esc_attr($flag_image_title); ?>">
										<p class="country"><?php echo esc_html($flag_image_title); ?></p>
										<?php endif; ?>
									</li>
								</ul>
							</li>
							<?php endif; ?>
							<?php 
								$group_field = get_field('player5'); 
								if (!empty($group_field['name5'])) : // 名前フィールドが空でない場合のみ以下を表示
							?>
							<li>
								<ul>
									<li>5位</li>	
									<li><h3><?php echo esc_html($group_field['name5']); ?></h3></li>
									<li><p class="affiliation"><?php echo esc_html($group_field['affiliation5'] ?? ''); ?></p></li>
									<li>
										<?php 
											if (!empty($group_field['flag5'])) : // フラグ画像が存在する場合のみ以下を表示
											$flag_image_url = $group_field['flag5'];
											$flag_image_id = attachment_url_to_postid($flag_image_url);
											$flag_image_title = get_the_title($flag_image_id);
										?>
										<img class="flag" src="<?php echo esc_url($flag_image_url); ?>" alt="<?php echo esc_attr($flag_image_title); ?>">
										<p class="country"><?php echo esc_html($flag_image_title); ?></p>
										<?php endif; ?>
									</li>
								</ul>
							</li>
							<?php endif; ?>
							<?php 
								$group_field = get_field('player6'); 
								if (!empty($group_field['name6'])) : // 名前フィールドが空でない場合のみ以下を表示
							?>
							<li>
								<ul>
									<li>6位</li>	
									<li><h3><?php echo esc_html($group_field['name6']); ?></h3></li>
									<li><p class="affiliation"><?php echo esc_html($group_field['affiliation6'] ?? ''); ?></p></li>
									<li>
										<?php 
											if (!empty($group_field['flag6'])) : // フラグ画像が存在する場合のみ以下を表示
											$flag_image_url = $group_field['flag6'];
											$flag_image_id = attachment_url_to_postid($flag_image_url);
											$flag_image_title = get_the_title($flag_image_id);
										?>
										<img class="flag" src="<?php echo esc_url($flag_image_url); ?>" alt="<?php echo esc_attr($flag_image_title); ?>">
										<p class="country"><?php echo esc_html($flag_image_title); ?></p>
										<?php endif; ?>
									</li>
								</ul>
							</li>
							<?php endif; ?>
							<?php 
								$group_field = get_field('player7'); 
								if (!empty($group_field['name7'])) : // 名前フィールドが空でない場合のみ以下を表示
							?>
							<li>
								<ul>
									<li>7位</li>	
									<li><h3><?php echo esc_html($group_field['name7']); ?></h3></li>
									<li><p class="affiliation"><?php echo esc_html($group_field['affiliation7'] ?? ''); ?></p></li>
									<li>
										<?php 
											if (!empty($group_field['flag7'])) : // フラグ画像が存在する場合のみ以下を表示
											$flag_image_url = $group_field['flag7'];
											$flag_image_id = attachment_url_to_postid($flag_image_url);
											$flag_image_title = get_the_title($flag_image_id);
										?>
										<img class="flag" src="<?php echo esc_url($flag_image_url); ?>" alt="<?php echo esc_attr($flag_image_title); ?>">
										<p class="country"><?php echo esc_html($flag_image_title); ?></p>
										<?php endif; ?>
									</li>
								</ul>
							</li>
							<?php endif; ?>
							<?php 
								$group_field = get_field('player8'); 
								if (!empty($group_field['name8'])) : // 名前フィールドが空でない場合のみ以下を表示
							?>
							<li>
								<ul>
									<li>8位</li>	
									<li><h3><?php echo esc_html($group_field['name8']); ?></h3></li>
									<li><p class="affiliation"><?php echo esc_html($group_field['affiliation8'] ?? ''); ?></p></li>
									<li>
										<?php 
											if (!empty($group_field['flag8'])) : // フラグ画像が存在する場合のみ以下を表示
											$flag_image_url = $group_field['flag8'];
											$flag_image_id = attachment_url_to_postid($flag_image_url);
											$flag_image_title = get_the_title($flag_image_id);
										?>
										<img class="flag" src="<?php echo esc_url($flag_image_url); ?>" alt="<?php echo esc_attr($flag_image_title); ?>">
										<p class="country"><?php echo esc_html($flag_image_title); ?></p>
										<?php endif; ?>
									</li>
								</ul>
							</li>
							<?php endif; ?>
							<?php 
								$group_field = get_field('player9'); 
								if (!empty($group_field['name9'])) : // 名前フィールドが空でない場合のみ以下を表示
							?>
							<li>
								<ul>
									<li>9位</li>	
									<li><h3><?php echo esc_html($group_field['name9']); ?></h3></li>
									<li><p class="affiliation"><?php echo esc_html($group_field['affiliation9'] ?? ''); ?></p></li>
									<li>
										<?php 
											if (!empty($group_field['flag9'])) : // フラグ画像が存在する場合のみ以下を表示
											$flag_image_url = $group_field['flag9'];
											$flag_image_id = attachment_url_to_postid($flag_image_url);
											$flag_image_title = get_the_title($flag_image_id);
										?>
										<img class="flag" src="<?php echo esc_url($flag_image_url); ?>" alt="<?php echo esc_attr($flag_image_title); ?>">
										<p class="country"><?php echo esc_html($flag_image_title); ?></p>
										<?php endif; ?>
									</li>
								</ul>
							</li>
							<?php endif; ?>
							<?php 
								$group_field = get_field('player10'); 
								if (!empty($group_field['name10'])) : // 名前フィールドが空でない場合のみ以下を表示
							?>
							<li>
								<ul>
									<li>10位</li>	
									<li><h3><?php echo esc_html($group_field['name10']); ?></h3></li>
									<li><p class="affiliation"><?php echo esc_html($group_field['affiliation10'] ?? ''); ?></p></li>
									<li>
										<?php 
											if (!empty($group_field['flag10'])) : // フラグ画像が存在する場合のみ以下を表示
											$flag_image_url = $group_field['flag10'];
											$flag_image_id = attachment_url_to_postid($flag_image_url);
											$flag_image_title = get_the_title($flag_image_id);
										?>
										<img class="flag" src="<?php echo esc_url($flag_image_url); ?>" alt="<?php echo esc_attr($flag_image_title); ?>">
										<p class="country"><?php echo esc_html($flag_image_title); ?></p>
										<?php endif; ?>
									</li>
								</ul>
							</li>
							<?php endif; ?>
						</ul><!-- /.ranking2 -->


						<div class="con_tit">大会の様子</div>

						<ul class="gallery">
							<?php 
    						$group_field = get_field('gallery'); // 'gallery' グループフィールドを取得

								for ($i = 1; $i <= 40; $i++) {
								$flag_image_url = $group_field["gallery{$i}"]; // 各ギャラリーフィールドの画像URLを取得

								if ($flag_image_url) { // フィールドに画像が入力されている場合のみ出力
								$flag_image_id = attachment_url_to_postid($flag_image_url); // 画像のIDを取得
								$flag_image_title = get_the_title($flag_image_id); // 画像タイトルを取得
							?>
							<li>
								<a href="<?php echo esc_url($flag_image_url); ?>" data-lightbox="album">
									<img class="flag" src="<?php echo esc_url($flag_image_url); ?>" alt="<?php echo esc_attr($flag_image_title); ?>">
								</a>
							</li>
						<?php 
								}
							} 
						?>
					</ul><!-- /.gallery -->



						<ul class="link_area">
							<?php
    						// カスタム投稿タイプ 'results' の記事を取得
								$args = array(
									'post_type' => 'results',
									'posts_per_page' => -1, // 表示する記事数。-1にするとすべて表示
								);

								$results_query = new WP_Query($args);
								if ($results_query->have_posts()) :
								while ($results_query->have_posts()) : $results_query->the_post(); 
        				// 現在のページのURLと記事のURLを比較
								if (get_permalink() === get_permalink(get_queried_object_id())) : ?>
									<li class="button current-page"><?php the_title(); ?></li>
								<?php else : ?>
									<li class="button"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
								<?php endif;
									endwhile;
									wp_reset_postdata(); // 投稿データのリセット
								else : ?>
								<p>記事が見つかりませんでした。</p>
							<?php endif; ?>
						</ul><!-- /.link_area -->










			</div><!-- /.col-12 -->
				</div><!-- /.row -->
			</div><!-- /.container -->







				
			</section><!-- /#results -->



		</main>
	</div><!-- #content -->
</div><!-- #single-wrapper -->

<?php
get_footer();
