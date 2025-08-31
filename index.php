<?php

get_header();
the_post();
global $wp_query;

$heading = '';
$tags =  get_option('tag_base') ?  get_option('tag_base') : 'tags';
 if ( $wp_query->query['pagename'] == $tags ) {
                  
                  $args = array("hide_empty" => true,
				
                    "taxonomy"      => "post_tag",      
                    "orderby"   => "name",
                    "order"     => "ASC" );
      $loop = get_tags($args);
	 $heading = 'All Topics';
	 $heading_url = get_option('tag_base') ?  get_option('tag_base') : 'tags';
                } else {

                    $args = array("hide_empty" => true,
                            "type"      => "post",      
                            "orderby"   => "name",
                            "order"     => "ASC" );
                            
            $loop = get_categories($args);
	 $heading = 'All Categories';
	 $heading_url = get_option('category_base') ? get_option('category_base') : 'category';
                }

    ?>
    <section class="resources-sec">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="our-resorces text-center">
                    <h1>Our Insights</h1>
                    <p class="mb-5">Considerate Capital features insights on the economy, markets and other educational resources.</p>
                    <a href="<?php echo site_url(); ?>/sign-up-for-insights/" class="btn-primary btn-white-blue sign-up-for-insight-btn"> Sign up for Insights </a>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- RESOURCES- CARDS -SEC -->
<section class="resourceCards-sec">
    <div class="container">
        <div class="row">
            <div class="rosource-inner d-flex align-items-center">
                <select class="form-control" id="filter-cat">
                <option value='/<?php echo $heading_url; ?>'><?php echo $heading; ?></option>
                <?php 	
        
            foreach($loop as $cat ) {

                
                if ( $cat->slug == 'uncategorized') {
                    continue;
                }
				
				$checked = '';
				if ( $cat->term_id == $page_term->term_id ) {
					$checked = ' selected="selected"';
				}
				
				( $cat->term_id === $page_term->term_id );
				$category_name = $cat->name;
				echo '<option value="' . get_term_link($cat->term_id) . '" ' . $checked .' >' . $category_name. '</option>';
				
			}

                    //the_post();
				
//                     $categories = get_the_category();

//                     $category_name = $categories[0]->name;
					
// 					$checked = '';
					
// 					if ( $categories[0]->term_id == $term->term_id ) {
// 						$checked = ' selected="selected"';
// 					}
		
?>
				
                    
                       
                </select>
               
            </div>
        </div>
        <div class="row" id="postdata">
            <?php
			 $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
	             $args = array(  
					'post_type' => 'post',
					'post_status' => 'publish',
					'order' => 'DESC', 
					'paged' =>  $paged
				);
			
			if ( $page_term->term_id ) {
				$args['cat'] =  $page_term->term_id;
			}
			
            $loop = new WP_Query( $args ); 
            while ( $loop->have_posts() ) : $loop->the_post(); 


                    //the_post();
					 $featured_video =  get_post_meta(get_the_ID(), 'featured_video',true); 
					
					if($featured_video){
						 $button_text = 'Learn More';
					 }
			
					else{
						$button_text = 'Learn More';
					}
                    $categories = get_the_category();
                    $category_name = $categories[0]->name;
?>
           			<?php
			$featured_video =  get_post_meta(get_the_ID(), 'featured_video',true); 

				
					$url = '';
			$img_url = '';
					$url_parts = parse_url($featured_video);
// 						var_dump();
					if (  stripos( $url_parts['host'], 'youtu' )  !== false ) {
						if ($url_parts['query'] ) {
								$id = end(explode( "v=", $url_parts['query'] ));
							} else {
								$id = str_replace('/', '', $url_parts['path']) ;
							}
					   $img_url =  'https://img.youtube.com/vi/' .  $id .'/sddefault.jpg';
                       
					}
			elseif (  stripos( $url_parts['host'], 'vimeo') !== false   ) {
						$id = str_replace('/', '', $url_parts['path']) ;
						  $url = $url_parts['scheme'] . '://player.vimeo.com/video/' . $id ;			
					 
					$img = unserialize(file_get_contents("https://vimeo.com/api/v2/video/$id.php"));
					 $img_url = $img[0]['thumbnail_medium'];}
			?>
            <div class="col-md-4">
                <a style="text-decoration: none;" class = "img-hover-effect" aria-label ="Read article" href="<?php the_permalink(); ?>">
                <div class="card border-0">
                    <div class="image-parent tt">
						<?php if ($img_url) {  
 echo "<img src=\"{$img_url}\" class=\"card-img-top\" width = \"640\" height = \"360\" alt = \"post-thumbnail\">";
						} else {
						echo wp_get_attachment_image( get_post_thumbnail_id( get_the_ID() ), 'thumbnail', '', [ 'class' => 'card-img-top' ] );
							}
						?>
                    <span  class="cardTopLink"><?php echo $category_name; ?></span>		
                </div>
                    <div class="card-body">
                        <!-- <h6>April 25, 2022</h6> -->
                        <h2 class="card-title"><?php the_title(); ?></h2>
                        <p class="card-text" style="color: #212529;"><?php echo get_the_excerpt();?></p>
                        <p  class="card-link"><?php  echo $button_text;?></p>
                    </div>
                </div>
                </a>
            </div>
            <?php  
            endwhile; ?>
            </div> 
            <div class="nav-parent">
            <nav aria-label="Page navigation example" class="Page navigation text-center">
                <?php //wp_reset_postdata(); 
            echo paginate_links(array(
                'total' => $loop->max_num_pages,
                'prev_text' => __('Previous'),
                'next_text' => __('Next')
            )) 

 ?>
              </nav>
            
           
      </div>
    </div>
</section>
<!--LETS CALENDER -SEC -->
<?php get_template_part( 'paritals/calendly_widgets'); ?>

<?php get_footer();
?>