<?php 

// Custom Post Types
function booklist_post_types() {
  register_post_type('book', array(
    'supports' => array('title', 'thumbnail'),
    'rewrite' => array('slug' => 'books'),
    'has_archive' => true,
    'public' => true,
    'show_in_rest' => true,
    'labels' => array(
      'name' => 'Books',
      'add_new_item' => 'Add New Book',
      'edit_item' => 'Edit Book',
      'all_items' => 'All Books',
      'singular_name' => 'Book',
    ),
    'menu_icon' => 'dashicons-book'
  ));
}

add_action('init', 'booklist_post_types', 0);

// Taxonomies
function booklist_taxonomies() {
  // Author Taxonomy
  register_taxonomy('author', array('book'), array(
    'public' => true,
    'hierarchical' => false,
    'show_in_rest' => true,
    'show_ui' => true,
    'show_admin_column' => true,
    'query_var' => true,
    'rewrite' => array('slug' => 'authors'),
    'labels' => array(
      'name' => 'Authors',
      'singular_name' => 'Author',
      'all_items' => 'Authors',
      'edit_item' => 'Edit Author',
      'add_new_item' => 'Add New Author'
    )
  ));
    
  // Series Taxonomy
  register_taxonomy('series', array('book'), array(
    'public' => true,
    'hierarchical' => false,
    'show_in_rest' => true,
    'show_ui' => true,
    'show_admin_column' => true,
    'query_var' => true,
    'rewrite' => array('slug' => 'series'),
    'labels' => array(
      'name' => 'Series',
      'singular_name' => 'Series',
      'all_items' => 'Series',
      'edit_item' => 'Edit Series',
      'add_new_item' => 'Add New Series'
    )
  ));

  // Genre Taxonomy
  register_taxonomy('genre', array('book'), array(
    'public' => true,
    'hierarchical' => false,
    'show_in_rest' => true,
    'show_ui' => true,
    'show_admin_column' => true,
    'query_var' => true,
    'rewrite' => array('slug' => 'genres'),
    'labels' => array(
      'name' => 'Genres',
      'singular_name' => 'Genre',
      'all_items' => 'Genres',
      'edit_item' => 'Edit Genre',
      'add_new_item' => 'Add New Genre'
    )
  ));

  // Trope Taxonomy
  register_taxonomy('trope', array('book'), array(
    'public' => true,
    'hierarchical' => false,
    'show_in_rest' => true,
    'show_ui' => true,
    'show_admin_column' => true,
    'query_var' => true,
    'rewrite' => array('slug' => 'tropes'),
    'labels' => array(
      'name' => 'Tropes',
      'singular_name' => 'Trope',
      'all_items' => 'Tropes',
      'edit_item' => 'Edit Trope',
      'add_new_item' => 'Add New Trope'
    )
  ));

  // Creature Taxonomy
  register_taxonomy('creature', array('book'), array(
    'public' => true,
    'hierarchical' => false,
    'show_in_rest' => true,
    'show_ui' => true,
    'show_admin_column' => true,
    'query_var' => true,
    'rewrite' => array('slug' => 'creatures'),
    'labels' => array(
      'name' => 'Creatures',
      'singular_name' => 'Creature',
      'all_items' => 'Creatures',
      'edit_item' => 'Edit Creature',
      'add_new_item' => 'Add New Creature'
    )
  ));

    // Booktag Taxonomy
  register_taxonomy('booktag', array('book'), array(
    'public' => true,
    'hierarchical' => false,
    'show_in_rest' => true,
    'show_ui' => true,
    'show_admin_column' => true,
    'query_var' => true,
    'rewrite' => array('slug' => 'booktags'),
    'labels' => array(
      'name' => 'Booktags',
      'singular_name' => 'Booktag',
      'all_items' => 'Booktags',
      'edit_item' => 'Edit Booktag',
      'add_new_item' => 'Add New Booktag'
    )
  ));
}

add_action('init', 'booklist_taxonomies', 0);

// // Debug function to check taxonomy assignments
// function debug_book_taxonomy_assignments($post_id) {
//   if (get_post_type($post_id) !== 'book') return;
  
//   error_log("=== Book Post ID: $post_id ===");
  
//   // Check native WordPress taxonomy terms
//   $taxonomies = array('author', 'series', 'genre', 'trope', 'creature');
//   foreach ($taxonomies as $taxonomy) {
//     $terms = wp_get_post_terms($post_id, $taxonomy);
//     error_log("Native $taxonomy terms: " . print_r($terms, true));
//   }
  
//   // Check ACF field values
//   $acf_fields = get_fields($post_id);
//   error_log("ACF fields: " . print_r($acf_fields, true));
  
//   // Check raw post meta
//   $meta = get_post_meta($post_id);
//   error_log("Post meta: " . print_r($meta, true));
// }

// add_action('save_post', 'debug_book_taxonomy_assignments');

// // Force sync ACF taxonomy fields to native WordPress taxonomies
// function sync_acf_taxonomies_to_native($post_id) {
//   if (get_post_type($post_id) !== 'book') return;
  
//   // Remove hook temporarily to prevent infinite loop
//   remove_action('save_post', 'sync_acf_taxonomies_to_native');
  
//   $taxonomies = array('author', 'series', 'genre', 'trope', 'creature');
  
//   foreach ($taxonomies as $taxonomy) {
//     $acf_value = get_field($taxonomy, $post_id);
    
//     if ($acf_value) {
//       // ACF might store as array of term objects or term IDs
//       $term_ids = array();
      
//       if (is_array($acf_value)) {
//         foreach ($acf_value as $term) {
//           if (is_object($term) && isset($term->term_id)) {
//             $term_ids[] = $term->term_id;
//           } elseif (is_numeric($term)) {
//             $term_ids[] = $term;
//           }
//         }
//       } elseif (is_numeric($acf_value)) {
//         $term_ids[] = $acf_value;
//       }
      
//       if (!empty($term_ids)) {
//         wp_set_post_terms($post_id, $term_ids, $taxonomy);
//         error_log("Synced $taxonomy terms for post $post_id: " . implode(', ', $term_ids));
//       }
//     }
//   }
  
//   // Re-add the hook
//   add_action('save_post', 'sync_acf_taxonomies_to_native');
// }

// add_action('save_post', 'sync_acf_taxonomies_to_native', 20);

// // Add taxonomy data to REST API response
// function add_taxonomy_to_rest_api($data, $post, $request) {
//   if ($post->post_type !== 'book') return $data;
  
//   $taxonomies = array('author', 'series', 'genre', 'trope', 'creature');
  
//   foreach ($taxonomies as $taxonomy) {
//     $terms = wp_get_post_terms($post->ID, $taxonomy);
//     $data->data[$taxonomy] = array();
    
//     foreach ($terms as $term) {
//       $data->data[$taxonomy][] = array(
//         'id' => $term->term_id,
//         'name' => $term->name,
//         'slug' => $term->slug
//       );
//     }
//   }
  
//   return $data;
// }

// add_filter('rest_prepare_book', 'add_taxonomy_to_rest_api', 10, 3);