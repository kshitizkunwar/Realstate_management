<?php /* Template Name: About page */
get_header("innerpage");
?>
    <!-- About Us -->
    <?php 
    $property_type_section= get_field("property_type_section");
    $property_type = $property_type_section['property_type'];
    ?>
    <section class="about-us style-two">
        <div class="auto-container">
            <div class="row">
                <!-- Info Column -->
                <div class="info-column col-lg-6 col-md-12 col-sm-12">
                    <div class="inner-column">
                        <div class="sec-title">
                            <span class="title"><?php echo $property_type_section['subtitle']; ?></span>
                            <h2><?php echo $property_type_section['title']; ?></h2>
                        </div>

                        <div class="text"><?php echo $property_type_section['description']; ?></div>

                        <div class="row features">
                            <!-- Feature Block -->
                            <?php foreach($property_type as $property_section):?>
                            <div class="feature-block col-lg-6 col-md-6 col-sm-12">
                                <div class="inner-box">
                                    <?php echo $property_section['icon'];?>
                                    <h4><a href="about.html"><?php echo $property_section['title'];?></a></h4>
                                    <div class="text"><?php echo $property_section['description'];?></div>
                                </div>
                            </div>
                            <?php endforeach;?>
                            <!-- Feature Block -->
                            <!-- <div class="feature-block col-lg-6 col-md-6 col-sm-12">
                                <div class="inner-box">
                                    <span class="icon flaticon-rent"></span>
                                    <h4><a href="about.html">REnt Property</a></h4>
                                    <div class="text">We have the best properties Sale, Buy, and Rent Dealers.</div>
                                </div>
                            </div> -->

                            <!-- Feature Block -->
                            <!-- <div class="feature-block col-lg-6 col-md-6 col-sm-12">
                                <div class="inner-box">
                                    <span class="icon flaticon-house-5"></span>
                                    <h4><a href="about.html">Real Estate Kit</a></h4>
                                    <div class="text">We have the best properties Sale, Buy, and Rent Dealers.</div>
                                </div>
                            </div> -->

                            <!-- Feature Block -->
                            <!-- <div class="feature-block col-lg-6 col-md-6 col-sm-12">
                                <div class="inner-box">
                                    <span class="icon flaticon-apartment"></span>
                                    <h4><a href="about.html">Sale Property</a></h4>
                                    <div class="text">We have the best properties Sale, Buy, and Rent Dealers.</div>
                                </div>
                            </div> -->
                        </div>
                    </div>
                </div>

                <!-- Video Column -->
                <div class="video-column col-lg-6 col-md-12 col-sm-12">
                    <div class="inner-column">
                        <div class="video-box">
                            <figure class="image"><img src="<?php echo  $property_type_section['image']['url']; ?>" alt=""></figure>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- About Us -->

    <?php 
    $counter_section=get_field("counter_section");
    $counter_information = $counter_section['counter_information'];
    ?>
    
    <!-- Fun Fact -->
    <section class="fun-facts-section" style="background-image:url(<?php echo $counter_section['video_background_image']['url'];?>);">
        <div class="auto-container">
            <div class="video-box">
                 <figure class="image"><img src="<?php echo $counter_section['counter_background_image']['url'];?>" alt="">
                    <a href="<?php echo $counter_section['video_url'];?>" class="link" data-fancybox="gallery" data-caption=""><span class="icon flaticon-play-button-3"></span></a>
                </figure>
            </div>

            <div class="fun-facts">
                <div class="row clearfix">
                    <?php foreach($counter_information as $counter):?>
                    <!--Column-->
                    <div class="column count-box col-lg-3 col-md-6 col-sm-12">
                        <div class="content">
                            <!-- <div class="icon-box"><span class="la la-home"></span></div> -->
                            <?php echo $counter['icon'];?>
                            <div class="count-outer count-box">
                                <span class="count-text" data-speed="3000" data-stop="<?php echo $counter['number'];?>"> 0</span>
                            </div>
                            <div class="counter-title"><?php echo $counter['title'];?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    

                    <!--Column-->
                    <!-- <div class="column count-box col-lg-3 col-md-6 col-sm-12">
                        <div class="content">
                            <div class="icon-box"><span class="la la-th-list"></span></div>
                            <div class="count-outer count-box">
                                <span class="count-text" data-speed="2000" data-stop="470">0 </span>
                            </div>
                            <div class="counter-title">Daily Listings</div>
                        </div>
                    </div> -->
                    

                    <!--Column-->
                    <!-- <div class="column count-box col-lg-3 col-md-6 col-sm-12">
                        <div class="content">
                            <div class="icon-box"><span class="la la-user-secret"></span></div>
                            <div class="count-outer count-box">
                                <span class="count-text" data-speed="2000" data-stop="250">0 </span>
                            </div>
                            <div class="counter-title">Expert Agents</div>
                        </div>
                    </div> -->
                    
                    <!--Column-->
                    <!-- <div class="column count-box col-lg-3 col-md-6 col-sm-12">
                        <div class="content">
                            <div class="icon-box"><span class="la la-trophy"></span></div>
                            <div class="count-outer count-box">
                                <span class="count-text" data-speed="3000" data-stop="200">0 </span>
                            </div>
                            <div class="counter-title">Won Awards</div>
                        </div>
                    </div> -->
                </div>
            </div>
        </div>
    </section>
    <!-- End Fun Fact -->


    <?php 
    $property_service= get_field("property_service");
    $property_service_information =  $property_service['property_service_information'];
    ?>
    <!-- Services Section -->
    <section class="services-section">
        <div class="auto-container">
            <div class="sec-title">
                <span class="title"><?php echo $property_service['subtitle']; ?></span>
                <h2><?php echo $property_service['title']; ?></h2>
            </div>

            <div class="row">
                <!-- Service Block -->
                <?php foreach($property_service_information as $property_service_info):?>
                <div class="service-block col-lg-4 col-md-6 col-sm-12">
                    <div class="inner-box">
                        <?php echo $property_service_info['icon'];?>
                        <h4><a href="property-detail.html"><?php echo $property_service_info['title'];?></a></h4>
                        <div class="text"><?php echo $property_service_info['description'];?></div>
                        <div class="link-box"><a href="property-detail.html"><?php echo $property_service_info['read_more'];?></a></div>
                    </div>
                </div>
                <?php endforeach;?>

                <!-- Service Block -->
                <!-- <div class="service-block col-lg-4 col-md-6 col-sm-12">
                    <div class="inner-box">
                        <div class="icon-box"><span class="icon flaticon-apartment-1"></span></div>
                        <h4><a href="property-detail.html">apartments</a></h4>
                        <div class="text">Nonec pede justo fringilla vel aliquet nec vulputate eget arcu in enim justo rhoncus ut imperdiet venenatis vitae justo.</div>
                        <div class="link-box"><a href="property-detail.html">Read More</a></div>
                    </div>
                </div> -->

                <!-- Service Block -->
                <!-- <div class="service-block col-lg-4 col-md-6 col-sm-12">
                    <div class="inner-box">
                        <div class="icon-box"><span class="icon flaticon-urban"></span></div>
                        <h4><a href="property-detail.html">Commercial</a></h4>
                        <div class="text">Nonec pede justo fringilla vel aliquet nec vulputate eget arcu in enim justo rhoncus ut imperdiet venenatis vitae justo.</div>
                        <div class="link-box"><a href="property-detail.html">Read More</a></div>
                    </div>
                </div> -->

                <!-- Service Block -->
                <!-- <div class="service-block col-lg-4 col-md-6 col-sm-12">
                    <div class="inner-box">
                        <div class="icon-box"><span class="icon flaticon-house-1"></span></div>
                        <h4><a href="property-detail.html">Renting & Selling</a></h4>
                        <div class="text">Nonec pede justo fringilla vel aliquet nec vulputate eget arcu in enim justo rhoncus ut imperdiet venenatis vitae justo.</div>
                        <div class="link-box"><a href="property-detail.html">Read More</a></div>
                    </div>
                </div> -->

                <!-- Service Block -->
                <!-- <div class="service-block col-lg-4 col-md-6 col-sm-12">
                    <div class="inner-box">
                        <div class="icon-box"><span class="icon flaticon-settings-2"></span></div>
                        <h4><a href="property-detail.html">Management</a></h4>
                        <div class="text">Nonec pede justo fringilla vel aliquet nec vulputate eget arcu in enim justo rhoncus ut imperdiet venenatis vitae justo.</div>
                        <div class="link-box"><a href="property-detail.html">Read More</a></div>
                    </div>
                </div> -->

                <!-- Service Block -->
                <!-- <div class="service-block col-lg-4 col-md-6 col-sm-12">
                    <div class="inner-box">
                        <div class="icon-box"><span class="icon flaticon-file-1"></span></div>
                        <h4><a href="property-detail.html">Property Listing</a></h4>
                        <div class="text">Nonec pede justo fringilla vel aliquet nec vulputate eget arcu in enim justo rhoncus ut imperdiet venenatis vitae justo.</div>
                        <div class="link-box"><a href="property-detail.html">Read More</a></div>
                    </div>
                </div> -->
            </div>
        </div>
    </section>
    <!--End Services Section -->

     <!-- Process Section -->
    <?php 
    $work_process= get_field("work_process");
    $work_information_information=$work_process['work_information_information'];
    ?>
    <section class="process-section" style="background-image: url(<?php echo $work_process['background_image']; ?>);">
        <div class="auto-container">
            <div class="sec-title light">
                <span class="title"><?php echo $work_process['subtitle']; ?></span>
                <h2><?php echo $work_process['title']; ?></h2>
            </div>

            <div class="row">
                <!-- Process Block -->
                <?php foreach($work_information_information as $work_information_info):?>
                <div class="process-block col-lg-3 col-md-6 col-sm-12">
                    <div class="inner-box">
                        <?php echo $work_information_info['icon'];?>
                        <h4><a href="about.html"><?php echo $work_information_info['title'];?></a></h4>
                        <div class="text"><?php echo $work_information_info['description'];?></div>
                    </div>
                </div>
                <?php endforeach;?>

                <!-- Process Block -->
                <!-- <div class="process-block col-lg-3 col-md-6 col-sm-12">
                    <div class="inner-box">
                        <div class="icon-box"><span class="la la-building-o"></span></div>
                        <h4><a href="about.html">Choose Location</a></h4>
                        <div class="text">You Meet our agent and decuse your property Demand</div>
                    </div>
                </div> -->

                <!-- Process Block -->
                <!-- <div class="process-block col-lg-3 col-md-6 col-sm-12">
                    <div class="inner-box">
                        <div class="icon-box"><span class="la la-map-marker"></span></div>
                        <h4><a href="about.html">Select Your Property</a></h4>
                        <div class="text">You Meet our agent and decuse your property Demand</div>
                    </div>
                </div> -->

                <!-- Process Block -->
                <!-- <div class="process-block col-lg-3 col-md-6 col-sm-12">
                    <div class="inner-box">
                        <div class="icon-box"><span class="la la-file-text"></span></div>
                        <h4><a href="about.html">Confirmation</a></h4>
                        <div class="text">You Meet our agent and decuse your property Demand</div>
                    </div>
                </div> -->
            </div>
        </div>
    </section>    
    <!--End Process Section -->

    <!-- Why Choose Us -->
    <?php $choose_us= get_field("choose_us"); 
    $choose_us_information=$choose_us['choose_us_information'];
    ?>
    <section class="why-choose-us">
        <div class="auto-container">
            <div class="sec-title">
                <span class="title"><?php echo $choose_us['subtitle'];?></span>
                <h2><?php echo $choose_us['title'];?></h2>
            </div>

            <div class="row">
                <!-- Features BLock -->
                <?php foreach( $choose_us_information as $choose_us_info):?>
                <div class="feature-block-two col-lg-4 col-md-6 col-sm-12">
                    <div class="inner-box">
                        <?php echo $choose_us_info['icon'];?>
                        <h4><a href="about.html"><?php echo $choose_us_info['title'];?></a></h4>
                        <div class="text"><?php echo $choose_us_info['description'];?></div>
                    </div>
                </div>
                <?php endforeach; ?>
                <!-- Features BLock -->
                <!-- <div class="feature-block-two col-lg-4 col-md-6 col-sm-12">
                    <div class="inner-box">
                        <div class="icon-box"><span class="icon flaticon-worker"></span></div>
                        <h4><a href="about.html">Refinance Calculator</a></h4>
                        <div class="text">The heart and soul of what we provide. Our comprehensive architectural services include conceptual and schematic design</div>
                    </div>
                </div> -->

                <!-- Features BLock -->
                <!-- <div class="feature-block-two col-lg-4 col-md-6 col-sm-12">
                    <div class="inner-box">
                        <div class="icon-box"><span class="icon flaticon-mixer-with-wheels"></span></div>
                        <h4><a href="about.html">House / Condo Contruction</a></h4>
                        <div class="text">The heart and soul of what we provide. Our comprehensive architectural services include conceptual and schematic design</div>
                    </div>
                </div> -->

                <!-- Features BLock -->
                <!-- <div class="feature-block-two col-lg-4 col-md-6 col-sm-12">
                    <div class="inner-box">
                        <div class="icon-box"><span class="icon flaticon-award"></span></div>
                        <h4><a href="about.html">Fince Winner</a></h4>
                        <div class="text">The heart and soul of what we provide. Our comprehensive architectural services include conceptual and schematic design</div>
                    </div>
                </div> -->

                <!-- Features BLock -->
                <!-- <div class="feature-block-two col-lg-4 col-md-6 col-sm-12">
                    <div class="inner-box">
                        <div class="icon-box"><span class="icon flaticon-trophy"></span></div>
                        <h4><a href="about.html">Best House Saller Winner</a></h4>
                        <div class="text">The heart and soul of what we provide. Our comprehensive architectural services include conceptual and schematic design</div>
                    </div>
                </div> -->

                <!-- Features BLock -->
                <!-- <div class="feature-block-two col-lg-4 col-md-6 col-sm-12">
                    <div class="inner-box">
                        <div class="icon-box"><span class="icon flaticon-medal"></span></div>
                        <h4><a href="about.html">Best Support Winner</a></h4>
                        <div class="text">The heart and soul of what we provide. Our comprehensive architectural services include conceptual and schematic design</div>
                    </div>
                </div> -->
            </div>
        </div>
    </section>
    <!-- End Why Choose Us -->

    <!-- App Section -->
    <!-- <section class="app-section" style="background-image: url(images/background/10.jpg);">
        <div class="auto-container">
            <div class="row"> -->
                <!-- Image Box -->
                <!-- <div class="image-column col-lg-5 col-md-12 col-sm-12">
                    <div class="inner-column">
                        <div class="image-box">
                            <figure class="image"><img src="images/resource/image-6.png" alt=""></figure>
                        </div>
                    </div>
                </div> -->

                <!-- Content Box -->
                <!-- <div class="content-column col-lg-7 col-md-12 col-sm-12">
                    <div class="inner-column">
                        <h2>Find Your Property By Your Finger Tip</h2>
                        <div class="text">Temporibus autem quibusdam et aut officiis debitis is aut rerum necessitatibuse in saepes eveniet ut etes seo lage voluptates repudiandae sint et molestiae non mes for Creating futures through building pres Creating preservation etes from quibusdam barcelona.</div>
                        <div class="link-box">
                            <a href="#"><img src="images/resource/app-store.png" alt=""></a>
                            <a href="#"><img src="images/resource/google-play.png" alt=""></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> -->
    <!--End App Section -->

    <!--Clients Section-->
    <?php $partne= get_field("partne"); 
    $logoslider=$partne['logoslider'];
    ?>
    <section class="clients-section style-three">
        <div class="auto-container">
            <div class="sponsors-outer">
                <!--Sponsors Carousel-->
                <ul class="sponsors-carousel owl-carousel owl-theme">
                    <?php foreach( $logoslider as  $logo): ?>
                    <li class="slide-item"><figure class="image-box"><a href="#"><img src="<?php echo  $logo['image']['url'];?>" alt=""></a></figure></li>
                    <!-- <li class="slide-item"><figure class="image-box"><a href="#"><img src="images/clients/2.png" alt=""></a></figure></li>
                    <li class="slide-item"><figure class="image-box"><a href="#"><img src="images/clients/3.png" alt=""></a></figure></li>
                    <li class="slide-item"><figure class="image-box"><a href="#"><img src="images/clients/4.png" alt=""></a></figure></li>
                    <li class="slide-item"><figure class="image-box"><a href="#"><img src="images/clients/1.png" alt=""></a></figure></li>
                    <li class="slide-item"><figure class="image-box"><a href="#"><img src="images/clients/2.png" alt=""></a></figure></li>
                    <li class="slide-item"><figure class="image-box"><a href="#"><img src="images/clients/3.png" alt=""></a></figure></li>
                    <li class="slide-item"><figure class="image-box"><a href="#"><img src="images/clients/4.png" alt=""></a></figure></li> -->
                    <?php endforeach; ?>
                </ul>

            </div>
        </div>
    </section>
    <!--End Clients Section-->  

<?php
get_footer();
?>
</body>


</html>