<?php 
add_shortcode('Property_Filters','property_filter_func');
if(!function_exists('property_filter_func')){
    global $wp_query;
    function property_filter_func($atts){

    $atts = shortcode_atts(array(
        'property_img_limit'=>-1,
        'property_categories'=>'',
        // 'pagination'=>'on',
        ),$atts);
    $property_args = array(
        'posts_per_page' => $atts['property_img_limit'],
        'post_type' => 'real_state',
        'orderby' => 'date',
        'order' => 'ASC'
    );
    if ($atts ['property_categories']!=''){
        $property_categories = explode(',', $atts['property_categories']);
        $property_args['tax_query']= array(
            array(
                'taxonomy'=>'property_type_category',
                'field'=>'term_id',
                'terms'=>$property_categories,
                'operator'=>'IN'
            )
        );
    }
    $property_categories = $atts['property_categories'] !=''? explode(',',$atts['property_categories']):'All';
    $property_query = new WP_Query($property_args); 
    $property_grid='';
    ob_start();
    if($property_query->have_posts()){
        $i=1;
    ?>
    <div class="mixitup-gallery">
        <div class="upper-box clearfix">
            <div class="sec-title">
                <span class="title">FIND YOUR HOUSE IN YOUR CITY</span>
                <h2>PROPERTY TYPES</h2>
            </div>
            <!--Filter-->
            <div class="filters">
                <ul class="filter-tabs filter-btns clearfix">
                    <li class="active filter" data-role="button" data-filter="all">All</li>
                    <?php 
                    $categories_args = array(
                        'hide_empty' => 1,
                        'hierarchical' =>false,
                        'taxonomy' => 'property_type_category',
                        'pad_counts' => false,
                        'orderby' => 'id',
                        'order' => 'ASC'
                    );
                    $categories = get_terms($categories_args);
                    if ($property_categories != 'All'){
                        foreach($categories as $category){
                            if(in_array($category->term_id, $property_categories)){
    
                    ?>
                    <li class="filter" data-role="button" data-filter=".<?php echo $category->slug; ?>"><?php echo $category->name; ?></li>
                    <?php 
                            }
                        }
                    }else{
                        foreach($categories as $category){
                            ?>
                                <li class="filter" data-role="button" data-filter=".<?php echo $category->slug; ?>"><?php echo $category->name; ?></li>
    
                         <?php   
                        }
                    }
                    ?>
                </ul>                                    
            </div>
        </div>
        <div class="filter-list row">
            <?php while($property_query->have_posts()): $property_query->the_post(); 
            $property_terms = wp_get_post_terms(get_the_ID(),'property_type_category');
            $property_termslug='';
            foreach($property_terms as $property_term){
                $property_termslug .= $property_term->slug .'';
            }
            // $property_thumb_img = wp_get_attachment_image_url(get_post_thumbnail_id(get_the_ID()),'full');
            $propertymetabox = get_field("propertymetabox", get_the_ID());
            $property_status_category = wp_get_object_terms(get_the_ID(),'property_status_category',array("fields" => "names"));
            $property_feature_category = wp_get_object_terms(get_the_ID(),'property_feature_category',array("fields" => "names"));

            ?>
            <div class="property-block all mix <?php echo $property_termslug; ?> col-xl-4 col-lg-6 col-md-6 col-sm-12">
                <div class="inner-box">
                    <div class="image-box">
                        <figure class="image"><img src="<?php echo esc_url($propertymetabox['property_image']['url'] ?? ''); ?>" alt=""></figure>
                        <span class="for"><?php echo $property_status_category[0]; ?></span>
                        <span class="featured"><?php echo $property_feature_category[0]; ?></span>
                        
                    </div>
                    <div class="lower-content">
                        <div class="thumb"><img src="images/resource/thumb-5.jpg" alt=""></div>
                        <h3><a href="<?php the_permalink(); ?>"><?php echo get_the_title(); ?></a></h3>
                        <div class="lucation"><i class="la la-map-marker"></i> <?php echo esc_html($propertymetabox['address'] ?? ''); ?></div>
                        <ul class="property-info clearfix">
                            <li><i class="flaticon-dimension"></i><?php echo esc_html($propertymetabox['sq_ft'] ?? ''); ?> Sq-Ft</li>
                            <li><i class="flaticon-bed"></i><?php echo esc_html($propertymetabox['bedrooms'] ?? ''); ?> Bedrooms</li>
                            <li><i class="flaticon-car"></i> <?php echo esc_html($propertymetabox['garage'] ?? ''); ?> Garage</li>
                            <li><i class="flaticon-bathtub"></i> <?php echo esc_html($propertymetabox['bathroom'] ?? ''); ?> Bathroom</li>
                        </ul>
                        <div class="property-price clearfix">
                            <div class="read-more"><a href="property-detail.html" class="theme-btn">More Detail</a></div>
                            <div class="price"><?php echo esc_html($propertymetabox['price'] ?? ''); ?></div>
                        </div>
                    </div>
                </div>
            </div>
            <?php 
            $i++;
            endwhile;
            wp_reset_postdata();
            ?>
        </div>         
    </div>
    <?php 
    }
    $property_grid = ob_get_clean();
    return $property_grid;
    }} ?>