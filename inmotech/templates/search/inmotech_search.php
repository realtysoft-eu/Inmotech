<?php
global $wpdb;

$parent_location_slug = isset($atts['parent_location']) ? $atts['parent_location'] : '';

//custom labels start

$lang_slug = explode("_", get_locale())[0];
$page_url = ( !empty(getlabels('result_page_url')) ) ? getlabels('result_page_url') : "/property-search/";
$label_status_dropdown = ( !empty(getlabels('label_status_dropdown')) ) ? getlabels('label_status_dropdown') : "resale|Sale,development|New Developments,long_rental|Rent,short_rental|Holiday";

$less_button = ( !empty(getlabels('less_button')) ) ? getlabels('less_button') : "Less";
$more_button = ( !empty(getlabels('more_button')) ) ? getlabels('more_button') : "More";
$advanced_search = ( !empty(getlabels('advanced_search')) ) ? getlabels('advanced_search') : "Advanced Search";
$map_search = ( !empty(getlabels('map_search')) ) ? getlabels('map_search') : "Map Search";
$map_search_url = ( !empty(getlabels('map_search_url')) ) ? getlabels('map_search_url') : "/map-search/";
$features_heading = ( !empty(getlabels('features_heading')) ) ? getlabels('features_heading') : "Features";
$tab_sale = ( !empty(getlabels('tab_sale')) ) ? getlabels('tab_sale') : "Sales";
$tab_sale_url = ( !empty(getlabels('tab_sale_url')) ) ? getlabels('tab_sale_url') : "/property-search/";
$tab_rent = ( !empty(getlabels('tab_rent')) ) ? getlabels('tab_rent') : "Rent";
$tab_rent_url = ( !empty(getlabels('tab_rent_url')) ) ? getlabels('tab_rent_url') : "/rent/";
$tab_holiday = ( !empty(getlabels('tab_holiday')) ) ? getlabels('tab_holiday') : "Holiday";
$tab_holiday_url = ( !empty(getlabels('tab_holiday_url')) ) ? getlabels('tab_holiday_url') : "/holiday/";
$tab_dev = ( !empty(getlabels('tab_dev')) ) ? getlabels('tab_dev') : "New Developments";
$tab_dev_url = ( !empty(getlabels('tab_dev_url')) ) ? getlabels('tab_dev_url') : "/dev/";
$tab_close = ( !empty(getlabels('close_button')) ) ? getlabels('close_button') : "Close";
$sale_price = ( !empty(getlabels('sale_price')) ) ? getlabels('sale_price') : "50000,100000,125000,150000,175000,200000,225000,250000,275000,300000,350000,400000,450000,500000,550000,600000,650000,700000,800000,900000,1000000,1250000,1500000,1750000,2000000,2500000,3000000,4000000,5000000,6000000,7000000,8000000,9000000,1000000";
$build_size_value = ( !empty(getlabels('build_size_value')) ) ? getlabels('build_size_value') : "";
$plot_size_value = ( !empty(getlabels('plot_size_value')) ) ? getlabels('plot_size_value') : "";
$terrace_size_value = ( !empty(getlabels('terrace_size_value')) ) ? getlabels('terrace_size_value') : "";
$rent_price = ( !empty(getlabels('rent_price')) ) ? getlabels('rent_price') : "300,500,750,1000,1250,1500,2000,2500,3000,5000,10000,25000";
$holiday_price = ( !empty(getlabels('holiday_price')) ) ? getlabels('holiday_price') : "150,250,350,500,750,1000,1250,1500,2000,2500,3000,5000,10000,25000";
$label_order_dropdown = ( !empty(getlabels('order_drop_down')) ) ? getlabels('order_drop_down') : "list_price_asc|Price Ascending,list_price_desc|Price Descending,last_date_desc|Latest";
$order_button = ( !empty(getlabels('order_button')) ) ? getlabels('order_button') : "Order";
$not_found_message = ( !empty(getlabels('not_found_message')) ) ? getlabels('not_found_message') : "Not found";
$not_found_url = ( !empty(getlabels('no_property_url')) ) ? getlabels('no_property_url') : "";

$label_1 = ( !empty(getlabels('ref')) ) ? getlabels('ref') : "Reference";
$label_2 = ( !empty(getlabels('location')) ) ? getlabels('location') : "Location";
$label_sub = ( !empty(getlabels('sublocation')) ) ? getlabels('sublocation') : "Sublocation";
$label_3 = ( !empty(getlabels('property_type')) ) ? getlabels('property_type') : "Property Type";
$label_4 = ( !empty(getlabels('status')) ) ? getlabels('status') : "Status";
$label_5 = ( !empty(getlabels('bed')) ) ? getlabels('bed') : "Bedrooms";
$label_6 = ( !empty(getlabels('bath')) ) ? getlabels('bath') : "Bathrooms";
$label_7 = ( !empty(getlabels('price')) ) ? getlabels('price') : "Price";
$label_8 = ( !empty(getlabels('min_price')) ) ? getlabels('min_price') : "Min. Price";
$label_9 = ( !empty(getlabels('max_price')) ) ? getlabels('max_price') : "Max. Price";
$label_10 = ( !empty(getlabels('submit')) ) ? getlabels('submit') : "Submit";
$label_11 = ( !empty(getlabels('reset')) ) ? getlabels('reset') : "Reset";
$label_13 = ( !empty(getlabels('min_plot')) ) ? getlabels('min_plot') : "Min. Plot";
$label_14 = ( !empty(getlabels('max_plot')) ) ? getlabels('max_plot') : "Max. Plot";
$label_15 = ( !empty(getlabels('min_build')) ) ? getlabels('min_build') : "Min. Built";
$label_16 = ( !empty(getlabels('max_build')) ) ? getlabels('max_build') : "Max. Built";
$label_17 = ( !empty(getlabels('min_terrace')) ) ? getlabels('min_terrace') : "Min. Terrace";
$label_18 = ( !empty(getlabels('max_terrace')) ) ? getlabels('max_terrace') : "Max. Terrace";
$location= array($label_2);
$property_type= array($label_3);
$sublocation = array($label_sub);

//custom labels end
$default_price = $sale_price;
if( isset($_GET['listing_type']) && !empty($_GET['listing_type']) ) {
	if( $_GET['listing_type'] == 'resale' ){
		$default_price = $sale_price;
	}
	if( $_GET['listing_type'] == 'development' ){
		$default_price = $sale_price;
	}
	if( $_GET['listing_type'] == 'long_rental' ){
		$default_price = $rent_price;
	}
	if( $_GET['listing_type'] == 'short_rental' ){
		$default_price = $holiday_price;
	}
}


$selected_location = '';
if( isset($atts['location']) && !empty(trim($atts['location'])) ){
	$selected_location = trim($atts['location']);
}

$selected_type = '';
if( isset($atts['type']) && !empty(trim($atts['type'])) ){
	$selected_type = trim($atts['type']);
}

$selected_feature = '';
if( isset($atts['features']) && !empty(trim($atts['features'])) ){
	$selected_feature = trim($atts['features']);
}

$selected_list_price_min = '';
if( isset($atts['list_price_min']) && !empty(trim($atts['list_price_min'])) ){
	$selected_list_price_min = trim($atts['list_price_min']);
}

$selected_list_price_max = '';
if( isset($atts['list_price_max']) && !empty(trim($atts['list_price_max'])) ){
	$selected_list_price_max = trim($atts['list_price_max']);
}

$selected_listing_type = '';
if( isset($atts['listing_type']) && !empty(trim($atts['listing_type'])) ){
	$selected_listing_type = trim($atts['listing_type']);
	if( isset($selected_listing_type) && !empty($selected_listing_type) ) {
		if( $selected_listing_type == 'resale' ){
			$default_price = $sale_price;
		}
		if( $selected_listing_type == 'development' ){
			$default_price = $sale_price;
		}
		if( $selected_listing_type == 'long_rental' ){
			$default_price = $rent_price;
		}
		if( $selected_listing_type == 'short_rental' ){
			$default_price = $holiday_price;
		}
	}
}

$inmolink_options = get_option('inmolink_option_name');
$default_ref_param = ( isset($inmolink_options['default_ref_param']) ) ? $inmolink_options['default_ref_param'] : "ref_no";

echo do_shortcode('[inmolink_property_search_form action="'. $page_url .'" class="ro_search horizontal_search row col-sm-12 mx-0 py-3" ]
	
	<div class="top_dv">
		<div class="location_dv">
			<a href="javascript:;" class="dv_label location_label" onclick="jQuery(\'.dv_inr\').hide(); jQuery(\'.location_dv_inr\').slideToggle()">'. $label_2 .'</a>
			<div class="dv_inr location_dv_inr" style="display:none;">
				[inmolink_multilevel_location levels=2 label="'. $label_2 .'" parent="'.$parent_location_slug.'" selected="'.$selected_location.'" search_typee="b"]
			</div>
		</div>
		<div class="property_dv">
			<a href="javascript:;" class="dv_label property_label" onclick="jQuery(\'.dv_inr\').hide(); jQuery(\'.property_dv_inr\').slideToggle()">'. $label_3 .'</a>
			<div class="dv_inr property_dv_inr" style="display:none;">
				[inmolink_property_search_field field="type" multiselect label="'. $label_3 .'" selected="'.$selected_type.'" search_typee="b"]
			</div>
		</div>
		<div class="bedbaths_dv">
			<a href="javascript:;" class="dv_label bedbaths_label" onclick="jQuery(\'.dv_inr\').hide(); jQuery(\'.bedbaths_dv_inr\').slideToggle()"><span class="bedroom_labl">'. $label_5 .'</span>/<span class="bathroom_labl">'. $label_6 .'</span></a> 
			<div class="dv_inr bedbaths_dv_inr" style="display:none;">
				<div class="bedrooms">
					<h5>'. $label_5 .'</h5>
					[inmolink_property_search_field field="bedrooms_min" data="1|1+,2|2+,3|3+,4|4+,5|5+,6|6+,7|7+,8|8+,9|9+,10|10+" label="'. $label_5 .'" search_typee="b"]
				</div>
				<div class="bathrooms">
					<h5>'. $label_6 .'</h5>
					[inmolink_property_search_field field="bathrooms_min" data="1|1+,2|2+,3|3+,4|4+,5|5+,6|6+,7|7+,8|8+,9|9+,10|10+" label="'. $label_6 .'" search_typee="b"]
				</div>
			</div>
		</div>
		<div class="pryc_dv">
			<a href="javascript:;" class="dv_label pryc_label" onclick="jQuery(\'.dv_inr\').hide(); jQuery(\'.pryc_dv_inr\').slideToggle()"><span class="minprice_lbl">'. $label_8 .'</span> - <span class="maxprice_lbl">'. $label_9 .'</span></a>
			<div class="dv_inr pryc_dv_inr" style="display:none;">
				<div class="prycs_lst">
					[inmolink_property_search_field field="list_price_min" selected="'.$selected_list_price_min.'" label="'. $label_8 .'" data="'. $default_price .'" format="€%s" thousands="," search_typee="b"]
					[inmolink_property_search_field field="list_price_max" selected="'.$selected_list_price_max.'" label="'. $label_9 .'" data="'. $default_price .'" format="€%s" thousands="," search_typee="b"]
				</div>
			</div>
		</div>
		[inmolink_property_search_field field="submit" label="'. $label_10 .'"]
	</div>

	<div id="AdvSearch" class="collapse afteradvanced_rw">
		<div class="fieldss">
			[inmolink_property_search_field field="build_size_min" label="'.$label_15.'" search_typee="b"]
			[inmolink_property_search_field field="terrace_size_min" label="'.$label_17.'" search_typee="b"]
			[inmolink_property_search_field field="plot_size_min" label="'.$label_13.'" search_typee="b"]
			[inmolink_property_search_field field="'.$default_ref_param.'" label="'.$label_1.'" search_typee="b"]
			[inmolink_property_search_field field="listing_type" selected="'.$selected_listing_type.'" label="'. $label_4 .'" data="'. $label_status_dropdown .'" search_typee="b"]
			<div class="feature_dv">
				<a href="javascript:;" class="dv_label feature_label" onclick="jQuery(\'.dv_inr\').hide(); jQuery(\'.feature_dv_inr\').slideToggle()">'.$features_heading.'</a>
				<div class="dv_inr feature_dv_inr c_popup" style="display:none;">
					[inmolink_property_search_field field="custom_features" selected="'.$selected_feature.'" label="'.$features_heading.'" search_typee="b"]
				</div>
			</div>
		</div>
		<div class="buttons_dv">
			[custom_map_popup_btn show_icon="1" label="'.$map_search.'" label_2="'.$label_2.'" submit_label="'.$label_10.'" not_found_label="'.$not_found_message.'"]
		</div>
	</div>

	<div class="px-3 py-1 beforeadvanced_rw">
		<a data-toggle="collapse" data-target="#AdvSearch" aria-expanded="false" onclick="toggletext()"><span class="txt">'.$more_button.'</span></a>
		<span class="position-relative">
		[inmolink_property_search_field field="reset" ]
		<span class="dashicons dashicons-image-rotate"></span>
		</span>
	</div>

	<div class="b_clear"></div>

	<div class="mobile_submit_btn">
		[inmolink_property_search_field field="submit" label="'. $label_10 .'"]
	</div>

[/inmolink_property_search_form]');

?>


<script>
function toggletext(){
	var el = jQuery('.beforeadvanced_rw a span.txt');
	var txt = el.text();
	if( txt == "<?php echo $more_button; ?>" ){
		el.text("<?php echo $less_button; ?>");
	} else {
		el.text('<?php echo $more_button; ?>');
	}
}

window.onload = function () {
	cinit();
}
function cinit(){

	var loc_len = jQuery('.location_dv_inr input:checked').length;
	if( loc_len == 0 ){
		jQuery('.location_label').text('<?php echo $label_2; ?>');

		jQuery('#search_location_1').html('<option value="0">Areas</option>');
		jQuery('.location_dv_inr input').each(function(){
			var vlll = jQuery(this).val();
			var vlll_title = jQuery(this).parent().find('span.title').text();
			jQuery('#search_location_1').append('<option value="'+vlll+'">'+vlll_title+'</option>');
		});
	}
	if( loc_len == 1 ){
		jQuery('.location_label').text( jQuery('.location_dv_inr input:checked ~ span.title').text() );

		jQuery('#search_location_1').html('<option value="0">Areas</option>');
		var vlll = jQuery('.location_dv_inr input:checked').val();
		var vlll_title = jQuery('.location_dv_inr input:checked ~ span.title').text();
		jQuery('#search_location_1').append('<option value="'+vlll+'" selected>'+vlll_title+'</option>');
	}
	if( loc_len > 1 ){
		jQuery('.location_label').text(loc_len+' selected');

		jQuery('#search_location_1').html('<option value="0">Areas</option>');
		jQuery('.location_dv_inr input:checked').each(function(){
			var vlll = jQuery(this).val();
			var vlll_title = jQuery(this).parent().find('span.title').text();
			jQuery('#search_location_1').append('<option value="'+vlll+'" selected>'+vlll_title+'</option>');
		});
	} 

	var loc_len = jQuery('.property_dv_inr input:checked').length;
	if( loc_len == 0 ){
		jQuery('.property_label').text('<?php echo $label_3; ?>');
	}
	if( loc_len == 1 ){
		jQuery('.property_label').text( jQuery('.property_dv_inr input:checked ~ span.title').text() );
	}
	if( loc_len > 1 ){
		jQuery('.property_label').text(loc_len+' selected');
	} 

	var loc_len = jQuery('.bedrooms input:checked').length;
	if( loc_len == 0 ){
		jQuery('.bedroom_labl').text('<?php echo $label_5; ?>');
	}
	if( loc_len == 1 ){
		jQuery('.bedroom_labl').text( jQuery('.bedrooms input:checked ~ span').text() );
	}
	if( loc_len > 1 ){
		jQuery('.bedroom_labl').text(loc_len+' selected');
	} 

	var loc_len = jQuery('.bathrooms input:checked').length;
	if( loc_len == 0 ){
		jQuery('.bathroom_labl').text('<?php echo $label_6; ?>');
	}
	if( loc_len == 1 ){
		jQuery('.bathroom_labl').text( jQuery('.bathrooms input:checked ~ span').text() );
	}
	if( loc_len > 1 ){
		jQuery('.bathroom_labl').text(loc_len+' selected');
	}

	var minprice_len = jQuery('.pryc_dv_inr .list_price_min:checked').length;
	if(minprice_len > 0){
		var minprice = jQuery('.pryc_dv_inr .list_price_min:checked ~ span').text();
		jQuery('.minprice_lbl').text( minprice );
	} else {
		var minprice = "0";
		jQuery('.minprice_lbl').text("<?php echo $label_8; ?>");
	}

	var maxprice_len = jQuery('.pryc_dv_inr .list_price_max:checked').length;
	if(maxprice_len > 0){
		var maxprice = jQuery('.pryc_dv_inr .list_price_max:checked ~ span').text();
		jQuery('.maxprice_lbl').text( maxprice );
	} else {
		var maxprice = "0";
		jQuery('.maxprice_lbl').text("<?php echo $label_9; ?>");
	}

	var ftr_len = jQuery('.feature_dv_inr input:checked').length;
	if( ftr_len == 0 ){
		jQuery('.feature_label').text('<?php echo $features_heading; ?>');
	}
	if( ftr_len == 1 ){
		jQuery('.feature_label').text( jQuery('.feature_dv_inr input:checked ~ span').text() );
	}
	if( ftr_len > 1 ){
		jQuery('.feature_label').text(ftr_len+' selected');
	} 
	
}

jQuery('.location_dv_inr input').on('change', function(){
	var loc_len = jQuery('.location_dv_inr input:checked').length;
	if( loc_len == 0 ){
		jQuery('.location_label').text('<?php echo $label_2; ?>');

		jQuery('#search_location_1').html('<option value="0">Areas</option>');
		jQuery('.location_dv_inr input').each(function(){
			var vlll = jQuery(this).val();
			var vlll_title = jQuery(this).parent().find('span.title').text();
			jQuery('#search_location_1').append('<option value="'+vlll+'">'+vlll_title+'</option>');
		});
	}
	if( loc_len == 1 ){
		jQuery('.location_label').text( jQuery('.location_dv_inr input:checked ~ span.title').text() );

		jQuery('#search_location_1').html('<option value="0">Areas</option>');
		var vlll = jQuery('.location_dv_inr input:checked').val();
		var vlll_title = jQuery('.location_dv_inr input:checked ~ span.title').text();
		jQuery('#search_location_1').append('<option value="'+vlll+'" selected>'+vlll_title+'</option>');
	}
	if( loc_len > 1 ){
		jQuery('.location_label').text(loc_len+' selected');

		jQuery('#search_location_1').html('<option value="0">Areas</option>');
		jQuery('.location_dv_inr input:checked').each(function(){
			var vlll = jQuery(this).val();
			var vlll_title = jQuery(this).parent().find('span.title').text();
			jQuery('#search_location_1').append('<option value="'+vlll+'" selected>'+vlll_title+'</option>');
		});
	} 
});

jQuery('.property_dv_inr input').on('change', function(){
	var loc_len = jQuery('.property_dv_inr input:checked').length;
	if( loc_len == 0 ){
		jQuery('.property_label').text('<?php echo $label_3; ?>');
	}
	if( loc_len == 1 ){
		jQuery('.property_label').text( jQuery('.property_dv_inr input:checked ~ span.title').text() );
	}
	if( loc_len > 1 ){
		jQuery('.property_label').text(loc_len+' selected');
	} 
});

jQuery('.bedrooms input').on('change', function(){
	var loc_len = jQuery('.bedrooms input:checked').length;
	if( loc_len == 0 ){
		jQuery('.bedroom_labl').text('<?php echo $label_5; ?>');
	}
	if( loc_len == 1 ){
		jQuery('.bedroom_labl').text( jQuery('.bedrooms input:checked ~ span').text() );
	}
	if( loc_len > 1 ){
		jQuery('.bedroom_labl').text(loc_len+' selected');
	} 
});

jQuery('.bathrooms input').on('change', function(){
	var loc_len = jQuery('.bathrooms input:checked').length;
	if( loc_len == 0 ){
		jQuery('.bathroom_labl').text('<?php echo $label_6; ?>');
	}
	if( loc_len == 1 ){
		jQuery('.bathroom_labl').text( jQuery('.bathrooms input:checked ~ span').text() );
	}
	if( loc_len > 1 ){
		jQuery('.bathroom_labl').text(loc_len+' selected');
	} 
});

jQuery('.pryc_dv_inr input').on('change', function(){

	var minprice_len = jQuery('.pryc_dv_inr .list_price_min:checked').length;
	if(minprice_len > 0){
		var minprice = jQuery('.pryc_dv_inr .list_price_min:checked ~ span').text();
		jQuery('.minprice_lbl').text( minprice );
	} else {
		var minprice = "0";
		jQuery('.minprice_lbl').text("<?php echo $label_8; ?>");
	}

	var maxprice_len = jQuery('.pryc_dv_inr .list_price_max:checked').length;
	if(maxprice_len > 0){
		var maxprice = jQuery('.pryc_dv_inr .list_price_max:checked ~ span').text();
		jQuery('.maxprice_lbl').text( maxprice );
	} else {
		var maxprice = "0";
		jQuery('.maxprice_lbl').text("<?php echo $label_9; ?>");
	}

});

function updatelabels_price(){
	var minprice_len = jQuery('.pryc_dv_inr .list_price_min:checked').length;
	if(minprice_len > 0){
		var minprice = jQuery('.pryc_dv_inr .list_price_min:checked ~ span').text();
		jQuery('.minprice_lbl').text( minprice );
	} else {
		var minprice = "0";
		jQuery('.minprice_lbl').text("<?php echo $label_8; ?>");
	}

	var maxprice_len = jQuery('.pryc_dv_inr .list_price_max:checked').length;
	if(maxprice_len > 0){
		var maxprice = jQuery('.pryc_dv_inr .list_price_max:checked ~ span').text();
		jQuery('.maxprice_lbl').text( maxprice );
	} else {
		var maxprice = "0";
		jQuery('.maxprice_lbl').text("<?php echo $label_9; ?>");
	}
}

jQuery('.feature_dv_inr input').on('change', function(){
	var ftr_len = jQuery('.feature_dv_inr input:checked').length;
	if( ftr_len == 0 ){
		jQuery('.feature_label').text('<?php echo $features_heading; ?>');
	}
	if( ftr_len == 1 ){
		jQuery('.feature_label').text( jQuery('.feature_dv_inr input:checked ~ span').text() );
	}
	if( ftr_len > 1 ){
		jQuery('.feature_label').text(ftr_len+' selected');
	} 
});

jQuery('#loc_search').on('keyup', function(){
	if( jQuery(this).val() != "" ){
		jQuery('.sub_loc_div').show();
	} else {
		jQuery('.sub_loc_div').hide();
	}
	var txt_input = jQuery(this).val().toLowerCase();
	jQuery('.loc_search_sec .mnlabel').each(function(){
		var dvv = jQuery(this);
		var rowlabel = dvv.find('span.title').text().toLowerCase();
		if( rowlabel.includes(txt_input) ){
			dvv.css('display', 'flex');
		} else {
			dvv.css('display', 'none');
		}
	});
});

jQuery('#tp_search').on('keyup', function(){
	if( jQuery(this).val() != "" ){
		jQuery('.sub_loc_div').show();
	} else {
		jQuery('.sub_loc_div').hide();
	}
	var txt_input = jQuery(this).val().toLowerCase();
	jQuery('.tp_search_sec .mnlabel').each(function(){
		var dvv = jQuery(this);
		var rowlabel = dvv.find('span.title').text().toLowerCase();
		if( rowlabel.includes(txt_input) ){
			dvv.css('display', 'flex');
		} else {
			dvv.css('display', 'none');
		}
	});
});

function onsearch_func(){
	jQuery('#loc_search').on('keyup', function(){
		if( jQuery(this).val() != "" ){
			jQuery('.sub_loc_div').show();
		} else {
			jQuery('.sub_loc_div').hide();
		}
		var txt_input = jQuery(this).val().toLowerCase();
		jQuery('.loc_search_sec .mnlabel').each(function(){
			var dvv = jQuery(this);
			var rowlabel = dvv.find('span.title').text().toLowerCase();
			if( rowlabel.includes(txt_input) ){
				dvv.css('display', 'flex');
			} else {
				dvv.css('display', 'none');
			}
		});
	});

	jQuery('#tp_search').on('keyup', function(){
		if( jQuery(this).val() != "" ){
			jQuery('.sub_loc_div').show();
		} else {
			jQuery('.sub_loc_div').hide();
		}
		var txt_input = jQuery(this).val().toLowerCase();
		jQuery('.tp_search_sec .mnlabel').each(function(){
			var dvv = jQuery(this);
			var rowlabel = dvv.find('span.title').text().toLowerCase();
			if( rowlabel.includes(txt_input) ){
				dvv.css('display', 'flex');
			} else {
				dvv.css('display', 'none');
			}
		});
	});
}

jQuery(document).ready(function(){
    jQuery(document).on("click touchstart", 'html, body', function(e) {
        var container = jQuery(".dv_label");
        var containerr = jQuery(".dv_inr");
        if (!container.is(e.target) && container.has(e.target).length === 0 && !containerr.is(e.target) && containerr.has(e.target).length === 0) {
            jQuery(".dv_inr").hide();
        }
    });

    jQuery('#details [type="reset"]').click(function(e){
    	e.preventDefault();
			jQuery('input[type="text"], input[type="number"], select').val("");
			jQuery('input[type="checkbox"], input[type="radio"]').each(function(){
				jQuery(this).prop('checked',false);
			});
			cinit();
		});
	jQuery('.beforeadvanced_rw a').click(function(e){
		jQuery('.beforeadvanced_rw .position-relative').toggleClass('negTop');
		});
});

jQuery(".search_location_2").multiselect({
	noneSelectedText: '<?php echo $sublocation[0] ?>',
	selectedList:1,
}).multiselectfilter();

jQuery(".PropertyType").multiselect({
	noneSelectedText: '<?php echo $property_type[0] ?>',
	selectedList:1,
}).multiselectfilter();	

jQuery(".LocationType").multiselect({
	noneSelectedText: '<?php echo $location[0] ?>',
	selectedList:1,
}).multiselectfilter();
</script>
<style>
.horizontal_search {max-width:1100px;margin:0 auto !important;}
.horizontal_search > input,
.horizontal_search > select,
.horizontal_search > button {width: 17.5% !important; display: inline-block; height: 40px; line-height: 20px; margin: 6px; padding: 0px 0px 0px 10px; border: 1px solid #dedede !important; background: #fff !important;  box-sizing: border-box; font-size: 13px; font-weight:400;}
.horizontal_search > input[type='submit'] {width: 23.4% !important;border: 0px !important; cursor:pointer;padding: 0px !important;}
.horizontal_search .expand_sch ul {display:block;width:100%;}
.horizontal_search > select[name='listing_type'] + button, .horizontal_search > select[name='listing_type'], .horizontal_search > input[type='reset']{width: 11.2% !important;}
.horizontal_search > input[type="reset"] {background: #000 !important;padding: 0px;color:#fff;}
	
@media only screen and ( min-width: 981px ) and ( max-width: 1100px ) { 
	.horizontal_search > input[type="submit"] { order: 2; }
	.horizontal_search .adv-text, .horizontal_search #AdvSearch { order: 3; }
}
	
@media only screen and ( min-width: 768px ) and ( max-width: 980px ) {
	#searchform.horizontal_search > input[type="submit"] { width: 65% !important; flex: 0 0 65%; }
	.horizontal_search .adv-text, .horizontal_search #AdvSearch { order: 33; }
}
	
@media (max-width:1100px) and (min-width:600px) {
	.horizontal_search > input, .horizontal_search > select, .horizontal_search > button {width: 29% !important;}
	.horizontal_search #counter_submit {width: 31% !important;}
	.horizontal_search li[class^="feature_"] {width:33% !important;}
}
@media (max-width:599px) {
	.horizontal_search > input, .horizontal_search > select, .horizontal_search > button, .horizontal_search #counter_submit, .horizontal_search li[class^="feature_"] {width: 100% !important;}
	.horizontal_search #AdvSearch h2 {font-size: 20px;}
    .horizontal_search > select[name="bedrooms_min"], .horizontal_search > select[name="bathrooms_min"], .horizontal_search > select[name="list_price_min"], .horizontal_search > select[name="list_price_max"] { width: 100% !important; }
    .horizontal_search > input[type="submit"] {order:20;}
	.horizontal_search .adv-text, .horizontal_search #AdvSearch { order: 21; }
    .horizontal_search > input[type="reset"] {order:19;}
}

form#details {
    display: block !important;
}
.b_clear {
	clear: both;
}
.top_dv {
    background: rgba(0,0,0,.4);
    padding: 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.location_dv, .property_dv, .bedbaths_dv, .pryc_dv, .feature_dv {
    background: #fff;
    width: 19%;
    border-radius: 3px;
    position: relative;
}
.feature_dv {
	width: 17%; /*20*/
}
.location_label, .property_label, .bedbaths_label, .pryc_label, .feature_label {
    color: #000;
    text-decoration: none;
    font-size: 13px;
    padding: 0 10px;
    display: block;
    height: 40px;
    line-height: 40px;
    border: 1px solid #ccc;
    white-space: nowrap;
    overflow: hidden;
}
.feature_label {
    height: auto;
}
.location_dv_inr, .property_dv_inr, .bedbaths_dv_inr, .pryc_dv_inr, .feature_dv_inr {
    position: absolute;
    width: 378px;
    background: rgba(255, 255, 255, 0.95);
    z-index: 999;
    box-shadow: 0 0 3px 0 rgba(0,0,0,.5);
    padding: 10px;
    margin-top: 5px;
}
.bedbaths_dv_inr,
.feature_dv_inr {
	width: 475px;
}
.location_dv_inr,
.property_dv_inr,
.pryc_dv_inr,
.feature_dv_inr {
    overflow-x: hidden;
    overflow-y: scroll;
    max-height: 220px;
}
.pryc_dv_inr {
	max-height: 388px;
}
.top_dv input[type="text"],
.top_dv input[type="email"],
.top_dv input[type="tel"],
.top_dv input[type="phone"], 
.top_dv select, 
.top_dv button {
    font-size: 13px !important;
    height: 40px !important;
    line-height: 40px !important;
    padding: 0 10px !important;
    width: 19% !important;
    border-radius: 3px !important;
    background: #fff !important;
    box-shadow: unset !important;
    border:1px solid #ccc !important;
}
.top_dv input[type="submit"],
.afteradvanced_rw input[type="submit"] {
    font-size: 13px !important;
    height: 40px !important;
    line-height: 40px !important;
    padding: 0 10px !important;
    width: 19% !important;
    border-radius: 3px !important;
    background: #fff !important;
    box-shadow: unset !important;
    border:1px solid #ccc !important;

    background: #00aca3 !important;
    color: #fff !important;
    border-color: #00aca3 !important;
    font-weight: 600 !important;
    cursor: pointer;
    text-transform: uppercase;
    letter-spacing: 1px;
}
.top_dv input[type="submit"]:hover {
	background:none !important;
}
.top_dv .ui-multiselect span.ui-icon {
	display: none !important;
}

.afteradvanced_rw {
	background: rgba(0,0,0,.4);
	padding:0 20px 20px !important;
  align-items: center;
  justify-content: space-between;
}
.afteradvanced_rw.collapse.show {
    display: flex !important;
}
.afteradvanced_rw .buttons_dv {
		margin-left: auto;
    padding-right: 206px;
    width: 48.5%;
}
.beforeadvanced_rw {
	background: rgba(0,0,0,.4);
	padding:0 !important;
}
.beforeadvanced_rw {
    float: right;
    width: 230px !important;
	display:flex;
	padding-right: 20px !important;
	align-items: flex-start;
}
.beforeadvanced_rw a {
    padding:7px 10px;
    border: 1px solid #fff;
    color: #fff !important;
    text-decoration: none !important;
    display: block !important;
    text-align: center;
    margin: 10px 20px 20px;
    font-size: 11px;
	flex-grow:1;
}
.beforeadvanced_rw a:hover {
	color: #000 !important;
	background: #fff !important;
}
.beforeadvanced_rw .inmoReset {
	flex-grow:1;
	border: 0px;
    background:transparent;
    color: #fff;
    cursor: pointer;
    height: 42px;
    margin-top: 9px;
	opacity:0;
	width:30px;
	position:absolute;
}
.beforeadvanced_rw .position-relative .dashicons {margin-top:20px;}

.beforeadvanced_rw .position-relative.negTop {
	margin-top:-61px;
}


.beforeadvanced_rw a[aria-expanded="true"] {
    margin: 0 20px 20px;
    margin-top: -61px;
    position: relative;
	height: 40px;
}
.beforeadvanced_rw a[aria-expanded="true"] + .beforeadvanced_rw .inmoReset {
	margin-top:-61px;
}
.afteradvanced_rw .buttons_dv a {
    padding: 10px;
    border: 1px solid #fff;
    color: #fff !important;
    text-decoration: none !important;
    display: block !important;
    text-align: center;
    margin: 0;
    padding: 7px 20px;
}
.afteradvanced_rw .buttons_dv a i, 
.beforeadvanced_rw a i {
	margin-right: 10px;
}

.afteradvanced_rw .buttons_dv a:hover {
	color: #000 !important;
	background: #fff !important;
}
.afteradvanced_rw .buttons_dv {
	display: none;
}
.afteradvanced_rw.collapse.show .buttons_dv {
	display: block;
}
.afteradvanced_rw input[type="text"],
.afteradvanced_rw input[type="email"],
.afteradvanced_rw input[type="tel"],
.afteradvanced_rw input[type="phone"], 
.afteradvanced_rw select, 
.afteradvanced_rw button {
    font-size: 13px !important;
    height: 40px !important;
    line-height: 40px !important;
    padding: 0 10px !important;
    width: 19% !important;
    border-radius: 3px !important;
    background: #fff !important;
    box-shadow: unset !important;
    border:1px solid #ccc !important;
    margin: 0 14px 0 0;
}

.bedbaths_dv_inr div.bedrooms,
.bedbaths_dv_inr div.bathrooms {
	padding:20px 0;
}
.bedbaths_dv_inr div.bedrooms {
	border-bottom: 1px solid rgba(0,0,0,.3);
	padding-top: 5px;
}
.bedbaths_dv_inr div.bathrooms {
	padding-bottom: 5px;
}
.bedbaths_dv_inr h5 {
    margin: 0 0 5px;
    font-size: 14px;
}
.bedbaths_dv_inr select {
    width: 100% !important;
}

.bedlist_maindv,
.bathlist_maindv {
    display: flex;
    flex-wrap: wrap;
}
.bedlist_maindv label,
.bathlist_maindv label {
    margin: 0 5px 5px 0px;
    display: block;
    text-align: center;
    position: relative;
}
.bedlist_maindv label input,
.bathlist_maindv label input {
    appearance: none !important;
    width: 40px !important;
    height: 40px !important;
    border: 1px solid #000 !important;
    display: block !important;
    padding: 0 !important;
}
.bedlist_maindv label input:checked::after,
.bathlist_maindv label input:checked::after {
    position: absolute;
    content: '';
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: #000;
    border-radius: 0;
}
.bedlist_maindv label span,
.bathlist_maindv label span {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    color: #000;
    z-index: 122;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
}
.bedlist_maindv label input:checked ~ span,
.bathlist_maindv label input:checked ~ span {
    color: #fff !important;
}

.main_loc_label,
.sub_loc_label {
    margin-top: 10px;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.main_loc_label:first-child,
.sub_loc_label:first-child {
	margin-top: 0;
}
.main_loc_label input, 
.sub_loc_label input {
    appearance: none;
    width: 15px !important;
    height: 15px !important;
    border: 1px solid #000;
    line-height: normal !important;
    padding: 0 !important;
    position: relative;
}
.main_loc_label input:checked::before, 
.sub_loc_label input:checked::before {
    position: absolute;
    color: #fff;
    background: #000;
    width: 100%;
    height: 100%;
    font-size: 11px;
    font-weight: normal !important;
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: FontAwesome;
    text-rendering: auto;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
    content: "\f00c";
}
.main_loc_label .title {
    margin: 0 !important;
    line-height: normal;
    text-align: left;
    display: block;
    width: 80%;
}
.main_loc_label span.toggle {
    width: 20px;
    height: 20px;
    line-height: normal;
    text-align: center;
    justify-content: center;
    align-items: center;
    display: flex;
    font-size: 20px;
    cursor: pointer;
}
.sub_loc_div {
	margin:5px 0;
	padding: 0 0 0 28px;
}
.sub_loc_label .title {
    margin: 0 !important;
    line-height: normal;
    text-align: left;
    display: block;
    width: 88%;
}

.prycs_lst {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
}
.min_pricelist_maindv, .max_pricelist_maindv {
    width: 48%;
}
.prycs_lst h5 {
    margin: 5px 0;
    text-align: center;
    font-size: 13px;
}
.min_pricelist_maindv label,
.max_pricelist_maindv label {
    margin: 0 5px 5px 0px;
    display: block;
    text-align: center;
    position: relative;
    cursor: pointer;
}
.min_pricelist_maindv label input, 
.max_pricelist_maindv label input {
    appearance: none !important;
    width: 100% !important;
    border: 1px solid #000 !important;
    display: block !important;
    padding: 15px 5px !important;
    cursor: pointer;
}
.min_pricelist_maindv label input:checked::after,
.max_pricelist_maindv label input:checked::after {
    position: absolute;
    content: '';
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: #000;
    border-radius: 0;
}
.min_pricelist_maindv label span,
.max_pricelist_maindv label span {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    color: #000;
    z-index: 122;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
}
.min_pricelist_maindv label input:checked ~ span,
.max_pricelist_maindv label input:checked ~ span {
    color: #fff !important;
}

.fieldss {
    display: flex;
    flex-wrap: wrap;
}
.fieldss input[type="text"] {
    width: 10% !important; /*13*/
}
.fieldss select {
    width: 15% !important;
    height: 42px !important;
}

.cfeature_collss {
    display: flex;
    flex-wrap: wrap;
}
.cfeature_col {
    width: 31%;
    margin: 8px 5px;
}

.c_searchfield {
    position: relative;
    width: 100% !important;
    border: 1px solid #ccc !important;
    border-radius: 3px !important;
    padding: 5px 8px;
    line-height: normal;
    height: auto !important;
    outline: none !important;
    margin: 0 0 15px;
    font-size: 13px !important;
}

.mobile_submit_btn {
	display: none;
}
.mobile_submit_btn input {
	font-size: 13px !important;
    height: 40px !important;
    line-height: 40px !important;
    padding: 0 10px !important;
    width: 100% !important;
    border-radius: 3px !important;
    background: #fff !important;
    box-shadow: unset !important;
    border:1px solid #ccc !important;

    background: #00aca3 !important;
    color: #fff !important;
    border-color: #00aca3 !important;
    font-weight: 600 !important;
    cursor: pointer;
    text-transform: uppercase;
    letter-spacing: 1px;
}
.mobile_submit_btn:hover {
	background: transparent !important;
}

.c_popup {
    position: fixed;
    top: 20vh;
    left: 25vw;
    width: 50vw;
    height: 100%;
    max-width: 800px;
    max-height: 60vh;
    overflow-x: hidden;
}

.cfeature_col .main_loc_label input[type=checkbox] {display: none !important;}


@media (max-width: 1024px){
	.top_dv {
    display: block;
    padding-bottom: 5px;
	}
	.location_dv, .property_dv, .bedbaths_dv, .pryc_dv, .feature_dv {
		width: 100% !important;
		margin: 0 0 10px !important;
	}
	.location_dv_inr, .property_dv_inr, .bedbaths_dv_inr, .pryc_dv_inr, .feature_dv_inr {
		width: 100%;
	}
	.top_dv input[type="submit"], .afteradvanced_rw input[type="submit"] {
    	width: 100% !important;
	}
	.beforeadvanced_rw {
    	width: 100% !important;
	}
	.afteradvanced_rw.collapse.show {
    	display: block !important;
	}
	.fieldss {
		display: block !important;
	}
	.fieldss * {
    	box-sizing: border-box !important;
	}
	.fieldss input[type="text"],
	.fieldss select {
	    width: 100% !important;
	    margin: 0 0 10px;
	}
	.afteradvanced_rw .buttons_dv {
	    margin-left: 0;
	    padding-right: 0;
	    width: 100% !important;
	}
	.beforeadvanced_rw a[aria-expanded="true"] {
		margin-top: -10px;
	}
	.cfeature_collss {
	    display: block;
	    flex-wrap: unset;
	}
	.cfeature_col {
	    width: 100%;
	    margin: 8px 0;
	}

	.top_dv input[type="submit"]{
		display: none;
	}

	.mobile_submit_btn {
		display: block;
	}

	.c_popup {
		left: 0;
		width: 100%;
	}
}


.showmap_butn_div {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,.5);
    z-index: 9999999999;
    display: none;
}
.showmap_butn_div_container {
    position: relative;
    margin: 20vh auto;
    max-height: 400px;
    overflow-x: hidden;
    background: #fff;
    max-width: 1067px;
}
.showmap_butn_div_container_close {
    position: absolute;
    top: 0;
    right: 0;
    width: 30px;
    height: 30px;
    background: #000;
    color: #fff;
    font-size: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 999999;
    text-decoration: none;
}
.search_map {
    position: relative;
    margin: 0 auto;
    max-width: 1067px;
    text-align: center;
    height: 383px;
}
.search_map .main_text {
  position: absolute;
  left: 0;
  right: 0;
  bottom: 20px;
  color: #ccc;
  font-size: 30px;
  z-index: 11;
}
.search_map svg {
  width: 100%;
  height: 100%;
  background-color: #eee;
}
.search_map polygon {
    stroke: #fff;
    stroke-width: 4;
    stroke-miterlimit: 10;
    cursor: pointer;
    fill:#eee;
}
.search_map polygon:hover,
.search_map polygon.hover {
  stroke: #fff;
  fill: #f9dabb;
}
.search_map .labels {
    position: absolute;
    left: 0;
    top: 0;
    display: inline-block;
    font-size: 11px;
    width: 50px;
    height: 60px;
    word-break: break-word;
    text-align: center;
    text-decoration: none;
    color: #555;
    line-height: normal;
}
.selected_loc {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    min-height: 100%;
    background: rgba(255,255,255,.9);
    display: none;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    flex-wrap: wrap;
    padding: 20px 20%;
    z-index: 999;
    overflow-x:hidden;
}
.selected_loc.shw {
	display: flex;
}
h3.maincat_title_heading {
    font-size: 20px;
    margin: 0 0 20px;
}
.mp_btns {
	display:flex;
	flex-wrap: wrap;
	flex-direction: column;
}
.mp_btns a {
    background: #000;
    color: #fff;
    display: inline-block;
    margin-top: 20px;
    border-radius: 50px;
    padding: 10px 40px;
}
.psublocs {
    display: flex;
    align-items: flex-start;
    justify-content: center;
    flex-wrap: wrap;
}
.psublocs label {
    display: inline-flex;
    justify-content: center;
    align-items: flex-start;
    margin: 4px 8px;
}
.psublocs input {
    width: 15px;
    height: 15px;
    margin-top: 3px;
    margin-right: 3px;
}
.psublocs span.nme {
    font-size: 13px;
    font-weight: bold;
    display: inline-block;
    text-align: left;
}

@media (max-width: 800px){
	.afteradvanced_rw .buttons_dv a {
		display: none !important;
	}
	.search_map svg {
    display: none;
	}
	.search_map .labels {
    position: relative !important;
    top: auto !important;
    left: auto !important;
    width: auto !important;
    height: auto !important;
    display: block !important;
    line-height: normal !important;
    font-size: 13px !important;
    margin: auto !important;
    padding: 10px 15px;
    border-top: 1px solid #eee;
	}
	.selected_loc {
		padding: 15px 10%;
	}
	.selected_loc.shw {
		position: fixed;
	}
	h3.maincat_title_heading {
    font-size: 18px;
    margin: 0 0 20px;
    padding: 0;
	}
	.psublocs {
    max-height: 150px;
    overflow-x: hidden;
	}
	.mp_btns a {
		display: block;
    padding: 10px 20px;
    width: 100%;
	}
	.beforeadvanced_rw .position-relative.negTop {
		margin-top:-20px;
	}
}
</style>
