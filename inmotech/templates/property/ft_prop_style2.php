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
} else{ 
	$class="";
}

echo do_shortcode('<div class="row ro_lst">
	[inmolink_property_results pagination_class="pagination clearfix" perpage='. $qty .'  '. $filter .']
	<div class="col-sm-12 col-md-6 col-lg-4 mb-5 ft_prop_st02">
		<div class="col-sm-12 z-depth-1 hoverable m-0 p-0 pb-2 text-center white">
			<div class="position-relative">
				[inmolink_shortlist_button class="btn-floating btn-sm bg_color btn_link border-0 position-absolute"]
				[inmolink_property_result_field field="slider" pretty=1 class="MainImage"]
			</div>
			<div class="row text-center">
				<div class="h6 w-100 mt-3 mb-0">[inmolink_property_result_field field="location"]</div>
				<div class="h4 w-100 mb-3"><b>[inmolink_property_result_field field="type"]</b></div>
				<div class="h6 w-100 mb-3"><b>[inmolink_property_result_field field="list_price" format="€%s" thousands=","]</b></div>
			</div>
			<div class="row col-sm-12 mx-auto icons">
			[inmolink_property_result_field field="bedrooms" format="%d" class="col p-0 Bedrooms"]
			[inmolink_property_result_field field="bathrooms" format="%d" class="col p-0 Bathrooms"]
			[inmolink_property_result_field field="build_size" format="%d m<sup>2</sup>" class="col p-0 Built"]
			[inmolink_property_result_field field="terrace_size" format="%d m<sup>2</sup>" class="col p-0 Terrace"]
			</div>
			[inmolink_property_permalink href="'. $detail_page_url .'" pretty=1 class="btn mt-3 mb-4 bg_color btn_link"][inmolink_property_result_field field="list_price" format="€%s" thousands=","][/inmolink_property_permalink]
		</div>
	</div>
	[/inmolink_property_results]
</div>');
?>

<style>
.ro_lst .ft_prop_st02 .add_shortlist {font-size:20px;left:0px;}
.ro_lst .ft_prop_st02 .MainImage {height:220px;width:100%;display:block;overflow:hidden;}
.ro_lst .ft_prop_st02 .MainImage img {min-height:220px;width:100%;object-fit:cover;}
.ro_lst .ft_prop_st02 .results-next-image { top:100px;right: 5px;}
.ro_lst .ft_prop_st02 .results-prev-image { top:100px;left: 5px;}
.ro_lst .ft_prop_st02 .ro_title {min-height:75px;}
.ro_lst .ft_prop_st02 .Description {min-height:95px;}
.ro_lst .ft_prop_st02 .icons .col {font-size:11px;}
.ro_lst .ft_prop_st02 .icons .col:before {display: inline-block;}
</style>