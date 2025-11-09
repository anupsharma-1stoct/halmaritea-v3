<?php
// Webp 
use WebPConvert\WebPConvert;

function disable_lazy_block_wrapper()
{
  return false;
}

add_filter('lazyblock/row/allow_wrapper', 'disable_lazy_block_wrapper', 10, 3);
add_filter('lazyblock/column/allow_wrapper', 'disable_lazy_block_wrapper', 10, 3);
add_filter('lazyblock/image/allow_wrapper', 'disable_lazy_block_wrapper', 10, 3);
add_filter('lazyblock/button/allow_wrapper', 'disable_lazy_block_wrapper', 10, 3);
add_filter('lazyblock/animation/allow_wrapper', 'disable_lazy_block_wrapper', 10, 3);

function getWebpURL($id)
{
  $file = get_post_meta($id, '_wp_attached_file', true);
  $file = $file . '.webp';

  // If the file is relative, prepend upload dir.
  if ($file && 0 !== strpos($file, '/') && !preg_match('|^.:\\\|', $file)) {
    $uploads = wp_get_upload_dir();

    if (false === $uploads['error']) {
      $file = $uploads['baseurl'] . "/$file";
    }
  }

  return $file;
}

function wp_twig_image($options)
{
  // echo '<pre>';
  // print_r($options);
  // echo '</pre>';

  $options = array(
    'id' => isset($options['id']) ? $options['id'] : null,
    'width' => isset($options['width']) ? $options['width'] : 10,
    'height' => isset($options['height']) ? $options['height'] : 10,
    'lazy_class' => isset($options['lazy_class']) ? $options['lazy_class'] : 'image-lazy',
    'lazy' => isset($options['lazy']) ? $options['lazy'] : true,
    'disable_small_image' => isset($options['disable_small_image']) ? $options['disable_small_image'] : 0,
    'webp' => isset($options['webp']) ? $options['webp'] : true,
    'class' => isset($options['class']) ? $options['class'] : null, 
  );

  $image = wp_get_attachment_image_src($options['id'], 'full');

  if (!file_exists(get_attached_file($options['id']))) {
    return 'No Image';
  }

  $image_small = aq_resize($image[0], 10);
  $image_alt = get_post_meta($options['id'], '_wp_attachment_image_alt', TRUE);

  $width = $image[1] > 1 ? $image[1] : $options['width'];
  $height = $image[1] > 1 ? $image[2] : $options['height'];

  $lazy_attribute = '" data-src="' . esc_url($image[0]);

  if ($options['lazy'] == 0) {
    $lazy_attribute = '" src="' . esc_url($image[0]);
  }

  $src = '';
  if ($options['lazy'] && $options['disable_small_image'] == 0) {
    $src = '" src="' . $image_small . '"';
  }

  $image_url = $src;

  if (!file_exists(get_attached_file($options['id']))) {
    $lazy_attribute = '" src="' . esc_url(get_template_directory_uri() . '/static/images/no-image.png');
  }

  $img =  '<img class="' . $options['lazy_class'] . $lazy_attribute . '"' .  $image_url . ' width="' . $width . '" height="' . $height . '" alt="' . $image_alt . '">';


  if ($options['webp'] && file_exists(get_attached_file($options['id']))) {

//  echo '<pre>';
//  print_r($options);
//  echo '</pre>';


    $source = get_attached_file($options['id']);
    $destination = $source . '.webp';
    $img_options = [
      'converters' => [
        'cwebp', 'vips', 'imagick', 'gmagick', 'imagemagick', 'graphicsmagick', 'wpc', 'ewww', 'gd'
      ],
      'png' => [
        'encoding' => 'auto', 
        'near-lossless' => get_theme_opt('image_png_max_quality') + 0,
        'quality' => get_theme_opt('image_png_max_quality') + 0,
        'sharp-yuv' => true,
      ],
      'jpeg' => [
        'encoding' => 'auto',
        'quality' => 'auto',
        'max-quality' => get_theme_opt('image_jpeg_max_quality') + 0,
        'default-quality' => get_theme_opt('image_jpeg_default_quality') + 0, 
        'sharp-yuv' => true,
      ]
    ];
    
    $webpImage = '';
    if (file_exists($destination) && pathinfo($source, PATHINFO_EXTENSION) !== 'webp') {
      $webpImage = '<source  data-srcset="' . getWebpURL($options['id']) . '">';
    }

    if ($options['lazy'] && pathinfo($source, PATHINFO_EXTENSION) !== 'webp') {
      $webpImage = '<source  data-srcset="' . getWebpURL($options['id']) . '">';
    } else if (!$options['lazy'] && pathinfo($source, PATHINFO_EXTENSION) !== 'webp') {
      $webpImage = '<source  srcset="' . getWebpURL($options['id']) . '">';
    } else if (!file_exists($destination) && file_exists($source) && pathinfo($source, PATHINFO_EXTENSION) !== 'webp') {
      WebPConvert::convert($source, $destination, $img_options);
    }


    if (file_exists($destination)) {
      echo '
      <picture>
        '. $webpImage .'' . $img . '
      </picture>';
    } else {
      echo $img;
    }
   
  } else {
    echo $img;
  }
}


function wp_twig_image_shortcode($atts) {
  $atts = shortcode_atts($atts, 'wp_twig_image');

  return wp_twig_image($atts);
}
function register_wp_twig_image_shortcode() {
  add_shortcode('wp_twig_image', 'wp_twig_image_shortcode');
}

add_action('init', 'register_wp_twig_image_shortcode');

function render_wp_twig_image_shortcode($atts) {
  return do_shortcode('[wp_twig_image ' . http_build_query($atts, '', ' ') . ']');
}




function jsonDecode($obj)
{
  echo json_encode($obj);
}


/**
 * Summary of wp_twig_block_category
 * @param mixed $categories
 * @param mixed $post
 * @return mixed
 */
function wp_twig_block_category($categories, $post)
{
  return array_merge(
    $categories,
    array(
      array(
        'slug' => 'wp_twig_blocks',
        'title' => __('Wp Twig Blocks', 'wp_twig_blocks'),
      ),
    )
  );
}


add_action('timber/twig', function($twig) {
  $twig->addFunction(new \Twig\TwigFunction('wp_twig_image', 'render_wp_twig_image_shortcode'));
  $twig->addFunction(new \Twig\TwigFunction('jsonDecode', 'jsonDecode'));
  return $twig;
});