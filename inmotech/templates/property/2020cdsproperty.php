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
	[inmolink_property_results pagination_class="pagination clearfix" perpage='. $qty .'  '. $filter .']
	<div class="col-sm-12 col-md-6 col-lg-4 mb-5 cdsproperty">
		<div class="col-sm-12 m-0 p-0 pb-4">
			<div class="position-relative">
				[inmolink_shortlist_button class="position-absolute"]
				[inmolink_property_result_field field="slider" pretty=1 class="MainImage"]
				<div class="rgba-black-strong text-white Price">[inmolink_property_result_field field="list_price" format="€%s" thousands=","]</div>
			</div>
			<div class="row mx-auto">
				[inmolink_property_permalink href="'. $detail_page_url .'" pretty=1 class="ro_title pt-2 col-sm-12"]<b>[inmolink_property_result_field field="location"] [inmolink_property_result_field field="type"]</b>[/inmolink_property_permalink]
			</div>
		</div>
	</div>
	[/inmolink_property_results]
</div>');
?>

<style>
.ro_lst .cdsproperty .ro_title {height:27px;overflow:hidden;text-decoration:none;color:#000;}
.ro_lst .cdsproperty .add_shortlist {font-size:20px;}
.ro_lst .cdsproperty #slide_cont.MainImage {height:320px;width:100%;display:block;overflow:hidden;}
.ro_lst .cdsproperty #slide_cont.MainImage img {min-height:320px;width:100%;object-fit:cover;}
.ro_lst .cdsproperty .Description {height:105px;overflow:hidden;}
.ro_lst .cdsproperty .icons_wh .col {font-size:12px;}
.ro_lst .cdsproperty .icons_wh .col:before {display: inline-block;}
.ro_lst .cdsproperty .icons_wh .Built {left:-12px;}
.ro_lst .cdsproperty .Price {position:absolute;bottom:0px;right:0px;padding:7px 15px;}
</style>