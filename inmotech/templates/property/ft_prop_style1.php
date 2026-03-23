<?php
include plugin_dir_path( __FILE__ ). '../no_property_message.php';
global $wpdb;

$langs = explode("_", get_locale())[0];

$class=""; 

$lang_slug = explode("_", get_locale())[0];
$rm_btn = ( !empty(getlabels('property_listing_read_more_button')) ) ? getlabels('property_listing_read_more_button') : "Read More";
$qty = ( !empty(getlabels('property_listing_properties_qty')) ) ? getlabels('property_listing_properties_qty') : "12";
$detail_page_url = ( !empty(getlabels('property_listing_detail_page_url')) ) ? getlabels('property_listing_detail_page_url') : "en/property";
$from = ( !empty(getlabels('property_listing_from')) ) ? getlabels('property_listing_from') : 'From';
$month = ( !empty(getlabels('property_listing_month')) ) ? getlabels('property_listing_month') : 'Month';
$week = ( !empty(getlabels('property_listing_week')) ) ? getlabels('property_listing_week') : 'Week';
$Price = ( !empty(getlabels('property_listing_price')) ) ? getlabels('property_listing_price') : 'Price';
$Reference = ( !empty(getlabels('property_listing_reference')) ) ? getlabels('property_listing_reference') : 'Reference';
$Bedrooms = ( !empty(getlabels('property_listing_bedrooms')) ) ? getlabels('property_listing_bedrooms') : 'Bedrooms';
$Bathrooms = ( !empty(getlabels('property_listing_bathrooms')) ) ? getlabels('property_listing_bathrooms') : 'Bathrooms';
$Built = ( !empty(getlabels('property_listing_built_area')) ) ? getlabels('property_listing_built_area') : 'Built Area';
$Terrace = ( !empty(getlabels('property_listing_terrace')) ) ? getlabels('property_listing_terrace') : 'Terrace';
$Plot = ( !empty(getlabels('property_listing_plot')) ) ? getlabels('property_listing_plot') : 'Plot';

$filter = '';
if(isset($atts['filter'])){
	$filter = ($atts['filter']);
	$filter_array =explode(" ",$atts['filter']);
	if (in_array("ownfirst=1", $filter_array)){
		$class="own-property";
	} 
} else { 
	$class="";
}

if(isset($atts['filter'])){
	if (in_array("similar", $filter_array)){
		$class="own-similar";
	}
} else { 
	$class="";
}

echo do_shortcode('<div class="row ro_lst">
	[inmolink_property_results pagination_class="pagination" perpage='. $qty .' '. $filter .']
	<div class="row col-sm-12 border mx-auto p-0 white ft_prop_st01">
		<div class="col-sm-4 p-0">[inmolink_property_permalink href="'. $detail_page_url .'" pretty=1 class="MainImage"][inmolink_property_result_field field="image"][/inmolink_property_permalink]</div>
		<div class="col-sm-7">
			[inmolink_property_result_field field="unique_ref" class="d-block pt-3"]
			<div class="pb-3"><b>[inmolink_property_result_field field="location"] [inmolink_property_result_field field="type"]</b></div>
			<div class="color">[inmolink_property_result_field field="list_price" format="€%s" thousands=","]</div>
		</div>
		<div class="col-sm-1 p-0 bg_color">
			[inmolink_property_permalink href="'. $detail_page_url .'" pretty=1 class="btn_link flex-center"]<i class="fa fa-external-link-square"></i>[/inmolink_property_permalink]
		</div>
	</div>
	[/inmolink_property_results]
</div>');
?>

<style>
.ro_lst .ft_prop_st01 .MainImage {height:120px;width:100%;display:block;overflow:hidden;}
.ro_lst .ft_prop_st01 .MainImage img {min-height:120px;width:100%;object-fit:cover;}
@media (max-width:650px) {
	.ro_lst .ft_prop_st01 {text-align:center;margin-bottom:30px;}
	.ro_lst .ft_prop_st01 .MainImage,
	.ro_lst .ft_prop_st01 .MainImage img {min-height:180px;}
	.ro_lst .ft_prop_st01 .btn_link {padding:20px 0px; }
}
</style>