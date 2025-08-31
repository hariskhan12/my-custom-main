<?php /* Template Name: Home Page */ ?>
<?php get_header(); the_post(); ?>

<!-- HERO-SEC -->
<section class="hero-sec">
    <div class="container">
        <div class="row">
            <div class="col hero-col">
                <div class="hero-details pl-5">
                    <h1 class='dark-text'>A trusted firm and your ideal partner.</h1>
                    <p>Integrity is the core of everything we do. We get to know you and find customized investment and wealth management solutions.</p>
                    <a href="/contact-us/" class="btn-primary btn-blue-white"> Schedule a Consulation </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- BUILD A LIFE SEC -->
<section class="buildWrap">
    <div class="explore">
        <h2>"Our philosophy is patient, disciplined, and personalized." </h2>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-md-6 bg">
                <div class="buildimg">
                    <?php echo wp_get_attachment_image(742, 'medium-large') ?>
                </div>
            </div>
            <div class="col-md-6">
                <div class="buildText px-lg-10">
                    <h2 class="">Build a life with meaning and financial security.</h2>
                    <p class="">Life is complex, and you have enough to worry about, let us help you gain confidence in your future.</p>
                    <a href="<?php echo get_site_url(); ?>/about/" class="btn-primary btn-white-blue"> Get to know us </a>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- PURSUIT SEC -->
<section class="pursuit-sec">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="px-lg-10 pursuit-inner">
                    <h2>Excellence is the pursuit.</h2>
                    <p>We pursue excellence with a consistent, repeatable process based on academic research. Sorting through the noise provides clarity and focus so you can feel secure and comfortable.</p>
                    <a href="<?php echo get_site_url(); ?>/approach/" class="btn-primary btn-blue-white"> Our Approach </a>
                </div>
            </div>
            <div class="col-md-6 px-0 bg">
                <div class="pursuit-outer">
                    <?php echo wp_get_attachment_image(741, 'large') ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- desktop-FINANCIAL SEC -->
<section class="financial-sec dsktop-financial-sec">
    <div class="container">
        <div class="row">
            <div class="offset-7"></div>
            <div class="col-md-5">
                <div class="px-lg-10 pursuit-inner">
                    <h2>The Chartered Financial Analyst® Difference.</h2>
                    <p>You can have peace of mind knowing Considerate Capital has a CFA charterholder with over twenty years of investing success working directly with you.</p>
                    <a href="<?php echo get_site_url(); ?>/why-hire/" class="btn-primary btn-blue-white"> The Gold Standard </a>
                </div>

            </div>
        </div>
    </div>
</section>
<!--mobile-finanical-section-->
<section class="financial-sec mobile financial-sec">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="pursuit-inner">
                    <h2>The Chartered Financial Analyst® Difference.</h2>
                    <?php echo wp_get_attachment_image( '694' , 'medium_large'); ?>
                    <p>You can have peace of mind knowing Considerate Capital has a CFA charterholder with over twenty years of investing success working directly with you.</p>
                    <a href="<?php echo get_site_url(); ?>/why-hire/" class="btn-primary btn-blue-white"> The Gold Standard </a>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- COMMENTARY SEC -->
<section class="commentary-sec">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-3 px-0 first-col">
                <div class="commentary-bg">
                    <div class="commentaryText">
                        <h2>Market Thoughts.</h2>
                        <p>We provide insights and thoughts to assist your financial understanding.</p>
                        <a href="<?php echo get_site_url(); ?>/insights/" class="btn-primary btn-white-blue"> Read our Insights </a>
                    </div>
                </div>
            </div>
			<?php
            $args = array(
                'post_type' => 'post',
                'posts_per_page' => 3,
                'orderby'        => 'date',
                'order'          => 'DESC',
                'meta_query' => array(
                    array(
                        'key' => 'sk_highlight',
                        'value'  => 'yes',
                        'compare'    => '='
                    ),
                ),
            );

            $stposts = new WP_Query($args);

            if ( $stposts->have_posts()  ) :
                while ( $stposts->have_posts() ) :
                $stposts->the_post();
			
                $featuredID = get_post_thumbnail_id();
                $image_url = wp_get_attachment_image_url($featuredID, 'full');
                $col_style = " style=\"background-image: url('{$image_url}'); \"";

            ?>      
                   


                     <div class="col-md-3 px-0 second-col">
                <a style="text-decoration: none;" href="<?php the_permalink(); ?>">
                <div class="commentaryText two card border-0">
                    <div class="image-parent">
                    
						<?php if ($img_url) {
 echo "<img src=\"{$img_url}\" class=\"card-img-top\">";
						} else {
						echo wp_get_attachment_image( get_post_thumbnail_id( get_the_ID() ), 'thumbnail', '', [ 'class' => 'card-img-top' ] );
							}
						?>	
                        <p><?php the_title();  ?></p>	
                </div>
                    
                </div>
                </a>
            </div>  
                   
            <?php
                endwhile;
            endif;
            ?>
        </div>
    </div>
</section>
<!--LETS CALENDER -SEC -->

<?php get_template_part( 'paritals/calendly_widgets'); ?>


<?php get_footer(); ?>