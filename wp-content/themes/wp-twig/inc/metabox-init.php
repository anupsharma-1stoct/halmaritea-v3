<?php

add_action( 'cmb2_admin_init', 'wp_twig_page_metabox' );

/**
 * Define the metabox and field configurations.
 */
function wp_twig_page_metabox() {

	/**
	 * Initiate the metabox
	 */
	$page_meta = new_cmb2_box( array(
		'id'            => 'page_metabox',
		'title'         => __( 'Page Options', 'wp_twig' ),
		'object_types'  => array( 'page', 'post' ), // Post type
		'context'       => 'normal',
		'priority'      => 'high',
		'show_names'    => true, // Show field names on the left
		'closed'     => false, // Keep the metabox closed by default
	) );


	$page_meta->add_field( array(
		'name'             => 'Display Sidebar',
		'id'               => 'page_meta_display_sidebar',
		'type'             => 'select',
		'show_option_none' => true,
		'default'          => 'no',
		'options'          => array(
			'yes' => __( 'Yes', 'wp_twig' ),
			'no'   => __( 'No', 'wp_twig' ),
		),
	) );

	$page_meta->add_field( array(
		'name'             => 'Hide Page title',
		'id'               => 'page_meta_hide_page_title',
		'type'             => 'checkbox',
	) );

  // Todo: Animation Lib works paused
  // Animation lib not ready yet
  
  // $page_meta->add_field( array(
	// 	'name'             => 'Add Animation Support',
	// 	'id'               => 'animation_support',
	// 	'type'             => 'checkbox',
	// ) );

	$page_meta->add_field( array(
		'name'             => 'Choose sidebar',
		'id'               => 'page_meta_sidebar',
		'type'             => 'select',
		'show_option_none' => true,
		'default'          => 'blog_sidebar',
		'options'          => array(
			'blog_sidebar' => __( 'Blog Sidebar', 'wp_twig' ),
			'page_sidebar'   => __( 'Page Sidebar', 'wp_twig' ),
			'shop_sidebar'   => __( 'Shop Sidebar', 'wp_twig' ),
		),
	) );

	$page_meta->add_field( array(
		'name'             => 'Page wrapper class',
		'id'               => 'page_meta_wrapper_class',
		'type'             => 'text',
		'default'          => ' ',
	) );

	$page_meta_assets = new_cmb2_box( array(
		'id'            => 'page_assets',
		'title'         => __( 'Page Styles and Scripts', 'wp_twig' ),
		'object_types'  => array( 'page', 'post' ), // Post type
		'context'       => 'normal',
		'priority'      => 'high',
		'show_names'    => true, // Show field names on the left
		'closed'     => false, // Keep the metabox closed by default
	) );

	$page_meta_assets->add_field( array(
		'name'             => 'Page Specific stylesheet',
		'id'               => 'page_meta_stylesheets',
		'description' => 'Example: /css/main.css',
		'type'             => 'text',
		'show_option_none' => true,
		'repeatable' => true,
		'default'          => '',
	) );
	$page_meta_assets->add_field( array(
		'name'             => 'Page specific scripts',
		'id'               => 'page_meta_scripts',
		'type'             => 'text',
		'show_option_none' => true,
		'repeatable' => true,
		'default'          => '',
	) );


  $page_meta_assets->add_field( array(
		'name'             => 'Page specific class',
		'id'               => 'page_meta_class',
		'type'             => 'text',
		'show_option_none' => true,
		'default'          => '',
	) );

}

add_action( 'cmb2_admin_init', 'wp_twig_post_metabox' );

/**
 * Define the metabox and field configurations.
 */
function wp_twig_post_metabox() {

	/**
	 * Initiate the metabox
	 */
	$page_meta = new_cmb2_box( array(
		'id'            => 'post_metabox',
		'title'         => __( 'Post Options', 'wp_twig' ),
		'object_types'  => array( 'post', ), // Post type
		'context'       => 'normal',
		'priority'      => 'high',
		'show_names'    => true, // Show field names on the left
		'closed'     => false, // Keep the metabox closed by default
	) );


	$page_meta->add_field( array(
		'name'             => 'Display Sidebar',
		'id'               => 'page_meta_display_sidebar',
		'type'             => 'text',
		'show_option_none' => true,
		'default'          => '0',
	) );

}


add_action('cmb2_admin_init', 'harlmari_product_metabox');

function harlmari_product_metabox()
{
    // Prodcut Meta Box
    $prefix_product_options = '_product_options_';

    $product_meta = new_cmb2_box(array(
      'id'            => 'product_option',
      'title'         => __('Product Options', 'halmaritea'),
      'object_types'  => array( 'product' ), // Post type
      'context'       => 'normal',
      'priority'      => 'high',
      'show_names'    => true,
    ));

    $product_meta->add_field(array(
      'name'       => __('Product Tagline', 'halmaritea'),
      'id'         => $prefix_product_options . 'productTagline',
      'desc'       => __('Data will show in product data', 'halmaritea'),
      'type'       => 'textarea',
    ));


   $prefix_product_tab = '_product_tab_';
   $product_tab_metabox = new_cmb2_box(array(
      'id'            => 'product_tab_option',
      'title'         => __('Product Tab Informations', 'halmaritea'),
      'object_types'  => array( 'product' ), // Post type
      'context'       => 'normal',
      'priority'      => 'high',
      'show_names'    => true,
  ));

  $product_tab_metabox->add_field( array(
          'name'    => 'Nutrition Facts',
          'id'      => $prefix_product_tab . 'nutrition',
          'type'    => 'wysiwyg',
          'options' => array( 'textarea_rows' => 4, ),
  ) );

  $prefix_product_variations_category_image = '_product_variations_category_image_';
  $product_variations_category_image_metabox = new_cmb2_box(array(
     'id'            => 'product_variations_category_image_option',
     'title'         => __('Product variations category image options', 'halmaritea'),
     'object_types'  => array( 'product' ), // Post type
     'context'       => 'normal',
     'priority'      => 'high',
     'show_names'    => true,
 ));

 $product_variations_category_image_metabox->add_field( array(
      'name'    => 'Loose Tea',
      'id'      => $prefix_product_variations_category_image . 'loose_tea',
      'type'    => 'file',
      'desc'    => __('Upload an image...', 'halmaritea'),
      'options' => array(
          'url' => false, // Hide the text input for the URL
      ),
      'preview_size' => array(100, 100), // Image preview size
 )); 

 $product_variations_category_image_metabox->add_field( array(
    'name'    => 'Tea bag',
    'id'      => $prefix_product_variations_category_image . 'tea_bag',
    'type'    => 'file',
    'desc'    => __('Upload an image...', 'halmaritea'),
    'options' => array(
        'url' => false, // Hide the text input for the URL
    ),
    'preview_size' => array(100, 100), // Image preview size
)); 


   $product_tea_bag_metabox = new_cmb2_box(array(
      'id'            => 'product_tea_bag_option',
      'title'         => __('Product Tea bag options', 'halmaritea'),
      'object_types'  => array( 'product' ), // Post type
      'context'       => 'normal',
      'priority'      => 'low',
      'show_names'    => true,
  ));

  $product_tea_bag_metabox->add_field( array(
          'name'    => 'Tea Bag text',
          'id'      => 'tea_bag_text',
          'type'    => 'text',
          'desc'       => __('Data will show in the "Tae Bag" category', 'halmaritea'),
  ) );


   $product_shipping_and_offers_metabox = new_cmb2_box(array(
      'id'            => 'product_shipping_and_offers',
      'title'         => __('Product shipping and offers', 'halmaritea'),
      'object_types'  => array( 'product' ), // Post type
      'context'       => 'normal',
      'priority'      => 'low',
      'show_names'    => true,
  ));

  $product_shipping_and_offers_metabox->add_field( array(
          'name'    => 'Shipping text for USD ($)',
          'id'      => 'shipping_USD_text',
          'type'    => 'text',
          'options' => array( 'textarea_rows' => 4, ),
  ) );

  $product_shipping_and_offers_metabox->add_field( array(
          'name'    => 'Shipping text for INR (₹)',
          'id'      => 'shipping_INR_text',
          'type'    => 'text',
          'options' => array( 'textarea_rows' => 4, ),
  ) );

  $product_shipping_and_offers_metabox->add_field( array(
          'name'    => 'Offers',
          'id'      => 'offers',
          'type'    => 'wysiwyg',
          'options' => array( 'textarea_rows' => 4, ),
  ) );

  $product_shipping_and_offers_metabox->add_field( array(
    'name'    => 'Disable Offers',
    'id'      => 'disable_offers',
    'type'     => 'checkbox',
  ));

  $product_rate_per_hundred_cup_metabox = new_cmb2_box(array(
      'id'            => 'product_rate_per_hundred_cup',
      'title'         => __('Product rate per hundred cups', 'halmaritea'),
      'object_types'  => array( 'product' ), // Post type
      'context'       => 'normal',
      'priority'      => 'low',
      'show_names'    => true,
  ));

  $product_rate_per_hundred_cup_metabox->add_field( array(
          'name'    => '($) 100 cups /',
          'desc' => 'Value in $ currency',
          'id'      => 'hundred_cup_rate_in_USD',
          'type'    => 'text',
          'default' =>'',
          'options' => array( 'textarea_rows' => 4, ),
  ) );

  $product_rate_per_hundred_cup_metabox->add_field( array(
          'name'    => '(₹) 100 cups /',
          'desc' => 'Value in ₹ currency',
          'id'      => 'hundred_cup_rate_in_INR',
          'type'    => 'text',
          'default' =>'',
          'options' => array( 'textarea_rows' => 4, ),
  ) );
}