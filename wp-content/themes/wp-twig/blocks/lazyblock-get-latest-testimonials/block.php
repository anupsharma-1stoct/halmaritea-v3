<?php
use Timber\Timber;
  $context = Timber::context();
  $context['attributes'] = $attributes;

  $args = array(
    'post_type' => array( 'testimonial' ),
    'posts_per_page' => 9,
  );
  $context['testimonial'] = Timber::get_posts( $args );


  Timber::render( array( 'block.twig' ), $context );
?>
