jQuery(document).ready(function(){
    var ppp = ajax_property_grid.ppp;
    var pageNumber = 1;
    var mn_pages = jQuery('.property-grid .property-block').text();
    // var mn_pages = $('.property-grid').data('max');


    function load_property(){
        pageNumber++;
        var str = '&pageNumber=' + pageNumber + '&ppp=' + ppp + '&action=more_property_ajax';
        $.ajax({
            type: "POST",
            dataType:"html",
            url: ajax_property_grid.ajaxurl,
            data: str,
            beforeSend: function(){
                $(".gif-loader").show();
                $(".property.load-more-btn").hide();
            },
            complete: function(){
                $(".gif-loader").hide();
            },
            success: function(data){
                var $data = $(data);
                if($data.length){
                    $(".property.load-more-btn").after($('.gif.text-center'));
                    $(".row.property-grid").append($data);

                    if(pageNumber >= mn_pages){
                        $(".property.load-more-btn").hide();
                        $(".load-more").attr("disabled",false);
                    }else{
                        $(".property.load-more-btn").show();
                    }
                } else{
                    $(".property.load-more-btn").hide();
                    $(".property.load-more-btn").after($('.gif.text-center'));                   
                    $(".row.property-grid").append('<div class="no_more_post">No More Testimonial Found</div>');
                    }
                },
                error : function(jqXHR, textStatus, errorThrown){
                    $(".row.property-grid").html(jqXHR + "::" + textStatus + "::" +  errorThrown);
                }
        });
        return false;
    }
    $(".load-more-btn").on("click",function(){
        $(".load-more-btn").attr("disabled",true);
        load_property();
        $(this).insertAfter('.row.property-grid');
    });
});