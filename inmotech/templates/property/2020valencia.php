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
	[inmolink_property_results pagination_class="pagination clearfix" perpage='. $qty .' '. $filter .' class="row"]
	<div class="col-sm-12 col-md-6 col-lg-4 mb-5 valencia">
		<div class="col-sm-12 m-0 p-0">
			<div class="position-relative overflow-hide">
				[inmolink_shortlist_button class="position-absolute"]
				[inmolink_property_result_field field="slider" pretty=1 class="MainImage" id="'.$id.'"]
					<div class="vl-more"><i class="fa fa-bars"></i></div>
			</div>
			[inmolink_property_permalink href="'. $detail_page_url .'" pretty=1 class="ro_title col-sm-12 px-2 pt-2 d-block"]
				<b>[inmolink_property_result_field field="location"] [inmolink_property_result_field field="type"]</b>
			[/inmolink_property_permalink]
			<div class="d-block h4 text-right pl-2 mb-0">
				[inmolink_property_result_field field="list_price" format="€%s" thousands=","]
			</div>
			[inmolink_property_result_field field="desc" maxlength="80" format="%s ..." class="d-block px-2" ]
			<div class="row col-sm-12 mx-auto my-2 px-0 pb-1 pt-2 icons text-center d-flex justify-content-between">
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
.ro_lst .valencia .add_shortlist {font-size:20px;}
.ro_lst .valencia #slide_cont.MainImage {height:220px;width:100%;display:block;overflow:hidden;}
.ro_lst .valencia #slide_cont.MainImage img {min-height:220px;width:100%;object-fit:cover;}
.ro_lst .valencia .position-relative.overflow-hide {overflow:hidden;}
.ro_lst .valencia .vl-more {width: 150px;height: 150px;position: absolute;bottom: -88px;right: -88px; transform:rotate(-45deg); text-align:center; border:5px solid rgba(0,0,0,0.5);padding-top:10px;}
.ro_lst .valencia .vl-more i {transform:rotate(45deg);}
.ro_lst .valencia .vl-more:hover i {transform:rotate(45deg);color: #000;}
.ro_lst .valencia .ro_title {min-height:58px;text-decoration:none;color:#000;}
.ro_lst .valencia .Description {min-height:56px;}
.ro_lst .valencia .icons {border-top:1px solid #000;font-size:13px;}
.ro_lst .valencia .icons span:before {display: inline-block;}
.ro_lst .valencia .icons span span::before { display: none; }
	
@media only screen and ( max-width: 1100px ) {
	.ro_lst div.valencia .ro_title { font-size: 20px; }
	.ro_lst .ibiza .icons .col { flex: auto !important; width: auto; }
}	
@media only screen and ( max-width: 767px ) {
	.ro_lst div.valencia .ro_title { min-height: 0; }
}
</style>