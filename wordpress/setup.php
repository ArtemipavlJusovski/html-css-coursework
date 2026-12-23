<?php
// Execute only on a fresh course demo WordPress installation with WP-CLI eval-file.
$pages = array(
  'Avaleht' => '<!-- wp:paragraph --><p>Siin tutvustan oma veebiarenduse õppeprojekte, õpitut ja edasist arengut.</p><!-- /wp:paragraph --><!-- wp:heading --><h2>Minu fookus</h2><!-- /wp:heading --><!-- wp:list --><ul><li>HTML ja CSS</li><li>Veebirakenduste arendus</li><li>Tarkvara testimine</li></ul><!-- /wp:list -->',
  'Projektid' => '<!-- wp:heading --><h2>KINO veebirakendus</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Kino veebirakenduse prototüübi eesmärk on võimaldada filmidega tutvumist ja kinokülastuse planeerimist.</p><!-- /wp:paragraph --><!-- wp:paragraph --><p><a href="https://github.com/ArtemipavlJusovski/cinema-project">KINO lähtekood GitHubis</a></p><!-- /wp:paragraph -->',
  'Minust' => '<!-- wp:paragraph --><p>Õpin tarkvaraarendust. Veebiprojektide kaudu teen praktikat kasutajaliidese kujundamise, programmeerimise ja testimisega.</p><!-- /wp:paragraph --><!-- wp:heading --><h2>Arengu eesmärk</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Luua selgeid, ligipääsetavaid ja testitavaid veebilahendusi.</p><!-- /wp:paragraph -->'
);
$ids = array();
foreach ($pages as $title => $content) {
    $old = get_page_by_title($title);
    $ids[$title] = $old ? $old->ID : wp_insert_post(array('post_type'=>'page','post_status'=>'publish','post_title'=>$title,'post_content'=>$content), true);
    if (is_wp_error($ids[$title])) throw new Exception($ids[$title]->get_error_message());
}
update_option('blogname', 'Artemi · õppeportfoolio');
update_option('blogdescription', 'Veebiarendus ja projektid');
update_option('show_on_front', 'page');
update_option('page_on_front', $ids['Avaleht']);
$menu = wp_get_nav_menu_object('Peamenüü');
$menu_id = $menu ? $menu->term_id : wp_create_nav_menu('Peamenüü');
if (!$menu) foreach ($ids as $title => $id) wp_update_nav_menu_item($menu_id, 0, array('menu-item-title'=>$title,'menu-item-object'=>'page','menu-item-object-id'=>$id,'menu-item-type'=>'post_type','menu-item-status'=>'publish'));
set_theme_mod('nav_menu_locations', array('primary'=>$menu_id));
