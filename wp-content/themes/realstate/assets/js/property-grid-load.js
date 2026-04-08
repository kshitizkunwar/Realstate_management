jQuery(document).ready(function($){    
    var ppp = 3; // Must match your shortcode's $ppp
    var pageNumber = 1; // Start at 1 (already showing page 1)
    var isLoading = false;
    
    // Get max pages from data attribute
    var mn_pages = parseInt($('.property-grid').data('max')) || 0;
   
    function load_property(){
        if(isLoading || pageNumber >= mn_pages) 
            return false;
        
        isLoading = true;
        
        // Calculate NEXT page (not current)
        var nextPage = pageNumber + 1;        
        var str = '&pageNumber=' + nextPage + '&ppp=' + ppp + '&action=more_property_ajax';
        
        $.ajax({
            type: "POST",
            dataType: "html",
            url: ajax_property_grid.ajaxurl,
            data: str,
            beforeSend: function(){
                $(".gif-loader").show();
                $(".property.load-more-btn").hide();
            },
            success: function(data){
                $(".gif-loader").hide();
                
                if(data && data.trim().length > 0){
                    $(".row.property-grid").append(data);
                    
                    // Update pageNumber to the page we just loaded
                    pageNumber = nextPage;                    
                    if(pageNumber >= mn_pages){
                        $(".property.load-more-btn").hide();
                        $(".property.load-more-btn").html('<p>No more properties</p>');
                    } else {
                        $(".property.load-more-btn").show();
                    }
                } else {
                    $(".property.load-more-btn").hide();
                    $(".property.load-more-btn").html('<p>No more properties found</p>');
                }
            },
            error: function(jqXHR, textStatus, errorThrown){
                $(".gif-loader").hide();
                $(".property.load-more-btn").show();
            },
            complete: function(){
                isLoading = false;
            }
        });
        
        return false;
    }
    
    // Event handler
    $(".load-more-btn").on("click", function(e){
        e.preventDefault();
        console.log('Load More button clicked');
        load_property();
    });
    
});