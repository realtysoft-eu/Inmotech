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
if(isset($atts['filter'])) {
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
	[inmolink_property_results pagination_class="pagination clearfix"  perpage='. $qty .'  '. $filter .']
	<div class="col-sm-12 mb-5">
		<div class="row col-sm-12 m-0 p-0 pb-4 quintestate">
			<div class="col-sm-12 col-md-12 col-lg-6 p-0 z-depth-1-half">
				[inmolink_property_result_field field="slider" pretty=1 class="MainImage"]
			</div>
			<div class="col-sm-12 col-md-12 col-lg-6 content">
				<div class="ml-3 lft-no-mg"><i class="fa fa-map-marker"></i> [inmolink_property_result_field field="location" class="Location"]</div>
				[inmolink_property_permalink href="'. $detail_page_url .'" pretty=1 class="ro_title h4 col-sm-12 py-2 d-block lft-no-mg"][inmolink_property_result_field field="location"] [inmolink_property_result_field field="type"][/inmolink_property_permalink]
				<div class="clearfix mx-3 lft-no-mg">
					<div class="float-left h5 color"><b>[inmolink_property_result_field field="list_price" format="€%s" thousands=","]</b></div>
					<div class="float-right h6">[inmolink_property_result_field field="unique_ref"]</div>
				</div>
				[inmolink_property_result_field field="desc" maxlength="350" format="%s ..." class="d-block px-2 ml-2 mb-3 lft-no-mg Description" ]
				<div class="col-sm-12 py-2 icons position-relative lft-no-mg">
					[inmolink_property_result_field field="bedrooms" format="%d" class="px-2 Bedrooms"]
					[inmolink_property_result_field field="bathrooms" format="%d" class="px-2 Bathrooms"]
					[inmolink_property_result_field field="build_size" format="%d m<sup>2</sup>" class="px-2 Built"]
					[inmolink_property_result_field field="terrace_size" format="%d m<sup>2</sup>" class="px-2 Terrace"]
					[inmolink_shortlist_button class="m-0 position-absolute"]
				</div>
			</div>
		</div>
	</div>
	[/inmolink_property_results]
</div>');
?>

<style>
.ro_lst .quintestate .add_shortlist {font-size:20px;right:0px;}
.ro_lst .quintestate #slide_cont.MainImage {height:320px;width:100%;display:block;overflow:hidden;}
.ro_lst .quintestate #slide_cont.MainImage img {min-height:320px;width:100%;object-fit:cover;}
.ro_lst .quintestate .Location {right:0px;}
.ro_lst .quintestate .Description {min-height:150px;border-bottom:1px solid #ddd;}
.ro_lst .quintestate .icons span:before {display: inline-block;}
.ro_lst .quintestate .ro_title {text-decoration:none;}
.ro_lst .results-next-image {
    left: 93%;
}
	
@media (max-width:960px){
	.ro_lst .quintestate .content {padding-top:20px;}
}
@media (max-width:560px){
	.ro_lst .quintestate .icons span {padding:0px !important;}
	.ro_lst .quintestate .lft-no-mg {margin-left:0px !important;padding-left:0px !important;}
}
</style>