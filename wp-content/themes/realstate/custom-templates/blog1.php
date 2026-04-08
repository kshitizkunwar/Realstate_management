<?php /* Template Name: Blog */
get_header('innerpage');
?>
    <!-- Blog Section -->
    <section class="blog-section">
        <div class="auto-container">
            <div class="row">
                <!-- News Block -->
                 <?php 
                $args = array(
                    'post_type' => 'post',
                    'post_status' => 'publish',
                    'orderby' => array('date' => 'desc'),
                    'posts_per_page' => 9,
                );
                $posts = new WP_Query($args); 
                if($posts->have_posts()):
                    while($posts->have_posts()): $posts->the_post();
                    $blog_ft_thumb_img = wp_get_attachment_image_url(get_post_thumbnail_id(get_the_ID()),'full'); 
                ?>

                <!-- News Block -->
                <div class="news-block col-lg-4 col-md-6 col-sm-12">
                    <div class="inner-box">
                        <div class="image-box">
                            <figure class="image"><a href="blog-detail.html"><img src="<?php echo $blog_ft_thumb_img ?>" alt=""></a></figure>
                        </div>
                        <div class="lower-content">
                            <ul class="info">
                                <li>by <span><?php echo get_the_author();?></span></li>
                                <li><?php echo get_the_date('F j,Y'); ?></li>
                            </ul>
                            <h3><a href="blog-detail.html"><?php echo get_the_title();?></a></h3>
                        </div>
                    </div>
                </div>
            
            <?php
                endwhile;
                wp_reset_query();
                endif; 
            ?>
            </div>

            <!-- Pagination -->
            <div class="styled-pagination">
                <ul class="clearfix">
                    <li class="prev"><a href="#"><span>Prev</span></a></li>
                    <li><a href="#"><span>1</span></a></li>
                    <li class="active"><a href="#"><span>2</span></a></li>
                    <li><a href="#"><span>3</span></a></li>
                    <li><a href="#"><span>4</span></a></li>
                    <li class="next"><a href="#"><span>Next</span></a></li>
                </ul>
            </div>
        </div>
    </section>
    <!--End Blog Section -->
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
<?php
get_footer();
?>