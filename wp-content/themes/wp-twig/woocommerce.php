<?php
use Timber\Timber;
$context = Timber::context();
$context['sidebar'] = Timber::get_widgets( 'shop_sidebar' );

global $product;
$theme_options = get_option('theme_option');


function get_product_thumbnails_array( $product_id ) {

  $product = wc_get_product($product_id);
  $attachment_ids = $product->get_gallery_image_ids();
  $thumbnails = [];
  return $attachment_ids;
}

function get_product_title() {
  ob_start();
  woocommerce_template_single_add_to_cart();
  return ob_get_clean();
}

if ( is_singular( 'product' ) ) {
    remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30 );
    $context['post']    = Timber::get_post();
    $product            = wc_get_product( $context['post']->ID );
    $context['product'] = $product;
    $context['add_to_cart'] = get_product_title();
    

    $prodcutID = $context['post']->ID;

    
    if (!function_exists('prod_variations')) {
      function prod_variations($var_id)
      {
        $var_productMetaInfo=new stdClass;
        $variation = new WC_Product_Variation($var_id);
        $teaBag = get_post_meta($variation->get_id(), '_teabags', true);
        $onlyForCart = get_post_meta($variation->get_id(), '_for_cart_page', true);
        $var_productMetaInfo->id=$variation->get_id();
        $var_productMetaInfo->name=$variation->get_name();
        $var_productMetaInfo->weight = $variation->get_attribute('pa_weight');
        $var_productMetaInfo->regular_price=get_woocommerce_currency_symbol().$variation->get_regular_price();
        $var_productMetaInfo->sale_price=$variation->get_sale_price() ? get_woocommerce_currency_symbol().$variation->get_sale_price() : null;
        $var_productMetaInfo->tea_bag = $teaBag=='yes' ? 'yes' : 'no';
        $var_productMetaInfo->only_For_Cart = $onlyForCart=='yes' ? 'yes' : 'no';

        return $var_productMetaInfo;
      }
    }

    if (!function_exists('productDetails')) {
    function productDetails($id)
    {
      $productMetaInfo=new stdClass;
      $product = wc_get_product( $id );

      if (!empty($product)) {
        if( $product->is_type( 'variable' )){
          $var_ids = $product->get_children();
          
          if (!empty($var_ids)) {
            $prod_variations = array_map("prod_variations", $var_ids);
            
            $prod_variations_categorized=array();
            $teaBag=[];
            $looseTea=[];

            foreach ($prod_variations as $prod_variation) {
              if ($prod_variation->tea_bag=='yes' && $prod_variation->only_For_Cart=='no') {
                array_push($teaBag, $prod_variation);
              }
              elseif($prod_variation->only_For_Cart=='no'){
                array_push($looseTea, $prod_variation);
              }
            }

            $prod_variations_categorized['tea_bag']=$teaBag;
            $prod_variations_categorized['loose_tea']=$looseTea;

            if (!empty($prod_variations)) {
              $productMetaInfo->prod_variations = $prod_variations_categorized;
            }

            $default_variation_price = default_variation_price($product);
            $productMetaInfo->default_price=strval(wc_price($default_variation_price));
            $productMetaInfo->rate_per_cup=get_woocommerce_currency_symbol().$default_variation_price/100;
          }
        }

        $productMetaInfo->id=$product->get_id();
        $productMetaInfo->name=$product->get_name();
        $productMetaInfo->prod_tagline = get_post_meta( $product->get_id(),'_product_options_productTagline', true );
        if($product->get_type()=='simple'){
          $productMetaInfo->regular_price=get_woocommerce_currency_symbol().$product->get_regular_price();
          $productMetaInfo->sale_price=get_woocommerce_currency_symbol().$product->get_sale_price();
        }
        $productMetaInfo->price=get_woocommerce_currency_symbol().$product->get_price();
        $default_attributes = $product->get_default_attributes();
        if ($default_attributes) {
          $productMetaInfo->default_weight=$default_attributes['pa_weight'];
        }
        $productMetaInfo->image_url=wp_get_attachment_image_url($product->get_image_id(), "full");
        $productMetaInfo->image_Id=$product->get_image_id();
        $productMetaInfo->product_url = get_permalink($id);
        $productMetaInfo->product_type = $product->get_type();

        return $productMetaInfo;
      }

      echo nl2br($id. " is an invalid product id \n"); 
      return nl2br($id. " is an invalid product id \n");
    }
  }

  if (!function_exists('default_variation_price')) {
    function default_variation_price($product)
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

            $price=0;
            if($isDefVariation){
              $price = $variation['display_price'];
            }
          }

          return $price;
        }
      }
    }
  }

    $singleProduct = productDetails($prodcutID);

    $currency =  get_woocommerce_currency();
    $shipping_note = '';
    switch ($currency) {
      case 'INR':
        $shipping_note = !empty(get_post_meta(get_the_ID(), 'shipping_INR_text', true))?get_post_meta(get_the_ID(), 'shipping_INR_text', true):(isset($theme_options['shippingInrText'])?$theme_options['shippingInrText']:'No information');
        break;

      default:
         $shipping_note = !empty(get_post_meta(get_the_ID(), 'shipping_USD_text', true))?get_post_meta(get_the_ID(), 'shipping_USD_text', true):(isset($theme_options['shippingUsdText'])?$theme_options['shippingUsdText']:'No information');
        break;
    }

    if (property_exists($singleProduct, 'prod_variations')) {
      $teaBag_variants = $singleProduct->prod_variations['tea_bag'];
      $looseTea_variants = $singleProduct->prod_variations['loose_tea'];

      //------------------------- Rate per pack for tea bag --------------------------//
      if (!empty($teaBag_variants)) {
        $teaBag_variants_weigths=[];
        foreach ($teaBag_variants as $key => $teaBag_variant) {
          $cleanStr = trim(str_replace(' ','',$teaBag_variant->weight)); // removes space between two words: 10 cups -> 10cups
          $weigth_split = preg_split('/(?<=[0-9])(?=[a-z]+)/i', $cleanStr);

          if (strtolower($weigth_split[1])=='pcs') {
            array_push($teaBag_variants_weigths, $weigth_split[0]);
          }
        }

        if (!empty($teaBag_variants_weigths)) {
          $teaBag_lowest_weight_variant=min($teaBag_variants_weigths);
          $teaBag_lowest_weight_variant_price='';

          foreach ($teaBag_variants as $key => $teaBag_variant) {
            $weigth_split = preg_split('/(?<=[0-9])(?=[a-z]+)/i', $teaBag_variant->weight);
            if ($weigth_split[0]==$teaBag_lowest_weight_variant) {
              $teaBag_lowest_weight_variant_price= $teaBag_variant->sale_price!=''?$teaBag_variant->sale_price:$teaBag_variant->regular_price;
            }
          }

          $price_and_unit_split_tbv = explode(get_woocommerce_currency_symbol(), $teaBag_lowest_weight_variant_price);
          $rate_per_pack = get_woocommerce_currency_symbol().$price_and_unit_split_tbv[1]/25;
          update_post_meta($product->get_id(), 'rate_per_pack', $rate_per_pack);
          $context['rate_per_pack']="Price Per Pack: ".$rate_per_pack;
        }
        //------------------------- end --------------------------//
         $context['teaBag_variants']= $teaBag_variants;
      } 
      
      //------------------------- Rate per 100 cups for loose tea --------------------------//
      if(!empty($looseTea_variants)){
        $looseTea_variants_weigths=[];
        foreach ($looseTea_variants as $key => $looseTea_variant) {
          $cleanStr = trim(str_replace(' ','',$looseTea_variant->weight)); // removes space between two words: 250 gm -> 250gm
          $weigth_split = preg_split('/(?<=[0-9])(?=[a-z]+)/i', $cleanStr);
          
          if (strtolower($weigth_split[1])=='gm') {
            array_push($looseTea_variants_weigths, $weigth_split[0]);
          }

          if (strtolower($weigth_split[1])=='kg') {
            array_push($looseTea_variants_weigths, $weigth_split[0]*1000);
          }
        }

        if (!empty($looseTea_variants_weigths)) {
          $looseTea_lowest_weight_variant=min($looseTea_variants_weigths);
          $looseTea_lowest_weight_variant_price='';
          foreach ($looseTea_variants as $key => $looseTea_variant) {
            $weigth_split = preg_split('/(?<=[0-9])(?=[a-z]+)/i', $looseTea_variant->weight);
            if ($weigth_split[0]==$looseTea_lowest_weight_variant) {
              $looseTea_lowest_weight_variant_price= $looseTea_variant->sale_price!=''?$looseTea_variant->sale_price:$looseTea_variant->regular_price;
            }
          }

          $price_and_unit_split_ltv = explode(get_woocommerce_currency_symbol(), $looseTea_lowest_weight_variant_price);

          if ($currency == 'INR') {
            $rate_per_hundred_cups = get_post_meta($product->get_id(), 'hundred_cup_rate_in_INR', true);
          }else{
            $rate_per_hundred_cups = get_post_meta($product->get_id(), 'hundred_cup_rate_in_USD', true);
          }

          if ($rate_per_hundred_cups) {
            $context['rate_per_hundred_cups']='100 Cups/'.get_woocommerce_currency_symbol().$rate_per_hundred_cups;
            $context['rate_per_cup']="Price Per Cup: ".get_woocommerce_currency_symbol().$rate_per_hundred_cups/100;
          }
        }
       
        $context['looseTea_variants']= $looseTea_variants;
        //------------------------- end --------------------------//
      }
      
      $context['tea_bag_text']= get_post_meta(get_the_ID(), 'tea_bag_text', true);
    }
    
    $context['shipping_note']=$shipping_note;
    if (get_post_meta(get_the_ID(), 'offers', true)!='') {
      $context['offers']=get_post_meta(get_the_ID(), 'offers', true);
    } else if ($theme_options['offers']) {
      $context['offers']=$theme_options['offers'];
    } else {
      $context['offers']='No offers';
    }

    $context['product_type']=$product->get_type();

    $context['nutritional_facts']=get_post_meta( get_the_ID(), '_product_tab_nutrition', true );
    $context['product_details']= $singleProduct;
 
    $related_limit               = wc_get_loop_prop( 'columns' );
    $related_ids                 = wc_get_related_products( $context['post']->id, $related_limit );
    $context['related_products'] =  Timber::get_posts( $related_ids );

    if (!function_exists('product_tagline_for_product_details_page_cb')) {
      function product_tagline_for_product_details_page_cb(){
        $prefix_product_options = '_product_options_';
        echo '<p class="product_tagline">'.get_post_meta(get_the_ID(), $prefix_product_options.'productTagline', true).'</p>';
      }

      add_action('woocommerce_single_product_summary', 'product_tagline_for_product_details_page_cb', 5);
    }

    $thumbnails = get_product_thumbnails_array( get_the_ID() );
    $context['thumbnails'] = $thumbnails;

    // START: Get the product variations category image
    $prefix_product_variations_category_image = '_product_variations_category_image_';
    if (!empty(get_post_meta(get_the_ID(), $prefix_product_variations_category_image.'loose_tea', true))) {
      $loose_tea_variations_image = get_post_meta(get_the_ID(), $prefix_product_variations_category_image.'loose_tea', true);
    }else{
      if(isset($theme_options['looseTeaImage']) && !empty($theme_options['looseTeaImage']['url'])){
        $loose_tea_variations_image = $theme_options['looseTeaImage']['url'];
      }else{
        $loose_tea_variations_image = get_stylesheet_directory_uri() . '/static/images/loose-tea.png';
      }
    }

    if (!empty(get_post_meta(get_the_ID(), $prefix_product_variations_category_image.'tea_bag', true))) {
      $tea_bag_variations_image = get_post_meta(get_the_ID(), $prefix_product_variations_category_image.'tea_bag', true);
    }else{
      if(isset($theme_options['teaBagImage']) && !empty($theme_options['teaBagImage']['url'])){
        $tea_bag_variations_image = $theme_options['teaBagImage']['url'];
      }else{
        $tea_bag_variations_image = get_stylesheet_directory_uri() . '/static/images/tea-bag.png';
      }
    }
    
    $context['loose_tea_variations_image'] = $loose_tea_variations_image;
    $context['tea_bag_variations_image'] = $tea_bag_variations_image;
    // END
    
    // Restore the context and loop back to the main query loop.
    wp_reset_postdata();

    Timber::render( 'woocommerce/single-product.twig', $context );
} else {
    $posts = Timber::get_posts();
    $context['products'] = $posts;
    $context['company_information'] = str_replace('{{current_year}}', date('Y'), get_theme_opt('company_information'));
    $context['banner_1'] = get_theme_opt('banner_1');
    $context['banner_2'] = get_theme_opt('banner_2');
    $context['banner_3'] = get_theme_opt('banner_3');

    if ( is_product_category() ) {
        $queried_object = get_queried_object();
        $term_id = $queried_object->term_id;
        $context['category'] = get_term( $term_id, 'product_cat' );
        $context['title'] = single_term_title( '', false );
    }

    $args = array(
      'post_type' => array( 'testimonial' ),
      'posts_per_page' => 9,
    );
    $context['testimonial'] = Timber::get_posts($args);

    Timber::render( 'woocommerce/archive-product.twig', $context );
}

