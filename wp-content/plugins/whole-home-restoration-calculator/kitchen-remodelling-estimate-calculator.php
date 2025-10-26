<?php
/*
Plugin Name:    Whole Home Restoration Calculator
Plugin URI: www.google.com
Description:    A Whole Home Restoration Calculator Plugin.
Author : Dibya Sundar Khanra
Author URI: www.google.com
Version:    1.0    
*/

register_activation_hook(__FILE__, 'home_restoration_calculator_activate');
register_deactivation_hook(__FILE__, 'home_restoration_calculator_deactivate');

function home_restoration_calculator_activate()
{
    global $wpdb;

    // table home_size 
    $table = $wpdb->prefix . 'home_size';
    $charset_collate = $wpdb->get_charset_collate();
    $sql = "CREATE TABLE $table (id int(11) NOT NULL AUTO_INCREMENT,title varchar(255) DEFAULT NULL,amount BIGINT DEFAULT NULL,PRIMARY KEY  (id)) $charset_collate;";
    $wpdb->query($sql);
    $sql2 = "INSERT INTO $table (`id`, `title`, `amount`) VALUES 
    (NULL, 'Small (1,400-1,650)', '20000.00'), 
    (NULL, 'Medium (1,700-2,250)', '50000.00'),
    (NULL, 'Large (2,500-3,100)', '100000.00'),
    (NULL, 'XLarge (3,900+)', '150000.00');";
    $wpdb->query($sql2);

    // table quality_level 
    $table = $wpdb->prefix . 'quality_level';
    $charset_collate = $wpdb->get_charset_collate();
    $sql = "CREATE TABLE $table (id int(11) NOT NULL AUTO_INCREMENT,title varchar(255) DEFAULT NULL,amount BIGINT DEFAULT NULL,PRIMARY KEY  (id)) $charset_collate;";
    $wpdb->query($sql);
    $sql2 = "INSERT INTO $table (`id`, `title`, `amount`) VALUES 
    (NULL, 'Budget friendly', '15500.00'),
     (NULL, 'Mid Level', '30000.00') , 
     (NULL, 'High end', '55000.00'), 
     (NULL, 'Luxtury', '55000.00');";
    $wpdb->query($sql2);

    // table kitchen 
    $table = $wpdb->prefix . 'kitchen';
    $charset_collate = $wpdb->get_charset_collate();
    $sql = "CREATE TABLE $table (id int(11) NOT NULL AUTO_INCREMENT,title varchar(255) DEFAULT NULL,amount BIGINT DEFAULT NULL,PRIMARY KEY  (id)) $charset_collate;";
    $wpdb->query($sql);
    $sql2 = "INSERT INTO $table (`id`, `title`, `amount`) VALUES 
    (NULL, 'Small (1,400-1,650)', '12000.00'), 
    (NULL, 'Medium (1,700-2,250)', '15000.00'), 
    (NULL, 'Large (2,500-3,100)', '25000.00'), 
    (NULL, 'XLarge (3,900+)', '30000.00'), 
    (NULL, 'None', '0.00');";
    $wpdb->query($sql2);

    // table bathroom 
    $table = $wpdb->prefix . 'bathroom';
    $charset_collate = $wpdb->get_charset_collate();
    $sql = "CREATE TABLE $table (id int(11) NOT NULL AUTO_INCREMENT,title varchar(255) DEFAULT NULL,amount BIGINT DEFAULT NULL,PRIMARY KEY  (id)) $charset_collate;";
    $wpdb->query($sql);
    $sql2 = "INSERT INTO $table (`id`, `title`, `amount`) VALUES
     (NULL, 'Power Bathroom', '18500.00') , 
     (NULL, 'Small Bathroom', '35000.00'),
     (NULL, 'Medium Bathroom', '50000.00'),
     (NULL, 'Large Bathroom', '65000.00'),
    (NULL, 'None', '0.00');";
    $wpdb->query($sql2);


    // table bedroom_remodeling 
    $table = $wpdb->prefix . 'bedroom_remodeling';
    $charset_collate = $wpdb->get_charset_collate();
    $sql = "CREATE TABLE $table (id int(11) NOT NULL AUTO_INCREMENT,title varchar(255) DEFAULT NULL,amount BIGINT DEFAULT NULL,PRIMARY KEY  (id)) $charset_collate;";
    $wpdb->query($sql);
    $sql2 = "INSERT INTO $table (`id`, `title`, `amount`) VALUES 
     (NULL, 'Bedroom 1', '4200.00') ,
      (NULL, 'Bedrooms 2', '7900.00'),
      (NULL, 'Bedrooms 3', '12900.00'),
      (NULL, 'Bedrooms 4', '17600.00'),
       (NULL, 'Bedrooms 5+', '22700.00');";
    $wpdb->query($sql2);


    // table front_room 
    $table = $wpdb->prefix . 'front_room';
    $charset_collate = $wpdb->get_charset_collate();
    $sql = "CREATE TABLE $table (id int(11) NOT NULL AUTO_INCREMENT,title varchar(255) DEFAULT NULL,amount BIGINT DEFAULT NULL,PRIMARY KEY  (id)) $charset_collate;";
    $wpdb->query($sql);
    $sql2 = "INSERT INTO $table (`id`, `title`, `amount`) VALUES 
     (NULL, 'None', '0.00'),
     (NULL, 'Front Room', '9700.00');";
    $wpdb->query($sql2);


    // table family_room 
    $table = $wpdb->prefix . 'family_room';
    $charset_collate = $wpdb->get_charset_collate();
    $sql = "CREATE TABLE $table (id int(11) NOT NULL AUTO_INCREMENT,title varchar(255) DEFAULT NULL,amount BIGINT DEFAULT NULL,PRIMARY KEY  (id)) $charset_collate;";
    $wpdb->query($sql);
    $sql2 = "INSERT INTO $table (`id`, `title`, `amount`) VALUES
     (NULL, 'None', '0.00') , 
     (NULL, 'Family Room', '9700.00');";
    $wpdb->query($sql2);

    // table office_remodeling 
    $table = $wpdb->prefix . 'office_remodeling';
    $charset_collate = $wpdb->get_charset_collate();
    $sql = "CREATE TABLE $table (id int(11) NOT NULL AUTO_INCREMENT,title varchar(255) DEFAULT NULL,amount BIGINT DEFAULT NULL,PRIMARY KEY  (id)) $charset_collate;";
    $wpdb->query($sql);
    $sql2 = "INSERT INTO $table (`id`, `title`, `amount`) VALUES 
     (NULL, 'None', '0.00'),
     (NULL, 'Office Room', '9700.00');";
    $wpdb->query($sql2);


    // table basement_remodeling 
    $table = $wpdb->prefix . 'basement_remodeling';
    $charset_collate = $wpdb->get_charset_collate();
    $sql = "CREATE TABLE $table (id int(11) NOT NULL AUTO_INCREMENT,title varchar(255) DEFAULT NULL,amount BIGINT DEFAULT NULL,PRIMARY KEY  (id)) $charset_collate;";
    $wpdb->query($sql);
    $sql2 = "INSERT INTO $table (`id`, `title`, `amount`) VALUES 
     (NULL, 'None', '0.00'),
     (NULL, 'Small (1,400-1,650)', '65000.00'),
     (NULL, 'Medium (1,700-2,250)', '100000.00'),
     (NULL, 'Large (2,500-3,100)', '135000.00'),
     (NULL, 'XLarge (3,900+)', '165000.00');";
    $wpdb->query($sql2);
}

function home_restoration_calculator_deactivate()
{

    global $wpdb;

    $table = $wpdb->prefix . 'home_size';
    $sql = "DROP TABLE $table";
    $wpdb->query($sql);

    $table = $wpdb->prefix . 'quality_level';
    $sql = "DROP TABLE $table";
    $wpdb->query($sql);

    $table = $wpdb->prefix . 'kitchen';
    $sql = "DROP TABLE $table";
    $wpdb->query($sql);

    $table = $wpdb->prefix . 'bathroom';
    $sql = "DROP TABLE $table";
    $wpdb->query($sql);

    $table = $wpdb->prefix . 'bedroom_remodeling';
    $sql = "DROP TABLE $table";
    $wpdb->query($sql);

    $table = $wpdb->prefix . 'front_room';
    $sql = "DROP TABLE $table";
    $wpdb->query($sql);

    $table = $wpdb->prefix . 'family_room';
    $sql = "DROP TABLE $table";
    $wpdb->query($sql);

    $table = $wpdb->prefix . 'office_remodeling';
    $sql = "DROP TABLE $table";
    $wpdb->query($sql);

    $table = $wpdb->prefix . 'basement_remodeling';
    $sql = "DROP TABLE $table";
    $wpdb->query($sql);

    
}

add_action('admin_menu', 'home_restoration_calculator_menu');
add_shortcode('whole-home-restoration-calculator-short-code', 'home_restoration_calculator');

function home_restoration_calculator_menu()
{
    add_menu_page('Whole Home Restoration Calculator', 'Whole Home Restoration Calculator', 0, __FILE__, 'home_restoration_calculator_list');
}


function home_restoration_calculator_list()
{
    include('views/home_restoration_calculator_list.php');
}



function home_restoration_calculator()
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
