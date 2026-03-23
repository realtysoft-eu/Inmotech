<?php
global $wpdb;

$langs = explode("_", get_locale())[0];

$lang_slug = explode("_", get_locale())[0];
$title = ( !empty(getlabels('property_detail_title')) ) ? getlabels('property_detail_title') : "Property Highlights";
$ref = ( !empty(getlabels('property_detail_ref_no')) ) ? getlabels('property_detail_ref_no') : "Ref no.";
$price = ( !empty(getlabels('property_detail_price')) ) ? getlabels('property_detail_price') : "Price";
$location = ( !empty(getlabels('property_detail_location')) ) ? getlabels('property_detail_location') : "Location";
$sublocation = ( !empty(getlabels('property_detail_sublocation')) ) ? getlabels('property_detail_sublocation') : "Sublocation";
$area = ( !empty(getlabels('property_detail_area')) ) ? getlabels('property_detail_area') : "Area";
$country = ( !empty(getlabels('property_detail_country')) ) ? getlabels('property_detail_country') : "Country";
$type = ( !empty(getlabels('property_detail_property_type')) ) ? getlabels('property_detail_property_type') : "Property Type";
$bedroom = ( !empty(getlabels('property_detail_bedrooms')) ) ? getlabels('property_detail_bedrooms') : "Bedrooms";
$bathroom = ( !empty(getlabels('property_detail_bathrooms')) ) ? getlabels('property_detail_bathrooms') : "Bathrooms";
$plot = ( !empty(getlabels('property_detail_plot_size')) ) ? getlabels('property_detail_plot_size') : "Plot Size";
$living = ( !empty(getlabels('property_detail_living_area')) ) ? getlabels('property_detail_living_area') : "Built Size";
$terrace = ( !empty(getlabels('property_detail_terrace')) ) ? getlabels('property_detail_terrace') : "Terrace";

$inmolink_options = get_option('inmolink_option_name');
$default_ref_param = ( isset($inmolink_options['default_ref_param']) ) ? $inmolink_options['default_ref_param'] : "ref_no";

echo do_shortcode('<h2>'. $title .'</h2><div class="grid_hl">
	<div>'. $ref .'</div>
	<div>[property_field field="'.$default_ref_param.'"]</div>
	<div>'. $price .'</div>
	<div>[property_field field="list_price" format="€%s" thousands="," ]</div>
	<div>'. $location .'</div>
	<div>[property_field field="location"]</div>
	<div>'.  $area .'</div>
	<div>[property_field field="province"]</div>
	<div>'. $type .'</div>
	<div>[property_field field="type"]</div>
	<div>'. $bedroom .'</div>
	<div>[property_field field="bedrooms"]</div>
	<div>'. $bathroom .'</div>
	<div>[property_field field="bathrooms"]</div>
	<div>'. $plot .'</div>
	<div>[property_field field="plot_size" format="%d m<sup>2</sup>"]</div>
	<div>'. $living .'</div>
	<div>[property_field field="build_size" format="%d m<sup>2</sup>"]</div>
	<div>'. $terrace .'</div>
	<div>[property_field field="terrace_size" format="%d m<sup>2</sup>"]</div>
</div>');

?>

<style>
.grid_hl {
	display: grid;
	grid-template-columns: repeat(2, 1fr);
	grid-gap: 0px;
	border:1px solid #eee;
}
.grid_hl div {
	padding:8px;
}
.grid_hl div:nth-child(3), .grid_hl div:nth-child(4),
.grid_hl div:nth-child(7), .grid_hl div:nth-child(8),
.grid_hl div:nth-child(11), .grid_hl div:nth-child(12),
.grid_hl div:nth-child(15), .grid_hl div:nth-child(16),
.grid_hl div:nth-child(19), .grid_hl div:nth-child(20),
.grid_hl div:nth-child(23), .grid_hl div:nth-child(24) {
	background:#eee;
}
@media (max-width:550px){
	.grid_hl {
		grid-template-columns: repeat(2, 1fr);
	}
}
</style>