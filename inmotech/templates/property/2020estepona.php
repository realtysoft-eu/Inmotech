<?php
include plugin_dir_path( __FILE__ ). '../no_property_message.php';
global $wpdb;

$langs = explode("_", get_locale())[0];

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

$class = '';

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
	<div class="col-sm-12 col-md-6 col-lg-4 mb-5 estepona">
		<div class="col-sm-12 m-0 p-0 position-relative z-depth-2">
			[inmolink_property_result_field field="location" class="position-absolute Location py-2 px-4 bg_color btn_link z-index"]
			[inmolink_shortlist_button class="position-absolute"]
			[inmolink_property_result_field field="slider" pretty=1 class="MainImage"]
			[inmolink_property_permalink href="'. $detail_page_url .'" pretty=1 class="btn-floating btn-sm bg_color btn_link border-0 ico-info position-absolute p-0"]<i class="fa fa-info"></i>[/inmolink_property_permalink]
		</div>
		<div class="col-sm-12 m-0 p-0">
			[inmolink_property_permalink href="'. $detail_page_url .'" pretty=1 class="ro_title h4 text-center col-sm-12 mt-2 py-2 d-block"][inmolink_property_result_field field="location"] [inmolink_property_result_field field="type"][/inmolink_property_permalink]
			<div class="d-block text-center h5 color"><b>[inmolink_property_result_field field="list_price" format="€%s" thousands=","]</b></div>
			<div class="row col-sm-11 mx-auto my-2 px-0 pb-1 pt-2 icons d-flex justify-content-center">
				<span class="pr-3 Bedrooms">[inmolink_property_result_field field="bedrooms" format="%d"]</span>
				<span class="pr-3 Bathrooms">[inmolink_property_result_field field="bathrooms" format="%d"]</span>
				<span class="pr-3 Built">[inmolink_property_result_field field="build_size" format="%d m<sup>2</sup>"]</span>
				<span class="Terrace">[inmolink_property_result_field field="terrace_size" format="%d m<sup>2</sup>"]</span>
			</div>
		</div>
	</div>
	[/inmolink_property_results]
</div>');

?>

<style>
.ro_lst .estepona .add_shortlist {font-size:20px;right:0px;}
.ro_lst .estepona #slide_cont.MainImage {height:220px;width:100%;display:block;overflow:hidden;}
.ro_lst .estepona #slide_cont.MainImage img {min-height:220px;width:100%;object-fit:cover;}
.ro_lst .estepona .ico-info {bottom:0px; right:0px;}
.ro_lst .estepona .Location.btn_link {left:0px;top:20px;}
.ro_lst .estepona .Location.btn_link:after {content:'';display:inline-block;width: 0;height: 0;border-top: 39px solid #000 !important;border-right: 39px solid transparent;position: absolute;top: 0;right: -39px;}
.ro_lst .estepona .ro_title {min-height:55px;text-decoration:none;}
.ro_lst .estepona .icons {border-top:2px dotted #000 !important;}
.ro_lst .estepona .icons span:before {display: inline-block;}
.ro_lst .estepona .icons span span:before {display: none; }
</style>