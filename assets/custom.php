<?php
	
//PHP挿入ここから
function Include_my_php($params = array()) {
    extract(shortcode_atts(array(
        'file' => 'default'
    ), $params));
    ob_start();
    include(get_theme_root() . '/' . get_stylesheet() . "/$file.php");
    return ob_get_clean();
}
 
add_shortcode('myphp', 'Include_my_php');
//ここまで


//タイトルセパレーター変更
function wp_document_title_separator( $separator ) {
  $separator = '|';
  return $separator;
}
add_filter( 'document_title_separator', 'wp_document_title_separator' );


//404リダイレクト
add_action( 'template_redirect', 'is404_redirect_home' );
function is404_redirect_home() {
  if ( is_404() ) {
    wp_safe_redirect( home_url( '/' ) );
    exit();
  }
}


//子ページ独自テンプレート
//"page-" + "親ページスラッグ" + "__" + "子ページスラッグ" + ".php"
//page-business__olive.php

add_filter('page_template_hierarchy', 'my_page_templates');
function my_page_templates($templates) {
    global $wp_query;

    $template = get_page_template_slug();
    if (isset($wp_query->query['pagename'])) {
        $pagename = $wp_query->query['pagename'];
        if ($pagename && ! $template) {
        $pagename = str_replace('/', '__', $pagename);
        $decoded = urldecode($pagename);

        if ($decoded == $pagename) {
        array_unshift($templates, "page-{$pagename}.php");
        }
        }
    }
    return $templates;
}


//親ページを参照
function is_parent_slug() {
    global $post;
    if (isset($post->post_parent)) {
        $post_data = get_post($post->post_parent);
        return $post_data->post_name;
    }
    }
    
    //固定ページの子ページか判断
    function is_subpage() {
        global $post;
    
        if (is_page() && $post->post_parent) {
            return true;
        } else {
            return false;
        };
    };

//絵文字変換 削除
	remove_action('wp_head', 'print_emoji_detection_script', 7);
	remove_action('wp_print_styles', 'print_emoji_styles');

// 投稿の不要なメタボックスを非表示
function remove_post_metaboxes() {
    remove_meta_box('postcustom', 'post', 'normal'); // カスタムフィールド
    remove_meta_box('postexcerpt', 'post', 'normal'); // 抜粋
	remove_meta_box('commentsdiv', 'post', 'normal'); // コメント
    remove_meta_box('commentstatusdiv', 'post', 'normal'); // コメント設定
    remove_meta_box('trackbacksdiv', 'post', 'normal'); // トラックバック設定
    remove_meta_box('revisionsdiv', 'post', 'normal'); // リビジョン表示
    remove_meta_box('formatdiv', 'post', 'normal'); // フォーマット設定
    remove_meta_box('slugdiv', 'post', 'normal'); // スラッグ設定
    remove_meta_box('authordiv', 'post', 'normal'); // 投稿者
    remove_meta_box('categorydiv', 'post', 'normal'); // カテゴリー
    remove_meta_box('tagsdiv-post_tag', 'post', 'normal'); // タグ
}
add_action('admin_menu', 'remove_post_metaboxes');	


function remove_menus () {
    global $menu;
	unset($menu[5]);  // 投稿
    unset($menu[25]); // コメント
}
add_action('admin_menu', 'remove_menus');





//「カテゴリー：」や「タグ：」を消すコード
function custom_archive_title($title){
    $titleParts=explode(': ',$title);
    if($titleParts[1]){
        return $titleParts[1];
    }
    return $title;
}
add_filter('get_the_archive_title','custom_archive_title');



//ページネーション 0パディング
function xx_paginate_number ($format ) {
    $number = intval( $format );
    if( intval( $number / 10 ) > 0 ) {
    return $format;
    }
    return '0' . $format;
}



/**
 * 投稿一覧の表示件数設定
 */
function my_custom_query_vars( $query ) {

    if ( is_admin() || ! $query->is_main_query() ) {
        return;
    }

    // カスタム投稿タイプ・カテゴリー一覧
    $archive_post_types = array(
        'contestant',
        'news',
        'results',
    );

    foreach ( $archive_post_types as $post_type ) {

        $taxonomy = $post_type . '_cat';

        if (
            $query->is_post_type_archive( $post_type ) ||
            $query->is_tax( $taxonomy )
        ) {
            $query->set( 'posts_per_page', 12 );
            $query->set( 'orderby', 'date' );
            $query->set( 'order', 'DESC' );

            break;
        }
    }

}

add_action( 'pre_get_posts', 'my_custom_query_vars' );




//バージョン?ver=~を削除
// function vc_remove_wp_ver_css_js( $src ) {
//     if ( strpos( $src, 'ver=' . get_bloginfo( 'version' ) ) )
//         $src = remove_query_arg( 'ver', $src );
//     return $src;
// }
// add_filter( 'style_loader_src', 'vc_remove_wp_ver_css_js', 9999 );
// add_filter( 'script_loader_src', 'vc_remove_wp_ver_css_js', 9999 );


 //MW WP FORM カラム並び替え
 function contact_mwform_inquiry_data_columns( $columns ) {
    $columns = array(
    'genre' => 'お問い合わせ内容',
    'name' => 'お名前',
    'email' => 'メールアドレス',
    'comment' => 'コメント',
    );
    return $columns;
}
add_filter( 'mwform_inquiry_data_columns-mwf_XXX', 'contact_mwform_inquiry_data_columns' );




function custom_addon_css_js() {

    $the_theme = wp_get_theme();
    //animate
    wp_enqueue_style( 'animate-style', get_stylesheet_directory_uri(). '/assets/common/css/animate.min.css', array(),$the_theme->get( 'Version' ));

    //jquery.matchHeight
    wp_enqueue_script( 'matchHeight-js', get_stylesheet_directory_uri() . '/assets/common/js/jquery.matchHeight.js', array('jquery'),$the_theme->get( 'Version' ) ,true   );

    //INVIEW
    wp_enqueue_script( 'inview-js', get_stylesheet_directory_uri() . '/assets/common/js/jquery.inview.min.js', array('jquery'),$the_theme->get( 'Version' ) ,true   );

    //GSAP
    wp_enqueue_script( 'gsap-js', '//cdnjs.cloudflare.com/ajax/libs/gsap/3.8.0/gsap.min.js', array('jquery') ,true   );
    wp_enqueue_script( 'scrollTrigger-js', '//cdnjs.cloudflare.com/ajax/libs/gsap/3.8.0/ScrollTrigger.min.js', array('jquery') ,true   );

	//CUSTOM CSS AND JS
	wp_enqueue_style( 'custom-style', get_stylesheet_directory_uri(). '/assets/common/css/style.css', array(),$the_theme->get( 'Version' ));
	wp_enqueue_script( 'custom-js', get_stylesheet_directory_uri() . '/assets/common/js/main.js', array('jquery'),$the_theme->get( 'Version' ) ,true   );
    wp_enqueue_style( 'custom-style2', get_stylesheet_directory_uri(). '/assets/common/css/fenrir.css', array(),$the_theme->get( 'Version' ));
	
	//INDEX
if ( is_front_page() || is_page('top') ) {
    // Swiper CSS
    wp_enqueue_style(
        'swiper-style',
        'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css',
        array(),
        null
    );
    // Swiper JS
    wp_enqueue_script(
        'swiper-js',
        'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js',
        array(),
        null,
        true
    );
    // Index JS
    wp_enqueue_script(
        'index-js',
        get_stylesheet_directory_uri() . '/assets/index/functions.js',
        array('swiper-js'),
        $the_theme->get('Version'),
        true
    );
    // Index CSS
    wp_enqueue_style(
        'index-style',
        get_stylesheet_directory_uri() . '/assets/index/css/custom.css',
        array('swiper-style'),
        $the_theme->get('Version')
    );
}
    //Ticket
    if (is_page('ticket')){
        wp_enqueue_style( 'ticket-style', get_stylesheet_directory_uri(). '/assets/ticket/css/custom.css', array(),$the_theme->get( 'Version' ));
        wp_enqueue_script( 'ticket-js', get_stylesheet_directory_uri() . '/assets/ticket/functions.js', array('jquery'),$the_theme->get( 'Version' ) ,true   );
    }
    // COMPANY
    if (is_page('company') || is_page('vision')|| is_page('features')|| is_page('aboutus')|| is_page('history')|| is_page('initiatives')) {
    wp_enqueue_style(
        'company-style',
        get_stylesheet_directory_uri() . '/assets/company/css/custom.css',
        array(),
        $the_theme->get('Version')
    );
    wp_enqueue_script(
        'company-js',
        get_stylesheet_directory_uri() . '/assets/company/functions.js',
        array('jquery'),
        $the_theme->get('Version'),
        true
    );
    }
    // SERVICE
    if (is_page('service') || is_page('civil')|| is_page('architecture')|| is_page('horse')) {
        wp_enqueue_style(
            'service-style',
            get_stylesheet_directory_uri() . '/assets/service/css/custom.css',
            array(),
            $the_theme->get('Version')
        );
        wp_enqueue_script(
            'service-js',
            get_stylesheet_directory_uri() . '/assets/service/functions.js',
            array('jquery'),
            $the_theme->get('Version'),
            true
        );
        }
    // News
if (is_post_type_archive('news') || is_singular('news') || is_tax('news_cat')) {
    $news_css_path = get_stylesheet_directory() . '/assets/news/css/custom.css';

    wp_enqueue_style(
        'news-style',
        get_stylesheet_directory_uri() . '/assets/news/css/custom.css',
        array(),
        file_exists($news_css_path) ? filemtime($news_css_path) : $the_theme->get('Version')
    );

    wp_enqueue_script(
        'news-js',
        get_stylesheet_directory_uri() . '/assets/news/functions.js',
        array('jquery'),
        $the_theme->get('Version'),
        true
    );
}

    //WORKS
	if(is_post_type_archive('works') || is_singular('works') || is_tax('works_cat')) {
		wp_enqueue_script( 'works-js', get_stylesheet_directory_uri() . '/assets/works/functions.js', array('jquery'),$the_theme->get( 'Version' ) ,true   );
		wp_enqueue_style( 'works-style', get_stylesheet_directory_uri(). '/assets/works/css/custom.css', array(),$the_theme->get( 'Version' ));
    }    
    //EQUIPMENT
    if (is_page('equipment')){
		wp_enqueue_script( 'equipment-js', get_stylesheet_directory_uri() . '/assets/equipment/functions.js', array('jquery'),$the_theme->get( 'Version' ) ,true   );
		wp_enqueue_style( 'equipment-style', get_stylesheet_directory_uri(). '/assets/equipment/css/custom.css', array(),$the_theme->get( 'Version' ));
    } 

    //PRIVACY POLICY
    if (is_page('privacy-policy')){
        wp_enqueue_script( 'policy-js', get_stylesheet_directory_uri() . '/assets/policy/functions.js', array('jquery'),$the_theme->get( 'Version' ) ,true   );
        wp_enqueue_style( 'policy-style', get_stylesheet_directory_uri(). '/assets/policy/css/custom.css', array(),$the_theme->get( 'Version' ));
    }
    //Contestant
    if (is_page('contestants')){
		wp_enqueue_script( 'contestants-js', get_stylesheet_directory_uri() . '/assets/contestants/functions.js', array('jquery'),$the_theme->get( 'Version' ) ,true   );
		wp_enqueue_style( 'contestants-style', get_stylesheet_directory_uri(). '/assets/contestants/css/custom.css', array(),$the_theme->get( 'Version' ));
    }
    
    //Results
	if(is_post_type_archive('results') || is_singular('results') || is_tax('results_cat')) {
		wp_enqueue_script( 'results-js', get_stylesheet_directory_uri() . '/assets/results/functions.js', array('jquery'),$the_theme->get( 'Version' ) ,true   );
        wp_enqueue_script( 'results-js2', get_stylesheet_directory_uri() . '/assets/results/js/lightbox.min.js', array('jquery'),$the_theme->get( 'Version' ) ,true   );
		wp_enqueue_style( 'results-style', get_stylesheet_directory_uri(). '/assets/results/css/custom.css', array(),$the_theme->get( 'Version' ));
        wp_enqueue_style( 'results-style2', get_stylesheet_directory_uri(). '/assets/results/css/lightbox.css', array(),$the_theme->get( 'Version' ));
    }
    //Contact
    if (is_page('contact')|| is_page("thanks")){
        wp_enqueue_style( 'form-style', get_stylesheet_directory_uri(). '/assets/common/css/form.min.css', array(),$the_theme->get( 'Version' ));
        wp_enqueue_script( 'contact-js', get_stylesheet_directory_uri() . '/assets/contact/functions.js', array('jquery'),$the_theme->get( 'Version' ) ,true   );
        wp_enqueue_style( 'contact-style', get_stylesheet_directory_uri(). '/assets/contact/css/custom.css', array(),$the_theme->get( 'Version' ));
    }
    //Freshman
    if (is_page('freshman')){
        wp_enqueue_style( 'freshman-style', get_stylesheet_directory_uri(). '/assets/freshman/css/custom.css', array(),$the_theme->get( 'Version' ));
        wp_enqueue_script( 'freshman-js', get_stylesheet_directory_uri() . '/assets/freshman/functions.js', array('jquery'),$the_theme->get( 'Version' ) ,true   );
    }
    //FAQ
    if (is_page('qa')){
        wp_enqueue_style( 'faq-style', get_stylesheet_directory_uri(). '/assets/faq/css/custom.css', array(),$the_theme->get( 'Version' ));
        wp_enqueue_script( 'faq-js', get_stylesheet_directory_uri() . '/assets/faq/functions.js', array('jquery'),$the_theme->get( 'Version' ) ,true   );
    }


	
	}
add_action( 'wp_enqueue_scripts', 'custom_addon_css_js' );



?>