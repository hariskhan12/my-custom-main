<?php /* Template Name: Business Solutions Page */ ?>
<?php get_header(); ?>

<!-- BUSINESS SOLUTION-SEC -->

<section class="business-solution-sec">
    <div class="container">
        <div class="row">
            <div class="col-md-5">
                <div class="px-lg-10 business-solution-inner">
                    <h1>Business Solutions.</h1>
                    <p>Business owners have to deal with a complex set of issues. Considerate Capital can help with business valuations, tax planning, exit/succession planning, and be a third-party advisor.</p>
                </div>
            </div>
            <div class="offset-7"></div>
        </div>
    </div>
</section>

<!-- Succession Planning -SEC -->
<section class="Succession-Planning">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="buildimg">
                <?php echo wp_get_attachment_image( '429' , 'large'); ?>
                </div>
            </div>
            <div class="col-md-6">
                <div class="buildText px-lg-10">
                    <h1>Optimize your Succession Strategy.</h1>
                    <p>You have spent years building a business; you sacrificed for it. Mentally, it can be hard to let go. We understand the exit process and can assist you through it.</p>
                    <a href="<?php echo get_site_url(); ?>/lets-chat" class="btn-primary btn-white-yellow"> Let's Chat </a>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- EXPERT - SEC -->
<section class="expert-sec">
    <div class="container">
        <div class="expertText">
            <h2>Collaboration of Specialists.</h2>
            <p>We help business owners understand their business's value and enhance their company's value.</p>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="card">
                <?php echo wp_get_attachment_image( '431' , 'large'); ?>
                    <div class="card-body">
                        <h3 class="card-title">Business Valuation.</h3>
                        <p class="card-text">Business owners need to understand the value of their business. We are here to help you include that value in your planning and maximize that value.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                <?php echo wp_get_attachment_image( '432' , 'large'); ?>
                    <div class="card-body">
                        <h3 class="card-title">Value Creation.</h3>
                        <p class="card-text">An outside look can provide insight into what a business owner already knows, but they need a little guidance to execute. Cost reduction and increased productivity are the first steps to enhancing business value.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                <?php echo wp_get_attachment_image( '433' , 'medium'); ?>
                    <div class="card-body">
                        <h3 class="card-title">Succession Planning.</h3>
                        <p class="card-text">An optimized exit can takes years of planning. It usually involves a team of experts across multiple fields to work out all the legal, financial, and tax implementations. Not to mention the emotional toll that occurs.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CAPITAL BUSINESS - SEC  -->
<section class="capital-business-sec">
    <div class="container">
        <div class="capitaltext">
            <h2>Improve your Situation By Planning Ahead.</h2>
        </div>
    </div>
</section>

<!--LETS CALENDER -SEC -->
<?php get_template_part( 'paritals/calendly_widgets'); ?>


<?php get_footer(); ?>