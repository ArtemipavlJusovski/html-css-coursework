<!doctype html>
<html <?php language_attributes(); ?>>
<head><meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width, initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class(); ?>><?php wp_body_open(); ?>
<a class="skip" href="#main">Liigu sisu juurde</a>
<header class="site-header"><div class="wrap header-inner">
<a class="site-title" href="<?php echo esc_url(home_url('/')); ?>"><?php bloginfo('name'); ?></a>
<nav class="site-nav" aria-label="Peamenüü"><?php wp_nav_menu(array('theme_location'=>'primary','container'=>false,'fallback_cb'=>'wp_page_menu')); ?></nav>
</div></header>
<main id="main" class="wrap site-main">
