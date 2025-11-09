<?php
/**
 * Wp Twig Starter theme
 */

 use Timber\Timber;
 use Timber\Site;

 
$composer_autoload = __DIR__ . '/vendor/autoload.php';


if (file_exists($composer_autoload)) {
  require_once $composer_autoload;
  Timber::init();


  require_once __DIR__ . '/vendor/redux-framework/redux-core/framework.php';

  require_once __DIR__ . '/inc/options-init.php';
  require_once __DIR__ . '/inc/metabox-init.php';
  require_once __DIR__ . '/inc/post-type/project-post-type.php';
  require_once __DIR__ . '/inc/post-type/project-post-taxonomy.php';
  require_once __DIR__ . '/inc/render-assets.php';
  require_once __DIR__ . '/inc/image-resize.php';
  require_once __DIR__ . '/inc/get-scripts-and-styles.php';
  require_once __DIR__ . '/inc/breadcrumb.php';


  // Define path and URL to the LZB plugin.
  define('WP_TWIG_LZB_PATH', get_template_directory() . '/vendor/lazy-blocks/');
  define('WP_TWIG_LZB_URL', get_template_directory_uri() . '/vendor/lazy-blocks/');


  // Include the LZB plugin.
  require_once WP_TWIG_LZB_PATH . 'lazy-blocks.php';
  require_once __DIR__ . '/inc/blocks.php';


  // Customize the url setting to fix incorrect asset URLs.
  add_filter('lzb/plugin_url', 'wp_twig_lzb_url');


  function wp_twig_lzb_url($url)
  {
    return WP_TWIG_LZB_URL;
  }
}

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

add_action( 'init', 'script_enqueuer' );

function script_enqueuer() {   
  wp_enqueue_script( 'jquery' );

  wp_register_script('ajax-script', get_template_directory_uri() . '/static/scripts/ajax-script.js', array(), 'v1', true);
  
  $js_settings = array(
        'ajaxurl' => admin_url('admin-ajax.php'),
  );

  wp_localize_script('ajax-script', 'ajax_object', $js_settings);
  wp_enqueue_script('ajax-script');
}


/**
 * Sets the directories (inside your theme) to find .twig files
 */
Timber::$dirname = array('templates', 'views', 'templates/components');


use Timber\User;


function twig_scripts()
{
  wp_enqueue_script('jquery');
}

function enqueue_swiper_assets() {
  wp_enqueue_style('swiper', 'https://unpkg.com/swiper/swiper-bundle.min.css');
  wp_enqueue_script('swiper', 'https://unpkg.com/swiper/swiper-bundle.min.js', [], null, true);
}

function get_theme_opt($keyname)
{
  $theme_options = get_option('theme_option');
  return isset($theme_options[$keyname]) ? $theme_options[$keyname] : null;
}



/**
 * We're going to configure our theme inside of a subclass of Timber\Site
 * You can move this to its own file and include here via php's include("MySite.php")
 */
class WpTwigStartSite extends Site
{
  /** Add timber support. */
  public function __construct()
  {
    add_action('after_setup_theme', array($this, 'theme_supports'));
    add_filter('timber/context', array($this, 'add_to_context'));
    add_action('wp_enqueue_scripts', 'twig_scripts');
    add_action('widgets_init', array($this, 'wp_twig_widgets_init'));
    add_filter('block_categories_all', 'wp_twig_block_category', 10, 2);
    add_action('admin_enqueue_scripts', array($this, 'admin_style'));
    add_action('init', array($this, 'register_menus'));
    add_action('init', array($this, 'enable_product_revisions'));
    add_action('wp_enqueue_scripts', 'enqueue_swiper_assets');

    // add_filter('woocommerce_enqueue_styles', array($this, 'woocommerce_dequeue_styles'));
    // add_action('wp_enqueue_scripts', array($this, 'blocks_dequeue_styles'));

    $this->globalJavascriptList = array(
      '/static/scripts/load-js.js',
      '/static/scripts/site.js',
    );


    $this->global_styles = array(
      get_template_directory_uri() . '/css/vendor/bootstrap.css',
      get_template_directory_uri() . '/css/main.css',
    );

    if (!function_exists('is_woocommerce_activated')) {
      if (class_exists('woocommerce')) {
        array_push($this->global_styles, WP_CONTENT_URL . '/plugins/woocommerce/assets/css/woocommerce.css');
        array_push($this->global_styles, WP_CONTENT_URL . '/plugins/woocommerce/assets/css/woocommerce-layout.css');
        array_push($this->global_styles, get_template_directory_uri() . '/css/vendor/woocommerce-smallscreen.css');
        array_push($this->global_styles, get_template_directory_uri() . '/css/modules/woocommerce.css');
      }
    }


    // echo '<pre>';
    // print_r($this->global_styles);
    // echo '</pre>';
    parent::__construct();
  }

  //------------------- WC Shortcodes end-------------------//

 

  // Update CSS within in Admin
  public function admin_style()
  {
    wp_enqueue_style('admin-styles', get_template_directory_uri() . '/css/admin.css');
  }



  public function register_menus()
  {
    $locations = array(
      'header_menu' => __('Header Menu', 'text_domain'),
      'footer_menu_1' => __('Footer Menu 1', 'text_domain'),
      'footer_menu_2' => __('Footer Menu 2', 'text_domain'),
      'footer_menu_3' => __('Footer Menu 3', 'text_domain'),
    );
    register_nav_menus($locations);
  }

  public function enable_product_revisions() {
    add_post_type_support('product', 'revisions');
  }

  public function wp_twig_widgets_init()
  {

    register_sidebar(
      array(
        'name' => __('Blog Sidebar', 'blog_sidebar'),
        'id' => 'blog_sidebar',
        'description' => __('Add widgets here to appear in your footer.', 'wp_twig'),
        'before_widget' => '<div id="%1$s"  class="widget %2$s card my-4">',
        'after_widget' => '</div>',
        'before_title' => '<h5 class="widget-title card-header">',
        'after_title' => '</h5>',
      )
    );

    register_sidebar(
      array(
        'name' => __('Page Sidebar', 'page_sidebar'),
        'id' => 'page_sidebar',
        'description' => __('Add widgets here to appear in your footer.', 'wp_twig'),
        'before_widget' => '<div id="%1$s"  class="widget %2$s card my-4">',
        'after_widget' => '</div>',
        'before_title' => '<h5 class="widget-title card-header">',
        'after_title' => '</h5>',
      )
    );

    register_sidebar(
      array(
        'name' => __('Shop Sidebar', 'shop_sidebar'),
        'id' => 'shop_sidebar',
        'description' => __('Add widgets here to appear in your footer.', 'wp_twig'),
        'before_widget' => '<div id="%1$s"  class="widget %2$s card my-4">',
        'after_widget' => '</div></div>',
        'before_title' => '<h5 class="widget-title card-header">',
        'after_title' => '</h5><div class="card-body">',
      )
    );
  }

  public function get_menu_products() {
    $currency =  get_woocommerce_currency();
    $menu_products = get_theme_opt('menu_products');
    $allProducts = [];

    if (!empty($menu_products)) {

      $productIdsArray = explode(',', $menu_products);
    
      $valid=true;
      foreach($productIdsArray as $id) {
        if (!ctype_digit((trim($id," ")))) {
          $valid = false;
          echo nl2br("Error: Product id '".$id."' involves illegal character\n"); 
          break;
        }
      }
    
      if ($valid) {
        $allProducts = array_map("sliderProductDetails", $productIdsArray);
    
        foreach ($allProducts as $key => $product) {
          if (!empty($product->prod_variations)) {
            foreach ($product->prod_variations as $key2 => $prod_variations) {
              if ($currency == 'INR') {
                $hundredCups = get_post_meta($product->id, 'hundred_cup_rate_in_INR', true);
              } else {
                $hundredCups = get_post_meta($product->id, 'hundred_cup_rate_in_USD', true);
              }
              $product->rate_per_hundredCups = $hundredCups;
              $product->rate_per_cup = $hundredCups / 100;


              $hundredCups_INR = get_post_meta($product->id, 'hundred_cup_rate_in_INR', true);
              $hundredCups_USD = get_post_meta($product->id, 'hundred_cup_rate_in_USD', true);

              if (!empty($hundredCups_INR)) {
                $product->rate_per_cup_INR = '₹'.$hundredCups_INR / 100;
              }else{
                $product->rate_per_cup_INR = '';
              }

              if (!empty($hundredCups_USD)) {
                $product->rate_per_cup_USD ='$'.$hundredCups_USD / 100;
              }else{
                $product->rate_per_cup_USD = '';
              }
            }
          }
        }
      }
    }

    return $allProducts;
  }

  public function add_to_context($context)
{
    $context['theme_link'] = get_template_directory_uri();
    $context['menu'] = Timber::get_menu('header_menu');
    $context['footer_menu_1'] = Timber::get_menu('footer_menu_1');
    $context['footer_menu_2'] = Timber::get_menu('footer_menu_2');
    $context['footer_menu_3'] = Timber::get_menu('footer_menu_3');
    $context['sidebar'] = Timber::get_widgets('blog_sidebar');
    $context['site_wrapper_class'] = 'p-0 container-fluid ';
    $context['site_favicon'] = get_theme_opt('site_favicon');
    $context['header_logo'] = get_theme_opt('header_logo');
    $context['site_global_stylesheet_list'] = $this->global_styles;
    $context['footer_copyright_text'] = str_replace('{{current_year}}', date('Y'), get_theme_opt('footer-copyright-text'));
    $context['facebook_link'] = get_theme_opt('facebook-link');
    $context['instagram_link'] = get_theme_opt('instagram-link');
    $context['twitter_link'] = get_theme_opt('twitter-link');
    $context['linkedin_link'] = get_theme_opt('linkedin-link');
    $context['service_worker'] = get_theme_opt('service_worker');
    $context['global_js_list'] = $this->globalJavascriptList;
    $context['comment_depth'] = get_option('thread_comments_depth');
    $context['footer_address'] = get_theme_opt('footer-address');
    $context['is_home'] = is_front_page();
    $context['breadcrumbs'] = json_decode(get_breadcrumbs_as_json(), true);

    // Page or post meta
    $post_id = get_the_ID();
    $context['page_meta_hide_page_title'] = get_post_meta($post_id, 'page_meta_hide_page_title', true);
    $context['display_sidebar'] = get_post_meta($post_id, 'page_meta_display_sidebar', true);
    $sidebar_name = get_post_meta($post_id, 'page_meta_sidebar', true);
    $context['sidebar'] = Timber::get_widgets($sidebar_name);
    $context['animation_support'] = get_post_meta($post_id, 'animation_support', true);
    $context['instagram_post'] = json_decode(get_theme_opt('instagram_post'), true);
    $context['menu_products'] = $this->get_menu_products();
    $context['current_currency_symbol'] = get_woocommerce_currency_symbol();
    $context['page_meta_class'] = get_post_meta($post_id, 'page_meta_class', true);
    $context['disable_analytics'] = get_theme_opt('disable_analytics');
    $context['newrelic_analytics'] = get_theme_opt('newrelic_analytics');

    $context['site'] = $this;
    return $context;
  }

  public function theme_supports()
  {
    // Add default posts and comments RSS feed links to head.
    add_theme_support('automatic-feed-links');

    /*
     * Let WordPress manage the document title.
     * By adding theme support, we declare that this theme does not use a
     * hard-coded <title> tag in the document head, and expect WordPress to
     * provide it for us.
     */
    add_theme_support('title-tag');

    /*
     * Enable support for Post Thumbnails on posts and pages.
     *
     * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
     */
    add_theme_support('post-thumbnails');

    /*
     * Switch default core markup for search form, comment form, and comments
     * to output valid HTML5.
     */
    add_theme_support(
      'html5',
      array(
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
      )
    );

    /*
     * Enable support for Post Formats.
     *
     * See: https://codex.wordpress.org/Post_Formats
     */
    add_theme_support(
      'post-formats',
      array(
        'aside',
        'image',
        'video',
        'quote',
        'link',
        'gallery',
        'audio',
      )
    );

    add_theme_support('menus');

    add_theme_support('woocommerce');
  }
}

new WpTwigStartSite();

function timber_set_product($post)
{
  global $product;

  if (is_woocommerce()) {
    $product = wc_get_product($post->ID);
  }
}



// -------------------------------------------------- Start: Displaying instagram posts -------------------------------------------------//
$instagram_access_token='IGQWROcHFuT0JteDlINFJfXzJjbjNpSXdtbEFLaHhJY0JxOXhmSWtGbGpLNWJGQlRCTzdkdDN1YUE5TjAtRU9IcG5sY2E0SmVieXBoRFA5RWx0aFR6am1uSm9oMWt3akdOejJmeUhLanI3QkhaNjZAtMlhQQWU3eWcZD';

$theme_options = get_option('theme_option');
$instagram_access_token = $theme_options['access_token'];
 
// Schedule the cron event for refreshing the Instagram token
if ( ! wp_next_scheduled( 'instagram_refresh_token_action' ) ) {
  wp_schedule_event( time(), 'hourly', 'instagram_refresh_token_action' );
}

// Hook the action to the event without expecting additional arguments
add_action( 'instagram_refresh_token_action', 'instagram_refresh_token' );

function instagram_refresh_token() {
  // Get the existing theme options
  $theme_options = get_option('theme_option');
  $instagram_access_token = isset($theme_options['access_token']) ? $theme_options['access_token'] : '';

  // Use the refresh token if available
  if (!empty($theme_options['refresh_token'])) {
      $access_token = $theme_options['refresh_token'];
  } else {
      $access_token = $instagram_access_token;
  }

  // Ensure we have a valid access token
  if (empty($access_token)) {
      // Handle missing token scenario (logging or error handling)
      return;
  }

  // Prepare the API request URL
  $api_url_refresh = 'https://graph.instagram.com/refresh_access_token?grant_type=ig_refresh_token&access_token=' . $access_token;

  // Perform the API request
  $response = wp_remote_get($api_url_refresh);

  // Check for errors in the response
  if (is_wp_error($response)) {
      // Handle the error (log it if necessary)
      error_log('Instagram token refresh failed: ' . $response->get_error_message());
      return;
  }

  // Decode the response body
  $refresh_token_response = json_decode(wp_remote_retrieve_body($response));

  // Check if the response contains a new access token
  if (isset($refresh_token_response->access_token)) {
      // Update the theme options with the new refresh token
      $theme_options['refresh_token'] = $refresh_token_response->access_token;
      update_option('theme_option', $theme_options);
  } else {
      // Handle any potential issues with the response structure
      error_log('Invalid response from Instagram refresh token API.');
  }
}



// // Cron job for instagram product listing:-
if (! wp_next_scheduled('instagram_list_post_action')) {
  wp_schedule_event(time(), 'weekly', 'instagram_list_post_action');
}

// add_action( 'instagram_list_post_action', 'instagram_list_post', 10, 2 );
// do_action( 'instagram_list_post_action' ); 
function instagram_list_post() {
  $theme_options = get_option('theme_option');
  $instagram_access_token = $theme_options['access_token'];

  $instagram_user_id = '8890858584264790';

  if (!empty($theme_options['refresh_token'])) {
    $access_token = $theme_options['refresh_token'];
  } else {
    $access_token = $instagram_access_token;
  }

  $count = 10;
  $url = 'https://graph.instagram.com/' . $instagram_user_id . '/media?access_token=' . $access_token . '&fields=id,caption,media_type,media_url,thumbnail_url,permalink&limit=' . $count;

  $response = wp_remote_get($url);

  if (is_array($response) && !is_wp_error($response)) {
    $body = wp_remote_retrieve_body($response);
    $posts = json_decode($body);

    $img_posts=[];
    foreach ($posts->data as $img_post) {
      if ($img_post->media_type=='IMAGE') {
        array_push($img_posts, $img_post);
      }
    }

    $theme_options['instagram_post'] = json_encode($img_posts);
    update_option( 'theme_option', $theme_options );
  }
}
// -------------------------------------------------- End -------------------------------------------------//


add_filter('woocommerce_product_add_to_cart_text', function ($text) {
  global $product;
  if ($product instanceof WC_Product && $product->is_type('variable') || is_cart()) {
    $text = 'Buy Now';
  }
  return $text;
}, 10);


/**
 * Change number of products that are displayed per page (shop page)
 */
add_filter('loop_shop_per_page', 'new_loop_shop_per_page', 20);

function new_loop_shop_per_page($cols)
{
  // $cols contains the current number of products per page based on the value stored on Options –> Reading
  // Return the number of products you wanna show per page.
  $cols = 30;
  return $cols;
}

//------------------------- Start: Adding custom metabox input field to product variants ------------------------//
add_action('woocommerce_product_after_variable_attributes', 'halmari_variation_settings_fields', 10, 3);
add_action('woocommerce_save_product_variation', 'halmari_save_variation_settings_fields', 10, 2);
add_filter( 'woocommerce_available_variation', 'halmari_add_custom_field_variation_data' );

function halmari_variation_settings_fields($loop, $variation_data, $variation)
{
  $variation_obj = wc_get_product( $variation->ID );
  woocommerce_wp_checkbox(
    array(
      'id'            => '_teabags[' . $loop . ']',
      'label'         => esc_html__('Tea Bags', 'halmari'),
      'value'         => $variation_obj->get_meta( '_teabags', true ),
    )
  );

  // 'Only for cart page' checkbox input field in the product variation in admin mode for 'Sample packs' in the 'cart page'.
   woocommerce_wp_checkbox(
    array(
      'id'            => '_for_cart_page[' . $loop . ']',
      'label'         => esc_html__('Only for cart page', 'halmari'),
       'value'         => $variation_obj->get_meta( '_for_cart_page', true ),
    )
  );
}
function halmari_save_variation_settings_fields($variation_id, $i)
{
  $is_tea_bag = isset( $_POST['_teabags'][$i]) ? 'yes' : 'no';
  update_post_meta($variation_id, '_teabags', $is_tea_bag);

  // 'Only for cart page' checkbox input field value saving for 'Sample packs' in the 'cart page'.
  $is_onlyForCartPage = isset($_POST['_for_cart_page'][$i]) ? 'yes' : 'no';
  update_post_meta($variation_id, '_for_cart_page', $is_onlyForCartPage);
}

function halmari_add_custom_field_variation_data( $variations ) {
   $variations['_teabags'] = get_post_meta( $variations[ 'variation_id' ], '_teabags', true );
   $variations['_for_cart_page'] = get_post_meta( $variations[ 'variation_id' ], '_for_cart_page', true );

   return $variations;
}
//-----------------------------------End-----------------------------------//



//------------------- Start : Sample packs -------------------------//
if (!function_exists('sample_packs')) {  
  function sample_packs(){
    if (!WC()->cart->is_empty() ) {
      $query = array(
      'post_status' => 'publish',
      'post_type' => array('product', 'product_variation'),
      'posts_per_page' => -1,
      'meta_query' => array(
        array(
            'key' => '_for_cart_page',
            'value' => '',
            'compare' => '!='
          ),
        ),
      );

      $wc_query = new WP_Query($query);

      $html = '<section class="cart-sample-product-list-section">';
      $html .= '<h2 class="cart-sample-pack-title">Sample Packs</h2>';
      $html .= '<p class="cart-sample-pack-desc">Click on the items to Choose</p>';
      $html .= '<ul class="cart-sample-product-list">';
      $html .= "<form class='cart-sample-packs-form' method='post'>";
    
      if ($wc_query->have_posts()) {
        while ($wc_query->have_posts()){
          $wc_query->the_post();
          $show_in_cart = get_post_meta(get_the_ID(), '_for_cart_page', true);
          $variable_product = new WC_Product_Variation(get_the_ID());
          if ($show_in_cart=='yes') {
            $html .= '<li class="cart-variable-sample-product" data-product-id="' . wp_get_post_parent_id( get_the_ID() ) . '" data-variation-id="' . get_the_ID() . '">';
            $html .= '<input type="checkbox" name="checkbox_values[]" value='.get_the_ID().' id="'.get_the_ID().'"><label for="' .get_the_ID().'">';
            $html .= $variable_product->get_image();
            $regular_price=get_woocommerce_currency_symbol().$variable_product->get_regular_price();
            $sale_price=$variable_product->get_sale_price() ? get_woocommerce_currency_symbol().$variable_product->get_sale_price() : $regular_price;
          
            $html .= "<span class='cart-sample-product-title-price'>" . $variable_product->get_name() . " - " . $sale_price . "</span>";

            $html .= '</label></li>';
          }
        }
        $html .= '<input type="submit" name="submit" value="Update Cart">';
        $html .= "</form>";
        $html .= '</ul>';
        $html .= '</section>';

        echo $html;

        $product_ids=[];
        $variation_ids=[];
        $cart_items = WC()->cart->get_cart();
        $sample_pack_check_in_cart=[];
        foreach ( $cart_items as $cart_item_key => $cart_item ) {
          array_push($product_ids, $cart_item['product_id']);
          array_push($variation_ids, $cart_item['variation_id']);
          array_push($sample_pack_check_in_cart, get_post_meta($cart_item['variation_id'], '_for_cart_page', true));
        }

        // echo "<pre>";
        // print_r($sample_pack_check_in_cart);
        // echo "</pre>";

          $main_variable_products=[];
  $main_simple_products=[];
  $sample_packs=[];
  foreach ($cart_items as $cart_item_key => $cartitem) {
    if (get_post_meta($cartitem['variation_id'], '_for_cart_page', true)=="no") {
      array_push($main_variable_products, get_post_meta($cartitem['variation_id'], '_for_cart_page', true));
    }

    if (get_post_meta($cartitem['variation_id'], '_for_cart_page', true)=="yes") {
      array_push($sample_packs, get_post_meta($cartitem['variation_id'], '_for_cart_page', true));
    }

    if (get_post_meta($cartitem['variation_id'], '_for_cart_page', true)=="") {
      array_push($main_simple_products, get_post_meta($cartitem['variation_id'], '_for_cart_page', true));
    }
  }

      


        $sample_pack_tobe_added_flag = false;
        if (!empty($sample_pack_check_in_cart) && (in_array("no", $sample_pack_check_in_cart)||in_array("", $sample_pack_check_in_cart))) {
            $sample_pack_tobe_added_flag = true;
        }
    
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["submit"])) {
          if (!empty($product_ids) && $sample_pack_tobe_added_flag) {
            $variation_ids = $_POST["checkbox_values"];
            foreach ( $variation_ids as $variation_id ) {
              $quantity = 1;
              WC()->cart->add_to_cart( $variation_id, $quantity );
            }

            wp_safe_redirect( wc_get_cart_url() );
          }else{
            add_filter( 'woocommerce_is_purchasable', '__return_false' );
            echo "<h4 class='sample-pack-addition-error-in-cart-page'>Sample packs cannot be added to the cart!</h4>";
          }
        }
        
      }

      wp_reset_postdata();
    }
  }
  add_action('halmari_product_sample_packs_section_hook', 'sample_packs');
}
//--------------------------------- End ------------------------------//

//--------------------------------- Start: Related products in product details page ------------------------------//
add_action( 'halmari_related_products', 'woocommerce_related_products_cb', 25, 1);
function woocommerce_related_products_cb($product_id){
	$args = array( 
      'post_type' => 'product',
      'post_status' => 'publish',
      'posts_per_page' => 4,  
      'columns' => 4,  
      'orderby' => 'rand',
      'exclude' => array( $product_id ),
 ); 

  woocommerce_related_products( apply_filters( 'woocommerce_output_related_products_args', $args ) ); 
}

//--------------------------------- End ----------------------------//

//--------------------------- Start: Marking sample pack to the individual products if they are ------------------------------//
add_filter('woocommerce_get_item_data', 'add_custom_attribute_to_cart_item', 10, 2);
function add_custom_attribute_to_cart_item($item_data, $cart_item) {
  $is_sample_pack = get_post_meta($cart_item['variation_id'], '_for_cart_page', true);
  if ($is_sample_pack == 'yes') {
    $custom_attribute_value = 'Sample pack';
    $item_data[] = array(
          'key'   => __('Product type', 'your-text-domain'),
          'value' => esc_html($custom_attribute_value),
    );

    return $item_data;
  }

  return [];
}
//--------------------------------- End ------------------------------//

//------------------------ Start : Adding necessary variation_id attribute to remove item link of cart items ----------------------//
add_filter( 'woocommerce_cart_item_remove_link', 'custom_customize_cart_item_remove_link', 10, 2 );
function custom_customize_cart_item_remove_link( $link, $cart_item_key ) {
  $cart = WC()->cart->get_cart();

  $search_cart_item_key =  esc_attr( $cart_item_key );

  foreach ($cart as $cart_item_key => $cart_item) {
      if ($cart_item_key === $search_cart_item_key) {
          if ($cart_item['variation_id'] > 0) {
            $variation_id = $cart_item['variation_id'];

            // $custom_text = '<span class="custom-remove-icon">🗑️</span>';
            $custom_text = '<span class="custom-remove-icon">×</span>';

            $link = str_replace( 'class="remove"', 'class="remove" data-variation_id="' . $variation_id . '"', $link );
            $link = str_replace( '&times;', $custom_text, $link );

            echo $link;
          }else{
            $variation_id = $cart_item['variation_id'];
            $custom_text = '<span class="custom-remove-icon">×</span>';

            // $link = str_replace( 'class="remove"', 'class="remove"', $link );
            // $link = str_replace( '&times;', $custom_text, $link );
            $link = str_replace( 'class="remove"', 'class="remove" data-variation_id="' . $variation_id . '"', $link );
            $link = str_replace( '&times;', $custom_text, $link );

            echo $link;
          }
      }
  }
}
//--------------------------------- End -----------------------------//


//--------------------------------- Remove all sample-packs on removal of the last main product -------------------------------//
add_action('wp_ajax_nopriv_ajaxremoveproduct', 'halmari_ajaxremoveproduct');
add_action("wp_ajax_ajaxremoveproduct", "halmari_ajaxremoveproduct");
function halmari_ajaxremoveproduct()
{
  $variationId = $_POST['variationId'];
  $cart_items = WC()->cart->get_cart();

  if($variationId>0){
     $is_sample_pack = get_post_meta($variationId, '_for_cart_page', true);
  }elseif($variationId=='null_id'){
    $is_sample_pack="null_id";
  }else{
    $is_sample_pack="";
  }


  $main_variable_products=[];
  $main_simple_products=[];
  $sample_packs=[];
  foreach ($cart_items as $cart_item_key => $cartitem) {
    if (get_post_meta($cartitem['variation_id'], '_for_cart_page', true)=="no") {
      array_push($main_variable_products, get_post_meta($cartitem['variation_id'], '_for_cart_page', true));
    }

    if (get_post_meta($cartitem['variation_id'], '_for_cart_page', true)=="yes") {
      array_push($sample_packs, get_post_meta($cartitem['variation_id'], '_for_cart_page', true));
    }

    if (get_post_meta($cartitem['variation_id'], '_for_cart_page', true)=="") {
      array_push($main_simple_products, get_post_meta($cartitem['variation_id'], '_for_cart_page', true));
    }
  }

  if (count($main_variable_products)==1 && $is_sample_pack=="no" && count($main_simple_products)==0) {
    WC()->cart->empty_cart();
    echo "Empty-cart";
  }elseif (count($main_simple_products)==1 && $is_sample_pack==="" && count($main_variable_products)==0) {
    WC()->cart->empty_cart();
    echo "Empty-cart";
  }
  elseif(count($main_variable_products)==0 && count($main_simple_products)==0 && !empty($sample_packs)){
    echo "Only-sample-packs-in-cart";
  }
  elseif(empty($cart_items)){
    echo "Empty-cart";
  }
  else{
    echo "Non-empty-cart";
  }

  die();
}
//---------------------------------------------------- End ---------------------------------------------------------//

//--------------------------------- Start: User comments on the product ----------------------------//
add_action( 'product_comments', 'product_comments_cb', 30);
function product_comments_cb(){
  if ( comments_open() || get_comments_number() ) :
	 return comments_template();
  endif;
}
//--------------------------------- End ----------------------------//

//------------------- Start: WC Shortcodes -------------------//


// Rate per pack/cup: 1pcs out of 25pcs tea-bag (Programmatic calculation)
function wc_product_rate_per_pack_shortcode_cb($atts)
{
    $sc = shortcode_atts( array(
		'id' => get_the_id(),
	), $atts );

  return get_post_meta($sc['id'], 'rate_per_pack', true);
}
add_shortcode('woo_price_per_bag', 'wc_product_rate_per_pack_shortcode_cb');



//Rate per cup: 1cup per bag (250gm loose-tea)
function woo_price_per_cup_cb($atts)
{
  $sc = shortcode_atts( array(
		'id' => get_the_id(),
	), $atts );

  $currency =  get_woocommerce_currency();

  if ($currency == 'INR') {
    $rate_per_hundred_cups = get_post_meta($sc['id'], 'hundred_cup_rate_in_INR', true);
  }else{
    $rate_per_hundred_cups = get_post_meta($sc['id'], 'hundred_cup_rate_in_USD', true);
  }

  return get_woocommerce_currency_symbol().$rate_per_hundred_cups/100;
}
add_shortcode('woo_price_per_cup', 'woo_price_per_cup_cb');


//------------------- End: WC Shortcodes -------------------//

//------------------- Start: Product description hook allowing shordcode to work in description block ----------------------------------// 
remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20 );
remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs' );

add_action( 'woocommerce_after_single_product_summary', 'woocommerce_product_description_tab', 20 );

//------------------------------------------------------------ End ---------------------------------------------------------------------//

// Product slider 
if (!function_exists('slider_prod_variations')) {
function slider_prod_variations($var_id)
{
  $var_productMetaInfo=new stdClass;
  $variation = new WC_Product_Variation($var_id);
  $var_productMetaInfo->id=$variation->get_id();
  $var_productMetaInfo->name=$variation->get_name();
  $var_productMetaInfo->weight = $variation->get_attribute('pa_weight');
  $var_productMetaInfo->regular_price=get_woocommerce_currency_symbol().$variation->get_regular_price();
  $var_productMetaInfo->sale_price=$variation->get_sale_price() ? get_woocommerce_currency_symbol().$variation->get_sale_price() : null;

  return $var_productMetaInfo;
}}

if (!function_exists('sliderProductDetails')) {
function sliderProductDetails($id)
    {
      $productMetaInfo=new stdClass;
      $product = wc_get_product( $id );

      if (!empty($product)) {
        $var_ids = $product->get_children();
        
        if (!empty($var_ids)) {
          $prod_variations = array_map("slider_prod_variations", $var_ids);
          if (!empty($prod_variations)) {
            $productMetaInfo->prod_variations = $prod_variations;
          }
          $default_variation_price = slider_prod_default_variation_price($product);
          $productMetaInfo->default_price=strval(wc_price($default_variation_price));
          $productMetaInfo->rate_per_cup=get_woocommerce_currency_symbol().$default_variation_price/100;
        }
    
        $prefix_product = '_product_options_';

        $productMetaInfo->id=$product->get_id();
        $productMetaInfo->name=$product->get_name();
        $productMetaInfo->prod_tagline = get_post_meta( $product->get_id(), $prefix_product.'productTagline', true );
        $productMetaInfo->price=$product->get_price();
        $default_attributes = $product->get_default_attributes();
        if ($default_attributes) {
          $productMetaInfo->default_weight=$default_attributes['pa_weight'];
        }
        $productMetaInfo->image_url=wp_get_attachment_image_url($product->get_image_id(), "full");
        $productMetaInfo->image_Id=$product->get_image_id();
        $productMetaInfo->product_url = get_permalink($id);
        $price_ranges=slider_product_price_range($product);
        $productMetaInfo->regular_price_range = !empty($price_ranges->regular_price_range)?$price_ranges->regular_price_range:'';
        $productMetaInfo->sale_price_range = !empty($price_ranges->sale_price_range)?$price_ranges->sale_price_range:'';
        
        return $productMetaInfo;
      }

      echo nl2br($id. " is an invalid product id \n"); 
      return nl2br($id. " is an invalid product id \n");
    }
  }

  if (!function_exists('slider_prod_default_variation_price')) {
    function slider_prod_default_variation_price($product)
    {
      $available_variations = $product->get_available_variations();

      if (!empty($available_variations)) {
        $default_attributes = $product->get_default_attributes();

        if ($default_attributes) {
          foreach ( $available_variations as $variation )
          {
            $isDefVariation=false;
            foreach($default_attributes as $key=>$val){
              if($variation['attributes']['attribute_'.$key]==$val){
                $isDefVariation=true;
              }   
            }

            if($isDefVariation){
              $price = $variation['display_price'];      
            }
          }

          return $price;
        }
      }
    }
  }

  function slider_product_price_range($product){
    if ( $product->is_type( 'variable' ) ) {
      $price_ranges=new stdClass;
      $min = PHP_FLOAT_MAX;
      $max = 0.00;
      $prices = $product->get_variation_prices();
      
      if ($prices && $prices['regular_price']) {
        $reg_min = current( $prices['regular_price'] ) < $min ? current( $prices['regular_price'] ) : $min;
        $reg_max = end( $prices['regular_price'] ) > $max ? end( $prices['regular_price'] ) : $max;

        $price_ranges->regular_price_range=wc_format_price_range( $reg_min, $reg_max );
      }
      
      if ($prices && !empty($prices['sale_price'])) {
        $sale_min = current( $prices['sale_price'] ) < $min ? current( $prices['sale_price'] ) : $min;
        $sale_max = end( $prices['sale_price'] ) > $max ? end( $prices['sale_price'] ) : $max;

        $price_ranges->sale_price_range=wc_format_price_range( $sale_min, $sale_max );
      }

      return $price_ranges;
    } 
  }

  add_filter('wp_sitemaps_enabled', '__return_false');

  function get_last_day_orders() {
    // Check if WooCommerce is active
    if (!class_exists('WooCommerce')) {
        error_log('WooCommerce is not active.');
        return;
    }

    $previous_date = (new DateTime('-24 hours',  new DateTimeZone('UTC')))
    ->setTime(4, 30) // Set the time to 10:00
    ->getTimestamp();
    $now = (new DateTime('now',  new DateTimeZone('UTC')))
    ->setTime(4, 30) // Set the time to 10:00
    ->getTimestamp();

    // Debug 
    // WP automatically set site timezone 
    // $previous_date = (new DateTime('2025-04-10 10:00',  new DateTimeZone('Asia/Kolkata')))->format('Y-m-d H:i');
    // $now = (new DateTime('2025-04-11 10:00' , new DateTimeZone('Asia/Kolkata')))->format('Y-m-d H:i');

   
    // Query orders from the last day
    $query = new WC_Order_Query([
        'limit'        => -1, // Get all orders
        'orderby'      => 'date_created',
        'order'        => 'DESC',
        'date_paid' =>  $previous_date . '...' . $now, // Date range
        'status'       => ['processing'], // Multiple statuses
        'return'       => 'objects', // Get order objects
    ]);

    $orders = $query->get_orders();

    // Prepare the context for Timber
    $context = Timber::context();

    $previous_date = (new DateTime())->setTimestamp($previous_date)->setTimezone(new DateTimeZone('Asia/Kolkata'))->format('Y-m-d H:i');
    $now = (new DateTime())->setTimestamp($now)->setTimezone(new DateTimeZone('Asia/Kolkata'))->format('Y-m-d H:i');

    $context['report_range'] = $previous_date . ' - ' . $now;
    $context['orders'] = [];

    if (!empty($orders)) {
        foreach ($orders as $order) {
          $currency = $order->get_currency();
          $currency_symbol =  $currency =='INR'?'₹': ($currency =='USD'?'$':get_woocommerce_currency_symbol($currency));
          $currency_position = get_option('woocommerce_currency_pos');
          $items = [];
          foreach ($order->get_items() as $item_id => $item) {
              $items[] = [
                  'name' => $item->get_name()." Weight: ".explode("-",$item->get_name())[1],
                  'quantity' => $item->get_quantity(),
                  'price' => $currency_symbol.$item->get_total(),
              ];
          }

          $context['orders'][] = [
            'id' => $order->get_id(),
            'status' => $order->get_status(),
            'total' => $currency_symbol.$order->get_total(),
            'currency' => $currency_symbol,
            'currency_position' => $currency_position,
            'date_created' => $order->get_date_created()->date('Y-m-d H:i:s'),
            'items' => $items,
            'sub_total' => $currency_symbol.$order->get_subtotal(),
            'payment_method'=> $order->get_payment_method_title(),
            'shipping_rate' => $currency_symbol.$order->get_shipping_total(),
            'shipping_method' => $order->get_shipping_method(),
            'customer_name' => $order->get_billing_first_name() . ' ' . $order->get_billing_last_name(),
            'billing_full_name' => $order->get_formatted_billing_full_name(),
            'phone' => $order->get_billing_phone(),
            'email' => $order->get_billing_email(),
            'billing_address'=> $order->get_formatted_billing_address(),
            'billing_address_1'=>$order->get_billing_address_1(),
            'billing_address_2'=>$order->get_billing_address_2(),
            'billing_city'=>$order->get_billing_city(),
            'billing_postcode'=>$order->get_billing_postcode(),
            // 'billing_state'=>$order->get_billing_state(),
            'billing_state'=>stateFullForm($order->get_billing_state(), $order->get_billing_country()),
            'shipping_full_name' => $order->get_formatted_shipping_full_name(),
            'shipping_address' => $order->get_formatted_shipping_address(),
            'shipping_address_1' => $order->get_shipping_address_1(),
            'shipping_address_2' => $order->get_shipping_address_2(),
            'shipping_city'=>$order->get_shipping_city(),
            // 'shipping_state'=>$order->get_shipping_state(),
            'shipping_state'=> stateFullForm($order->get_shipping_state(), $order->get_shipping_country()),
            'shipping_postcode'=>$order->get_shipping_postcode(),
          ];
        }
    }


    $message = Timber::compile('components/last-day-order.twig', $context);

    $order_lists = [];
    foreach ($context['orders'] as $key => $order) {
      $purchaseDate = new DateTime($order['date_created'], new DateTimeZone('Asia/Kolkata'));
      $formattedPurchaseDate = $purchaseDate->format('Y-m-d h:i A');
      array_push($order_lists, [
          "id" => $order['id'],
          "name" => "Order #" . $order['id'] ,
          "status" =>  $order['status'],
          "data" => [['Product', 'Quantity', 'Price'], $order['items']],
          "subtotal" => $order['sub_total'],
          "shipping" => $order['shipping_rate'] . " via " . $order['shipping_method'],
          "payment_method" => $order['payment_method'],
          'total' => $order['total'],
          "customer_name" => $order['customer_name'],
          "billing_full_name" => $order['billing_full_name'],
          "phone" => $order['phone'],
          "email" => $order['email'],
          "billing_address" => $order['billing_address_1'] . ($order['billing_address_2'] ? ", " . $order['billing_address_2'] : ""),
          'billing_city' => $order['billing_city'],
          'billing_postcode' => $order['billing_postcode'],
          'billing_state' => $order['billing_state'],
          "shipping_full_name" => $order['shipping_full_name'],
          "shipping_address" => $order['shipping_address_1'] . ($order['shipping_address_2'] ? ", " . $order['shipping_address_2'] : ""),
          'shipping_city' => $order['shipping_city'],
          'shipping_postcode' => $order['shipping_postcode'],
          'shipping_state' => $order['shipping_state'],
          'purchased_at' => $formattedPurchaseDate,
      ]);
    }
   
    // Create a new spreadsheet
    $spreadsheet = new Spreadsheet();

    foreach ($order_lists as $index => $order) {
      // // Create a new sheet or use the first sheet for the first order
      $sheet = ($index === 0) 
          ? $spreadsheet->getActiveSheet() 
          : $spreadsheet->createSheet();      
       // Set the title of the sheet
      $sheet->setTitle($order['name']);
      
      // Populate rows with order data
      $rowNumber = 5; // Start from the first row
      foreach ($order['data'] as $row) {
          $sheet->fromArray($row, null, "B$rowNumber");
          $rowNumber++;
      }

      $payment_startingRow = count($order['data'][1]) + 6;
      $cellCoordinnate1='B'.$payment_startingRow;
      $cellCoordinnate2='B'.($payment_startingRow+3);
      $sheet->getStyle($cellCoordinnate1.":".$cellCoordinnate2)
        ->getFont()
        ->setBold(true)
        ->setSize(12);

      for ($i=$payment_startingRow; $i<=($payment_startingRow+3); $i++) { 
        $sheet->mergeCells('B'.$i.':C'.$i);
      }

      $payment_calculations = [
        ['Subtotal:', null, $order['subtotal']],
        ['Shipping:', null, $order['shipping']],
        ['Payment method:', null, $order['payment_method']],
        ['Total:', null, $order['total']]
      ];

      // Move cursor down to the next row for the second table
      $sheet->fromArray($payment_calculations, NULL, 'B' . $payment_startingRow);

      $address_startingRow = $payment_startingRow + 5;
      $address_details = [
        ["Billing address",  null, "Shipping address"],
        [$order['billing_full_name'],  null, $order['shipping_full_name']],
        [$order['billing_address'], null, $order['shipping_address']],
        [$order['billing_city'].' '.$order['billing_postcode'], null, $order['shipping_city'].' '.$order['shipping_postcode']],
        [$order['billing_state'], null, $order['shipping_state']],
        [$order['phone'], null, null],
        [$order['email'], null, null]
      ];

      for ($i=$address_startingRow; $i<=($address_startingRow+6); $i++) { 
        $sheet->mergeCells('B'.$i.':C'.$i);
      }

      $sheet->getColumnDimension('B')->setWidth(45);
      $sheet->getColumnDimension('C')->setWidth(10);
      $sheet->getColumnDimension('D')->setWidth(55);

      $sheet->mergeCells('B1:D1');
      $sheet->mergeCells('B2:D2');
      $sheet->mergeCells('B3:D3');
      $sheet->mergeCells('B4:D4');
      $sheet->mergeCells('B'.($address_startingRow-1).':D'.($address_startingRow-1)); // Merging cells of a row between table 'payment_calculations' and table 'address_details'

      $tab1_lastRow = $rowNumber + count($order['data'][1])-2; // Last row of data
      $lastColumn = 'D'; // Last column to apply borders
      // Set borders for all cells in the range
      $tab1_product_borderRange = "B5:{$lastColumn}{$tab1_lastRow}";
      $sheet->getStyle($tab1_product_borderRange)
        ->getBorders()
        ->getAllBorders()
        ->setBorderStyle(Border::BORDER_THIN);

      $tab2_startingRow = $tab1_lastRow+1;
      $tab2_lastRow = $tab2_startingRow+3;
      $paymemt_calculations_borderRange = "B{$tab2_startingRow}:{$lastColumn}{$tab2_lastRow}";
      $sheet->getStyle($paymemt_calculations_borderRange)
        ->getBorders()
        ->getAllBorders()
        ->setBorderStyle(Border::BORDER_THIN);

      $tab3_startingRow = $tab2_lastRow+3;
      $address_details_borderRange = "B".$tab3_startingRow.":".$lastColumn.($tab3_startingRow+count($address_details)-2);
      $sheet->getStyle($address_details_borderRange)
        ->getBorders()
        ->getOutline()
        ->setBorderStyle(Border::BORDER_THIN);

      $sheet->getStyle("C".$tab3_startingRow.":C".($tab3_startingRow+count($address_details)-2))
        ->getBorders()
        ->getRight()
        ->setBorderStyle(Border::BORDER_THIN);

      // Aligning all data horizontally left
      $sheet->getStyle("B1:D".($tab3_startingRow+5))
        ->getAlignment()
        ->setHorizontal(Alignment::HORIZONTAL_LEFT)
        ->setVertical(Alignment::VERTICAL_CENTER);

      $sheet->setCellValue("B1", "New Order: #".$order['id']);
      $sheet->setCellValue("B2", "You've received the following order from ". $order['customer_name']);
      $sheet->setCellValue("B3", "Purchase Date: ". $order['purchased_at']);
      $sheet->setCellValue("B4", "[Order: #".$order['id']."] Status: ".$order['status']);
      $sheet->getStyle('B1')->getFont()->setBold(true)->setSize(16);
      $sheet->getStyle('B2')->getFont()->setBold(false)->setSize(12);
      $sheet->getStyle('B4')->getFont()->setBold(true)->setSize(12);
      $sheet->getStyle('B5:D5')->getFont()->setBold(true)->setSize(12);
      $sheet->getStyle('B'.($address_startingRow).':D'.($address_startingRow))->getFont()->setBold(true)->setSize(12);

      $sheet->fromArray($address_details, NULL, 'B' . $address_startingRow);

      // Add HTTP link
      $order_link = admin_url() . 'admin.php?page=wc-orders&action=edit&id=' . $order['id'];
      $sheet->setCellValue("B5", "View Order");
      $sheet->getCell("B5")->getHyperlink()->setUrl($order_link);
      $sheet->getStyle("B5")->getFont()->getColor()->setARGB(\PhpOffice\PhpSpreadsheet\Style\Color::COLOR_BLUE);
      $sheet->getStyle("B5")->getFont()->setUnderline(true);
    }



    // Save the file locally
    $writer = new Xlsx($spreadsheet);
    $upload_dir = wp_upload_dir();
    $fileName  = $upload_dir['basedir'] . '/halmari-orders-' . (new DateTime())->format('Y-m-d') . '.xlsx';
    // $fileName = 'halmari-orders-'. (new DateTime())->format('Y-m-d') .'.xlsx';
    $writer->save($fileName);


    $to = get_theme_opt('woocommerce-order-summary-email');
   
   $subject = 'Halmaritea Orders Report';
   $headers = ['Content-Type: text/html; charset=UTF-8'];

   if (!empty($orders)) {
      wp_mail($to, $subject, $message, $headers, $fileName);
      unlink($fileName);
   } else {
      wp_mail($to, $subject, $message, $headers);
   }
}

function stateFullForm($state_shortForm, $country) {
  if ( empty( $state_shortForm ) ) return;

  $states = WC()->countries->get_states( $country );
  if ( isset( $states[ $state_shortForm ] ) ) {
      return $states[ $state_shortForm ];
  } else {
      return $state_shortForm;
  }
}


// https://halmaritea.com/wp-admin/admin-ajax.php?action=send_notification_for_last_24_hours
add_action('wp_ajax_send_notification_for_last_24_hours', 'handle_send_notification_for_last_24_hours');
add_action('wp_ajax_nopriv_send_notification_for_last_24_hours', 'handle_send_notification_for_last_24_hours');

function handle_send_notification_for_last_24_hours() {
    get_last_day_orders();

    // Example: Return a value based on the parameter
    $response = [
        'status' => 'success',
    ];

    // Send the JSON response
    wp_send_json($response);
}


// See the stackoverflow discussion
// https://stackoverflow.com/questions/76596691/prevent-place-order-using-woocommerce-checkout-process

add_action('woocommerce_checkout_create_order', 'validate_shipping_address_and_currency', 10, 2);

function validate_shipping_address_and_currency($order, $data) {

     $shipping_country = $data['shipping_country'] ?? '';
     $shipping_postcode = $data['shipping_postcode'] ?? '';
     $currency = get_woocommerce_currency();


     error_log('Shipping Country: ' . $shipping_country);
     error_log('Shipping Code: ' . $shipping_postcode);
     error_log('Shipping currency: ' . $currency);

     if ($shipping_country !== 'IN' && $currency == 'INR') {
        throw new Exception( __("For international orders, please select USD as the currency.") );
     }

}


//------------------- Start: API for country code ----------------------------------// 
// /wp-admin/admin-ajax.php?action=country_code
add_action('wp_ajax_country_code', 'handle_country_code');
add_action('wp_ajax_nopriv_country_code', 'handle_country_code');

function handle_country_code() {
   if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ipArray = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
        $ip = trim($ipArray[0]);
    } else {
        $ip = $_SERVER['REMOTE_ADDR'];
    }

    $ip_address = filter_var($ip, FILTER_VALIDATE_IP) ? $ip : null;

    $location = WC_Geolocation::geolocate_ip($ip_address);

    $response = [
        'ip_address' => $ip_address,
        'country_code' => $location['country'],
    ];

    wp_send_json($response);
}
//----------------------------- End -----------------------------------//

//------------------------------ Displaying total price of an order in email template  ----------------------------------//
add_filter( 'woocommerce_get_formatted_order_total', 'custom_woocommerce_order_total_in_email_template', 10, 2 );
function custom_woocommerce_order_total_in_email_template( $formatted_total, $order ){
  $formatted_total = wc_price( $order->get_total(), array( 'currency' => $order->get_currency() ) );
	return $formatted_total;
}
//------------------------------------------------------- End ----------------------------------------------------------//

add_action('woocommerce_payment_complete', 'send_order_to_external_api');

add_action('woocommerce_checkout_order_processed', 'send_order_to_external_api', 10, 3);

add_action('wp_ajax_order_create', 'handle_order_create');
add_action('wp_ajax_nopriv_order_create', 'handle_order_create');

function send_order_to_external_api($order_id) {
    
    try {
    // Get order details
    $order = wc_get_order($order_id);
    if (!$order) {
        print_r('No order found!');
        die();
    }

    // Prepare the data to send
    $order_data = [
      'order_discount' => $order->get_discount_total(),
      'discount_total' => $order->get_discount_total(),
      'order_total' => $order->get_total(),
      'order_subtotal' => $order->get_subtotal(),
      'order_currency' => $order->get_currency(),
      'payment_method' => $order->get_payment_method(),
      'payment_method_title' => $order->get_payment_method_title(),
      'transaction_id' => $order->get_transaction_id(),
      'shipping_method' => $order->get_shipping_method(),
      'customer_email' => $order->get_billing_email(),
      'billing_first_name' => $order->get_billing_first_name(),
      'billing_last_name' => $order->get_billing_last_name(),
      'billing_email' => $order->get_billing_email(),
      'billing_phone' => $order->get_billing_phone(),
      'billing_address_1' => $order->get_billing_address_1(),
      'billing_address_2' => $order->get_billing_address_2(),
      'billing_postcode' => $order->get_billing_postcode(),
      'billing_city' => $order->get_billing_city(),
      'billing_state' => $order->get_billing_state(),
      'billing_country' => $order->get_billing_country(),
      'shipping_first_name' => $order->get_shipping_first_name(),
      'shipping_last_name' => $order->get_shipping_last_name(),
      'shipping_company' => $order->get_shipping_company(),
      'shipping_phone' => $order->get_shipping_phone(),
      'shipping_address_1' => $order->get_shipping_address_1(),
      'shipping_address_2' => $order->get_shipping_address_2(),
      'shipping_postcode' => $order->get_shipping_postcode(),
      'shipping_city' => $order->get_shipping_city(),
      'shipping_state' => $order->get_shipping_state(),
      'shipping_country' => $order->get_shipping_country(),
      'customer_note' => $order->get_customer_note(),
      'order_notes' => $order->get_customer_note(),
      'order_items' => [],
    ];

    // $order_data = ['items' => []]; // Initialize the array

    foreach ($order->get_items() as $item) {
        $product = $item->get_product(); // Get the product object
    
        $order_data['items'][] = [
            'product_id' => $product ? $product->get_id() : 0, // Ensure product exists
            'name'       => $item->get_name(),
            'quantity'   => $item->get_quantity(),
            'subtotal'   => $item->get_subtotal(),
            'total'      => $item->get_total(),
        ];
    }


      // API endpoint and options
      $api_url = get_theme_opt('woocommerce-webhook-url'); // Replace with your API endpoint
      $api_key = 'your_api_key_here'; // Replace with your API key if required

      // Send data via POST request
      $response = wp_remote_post($api_url, [
          'method'    => 'POST',
          'headers'   => [
              'Content-Type'  => 'application/json',
              // 'Authorization' => 'Bearer ' . $api_key,
          ],
          'body'      => json_encode($order_data),
          // 'timeout'   => 45,
      ]);

      error_log('Order data: ' . json_encode($order_data));
      // Optional: Log response or errors
      if (is_wp_error($response)) {
          error_log('Error sending order to API: ' . $response->get_error_message());
      } else {
          error_log('Order sent successfully. Response: ' . wp_remote_retrieve_body($response));
      }
      
    // return $order_data;
    } catch (Exception $e) {
      error_log('Error order: ' . $e->getMessage());
    }

    
}

// http://halmaritea-wp-local/wp-admin/admin-ajax.php?action=order_create&order_id=1
function handle_order_create($order_id) {
  try {
    if (!$order_id) {
      $order_id = intval($_GET['order_id']);
    }
      
    // Get order details
    $order = wc_get_order($order_id);
    if (!$order) {
        print_r('No order found!');
        die();
    }

    // Prepare the data to send
    $order_data = [
      'order_discount' => $order->get_discount_total(),
      'discount_total' => $order->get_discount_total(),
      'order_total' => $order->get_total(),
      'order_subtotal' => $order->get_subtotal(),
      'order_currency' => $order->get_currency(),
      'payment_method' => $order->get_payment_method(),
      'payment_method_title' => $order->get_payment_method_title(),
      'transaction_id' => $order->get_transaction_id(),
      'shipping_method' => $order->get_shipping_method(),
      'customer_email' => $order->get_billing_email(),
      'billing_first_name' => $order->get_billing_first_name(),
      'billing_last_name' => $order->get_billing_last_name(),
      'billing_email' => $order->get_billing_email(),
      'billing_phone' => $order->get_billing_phone(),
      'billing_address_1' => $order->get_billing_address_1(),
      'billing_address_2' => $order->get_billing_address_2(),
      'billing_postcode' => $order->get_billing_postcode(),
      'billing_city' => $order->get_billing_city(),
      'billing_state' => $order->get_billing_state(),
      'billing_country' => $order->get_billing_country(),
      'shipping_first_name' => $order->get_shipping_first_name(),
      'shipping_last_name' => $order->get_shipping_last_name(),
      'shipping_company' => $order->get_shipping_company(),
      'shipping_phone' => $order->get_shipping_phone(),
      'shipping_address_1' => $order->get_shipping_address_1(),
      'shipping_address_2' => $order->get_shipping_address_2(),
      'shipping_postcode' => $order->get_shipping_postcode(),
      'shipping_city' => $order->get_shipping_city(),
      'shipping_state' => $order->get_shipping_state(),
      'shipping_country' => $order->get_shipping_country(),
      'customer_note' => $order->get_customer_note(),
      'order_notes' => $order->get_customer_note(),
      'order_items' => [],
  ];

    // $order_data = ['items' => []]; // Initialize the array

    foreach ($order->get_items() as $item) {
        $product = $item->get_product(); // Get the product object
    
        $order_data['items'][] = [
            'product_id' => $product ? $product->get_id() : 0, // Ensure product exists
            'name'       => $item->get_name(),
            'quantity'   => $item->get_quantity(),
            'subtotal'   => $item->get_subtotal(),
            'total'      => $item->get_total(),
        ];
    }

    // return $order_data;
  } catch (Exception $e) {
    echo $e->getMessage();
  }
 
}

/**
 * Disable messages about the mobile apps in WooCommerce emails.
 * https://wordpress.org/support/topic/remove-process-your-orders-on-the-go-get-the-app/
 */
function mtp_disable_mobile_messaging( $mailer ) {
  remove_action( 'woocommerce_email_footer', array( $mailer->emails['WC_Email_New_Order'], 'mobile_messaging' ), 9 );
}
add_action( 'woocommerce_email', 'mtp_disable_mobile_messaging' );



//--------------------------------- Start: Stop accepting orders from a specific country  -----------------------------//
// add_action('woocommerce_after_checkout_validation', 'block_specific_country_checkout');

// function block_specific_country_checkout($fields) {
//     $blocked_country = 'RU'; // 2-letter country code (e.g., 'RU' for Russia)

//     if (isset($_POST['billing_country']) && $_POST['billing_country'] === $blocked_country) {
//         wc_add_notice(__('Sorry, we do not accept orders from your country.'), 'error');
//     }
// }