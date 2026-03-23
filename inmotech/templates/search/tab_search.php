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

$tab_development_url = '';

$inmolink_options = get_option('inmolink_option_name');
$default_ref_param = ( isset($inmolink_options['default_ref_param']) ) ? $inmolink_options['default_ref_param'] : "ref_no";

echo do_shortcode('

<ul class="nav md-pills p-0 d-flex justify-content-center">

	<li class="rgba-black-light nav-item"><a class="text-white nav-link active" data-toggle="tab" data-target="#tab_panel1" role="tab">'.$tab_sale.'</a></li>

	<li class="rgba-black-light nav-item"><a class="text-white nav-link" data-toggle="tab" data-target="#tab_panel2" role="tab">'.$tab_dev.'</a></li>

	<li class="rgba-black-light nav-item"><a class="text-white nav-link" data-toggle="tab" data-target="#tab_panel3" role="tab">'.$tab_rent.'</a></li>

	<li class="rgba-black-light nav-item"><a class="text-white nav-link" data-toggle="tab" data-target="#tab_panel4" role="tab">'.$tab_holiday.'</a></li>

</ul>

<div class="tab-content p-0 tab_search">

	<div class="tab-pane rgba-black-light rounded p-3  fade in show active" id="tab_panel1" role="tabpanel">

		[inmolink_property_search_form action="'. $tab_sale_url .'" class="ro_search tab_search" ]

			<input name="listing_type" value="resale" type="hidden">

			<div class="row mx-auto">

				<div class="col p-1 type">[inmolink_property_search_field field="type" selected="'.$selected_type.'" multiselect label="'. $label_3 .'"]</div>

				<div class="col p-1 loc">[inmolink_property_search_field field="location" selected="'.$selected_location.'" multiselect label="'. $label_2 .'" parent="'.$parent_location_slug.'"]</div>

				<div class="col p-1 bed">[inmolink_property_search_field field="bedrooms_min" data="1,2,3,4,5,6,7,8,9,10" label="'. $label_5 .'"]</div>

				<div class="col p-1 bed">[inmolink_property_search_field field="bathrooms_min" data="1,2,3,4,5,6,7,8,9,10" label="'. $label_6 .'"]</div>

				<div class="col p-1 prc">[inmolink_property_search_field field="list_price_min" selected="'.$selected_list_price_min.'" label="'. $label_8 .'" data="'. $sale_price .'" format="€%s" thousands=","]</div>

				<div class="col p-1 prc">[inmolink_property_search_field field="list_price_max" selected="'.$selected_list_price_max.'" label="'. $label_9 .'" data="'. $sale_price .'" format="€%s" thousands=","]</div>

				<div class="col p-1 ref">[inmolink_property_search_field field="order" class=""  label="'. $label_4 .'" data="'. $label_status_dropdown .'"]</div>

				<div class="col p-1 ref">[inmolink_property_search_field field="'.$default_ref_param.'" label="'. $label_1 .'"]</div>

				<div class="col p-1">[inmolink_property_search_field field="submit" class="text-center counter_submit" label="'. $label_10 .'" ]</div>

			</div>

			<div class="row mx-auto mt-2 text-center d-block">

				<a class="btn btn-sm w-25 bg_color btn_link" data-toggle="modal" data-target="#tab_SearchModal1">'. $features_heading .'</a><span class="ro_reset">[inmolink_property_search_field field="reset"]</span>

				<div class="modal fade" id="tab_SearchModal1" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

					<div class="modal-dialog modal-lg mt-5" role="document">

						<div class="modal-content">

							<div class="modal-body">

								[inmolink_featurecheckboxes]

							</div>

							<div class="modal-footer">

								<button type="button" class="btn bg_color btn_link" data-dismiss="modal">'.$tab_close.'</button>

							</div>

						</div>

					</div>

				</div>

			</div>

		[/inmolink_property_search_form]

	</div>

	<div class="tab-pane rgba-black-light rounded p-3  fade" id="tab_panel2" role="tabpanel">

		[inmolink_property_search_form action="'. $tab_development_url .'" class="ro_search tab_search" ]

			<input name="listing_type" value="development" type="hidden">

			<div class="row mx-auto">

				<div class="col p-1 type">[inmolink_property_search_field field="type" selected="'.$selected_type.'" multiselect label="'. $label_3 .'"]</div>

				<div class="col p-1 loc">[inmolink_property_search_field field="location" selected="'.$selected_location.'" multiselect label="'. $label_2 .'" parent="'.$parent_location_slug.'"]</div>

				<div class="col p-1 bed">[inmolink_property_search_field field="bedrooms_min" data="1,2,3,4,5,6,7,8,9,10" label="'. $label_5 .'"]</div>

				<div class="col p-1 bed">[inmolink_property_search_field field="bathrooms_min" data="1,2,3,4,5,6,7,8,9,10" label="'. $label_6 .'"]</div>

				<div class="col p-1 prc">[inmolink_property_search_field field="list_price_min" selected="'.$selected_list_price_min.'" label="'. $label_8 .'" data="'. $sale_price .'" format="€%s" thousands=","]</div>

				<div class="col p-1 prc">[inmolink_property_search_field field="list_price_max" selected="'.$selected_list_price_max.'" label="'. $label_9 .'" data="'. $sale_price .'" format="€%s" thousands=","]</div>

				<div class="col p-1 ref">[inmolink_property_search_field field="order" class=""  label="'. $label_4 .'" data="'. $label_order_dropdown .'"]</div>

				<div class="col p-1 ref">[inmolink_property_search_field field="'.$default_ref_param.'" label="'. $label_1 .'"]</div>

				<div class="col p-1">[inmolink_property_search_field field="submit" class="text-center counter_submit" label="'. $label_10 .'" ]</div>

			</div>

			<div class="row mx-auto mt-2 text-center d-block">

				<a class="btn btn-sm w-25 bg_color btn_link" data-toggle="modal" data-target="#tab_SearchModal3">'. $features_heading .'</a><span class="ro_reset">[inmolink_property_search_field field="reset"]</span>

				<div class="modal fade" id="tab_SearchModal3" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

					<div class="modal-dialog modal-lg mt-5" role="document">

						<div class="modal-content">

							<div class="modal-body">

								[inmolink_featurecheckboxes]

							</div>

							<div class="modal-footer">

								<button type="button" class="btn bg_color btn_link" data-dismiss="modal">'.$tab_close.'</button>

							</div>

						</div>

					</div>

				</div>

			</div>

		[/inmolink_property_search_form]

	</div>

	<div class="tab-pane rgba-black-light rounded p-3  fade" id="tab_panel3" role="tabpanel">

		[inmolink_property_search_form action="'. $tab_rent_url .'" class="ro_search tab_search" ]

			<input name="listing_type" value="long_rental" type="hidden">

			<div class="row mx-auto">

				<div class="col p-1 type">[inmolink_property_search_field field="type" selected="'.$selected_type.'" multiselect label="'. $label_3 .'"]</div>

				<div class="col p-1 loc">[inmolink_property_search_field field="location" selected="'.$selected_location.'" multiselect label="'. $label_2 .'" parent="'.$parent_location_slug.'"]</div>

				<div class="col p-1 bed">[inmolink_property_search_field field="bedrooms_min" data="1,2,3,4,5,6,7,8,9,10" label="'. $label_5 .'"]</div>

				<div class="col p-1 bed">[inmolink_property_search_field field="bathrooms_min" data="1,2,3,4,5,6,7,8,9,10" label="'. $label_6 .'"]</div>

				<div class="col p-1 prc">[inmolink_property_search_field field="list_price_min" selected="'.$selected_list_price_min.'" label="'. $label_8 .'" data="'. $rent_price .'" format="€%s" thousands=","]</div>

				<div class="col p-1 prc">[inmolink_property_search_field field="list_price_max" selected="'.$selected_list_price_max.'" label="'. $label_9 .'" data="'. $rent_price .'" format="€%s" thousands=","]</div>

				<div class="col p-1 ref">[inmolink_property_search_field field="order" class=""  label="'. $label_4 .'" data="'. $label_order_dropdown .'"]</div>

				<div class="col p-1 ref">[inmolink_property_search_field field="'.$default_ref_param.'" label="'. $label_1 .'"]</div>

				<div class="col p-1">[inmolink_property_search_field field="submit" class="text-center counter_submit" label="'. $label_10 .'" ]</div>

			</div>

			<div class="row mx-auto mt-2 text-center d-block">

				<a class="btn btn-sm w-25 bg_color btn_link" data-toggle="modal" data-target="#tab_SearchModal2">'. $features_heading .'</a><span class="ro_reset">[inmolink_property_search_field field="reset"]</span>

				<div class="modal fade" id="tab_SearchModal2" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

					<div class="modal-dialog modal-lg mt-5" role="document">

						<div class="modal-content">

							<div class="modal-body">

								[inmolink_featurecheckboxes]

							</div>

							<div class="modal-footer">

								<button type="button" class="btn bg_color btn_link" data-dismiss="modal">'.$tab_close.'</button>

							</div>

						</div>

					</div>

				</div>

			</div>

		[/inmolink_property_search_form]

	</div>

	<div class="tab-pane rgba-black-light rounded p-3  fade" id="tab_panel4" role="tabpanel">

		[inmolink_property_search_form action="'. $tab_holiday_url .'" class="ro_search tab_search" ]

			<input name="listing_type" value="short_rental" type="hidden">

			<div class="row mx-auto">

				<div class="col p-1 type">[inmolink_property_search_field field="type" selected="'.$selected_type.'" multiselect label="'. $label_3 .'"]</div>

				<div class="col p-1 loc">[inmolink_property_search_field field="location" selected="'.$selected_location.'" multiselect label="'. $label_2 .'" parent="'.$parent_location_slug.'"]</div>

				<div class="col p-1 bed">[inmolink_property_search_field field="bedrooms_min" data="1,2,3,4,5,6,7,8,9,10" label="'. $label_5 .'"]</div>

				<div class="col p-1 bed">[inmolink_property_search_field field="bathrooms_min" data="1,2,3,4,5,6,7,8,9,10" label="'. $label_6 .'"]</div>

				<div class="col p-1 prc">[inmolink_property_search_field field="list_price_min" selected="'.$selected_list_price_min.'" label="'. $label_8 .'" data="'. $holiday_price .'" format="€%s" thousands=","]</div>

				<div class="col p-1 prc">[inmolink_property_search_field field="list_price_max" selected="'.$selected_list_price_max.'" label="'. $label_9 .'" data="'. $holiday_price .'" format="€%s" thousands=","]</div>

				<div class="col p-1 ref">[inmolink_property_search_field field="order" class=""  label="'. $label_4 .'" data="'. $label_order_dropdown .'"]</div>

				<div class="col p-1 ref">[inmolink_property_search_field field="'.$default_ref_param.'" label="'. $label_1 .'"]</div>

				<div class="col p-1">[inmolink_property_search_field field="submit" class="text-center counter_submit" label="'. $label_10 .'" ]</div>

			</div>

			<div class="row mx-auto mt-2 text-center d-block">

				<a class="btn btn-sm w-25 bg_color btn_link" data-toggle="modal" data-target="#tab_SearchModal3">'. $features_heading .'</a><span class="ro_reset">[inmolink_property_search_field field="reset"]</span>

				<div class="modal fade" id="tab_SearchModal3" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

					<div class="modal-dialog modal-lg mt-5" role="document">

						<div class="modal-content">

							<div class="modal-body">

								[inmolink_featurecheckboxes]

							</div>

							<div class="modal-footer">

								<button type="button" class="btn bg_color btn_link" data-dismiss="modal">'.$tab_close.'</button>

							</div>

						</div>

					</div>

				</div>

			</div>

		[/inmolink_property_search_form]

	</div>

</div>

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
.nav {list-style-type: none !important;}
.ro_search.tab_search .col > input,
.ro_search.tab_search .col > select,
.ro_search.tab_search .col button {width: 95% !important; height: 40px; line-height: 1; border: 1px solid #dedede !important; background: #fff !important; box-sizing: content-box; padding: 0px 0px 0px 5% !important; font-size: 13px; text-align: left;}
.ro_search.tab_search input.counter_submit{margin:0px; text-align:center; border-color:#000 !important;padding-left:0% !important;}
.md-pills li a.active {}
.ro_search.tab_search li[class^="feature_"] {width:33% !important;text-align:left;}
.ro_search.tab_search li[class^="feature_"] li[class^="feature_"] {width:100% !important;}
.ro_search.tab_search .bedbathselect-dropdown ul,
.ro_search.tab_search .rangepriceselect-dropdown ul {max-height:250px; overflow-y:auto;}
.modal-open .sb_dli_pre_header, .modal-open .sb_dli_pre_header + .et_pb_section { z-index: 1 !important; }
.modal {
    width: 100%;
    height: 100vh;
    border: 0px;
}
.tab_search .w-25 { min-width: 150px; }
	@media only screen and ( max-width: 767px ) {
	.tab_search .col { flex: 100%; width: 100%; }
	.nav.md-pills li.nav-item {width:100%;}
 	.ro_search.tab_search input.counter_submit{ width:100% !important; }
	}
	@media only screen and ( max-width: 479px ) {
		.tab_search .w-25 { width: auto !important; }
		form.ro_search.tab_search li[class^="feature_"] { width: 100% !important; }
	}
</style>