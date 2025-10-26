<?php
/*
Plugin Name:    Lead Contact Form
Plugin URI:     www.google.com
Description:    A Lead Contact Form Plugin.
Author : Dibya Sundar Khanra
Author URI: www.linkedin.com/in/dibya94
Version:    1.0    
*/

register_activation_hook(__FILE__, 'lead_contact_form_activate');
register_deactivation_hook(__FILE__, 'lead_contact_form_deactivate');

function lead_contact_form_activate()
{
    global $wpdb;

    // table lead_contacts 
    $table = $wpdb->prefix . 'lead_contacts';
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE $table (
    id INT(11) NOT NULL AUTO_INCREMENT,
    salutation VARCHAR(50) DEFAULT NULL,
    first_name VARCHAR(255) DEFAULT NULL,
    middle_name VARCHAR(255) DEFAULT NULL,
    last_name VARCHAR(255) DEFAULT NULL,
    email VARCHAR(255) DEFAULT NULL,
    secondary_email VARCHAR(255) DEFAULT NULL,
    phone VARCHAR(50) DEFAULT NULL,
    fax VARCHAR(50) DEFAULT NULL,
    mobile VARCHAR(50) DEFAULT NULL,
    title VARCHAR(255) DEFAULT NULL,
    contact_owner VARCHAR(255) DEFAULT NULL,
    contact_name VARCHAR(255) DEFAULT NULL,
    department VARCHAR(255) DEFAULT NULL,
    mailing_street VARCHAR(255) DEFAULT NULL,
    mailing_city VARCHAR(100) DEFAULT NULL,
    mailing_state VARCHAR(100) DEFAULT NULL,
    mailing_zip VARCHAR(20) DEFAULT NULL,
    mailing_country VARCHAR(100) DEFAULT NULL,
    shipping_address VARCHAR(255) DEFAULT NULL,
    shipping_city VARCHAR(100) DEFAULT NULL,
    shipping_state VARCHAR(100) DEFAULT NULL,
    shipping_zip VARCHAR(20) DEFAULT NULL,
    shipping_country VARCHAR(100) DEFAULT NULL,
    preferred_shipper_account VARCHAR(100) DEFAULT NULL,
    preferred_shipper VARCHAR(100) DEFAULT NULL,
    shipment_payment_option VARCHAR(100) DEFAULT NULL,
    special_handling TEXT DEFAULT NULL,
    preferred_delivery VARCHAR(100) DEFAULT NULL,
    application VARCHAR(100) DEFAULT NULL,
    created_by VARCHAR(100) DEFAULT NULL,
    modified_by VARCHAR(100) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id)) $charset_collate;";

    $wpdb->query($sql);
    
}

function lead_contact_form_deactivate()
{
    global $wpdb;

    $table = $wpdb->prefix . 'lead_contacts';
    $sql = "DROP TABLE $table";
    $wpdb->query($sql);

}

add_action('admin_menu', 'lead_contact_form_menu');
add_shortcode('lead-contact-form-short-code', 'lead_contact_form');

function lead_contact_form_menu()
{
    add_menu_page(
        'Lead Contact Form',         // Page title
        'Lead Contact Form',         // Menu title
        'manage_options',            // Capability (use manage_options for admin only)
        'lead-contact-form',         // Menu slug (better than __FILE__)
        'lead_contact_form_list',    // Callback function
        'dashicons-id',              // Icon (WordPress dashicon)
    );
}

function lead_contact_form_list()
{
    include('views/lead_contact_form_list.php');
}



function lead_contact_form()
{
    ob_start();
    include(plugin_dir_path(__FILE__) . 'views/lead_contact_form.php');
    return ob_get_clean();
}

if ( ! function_exists('toastAlert') ) {
    function toastAlert($icon, $message) {
        ?>
        <script>
            const Toast = Swal.mixin({
                toast: true,
                position: "top-end",
                showConfirmButton: false,
                timer: 10000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.onmouseenter = Swal.stopTimer;
                    toast.onmouseleave = Swal.resumeTimer;
                }
            });
            Toast.fire({
                icon: "<?= esc_js($icon) ?>",
                title: "<?= esc_js($message) ?>"
            });
        </script>
        <?php
    }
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
