<?php
include plugin_dir_path( __FILE__ ). 'no_property_message.php';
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
	<div class="col-sm-12 col-md-6 col-lg-4 mb-5 costablanca">
		<div class="col-sm-12 z-depth-1 hoverable m-0 p-0 pb-3 view overlay white">
			<div class="position-relative">
				[inmolink_shortlist_button class="position-absolute"]
				[inmolink_property_result_field field="slider" pretty=1 class="MainImage"]
			</div>
			[inmolink_property_permalink href="'. $detail_page_url .'" pretty=1 class="ro_title col-sm-12 pt-2 d-block text-center"]<strong>[inmolink_property_result_field field="location"] [inmolink_property_result_field field="type"]</strong>[/inmolink_property_permalink]
			<div class="row mx-auto price-btn pt-3">
				<div class="col-sm-6">[inmolink_property_result_field field="list_price" format="€%s" thousands=","]</div>
				<div class="col-sm-6 text-right">[inmolink_property_permalink href="'. $detail_page_url .'" pretty=1 class="btn-sm mx-auto rm_btn bg_color btn_link"]'. $rm_btn .'[/inmolink_property_permalink]</div>
			</div>
			    <div class="mask pt-5 rgba-black-strong">
					<div class="row col-sm-11 mx-auto my-2 px-0 pb-1 pt-2 icons_wh text-center">
						[inmolink_property_result_field field="bedrooms" format="%d" class="col-sm-6 Bedrooms"]
						[inmolink_property_result_field field="bathrooms" format="%d" class="col-sm-6 Bathrooms"]
						[inmolink_property_result_field field="build_size" format="%d m<sup>2</sup>" class="col-sm-6 Built"]
						[inmolink_property_result_field field="terrace_size" format="%d m<sup>2</sup>" class="col-sm-6 Terrace"]
					</div>
					[inmolink_property_result_field field="desc" maxlength="150" format="%s ..." class="d-block px-2 text-white text-center" ]
				</div>
		</div>
	</div>
	[/inmolink_property_results]
</div>');
?>

<style>
.ro_lst .costablanca .add_shortlist {font-size:20px;}
.ro_lst .costablanca #slide_cont.MainImage {height:220px;width:100%;display:block;overflow:hidden;}
.ro_lst .costablanca #slide_cont.MainImage img {min-height:220px;width:100%;object-fit:cover;}
.ro_lst .costablanca .ro_title {min-height:50px;text-decoration:none;}
.ro_lst .costablanca .Description {min-height:95px;}
.ro_lst .costablanca .price-btn {border-top:2px dotted #000 !important;}
.ro_lst .costablanca .rm_btn {text-transform:uppercase; font-size:11px; z-index:999;position: relative;}
.ro_lst .costablanca .icons_wh .col-sm-6 {font-size:11px;color:#fff;}
.ro_lst .costablanca .icons_wh .col-sm-6:before {display: inline-block;}
</style>