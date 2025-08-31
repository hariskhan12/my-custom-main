<?php /* Template Name: Why Hire Page */ ?>
<?php get_header(); ?>
<!-- WHY HIRE SEC -->
<section class="why-hire-sec">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="why-hireText text-center">
                    <h1>The Gold Standard.</h1>
                   </div>
            </div>
        </div>
    </div>
</section>

<!-- WHY HIRE DISCRIPTION SEC -->

<section class="why-cfa-charterholder">
    <div class="container">
        <div class="row">
           <div <?php  $options = get_option('theme_settings'); 
                         if (empty($options['Hide Why Hire'])) {  ?> class="col-md-8 px-lg-10 text-sec" 
                         <?php } else{  ?>
                         class="col-md-12 px-lg-10 text-sec" <?php } ?>>
                <h2>WHY CHOOSE A  CFA<sup style="top: -0.5em;
                    font-size: 30px;">®</sup> CHARTERHOLDER?</h2>
                <p>Hiring someone to manage your wealth and plan for the future is one of the most important decisions you will ever make. You would never work with a doctor who did not have the proven intellectual capability and training to make an accurate diagnosis. Why should managing your wealth be any different than managing your health? At Considerate Capital, you can have peace of mind knowing a CFA charterholder with over twenty years of investing success will be working directly with you.
                    <a href="../wp-content/uploads/2022/07/why-hire-cfa-charterholder-manage-your-wealth.pdf"  target="_blank">Read more (pdf)</a>
                </p>            
            </div>
            <?php $options = get_option('theme_settings'); ?>
            <?php if (empty($options['Hide Why Hire'])) : ?>
            <div class="col-md-4 pr-lg-10">
                <div class="card"> 
                    <div class=" card-heading"><?php echo get_option('theme_settings')['why_hire_title'];?></div>
                    <div class="card-body custom-card-body">
                      <a href="<?php echo get_option('theme_settings')['why_hire_button_url'];?>" class="btn-primary"><?php echo get_option('theme_settings')['why_hire_button_label'];?></a>
                    </div>
                  </div>
                </div>
            </div>
            <?php endif; ?>
    </div>    
</section>      
<section class="why-hire-discription">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
            <?php echo wp_get_attachment_image( '247' , 'full'); ?>
            </div>
            <div class="col-md-6 px-lg-10 text-sec">
                <h2>Rigor and Expertise.</h2>
                <p> Earning the CFA charter is a highly selective process. 
                  Fewer than one in five candidates become a CFA charterholder. 
                  It takes an average of over 1,000 hours of rigorous study to 
                  earn the distinction of Chartered Financial Analyst.
                </p>            
            </div>
        </div>
    </div>    
</section>   

<section class="holistic-wealth-management">
    <div class="container">
        <div class="row">
             <div class="col-md-6 px-lg-10 text-sec">
                <h2>Holistic Wealth Management.</h2>
                <p>CFA charterholders have mastered more than just the art and 
                  science of securities analysis and asset allocation. 
                  They also have expert-level portfolio management skills and the ability 
                  to work effectively with tax and intergenerational wealth planning experts 
                  to design an investment strategy specific to your objectives.
                </p>
            </div>
            <div class="col-md-6">
            <?php echo wp_get_attachment_image( '215' , 'full'); ?>
            </div>
        </div>
    </div>    
</section>  

<section class="interest-come-first">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <?php echo wp_get_attachment_image( '207' , 'full'); ?>
            </div>
            <div class="col-md-6 px-lg-10 text-sec">
                <h2>Your Interests Come First.</h2>
                <p> CFA charterholders recognize that trust is the key 
                  to building a solid client-advisor relationship and 
                  are bound by the highest ethical standards. 
                </p>
            </div>
        </div>
    </div>    
</section> 
<section class="holistic-wealth-management">
    <div class="container">
        <div class="row">
             <div class="col-md-6 px-lg-10 text-sec">
                <h2>The Gold Standard.</h2>
                <p>Whereas tens of thousands of finance degrees are available around the world, 
                  ranging from the excellent to the worthless, 
                  there is only one CFA which The Economist has labeled: 
                  “The gold standard.” (February 2005).
                </p>
            </div>
            <div class="col-md-6">
            <?php echo wp_get_attachment_image( '204' , 'full'); ?>
            </div>
        </div>
    </div>    
</section>
<!--LETS CALENDER -SEC -->
<?php get_template_part( 'paritals/calendly_widgets'); ?>

<?php get_footer(); ?>