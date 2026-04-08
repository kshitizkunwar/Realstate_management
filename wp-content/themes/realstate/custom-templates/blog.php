<?php /* Template Name: Blog */
get_header('innerpage');
?>

<!-- Blog Section -->
<section class="blog-section">
    <div class="auto-container">
        <div class="row">

        <?php 
        $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;

        $args = array(
            'post_type'      => 'post',
            'post_status'    => 'publish',
            'orderby'        => 'date',
            'order'          => 'DESC',
            'posts_per_page' => 9,
            'paged'          => $paged
        );

        $posts = new WP_Query($args); 

        if($posts->have_posts()):
            while($posts->have_posts()): $posts->the_post();

            $blog_ft_thumb_img = wp_get_attachment_image_url(
                get_post_thumbnail_id(get_the_ID()),
                'full'
            );
        ?>

            <!-- News Block -->
            <div class="news-block col-lg-4 col-md-6 col-sm-12">
                <div class="inner-box">
                    <div class="image-box">
                        <figure class="image">
                            <a href="<?php the_permalink(); ?>">
                                <img src="<?php echo $blog_ft_thumb_img; ?>" alt="">
                            </a>
                        </figure>
                    </div>

                    <div class="lower-content">
                        <ul class="info">
                            <li>by <span><?php the_author(); ?></span></li>
                            <li><?php echo get_the_date('F j, Y'); ?></li>
                        </ul>

                        <h3>
                            <a href="<?php the_permalink(); ?>">
                                <?php the_title(); ?>
                            </a>
                        </h3>
                    </div>
                </div>
            </div>

        <?php 
            endwhile;
        else:
            echo "<p>No posts found.</p>";
        endif;
        ?>

        </div>

        <!-- Pagination -->
        <div class="styled-pagination">
            <ul class="clearfix">
        
            <?php
            $links = paginate_links(array(
                'total'      => $posts->max_num_pages,
                'current'    => $paged,
                'prev_text'  => 'Prev',
                'next_text'  => 'Next',
                'type'       => 'array'
            ));
        
            if($links){
                foreach($links as $link){
        
                    if(strpos($link, 'current') !== false){
                        echo '<li class="active">'.$link.'</li>';
                    } else {
                        echo '<li>'.$link.'</li>';
                    }
        
                }
            }
            ?>
        
            </ul>
        </div>
        <?php wp_reset_postdata(); ?>

    </div>
</section>
<!--End Blog Section-->
<!--Clients Section-->
    <section class="clients-section style-three">
        <div class="auto-container">
            <div class="sponsors-outer">
                <!--Sponsors Carousel-->
                <ul class="sponsors-carousel owl-carousel owl-theme">
                    <li class="slide-item"><figure class="image-box"><a href="#"><img src="images/clients/1.png" alt=""></a></figure></li>
                    <li class="slide-item"><figure class="image-box"><a href="#"><img src="images/clients/2.png" alt=""></a></figure></li>
                    <li class="slide-item"><figure class="image-box"><a href="#"><img src="images/clients/3.png" alt=""></a></figure></li>
                    <li class="slide-item"><figure class="image-box"><a href="#"><img src="images/clients/4.png" alt=""></a></figure></li>
                    <li class="slide-item"><figure class="image-box"><a href="#"><img src="images/clients/1.png" alt=""></a></figure></li>
                    <li class="slide-item"><figure class="image-box"><a href="#"><img src="images/clients/2.png" alt=""></a></figure></li>
                    <li class="slide-item"><figure class="image-box"><a href="#"><img src="images/clients/3.png" alt=""></a></figure></li>
                    <li class="slide-item"><figure class="image-box"><a href="#"><img src="images/clients/4.png" alt=""></a></figure></li>
                </ul>
            </div>
        </div>
    </section>
    <!--End Clients Section--> 

<?php get_footer(); ?>
