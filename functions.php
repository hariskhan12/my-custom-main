<?php



function register_my_menus()
{
  register_nav_menus(
    array(
      'header-menu' => __('Header Menu'),
      'footer-menu1' => __('Footer Menu 1'),
      'footer-menu2' => __('Footer Menu 2'),
      'footer-menu3' => __('Footer Menu 3'),
      'side-menu' => __('Side Menu'),
    )
  );
}
add_action('init', 'register_my_menus');
add_filter('use_block_editor_for_post', '__return_false', 10);
add_theme_support('post-thumbnails');
add_theme_support('custom-logo');


add_filter('nav_menu_css_class', 'so_37823371_menu_item_class', 10, 4);

function so_37823371_menu_item_class($classes, $item, $args, $depth)
{
  $classes[] = 'nav-item';
  return $classes;
}

add_filter('nav_menu_link_attributes', function ($atts) {
  $atts['class'] = "nav-link";
  return $atts;
}, 100, 1);

function my_theme_assets_files()
{
  wp_enqueue_script('custom-js', get_template_directory_uri() .  '/js/custom.js', [], '1.0.0', true);


  wp_localize_script('custom-js', 'jsh_ajax', [
    'ajax_url' =>  admin_url('admin-ajax.php')
  ]);
}
add_action('wp_enqueue_scripts', 'my_theme_assets_files');

add_action("wp_ajax_sk_ajax_posts", "sk_ajax_posts");
add_action("wp_ajax_nopriv_sk_ajax_posts", "sk_ajax_posts");

function sk_ajax_posts()
{

  $cat_id = $_POST['cat_id'];
  $args = array(
    'post_type' => 'post',
    'post_status' => 'publish',
    'posts_per_page' => -1,
    'cat'  => $cat_id,
    // 'orderby’ => 'title', 
    // 'order’ => 'ASC', 
  );

  $loop = new WP_Query($args);
  while ($loop->have_posts()) : $loop->the_post();

    //the_post();

    $categories = get_the_category();
    $category_name = $categories[0]->name;
?>



    <div class="col-md-4 ">
      <div class="card border-0">
        <div class="image-parent">
          <?php echo wp_get_attachment_image(get_post_thumbnail_id(get_the_ID()), 'full', '', ['class' => 'card-img-top']); ?>
          <a href="#" class="cardTopLink"><?php echo $category_name; ?></a>
        </div>
        <div class="card-body">
          <!-- <h6>April 25, 2022</h6> -->
          <h5 class="card-title"><?php the_title(); ?></h5>
          <p class="card-text"><?php the_excerpt() ?></p>
          <a href="<?php the_permalink(); ?>" class="card-link">Read the article</a>
        </div>
      </div>
    </div>
  <?php
  endwhile;
  echo paginate_links(array(
    'total' => $loop->max_num_pages,
    'prev_text' => __('Previous'),
    'next_text' => __('Next')
  )) . "</div>";


  wp_reset_postdata();

  die();
}
//require cpt for advisors
require_once( __DIR__ . '/includes/cpt-for-advisor.php');
/*****cpt for service ***/
require_once( __DIR__ . '/includes/cpt-for-services.php');
/*****cpt for location ***/
require_once( __DIR__ . '/includes/cpt-for-location.php');
/***** theme setting option */
require_once( __DIR__ . '/includes/theme-setting-option.php');
/***  
 * FEAT VID
 * **/


 function featured_video_meta_box()
{

  add_meta_box(
    'featured-video',
    __('Post Details', 'sitepoint'),
    'featured_video_meta_box_callback',
    'post'
  );
}

add_action('add_meta_boxes', 'featured_video_meta_box');

function featured_video_meta_box_callback($post)
{

  // Add a nonce field so we can check for it later.
  wp_nonce_field('considerate_featured_video', 'considerate_featured_video');

  global $fields;

  $fields = [
	  
    array(
      'key' => 'featured_video',
      'label' => __('?Featured Video'),
      'type' => 'text'
    ),

  ];
// print_r($field);
	foreach( $fields as $field ) {
		
			$value = get_post_meta($post->ID, $field['key'], true);
			echo '<label><span> Featured Video </span> <input type="' . $field['type'] . '"  name="' .  $field['key'] . '" value="' . esc_attr($value) . '" /></label>';
			echo '<br>';	
		}
	  
	}
 
  


function save_featured_video_meta_box_data($post_id)
{

  // Check if our nonce is set.
  if (!isset($_POST['considerate_featured_video'])) {
    return;
  }

  // Verify that the nonce is valid.
  if (!wp_verify_nonce($_POST['considerate_featured_video'], 'considerate_featured_video')) {
    return;
  }

  // If this is an autosave, our form has not been submitted, so we don't want to do anything.
  if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
    return;
  }

  // Check the user's permissions.
  if (isset($_POST['post_type']) && 'all-advisors' == $_POST['post_type']) {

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
      'key' => 'featured_video',
      'label' => __('Featured Video'),
      'type' => 'text'
    ),
	 	  


  ];

	foreach ( $fields as $field ) {
// 		  if (!isset($_POST['featured_video' . $field['key']])) return;

      $sav_field = sanitize_text_field($_POST[$field['key']]);
      update_post_meta($post_id, $field['key'], $sav_field);
	}

  
  
}

add_action('save_post', 'save_featured_video_meta_box_data');
function remove_uncategorized_links( $categories ){

	foreach ( $categories as $cat_key => $category ){
		if( 1 == $category->term_id ){
			unset( $categories[ $cat_key ] );
		}
	}

	return $categories;
	
} 
add_filter('get_the_categories', 'remove_uncategorized_links', 1);

// add_filter( 'wp_lazy_loading_enabled', '__return_false' );

// add_filter( 'wp_title', 'change_title_sk');

//  function change_title_sk($title ) {
// 	if (is_single()) {
// 		$categories = get_the_category();
// 		$category_name = $categories[0]->name;
// 		return $title . ' | ' . $category_name;
// 	}
// }

// action for removing style attribute


add_action(
  'after_setup_theme',
  function() {
      add_theme_support( 'html5', [ 'script', 'style' ] );
  }
);