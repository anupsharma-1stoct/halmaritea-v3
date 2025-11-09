<?php
/**
 * The Template for displaying all single posts
 *
 * Methods for TimberHelper can be found in the /lib sub-directory
 *
 * @package  WordPress
 * @subpackage  Timber
 * @since    Timber 0.1
 */
use Timber\Timber;
$context         = Timber::context();
$timber_post     = Timber::get_post();
$context['post'] = $timber_post;
$context['site_wrapper_class'] = "";


$context = getScriptsAndStyles($timber_post, $context);

if ( post_password_required( $timber_post->ID ) ) {
	Timber::render( 'single-password.twig', $context );
}else {
    $categories = get_the_terms( $timber_post->ID, 'category' );
    if ( !empty($categories) || is_wp_error( $categories ) ) {
      foreach ( $categories as $category ) {
        $category_ids[] = $category->term_id;
      }
    }

    $tags = get_the_terms( $timber_post->ID, 'post_tag' );
    if ( !empty($tags) || is_wp_error( $tags ) ) {
      foreach ( $tags as $tag ) {
        $tag_ids[] = $tag->term_id;
      }
    }

    $related_args = array(
      'post_type'      => array(
          'post',
      ),
      'post_status'    => 'publish',
      'posts_per_page' => 6, // Get all posts
      'post__not_in'   => array( get_the_ID() ), // Hide current post in list of related content
      'tax_query'      => array(
          'relation' => 'OR', // Make sure to mach both category and term
          array(
              'taxonomy' => 'category',
              'field'    => 'term_id',
              'terms'    => !empty($category_ids)?$category_ids:'',
          ),
          array(
              'taxonomy' => 'post_tag',
              'field'    => 'term_id',
              'terms'    => !empty($tag_ids)?$tag_ids:'',
          ),
      ),
  );

// $related_posts = new WP_Query( $related_args );
  $related_posts_details = get_posts( $related_args );

  if (!function_exists('related_posts_req_data')) {
    function related_posts_req_data($rel_post){
      $post_data=new stdClass;
      $post_data->title = $rel_post->post_title;
      $post_data->image = get_the_post_thumbnail_url( $rel_post->ID );
      $post_data->image_id = get_post_thumbnail_id($rel_post->ID);
      $post_data->link = get_permalink( $rel_post->ID );

      return $post_data;
    }

    $related_posts_req_data = array_map('related_posts_req_data', $related_posts_details);
  }

  // echo "<pre>";
  // print_r($related_posts_req_data);
  // echo "</pre>";

  $context['related_posts']=$related_posts_req_data;

// The Loop.
// if ( $related_all->have_posts() ) {
// 	echo '<ul>';
// 	while ( $related_all->have_posts() ) {
// 		$related_all->the_post();
// 		echo '<li>' . esc_html( get_the_title() ) . '</li>';
// 	}
// 	echo '</ul>';
// } else {
// 	esc_html_e( 'Sorry, no posts matched your criteria.' );
// }
// // Restore original Post Data.
// wp_reset_postdata();

	Timber::render( array( 'single-' . $timber_post->ID . '.twig', 'single-' . $timber_post->post_type . '.twig', 'single-' . $timber_post->slug . '.twig', 'single.twig' ), $context );
}