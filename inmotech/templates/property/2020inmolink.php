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
	<div class="col-sm-12 mb-3">
		<div class="row mx-auto m-0 p-0 pb-4 ro_extra">
			<div class="col-sm-4 p-0 position-relative">
				[inmolink_shortlist_button class="position-absolute"]
				[inmolink_property_result_field field="slider" pretty=1 class="MainImage"]
			</div>
			<div class="col-sm-8 grey lighten-4">
				[inmolink_property_permalink href="'. $detail_page_url .'" pretty=1  class="ro_title d-block h5 py-2 px-1 col-sm-12"]<b>[inmolink_property_result_field field="location"] [inmolink_property_result_field field="type"]</b>[/inmolink_property_permalink]
				<div class="row col-sm-12 px-2 pt-0 mx-auto d-block">
						<span class="float-right h4 list_price">[inmolink_property_result_field field="list_price" format="€%s" thousands=","]</span>
					<span class="icons">
						[inmolink_property_result_field field="bedrooms" format="%d" class="p-0 Bedrooms"]
						[inmolink_property_result_field field="bathrooms" format="%d" class="p-0 Bathrooms"]
						[inmolink_property_result_field field="build_size" format="%d m<sup>2</sup>" class="p-0 Built"]
						[inmolink_property_result_field field="terrace_size" format="%d m<sup>2</sup>" class="p-0 Terrace"]
					</span>
				</div>
				[inmolink_property_result_field field="desc" maxlength="200" format="%s ..." class="p-2 mx-uto col-sm-12 d-block text-left" ]
				[inmolink_property_permalink href="'. $detail_page_url .'" pretty=1 class="btn btn-sm read_more bg_color btn_link float-right"]'. $rm_btn .'[/inmolink_property_permalink]
			</div>
		</div>
	</div>
	[/inmolink_property_results]
</div>');
?>

<style>
.ro_lst .ro_extra .add_shortlist {font-size:20px;}
.ro_lst .ro_extra .ro_title {min-height: 50px;margin-bottom: 0px;text-transform: uppercase;font-weight: 400;text-decoration:none;}
.ro_lst .ro_extra #slide_cont.MainImage {height:210px;width:100%;display:block;overflow:hidden;position:relative;}
.ro_lst .ro_extra #slide_cont.MainImage img {min-height:210px;object-fit:cover;}
.ro_lst .ro_extra .icons span {margin-right:10px;}
.ro_lst .ro_extra .icons span:before {display: inline-block;}
.ro_lst .ro_extra .icons span.price:before {display: none;}
.ro_lst .ro_extra a.btn[rel="lightbox"] {width:auto;display:inherit;}	
@media (max-width:760px) {
	.ro_lst .ro_extra .icons,
	.ro_lst .ro_extra .list_price {display:block;width:100%;}
}
</style>