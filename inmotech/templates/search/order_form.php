<?php
global $wpdb;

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

echo do_shortcode('
	<div class="d-flex w-100 justify-content-end">
	[inmolink_property_search_form class="ro_order row mx-0 p-0 autosubmit"  addurlparams=1 ]
		[inmolink_property_search_field field="order" class=""  label="'. $order_button .'" data="'. $label_order_dropdown .'"]
	[/inmolink_property_search_form]
	</div>
');

?>

<script>
jQuery(function(){
  jQuery(".LocationType").multiselect({
		noneSelectedText:'<?php echo $location[0];?>',
		selectedList:1,
	}).multiselectfilter();	
});
</script>
<style>
	.ro_order select {font-size:11px;}
</style>