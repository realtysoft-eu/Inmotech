<div class="kyero_search">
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

$search_field_placeholder = $label_10.' '.$label_2; 


$section_status_list = '';
$selected_section_status_list = get_option('section_status_list');
if( !empty($selected_section_status_list) ){
	$sts = [];
	foreach( $selected_section_status_list as $vlll ) {
		$sts[] = str_replace("___", "|", $vlll);
	}
	$section_status_list = implode(",", $sts);
}

$section_features_list = '';
$selected_section_features_list = get_option('section_features_list');
if( !empty($selected_section_features_list) ){
	$section_features_list = implode(",", $selected_section_features_list);
}

$section_outside_space_list = '';
$selected_section_outside_space_list = get_option('section_outside_space_list');
if( !empty($selected_section_outside_space_list) ){
	$section_outside_space_list = implode(",", $selected_section_outside_space_list);
}

$section_pool_list = '';
$selected_section_pool_list = get_option('section_pool_list');
if( !empty($selected_section_pool_list) ){
	$section_pool_list = implode(",", $selected_section_pool_list);
}

$section_location_list = '';
$selected_section_location_list = get_option('section_location_list');
if( !empty($selected_section_location_list) ){
	$section_location_list = implode(",", $selected_section_location_list);
}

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
	'Any' => ( isset( $clabels[$locale]['any'] ) && !empty( $clabels[$locale]['any'] ) ) ? $clabels[$locale]['any'] : 'Any',
	'More filters' => ( isset( $clabels[$locale]['more_filters'] ) && !empty( $clabels[$locale]['more_filters'] ) ) ? $clabels[$locale]['more_filters'] : 'More filters',
	'Min' => ( isset( $clabels[$locale]['min'] ) && !empty( $clabels[$locale]['min'] ) ) ? $clabels[$locale]['min'] : 'Min.',
	'Max' => ( isset( $clabels[$locale]['max'] ) && !empty( $clabels[$locale]['max'] ) ) ? $clabels[$locale]['max'] : 'Max.',
	'Outside space' => ( isset( $clabels[$locale]['outside_space'] ) && !empty( $clabels[$locale]['outside_space'] ) ) ? $clabels[$locale]['outside_space'] : 'Outside space',
	'Pool' => ( isset( $clabels[$locale]['pool'] ) && !empty( $clabels[$locale]['pool'] ) ) ? $clabels[$locale]['pool'] : 'Pool'
);

$inmolink_options = get_option('inmolink_option_name');
$default_ref_param = ( isset($inmolink_options['default_ref_param']) ) ? $inmolink_options['default_ref_param'] : "ref_no";

echo do_shortcode('[inmolink_property_search_form action="'. $page_url .'" class="ro_search horizontal_search row col-sm-12 mx-0 py-3" ]
	<div class="detail-search">
		<div class="search-nav">
			<div class="ds-search-field">
				[search_location_shortcode label="'. $search_field_placeholder .'" selected_location="'.$selected_location.'"]
			</div>
			<div class="ds-price">
				<div class="search-dropdown">
					<button type="button" class="price-btn whitebg">
						<div class="search-dropdown-text">'.$cus_labels['Any'].' '.strtolower($label_7).'</div>
						<svg class="dropdown-icon" width="11" height="7" viewBox="0 0 11 7" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M4.825 6.698c.37.402.98.403 1.35.001l4.546-4.93a1.1 1.1 0 000-1.465.903.903 0 00-1.351 0L5.5 4.501 1.63.304a.903.903 0 00-1.351 0 1.1 1.1 0 000 1.465l4.546 4.93z" fill="currentColor"></path>
						</svg>
						<svg class="close-icon" width="11" height="2" viewBox="0 0 13 2" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="13" height="2" rx="1" fill="#2C2C35"></rect></svg>
					</button>
					<div style="width: 24rem;" class="search-dropdown-content">
						<div class="price-content">
							<div class="price-h">
								<svg width="25" height="21" viewBox="0 0 25 21" fill="none" xmlns="http://www.w3.org/2000/svg"><g clip-path="url(#icon-price_svg__clip0)" fill="#3B3C54"><path d="M11.483-.002l-.071.055L.31 9.723a.906.906 0 00-.308.615c-.02.24.054.473.205.657a.872.872 0 00.675.321.857.857 0 00.57-.215l1.54-1.342.766-.667.505-.44v7.779c0 2.257 1.787 4.094 3.983 4.094H15.7c2.196 0 3.983-1.837 3.983-4.094V8.665l.506.44 2.357 2.059c.162.14.36.215.571.215.26 0 .506-.117.674-.32a.914.914 0 00.206-.657.906.906 0 00-.307-.615L12.554.067l-.07-.054-.066-.044-.079-.042-.072-.03-.062-.02-.068-.016-.073-.011-.061-.004h-.033l-.056.002-.054.005-.053.009-.05.012-.079.024-.07.03-.078.04-.047.03zm.32 2.013L12 1.838l.198.173 5.474 4.777.052.045.028.064.164.365.03.064v9.007c0 1.26-.996 2.286-2.22 2.286H8.274c-1.223 0-2.218-1.026-2.218-2.286V7.326l.029-.064.164-.365.028-.063.052-.046 5.474-4.777z"></path><path d="M15.356 15.048a17.39 17.39 0 00-.304-.708c-.095-.208-.218-.27-.446-.217-.29.066-.573.154-.863.213-.559.117-1.12.128-1.671-.046-.693-.218-1.061-.72-1.287-1.366h1.876a.265.265 0 00.266-.266v-.592a.265.265 0 00-.266-.266h-2.056c0-.165-.002-.323 0-.482h2.056a.265.265 0 00.266-.265v-.592a.265.265 0 00-.266-.266h-1.797c0-.007 0-.014.003-.018.216-.49.53-.884 1.046-1.09.6-.237 1.214-.231 1.832-.104.293.06.58.15.874.216.213.049.338-.014.43-.214.105-.23.202-.464.3-.699.091-.221.037-.377-.171-.5a1.11 1.11 0 00-.162-.077c-.867-.338-1.76-.464-2.682-.316-.649.104-1.255.327-1.778.733-.66.51-1.087 1.185-1.335 1.977l-.031.092h-.924a.265.265 0 00-.266.266v.591c0 .148.119.267.266.267h.728v.481h-.728a.265.265 0 00-.266.266v.592c0 .147.119.266.266.266h.877c.067.215.122.435.207.641.444 1.072 1.188 1.834 2.308 2.197.926.3 1.859.291 2.792.034.242-.066.483-.153.713-.259.223-.102.28-.275.193-.489z"></path></g><defs><clipPath id="icon-price_svg__clip0"><path fill="#fff" d="M0 0h25v20.37H0z"></path></clipPath></defs></svg>
								<p>'.$label_7.'</p>
							</div>
						</div>
						<div class="price-values">
							<div class="select-min">
								[inmolink_property_search_field field="list_price_min" selected="'.$selected_list_price_min.'" label="'. $label_8 .'" data="'. $default_price .'" format="€%s" thousands=","]
							</div>
							<div class="select-max">
								[inmolink_property_search_field field="list_price_max" selected="'.$selected_list_price_max.'" label="'. $label_9 .'" data="'. $default_price .'" format="€%s" thousands=","]
							</div>
						</div>
						[inmolink_property_search_field field="submit" label="'. $label_10 .'" class="search-property-btn"]
					</div>
				</div>
			</div>


			<div class="ds-type">
				<div class="search-dropdown">
					<button type="button" class="price-btn whitebg">
						<div class="search-dropdown-text">'.$cus_labels['Any'].' '.strtolower($label_3).'</div>
						<svg class="dropdown-icon" width="11" height="7" viewBox="0 0 11 7" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M4.825 6.698c.37.402.98.403 1.35.001l4.546-4.93a1.1 1.1 0 000-1.465.903.903 0 00-1.351 0L5.5 4.501 1.63.304a.903.903 0 00-1.351 0 1.1 1.1 0 000 1.465l4.546 4.93z" fill="currentColor"></path>
						</svg>
						<svg class="close-icon" width="11" height="2" viewBox="0 0 13 2" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="13" height="2" rx="1" fill="#2C2C35"></rect></svg>
					</button>
					<div style="width: 20rem;" class="search-dropdown-content">
						<div class="price-content">
							<div class="price-h">
								<svg width="26" height="22" viewBox="0 0 26 22" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M13.518.002L13.495 0 13.476 0h.02l.023.002z" fill="currentColor"></path><path d="M12.983.473l-.071.054-11.101 9.67a.906.906 0 00-.308.616c-.02.24.054.473.205.656a.872.872 0 00.675.322.857.857 0 00.57-.216l1.54-1.342.766-.666.505-.44V16.904C5.764 19.163 7.55 21 9.747 21H17.2c2.196 0 3.983-1.837 3.983-4.095V9.14l.506.442 2.357 2.057c.162.141.36.216.571.216.26 0 .506-.117.674-.32a.914.914 0 00.206-.657.906.906 0 00-.307-.616L14.054.543l-.07-.055-.066-.045-.079-.041-.072-.03-.062-.02-.068-.017-.073-.01-.061-.004L13.47.32l-.056.003-.054.005-.053.008-.05.012-.079.025-.07.029-.078.041-.047.03zm.32 2.012l.197-.172.198.172 5.474 4.778.052.045.028.064.164.365.03.064v9.007c0 1.26-.996 2.286-2.22 2.286H9.774c-1.223 0-2.218-1.026-2.218-2.286V7.802l.029-.065.164-.365.028-.064.052-.045 5.474-4.778z" fill="currentColor"></path></svg>
								<p>'.$label_3.'</p>
							</div>
						</div>
						<div class="values">
							<div class="select-type-sec" style="height:192px;overflow-x:hidden;position:relative;">
								[inmolink_property_search_field field="type" multiselect label="'. $label_3 .'" selected="'.$selected_type.'" search_typee="c"]
							</div>
							[inmolink_property_search_field field="submit" label="'. $label_10 .'" class="search-property-btn"]
						</div>
					</div>
				</div>
			</div>

			<div class="ds-bedrooms">
				<div class="search-dropdown">
					<button type="button" class="price-btn whitebg">
						<div class="search-dropdown-text">'. $label_5 .'</div>
						<svg class="dropdown-icon" width="11" height="7" viewBox="0 0 11 7" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M4.825 6.698c.37.402.98.403 1.35.001l4.546-4.93a1.1 1.1 0 000-1.465.903.903 0 00-1.351 0L5.5 4.501 1.63.304a.903.903 0 00-1.351 0 1.1 1.1 0 000 1.465l4.546 4.93z" fill="currentColor"></path>
						</svg>
						<svg class="close-icon" width="11" height="2" viewBox="0 0 13 2" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="13" height="2" rx="1" fill="#2C2C35"></rect></svg>
					</button>
					<div style="width: 24rem;" class="search-dropdown-content">
						<div class="price-content">
							<div class="price-h">
								<svg width="20" height="19" viewBox="0 0 20 19" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M17.492 16.248h.716v-.716h-.716v.716zm-15.027 0h.715v-.716h-.715v.716zM3.896 3.009c0-.592.482-1.073 1.073-1.073h10.734c.592 0 1.074.481 1.074 1.073v3.936h-.973l-.333-1.334a1.073 1.073 0 00-1.042-.813h-2.304c-.591 0-1.073.482-1.073 1.074v1.073H9.621V5.872c0-.591-.482-1.073-1.074-1.073H6.244c-.493 0-.922.335-1.042.813l-.333 1.333h-.973V3.009zm7.872 4.294V5.872c0-.198.16-.358.357-.358h2.305c.164 0 .307.11.347.27l.357 1.431a.358.358 0 01-.348.445h-2.66a.358.358 0 01-.358-.357zm-2.862-.004v.005a.358.358 0 01-.358.357H5.887a.357.357 0 01-.348-.446l.358-1.43a.358.358 0 01.348-.271h2.303c.197 0 .358.16.358.358v1.427zm-5.104.362H4.88c.038.107.088.21.16.303.206.262.514.412.847.412h2.661c.466 0 .86-.3 1.008-.715h1.563c.148.415.542.715 1.007.715h2.662c.332 0 .64-.15.846-.412.073-.092.122-.196.16-.303h1.078l1.104 3.59c-.041-.005-.082-.012-.125-.012H2.823c-.043 0-.084.007-.125.012l1.104-3.59zm-1.337 7.156v-2.505c0-.197.16-.358.358-.358H17.85c.197 0 .358.16.358.358v2.505H2.465zm16.43-2.74a.347.347 0 00.012-.228l-1.415-4.598V3.01c0-.986-.802-1.789-1.789-1.789H4.97c-.986 0-1.789.803-1.789 1.79V7.25L1.766 11.85a.348.348 0 00.011.227 1.06 1.06 0 00-.028.236v4.294c0 .197.16.357.358.357h1.431c.198 0 .358-.16.358-.357v-1.074h12.88v1.074c0 .197.161.357.359.357h1.43c.198 0 .359-.16.359-.357v-4.294c0-.082-.011-.16-.028-.236z" fill="#0A0B09"></path></svg>
								<p>'. $label_5 .'</p>
							</div>
						</div>
						<div class="values">
							<div class="price-values">
								<div class="select-min">
									[inmolink_property_search_field field="bedrooms_min" data="1|1+,2|2+,3|3+,4|4+,5|5+,6|6+,7|7+,8|8+,9|9+,10|10+" label="'.$cus_labels['Min'].' '. $label_5 .'"]
								</div>
								<div class="select-max">
									[inmolink_property_search_field field="bedrooms_max" data="1|1+,2|2+,3|3+,4|4+,5|5+,6|6+,7|7+,8|8+,9|9+,10|10+" label="'.$cus_labels['Max'].' '. $label_5 .'"]
								</div>
							</div>
						</div>
						[inmolink_property_search_field field="submit" label="'. $label_10 .'" class="search-property-btn"]
					</div>
				</div>
			</div>

			<div class="ds-filters">
				<div class="search-dropdown">
					<button type="button" class="price-btn whitebg">
						<svg style="margin-right: 8px;" width="20" height="18" viewBox="0 0 20 18" fill="none" xmlns="http://www.w3.org/2000/svg" class="mr-2"><path d="M7.611 8.885c.283.409.198.068.198 8.226a.889.889 0 001.42.711c2.509-1.891 3.01-2.055 3.01-2.94 0-5.945-.07-5.61.198-5.997l4.074-5.545H3.538L7.61 8.885z" fill="#F56A00"></path><path d="M18.05.452A.838.838 0 0017.304 0H2.744a.84.84 0 00-.688 1.322l.707.963h14.523c.64-.871 1.068-1.248.764-1.833z" fill="#F56A00"></path></svg>
						<div class="search-dropdown-text">'.$cus_labels['More filters'].'</div>
						<svg class="dropdown-icon" width="11" height="7" viewBox="0 0 11 7" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M4.825 6.698c.37.402.98.403 1.35.001l4.546-4.93a1.1 1.1 0 000-1.465.903.903 0 00-1.351 0L5.5 4.501 1.63.304a.903.903 0 00-1.351 0 1.1 1.1 0 000 1.465l4.546 4.93z" fill="currentColor"></path>
						</svg>
						<svg class="close-icon" width="11" height="2" viewBox="0 0 13 2" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="13" height="2" rx="1" fill="#2C2C35"></rect></svg>
					</button>

					<div style="width: 35rem;right: 0; padding: 0;" class="search-dropdown-content">
						<div class="ds-filters-double">
							<div class="ds-filters-top">

								<div class="price-content">
									<div class="price-h">
										<svg width="20" height="25" viewBox="0 0 20 25" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M9.952 2.382l4.435 3.887v5.602a2.2 2.2 0 01-2.2 2.2H7.672a2.2 2.2 0 01-2.2-2.2V6.287l4.48-3.905zm8.02 7.03l-1.985-1.74v4.199a3.8 3.8 0 01-3.8 3.8H7.672a3.8 3.8 0 01-3.8-3.8V7.68L1.884 9.413A.8.8 0 01.833 8.207L9.362.774a.9.9 0 011.184.002l8.481 7.433a.8.8 0 01-1.054 1.203zM5.049 21.349l1.634 1.355a.8.8 0 01-1.021 1.232L2.747 21.52a.9.9 0 01-.054-1.337l2.92-2.852a.8.8 0 111.117 1.145l-1.303 1.273h9.761l-1.483-1.23a.8.8 0 111.021-1.231l2.914 2.416a.9.9 0 01.054 1.336l-2.92 2.852a.8.8 0 11-1.117-1.145l1.431-1.398H5.048z" fill="#3B3C53"></path></svg>
										<p>'.$label_1.'</p>
									</div>
								</div>

								<div class="values">
									<div class="price-values">
										<div class="select-min ref_field">
											[inmolink_property_search_field field="'.$default_ref_param.'" label="'.$label_1.'"]
										</div>
									</div>
								</div>

								<div class="price-content">
									<div class="price-h">
										<svg width="20" height="17" viewBox="0 0 20 17" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M19.451 7.717c0-.827-.672-1.5-1.5-1.5H3.737V2.035a.76.76 0 011.52 0 .417.417 0 10.834 0c0-.878-.715-1.594-1.594-1.594-.88 0-1.594.716-1.594 1.594v4.182h-.724c-.827 0-1.5.673-1.5 1.5 0 .682.458 1.26 1.083 1.44.004 1.242.048 2.49.549 3.414.393.724 1.02 1.2 1.924 1.446l-.431.809a.417.417 0 00.736.392l.556-1.043c.283.031.586.046.91.046h8.117c.325 0 .628-.015.911-.046l.556 1.043a.417.417 0 10.737-.392l-.432-.809c.905-.247 1.532-.722 1.925-1.446.5-.923.544-2.172.548-3.414a1.502 1.502 0 001.083-1.44zm-5.328 5.67H6.008c-3.106 0-3.39-1.428-3.41-4.17h14.936c-.02 2.742-.304 4.17-3.41 4.17zm3.828-5.005H2.18a.666.666 0 010-1.33H17.95a.666.666 0 010 1.33z" fill="#000"></path></svg>
										<p>'. $label_6 .'</p>
									</div>
								</div>

								<div class="values">
									<div class="price-values">
										<div class="select-min">
											[inmolink_property_search_field field="bathrooms_min" data="1|1+,2|2+,3|3+,4|4+,5|5+,6|6+,7|7+,8|8+,9|9+,10|10+" label="Min. '. $label_6 .'"]
										</div>
										<div class="select-max">
											[inmolink_property_search_field field="bathrooms_max" data="1|1+,2|2+,3|3+,4|4+,5|5+,6|6+,7|7+,8|8+,9|9+,10|10+" label="Max. '. $label_6 .'"]
										</div>
									</div>
								</div>

								<div class="price-content">
									<div class="price-h">
										<svg width="20" height="25" viewBox="0 0 20 25" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M9.952 2.382l4.435 3.887v5.602a2.2 2.2 0 01-2.2 2.2H7.672a2.2 2.2 0 01-2.2-2.2V6.287l4.48-3.905zm8.02 7.03l-1.985-1.74v4.199a3.8 3.8 0 01-3.8 3.8H7.672a3.8 3.8 0 01-3.8-3.8V7.68L1.884 9.413A.8.8 0 01.833 8.207L9.362.774a.9.9 0 011.184.002l8.481 7.433a.8.8 0 01-1.054 1.203zM5.049 21.349l1.634 1.355a.8.8 0 01-1.021 1.232L2.747 21.52a.9.9 0 01-.054-1.337l2.92-2.852a.8.8 0 111.117 1.145l-1.303 1.273h9.761l-1.483-1.23a.8.8 0 111.021-1.231l2.914 2.416a.9.9 0 01.054 1.336l-2.92 2.852a.8.8 0 11-1.117-1.145l1.431-1.398H5.048z" fill="#3B3C53"></path></svg>
										<p>'.$label_15.'</p>
									</div>
								</div>

								<div class="values">
									<div class="price-values">
										<div class="select-min">
											[inmolink_property_search_field field="build_size_min" label="'.$label_15.'" data="'.$build_size_value.'"]
										</div>
									</div>
								</div>

								<div class="price-content">
									<div class="price-h">
										<svg width="20" height="25" viewBox="0 0 20 25" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M9.952 2.382l4.435 3.887v5.602a2.2 2.2 0 01-2.2 2.2H7.672a2.2 2.2 0 01-2.2-2.2V6.287l4.48-3.905zm8.02 7.03l-1.985-1.74v4.199a3.8 3.8 0 01-3.8 3.8H7.672a3.8 3.8 0 01-3.8-3.8V7.68L1.884 9.413A.8.8 0 01.833 8.207L9.362.774a.9.9 0 011.184.002l8.481 7.433a.8.8 0 01-1.054 1.203zM5.049 21.349l1.634 1.355a.8.8 0 01-1.021 1.232L2.747 21.52a.9.9 0 01-.054-1.337l2.92-2.852a.8.8 0 111.117 1.145l-1.303 1.273h9.761l-1.483-1.23a.8.8 0 111.021-1.231l2.914 2.416a.9.9 0 01.054 1.336l-2.92 2.852a.8.8 0 11-1.117-1.145l1.431-1.398H5.048z" fill="#3B3C53"></path></svg>
										<p>'.$label_17.'</p>
									</div>
								</div>

								<div class="values">
									<div class="price-values">
										<div class="select-min">
											[inmolink_property_search_field field="plot_size_min" label="'.$label_17.'" data="'.$terrace_size_value.'"]
										</div>
									</div>
								</div>

								<div class="price-content">
									<div class="price-h">
										<svg width="20" height="25" viewBox="0 0 20 25" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M9.952 2.382l4.435 3.887v5.602a2.2 2.2 0 01-2.2 2.2H7.672a2.2 2.2 0 01-2.2-2.2V6.287l4.48-3.905zm8.02 7.03l-1.985-1.74v4.199a3.8 3.8 0 01-3.8 3.8H7.672a3.8 3.8 0 01-3.8-3.8V7.68L1.884 9.413A.8.8 0 01.833 8.207L9.362.774a.9.9 0 011.184.002l8.481 7.433a.8.8 0 01-1.054 1.203zM5.049 21.349l1.634 1.355a.8.8 0 01-1.021 1.232L2.747 21.52a.9.9 0 01-.054-1.337l2.92-2.852a.8.8 0 111.117 1.145l-1.303 1.273h9.761l-1.483-1.23a.8.8 0 111.021-1.231l2.914 2.416a.9.9 0 01.054 1.336l-2.92 2.852a.8.8 0 11-1.117-1.145l1.431-1.398H5.048z" fill="#3B3C53"></path></svg>
										<p>'.$label_13.'</p>
									</div>
								</div>

								<div class="values">
									<div class="price-values">
										<div class="select-min">
											[inmolink_property_search_field field="plot_size_min" label="'.$label_13.'" data="'.$plot_size_value.'"]
										</div>
									</div>
								</div>

								<div class="price-content">
									<div class="price-h">
										<svg width="26" height="22" viewBox="0 0 26 22" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M13.518.002L13.495 0 13.476 0h.02l.023.002z" fill="currentColor"></path><path d="M12.983.473l-.071.054-11.101 9.67a.906.906 0 00-.308.616c-.02.24.054.473.205.656a.872.872 0 00.675.322.857.857 0 00.57-.216l1.54-1.342.766-.666.505-.44V16.904C5.764 19.163 7.55 21 9.747 21H17.2c2.196 0 3.983-1.837 3.983-4.095V9.14l.506.442 2.357 2.057c.162.141.36.216.571.216.26 0 .506-.117.674-.32a.914.914 0 00.206-.657.906.906 0 00-.307-.616L14.054.543l-.07-.055-.066-.045-.079-.041-.072-.03-.062-.02-.068-.017-.073-.01-.061-.004L13.47.32l-.056.003-.054.005-.053.008-.05.012-.079.025-.07.029-.078.041-.047.03zm.32 2.012l.197-.172.198.172 5.474 4.778.052.045.028.064.164.365.03.064v9.007c0 1.26-.996 2.286-2.22 2.286H9.774c-1.223 0-2.218-1.026-2.218-2.286V7.802l.029-.065.164-.365.028-.064.052-.045 5.474-4.778z" fill="currentColor"></path></svg>
										<p>'. $label_4 .'</p>
									</div>
								</div>

								<div class="values">
									<div class="property-status">
										[inmolink_property_search_field field="listing_type" selected="'.$selected_listing_type.'" label="'. $label_4 .'" data="'. $section_status_list .'" search_typee="c"]
									</div>
								</div>

								[inmolink_property_search_field field="dynamic_feature_sections" outside_space_label="'.$cus_labels['Outside space'].'" outside_space_data="'.$section_outside_space_list.'" pool_label="'.$cus_labels['Pool'].'" pool_data="'.$section_pool_list.'" location_label="'.$label_2.'" location_data="'.$section_location_list.'" search_typee="b"]

							</div>
							<div class="ds-filters-footer">
								[inmolink_property_search_field field="submit" label="'. $label_10 .'" class="search-property-btn"]
							</div>

						</div>
					</div>
				</div>
			</div>

			<div class="ds-btn">
				<div class="last-search" style="display:flex;gap:5px;">
					[inmolink_property_search_field field="submit" label="'. $label_10 .'" class="search-property-btn"]
					<button type="reset" class="inmoReset" style="width:30px;margin:0;padding:0;border:none;background:none;"><img style="width:20px;height:20px;" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAADIAAAAyCAYAAAAeP4ixAAAACXBIWXMAAAsTAAALEwEAmpwYAAADFElEQVR4nO2ayU9UQRCHPyPCGFfAEW/K0WBc/ggVFRXxIi43Fy4iQa8qNxP0ookJf4dKjBKNhLjgQjRGRVAvLgej3mTJoJhKfi/pkGGYefTM9DN8yUsm8/p1V72urq6uerDA/0sN0AxcBnqBYeAXMAlMAN+B98At4BLQAqwkEFLAMeAu8AeYLvAyJfuAQ8CSPMYbBB77VGApcBb45ghlb/0+cF4zsxGoloBVQFr/HQS6gAdAxnn+K9ABVOYYN2rrhT3AR6fTZ8BxYFVMczwJvHb6GwEai6mImVGP09kLYAf+2A28Ud9/gasa06si6yS4dfIbOA0sxj8VMtkJjTUok/SiSD3wQR28AzZRfLY5Y5qnWz9fRdLqyB5+CqyhdNTKQ01Lqbq4iqQcc3oELKP0rJAzMRmexFWkxzEn8y7log74NGP/KcjFRgu7FGvCGChgI817s4v2CfNOJFWRc84+UQwXWxKqFCqYIttJMEedsCPR9EkRi50SSw0wpfAgTgAYDAc0G/dIOFekiJ0nEk2vFNlHwhmRInaKSzQ/pUg54yovTEqRXGfmkBjQlWhFqpyER6JNKy1ZLVeW6MXeIFktCTir+91P+LRI1hu5NsQLhE+XZO3OdrNZNy1bGDr9krUp281qJ2hcTbjUyMNmciXB70jTE4RLm2S0NT0rR9ToOWGyCBiSjK1zbTRf1HAn4dEk2T5L1px0qvFQYMmHCuCVZGvPN8MY5V3PEA6dTi54ztmI2KWHxoDNlJ+twLhkKriUcd15A5ZQLmdcNSpZrsXpIDUjgVyOJPZy1UiiWkneJpXtbQw7ZQW36FKKje/hjLLCvKh3ptbMbAulWROjTk1xg6+O6xwzG1P11dyhbyrkncYdc1rre5CU4wDseinv5mvHtlJGtE9ECzv2msiHRmfao6z9KQWdcdZBmxN2TMuUfFaL55ydDiecib5isPD6orKWDXLblbpqVTRqUZt+J08QhR3txZ6F2bBBDwO3dQQo9BOOjKLY1nIpkA1LfO/Vqe2mao8/9NYn9futjqfdahvMRzUL4Jl/LdUeZXdmzywAAAAASUVORK5CYII=" alt="" /></button>
				</div>
			</div>
		</div>
	</div>
[/inmolink_property_search_form]');
?>
</div>

<script>
jQuery(document).ready(function(){

	jQuery('.search-dropdown-content').hide();
    jQuery('.close-icon').hide();

    jQuery('.price-btn').click(function(event) {
        event.stopPropagation();
        
        var $dropdownContent = jQuery(this).next('.search-dropdown-content');
        var $dropdownIcon = jQuery(this).find('.dropdown-icon');
        var $closeIcon = jQuery(this).find('.close-icon');

        if ($dropdownContent.is(':visible')) {
            $dropdownContent.hide();
            $dropdownIcon.show();
            $closeIcon.hide();
        } else {
            jQuery('.search-dropdown-content').hide();
            jQuery('.dropdown-icon').show();
            jQuery('.close-icon').hide();
            
            $dropdownContent.show();
            $dropdownIcon.hide();
            $closeIcon.show();
        }
    });

    jQuery(document).click(function(e) {
        if (!jQuery(e.target).closest('.search-dropdown').length) {
            jQuery('.search-dropdown-content').hide();
            jQuery('.dropdown-icon').show();
            jQuery('.close-icon').hide();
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

<style>
.select-type-sec [type=checkbox]+label:before {
	display: none !important;
}
.kyero_search .ref_field input {
    position: relative !important;
    border-width: 1px !important;
    border-color: #e7e7ed !important;
    border-radius: .25rem !important;
    text-align: left !important;
    font-size: 1rem !important;
    height: 2.5rem !important;
    padding-left: 1rem !important;
    padding-right: 1rem !important;
    width: 100% !important;
    background-color: #f5f5f9 !important;
}
</style>