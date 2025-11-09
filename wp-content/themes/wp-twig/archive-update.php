<?php
use Timber\Timber;
$context = Timber::context();

$project_args = array(
	'post_type' => array( 'update' ),
  'paged' => get_query_var('paged') ? get_query_var('paged') : 1,
);
$context['posts'] = Timber::get_posts($project_args);

Timber::render( array( 'archive-update.twig', 'index.twig' ), $context );
