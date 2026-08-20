<?php


function antigravity_premium_setup()
{
    // Add default posts and comments RSS feed links to head.
    add_theme_support('automatic-feed-links');

    // Let WordPress manage the document title.
    add_theme_support('title-tag');

    // Enable support for Post Thumbnails on posts and pages.
    add_theme_support('post-thumbnails');

    // This theme uses wp_nav_menu() in one location.
    register_nav_menus(array(
        'menu-1' => esc_html__('Primary', 'antigravity'),
    ));
}
add_action('after_setup_theme', 'antigravity_premium_setup');

function antigravity_premium_scripts()
{
    wp_enqueue_style('antigravity-style', get_stylesheet_uri(), array(), '1.0.0');
}
add_action('wp_enqueue_scripts', 'antigravity_premium_scripts');
