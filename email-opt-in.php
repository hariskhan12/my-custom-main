<?php /* Template Name: Email SignUp Page */ ?>
<?php get_header(); ?>

<!-- OPT SEC -->
<section class="opt-sec">
    <div class="container">
        <div class="disclosouresText">
            <h1 class="text-center">Sign up for Insights</h1>
            <p class="mt-4">Receive our newsletter,	market insights and updates.</p>
        </div>
    </div>
</section>
<!-- EMAIL OPT SEC -->
<div class="email-opt-forms">
    <div class="container">
        <div class="row">
            <div class="offset-3"></div>
              <div class="col-md-6">
                <div class="contact-outer">
                 <?php echo do_shortcode('[contact-form-7 id="720" title="signup form"]'); ?>
                 
                 <label>By clicking above, I agree to receive communications from Considerate Capital.</label>
                 <div class="gdisclaimer"> This site is protected by reCAPTCHA and the Google <a href="https://policies.google.com/privacy">Privacy Policy</a> and <a href="https://policies.google.com/terms">Terms of Service</a> apply. </div>
                 
               </div>
            </div>
            <div class="offset-3"></div>
        </div>
    </div>
</div>

<?php get_footer(); ?>