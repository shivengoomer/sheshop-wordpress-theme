<?php
if (!defined('ABSPATH')) { exit; }
function sheshop_setup() {
 load_theme_textdomain('sheshop', get_template_directory() . '/languages');
 add_theme_support('title-tag');
 add_theme_support('post-thumbnails');
 add_theme_support('automatic-feed-links');
 add_theme_support('html5', array('search-form','comment-form','comment-list','gallery','caption','style','script'));
 add_theme_support('custom-logo', array('height'=>80,'width'=>250,'flex-height'=>true,'flex-width'=>true));
 add_theme_support('align-wide');
 add_theme_support('responsive-embeds');
 add_theme_support('editor-styles');
 add_editor_style('style.css');
 add_theme_support('woocommerce');
 add_theme_support('wc-product-gallery-zoom');
 add_theme_support('wc-product-gallery-lightbox');
 add_theme_support('wc-product-gallery-slider');
 register_nav_menus(array('primary'=>__('Primary navigation','sheshop')));
}
add_action('after_setup_theme','sheshop_setup');
function sheshop_assets() {
 wp_enqueue_style('sheshop-style',get_stylesheet_uri(),array(),wp_get_theme()->get('Version'));
 wp_enqueue_script('sheshop-navigation',get_template_directory_uri().'/assets/js/navigation.js',array(),'1.0.0',true);
}
add_action('wp_enqueue_scripts','sheshop_assets');
function sheshop_customize($c) {
 $c->add_section('sheshop_home',array('title'=>__('SheShop homepage','sheshop'),'priority'=>30));
 $fields=array('announcement'=>'A little wardrobe refresh? Discover your next everyday favorite.','hero_heading'=>'Good clothes. Great days.','hero_description'=>'Made for slow mornings, big plans, and everything in between. Find pieces that feel like you.','hero_button'=>'Explore the collection');
 foreach($fields as $key=>$default) {
  $c->add_setting('sheshop_'.$key,array('default'=>$default,'sanitize_callback'=>'sanitize_text_field'));
  $c->add_control('sheshop_'.$key,array('label'=>ucwords(str_replace('_',' ',$key)),'section'=>'sheshop_home','type'=>'text'));
 }
 $c->add_setting('sheshop_hero_image',array('sanitize_callback'=>'esc_url_raw'));
 $c->add_control(new WP_Customize_Image_Control($c,'sheshop_hero_image',array('label'=>__('Hero image','sheshop'),'section'=>'sheshop_home')));
}
add_action('customize_register','sheshop_customize');
function sheshop_shop_url() { return function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/?s=&post_type=post'); }
function sheshop_category_url($name) {
 if (taxonomy_exists('product_cat')) {
  $term=get_term_by('slug',sanitize_title($name),'product_cat');
  if ($term) { $url=get_term_link($term); if (!is_wp_error($url)) return $url; }
 }
 return sheshop_shop_url();
}
function sheshop_page_url($slug) { $page=get_page_by_path($slug); return $page ? get_permalink($page) : home_url('/'); }
function sheshop_menu_fallback() {
 echo '<ul>';
 $links=array(array(home_url('/'),'Home'),array(sheshop_shop_url(),'Shop all'),array(sheshop_category_url('women'),'Women'),array(sheshop_category_url('men'),'Men'));
 foreach(array('about'=>'Our story','contact'=>'Contact') as $slug=>$label) { $page=get_page_by_path($slug); if($page) $links[]=array(get_permalink($page),$label); }
 foreach($links as $link) echo '<li><a href="'.esc_url($link[0]).'">'.esc_html($link[1]).'</a></li>';
 echo '</ul>';
}
function sheshop_cart_count($fragments) {
 ob_start(); ?><span class="sheshop-cart-count"><?php echo esc_html(WC()->cart ? WC()->cart->get_cart_contents_count() : 0); ?></span><?php
 $fragments['span.sheshop-cart-count']=ob_get_clean(); return $fragments;
}
add_filter('woocommerce_add_to_cart_fragments','sheshop_cart_count');
function sheshop_footer_widgets() { register_sidebar(array('name'=>__('Footer content','sheshop'),'id'=>'footer-content','before_widget'=>'<section class="widget">','after_widget'=>'</section>','before_title'=>'<h3>','after_title'=>'</h3>')); }
add_action('widgets_init','sheshop_footer_widgets');
