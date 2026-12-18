<?php

//////////////////////
// カスタム投稿タイプ追加
//////////////////////

function my_custom_init() {

    //------------------------------------------------
    // お知らせ (News)
    //------------------------------------------------
    register_post_type(
        'news',
        array(
            'labels' => array(
                'name' => 'お知らせ',
                'singular_name' => 'お知らせ',
                'all_items' => 'お知らせ一覧',
                'add_new' => '新規追加',
                'add_new_item' => '新規追加',
                'edit' => '編集',
                'edit_item' => '編集',
                'new_item' => '新規追加',
                'view_item' => '表示',
                'search_items' => '検索',
                'not_found' => '投稿が見つかりませんでした',
                'not_found_in_trash' => '投稿が見つかりませんでした',
                'parent_item_colon' => ''
            ),

            'description' => 'お知らせ',
            'en_title' => 'News',
            'public' => true,
            'publicly_queryable' => true,
            'exclude_from_search' => false,
            'show_ui' => true,
            'query_var' => true,
            'menu_position' => 3,
            'menu_icon' => 'dashicons-media-document',

            'rewrite' => array(
                'slug' => 'news',
                'with_front' => false
            ),

            'has_archive' => true,
            'capability_type' => 'post',
            'hierarchical' => false,
            'show_in_rest' => true,

            'supports' => array(
                'title',
                'editor',
                'thumbnail'
            )
        )
    );


    //------------------------------------------------
    // 施工実績 (WORKS)
    //------------------------------------------------
    register_post_type(
        'works',
        array(
            'labels' => array(
                'name' => '施工実績',
                'singular_name' => '施工実績',
                'all_items' => '施工実績一覧',
                'add_new' => '新規追加',
                'add_new_item' => '新規追加',
                'edit' => '編集',
                'edit_item' => '編集',
                'new_item' => '新規追加',
                'view_item' => '表示',
                'search_items' => '検索',
                'not_found' => '投稿が見つかりませんでした',
                'not_found_in_trash' => '投稿が見つかりませんでした',
                'parent_item_colon' => ''
            ),

            'description' => '施工実績',
            'en_title' => 'WORKS',
            'public' => true,
            'publicly_queryable' => true,
            'exclude_from_search' => false,
            'show_ui' => true,
            'query_var' => true,
            'menu_position' => 4,
            'menu_icon' => 'dashicons-building',

            'rewrite' => array(
                'slug' => 'works',
                'with_front' => false
            ),

            'has_archive' => true,
            'capability_type' => 'post',
            'hierarchical' => false,
            'show_in_rest' => true,

            'supports' => array(
                'title',
                'editor',
                'thumbnail'
            )
        )
    );


    //------------------------------------------------
    // ブログ (Blog)
    //------------------------------------------------
    register_post_type(
        'blog',
        array(
            'labels' => array(
                'name' => 'ブログ',
                'singular_name' => 'ブログ',
                'all_items' => 'ブログ一覧',
                'add_new' => '新規追加',
                'add_new_item' => '新規追加',
                'edit' => '編集',
                'edit_item' => '編集',
                'new_item' => '新規追加',
                'view_item' => '表示',
                'search_items' => '検索',
                'not_found' => '投稿が見つかりませんでした',
                'not_found_in_trash' => '投稿が見つかりませんでした',
                'parent_item_colon' => ''
            ),

            'description' => 'ブログ',
            'en_title' => 'Blog',
            'public' => true,
            'publicly_queryable' => true,
            'exclude_from_search' => false,
            'show_ui' => true,
            'query_var' => true,
            'menu_position' => 5,
            'menu_icon' => 'dashicons-edit',

            'rewrite' => array(
                'slug' => 'blog',
                'with_front' => false
            ),

            'has_archive' => true,
            'capability_type' => 'post',
            'hierarchical' => false,
            'show_in_rest' => true,

            'supports' => array(
                'title',
                'editor',
                'thumbnail'
            )
        )
    );

}

add_action( 'init', 'my_custom_init' );

// ========================================
// BLOG カテゴリー
// ========================================

register_taxonomy(
    'blog_cat',
    array('blog'),
    array(
        'hierarchical'       => true,
        'public'             => true,
        'publicly_queryable' => true,
        'labels' => array(
            'name'          => 'カテゴリー',
            'singular_name' => 'カテゴリー',
            'search_items'  => 'カテゴリーを検索',
            'all_items'     => 'カテゴリー一覧',
            'edit_item'     => 'カテゴリーを編集',
            'update_item'   => 'カテゴリーを更新',
            'add_new_item'  => 'カテゴリーを追加',
            'new_item_name' => '新規カテゴリー'
        ),
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'query_var'         => true,
        'rewrite' => array(
            'slug'       => 'blog_cat',
            'with_front' => false
        )
    )
);


// ========================================
// BLOG タグ
// ========================================

register_taxonomy(
    'blog_tag',
    array('blog'),
    array(
        'hierarchical'       => false,
        'public'             => true,
        'publicly_queryable' => true,
        'labels' => array(
            'name'          => 'タグ',
            'singular_name' => 'タグ',
            'search_items'  => 'タグを検索',
            'all_items'     => 'タグ一覧',
            'edit_item'     => 'タグを編集',
            'update_item'   => 'タグを更新',
            'add_new_item'  => 'タグを追加',
            'new_item_name' => '新規タグ'
        ),
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'query_var'         => true,
        'rewrite' => array(
            'slug'       => 'blog_tag',
            'with_front' => false
        )
    )
);


//------------------------------------------------
// ニュースカテゴリ
//------------------------------------------------

register_taxonomy(
    'news_cat',
    array('news'),
    array(
        'hierarchical' => true,

        'labels' => array(
            'name' => 'カテゴリ',
            'singular_name' => 'カテゴリ',
            'search_items' => '検索',
            'all_items' => 'カテゴリ一覧',
            'parent_item' => '',
            'parent_item_colon' => '',
            'edit_item' => '編集',
            'update_item' => '保存',
            'add_new_item' => '新規追加',
            'new_item_name' => '新規カテゴリ'
        ),

        'public' => true,
        'publicly_queryable' => true,
        'show_admin_column' => true,
        'show_ui' => true,
        'query_var' => true,
        'show_in_rest' => true,

        'rewrite' => array(
            'slug' => 'news_cat',
            'with_front' => false
        )
    )
);


//------------------------------------------------
// 施工実績カテゴリ
//------------------------------------------------

register_taxonomy(
    'works_cat',
    array('works'),
    array(
        'hierarchical' => true,

        'labels' => array(
            'name' => 'カテゴリ',
            'singular_name' => 'カテゴリ',
            'search_items' => '検索',
            'all_items' => 'カテゴリ一覧',
            'parent_item' => '',
            'parent_item_colon' => '',
            'edit_item' => '編集',
            'update_item' => '保存',
            'add_new_item' => '新規追加',
            'new_item_name' => '新規カテゴリ'
        ),

        'show_admin_column' => true,
        'show_ui' => true,
        'query_var' => true,
        'show_in_rest' => true,

        'rewrite' => array(
            'slug' => 'category'
        )
    )
);


//------------------------------------------------
// ブログカテゴリ
//------------------------------------------------

register_taxonomy(
    'blog_cat',
    array('blog'),
    array(
        'hierarchical' => true,

        'labels' => array(
            'name' => 'カテゴリ',
            'singular_name' => 'カテゴリ',
            'search_items' => '検索',
            'all_items' => 'カテゴリ一覧',
            'parent_item' => '',
            'parent_item_colon' => '',
            'edit_item' => '編集',
            'update_item' => '保存',
            'add_new_item' => '新規追加',
            'new_item_name' => '新規カテゴリ'
        ),

        'show_admin_column' => true,
        'show_ui' => true,
        'query_var' => true,
        'show_in_rest' => true,

        'rewrite' => array(
            'slug' => 'blog-category'
        )
    )
);


//------------------------------------------------
// ステータス
//------------------------------------------------

register_taxonomy(
    'postStatus',
    array('news'),
    array(
        'hierarchical' => true,

        'labels' => array(
            'name' => 'ステータス',
            'singular_name' => 'ステータス',
            'search_items' => '検索',
            'all_items' => 'ステータス一覧',
            'parent_item' => '',
            'parent_item_colon' => '',
            'edit_item' => '編集',
            'update_item' => '保存',
            'add_new_item' => '新規追加',
            'new_item_name' => '新規ステータス'
        ),

        'show_admin_column' => true,
        'show_ui' => true,
        'query_var' => true,
        'show_in_rest' => true,

        'rewrite' => array(
            'slug' => 'postStatus'
        )
    )
);

?>