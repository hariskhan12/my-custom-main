<?php /* Template Name: about-us Page */ ?>
<?php get_header(); ?>

<!-- ABOUT-BANNER-SEC-for-dsektop -->

<section class="about-banner about-banner-for-dktop">
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="about-bannerText">
                    <h1 class="">You become like family.</h1>
                    <p class="">At Considerate Capital, integrity is at the core of everything we do. We are separate from Wall Street culture and take a thoughtful approach to doing what is best for our clients. As an independent investment advisor and fiduciary, we are committed and loyal to you.</p>
                    <a href="/contact-us/" class="btn-primary btn-blue-white">Experience Fiduciary Care </a>
                    
                </div>
            </div>
        </div>
    </div>
</section>

<section class="about-banner about-banner-for-mobile">
<?php echo wp_get_attachment_image( '413' , 'full'); ?>
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="about-bannerText px-lg-10">
                    <h2 class="">You become like family.</h2>
                    <p class="">At Considerate Capital, integrity is at the core of everything we do. We are separate from Wall Street culture and take a thoughtful approach to doing what is best for our clients. As an independent investment advisor and fiduciary, we are committed and loyal to you.</p>
                    <a href="/contact-us/" class="btn-primary btn-blue-white">Experience Fiduciary Care </a>

                </div>
            </div>
        </div>
    </div>
</section>
<section class="about-getKnow-sec">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="px-lg-10 about-getText">
                    <h2>We get to know you.</h2>
                    <p class="">We take a personalized approach to every portfolio. By taking the time to get to know each of our clients and understand your individual goals, values, and risk tolerance, we create custom-tailored guidance that fits your exact needs.</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="about-getimg">
                <?php echo wp_get_attachment_image( '417' , 'full'); ?>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="about-recomendation-sec">
    <div class="container">
        <div class="row">
            <div class="col-md-6 px-0">
                <div class="about-recomed-img">
                <?php echo wp_get_attachment_image( '419' , 'full'); ?>
                </div>
            </div>
            <div class="col-md-6">
                <div class="px-lg-10 about-recomendText">
                    <h2>Recommendations founded on evidence and data.</h2>
                    <p>Our financial planning method brings excellence to the planning process. It is a proven framework that ensures your financial strategy will be comprehensive and help achieve your financial goals. Our investment approach is grounded in economic theory and backed by decades of leading academic research.</p>
                    <!-- <a href="#" class="btn-primary">Button</a> -->
                </div>
            </div>
        </div>
    </div>
</section>

<section class="about-gold-sec about-gold-sec-for-dsktop" style="background-image: url(<?php echo get_template_directory_uri() ?>/img/CEO-lecture-during-workshop.png);">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="about-goldText">
                    <h2>The Gold Standard- Chartered Financial Analyst®.</h2>
                    <p>Hiring someone to manage your wealth and plan for the future is one of the most important decisions you will ever make. Unfortunately, there are many advisors without extensive investment training. Considerate Capital ensures you work with an experienced CFA® with the needed investment training.</p>
                    <a href="<?php echo get_site_url() ;?>/why-hire/" class="btn-primary btn-blue-white"> Learn why the CFA® Matters</a>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="about-gold-sec about-gold-sec-for-mobile">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="about-goldText">
                    <h2>The Gold Standard- Chartered Financial Analyst®.</h2>
                    <?php echo wp_get_attachment_image( '422' , 'full'); ?>
                    <p>Hiring someone to manage your wealth and plan for the future is one of the most important decisions you will ever make. Unfortunately, there are many advisors without extensive investment training. Considerate Capital ensures you work with an experienced CFA® with the needed investment training.</p>
                    <div class="mb-4">
                      <a href="<?php echo get_site_url() ;?>/why-hire/" class="btn-primary btn-blue-white"> Learn why the CFA® Matters</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--LETS CALENDER -SEC -->
<?php get_template_part( 'paritals/calendly_widgets'); ?>

<?php get_footer(); ?>