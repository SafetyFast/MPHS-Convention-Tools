<?php
namespace ConventionTools\Core;
class Plugin{
public static function boot():void{add_action('admin_menu',[self::class,'menu']);}
public static function menu():void{
add_menu_page('Convention Tools','Convention Tools','manage_options','convention-tools',[self::class,'dash'],'dashicons-tickets');
add_submenu_page('convention-tools','Diagnostics','Diagnostics','manage_options','convention-tools-diagnostics',[self::class,'diag']);
}
public static function dash():void{echo '<div class="wrap"><h1>Convention Tools</h1><p>Foundation release loaded.</p></div>';}
public static function diag():void{global $wp_version; echo '<div class="wrap"><h1>Diagnostics</h1><ul><li>WP '.$wp_version.'</li><li>PHP '.PHP_VERSION.'</li><li>WooCommerce '.(class_exists('WooCommerce')?'Detected':'Missing').'</li><li>Event Tickets '.(class_exists('Tribe__Tickets__Tickets')?'Detected':'Missing').'</li></ul></div>';}
}
