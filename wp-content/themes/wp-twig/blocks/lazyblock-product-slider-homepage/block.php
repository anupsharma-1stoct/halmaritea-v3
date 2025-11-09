<?php
use Timber\Timber;

$context = Timber::context();
$context['attributes'] = $attributes;
$currency =  get_woocommerce_currency();
$currency_symbol = get_woocommerce_currency_symbol();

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
    $allSliderProducts = array_map("sliderProductDetails", $prodcutIDs);

    foreach ($allSliderProducts as $key => $product) {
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
            $product->rate_per_hundredCups_INR ='₹'.$hundredCups_INR ;
            $product->rate_per_cup_INR ='₹'.$hundredCups_INR / 100;
          }else{
            $product->rate_per_hundredCups_INR = '' ;
            $product->rate_per_cup_INR = '';
          }

          if (!empty($hundredCups_USD)) {
            $product->rate_per_hundredCups_USD = '$'.$hundredCups_USD;
            $product->rate_per_cup_USD = '$'.$hundredCups_USD / 100;
          }else{
            $product->rate_per_hundredCups_USD = '';
            $product->rate_per_cup_USD = '';
          }
        }
      }
    }

    $context['products'] = $allSliderProducts;
    $context['current_currency'] = $currency_symbol;
  }
}

Timber::render( array( 'block.twig' ), $context );

?>
