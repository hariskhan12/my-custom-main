<?php get_header(); the_post(); ?>



<?php
$featured_video = get_post_meta(get_the_ID(), 'featured_video', true);
if (has_post_thumbnail() || $featured_video) {
?>
<div class="topHead mobile-post-header">
    
</div>
<section class="single-blog ">
<div class="container">
    <div class="row">
        <div class="col-md-12 col-sm-12 p-sm-0">
        <div class="single-post-header">  
			<?php //echo do_shortcode( '[gmptp_single_post]' );?>
                <p class="text-center post-date"><?php echo get_the_time('F,d Y', $post->ID);?> </p>    
           <h1 class= "pb-sm-2 pb-3 pb-md-4 text-center"> <?php the_title(); ?> </h1>
           <?php //echo wp_get_attachment_image(get_post_thumbnail_id(), 'full'); ?>
           <?php
			
				$featured_video = get_post_meta(get_the_ID(), 'featured_video', true);
				
				if (post_password_required()) {
					
				} elseif ($featured_video) {
					// Process the video URL as before
					$url = '';
					$img_url = '';
					$url_parts = parse_url($featured_video);
				
					if (stripos($url_parts['host'], 'youtu') !== false) {
						if ($url_parts['query']) {
							$id = end(explode("v=", $url_parts['query']));
						} else {
							$id = str_replace('/', '', $url_parts['path']);
						}
						$url = $url_parts['scheme'] . '://youtube.com/embed/' . $id;
					} elseif (stripos($url_parts['host'], 'vimeo') !== false) {
						$id = str_replace('/', '', $url_parts['path']);
						$url = $url_parts['scheme'] . '://player.vimeo.com/video/' . $id;
					} else {
						$url = $featured_video;
					}
				
					// Output the video iframe if the post has a featured video
					echo "<iframe src=\"{$url}\" allow=\"accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture\" allowfullscreen></iframe>";
				} else {
					// Show the post thumbnail image if there's no featured video and the post is not password-protected.
					echo wp_get_attachment_image(get_post_thumbnail_id(), 'Medium Large');
				}
				?>
				
				
          
           <!-- <img src= "<?php //echo $url; ?>" /> -->
           <div class="insigh-conent">
           <?php the_content(); ?>
           </div>
			<div class= "row post-cat-tag ">
				<div class="col-md-3 col-sm-12">
					<h2>
					Category
				</h2>
					<?php
				$category = get_the_category();
					
				foreach($category as $cat){
					 $category_link = get_category_link($cat->cat_ID);
   					echo '<a href="'.esc_url( $category_link ).'" title="'.esc_attr($cat->name).'">'.$cat->name.'</a>'.'<br>';
				}
			    
				?>
				</div>
				<?php 
				if (post_password_required()) {
					
				} else{?>
				<div class= "col-md-9 col-sm-12">
					<h2>
					Content Topics
				</h2>
				 <?php 


    
					$tags = wp_get_post_terms($post->ID, 'post_tag', array("fields" => "all"));
				   

					foreach ($tags as $tag) {
					  echo  '<span class="post-tag"> <a href="' . get_tag_link($tag->term_id) . '">' . $tag->name . '</a> </span>' ;
					
					}
					 ?>
					
				</div>
				<?php } ?>
				<hr style = "width: 100%;">
			</div>
		</div>
		</div>
	</div>
<?php //include for related post
require_once( __DIR__ . '/includes/related-post.php'); ?>
</div>
</section>
<?php } else{?>
<div class="post-without-image">
<p class="text-center post-date"><?php echo get_the_time('F,d Y', $post->ID);?> </p>    
<h1 class= "pb-sm-2 pb-3 pb-md-4 text-center"> <?php the_title(); ?> </h1>
</div>
<section class="single-blog-without-image">
<div class="container">
    <div class="row">
        <div class="col-md-12 col-sm-12 p-sm-0">
        <div class="single-post-header">  
			<?php //echo do_shortcode( '[gmptp_single_post]' );?>
                
           <!-- <img src= "<?php //echo $url; ?>" /> -->
           <div class="insigh-conent">
           <?php the_content(); ?>
           </div>
			<div class= "row post-cat-tag ">
				<div class="col-md-3 col-sm-12">
					<h2>
					Category
				</h2>
					<?php
				$category = get_the_category();
					
				foreach($category as $cat){
					 $category_link = get_category_link($cat->cat_ID);
   					echo '<a href="'.esc_url( $category_link ).'" title="'.esc_attr($cat->name).'">'.$cat->name.'</a>'.'<br>';
				}
			    
				?>
				</div>
				<?php 
				if (post_password_required()) {
					
				} else{?>
				<div class= "col-md-9 col-sm-12">
					<h2>
					Content Topics
				</h2>
				 <?php 


    
					$tags = wp_get_post_terms($post->ID, 'post_tag', array("fields" => "all"));
				   

					foreach ($tags as $tag) {
					  echo  '<span class="post-tag"> <a href="' . get_tag_link($tag->term_id) . '">' . $tag->name . '</a> </span>' ;
					
					}
					 ?>
					
				</div>
				<?php } ?>
				<hr style = "width: 100%;">
			</div>
		</div>
		</div>
	</div>
<?php //include for related post
require_once( __DIR__ . '/includes/related-post.php'); ?>
</div>
</section>
<?php } ?>
<?php get_footer(); ?>