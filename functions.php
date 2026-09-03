<?php

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Load CSS and JavaScript
 */
function nyayashree_enqueue_assets()
{

    // Main stylesheet
    wp_enqueue_style(
        'nyayashree-style',
        get_template_directory_uri() . '/assets/css/style.css',
        array(),
        '1.0'
    );

    // Main JavaScript
    wp_enqueue_script(
        'nyayashree-script',
        get_template_directory_uri() . '/assets/js/main.js',
        array(),
        '1.0',
        true
    );
}

add_action('wp_enqueue_scripts', 'nyayashree_enqueue_assets');

/**
 * Register Custom Post Types
 */
function nyayashree_register_post_types()
{

    register_post_type('publication', array(
        'labels' => array(
            'name' => 'Publications',
            'singular_name' => 'Publication'
        ),

        'public' => true,

        'has_archive' => true,

        'rewrite' => array(
            'slug' => 'publications',
            'with_front' => false
        ),

        'menu_icon' => 'dashicons-media-document',

        'supports' => array(
            'title',
            'editor',
            'thumbnail'
        ),

        'show_in_rest' => true
    ));

    register_post_type('gallery', array(
        'labels' => array(
            'name' => 'Gallery',
            'singular_name' => 'Gallery Item'
        ),
        'public' => true,

        'has_archive' => true,

        'rewrite' => array(
            'slug' => 'gallery'
        ),

        'menu_icon' => 'dashicons-format-gallery',

        'supports' => array(
            'title',
            'thumbnail'
        ),

        'show_in_rest' => true
    ));
}

add_action('init', 'nyayashree_register_post_types');

/**
 * Force the Publication archive template for paginated archive URLs.
 *
 * WordPress correctly detects publication/page/2 as the publication
 * post type, but may fail to identify it as a post type archive.
 */
function nyayashree_publication_archive_template($template)
{
    $post_type = get_query_var('post_type');
    $paged = get_query_var('paged');

    if (
        $post_type === 'publication' &&
        !empty($paged) &&
        $paged > 1
    ) {
        $archive_template = locate_template('archive-publication.php');

        if ($archive_template) {
            return $archive_template;
        }
    }

    return $template;
}

add_filter(
    'template_include',
    'nyayashree_publication_archive_template'
);

function nyayashree_gallery_archive_posts_per_page($query)
{

    if (
        !is_admin() &&
        $query->is_main_query() &&
        is_post_type_archive('gallery')
    ) {
        $query->set('posts_per_page', 9);
    }

}

add_action('pre_get_posts', 'nyayashree_gallery_archive_posts_per_page');
/**
 * Theme Setup
 */
function nyayashree_theme_setup()
{

    // Featured Images
    add_theme_support('post-thumbnails');

    // Dynamic title tag
    add_theme_support('title-tag');

}

add_action('after_setup_theme', 'nyayashree_theme_setup');