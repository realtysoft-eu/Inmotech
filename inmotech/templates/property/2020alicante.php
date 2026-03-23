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
	[inmolink_property_results pagination_class="pagination clearfix d-block w-100 text-center" perpage='. $qty .'   '. $filter .']
	<div class="col-sm-12 col-md-6 col-lg-3 mb-5 alicante">
		<div class="col-sm-12 z-depth-1 hoverable m-0 p-0 white">
			<div class="position-relative overflow-hide">
				[inmolink_shortlist_button class="position-absolute"]
				[inmolink_property_result_field field="slider" pretty=1 class="MainImage"]
				<div class="position-absolute py-1 px-3 price_box">[inmolink_property_result_field field="list_price" format="€%s" thousands=","]</div>
			</div>
			<div class="d-block text-center h6 pt-2"><b>[inmolink_property_result_field field="type"]</b></div>
			<div class="d-block text-center pt-2">[inmolink_property_result_field field="location"]</div>
			<div class="d-block text-center pt-1">[inmolink_property_result_field field="unique_ref"]</div>
			<div class="row col-sm-11 mx-auto my-2 px-0 pb-1 pt-2 icons text-center">
				[inmolink_property_result_field field="bedrooms" format="%d" class="col p-0 Bedrooms"]
				[inmolink_property_result_field field="bathrooms" format="%d" class="col p-0 Bathrooms"]
				[inmolink_property_result_field field="build_size" format="%d m<sup>2</sup>" class="col p-0 Built"]
				[inmolink_property_result_field field="terrace_size" format="%d m<sup>2</sup>" class="col p-0 Terrace"]
			</div>
		</div>
	</div>
	[/inmolink_property_results]
</div>');
?>

<style>
.ro_lst .alicante .position-relative.overflow-hide {overflow:hidden;border-bottom:3px solid #000 !important;}
.ro_lst .alicante .add_shortlist {font-size:20px;}
.ro_lst .alicante #slide_cont.MainImage {height:200px;width:100%;display:block;overflow:hidden;}
.ro_lst .alicante #slide_cont.MainImage img {min-height:200px;width:100%;object-fit:cover;}
.ro_lst .alicante .price_box {right:0px; bottom:0px;}
.ro_lst .alicante .ro_title {min-height:75px;}
.ro_lst .alicante .Description {min-height:95px;}
.ro_lst .alicante .icons {border-top:1px solid #eee;}
.ro_lst .alicante .icons .col {font-size:11px;}
.ro_lst .alicante .icons .col:before {display: block;margin:0 auto;}
</style>