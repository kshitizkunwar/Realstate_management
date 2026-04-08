<?php /* Template Name: property-modern-view page */
get_header("innerpage");
?>
    <!-- Propery Modern View -->
    <section class="property-modern-view">
        <div class="auto-container">
            <?php
            $args= array(
                'post_type' => 'real_state',
                'tax_query' => array(
                    array(
                        'taxonomy'=> 'property_status_category',
                        'field'=>'slug',
                        'terms'=>'sale',
                    ),
                ),
                'posts_per_page' => -1,
            );
            $query = new wp_Query($args);

            if ($query->have_posts()):
                while($query->have_posts()): $query->the_post();
                $propertymetabox = get_field("propertymetabox", get_the_ID());
                $property_status_category = wp_get_object_terms(get_the_ID(),'property_status_category',array("fields" => "names"));
                $class = ($query->current_post % 2 == 1) ? 'style-two':'';
                // echo '<pre>';
                // print_r($query);
            ?>
            <!-- Property Block -->
            <div class="property-block-four <?php echo $class; ?>">
                <div class="row">
                    <div class="image-column col-lg-6 col-md-12 col-sm-12">
                        <div class="inner-column">
                            <figure class="image"><a href="<?php echo get_template_directory_uri(); ?>/assets/images/resource/property-9.jpg" class="lightbox-image" data-fancybox="properties"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/resource/property-9.jpg" alt=""></a></figure>
                        </div>
                    </div>

                    <div class="content-column col-lg-6 col-md-12 col-sm-12">
                        <div class="inner-column">
                            <span class="status"><?php echo  $property_status_category[0]; ?></span>
                            <h3><a href="property-detail.html"><?php echo get_the_title(); ?></a></h3>
                            <div class="thumb"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/resource/thumb-11.jpg" alt=""></div>
                            <div class="price"><i class="la la-money"></i><?php echo $propertymetabox['price']; ?></div>
                            <div class="location"><i class="la la-map-marker"></i><?php echo $propertymetabox['address']; ?></div>
                            <div class="text"><?php echo get_the_content(); ?></div>
                            <ul class="property-info clearfix">
                                <li><i class="flaticon-dimension"></i><?php echo $propertymetabox['sq_ft']; ?> Sq-Ft</li>
                                <li><i class="flaticon-bed"></i><?php echo $propertymetabox['bedrooms']; ?> Bedrooms</li>
                                <li><i class="flaticon-car"></i><?php echo $propertymetabox['garage']; ?> Garage</li>
                                <li><i class="flaticon-bathtub"></i><?php echo $propertymetabox['bathroom']; ?> Bathroom</li>
                            </ul>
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
            <!-- Property Block -->
            <!-- <div class="property-block-four style-two">
                <div class="row">
                    <div class="image-column col-lg-6 col-md-12 col-sm-12">
                        <div class="inner-column">
                            <figure class="image"><a href="<?php echo get_template_directory_uri(); ?>/assets/images/resource/property-10.jpg" class="lightbox-image" data-fancybox="properties"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/resource/property-10.jpg" alt=""></a></figure>
                        </div>
                    </div>

                    <div class="content-column col-lg-6 col-md-12 col-sm-12">
                        <div class="inner-column">
                            <span class="status">For Sale</span>
                            <h3><a href="property-detail.html">Independent Apartment With Modern Design</a></h3>
                            <div class="thumb"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/resource/thumb-12.jpg" alt=""></div>
                            <div class="price"><i class="la la-money"></i> $ 356,564</div>
                            <div class="location"><i class="la la-map-marker"></i> Orland Park, IL 35785, Chicago, United State</div>
                            <div class="text">Temporibus autem quibusdam et aut officiis debitis is aut rerum necessitatibus saepes eveniet ut etes seo lage voluptates repudiandae sint et molestiae non mes for Creating futures through building pres Creating preservation etes quibusdam.</div>
                            <ul class="property-info clearfix">
                                <li><i class="flaticon-dimension"></i> 356 Sq-Ft</li>
                                <li><i class="flaticon-bed"></i> 4 Bedrooms</li>
                                <li><i class="flaticon-car"></i> 2 Garage</li>
                                <li><i class="flaticon-bathtub"></i> 3 Bathroom</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div> -->

            <!-- Property Block -->
            <!-- <div class="property-block-four">
                <div class="row">
                    <div class="image-column col-lg-6 col-md-12 col-sm-12">
                        <div class="inner-column">
                            <figure class="image"><a href="<?php echo get_template_directory_uri(); ?>/assets/images/resource/property-11.jpg" class="lightbox-image" data-fancybox="properties"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/resource/property-11.jpg" alt=""></a></figure>
                        </div>
                    </div>

                    <div class="content-column col-lg-6 col-md-12 col-sm-12">
                        <div class="inner-column">
                            <span class="status">For Sale</span>
                            <h3><a href="property-detail.html">Independent Apartment With Modern Design</a></h3>
                            <div class="thumb"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/resource/thumb-13.jpg" alt=""></div>
                            <div class="price"><i class="la la-money"></i> $ 356,564</div>
                            <div class="location"><i class="la la-map-marker"></i> Orland Park, IL 35785, Chicago, United State</div>
                            <div class="text">Temporibus autem quibusdam et aut officiis debitis is aut rerum necessitatibus saepes eveniet ut etes seo lage voluptates repudiandae sint et molestiae non mes for Creating futures through building pres Creating preservation etes quibusdam.</div>
                            <ul class="property-info clearfix">
                                <li><i class="flaticon-dimension"></i> 356 Sq-Ft</li>
                                <li><i class="flaticon-bed"></i> 4 Bedrooms</li>
                                <li><i class="flaticon-car"></i> 2 Garage</li>
                                <li><i class="flaticon-bathtub"></i> 3 Bathroom</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div> -->

            <!-- Property Block -->
            <!-- <div class="property-block-four style-two">
                <div class="row">
                    <div class="image-column col-lg-6 col-md-12 col-sm-12">
                        <div class="inner-column">
                            <figure class="image"><a href="<?php echo get_template_directory_uri(); ?>/assets/images/resource/property-12.jpg" class="lightbox-image" data-fancybox="properties"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/resource/property-12.jpg" alt=""></a></figure>
                        </div>
                    </div>

                    <div class="content-column col-lg-6 col-md-12 col-sm-12">
                        <div class="inner-column">
                            <span class="status">For Sale</span>
                            <h3><a href="property-detail.html">Independent Apartment With Modern Design</a></h3>
                            <div class="thumb"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/resource/thumb-11.jpg" alt=""></div>
                            <div class="price"><i class="la la-money"></i> $ 356,564</div>
                            <div class="location"><i class="la la-map-marker"></i> Orland Park, IL 35785, Chicago, United State</div>
                            <div class="text">Temporibus autem quibusdam et aut officiis debitis is aut rerum necessitatibus saepes eveniet ut etes seo lage voluptates repudiandae sint et molestiae non mes for Creating futures through building pres Creating preservation etes quibusdam.</div>
                            <ul class="property-info clearfix">
                                <li><i class="flaticon-dimension"></i> 356 Sq-Ft</li>
                                <li><i class="flaticon-bed"></i> 4 Bedrooms</li>
                                <li><i class="flaticon-car"></i> 2 Garage</li>
                                <li><i class="flaticon-bathtub"></i> 3 Bathroom</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div> -->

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
    </section>
    <!--End Propery Modern View -->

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