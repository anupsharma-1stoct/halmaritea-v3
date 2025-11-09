<?php
   use Timber\Timber;

  $context = Timber::context();
  $context['attributes'] = $attributes;

  $args = array(
    'post_type' => array( 'post' ),
    'posts_per_page' => 6,
    'orderby' => 'date',
    'order' => 'DESC',
  );
  $context['posts'] = Timber::get_posts( $args );

  Timber::render( array( 'block.twig' ), $context );
?>
