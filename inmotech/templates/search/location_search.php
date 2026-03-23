<?php 
$lang_slug = explode("_", get_locale())[0];
$label_2 = ( !empty(getlabels('location')) ) ? getlabels('location') : "Location";
$label_10 = ( !empty(getlabels('submit')) ) ? getlabels('submit') : "Submit";

$search_field_placeholder = $label_10.' '.$label_2; 
?>
<div class="location_search">
	<input type="hidden" class="location_clickable" value="yes">
	<div class="dh-search">
		<?php echo do_shortcode('[search_location_shortcode label="'. $search_field_placeholder .'"]'); ?>
		<button type="button" class="search_location_btn"><?php echo $label_10; ?></button>
	</div>
</div>

<script>
jQuery(document).ready(function(){
    jQuery(document).click(function(e) {
        if (!jQuery(e.target).closest('.location_search').length) {
            jQuery('.searched_locations_div').hide();
        }
    });

	if( jQuery('.search_location_field').length > 0 ) {
		jQuery('.search_location_field').on('keyup', function(){
			var term = jQuery(this).val();
			let location_clickable;
			if(jQuery('.location_clickable').length > 0) {
				location_clickable = jQuery('.location_clickable').val();
			} else {
				location_clickable = 'no';
			}
			jQuery('.searched_locations_div').show();
			search_location( term, location_clickable );
		});
		jQuery('.search_location_btn').click(function(e){
			e.preventDefault();
			var term = jQuery('.search_location_field').val();
			let location_clickable;
			if(jQuery('.location_clickable').length > 0) {
				location_clickable = jQuery('.location_clickable').val();
			} else {
				location_clickable = 'no';
			}
			jQuery('.searched_locations_div').show();
			search_location( term, location_clickable );
		});
	}
});

function search_location( term, location_clickable ){
	
	if( term == '' ){
		jQuery('.searched_locations_div').html('');
		return;
	} 

	<?php 
	$locale = get_locale();
	if( get_locale() == 'en_US' ){
		$locale = 'en_GB';
	}
	if( isset($_GET['lang']) && $_GET['lang'] == 'all' ){
		$_GET['lang'] = 'en';
	}
	if( is_admin() && function_exists('pll_current_language') && isset($_GET['lang']) && $_GET['lang'] != 'en' ){
		$locale = pll_current_language('locale');
	}
	if( isset($_GET['lang']) && $_GET['lang'] == 'en' && $locale != 'en_GB' ){
		$locale = 'en_US';
	}

	$clabels[$locale] = get_option('clabel')[$locale];

	$cus_labels  = array(
		'plstype_txt' => ( isset( $clabels[$locale]['plstype'] ) && !empty( $clabels[$locale]['plstype'] ) ) ? $clabels[$locale]['plstype'] : 'Please type minimum {count} characters...',
		'loading_results_txt' => ( isset( $clabels[$locale]['loading_results'] ) && !empty( $clabels[$locale]['loading_results'] ) ) ? $clabels[$locale]['loading_results'] : 'Loading results...'
	);
	?>

	if( term.length < 3 ) {
		jQuery('.searched_locations_div').html("<div class='searched_location_results'><p><?php echo str_replace('{count}', '3', $cus_labels['plstype_txt']); ?></p></div>");
	}

	if( term.length >= 3 ) {
		jQuery('.searched_locations_div').html("<div class='searched_location_results'><p><?php echo $cus_labels['loading_results_txt']; ?></p></div>");
		jQuery.ajax({
			url: '<?php echo admin_url('admin-ajax.php'); ?>',
			method: 'post',
			data: {
				action: 'search_location_term',
				term: term,
				location_clickable: location_clickable
			},
			success: function(response){
				jQuery('.searched_locations_div').html( response );
			}
		});
	}

}
</script>