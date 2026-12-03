<?php
/**
 * Header Navbar (bootstrap5)
 *
 * @package Understrap
 * @since 1.1.0
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

$container = get_theme_mod( 'understrap_container_type' );
?>

<nav id="main-nav" class="" aria-labelledby="main-nav-label">

	<h2 id="main-nav-label" class="screen-reader-text">
		<?php esc_html_e( 'Main Navigation', 'understrap' ); ?>
	</h2>

	<!-- Your site branding in the menu -->
	<?php get_template_part( 'global-templates/navbar-branding' ); ?>


	<!-- PC Navigation -->
	<div class="pcNavigation">
		<ul class="pcNavigationList">
		  <li class="has-submenu">
			<a href="<?php echo esc_url( home_url( '/company/' ) ); ?>">当社について<span class="arrow"></span></a>
			  <button class="submenuToggle" type="button" aria-label="Contestant submenu"><span></span></button>
			  <ul class="sub-menu">
			    <li><a href="<?php echo esc_url( home_url( '/company/vision/' ) ); ?>">経営理念・代表紹介</a></li>
				<li><a href="<?php echo esc_url( home_url( '/company/features/' ) ); ?>">当社の特徴</a></li>
				<li><a href="<?php echo esc_url( home_url( '/company/aboutus/' ) ); ?>">会社概要・アクセス</a></li>
				<li><a href="<?php echo esc_url( home_url( '/company/history/' ) ); ?>">沿革</a></li>
				<li><a href="<?php echo esc_url( home_url( '/company/initiatives/' ) ); ?>">当社の取り組み</a></li>
			  </ul>
		  </li>
		  <li><a href="<?php echo esc_url( home_url( '/news/' ) ); ?>">お知らせ</a></li>
		  <li class="has-submenu">
		    <a href="<?php echo esc_url( home_url( '/service/' ) ); ?>">事業案内<span class="arrow"></span></a>
			<button class="submenuToggle" type="button" aria-label="Contestant submenu">
					  <span></span>
					</button>
					<ul class="sub-menu">
					  <li><a href="<?php echo esc_url( home_url( '/service/civil/' ) ); ?>">土木事業</a></li>
					  <li><a href="<?php echo esc_url( home_url( '/service/architecture/' ) ); ?>">建築事業</a></li>
					  <li><a href="<?php echo esc_url( home_url( '/service/horse/' ) ); ?>">馬事事業</a></li>
					</ul>
				</li>
				<li><a href="<?php echo esc_url( home_url( '/works/' ) ); ?>">施工実績</a></li>
				<li><a href="<?php echo esc_url( home_url( '/equipment/' ) ); ?>">保有機器</a></li>
				<li><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>">ブログ</a></li>
				<li class="has-submenu">
				  <a href="<?php echo esc_url( home_url( '/recruit/' ) ); ?>">採用情報<span class="arrow"></span></a>
					<button class="submenuToggle" type="button" aria-label="Contestant submenu">
					  <span></span>
					</button>
					<ul class="sub-menu">
					  <li><a href="<?php echo esc_url( home_url( '/contestants/' ) ); ?>">採用情報</a></li>
					  <li><a href="<?php echo esc_url( home_url( '/contestants/winner/' ) ); ?>">社員インタビュー</a></li>
					  <li><a href="<?php echo esc_url( home_url( '/contestants/winner/' ) ); ?>">社内風景</a></li>
					  <li><a href="<?php echo esc_url( home_url( '/contestants/winner/' ) ); ?>">採用の流れ</a></li>
					  <li><a href="<?php echo esc_url( home_url( '/contestants/winner/' ) ); ?>">募集要項</a></li>
					</ul>
				</li>
				<li class="contact"><a href="<?php echo esc_url( home_url( '/entry/' ) ); ?>">お問い合わせ</a></li>
		</ul>
	</div><!-- /.pcNavigation -->


	<!-- SP Menu Toggler -->
	<div class="togglerWrapper">
		<div class="menuToggler">
			<div class="barWrapper">
				<span></span>
				<span></span>
			</div>
			<div class="text sans">Menu</div>
		</div>
	</div><!-- /.togglerWrapper -->


	<!-- SP Modal Menu -->
	<div id="modalMenu">

		<div class="modalMenuWrapper">

			<ul>
				<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">トップ</a></li>
				<li class="has-submenu">
				  <a href="<?php echo esc_url( home_url( '/contestants/' ) ); ?>">当社について<span class="arrow"></span></a>
					<button class="submenuToggle" type="button" aria-label="Contestant submenu">
					  <span></span>
					</button>
					<ul class="sub-menu">
					  <li><a href="<?php echo esc_url( home_url( '/contestants/' ) ); ?>">経営理念・代表紹介</a></li>
					  <li><a href="<?php echo esc_url( home_url( '/contestants/winner/' ) ); ?>">当社の特徴</a></li>
					  <li><a href="<?php echo esc_url( home_url( '/contestants/winner/' ) ); ?>">会社概要・アクセス</a></li>
					  <li><a href="<?php echo esc_url( home_url( '/contestants/winner/' ) ); ?>">沿革</a></li>
					  <li><a href="<?php echo esc_url( home_url( '/contestants/winner/' ) ); ?>">当社の取り組み</a></li>
					</ul>
				</li>
				<li><a href="<?php echo esc_url( home_url( '/news/' ) ); ?>">お知らせ</a></li>
				<li class="has-submenu">
				  <a href="<?php echo esc_url( home_url( '/contestants/' ) ); ?>">事業案内<span class="arrow"></span></a>
					<button class="submenuToggle" type="button" aria-label="Contestant submenu">
					  <span></span>
					</button>
					<ul class="sub-menu">
					  <li><a href="<?php echo esc_url( home_url( '/contestants/' ) ); ?>">土木事業</a></li>
					  <li><a href="<?php echo esc_url( home_url( '/contestants/winner/' ) ); ?>">建築事業</a></li>
					  <li><a href="<?php echo esc_url( home_url( '/contestants/winner/' ) ); ?>">馬事事業</a></li>
					</ul>
				</li>
				<li><a href="<?php echo esc_url( home_url( '/news/' ) ); ?>">施工実績</a></li>
				<li><a href="<?php echo esc_url( home_url( '/news/' ) ); ?>">保有機器</a></li>
				<li><a href="<?php echo esc_url( home_url( '/news/' ) ); ?>">ブログ</a></li>
				<li class="has-submenu">
				  <a href="<?php echo esc_url( home_url( '/contestants/' ) ); ?>">採用情報<span class="arrow"></span></a>
					<button class="submenuToggle" type="button" aria-label="Contestant submenu">
					  <span></span>
					</button>
					<ul class="sub-menu">
					  <li><a href="<?php echo esc_url( home_url( '/contestants/' ) ); ?>">採用情報</a></li>
					  <li><a href="<?php echo esc_url( home_url( '/contestants/winner/' ) ); ?>">社員インタビュー</a></li>
					  <li><a href="<?php echo esc_url( home_url( '/contestants/winner/' ) ); ?>">社内風景</a></li>
					  <li><a href="<?php echo esc_url( home_url( '/contestants/winner/' ) ); ?>">採用の流れ</a></li>
					  <li><a href="<?php echo esc_url( home_url( '/contestants/winner/' ) ); ?>">募集要項</a></li>
					</ul>
				</li>
				<li><a href="<?php echo esc_url( home_url( '/entry/' ) ); ?>">お問い合わせ</a></li>
			</ul>

		</div><!-- /.modalMenuWrapper -->

	</div><!-- /#modalMenu -->

</nav><!-- #main-nav -->