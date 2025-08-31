<?php
$categories = get_the_category();

if ($categories) {
    $button_text = 'Learn More';
    $category_ids = array();
    foreach ($categories as $category) {
        $category_ids[] = $category->term_id;
    }

    $args = array(
        'category__and' => $category_ids, // Only posts that belong to all specified categories
        'post__not_in' => array(get_the_ID()), // Exclude the current post
        'posts_per_page' => 3, // Number of related posts to display
        'ignore_sticky_posts' => 1,
        'orderby' => 'date', // Order by date to get the latest posts
        'order' => 'DESC',
    );

    $related_query = new WP_Query($args);

    if ($related_query->have_posts()) {
        ?>
        <div class="related-post">
            <h2 class="text-center mb-1">Related Articles</h2>
            <p class="text-center">YOU MIGHT ALSO LIKE</p>
            <div class="row justify-content-center">
                <?php
                while ($related_query->have_posts()) {
                    $related_query->the_post();

                    // Display related post information
                    ?>
                    <div class="col-md-4">
                        <a style="text-decoration: none;" class="img-hover-effect" aria-label="Read article" href="<?php the_permalink(); ?>">
                            <div class="card border-0">
                                <div class="image-parent tt">
                                    <?php
                                    $img_url = get_the_post_thumbnail_url(get_the_ID(), 'thumbnail');
                                    if ($img_url) {
                                        echo "<img src=\"{$img_url}\" class=\"card-img-top\" width=\"640\" height=\"360\" alt=\"post-thumbnail\">";
                                    } else {
                                        echo wp_get_attachment_image(get_post_thumbnail_id(get_the_ID()), 'thumbnail', '', ['class' => 'card-img-top']);
                                    }
                                    ?>
                                    <span class="cardTopLink"><?php echo $category->name; ?></span>
                                </div>
                                <div class="card-body">
                                    <h2 class="card-title"><?php the_title(); ?></h2>
                                    <p class="card-text" style="color: #212529;"><?php $excerpt = get_the_excerpt(); 
                                    $trimmed_excerpt = wp_trim_words($excerpt, 12); // Change 30 to the desired number of words
                                    echo $trimmed_excerpt;?></p>
                                    <p class="card-link"><?php echo $button_text; ?></p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <?php
                }
                ?>
            </div>
        </div>
        <?php
        wp_reset_postdata(); // Reset post data to the original query
    } else {
        //echo 'No related posts found.';
    }
}
?>