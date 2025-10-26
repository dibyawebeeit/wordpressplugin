<?php
/*
Plugin Name:    Kitchen Remodelling Estimate Calculator
Plugin URI: www.google.com
Description:    A Kitchen Remodelling Estimate Calculator Plugin.
Author : Dibya Sundar Khanra
Author URI: www.google.com
Version:    1.0    
*/

register_activation_hook(__FILE__, 'kitchen_calculator_activate');
register_deactivation_hook(__FILE__, 'kitchen_calculator_deactivate');

function kitchen_calculator_activate()
{
    global $wpdb;

    // table kitchen_size 
    $table = $wpdb->prefix . 'kitchen_size';
    $charset_collate = $wpdb->get_charset_collate();
    $sql = "CREATE TABLE $table (id int(11) NOT NULL AUTO_INCREMENT,title varchar(255) DEFAULT NULL,amount BIGINT DEFAULT NULL,PRIMARY KEY  (id)) $charset_collate;";
    $wpdb->query($sql);
    $sql2 = "INSERT INTO $table (`id`, `title`, `amount`) VALUES 
    (NULL, 'Small (10\'x10\')', '10000.00'), 
    (NULL, 'Medium (10\'x15\')', '20000.00'),
    (NULL, 'Large (12\'x16\')', '32000.00'),
    (NULL, 'XLarge (14\'x20\')', '40000.00');";
    $wpdb->query($sql2);

    // table kitchen_remodelling 
    $table = $wpdb->prefix . 'kitchen_remodelling';
    $charset_collate = $wpdb->get_charset_collate();
    $sql = "CREATE TABLE $table (id int(11) NOT NULL AUTO_INCREMENT,title varchar(255) DEFAULT NULL,amount BIGINT DEFAULT NULL,PRIMARY KEY  (id)) $charset_collate;";
    $wpdb->query($sql);
    $sql2 = "INSERT INTO $table (`id`, `title`, `amount`) VALUES 
    (NULL, 'Cosmetic Kitchen Refresh', '0.00'),
     (NULL, 'Pull & Replace Kitchen Remodel', '0.00') , 
     (NULL, 'Semi-Custom Kitchen Remodel', '0.00'), 
     (NULL, 'Fully Custom Kitchen Remodel', '0.00');";
    $wpdb->query($sql2);

    // table kitchen_cabinet 
    $table = $wpdb->prefix . 'kitchen_cabinet';
    $charset_collate = $wpdb->get_charset_collate();
    $sql = "CREATE TABLE $table (id int(11) NOT NULL AUTO_INCREMENT,title varchar(255) DEFAULT NULL,amount BIGINT DEFAULT NULL,PRIMARY KEY  (id)) $charset_collate;";
    $wpdb->query($sql);
    $sql2 = "INSERT INTO $table (`id`, `title`, `amount`) VALUES 
    (NULL, 'Refinish Existing Cabinets Existing cabinets are restained or repainted', '22000.00'), 
    (NULL, 'New Prefabricated Cabinets Premade cabinets in standard sizes, shapes and colors', '35000.00'), 
    (NULL, 'New Custom Cabinets Cabinets are custom built to homeowner\'s specifications', '45000.00');";
    $wpdb->query($sql2);

    // table kitchen_appliance 
    $table = $wpdb->prefix . 'kitchen_appliance';
    $charset_collate = $wpdb->get_charset_collate();
    $sql = "CREATE TABLE $table (id int(11) NOT NULL AUTO_INCREMENT,title varchar(255) DEFAULT NULL,amount BIGINT DEFAULT NULL,PRIMARY KEY  (id)) $charset_collate;";
    $wpdb->query($sql);
    $sql2 = "INSERT INTO $table (`id`, `title`, `amount`) VALUES (NULL, 'Keep existing  appliances', '0.00'),
     (NULL, 'Budget friendly ', '15500.00') , 
     (NULL, 'Mid Level ', '30000.00'),
    (NULL, 'High end', '55000.00');";
    $wpdb->query($sql2);


    // table kitchen_countertop 
    $table = $wpdb->prefix . 'kitchen_countertop';
    $charset_collate = $wpdb->get_charset_collate();
    $sql = "CREATE TABLE $table (id int(11) NOT NULL AUTO_INCREMENT,title varchar(255) DEFAULT NULL,amount BIGINT DEFAULT NULL,PRIMARY KEY  (id)) $charset_collate;";
    $wpdb->query($sql);
    $sql2 = "INSERT INTO $table (`id`, `title`, `amount`) VALUES (NULL, 'Granite', '12000.00'),
     (NULL, 'Quartz', '15000.00') ,
      (NULL, 'Hardwood', '25000.00'),
       (NULL, 'Natural Stone', '30000.00');";
    $wpdb->query($sql2);


    // table kitchen_backsplash_material 
    $table = $wpdb->prefix . 'kitchen_backsplash_material';
    $charset_collate = $wpdb->get_charset_collate();
    $sql = "CREATE TABLE $table (id int(11) NOT NULL AUTO_INCREMENT,title varchar(255) DEFAULT NULL,amount BIGINT DEFAULT NULL,PRIMARY KEY  (id)) $charset_collate;";
    $wpdb->query($sql);
    $sql2 = "INSERT INTO $table (`id`, `title`, `amount`) VALUES (NULL, 'None', '0.00'),
     (NULL, 'Tile', '6500.00') , 
     (NULL, 'Granite', '12500.00'), 
     (NULL, 'Natural Stone', '18500.00'),
     (NULL, 'Quartz ', '25000.00');";
    $wpdb->query($sql2);


    // table kitchen_plumbing 
    $table = $wpdb->prefix . 'kitchen_plumbing';
    $charset_collate = $wpdb->get_charset_collate();
    $sql = "CREATE TABLE $table (id int(11) NOT NULL AUTO_INCREMENT,title varchar(255) DEFAULT NULL,amount BIGINT DEFAULT NULL,PRIMARY KEY  (id)) $charset_collate;";
    $wpdb->query($sql);
    $sql2 = "INSERT INTO $table (`id`, `title`, `amount`) VALUES (NULL, 'None', '0.00'),
     (NULL, 'Update Plumbing', '6700.00') , 
     (NULL, 'Update Plumbering, Sink & Faucet ', '9700.00');";
    $wpdb->query($sql2);

    // table kitchen_electrical 
    $table = $wpdb->prefix . 'kitchen_electrical';
    $charset_collate = $wpdb->get_charset_collate();
    $sql = "CREATE TABLE $table (id int(11) NOT NULL AUTO_INCREMENT,title varchar(255) DEFAULT NULL,amount BIGINT DEFAULT NULL,PRIMARY KEY  (id)) $charset_collate;";
    $wpdb->query($sql);
    $sql2 = "INSERT INTO $table (`id`, `title`, `amount`) VALUES (NULL, 'None', '5500.00'),
     (NULL, 'Update Electrial Only', '9500.00') , 
     (NULL, 'Update Lighting & Electrial', '11750.00') , 
     (NULL, 'Update Electrial, Lighting  & Pendants', '14500.00');";
    $wpdb->query($sql2);
}

function kitchen_calculator_deactivate()
{

    global $wpdb;

    $table = $wpdb->prefix . 'kitchen_size';
    $sql = "DROP TABLE $table";
    $wpdb->query($sql);

    $table = $wpdb->prefix . 'kitchen_remodelling';
    $sql = "DROP TABLE $table";
    $wpdb->query($sql);

    $table = $wpdb->prefix . 'kitchen_cabinet';
    $sql = "DROP TABLE $table";
    $wpdb->query($sql);

    $table = $wpdb->prefix . 'kitchen_appliance';
    $sql = "DROP TABLE $table";
    $wpdb->query($sql);

    $table = $wpdb->prefix . 'kitchen_countertop';
    $sql = "DROP TABLE $table";
    $wpdb->query($sql);

    $table = $wpdb->prefix . 'kitchen_backsplash_material';
    $sql = "DROP TABLE $table";
    $wpdb->query($sql);

    $table = $wpdb->prefix . 'kitchen_plumbing';
    $sql = "DROP TABLE $table";
    $wpdb->query($sql);

    $table = $wpdb->prefix . 'kitchen_electrical';
    $sql = "DROP TABLE $table";
    $wpdb->query($sql);
}

add_action('admin_menu', 'kitchen_calculator_menu');
add_shortcode('kitchen-remodelling-estimate-calculator-short-code', 'kitchen_estimate_calculator');

function kitchen_calculator_menu()
{
    add_menu_page('Kitchen Remodelling Estimate Calculator', 'Kitchen Remodelling Estimate Calculator', 0, __FILE__, 'kitchen_calculator_list');
}


function kitchen_calculator_list()
{
    include('views/kitchen_calculator_list.php');
}



function kitchen_estimate_calculator()
{
    ob_start();
    include(plugin_dir_path(__FILE__) . 'views/calculator.php');
    return ob_get_clean();
}




// create a custom post --------------------------
// add_action('init','devconf_register_cpt');
// add_shortcode('devconf-slider','devconf_slider_shortcode');
// function devconf_register_cpt() {
//     $lables =[
//         'name'=> 'Devconf Slider'
//     ];
//     $args =[
//         'labels'=>$lables,
//         'public' => false,
//         'show_ui' => true,
//         'supports'=> ['title','editor','thumbnail','page-attributes','category']
//     ];
//     register_post_type('devconf-slider',$args);
// }
// function devconf_slider_shortcode(){
//     $args =[
//         'post_type'=>'devconf-slider',
//         'posts_per_page'=> -1
//     ];
//     $query = new WP_Query($args);

//     $html ='<div>';
//     while($query->have_posts()) : $query->the_post();

//     $html .= '<h2>'.get_the_title().'</h2>';
//     endwhile; wp_reset_query();
//     $html .='</div>'; 
//     return $html;
// }
