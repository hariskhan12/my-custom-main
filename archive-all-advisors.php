<?php get_header(); ?>
<!-- ADVISORS SEC -->
<section class="advisors-sec">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="our-advisory text-center">
                    <h1>Talk to an Advisor</h1>
                    <p>Experience | Dedication| Excellence.</p>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ADVISORS CARDS SEC -->
<section class="advisor-cards-sec">
    <div class="container">
        <div class="row advisorWrap p-4">
                   
                        <?php if (have_posts()) : ?>
                            <?php while (have_posts()) : the_post(); ?>
                                <?php $url = wp_get_attachment_url(get_post_thumbnail_id(), 'full'); ?>
                                <div class="col-md-3 px-0">
                <a href="<?php the_permalink(); ?>">
                <div class="card">
                    <img src="<?php echo $url; ?>" alt="featured-image" width= '310' height='457'>
                    <div class="card-body">
                        <h2 class="card-title"><?php the_title();  ?></h2>
                        <p class="card-text"><?php echo get_post_meta( get_the_ID(), '_advisor_role', true ); ?></p>
                    </div>
                </div>
                </a>
            </div>

    <?php endwhile; ?>
<?php else :  ?>
    <p><?php _e('Sorry, no posts matched your criteria.'); ?></p>
<?php endif; ?>
    </div>
    </div>
</section>
<!--LETS CALENDER -SEC -->
<?php get_template_part( 'paritals/calendly_widgets'); ?>


<?php get_footer(); ?>
