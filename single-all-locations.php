<?php
get_header();
the_post();
$page_id = get_the_ID();
?>
<!-- SINGLE PAGE SEC -->
<div class="topbar">
    <div class="container">
        <div class="topbarTitle d-flex align-item-centers justify-content-end">
            <a href="<?php echo the_permalink(); ?>" class=""><?php echo get_post_meta($page_id, '_location_city', true); ?> : home</a>
        </div>
    </div>
</div>
<section class="single-sec">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="singleText mr-md-5">
               
                    
                        <h1><?php echo get_post_meta($page_id, '_location_city', true); ?></h1>
                        <address>
                        <p class="location_adress mt-md-3 mt-lg-3"><?php 
                        $adress_Str=get_post_meta($page_id, '_location_adress', true);
                        $str_arr = explode (";", $adress_Str);  
                        // print_r($str_arr);
                        $str_arrr =implode("<br> ",$str_arr);
                        
                        print_r($str_arrr);  
                       
                        //echo get_post_meta($page_id, '_location_adress', true); ?></p>
                        <div class="mobimg">
                            <?php $url = wp_get_attachment_url(get_post_thumbnail_id(), 'thumbnail'); ?>
                            <img src="<?php echo $url; ?>" class="" alt="Office building" width = "330" height = "330">
                        </div>
                        <ul class="singleContacts ">
                        <?php if(get_post_meta($page_id, '_location_phone', true==true)){ ?>
                            <li>
                               
                                
                                <svg class="flex-shrink-0 mr-2 w-7 h-7" viewBox="0 0 28 28" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M14 0c7.732 0 14 6.268 14 14s-6.268 14-14 14S0 21.732 0 14 6.268 0 14 0zm4 7h-8a1 1 0 00-1 1v12a1 1 0 001 1h8a1 1 0 001-1V8a1 1 0 00-1-1zm-7 1a1 1 0 001 1h4a1 1 0 001-1h1v12h-8V8h1z" fill="#ffffff" fill-rule="evenodd"></path>
                                </svg>
                                <a href="tel:<?php echo get_post_meta($page_id, '_location_phone', true); ?>" class=""><?php echo get_post_meta(get_the_ID(), '_location_phone', true); ?></a>
                            </li>
                            <?php } ?>
                            <li>
                                <img alt= "location-direction" class = "google-direction-icon" src = "<?php echo get_site_url() ;?>/wp-content/uploads/2023/05/Mediamodifier-Design-Template-4.png" height= "27" width = "27">
                                <!-- <svg class="flex-shrink-0 mr-2 w-7 h-7" viewBox="0 0 28 28" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M14 0c7.732 0 14 6.268 14 14s-6.268 14-14 14S0 21.732 0 14 6.268 0 14 0zm1.55 8.157a.52.52 0 00-.745 0 .55.55 0 000 .76l3.518 3.596a827.382 827.382 0 00-6.434-.033c-1.1 0-1.988.348-2.643 1.036-1.063 1.116-1.118 2.744-1.12 3.048v2.899A.53.53 0 008.65 20a.53.53 0 00.525-.537v-2.877c0-.143.02-1.485.826-2.324.452-.47 1.085-.708 1.887-.708 2.209 0 4.908.02 6.455.033l-3.49 3.571a.543.543 0 000 .76.517.517 0 00.742 0l4.372-4.474.004-.002c.003-.003.003-.006.007-.009a.54.54 0 00.056-.072c.007-.007.01-.016.014-.023a.485.485 0 00.035-.069l.01-.033.021-.066c.004-.018.004-.036.004-.053.003-.017.007-.033.007-.05a.383.383 0 00-.007-.068c0-.014 0-.029-.004-.042l-.01-.034a.417.417 0 00-.018-.067c-.003-.002-.003-.003-.003-.005a.7.7 0 00-.046-.087l-.014-.018c-.017-.022-.031-.043-.052-.062v-.002z" fill="#4197B4" fill-rule="evenodd"></path>
                                </svg> -->
                                <?php  $location_without_trim = get_post_meta(get_the_ID(), '_location_langi_lati', true); 
                                      $finallocation =str_replace(' ', '', $location_without_trim);
                                ?>
                                <a href="https://www.google.com/maps?saddr=My+Location&daddr=<?php echo $finallocation; ?>" class="" target="_blank">Google Directions</a>
                            </li>

                        </ul>
                        <?php the_content(); ?>
                    </address>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="desktopimg ">
                    <img src="<?php echo $url; ?>"  class="" alt="Office building">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SINGLE INNER SEC -->
<!-- <section class="singleInner-sec">
    <div class="container">
        <div class="singleInnerText">
            <?php //the_excerpt(); ?>

        </div>
    </div>
</section> -->

<!-- PORTFOLIO SEC -->
<?php
 $city = get_post_meta($page_id, '_location_city', false);

//  echo '<pre>';
// print_r($the_query);
// echo '</pre>';

$args = array(
    'numberposts'   => -1,
    'post_type'     => 'all-advisors',
    'meta_query' => array(
        array(
            'key'     => '_advisor_city',
            // 'compare_key' => 'IN',
            'value'   =>  get_the_ID(),
            'compare' => 'LIKE'
        )
    )
);
$the_query = new WP_Query($args);
// echo '<pre>';
// print_r($the_query);
// echo '</pre>';
?>
<?php if ($the_query->have_posts()) :?>
    <section class="portfolio-sec">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-3 portfolio-col">
                    <div class="portfolioTitle">
                        <h2 class="m-sm-3 text-sm-left text-md-left">Your Advisor and <br><?php echo get_post_meta($page_id, '_location_city', true); ?> Team.</h2>
                    </div>
                </div>
                <?php while ($the_query->have_posts()) : $the_query->the_post(); ?>
                    <?php $url = wp_get_attachment_url(get_post_thumbnail_id(), 'full'); ?>
                    <div class="col-lg-3 portfolio-col">
                        <a href="<?php the_permalink(); ?>">
                        <div class="card PorfolioCards" style="width:100%">
                            <img class="card-img-top" width = "339" height = "505" alt="Advisor image" src="<?php echo $url; ?>">
                            <div class="card-img-overlay">
                                <h3 class="card-title"><?php the_title();  ?></h3>
                                <p class="details m-0"><?php echo get_post_meta(get_the_ID(), '_advisor_professional_certificate_short_form', true); ?></p>
                                <p class="card-text"><?php echo get_post_meta( get_the_ID(), '_advisor_role', true ); ?></p>
                            </div>
                        </div>
                        </a>
                    </div>
          

<?php endwhile; ?>
</div>
        </div>
    </section>
<?php endif; ?>


<!-- <li>
			<a href="<?php the_permalink(); ?>">
				<img src="<?php //the_field('event_thumbnail'); 
                            ?>" />
				<?php the_title(); ?>
			</a>
		</li> -->

<?php wp_reset_query();     // Restore global post data stomped by the_post(). 
?>
<?php get_footer(); ?>