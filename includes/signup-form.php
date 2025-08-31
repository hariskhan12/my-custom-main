<section class="sign-up-form">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="pl-lg-5 sign-upText">
                    <h3>Sign up for INSIGHTS, our email about market perspective and financial research.</h3>
                    <?php echo do_shortcode('[contact-form-7 id="667" title="Contact form 1"]'); ?>
                    
                    <div class="gdisclaimer"> This site is protected by reCAPTCHA and the Google <a href="https://policies.google.com/privacy">Privacy Policy</a> and <a href="https://policies.google.com/terms">Terms of Service</a> apply. </div>
                    
                </div>
            </div>
            <div class="col-md-6">
                <div class="sign-up-outer text-center mt-5">
                    <h3>Connect With Us</h3>
                    <div class="social-icon mt-4">

						
			<?php
				if ( get_option('theme_settings') ) :
				 $social_arr = ['facebook', 'twitter', 'linkedin', 'youtube', 'instagram', 'tiktok'];
			?>

				 <?php foreach( get_option('theme_settings') as $network => $value ) : 
                   //echo "Key: $network<br>";
					if ( $network == 'submit' ) continue;
					if ( $value == '' ) continue;
					if ( ! in_array( $network, $social_arr) ) continue;
                  
				  ?>
				   <a href="<?php echo $value; ?>" title="<?php echo $network; ?>" target="_blank">
                  <?php if ($network == 'instagram'){ 
                    get_template_part( 'template-parts/svgs/icon', $network ); ?>
                 <?php } else {?>
					   
                         <i class="fa-brands fa-<?php echo  $network; ?>" aria-hidden="true"></i>
                         <?php } ?>
				   </a>
				 <?php endforeach; ?>
			
			 <?php endif; ?>
						
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>