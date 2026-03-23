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
	<div class="col-sm-12 col-md-6 col-lg-4 mb-5 madrid">
		<div class="col-sm-12 m-0 p-0 pb-4">
			<div class="position-relative">
				[inmolink_shortlist_button class="position-absolute"]
				[inmolink_property_result_field field="slider" pretty=1 class="MainImage"]
			</div>
			<div class="row mx-auto border border-stylish-color-dark white">
				<div class="col-sm-12 text-center p-0 m-0">[inmolink_property_permalink href="'. $detail_page_url .'" pretty=1 class="btn btn-sm ro_mr_btn mx-auto bg_color btn_link"]'. $rm_btn .'[/inmolink_property_permalink]</div>
				<div class="row mx-auto col-sm-12">
					<div class="col-sm-6 p-0">[inmolink_property_result_field field="list_price" format="€%s" thousands=","]</div>
					<div class="col-sm-6 p-0 text-right">[inmolink_property_result_field field="unique_ref"]</div>
					[inmolink_property_permalink href="'. $detail_page_url .'" pretty=1 class="ro_title h4 text-center border-stylish-color-dark pt-3 col-sm-12"][inmolink_property_result_field field="location"] [inmolink_property_result_field field="type"][/inmolink_property_permalink]
					<span class="description text-center">[inmolink_property_result_field field="desc" maxlength="110" format="%s ..." class="description pb-0 mb-0" ]</span>
				</div>
				<div class="row mx-auto p-0 col-sm-12 icons text-center">
				<span  class="col Bedrooms border border border-stylish-color-dark border-bottom-0 border-left-0">[inmolink_property_result_field field="bedrooms" format="%d"]</span>
				<span  class="col Bathrooms border border-stylish-color-dark border-left-0 border-bottom-0">[inmolink_property_result_field field="bathrooms" format="%d"]</span>
				<span  class="col Built border border-stylish-color-dark border-left-0 border-bottom-0">[inmolink_property_result_field field="build_size" format="%d m<sup>2</sup>"]</span>
				<span  class="col Terrace border border-stylish-color-dark border-left-0 border-bottom-0">[inmolink_property_result_field field="terrace_size" format="%d m<sup>2</sup>"]</span>
				</div>
			</div>
		</div>
	</div>
	[/inmolink_property_results]
</div>');
?>

<style>
.ro_lst .madrid .ro_mr_btn {margin-top: -20px;}
.ro_lst .madrid .ro_title {min-height:60px;border-top:1px solid;margin-top: 10px;text-decoration:none;}
.ro_lst .madrid .add_shortlist {font-size:20px;}
.ro_lst .madrid #slide_cont.MainImage {height:220px;width:100%;display:block;overflow:hidden;}
.ro_lst .madrid #slide_cont.MainImage img {height:220px;width:100%;object-fit:cover;}
.ro_lst .madrid .Description {min-height:100px;line-height:1.4;padding-bottom:16px;}	
.ro_lst .madrid .icons .col {font-size:12px;}
.ro_lst .madrid .icons .col:before {display: block;margin: 10px auto -5px;}
.ro_lst .madrid a.btn[rel="lightbox"] {width:auto;display:inherit;}
@media (max-width:650px) {
	.ro_lst .madrid .Reference , .ro_lst .madrid .price {display:block;text-align:center;}
}
</style>