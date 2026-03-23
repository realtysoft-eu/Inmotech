 
		jQuery(document).ready(function(){
			
		jQuery('.content-slider').lightSlider({
			gallery: true,
			item: 1,
			loop:true,
			slideMargin: 0,
			thumbItem: 9
		});   

	  

    jQuery("#submit").click(function () { 
                var idone = jQuery("#id").val();
                var one = jQuery("#first").val();
                var two = jQuery("#second").val();
                var three =jQuery("#third").val();
                var four = jQuery("#fourth").val();
                var six = jQuery("#sixth").val();
                var seven = jQuery("#seventh").val();
                
            });
			
	jQuery('.title-search').click(function() {
                jQuery('.search-detail').toggle("slide");
            });
  jQuery('input[type="reset"]').click(function()
    {
        jQuery('input[type=submit]').each(function(e){jQuery(this).val(jQuery(this).data('label') ) })
    })

});


	


 