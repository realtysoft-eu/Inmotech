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

$id = '';
$filter = '';
if(isset($atts['filter'])){
	$filter = ($atts['filter']);
	$filter_array =explode(" ",$atts['filter']);
	if (in_array("ownfirst=1", $filter_array)){
		$class="own-property";
	}
	$id = ( isset($atts['id']) && !empty($atts['id']) ) ? $atts['id'] : "";
} else { 
	$class=""; 
	$id = '';
}
if(isset($atts['filter'])){
	if (in_array("similar", $filter_array)){
		$class="own-similar";
	}
} else { 
	$class="";
}

echo do_shortcode('<div class="row ro_lst">
	[inmolink_property_results  pagination_class="pagination clearfix"  perpage='. $qty .'  '. $filter .']
	<div class="col-sm-12 col-md-6 col-lg-6 mb-5 barcelona">
		<div class="col-sm-12 z-depth-1 hoverable m-0 p-0 border border-stylish-color-dark">
			<div class="col-sm-12 py-2 grey lighten-5">
				<em>[inmolink_property_result_field field="type"]</em> [inmolink_property_result_field field="location" class="float-right"]
			</div>
			<div class="row col-sm-12 mx-auto p-0 border border-stylish-color-dark border-right-0 border-left-0">
				<div class="col-sm-5 pl-0 pr-0 ImgBox position-relative">
					[inmolink_shortlist_button class="position-absolute"]
					[inmolink_property_result_field field="slider" pretty=1 class="MainImage" id="'.$id.'"]
				</div>
				<div class="col-sm-7">
					<div class="pt-2 color h6 mb-0"><b>[inmolink_property_result_field field="list_price" format="€%s" thousands=","]</b></div>
					[inmolink_property_result_field field="desc" maxlength="150" format="%s ..." class="d-block Description"]
					[inmolink_property_permalink href="'. $detail_page_url .'" pretty=1  class="btn btn-sm float-right bg_color btn_link"]'. $rm_btn .'[/inmolink_property_permalink]
				</div>
			</div>
			<div class="row col-sm-12 icons py-2 grey lighten-5 mx-auto d-flex flex-row justify-content-between">
				[inmolink_property_result_field field="bedrooms" format="%d" class="Bedrooms p-0"]
				[inmolink_property_result_field field="bathrooms" format="%d" class="Bathrooms p-0"]
				[inmolink_property_result_field field="build_size" format="%d m<sup>2</sup>" class="Built p-0"]
				[inmolink_property_result_field field="terrace_size" format="%d m<sup>2</sup>" class="Terrace p-0"]
			</div>
		</div>
	</div>
	[/inmolink_property_results]
</div>');
?>

<style>
.ro_lst .barcelona .add_shortlist {font-size:20px;}
.ro_lst .barcelona #slide_cont.MainImage {height:175px;width:100%;display:block;overflow:hidden;}
.ro_lst .barcelona #slide_cont.MainImage img {height:175px;width:100%;object-fit:cover;}
.ro_lst .barcelona .Description {height:100px;padding-top:8px;text-transform:lowercase;}
.ro_lst .barcelona .icons span {font-size:12px;font-weight:600;}	
.ro_lst .barcelona .icons span:before {display: inline-block;}
.ro_lst .barcelona .icons span span:before {display: none;}
.ro_lst .results-next-image {
    left: 87%;
}
@media (max-width:600px){
	.ro_lst .barcelona .icons .col {text-align:center;}
	.ro_lst .barcelona .icons .col:before {display: block;margin: 0 auto;}
	.ro_lst .barcelona .ImgBox {padding-right:0px;}
}
</style>