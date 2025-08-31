<?php /* Template Name: Blank Page */ ?>

<?php get_header(); ?>

<!-- RESOURCES -SEC -->
<section class="resources-sec letschat">
    <div class="container">
        <div class="row">
            <div class="offset-md-1 col-md-10">
               <div class="contactInner">
                 <h1>
                     <?php the_title(); ?>
                 </h1>  
                 <div class="pt-5">
                      <?php
                           the_content();
                           wp_link_pages(
                              array(
                                   'before'   => '<nav class="page-links" aria-label="' . esc_attr__( 'Page', 'mycustom' ) . '">',
                                   'after'    => '</nav>',
                                   /* translators: %: Page number. */
                                   'pagelink' => esc_html__( 'Page %', 'mycustom' ),
                                   )
                              );
                       ?>
                  </div>
                </div>
            </div>
        </div>
    </div>
</section>
 
<?php get_footer(); ?>