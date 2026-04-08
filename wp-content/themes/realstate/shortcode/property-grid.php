<?php 
function property_grid_func( $atts ) {
    $paged = 1;
    global $post;
    $ppp = 3;
    $args = array(
        'post_type' => 'real_state',
        'post_status' => 'publish',
        'orderby' => array('date' => 'desc'),
        'posts_per_page' => $ppp,
        'paged' => $paged,
    );    
    $posts = new WP_Query($args); 
    $total_posts = $posts->found_posts;
    $mn_pages = $posts->max_num_pages;
    
    // Debug
    // error_log("Property Grid: Total posts = $total_posts, Max pages = $mn_pages");
    
    ob_start();
    ?>
    
    <div class="row property-grid" data-max="<?php echo esc_attr($mn_pages); ?>">
        <?php if($posts->have_posts()):
            while($posts->have_posts()): $posts->the_post();
                $propertymetabox = get_field("propertymetabox", get_the_ID());
                $property_status_category = wp_get_object_terms(get_the_ID(),'property_status_category',array("fields" => "names"));
                $property_type_category = wp_get_object_terms(get_the_ID(),'property_type_category',array("fields" => "names"));
                $property_feature_category = wp_get_object_terms(get_the_ID(),'property_feature_category',array("fields" => "names"));
        ?>   
        <div class="property-block col-xl-4 col-lg-6 col-md-6 col-sm-12">
            <div class="inner-box">
                <div class="image-box">
                    <figure class="image">
                        <img src="<?php echo esc_url($propertymetabox['property_image']['url'] ?? ''); ?>" alt="">
                    </figure>
                    <span class="for"><?php echo esc_html($property_status_category[0] ?? ''); ?></span>
                    <?php if(!empty($property_feature_category[0])): ?>
                        <span class="featured"><?php echo esc_html($property_feature_category[0]); ?></span>
                    <?php endif; ?>
                </div>
                <div class="lower-content">
                    <ul class="tags">
                        <li><a href="<?php the_permalink(); ?>"><?php echo esc_html($property_type_category[0] ?? ''); ?></a></li>
                    </ul>
                    <h3><a href="<?php the_permalink(); ?>"><?php echo get_the_title(); ?></a></h3>
                    <div class="lucation"><i class="la la-map-marker"></i> <?php echo esc_html($propertymetabox['address'] ?? ''); ?></div>
                    <ul class="property-info clearfix">
                        <li><i class="flaticon-dimension"></i><?php echo esc_html($propertymetabox['sq_ft'] ?? ''); ?> Sq-Ft</li>
                        <li><i class="flaticon-bed"></i> <?php echo esc_html($propertymetabox['bedrooms'] ?? ''); ?> Bedrooms</li>
                        <li><i class="flaticon-car"></i> <?php echo esc_html($propertymetabox['garage'] ?? ''); ?> Garage</li>
                        <li><i class="flaticon-bathtub"></i> <?php echo esc_html($propertymetabox['bathroom'] ?? ''); ?> Bathroom</li>
                    </ul>
                    <div class="property-price clearfix">
                        <div class="read-more"><a href="<?php echo the_permalink(); ?>" class="theme-btn">More Detail</a></div>
                        <div class="price"><?php echo esc_html($propertymetabox['price'] ?? ''); ?></div>
                    </div>
                </div>
            </div>
        </div>
        <?php 
            endwhile;
            wp_reset_query();
        endif;
        ?>
    </div>
    
    <!-- Load More Button -->
    <?php if ( $total_posts > $ppp && $mn_pages > 1): ?>
        <div class="text-center">
            <div class="property load-more-btn">
                <a href="#" class="theme-btn btn-style-two load-more-btn">Load More</a>
            </div>
        </div>
    <?php endif; ?>
    
    <!-- Loading GIF -->
    <div class="gif text-center">
        <div class="gif-loader" style="display:none;">Loading...</div>
    </div>
    
    <?php 
    $property_grid = ob_get_clean();
    return $property_grid;
}
add_shortcode( 'PropertyGrid', 'property_grid_func' );
?>