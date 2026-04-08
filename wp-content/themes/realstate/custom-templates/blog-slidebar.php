<?php /* Template Name: Blog Slidebar*/
get_header('innerpage');
?>
 <!-- Sidebar Page Container -->
    <div class="sidebar-page-container">
        <div class="auto-container">
            <div class="row clearfix">
                <!--Content Side-->
                <div class="content-side col-lg-8 col-md-12 col-sm-12">
                    <div class="blog-grid-view">
                        <div class="row">
                            <!-- News Block -->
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
                            <div class="news-block col-lg-6 col-md-6 col-sm-12">
                                <div class="inner-box">
                                    <div class="image-box">
                                        <figure class="image"><a href="blog-detail.html"><img src="<?php echo $blog_ft_thumb_img; ?>" alt=""></a></figure>
                                    </div>
                                    <div class="lower-content">
                                        <ul class="info">
                                            <li>by <span><?php the_author(); ?></span></li>
                                            <li><?php echo get_the_date('F j, Y'); ?></li>
                                        </ul>
                                        <h3><a href="blog-detail.html"><?php the_title(); ?></a></h3>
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
                    </div>
                    <?php wp_reset_postdata(); ?>
                </div>

                <!--Sidebar Side-->
                <div class="sidebar-side col-lg-4 col-md-12 col-sm-12">
                    <aside class="sidebar default-sidebar">

                        <!--search box-->
                        <!-- <div class="sidebar-widget sort-by">
                            <select class="custom-select-box">
                                <option>Sort By</option>
                                <option>Residential</option>
                                <option>Commercial</option>
                                <option>Industrial</option>
                                <option>Apartments</option>
                            </select>
                        </div> -->

                         <!-- Categories -->
                        <div class="sidebar-widget categories">
                            <div class="sidebar-title"><h2>Category Posts</h2></div>
                            <ul class="cat-list">
                                <?php $category_post = get_terms('category');
                                  foreach($category_post as $category_list){
                                ?>
                                <li><a href="#"><?php echo $category_list->name;?><span><?php echo $category_list->count; ?></span></a></li>
                                <?php } ?>
                            </ul>
                        </div>

                        <!-- Recent Properties -->
                        <div class="sidebar-widget recent-properties">
                            <div class="sidebar-title"><h2>Recent Post</h2></div>
                            <div class="widget-content">
                                <!-- Post -->
                                <?php 
                                    $args = array(
                                        'post_type' => 'post',
                                        'post_status' => 'publish',
                                        'orderby' => array('date' => 'desc'),
                                        'posts_per_page' => 4,
                                    );
                                    if($posts->have_posts()):
                                        while($posts->have_posts()): $posts->the_post();
                                            $blog_ft_thumb_img = wp_get_attachment_image_url
                                            (get_post_thumbnail_id(get_the_ID()),'full'); 
                                ?>
                                <article class="post">
                                    <div class="post-thumb">
                                        <a href="blog-detail.html">
                                            <img src="<?php echo $blog_ft_thumb_img; ?>" alt="">
                                            <!-- <span class="status">Rent</span> -->
                                        </a>
                                    </div>
                                    <!-- <span class="location">Lundon, UK</span> -->
                                    <h3><a href="blog-detail.html"><?php the_title(); ?></a></h3>
                                    <!-- <div class="price">$ 760,000</div> -->
                                </article>
                                <?php
                                    endwhile;
                                        wp_reset_query();
                                    endif; 
                                ?>

                            </div>
                        </div>

                                   
                    </aside>
                </div>
            </div>
        </div>
    </div>
    <!-- End Sidebar Container -->

<?php get_footer(); ?>