<?php
use Timber\Timber;

$context = Timber::context();
$context['attributes'] = $attributes;

if (!empty($context['attributes']['product_list'])) {

  $prodcutIDs = explode(',',$context['attributes']['product_list']);

  $valid=true;
  foreach($prodcutIDs as $id) {
    if (!ctype_digit((trim($id," ")))) {
      $valid = false;
      echo nl2br("Error: Product id '".$id."' involves illegal character\n"); 
      break;
    }
  }

  if ($valid) {
    $allProducts = array_map("sliderProductDetails", $prodcutIDs);

    foreach ($allProducts as $key => $product) {
      $hundredCups_INR = get_post_meta($product->id, 'hundred_cup_rate_in_INR', true);
      $hundredCups_USD = get_post_meta($product->id, 'hundred_cup_rate_in_USD', true);

      if (!empty($hundredCups_INR)) {
        $product->rate_per_hundredCups_INR = '₹'.$hundredCups_INR ;
      }else{
        $product->rate_per_hundredCups_INR = '' ;
      }

      if (!empty($hundredCups_USD)) {
        $product->rate_per_hundredCups_USD = '$'.$hundredCups_USD;
      }else{
        $product->rate_per_hundredCups_USD = '';
      }

      if (!empty($product->prod_variations)) {
        foreach ($product->prod_variations as $key2 => $prod_variations) {
          if ($prod_variations->weight=="100pcs") {
            $product->hundredCups = $prod_variations->weight;
            $product->rate_per_hundredCups = $prod_variations->regular_price;
          }
        }
      }else{
        $product->default_price = get_woocommerce_currency_symbol().$product->price;
      }
    }

    $context['products'] = $allProducts;
  }
}

Timber::render( array( 'block.twig' ), $context );

?>
