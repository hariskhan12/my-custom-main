<?php get_header();
?>
<!-- RESOURCES -SEC -->
<div class="single-advisor-hero">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
               
            </div>
        </div>
    </div>
</div>

<section class="single-advisor-content">
    <div class="container">
        <div class="row">
                    <div class="col-md-6 pl-5 pr-5">
                        <div class="sin-advisor-top-sec">
                        <div class="city">
                            <p><?php $cities = get_post_meta( get_the_ID(), '_advisor_city', true ); 
								echo get_post( $cities[0] )->post_title;
								/*echo get_post( $cities[0] )->post_title .','.
									 get_post( $cities[1] )->post_title .','.
									 get_post( $cities[2] )->post_title; */
								?></p>
                        </div>
                        <div class="advisor-name">
                            <h1> <?php echo get_post_meta( get_the_ID(), '_advisor_first_name', true ); ?> </h1>
                        </div>
                        <div class="additional-role">
                            <?php
                            $certication =  get_post_meta(get_the_ID(), '_advisor_professional_certificate_short_form', true);
                            
                            $certicates = explode(";",$certication);

                            foreach( $certicates as  $certicate ) {
                                echo "<p>{$certicate}</p>";
                            }
                            
                            ?>
                        </div>
                        <div class="advisor-role">
                            <p><?php echo get_post_meta( get_the_ID(), '_advisor_role', true ); ?> </p>
                        </div>
                        <div class="advisor-adress">
                            <?php 
                            $adress =  get_post_meta( get_the_ID(), '_advisor_adress', true );
                            $full_adress = explode(";",$adress);

                            foreach( $full_adress as  $adress ) {
                                echo "<p>{$adress}</p>";
                            } ?>
                        </div>
                        <?php if(get_post_meta( get_the_ID(), '_advisor_email', true )) 
                        {?>
                        <div class="advisor-email">
                            <svg class="mr-2" width="28" viewBox="0 0 28 28" xmlns="http://www.w3.org/2000/svg"><title>Email</title><path d="M14 0c7.732 0 14 6.268 14 14s-6.268 14-14 14S0 21.732 0 14 6.268 0 
                                14 0zm5.5 8.5h-11A1.5 1.5 0 007 10v8a1.5 1.5 0 001.5 1.5h11A1.5 1.5 0 0021 18v-8a1.5 1.5 0 00-1.5-1.5zM8 9.82l6 4.3 6-4.26a.35.35 0 010 .14v8a.5.5 0 01-.5.5h-11A.5.5
                                 0 018 18v-8a.39.39 0 010-.18zm10.76-.32L14 12.88 9.3 9.5h9.46z" fill="#CDA65E" fill-rule="evenodd"></path></svg>
                            <span class=""><a href="mailto:someone@example.com"><?php echo get_post_meta( get_the_ID(), '_advisor_email', true ); ?></a></span>
                        </div>
                        <?php } ?>
                        <?php if(get_post_meta( get_the_ID(), '_advisor_phone', true )) 
                        {?>
                        <div class="advisor-mobile">
                            <svg class="mr-2" width="28" viewBox="0 0 28 28" xmlns="http://www.w3.org/2000/svg"><title>Phone</title><path d="M14 0c7.732 0 14 6.268 14 14s-6.268 14-14 14S0 21.732 0 14 6.268 0
                                 14 0zm4 7h-8a1 1 0 00-1 1v12a1 1 0 001 1h8a1 1 0 001-1V8a1 1 0 00-1-1zm-7 1a1 1 0 001 1h4a1 1 0 001-1h1v12h-8V8h1z" fill="#CDA65E" fill-rule="evenodd"></path></svg>
                                 <span class=""><?php echo get_post_meta( get_the_ID(), '_advisor_phone', true ); ?></span>
                        </div>
                        <?php } ?>
                        <div class="advisor-image-for-mobile">
                        <?php $url = wp_get_attachment_url(get_post_thumbnail_id(), 'thumbnail'); ?>
                            <img src="<?php echo $url; ?>" alt="advisor">
                        </div>
                       
                        </div>
                        <div class="advisor-body">
                        
                        <?php
                            $certication =  get_post_meta( get_the_ID(), '_advisor_professional_certificate', true );
                            
                            if($certication != ''){  ?>
                                <div class="professional-certificates"><h2>Professional Certifications</h2>
                           <?php $certicates = explode(";",$certication);
                                    foreach( $certicates as  $certicate ) {
                                        echo "<p>{$certicate}</p>";
                                    } ?>
                        </div> <?php } ?>
                        <div class="about-title"><h2>About <?php echo get_post_meta( get_the_ID(), '_advisor_first_name', true ); ?> </h2></div>
                        <div class="advisor-desc">
                            <?php the_content(); ?>
                        </div>
                        </div>
                        
                    </div>
                    <div class="col-md-6 adviosr-image-for-desktop p-5">
                    <?php $url = wp_get_attachment_url(get_post_thumbnail_id(), 'thumbnail'); ?>
                        <img src="<?php echo $url; ?>" alt="advisor">
                    
                    </div>
                </div>
            </div>
       
</section>
<?php get_footer(); ?>