<?php
use Timber\Timber;
$context = Timber::context();
$theme_options = get_option('theme_option');
$currency = get_woocommerce_currency();
$shipping_note = ''; // Default message

if (isset($theme_options)) {
    switch ($currency) {
        case 'INR':
            $shipping_note = !empty($theme_options['shippingInrText']) ? $theme_options['shippingInrText'] : $shipping_note;
            break;
        default:
            $shipping_note = !empty($theme_options['shippingUsdText']) ? $theme_options['shippingUsdText'] : $shipping_note;
            break;
    }
}

$context['attributes'] = $attributes;
$context['shipping_note'] = $shipping_note;
Timber::render('block.twig', $context);
?>
