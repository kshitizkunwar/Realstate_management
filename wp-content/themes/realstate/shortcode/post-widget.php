<?php
add_action('widgets_init','post_grid_widget');
function post_grid_widget(){
    register_widget('feature_post_widget');
}
class feature_post_widget extends WP_Widget{
    function __construct(){
    // parent::__construct(
    //         'feature_post_gride_widget',
    //         __('Post Gride Listing','realstate'),
    //         array('description' => __('Post Gride Listing','realstate')) // FIX
    //     );   
    parent::__construct('feature_post_gride_widget',__('Post Gride Listing','realstate'),array('Post Gride Listing'=>__('realstate')));
    }
    public function widget($args,$instance){
        // $title = apply_filters('widget_title',$instance['title']);
        $title   = isset($instance['title']) ? $instance['title'] : '';
        // $noposts = isset($instance['noposts']) ? $instance['noposts'] : 3;
        echo $args['before_widget'];
        if(! empty($title))
            echo $args['before_title'].$title.$args['after_title'];
        // $noposts = $instance['noposts'];
        $noposts = isset($instance['noposts']) ? $instance['noposts'] : 5;
        // $p_meta_query = array();
        $p_args=array(
            'posts_per_page' => $noposts,
            'post_type' => 'post'
        );?>
        <div class="sidebar-widget recent-properties">
        <div class="sidebar-title"><h2>Recent Properties</h2></div>
        <div class="widget-content">
        <?php
        $posts_widgets = new WP_Query($p_args);
        while($posts_widgets->have_posts()) : $posts_widgets->the_post();
        $posts_widget_img= wp_get_attachment_image_url(get_post_thumbnail_id(get_the_ID()),'thumbnail');
        ?>
            <article class="post">
                <div class="post-thumb">
                    <a href="#">
                        <img src="<?php echo $posts_widget_img ?>" alt="">
                    </a>
                </div>
                <h3><a href="#"><?php echo get_the_title(); ?></a></h3>

            </article>

        <?php 
        endwhile;
        wp_reset_postdata();
        // wp_reset_query();
        echo $args['after_widget'];
    }
} 
