<?php /* Template Name: single page */
get_header("innerpage");
$get_the_id=get_the_ID();
?>
    <!-- Sidebar Page Container -->
    <div class="sidebar-page-container">
        <div class="auto-container">
            <?php while (have_posts()) : the_post();
            $post_id= $post->ID;
            $propertymetabox = get_field('propertymetabox');
            $essential_information=  $propertymetabox['essential_information'];                        
            $essential_information=  $propertymetabox['essential_information'];
            $home_amenities=  $propertymetabox['home_amenities'];
            $property_image=  $propertymetabox['property_image']['url'];
            $gallery_property= $propertymetabox['gallery'];
            $about_agent= $propertymetabox['about_agent'];
            // echo $post_id;
            // echo"<pre>";
            // print_r($propertymetabox);

            $property_status_category = wp_get_object_terms(get_the_ID(),'property_status_category',array("fields" => "names"));
            $property_type_category = wp_get_object_terms(get_the_ID(),'property_type_category',array("fields" => "names"));
            $property_feature_category = wp_get_object_terms(get_the_ID(),'property_feature_category',array("fields" => "names"));  
            ?>
            <div class="upper-info-box">
                <div class="row">
                    <div class="about-property col-lg-8 col-md-12 col-sm-12">
                        <h2><?php echo get_the_title();?></h2>
                        <div class="location"><i class="la la-map-marker"></i><?php echo $propertymetabox['address'];?></div>
                        <ul class="property-info clearfix">
                            <li><i class="flaticon-dimension"></i><?php echo $propertymetabox['sq_ft'];?> Sq-Ft</li>
                            <li><i class="flaticon-bed"></i><?php echo $propertymetabox['bedrooms'];?> Bedrooms</li>
                            <li><i class="flaticon-car"></i> <?php echo $propertymetabox['garage'];?> Garage</li>
                            <li><i class="flaticon-bathtub"></i> <?php echo $propertymetabox['bathroom'];?> Bathroom</li>
                        </ul>
                    </div>
                    <div class="price-column col-lg-4 col-md-12 col-sm-12">
                        <span class="title">Start From</span>
                        <div class="price"><?php echo $propertymetabox['price'];?></div>
                        <span class="status">For <?php echo $property_status_category[0]; ?></span>
                    </div>
                </div>
            </div>
            <div class="row clearfix">
                <!--Content Side-->
                <div class="content-side col-lg-8 col-md-12 col-sm-12">
                    <div class="property-detail">
                        <div class="upper-box">
                            <div class="carousel-outer">
                                <ul class="image-carousel owl-carousel owl-theme">
                                    <?php foreach($gallery_property as $gallery_img){ ?>
                                    <li><a href="images/resource/property-detail.jpg" class="lightbox-image" title="Image Caption Here"><img src="<?php echo $gallery_img['property_gallery']['url']?>" alt=""></a></li>
                                    <?php } ?>
                                </ul>
                                
                                <ul class="thumbs-carousel owl-carousel owl-theme">
                                    <?php foreach($gallery_property as $gallery_img){ ?>
                                    <li><img src="<?php echo $gallery_img['property_gallery']['url']?>" alt=""></li>
                                    <?php } ?>
                                    
                                </ul>
                            </div>
                        </div>

                        <div class="lower-content">
                            <h4>Descripation</h4>
                            <!-- <p>Fantastic One Bedroom Facing East In This Amazing Trump Place Doorman Building. There Is A Large Kitchen, Washer And Dryer, Great Light And Plenty Of Closet Space. In Addition, There Are Amazing Custom Made ‘Built Ins’ In The Living Room Providing Plenty Of Storage. The Building Has A Gym, Pool, Children’s Room, Valet Services, Full Time Concierge And Doorman.</p>
                            <blockquote>Main bath has been remodeled including a large shower with a tiled sitting bench. Back yard patio includes no-maintenance cover with built in lights. extra storage inside and out.</blockquote>
                            <p>Short sale approved at $440,000!! home with remodeled kitchen, upgraded cabinets and counterto1ps, open floorplan with spacious layout including a huge separate family room. New windows and newer roof, new airconditioning, fully permitted additonal square footage to the original home. This is a beauty. Huge master with separate sitting/dressing area that would make a perfect nursery.Bonus walk in storage closet in family room.</p> -->
                            <?php echo get_the_content(); ?>
                        </div>

                        <!-- Property Features -->
                        <div class="property-features">
                            <h4>Essential Information</h4>
                            <?php echo $essential_information; ?>
                        </div>

                        <!-- Property Features -->
                        <div class="property-features">
                            <h4>Home Amenities</h4>
                            <?php echo $home_amenities ?>
                        </div>
                    </div>
                </div>

                <!--Sidebar Side-->
                <div class="sidebar-side col-lg-4 col-md-12 col-sm-12">
                    <aside class="sidebar default-sidebar">

                        <!-- Agent Widget -->
                        <div class="sidebar-widget agent-widget">
                            <div class="sidebar-title"><h2>About Agent</h2></div>
                            <div class="widget-content">
                                <div class="image-box">
                                    <figure class="image"><img src="<?php echo $about_agent['agent_image']['url']?>" alt=""></figure>
                                </div>
                                <div class="info-box">
                                    <h4 class="name"><?php echo $about_agent['agent_name']?></h4>
                                    <span class="designation"><?php echo $about_agent['agent_title']?></span>
                                    <ul class="contact-info">
                                        <li><strong>Phone:</strong><?php echo $about_agent['agent_phone_number']?></li>
                                        <li><strong>Email:</strong> <?php echo $about_agent['agent_email_address']?></li>
                                    </ul>
                                </div>
                            </div>
                        </div>     
                    </aside>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
    <!-- End Sidebar Container -->
<?php
get_footer();
?>
</div>