<?php /* Template Name: Property Filter page */
get_header("innerpage");
?>
<section class="property-filter-section">
    <div class="auto-container">
        <!--MixitUp Galery-->
        <?php echo do_shortcode('[Property_Filters]');?>
    </div>
</section>
<?php 
get_footer();
?>