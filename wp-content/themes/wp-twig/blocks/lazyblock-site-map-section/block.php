<?php
use Timber\Timber;

  $context = Timber::context();
  $context['attributes'] = $attributes;
  $project_args = array(
    'post_type' => array( 'product' )
  );
  $context['products'] = Timber::get_posts($project_args);

  Timber::render( array( 'block.twig' ), $context );
?>
