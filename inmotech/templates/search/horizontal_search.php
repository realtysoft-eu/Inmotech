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

echo do_shortcode('
[inmolink_property_search_form action="'. $page_url .'" class="ro_search horizontal_search row col-sm-12 mx-0 py-3" ]
[inmolink_property_search_field field="'.$default_ref_param.'" label="'. $label_1 .'"]
[inmolink_multilevel_location levels=2 label="'. $label_2 .'" selected="'.$selected_location.'" parent="'.$parent_location_slug.'"]
[inmolink_property_search_field field="type" selected="'.$selected_type.'" multiselect label="'. $label_3 .'"]
[inmolink_property_search_field field="submit" label="'. $label_10 .'" ]
[inmolink_property_search_field field="bedrooms_min" data="1|1+,2|2+,3|3+,4|4+,5|5+,6|6+,7|7+,8|8+,9|9+,10|10+" label="'. $label_5 .'"]
[inmolink_property_search_field field="bathrooms_min" data="1|1+,2|2+,3|3+,4|4+,5|5+,6|6+,7|7+,8|8+,9|9+,10|10+" label="'. $label_6 .'"]
[inmolink_property_search_field field="list_price_min" selected="'.$selected_list_price_min.'" label="'. $label_8 .'" data="'. $default_price .'" format="€%s" thousands=","]
[inmolink_property_search_field field="list_price_max" selected="'.$selected_list_price_max.'" label="'. $label_9 .'" data="'. $default_price .'" format="€%s" thousands=","]
[inmolink_property_search_field field="listing_type" selected="'.$selected_listing_type.'" label="'. $label_4 .'" data="'. $label_status_dropdown .'"]
[inmolink_property_search_field field="reset" label="'. $label_11 .'" ]
<div class="d-block w-100 px-3 py-1"><a data-toggle="collapse" data-target="#AdvSearch" aria-expanded="false">'. $advanced_search .'</a> | [custom_map_popup_btn show_icon="0" label="'.$map_search.'" label_2="'.$label_2.'" submit_label="'.$label_10.'" not_found_label="'.$not_found_message.'"]</div>
<div id="AdvSearch" class="row col-sm-12 mx-0 pt-3 expand_sch collapse">
	<h2>'. $features_heading .'</h2>
	[inmolink_featurecheckboxes]
	[inmolink_property_search_field field="custom_features_dropdown" parent=""]
</div>

[/inmolink_property_search_form]
');

?>

<script>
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
</style>