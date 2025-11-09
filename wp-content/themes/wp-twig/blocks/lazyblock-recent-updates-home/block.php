<?php
use Timber\Timber;

  $context = Timber::context();
  $context['attributes'] = $attributes;

  $args = array(
    'post_type' => array( 'update' ),
    'posts_per_page' => 2,
  );
  $context['posts'] = Timber::get_posts($args);

  // print_r($context['posts']);

  Timber::render( array( 'block.twig' ), $context );
?>
