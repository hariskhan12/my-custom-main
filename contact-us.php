<?php /* Template Name: Contact Page */ ?>
<?php get_header(); ?>
<!-- CONTACT - US -->
<div class="contact-us-sec">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 px-0">
              <!--background-image: url(<?php //echo get_template_directory_uri() ?>/img/entrepreneur-using-laptop.jpg);-->
            <div class="contactInner" style="" >
                    <h1>We'd love to hear from you.</h1>
                    <p>If you have any questions not answered on our site please feel free to drop us a note.</p>
                </div>
            </div>
            <div class="col-md-8  col-sm-12 m-auto">
                <div class="contact-outer">
                    <?php echo do_shortcode('[contact-form-7 id="668" title="contact us"]'); ?>
                    
                    <label>By clicking above, I agree to receive communications from Considerate Capital.</label>
                    <div class="gdisclaimer"> This site is protected by reCAPTCHA and the Google <a href="https://policies.google.com/privacy">Privacy Policy</a> and <a href="https://policies.google.com/terms">Terms of Service</a> apply. </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php get_footer(); ?>