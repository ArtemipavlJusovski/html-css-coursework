<?php
function kino_notes_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('automatic-feed-links');
    add_theme_support('html5', array('search-form', 'comment-form', 'gallery', 'caption', 'style', 'script'));
    register_nav_menus(array('primary' => 'Peamenüü'));
}
add_action('after_setup_theme', 'kino_notes_setup');
function kino_notes_styles() {
    wp_enqueue_style('kino-notes', get_stylesheet_uri(), array(), wp_get_theme()->get('Version'));
}
add_action('wp_enqueue_scripts', 'kino_notes_styles');
