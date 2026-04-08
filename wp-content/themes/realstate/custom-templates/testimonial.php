<?php /* Template Name: Testimonial */
get_header('innerpage');
?>
<!-- Testimonials Page section -->
 <?php $testimonialgride=get_field('testimonialgride');
 ?>
    <section class="testimonial-page-section">
        <div class="auto-container">
            <div class="row">
                <?php foreach($testimonialgride as $gride): ?>
                <!-- Testimonial Block -->
                <div class="testimonial-block col-lg-6 col-md-12 col-sm-12">
                    <div class="inner-box">
                        <div class="image-box">
                            <figure class="image"><img src="<?php echo $gride['image']['url'];?>" alt=""></figure>
                        </div>
                        <div class="content-box">
                            <h4 class="name"><?php echo $gride['title'];?></h4>
                            <span class="city"><?php echo $gride['position'];?></span>
                            <div class="text"><?php echo $gride['description'];?></div>
                            <div class="rating">
                                <span class="la la-star"></span><span class="la la-star"></span><span class="la la-star"></span><span class="la la-star"></span><span class="la la-star-o"></span>
                            </div>
                            <span class="icon la la-quote-left"></span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>

                <!-- Testimonial Block -->
                <!-- <div class="testimonial-block col-lg-6 col-md-12 col-sm-12">
                    <div class="inner-box">
                        <div class="image-box">
                            <figure class="image"><img src="images/resource/thumb-4.jpg" alt=""></figure>
                        </div>
                        <div class="content-box">
                            <h4 class="name">Olivia Evie</h4>
                            <span class="city">New York</span>
                            <div class="text">Leverage agile frameworks to provide a robust synopsis for high level overviews. Organically grow the holistic world view of disruptive diversity.</div>
                            <div class="rating">
                                <span class="la la-star"></span><span class="la la-star"></span><span class="la la-star"></span><span class="la la-star"></span><span class="la la-star-o"></span>
                            </div>
                            <span class="icon la la-quote-left"></span>
                        </div>
                    </div>
                </div> -->

                <!-- Testimonial Block -->
                <!-- <div class="testimonial-block col-lg-6 col-md-12 col-sm-12">
                    <div class="inner-box">
                        <div class="image-box">
                            <figure class="image"><img src="images/resource/thumb-3.jpg" alt=""></figure>
                        </div>
                        <div class="content-box">
                            <h4 class="name">George Harry</h4>
                            <span class="city">New York</span>
                            <div class="text">Leverage agile frameworks to provide a robust synopsis for high level overviews. Organically grow the holistic world view of disruptive diversity.</div>
                            <div class="rating">
                                <span class="la la-star"></span><span class="la la-star"></span><span class="la la-star"></span><span class="la la-star"></span><span class="la la-star-o"></span>
                            </div>
                            <span class="icon la la-quote-left"></span>
                        </div>
                    </div>
                </div> -->

                <!-- Testimonial Block -->
                <!-- <div class="testimonial-block col-lg-6 col-md-12 col-sm-12">
                    <div class="inner-box">
                        <div class="image-box">
                            <figure class="image"><img src="images/resource/thumb-4.jpg" alt=""></figure>
                        </div>
                        <div class="content-box">
                            <h4 class="name">Emily Ava</h4>
                            <span class="city">New York</span>
                            <div class="text">Leverage agile frameworks to provide a robust synopsis for high level overviews. Organically grow the holistic world view of disruptive diversity.</div>
                            <div class="rating">
                                <span class="la la-star"></span><span class="la la-star"></span><span class="la la-star"></span><span class="la la-star"></span><span class="la la-star-o"></span>
                            </div>
                            <span class="icon la la-quote-left"></span>
                        </div>
                    </div>
                </div> -->

                <!-- Testimonial Block -->
                <!-- <div class="testimonial-block col-lg-6 col-md-12 col-sm-12">
                    <div class="inner-box">
                        <div class="image-box">
                            <figure class="image"><img src="images/resource/thumb-3.jpg" alt=""></figure>
                        </div>
                        <div class="content-box">
                            <h4 class="name">Jack Doe</h4>
                            <span class="city">New York</span>
                            <div class="text">Leverage agile frameworks to provide a robust synopsis for high level overviews. Organically grow the holistic world view of disruptive diversity.</div>
                            <div class="rating">
                                <span class="la la-star"></span><span class="la la-star"></span><span class="la la-star"></span><span class="la la-star"></span><span class="la la-star-o"></span>
                            </div>
                            <span class="icon la la-quote-left"></span>
                        </div>
                    </div>
                </div> -->

                <!-- Testimonial Block -->
                <!-- <div class="testimonial-block col-lg-6 col-md-12 col-sm-12">
                    <div class="inner-box">
                        <div class="image-box">
                            <figure class="image"><img src="images/resource/thumb-4.jpg" alt=""></figure>
                        </div>
                        <div class="content-box">
                            <h4 class="name">Sophia Grace</h4>
                            <span class="city">New York</span>
                            <div class="text">Leverage agile frameworks to provide a robust synopsis for high level overviews. Organically grow the holistic world view of disruptive diversity.</div>
                            <div class="rating">
                                <span class="la la-star"></span><span class="la la-star"></span><span class="la la-star"></span><span class="la la-star"></span><span class="la la-star-o"></span>
                            </div>
                            <span class="icon la la-quote-left"></span>
                        </div>
                    </div>
                </div> -->
            </div>
        </div>
    </section>
    <!--End FAQ's Section -->
<?php
get_footer();
?>