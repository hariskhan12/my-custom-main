<?php /* Template Name: Disclosures Page */ ?>
<?php get_header(); ?>

<!--  DISCLOSURES SEC  -->
<section class="disclosures-sec">
    <div class="container">
        <div class="disclosouresText">
            <h1 class="text-center">Disclosures</h1>
        </div>
    </div>
</section>

<!--  DISCLOSURES DETAILS SEC  -->
<section class="disclosuresDetails-sec">
    <div class="container">
        <div class="disclosuresInnertext">
            <h2>Form ADV Part 2</h2>
            <p>Form ADV is the uniform form used by investment advisers to register with both the SEC and state securities authorities. Form ADV Part 2 requires investment advisers to prepare narrative brochures that include plain English disclosures of the adviser’s business practices, fees, conflicts of interest, and disciplinary information. The brochure is the primary disclosure document for investment advisers.</p>
            <p>Please click this link to access <a href="<?php echo get_option('theme_settings')['form_adv_url'];?>" class="">["Considerate Capital, LLC" Form ADV Part 2].</a> </p>
            <p>If you have any questions about the Form ADV or would like physical copy of the document, please <a href="<?php echo get_site_url(); ?>/contact-us/" class="">contact us.</a> </p>
        </div>
        <div class="disclosuresInnertext">
            <h2>Privacy Policy</h2>
            <p>Any personal information submitted by you on this Site is maintained in accordance with our Privacy Policy. Please carefully review our <a href="<?php echo get_site_url(); ?>/privacy-policy/">Privacy Policy.</a></p>
            <p>If you have any questions about the Form ADV or would like physical copy of the document, please <a href="<?php echo get_site_url(); ?>/contact-us/" class="">contact us.</a> </p>
        </div>
    </div>
</section>

<!--  SIGN UP FORM  -->
<?php require_once( __DIR__ . '/includes/signup-form.php'); ?>

<?php get_footer(); ?>