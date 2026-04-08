<?php
if(! class_exists('Realstate_Properties_Post_Type'))
    {
        class Realstate_Properties_Post_Type
        {
            function __construct(){
                add_action('init', array($this,'Realstate_Properties_init'));
            }
            function Realstate_Properties_init(){
                $realstate_Properties_labels=array(
                    'name' => __ ("Property","realstate"),
                    'singular_name' => __("Property","realstate"),
                    'add_new' => __("Add Property","realstate"),
                    'add_new_item' => __("Add New Property","realstate"),
                    'edit_item' => __("Edit Property","realstate"),
                    'new_item' => __("New Property","realstate"),
                    'all_items' => __("All Property","realstate"),
                    'view_item' => __("View Property","realstate"),
                    'search_items' => __("Search Property","realstate"),
                    'not_found' => __("No Property Found","realstate"),
                    'not_found_in_trash' => __("No Property Found in Trash","realstate"),
                    'parent_item_colon' => __("Parent Property","realstate"),
                    'menu_name' => __("Property","realstate"),
                    'name_admin_bar' => __("Name Admin Property","realstate"),
                );

                $realstate_properties_args=array(
                    'labels' => $realstate_Properties_labels,
                    'public' => true,
                    'publicly_queryable'  => true,
                    'show_ui'      => true,
                    'show_in_menu'      => true,
                    'query_var'      => true,
                    'rewrite'      => array('slug'=>'real-state'),
                    'capability_type'      => 'post',
                    'has_archive'      => true,
                    'hierarchical'      => true,
                    'show_in_rest'      => true,
                    'menu_position'      => null,
                    'menu_icon'      => 'dashicons-admin-home',
                    'supports'    => array('title','editor','thumbnail','author','excerpt','comments')
                );
                register_post_type('real_state',$realstate_properties_args);
            // $divi_property_status_tax = et_get_option('divi_property_status_tax','property Status');
            // if ( function_exists( 'et_get_option' ) ) {
            //     $divi_property_status_tax = et_get_option(
            //     'divi_property_status_tax',
            //     'Property Status'
            //     );
            //    }

            $realstate_properties_status = array(
                'name' => __('Property Status','realstate'),
                'singular_name' => __('Property Status','realstate'),
                'search_items' => __('Search Property Status','realstate'),
                'all_items' => __('All Property Status','realstate'),
                'parent_item' => __('Parent Property Status','realstate'),
                'parent_item_colon' => __('Parent Property Status','realstate'),
                'edit_item' => __('Edit Property Status','realstate'),
                'update_item' => __('Update Property Status','realstate'),
                'add_new_item' => __('Add New Property Status','realstate'),
                'new_item_name' => __('New Property Status','realstate'),
                'menu_name' => __('Property Status','realstate'),

            );
            $realstate_properties_status_args = array(
                'hierarchical' => true,
                'labels' => $realstate_properties_status,
                'show_ui' => true,
                'show_admin_column' => true,
                'query_var' => true,
                'rewrite' => array('slug'=>'property-status-category'),
                'show_in_quick_edit'=>false,
            );
            register_taxonomy('property_status_category',array('real_state'),$realstate_properties_status_args);

            $realstate_properties_type= array(
                'name' => __('  Property Type','realstate'),
                'singular_name' => __(' Property Type','realstate'),
                'search_items' => __('Search  Property Type','realstate'),
                'all_items' => __('All  Property Type','realstate'),
                'parent_item' => __('Parent  Property Type','realstate'),
                'parent_item_colon' => __('Parent  Property Type','realstate'),
                'edit_item' => __('Edit  Property Type','realstate'),
                'update_item' => __('Update  Property Type','realstate'),
                'add_new_item' => __('Add New  Property Type','realstate'),
                'new_item_name' => __('New  Property Type','realstate'),
                'menu_name' => __(' Property Type ','realstate'),

            );
            $realstate_properties_type_args = array(
                'hierarchical' => true,
                'labels' => $realstate_properties_type,
                'show_ui' => true,
                'show_admin_column' => true,
                'query_var' => true,
                'rewrite' => array('slug'=>'property-type-category'),
                'show_in_quick_edit'=>false,
            );
            register_taxonomy('property_type_category',array('real_state'),$realstate_properties_type_args);


              $realstate_properties_category_type= array(
                'name' => __('Property Category','realstate'),
                'singular_name' => __('Property  Category','realstate'),
                'search_items' => __('Search Property  Category','realstate'),
                'all_items' => __('All Property  Category','realstate'),
                'parent_item' => __('Parent Property  Category','realstate'),
                'parent_item_colon' => __('Parent Property  Category','realstate'),
                'edit_item' => __('Edit Property  Category','realstate'),
                'update_item' => __('Update Property  Category','realstate'),
                'add_new_item' => __('Add New Property  Category','realstate'),
                'new_item_name' => __('New Property  Category','realstate'),
                'menu_name' => __('Property  Category','realstate'),

            );
            $realstate_properties_category_args = array(
                'hierarchical' => true,
                'labels' => $realstate_properties_category_type,
                'show_ui' => true,
                'show_admin_column' => true,
                'query_var' => true,
                'rewrite' => array('slug'=>'property-category'),
                'show_in_quick_edit'=>false,
            );
            register_taxonomy('property_category',array('real_state'),$realstate_properties_category_args);

             $realstate_properties_feature_category_type= array(
                'name' => __('Property Feature Category','realstate'),
                'singular_name' => __('Property Feature  Category','realstate'),
                'search_items' => __('Search Property Feature  Category','realstate'),
                'all_items' => __('All Property Feature  Category','realstate'),
                'parent_item' => __('Parent Property Feature  Category','realstate'),
                'parent_item_colon' => __('Parent Property Feature  Category','realstate'),
                'edit_item' => __('Edit Property Feature  Category','realstate'),
                'update_item' => __('Update Property Feature  Category','realstate'),
                'add_new_item' => __('Add New Property Feature  Category','realstate'),
                'new_item_name' => __('New Property Feature  Category','realstate'),
                'menu_name' => __('Property Feature  Category','realstate'),

            );
            $realstate_properties_feature_category_args = array(
                'hierarchical' => true,
                'labels' => $realstate_properties_feature_category_type,
                'show_ui' => true,
                'show_admin_column' => true,
                'query_var' => true,
                'rewrite' => array('slug'=>'property-feature-category'),
                'show_in_quick_edit'=>false,
            );
            register_taxonomy('property_feature_category',array('real_state'),$realstate_properties_feature_category_args);
            }
        }
        new Realstate_Properties_Post_Type;
    }