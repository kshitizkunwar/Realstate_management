<?php /* Template Name: property list view page */
get_header("innerpage");
?>
   <!-- Sidebar Page Container -->
    <div class="sidebar-page-container">
        <div class="auto-container">
            <div class="row clearfix">
                <!--Content Side-->
                <div class="content-side col-lg-8 col-md-12 col-sm-12">
                    <div class="property-list-view">
                        <div class="upper-box clearfix">
                            <div class="sec-title">
                                <span class="title">FIND YOUR HOUSE IN YOUR CITY</span>
                                <h2>PROPERTY LIST</h2>
                            </div>

                            <ul class="filter-options">
                                <li class="active"><a href="property-list-view.html"><span class="la la-th-list"></span></a></li>
                                <li><a href="property-grid-view.html"><span class="la la-th-large"></span></a></li>
                            </ul>
                        </div>

                        <?php
                            $args= array(
                            'post_type' => 'real_state', 
                            'posts_per_page' => -1,
                            );
                            $query = new wp_Query($args);
                            if ($query->have_posts()):
                                while($query->have_posts()): $query->the_post();
                                
                                $property_terms = wp_get_post_terms(get_the_ID(),'property_type_category');
                                $property_termslug='';
                                foreach($property_terms as $property_term){
                                    $property_termslug .= $property_term->name .'';
                                }
                                
                                $propertymetabox = get_field("propertymetabox", get_the_ID());
                                $property_status_category = wp_get_object_terms(get_the_ID(),'property_status_category',array("fields" => "names"));
                                $property_feature_category = wp_get_object_terms(get_the_ID(),'property_feature_category',array("fields" => "names"));

                            ?>
                        <!-- Property Block -->
                        <div class="property-block-three">
                            <div class="inner-box">
                                <div class="row clearfix">
                                    <div class="column col-xl-6 col-lg-12 col-md-12 col-sm-12">
                                        <div class="image-box">
                                            <figure class="image"><img src="<?php echo $propertymetabox['property_image']['url']; ?>" alt=""></figure>
                                            <span class="for">FOR <?php echo $property_status_category[0]; ?></span>
                                            <?php if(!empty($property_feature_category[0])):?>
                                            <span class="featured"><?php echo $property_feature_category[0]; ?></span>
                                            <?php endif;?>
                                            <ul class="option-box">
                                                <li><a href="images/resource/property-1.jpg" class="lightbox-image" data-fancybox="property"><i class="la la-camera"></i></a></li>
                                                <li><a href="#"><i class="la la-heart"></i></a></li>
                                                <li><a href="#"><i class="la la-retweet"></i></a></li>
                                            </ul>
                                            <ul class="info clearfix">
                                                <li><a href="properties.html"><i class="la la-calendar-minus-o"></i>2 Years Ago</a></li>
                                            </ul>
                                        </div>
                                    </div>

                                    <div class="column col-xl-6 col-lg-12 col-md-12 col-sm-12">
                                        <div class="lower-content">
                                            <ul class="tags">
                                                <li> <?php echo $property_termslug; ?></li>
                                            </ul>
                                            <div class="thumb"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/resource/thumb-5.jpg" alt=""></div>
                                            <h3><a href="property-detail.html"><?php echo get_the_title(); ?></a></h3>
                                            <div class="lucation"><i class="la la-map-marker"></i><?php echo $propertymetabox['address']; ?></div>
                                            <ul class="property-info clearfix">
                                                <li><i class="flaticon-dimension"></i><?php echo $propertymetabox['sq_ft']; ?> Sq-Ft</li>
                                                <li><i class="flaticon-bed"></i><?php echo $propertymetabox['bedrooms']; ?> Bedrooms</li>
                                                <li><i class="flaticon-car"></i><?php echo $propertymetabox['garage']; ?> Garage</li>
                                                <li><i class="flaticon-bathtub"></i><?php echo $propertymetabox['bathroom']; ?> Bathroom</li>
                                            </ul>
                                            <div class="property-price clearfix">
                                                <div class="read-more"><a href="property-detail.html" class="theme-btn">More Detail</a></div>
                                                <div class="price"><?php echo $propertymetabox['price']; ?></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php 
                             endwhile;
                             wp_reset_postdata();
                         else:
                                 echo '<p> no properties found.</p>';
                         endif;
                             ?>
                        <!-- Load More -->
                        <div class="load-more-btn text-center">
                            <a href="#" class="theme-btn btn-style-two">Load More</a>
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
                </div>

                <!--Sidebar Side-->
                <div class="sidebar-side col-lg-4 col-md-12 col-sm-12">
                    <aside class="sidebar default-sidebar">
                        <?php 
                        // $property_terms = wp_get_post_terms(get_the_ID(),'property_type_category');
                        $property_terms = get_terms('property_type_category');
        
                        ?>
                        <!--search box-->
                        <div class="sidebar-widget sort-by">
                            <select class="custom-select-box">
                                <option>Sort By</option> 
                                <!-- $property_termslug=''; -->
                             <?php foreach($property_terms as $property_term){ ?>
                            <!-- // $property_termslug .= $property_term->name .''; -->
                                <option><?php echo $property_term->name; ?></option>
                                <?php } ?>
                            </select>
                        </div>

                         <!-- Categories -->
                        <!-- <div class="sidebar-widget categories">
                            <div class="sidebar-title"><h2>Category Properties</h2></div>
                            <ul class="cat-list">
                                <li><a href="#">Apartments <span>22</span></a></li>
                                <li><a href="#">Villas <span>45</span></a></li>
                                <li><a href="#">Open Houses <span>62</span></a></li>
                                <li><a href="#">Offices <span>70</span></a></li>
                                <li><a href="#">Residentals <span>90</span></a></li>
                                <li><a href="#">Co-Working <span>65</span></a></li>
                                <li><a href="#">Flat <span>48</span></a></li>
                                <li><a href="#">Cottage <span>24</span></a></li>
                            </ul>
                        </div> -->

                        <div class="sidebar-widget categories">
                            <div class="sidebar-title"><h2>Category Property</h2></div>
                            <ul class="cat-list">
                                <?php $category_post = get_terms('property_type_category');
                                  foreach($category_post as $category_list){
                                ?>
                                <li><a href="#"><?php echo $category_list->name;?><span><?php echo $category_list->count; ?></span></a></li>
                                <?php } ?>
                            </ul>
                        </div>

                        <!-- Recent Properties -->
                        <div class="sidebar-widget recent-properties">
                            <div class="sidebar-title"><h2>Recent Properties</h2></div>
                            <div class="widget-content">
                                <?php 
                                    $args = array(
                                        'post_type' => 'real_state',
                                        // 'post_status' => 'publish',
                                        'orderby' => array('date' => 'desc'),
                                        'posts_per_page' => 4,
                                    );
                                    $posts= new wp_Query($args);
                                    if($posts->have_posts()):
                                        while($posts->have_posts()):
                                            $posts->the_post();
                                            $propertymetabox = get_field("propertymetabox", get_the_ID());
                                            $property_status_category = wp_get_object_terms(get_the_ID(),'property_status_category',array("fields" => "names"));
                                            $property_thumb_img = wp_get_attachment_image_url(get_post_thumbnail_id(get_the_ID()),'full'); 
                                ?>
                                <!-- Post -->
                                <article class="post">
                                    <div class="post-thumb">
                                        <a href="blog-detail.html">
                                            <img src="<?php echo $propertymetabox['property_image']['url']; ?>" alt="">
                                            <span class="status"><?php echo $property_status_category[0]; ?></span>
                                        </a>
                                    </div>
                                    <span class="location"><?php echo $propertymetabox['address']; ?></span>
                                    <h3><a href="blog-detail.html"></a><?php echo get_the_title(); ?></h3>
                                    <div class="price"><?php echo $propertymetabox['price']; ?></div>
                                </article>
                                 <?php
                                    endwhile;
                                        wp_reset_query();
                                    endif; 
                                ?>
                                <!-- Post -->
                                <!-- <article class="post">
                                    <div class="post-thumb">
                                        <a href="blog-detail.html">
                                            <img src="images/resource/property-thumb-2.jpg" alt="">
                                            <span class="status">Rent</span>
                                        </a>
                                    </div>
                                    <span class="location">Lundon, UK</span>
                                    <h3><a href="blog-detail.html">Laxury Balles Villa</a></h3>
                                    <div class="price">$ 760,000</div>
                                </article> -->

                                <!-- Post -->
                                <!-- <article class="post">
                                    <div class="post-thumb">
                                        <a href="blog-detail.html">
                                            <img src="images/resource/property-thumb-3.jpg" alt="">
                                            <span class="status hot">hot</span>
                                        </a>
                                    </div>
                                    <span class="location">Lundon, UK</span>
                                    <h3><a href="blog-detail.html">Laxury Balles Villa</a></h3>
                                    <div class="price">$ 760,000</div>
                                </article> -->

                                <!-- Post -->
                                <!-- <article class="post">
                                    <div class="post-thumb">
                                        <a href="blog-detail.html">
                                            <img src="images/resource/property-thumb-4.jpg" alt="">
                                            <span class="status">Rent</span>
                                        </a>
                                    </div>
                                    <span class="location">Lundon, UK</span>
                                    <h3><a href="blog-detail.html">Laxury Balles Villa</a></h3>
                                    <div class="price">$ 760,000</div>
                                </article> -->
                            </div>
                        </div>

                                   
                    </aside>
                </div>
            </div>
        </div>
    </div>
    <!-- End Sidebar Container -->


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