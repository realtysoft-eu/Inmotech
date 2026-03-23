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
	<div class="col-sm-12 col-md-6 col-lg-4 mb-5">
		<div class="col-sm-12 z-depth-1 hoverable m-0 p-0 pb-4 malaga">
			<div class="fold1">
				<div class="row mx-auto position-relative">
				[inmolink_property_result_field field="slider" pretty=1 class="MainImage"]
				</div>
				<div class="row mx-auto">
				<div class="col-sm-8">
				<strong>[inmolink_property_result_field field="type" class="d-block"]</strong>
				[inmolink_property_result_field field="location" class="color"]
				</div>
				<div class="col-sm-4 text-center bg_color btn_link p-2">[inmolink_property_result_field field="list_price" format="€%s" thousands=","]</div>
				</div>
			</div>
			<div class="row mx-auto">
				[inmolink_property_result_field field="desc" maxlength="70" format="%s ..." class="Description col-sm-12 py-3 mb-0" ]
				<div class="col-sm-12 icons row m-auto">
					[inmolink_property_result_field field="bedrooms" format="%d" class="Bedrooms col px-0 py-3 text-center border border-stylish-color"]
					[inmolink_property_result_field field="bathrooms" format="%d" class="Bathrooms col px-0 py-3 text-center border border-stylish-color"]
					[inmolink_property_result_field field="build_size" format="%d m<sup>2</sup>" class="Built col px-0 py-3 text-center border border-stylish-color"]
					[inmolink_property_result_field field="terrace_size" format="%d m<sup>2</sup>" class="Terrace col px-0 py-3 text-center border border-stylish-color"]
				</div>
				[inmolink_property_permalink href="'. $detail_page_url .'" pretty=1 class="col-sm-10 btn d-block mx-auto bg_color btn_link"]'. $rm_btn .'[/inmolink_property_permalink]
			</div>
		</div>
	</div>			
	[/inmolink_property_results]
</div>');
?>

<style>
.ro_lst .malaga .ro_title {min-height:60px;font-weight:bold;}
.ro_lst .malaga #slide_cont.MainImage {height:203px;width:100%;display:block;overflow:hidden;}
.ro_lst .malaga #slide_cont.MainImage img {height:203px;width:100%;object-fit:cover;}
.ro_lst .malaga .add_to_shortlist {visibility:hidden;}
.ro_lst .malaga .icons .col {font-size:12px;}
.ro_lst .malaga .icons .col:before {display: inline-block;}
.ro_lst .malaga.z-depth-1 {height:250px;overflow:hidden; }
.ro_lst .malaga.z-depth-1 .fold1{transition: all 1s ease;}
.ro_lst .malaga.z-depth-1:hover .fold1{margin-top:-203px;transition: all 1s ease;}
.ro_lst .malaga .price {display:block;padding-top:3px;}
.ro_lst .malaga a.btn[rel="lightbox"] {width:auto;display:inherit;}

@media (max-width:600px){
	.ro_lst .malaga .results-next-image { top:100px;right: 5px;}
	.ro_lst .malaga .results-prev-image { top:100px;left: 5px;}
	.ro_lst .malaga .icons .col:before {display: block;margin: 0 auto;}
	.ro_lst .malaga.z-depth-1 {height:515px;}
	.ro_lst .malaga.z-depth-1:hover .fold1{margin-top:0px;}
	.ro_lst .malaga .add_to_shortlist {visibility:visible;}
}
</style>