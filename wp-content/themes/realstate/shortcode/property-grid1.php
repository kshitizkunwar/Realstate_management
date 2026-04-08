<?php 
function property_grid_func( $atts ) {
    $paged =(get_query_var('paged')) ? get_query_var('paged') : 1;
    // $paged = 1;
    global $post;
    $ppp = 3;
    $args = array(
        'post_type' => 'real_state',
        'post_status' => 'publish',
        'orderby' => array('date' => 'desc'),
        'posts_per_page' => $ppp,
        'paged' => $paged,
    );
    $property_grid=' ';
    ob_start();
    $posts = new WP_Query($args); 
    $total_posts = $posts->found_posts;
    $mn_pages = $posts->max_num_pages;
    ?>
<div class="row property-grid">
    <?php 
    if($posts->have_posts()):
    while($posts->have_posts()): $posts->the_post();
    $propertymetabox =get_field("propertymetabox",get_the_ID());
    $property_status_category = wp_get_object_terms(get_the_ID(),'property_status_category',array("fields" => "names"));
    $property_type_category = wp_get_object_terms(get_the_ID(),'property_type_category',array("fields" => "names"));
    $property_feature_category = wp_get_object_terms(get_the_ID(),'property_feature_category',array("fields" => "names"));
     ?>   
    <div class="property-block col-xl-4 col-lg-6 col-md-6 col-sm-12">
        <div class="inner-box">
            <div class="image-box">
                <figure class="image"><img src="<?php echo $propertymetabox['property_image']['url']; ?>" alt=""></figure>
                <span class="for"><?php echo $property_status_category[0];?></span>
                <?php if(!empty($property_feature_category)): ?>
                <span class="featured"><?php echo $property_feature_category[0];?></span>
                <?php endif; ?>
            </div>
            <div class="lower-content">
                <ul class="tags">
                    <li><a href="property-detail.html"><?php echo $property_type_category[0];?></a></li>
                </ul>
                <h3><a href="property-detail.html"><?php echo get_the_title();?></a></h3>
                <div class="lucation"><i class="la la-map-marker"></i> <?php echo $propertymetabox['address']; ?></div>
                <ul class="property-info clearfix">
                    <li><i class="flaticon-dimension"></i><?php echo $propertymetabox['sq_ft']; ?>Sq-Ft</li>
                    <li><i class="flaticon-bed"></i> <?php echo $propertymetabox['bedrooms']; ?> Bedrooms</li>
                    <li><i class="flaticon-car"></i> <?php echo $propertymetabox['garage']; ?> Garage</li>
                    <li><i class="flaticon-bathtub"></i> <?php echo $propertymetabox['bathroom']; ?> Bathroom</li>
                </ul>
                <div class="property-price clearfix">
                    <div class="read-more"><a href="property-detail.html" class="theme-btn">More Detail</a></div>
                    <div class="price"> <?php echo $propertymetabox['price']; ?></div>
                </div>
            </div>
        </div>
    </div>
    <?php 
    endwhile;
wp_reset_query();
endif;
?>
    <?php if ( $total_posts > $ppp){ ?>
        <div class="property load-more-btn text-center">
            <a class="theme-btn btn-style-two">Load More</a>
        </div>
    <?php } ?>
    <div class="gif text-center">
        <div class="gif-loader" style="display:none;"></div>
    </div>
</div>
<?php 
$property_grid = ob_get_clean();
return $property_grid;
}
add_shortcode( 'PropertyGrid', 'property_grid_func' );
?>