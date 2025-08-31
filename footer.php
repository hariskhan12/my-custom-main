<?php global $options;?><footer class="footerWrap">
    <div class="container">
        <div class="row">
            <div class="col-md-3">
                <div class="footer-links">
                    <ul class='p-0'>
                        <li>OUR SITE</li>
                        <?php wp_nav_menu( array('theme_location' => 'footer-menu1', 'container' => 'ul', 'items_wrap' => '%3$s' ) ); ?>
                    </ul>
                </div>
            </div>
            <div class="col-md-3">
                <div class="footer-links">
                    <ul>
                        <li>OTHER LINKS</li>
                        <?php wp_nav_menu( array('theme_location' => 'footer-menu2', 'container' => 'ul', 'items_wrap' => '%3$s' ) ); ?>
                      </ul>
                </div>
            </div>
            <div class="col-md-3">
                <div class="footer-links">
                    <ul>
                        <li>QUICK LINKS</li>
                        <?php wp_nav_menu( array('theme_location' => 'footer-menu3', 'container' => 'false', 'items_wrap' => '%3$s' ) ); ?>
                    </ul>
                </div>
            </div>
            <div class="col-md-3">
                <div class="footer-connected float-md-left mr-md-3">
                    <p>STAY CONNECTED
                        WITH US</p>
   <a href="<?php echo get_site_url()?>/sign-up-for-insights/" class="btn-primary btn-white-blue  "> SIGN UP FOR EMAIL </a>
                </div>
            </div>
        </div>
        <div class="row pt-4 mt-md-5">
          <div class="col-md-12 d-md-flex align-items-md-center">
            <div class="float-md-left">
              <div class="footer-logo px-md-5">
              <?php echo wp_get_attachment_image(449, 'full', '', [ 'class' => 'max-width-120px' ]); ?>
              </div>
          </div>
			  
			 <?php
			  
			  	if ( get_option('theme_settings') ) :
			   		$social_arr = ['facebook', 'twitter', 'linkedin', 'youtube', 'instagram', 'tiktok'];
			  ?>
			   <div class="float-md-left px-md-5">
              	<div class="footer-social-icons mr-md-3">
				 <?php foreach( get_option('theme_settings') as $network => $value ) : 
					if ( $network == 'submit' ) continue;
					if ( $value == '' ) continue;
					if ( !in_array( $network, $social_arr ) ) continue;

				  ?>
				   <a href="<?php echo $value; ?>" title="<?php echo $network; ?>" target="_blank">
					 <?php get_template_part( 'template-parts/svgs/icon', $network ); ?>
				   </a>
				 <?php endforeach; ?>
				   </div></div>
			 <?php endif; ?>
          </div>
        </div>
    </div>
</footer>

<!-- COPY RIGHT SEC -->
<div class="copyright-sec">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="copyrightText">
                    <p>©2022 Considerate Capital, LLC. All rights reserved.</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="copyrightLinks d-flex align-items-center justify-content-md-end justify-content-center">
                    <ul class="list-group list-group-horizontal">
                <?php wp_nav_menu( array('theme_location' => 'side-menu', 'container' => 'ul', 'items_wrap' => '%3$s' ) ); ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
 
<script src="<?php echo get_template_directory_uri(); ?>/js/popper.min.js"></script>
<script src="<?php echo get_template_directory_uri(); ?>/js/bootstrap.min.js"></script>
<script src="https://assets.calendly.com/assets/external/widget.js" async></script>	
<?php wp_footer() ; ?>

</body>
</html>