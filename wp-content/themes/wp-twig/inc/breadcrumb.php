<?php
function get_breadcrumbs_as_json() {
    $breadcrumbs = array();
    
    // Home link
    $breadcrumbs[] = array(
        'title' => 'Home',
        'url' => home_url('/')
    );

    if (is_home() || is_front_page()) {
        // Home or Blog page
    } else {

        if (is_singular( 'product' )) {
          $breadcrumbs[] = array(
              'title' => "Tea",
              'url' => get_permalink(wc_get_page_id('shop'))
          );
            $breadcrumbs[] = array(
                'title' => get_the_title(),
                'url' => get_permalink()
            );
        }  else if (is_single()) {
            $categories = get_the_category();
            if ($categories) {
                $category = $categories[0];
                $breadcrumbs[] = array(
                    'title' => $category->name,
                    'url' => get_category_link($category->term_id)
                );
            }
            $breadcrumbs[] = array(
                'title' => get_the_title(),
                'url' => get_permalink()
            );
        }
        // Breadcrumb for a category archive
        else if (is_category()) {
            $category = get_category(get_query_var('cat'));
            if ($category->parent != 0) {
                $parent_category = get_category($category->parent);
                $breadcrumbs[] = array(
                    'title' => $parent_category->name,
                    'url' => get_category_link($parent_category->term_id)
                );
            }
            $breadcrumbs[] = array(
                'title' => single_cat_title('', false),
                'url' => get_category_link($category->term_id)
            );
        }
        // Breadcrumb for a page
        else if (is_page()) {
            global $post;
            if ($post->post_parent) {
                $parent_id  = $post->post_parent;
                $parents = array();
                while ($parent_id) {
                    $page = get_page($parent_id);
                    $parents[] = array(
                        'title' => get_the_title($page->ID),
                        'url' => get_permalink($page->ID)
                    );
                    $parent_id = $page->post_parent;
                }
                $parents = array_reverse($parents);
                $breadcrumbs = array_merge($breadcrumbs, $parents);
            }
            $breadcrumbs[] = array(
                'title' => get_the_title(),
                'url' => get_permalink()
            );
        }
        // Breadcrumb for a tag archive
        elseif (is_tag()) {
            $breadcrumbs[] = array(
                'title' => single_tag_title('', false),
                'url' => get_tag_link(get_query_var('tag_id'))
            );
        }
        // Breadcrumb for a search results page
        elseif (is_search()) {
            $breadcrumbs[] = array(
                'title' => 'Search results for: ' . get_search_query(),
                'url' => home_url('/') . '?s=' . get_search_query()
            );
        }
        // Breadcrumb for a 404 page
        elseif (is_404()) {
            $breadcrumbs[] = array(
                'title' => '404 - Page not found',
                'url' => ''
            );
        }
    }

    return json_encode($breadcrumbs);
}