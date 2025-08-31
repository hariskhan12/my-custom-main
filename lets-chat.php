<?php /* Template Name: Chat Page */ ?>
<?php get_header(); ?>

<!-- RESOURCES -SEC -->
<section class="letschat">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
            <?php get_template_part( 'paritals/calendly_widgets'); ?>
            </div>
            <div class="col-md-6">
            <div class="contact-outer">
            <?php echo do_shortcode('[contact-form-7 id="668" title="contact us"]'); ?>
            </div>
            </div>
        </div>
    </div>
</section>
<?php get_footer(); ?>