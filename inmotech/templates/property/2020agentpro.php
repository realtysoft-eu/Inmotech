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
	[inmolink_property_results pagination_class="pagination clearfix" perpage='. $qty .' '. $filter .']
	<div class="col-sm-12 col-md-6 col-lg-6 mb-5">
		<div class="col-sm-12 z-depth-1 hoverable m-0 p-0 pb-4 white agentpro">
			<div class="position-relative">
				[inmolink_shortlist_button class="position-absolute"]
				[inmolink_property_result_field field="location" class="position-absolute Location p-2 rgba-white-light black-text z-index"]
				[inmolink_property_permalink href="'. $detail_page_url .'" pretty=1 class="slider_href"][inmolink_property_result_field field="slider" pretty=1 class="MainImage" ][/inmolink_property_permalink]
			</div>
			[inmolink_property_permalink href="'. $detail_page_url .'" pretty=1 class="ro_title h4 col-sm-12 py-2 d-block text-center"][inmolink_property_result_field field="location"] [inmolink_property_result_field field="type"][/inmolink_property_permalink]
			<div class="row col-sm-11 mx-auto my-2 px-0 pb-1 pt-2 icons d-flex justify-content-center">
				[inmolink_property_result_field field="bedrooms" format="%d" class="px-2 Bedrooms"]
				[inmolink_property_result_field field="bathrooms" format="%d" class="px-2 Bathrooms"]
				[inmolink_property_result_field field="build_size" format="%d m<sup>2</sup>" class="px-2 Built"]
				[inmolink_property_result_field field="terrace_size" format="%d m<sup>2</sup>" class="px-2 Terrace"]
			</div>
			<div class="d-block text-center h5 color"><b>[inmolink_property_result_field field="list_price" format="€%s" thousands=","]</b></div>
			<div class="row mx-auto col-sm-12 text-center d-block">
				[inmolink_property_result_field field="desc" maxlength="180" format="%s ..." class="d-block px-2 Description" ]
				<div class="row col-sm-12 p-0 mx-0">
					[inmolink_property_permalink href="'. $detail_page_url .'" pretty=1 class="btn btn_primary mx-auto bg_color btn_link"]'. $rm_btn .'[/inmolink_property_permalink]
				</div>
			</div>
		</div>
	</div>
	[/inmolink_property_results]
</div>');
?>

<style>
.ro_lst .agentpro .add_shortlist {font-size:20px;}
.ro_lst .agentpro .MainImage {height:320px !important;width:100% !important;display:block;overflow:hidden;}
.ro_lst .agentpro .MainImage img {min-height:320px;width:100%;object-fit:cover;}
.ro_lst .agentpro .ro_title  {text-decoration: none !important;}
.ro_lst .agentpro .Location {right:0px;}
.ro_lst .agentpro .Description {min-height:85px;}
.ro_lst .agentpro .icons {border-top:1px solid #000;border-bottom:1px solid #000;}
.ro_lst .agentpro .icons span:before {display: inline-block;}
.ro_lst .results-next-image {  left: 93%;}
</style>