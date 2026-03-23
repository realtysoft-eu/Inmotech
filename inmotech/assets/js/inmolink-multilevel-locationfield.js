jQuery(document).ready(function(){
    
	
	jQuery('select[name^="search_location_"]').on('change',function(){
		
		//Remove children from previous location:
		jQuery(this).nextAll('select[name^="search_location_"]').children('option').remove();

		//compatible with multiselect:
		if(typeof(jQuery(this).multiselect) != 'undefined')
		{
			jQuery(this).nextAll('select[name^="search_location_"]').last().multiselect('refresh');
		}

		//Set value of selected location to hidden location field

		jQuery(this).closest('form').find('[name=location]').attr('value',this.value)

		jQuery(this).closest('form').find('[name="location[]"]').children('option').remove();
		var new_options = jQuery(this).children('option:selected').clone();

		jQuery(this).closest('form').find('[name="location[]"]').append(new_options);
		jQuery(this).closest('form').find('[name="location[]"]').children('option').prop('selected',true);

		//Not to run ajax if first element of list is selected
		if(this.selectedIndex > 0)
		{
			//Select closest sibling and add temporary "loading..." placeholder
			next_location_element = jQuery(this).nextAll('select[name^="search_location_"]').first();
			next_location_element.append('<option>'+inmolink_multilevel_location.loading +'</option>')

			//ADD AJAX REQUEST HERE TO POPULATE
			var parent_location = this.value;
			var child_locations = jQuery(this).nextAll('select[name^="search_location_"]').length;
			var data = {
				'action': 'get_multilevel_location',
				'parent': parent_location,
				'depth' : child_locations==1 ? 0 : 1 ,//depth = 1 if populating final selectbox
				'empty' : typeof(jQuery(this).multiselect) != 'undefined' ? 0 : 1, //show first empty element only if not multiselect
			};

			//Populate next selectbox sibling
			var ajaxurl = inmolink_multilevel_location.ajaxurl;
			jQuery.post(ajaxurl, data, function(response) {
				jQuery(next_location_element).children('option').remove();
				var new_options = jQuery(response).children('option').clone();
                
				if(data['empty'])
				{
					if(data['parent'])
						jQuery(next_location_element).append('<option value="'+data['parent']+'">'+inmolink_multilevel_location.area+'</option>');
					else
						jQuery(next_location_element).append('<option value="'+data['parent']+'">'+inmolink_multilevel_location.sublocation+'</option>');
				}
                
				jQuery(next_location_element).append(new_options);
				
				if(typeof(jQuery().multiselect) != 'undefined')
					jQuery(next_location_element).multiselect('refresh');
			});
		}else{
			next_location_element = jQuery(this).nextAll('select[name^="search_location_"]').children();
			//alert(next_location_element);
			next_location_element.append('<option value="" selected="selected">'+inmolink_multilevel_location.sublocation+'</option>')

		}
	});

	jQuery('#search_location_2').on('change',function(){
		if(jQuery('#search_location_2').val() == ''){
			if(jQuery('#search_location_1').val() != ''){
				var new_options = jQuery('#search_location_1').find('option:selected').clone();
				jQuery('[name="location[]"]').append(new_options);
				jQuery('[name="location[]"]').children('option').prop('selected',true);
				//console.log(jQuery('#search_location_1').val());
			}
			//console.log(jQuery('#search_location_2').val());
		}
	});
    


		
});