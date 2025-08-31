<?php /*
* Creating a function to create our CPT
*/

function considerate_custom_post_type_location()
{

  // Set UI labels for Custom Post Type
  $labels = array(
    'name'                => _x('Location\'s', 'Post Type General Name', 'twentytwentyone'),
    'singular_name'       => _x('Location', 'Post Type Singular Name', 'twentytwentyone'),
    'menu_name'           => __('Locations', 'twentytwentyone'),
    'parent_item_colon'   => __('Location', 'twentytwentyone'),
    'all_items'           => __('All Location\'s', 'twentytwentyone'),
    'view_item'           => __('View Location', 'twentytwentyone'),
    'add_new_item'        => __('Add New Location', 'twentytwentyone'),
    'add_new'             => __('Add New', 'twentytwentyone'),
    'edit_item'           => __('Edit Location', 'twentytwentyone'),
    'update_item'         => __('Update Location', 'twentytwentyone'),
    'search_items'        => __('Search Location', 'twentytwentyone'),
    'not_found'           => __('Not Found', 'twentytwentyone'),
    'not_found_in_trash'  => __('Not found in Trash', 'twentytwentyone'),
  );

  // Set other options for Custom Post Type

  $args = array(
    'label'               => __('Location\'s', 'twentytwentyone'),
    'description'         => __('Location\' news and reviews', 'twentytwentyone'),
    'labels'              => $labels,
    // Features this CPT supports in Post Editor
    'supports'            => array('title', 'editor', 'excerpt', 'thumbnail', 'revisions'),
    // You can associate this CPT with a taxonomy or custom taxonomy. 
    // 'taxonomies'          => array( 'genres' ),
    /* A hierarchical CPT is like Pages and can have
          * Parent and child items. A non-hierarchical CPT
          * is like Posts.
          */
    'hierarchical'        => false,
    'public'              => true,
    'show_ui'             => true,
    'show_in_menu'        => true,
    'show_in_nav_menus'   => true,
    'show_in_admin_bar'   => true,
    'menu_position'       => 5,
    'can_export'          => true,
    'has_archive'         => true,
    'rewrite'     => array('slug' => 'locations'),
    'exclude_from_search' => false,
    'publicly_queryable'  => true,
    'capability_type'     => 'post',
    'show_in_rest' => false,

  );

  // Registering your Custom Post Type
  register_post_type('all-locations', $args);
}

add_action('init', 'considerate_custom_post_type_location', 0);
/****locatin-meta-box**** */
function global_notice_meta_box_location()
{
  add_meta_box(
    'advisor-first-name',
    __('Location Detail', 'sitepoint'),
    'global_notice_meta_box_location_callback',
    'all-locations'
  );
}

add_action('add_meta_boxes', 'global_notice_meta_box_location');
function global_notice_meta_box_location_callback($post)
{

  // Add a nonce field so we can check for it later.
  wp_nonce_field('considerate_location', 'considerate_location');

  global $fields;

  $fields = [
    array(
      'key' => 'city',
      'label' => __('city'),
      'type' => 'text'
    ),
    array(
      'key' => 'adress',
      'label' => __('adress'),
      'type' => 'text'
    ),
    array(
      'key' => 'phone',
      'label' => __('Phone'),
      'type' => 'tel'
    ),
    array(
      'key' => 'lati',
      'label' => __('latitutde'),
      'type' => 'text'
    ),
    array(
      'key' => 'langi',
      'label' => __('langitude'),
      'type' => 'text'
    ),

  ];


  foreach ($fields as $field) {
    $value = get_post_meta($post->ID, '_location_' . $field['key'], true);
    echo '<label><span>' . $field['label'] . '</span> <input type="' . $field['type'] . '"  name="location_' . $field['key'] . '" value="' . esc_attr($value) . '" /></label>';
    echo '<br>';
  }
}
function save_global_notice_meta_box_location_data($post_id)
{

  // Check if our nonce is set.
  if (!isset($_POST['considerate_location'])) {
    return;
  }

  // Verify that the nonce is valid.
  if (!wp_verify_nonce($_POST['considerate_location'], 'considerate_location')) {
    return;
  }

  // If this is an autosave, our form has not been submitted, so we don't want to do anything.
  if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
    return;
  }

  // Check the user's permissions.
  if (isset($_POST['post_type']) && 'all-locations' == $_POST['post_type']) {

    if (!current_user_can('edit_page', $post_id)) {
      return;
    }
  } else {

    if (!current_user_can('edit_post', $post_id)) {
      return;
    }
  }

  /* OK, it's safe for us to save the data now. */

  // Make sure that it is set.

  $fields = [
    array(
      'key' => 'city',
      'label' => __('city'),
      'type' => 'text'
    ),
    array(
      'key' => 'adress',
      'label' => __('adress'),
      'type' => 'text'
    ),
    array(
      'key' => 'phone',
      'label' => __('Phone'),
      'type' => 'tel'
    ),
    array(
      'key' => 'lati',
      'label' => __('latitutde'),
      'type' => 'text'
    ),
    array(
      'key' => 'langi',
      'label' => __('langitude'),
      'type' => 'text'
    ),


  ];
  foreach ($fields as $field) {
    if (!isset($_POST['location_' . $field['key']])) return;

    $sav_field = sanitize_text_field($_POST['location_' . $field['key']]);
    update_post_meta($post_id, '_location_' . $field['key'], $sav_field);
  }
}

add_action('save_post', 'save_global_notice_meta_box_location_data');
?>