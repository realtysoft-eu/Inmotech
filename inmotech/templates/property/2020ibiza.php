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
	<div class="col-sm-12 mb-5 ibiza">
		<div class="row col-sm-12 m-0 p-0 z-depth-1">
			<div class="col-sm-12 col-md-12 col-lg-6 m-0 p-0 position-relative">
				[inmolink_shortlist_button class="position-absolute"]
				[inmolink_property_result_field field="slider" pretty=1 class="MainImage"]
				[inmolink_property_permalink href="'. $detail_page_url .'" pretty=1 class="position-absolute read_more btn btn-sm mx-auto bg_color btn_link"]'. $rm_btn .'[/inmolink_property_permalink]
			</div>
			<div class="col-sm-12 col-md-12 col-lg-6 white p-0 pt-3 border border-stylish-color-dark">
				[inmolink_property_result_field field="unique_ref" class="color font-weight-bold ml-3"]
				[inmolink_property_permalink href="'. $detail_page_url .'" pretty=1 class="ro_title h1-responsive col-sm-12 pt-2 d-block color"][inmolink_property_result_field field="type"][/inmolink_property_permalink]
				<div class="row mx-auto mb_center">
					<div class="col-sm-6"><div class="chip mr-0"><i class="fa fa-map-marker"></i> [inmolink_property_result_field field="location"]</div></div>
					<div class="col-sm-6"><div class="float-right h4 color">[inmolink_property_result_field field="list_price" format="€%s" thousands=","]</div></div>
				</div>
				[inmolink_property_result_field field="desc" maxlength="220" format="%s ..." class="d-block px-2 text-center Description" ]
				<div class="row col-sm-11 mx-auto my-2 px-0 pb-1 pt-3 icons text-center">
					[inmolink_property_result_field field="bedrooms" format="%d" class="col p-0 Bedrooms"]
					[inmolink_property_result_field field="bathrooms" format="%d" class="col p-0 Bathrooms"]
					[inmolink_property_result_field field="build_size" format="%d m<sup>2</sup>" class="col p-0 Built"]
					[inmolink_property_result_field field="terrace_size" format="%d m<sup>2</sup>" class="col p-0 Terrace"]
				</div>
			</div>
		</div>
	</div>
	[/inmolink_property_results]
</div>');
?>

<style>
.ro_lst .ibiza .add_shortlist {font-size:20px;}
.ro_lst .ibiza #slide_cont.MainImage {height:320px;width:100%;display:block;overflow:hidden;}
.ro_lst .ibiza #slide_cont.MainImage img {min-height:320px;width:100%;object-fit:cover;}
.ro_lst .ibiza .read_more {bottom:5px;left:10px;}
.ro_lst .ibiza .ro_title {min-height:55px;text-decoration:none;}
.ro_lst .ibiza .Description {min-height:109px;}
.ro_lst .ibiza .icons {border-top:1px solid #ddd;}
.ro_lst .ibiza .icons .col {font-size:13px;}
.ro_lst .ibiza .icons .col:before {display: inline-block;}
.ro_lst .results-next-image {left: 93%;}
@media (max-width:1024px) {
	.ro_lst .ibiza .Description {min-height:95px;}	
}	
@media (max-width:620px) {
	.ro_title,
	.mb_center {text-align:center;}
	.mb_center .h4 {width:100%;}
}
</style>