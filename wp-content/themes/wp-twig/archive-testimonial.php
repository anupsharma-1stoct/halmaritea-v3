<?php
use Timber\Timber;
$context = Timber::context();

$project_args = array(
	'post_type' => array( 'testimonial' )
);
$context['posts'] = Timber::get_posts($project_args);

Timber::render( array( 'archive-testimonial.twig', 'index.twig' ), $context );
