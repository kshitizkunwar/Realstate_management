<?php
/**
 * realstate functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package realstate
 */

if ( ! defined( '_S_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( '_S_VERSION', '1.0.0' );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function realstate_setup() {
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on realstate, use a find and replace
		* to change 'realstate' to the name of your theme in all the template files.
		*/
	load_theme_textdomain( 'realstate', get_template_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	/*
		* Let WordPress manage the document title.
		* By adding theme support, we declare that this theme does not use a
		* hard-coded <title> tag in the document head, and expect WordPress to
		* provide it for us.
		*/
	add_theme_support( 'title-tag' );

	/*
		* Enable support for Post Thumbnails on posts and pages.
		*
		* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		*/
	add_theme_support( 'post-thumbnails' );

	// This theme uses wp_nav_menu() in one location.
	// register_nav_menus(
	// 	array(
	// 		'menu-1' => esc_html__( 'Primary', 'realstate' ),
	// 	)
	// );

	register_nav_menus(
		array(
			'primary_menu' => esc_html__( 'Primary Menu', 'realstate' ),
			'footer_menu' => esc_html__( 'footer Menu', 'realstate' ),
			'property_cities' => esc_html__( 'Property Cities Menu', 'realstate' ),
			'useful_link' => esc_html__( 'Useful Link Menu', 'realstate' ),
			'footer bottom' => esc_html__( 'Footer Bottom Menu', 'realstate' ),
		)
	);


	/*
		* Switch default core markup for search form, comment form, and comments
		* to output valid HTML5.
		*/
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'realstate_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action( 'after_setup_theme', 'realstate_setup' );
require_once('inc/custompostype/realstate-postype.php');
require_once('shortcode/property-grid.php');
require_once('shortcode/post-widget.php');
require_once('shortcode/property-filter-shortcode.php');
// require_once('widgets/post-widget.php');

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function realstate_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'realstate_content_width', 640 );
}
add_action( 'after_setup_theme', 'realstate_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function realstate_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'realstate' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'realstate' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'realstate_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function realstate_scripts() {
	// wp_enqueue_style( 'realstate-style', get_stylesheet_uri(), array(), _S_VERSION );
	wp_enqueue_style( 'realstate-style', get_stylesheet_uri(), array(), _S_VERSION );

	wp_style_add_data( 'realstate-style', 'rtl', 'replace' );

    wp_enqueue_style( 'bootstrap_css', get_template_directory_uri() . '/assets/css/bootstrap.css', array(), time(), 'all');
    wp_enqueue_style( 'settings_css', get_template_directory_uri() . '/assets/plugins/revolution/css/settings.css', array(),time(), 'all' );
	wp_enqueue_style( 'layers_css', get_template_directory_uri() . '/assets/plugins/revolution/css/layers.css', array(),time(), 'all' );
    wp_enqueue_style( 'navigation_css', get_template_directory_uri() . '/assets/plugins/revolution/css/navigation.css', array(), time(), 'all' );
    wp_enqueue_style( 'style_css', get_template_directory_uri() . '/assets/css/style.css', array(), time(), 'all' );
    wp_enqueue_style( 'responsive_css', get_template_directory_uri() . '/assets/css/responsive.css', array(), time(), 'all' );
    wp_enqueue_style( 'color-switcher-design_css', get_template_directory_uri() . '/assets/css/color-switcher-design.css', array(),time(), 'all' );
    wp_enqueue_style( 'default-theme_css', get_template_directory_uri() . '/assets/css/color-themes/default-theme.css', array(),time(), 'all');

    wp_enqueue_script('jquery');
    // wp_enqueue_script( 'jquery_js', get_template_directory_uri() . '/assets/js/jquery.js', array('jquery'), _S_VERSION, true );
    // wp_enqueue_script( 'popper_min_js', get_template_directory_uri() . '/assets/js/popper.min.js', array('jquery'), _S_VERSION, true );
    // wp_enqueue_script( 'bootstrap_min_js', get_template_directory_uri() . '/assets/js/bootstrap.min.js', array('jquery'), _S_VERSION, true );
	wp_enqueue_script( 'popper_min_js', get_template_directory_uri() . '/assets/js/popper.min.js', array('jquery'), _S_VERSION, true );
    wp_enqueue_script( 'bootstrap_min_js', get_template_directory_uri() . '/assets/js/bootstrap.min.js', array('jquery'), _S_VERSION, true );
    
    wp_enqueue_script( 'jquery_themepunch_revolution_min_js', get_template_directory_uri() . '/assets/plugins/revolution/js/jquery.themepunch.revolution.min.js', array('jquery'), _S_VERSION, true );
    wp_enqueue_script( 'jquery_themepunch_tools_min_js', get_template_directory_uri() . '/assets/plugins/revolution/js/jquery.themepunch.tools.min.js', array('jquery'), _S_VERSION, true );
    wp_enqueue_script( 'revolution_extension_actions_min_js', get_template_directory_uri() . '/assets/plugins/revolution/js/extensions/revolution.extension.actions.min.js', array('jquery'), _S_VERSION, true );
    wp_enqueue_script( 'revolution_extension_carousel_min_js', get_template_directory_uri() . '/assets/plugins/revolution/js/extensions/revolution.extension.carousel.min.js', array('jquery'), _S_VERSION, true );
    wp_enqueue_script( 'revolution_extension_kenburn_min_js', get_template_directory_uri() . '/assets/plugins/revolution/js/extensions/revolution.extension.kenburn.min.js', array('jquery'), _S_VERSION, true );
    wp_enqueue_script( 'revolution_extension_layeranimation_min_js', get_template_directory_uri() . '/assets/plugins/revolution/js/extensions/revolution.extension.layeranimation.min.js', array('jquery'), _S_VERSION, true );
    wp_enqueue_script( 'revolution_extension_migration_min_js', get_template_directory_uri() . '/assets/plugins/revolution/js/extensions/revolution.extension.migration.min.js', array('jquery'), _S_VERSION, true );
    wp_enqueue_script( 'revolution_extension_navigation_min_js', get_template_directory_uri() . '/assets/plugins/revolution/js/extensions/revolution.extension.navigation.min.js', array('jquery'), _S_VERSION, true );
    wp_enqueue_script( 'revolution_extension_parallax_min_js', get_template_directory_uri() . '/assets/plugins/revolution/js/extensions/revolution.extension.parallax.min.js', array('jquery'), _S_VERSION, true );
    wp_enqueue_script( 'revolution_extension_slideanims_min_js', get_template_directory_uri() . '/assets/plugins/revolution/js/extensions/revolution.extension.slideanims.min.js', array('jquery'), _S_VERSION, true );
    wp_enqueue_script( 'revolution_extension_video_min_js', get_template_directory_uri() . '/assets/plugins/revolution/js/extensions/revolution.extension.video.min.js', array('jquery'), _S_VERSION, true );

	wp_enqueue_script( 'main_slider_script_js', get_template_directory_uri() . '/assets/js/main-slider-script.js', array('jquery'), _S_VERSION, true );
    wp_enqueue_script( 'jquery-ui_js', get_template_directory_uri() . '/assets/js/jquery-ui.js', array('jquery'), _S_VERSION, true );
    wp_enqueue_script( 'jquery_fancybox_js', get_template_directory_uri() . '/assets/js/jquery.fancybox.js', array('jquery'), _S_VERSION, true );
    wp_enqueue_script( 'owl_js', get_template_directory_uri() . '/assets/js/owl.js', array('jquery'), _S_VERSION, true );
    wp_enqueue_script( 'wow_js', get_template_directory_uri() . '/assets/js/wow.js', array('jquery'), _S_VERSION, true );
    wp_enqueue_script( 'isotope_js', get_template_directory_uri() . '/assets/js/isotope.js', array('jquery'), _S_VERSION, true );
    wp_enqueue_script( 'mixitup_js', get_template_directory_uri() . '/assets/js/mixitup.js', array('jquery'), _S_VERSION, true );
	wp_enqueue_script( 'appear_js', get_template_directory_uri() . '/assets/js/appear.js', array('jquery'), _S_VERSION, true );
    wp_enqueue_script( 'script_js', get_template_directory_uri() . '/assets/js/script.js', array('jquery'), _S_VERSION, true );
    wp_enqueue_script( 'color-settings_js', get_template_directory_uri() . '/assets/js/color-settings.js', array('jquery'), _S_VERSION, true );
    

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}

	
		wp_enqueue_script('core-js', get_template_directory_uri().'/assets/js/property-grid-load.js',array(),false,true);

		wp_localize_script('core-js','ajax_property_grid',array(
			'ajaxurl' => admin_url('admin-ajax.php'),
			'ppp' => get_option('posts_per_page'),
			'noposts' => __('No More Posts Found', 'wprealstate'),
		));
		
                  
// 	wp_enqueue_script(
//     'core-js',
//     get_template_directory_uri() . '/assets/js/property-grid-load.js',
//     array('jquery'),
//     false,
//     true
// );

// wp_localize_script(
//     'core-js',
//     'ajax_property_grid',
//     array(
//         'ajaxurl' => admin_url('admin-ajax.php'),
//         'ppp'     => get_option('posts_per_page'),
//         'noposts' => __('No More Posts Found', 'wprealstate'),
//     )
// );

}
add_action( 'wp_enqueue_scripts', 'realstate_scripts' );

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}

if ( function_exists('acf_add_options_page') ) {

    acf_add_options_page(array(
        'page_title'  => 'Theme Settings',
        'menu_title'  => 'Theme Settings',
        'menu_slug'   => 'theme-settings',
        'capability'  => 'edit_posts',
		'position'    => 30,
		'icon urls'   => 'dashicons-admin-generic',
        'redirect'    => false
    ));
}

// add_action('acf/init', 'register_theme_settings_page');

// function register_theme_settings_page() {

//     acf_add_options_page(array(
//         'page_title'  => 'Theme Settings',
//         'menu_title'  => 'Theme Settings',
//         'menu_slug'   => 'theme-settings',
//         'capability'  => 'manage_options',
//         'redirect'    => false
//     ));

// }
function more_property_ajax(){
    // Set correct headers
    header("Content-Type: text/html");
    
    // Get and sanitize parameters
    $tppp = isset($_POST["ppp"]) ? intval($_POST["ppp"]) : 3;
    $tpage = isset($_POST['pageNumber']) ? intval($_POST['pageNumber']) : 1;
    
    // Debug log
    // error_log("AJAX Request: page = $tpage, ppp = $tppp");
    
    $args = array(
        'post_type' => 'real_state',
        'posts_per_page' => $tppp,
        'paged' => $tpage,
        'post_status' => 'publish',
        'orderby' => 'date',
        'order' => 'DESC'
    );
    
    $tloop = new WP_Query($args);
    $out = '';
    
    if($tloop->have_posts()) : 
        while ($tloop->have_posts()) : $tloop->the_post();
            $post_id = get_the_ID();
            $propertymetabox = get_field("propertymetabox", $post_id);
            $property_status_category = wp_get_object_terms($post_id, 'property_status_category', array("fields" => "names"));
            $property_type_category = wp_get_object_terms($post_id, 'property_type_category', array("fields" => "names"));
            $property_feature_category = wp_get_object_terms($post_id, 'property_feature_category', array("fields" => "names"));
            
            $out .= '<div class="property-block col-xl-4 col-lg-6 col-md-6 col-sm-12">
                <div class="inner-box">
                    <div class="image-box">
                        <figure class="image"><img src="' . esc_url($propertymetabox['property_image']['url'] ?? '') . '" alt=""></figure>
                        <span class="for">' . esc_html($property_status_category[0] ?? '') . '</span>';
            
            if(!empty($property_feature_category[0])) {
                $out .= '<span class="featured">' . esc_html($property_feature_category[0]) . '</span>';
            }
            
            $out .= '</div>
                    <div class="lower-content">
                        <ul class="tags">
                            <li><a href="' . get_permalink() . '">' . esc_html($property_type_category[0] ?? '') . '</a></li>
                        </ul>
                        <h3><a href="' . get_permalink() . '">' . get_the_title() . '</a></h3>
                        <div class="lucation"><i class="la la-map-marker"></i>' . esc_html($propertymetabox['address'] ?? '') . '</div>
                        <ul class="property-info clearfix">
                            <li><i class="flaticon-dimension"></i>' . esc_html($propertymetabox['sq_ft'] ?? '') . 'Sq-Ft</li>
                            <li><i class="flaticon-bed"></i> ' . esc_html($propertymetabox['bedrooms'] ?? '') . ' Bedrooms</li>
                            <li><i class="flaticon-car"></i> ' . esc_html($propertymetabox['garage'] ?? '') . ' Garage</li>
                            <li><i class="flaticon-bathtub"></i> ' . esc_html($propertymetabox['bathroom'] ?? '') . ' Bathroom</li>
                        </ul>
                        <div class="property-price clearfix">
                            <div class="read-more"><a href="' . get_permalink() . '" class="theme-btn">More Detail</a></div>
                            <div class="price">' . esc_html($propertymetabox['price'] ?? '') . '</div>
                        </div>
                    </div>
                </div>
            </div>';
        endwhile;
    endif;
    
    wp_reset_postdata();
    
    echo $out;
    wp_die();
}

add_action('wp_ajax_nopriv_more_property_ajax','more_property_ajax');
add_action('wp_ajax_more_property_ajax','more_property_ajax');