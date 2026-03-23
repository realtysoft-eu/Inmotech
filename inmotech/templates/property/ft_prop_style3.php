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
} else{ 
	$class="";
}

echo do_shortcode('<div class="row mx-auto ro_lst">
	[inmolink_property_results pagination_class="no-pagination" perpage="9"   '. $filter .']
	<div class="col-sm-12 p-0 m-0 ft_prop_st03">
		<div class="view overlay">
			[inmolink_property_result_field field="image"]
			<div class="ro_title position-absolute w-100 p-3 h4-responsive rgba-black-strong text-white">[inmolink_property_result_field field="location"]&nbsp;[inmolink_property_result_field field="type"]</div>
			<div class="mask flex-center flex-column rgba-black-strong text-white">
				[inmolink_shortlist_button class="btn-floating btn-sm bg_color btn_link border-0 position-absolute"]
				<div class="row d-block w-75 mx-auto text-center">
					<div class="h4 color my-3"><b>[inmolink_property_result_field field="list_price" format="€%s" thousands=","]</b></div>
					<div class="row col-sm-11 mx-auto my-2 px-0 pb-1 pt-2 icons_wh text-center">
						[inmolink_property_result_field field="bedrooms" format="%d" class="col p-0 Bedrooms"]
						[inmolink_property_result_field field="bathrooms" format="%d" class="col p-0 Bathrooms"]
						[inmolink_property_result_field field="build_size" format="%d m<sup>2</sup>" class="col p-0 Built"]
						[inmolink_property_result_field field="terrace_size" format="%d m<sup>2</sup>" class="col p-0 Terrace"]
					</div>
				</div>
				[inmolink_property_permalink href="'. $detail_page_url .'" pretty=1 class="btn btn-sm mt-3 mb-4 bg_color btn_link"]'. $rm_btn .'[/inmolink_property_permalink]
			</div>
		</div>
	</div>
	[/inmolink_property_results]
</div>');
?>

<style>
.ro_lst {display: grid;grid-template-columns: repeat(6,1fr); grid-auto-rows: minmax(150px,200px); grid-gap:10px; max-width: 1980px;  margin: 0 auto;}
.ro_lst .ft_prop_st03:nth-child(1) {grid-column:1/3; grid-row:1/4;}
.ro_lst .ft_prop_st03:nth-child(2) {grid-column:3/5; grid-row:1/3;}
.ro_lst .ft_prop_st03:nth-child(3) {grid-column:5/7; grid-row:1/2;}
.ro_lst .ft_prop_st03:nth-child(4) {grid-column:5/7; grid-row:2/3;}
.ro_lst .ft_prop_st03:nth-child(5) {grid-column:3/4; grid-row:3/4;}
.ro_lst .ft_prop_st03:nth-child(6) {grid-column:4/5; grid-row:3/4;}
.ro_lst .ft_prop_st03:nth-child(7) {grid-column:5/7; grid-row:3/5;}
.ro_lst .ft_prop_st03:nth-child(8) {grid-column:1/3; grid-row:4/5;}
.ro_lst .ft_prop_st03:nth-child(9) {grid-column:3/5; grid-row:4/5;}
.ro_lst .ft_prop_st03 .view {width:100%;height:100%;}
.ro_lst .ft_prop_st03 .MainImage {width:100%;height:100%;}
.ro_lst .ft_prop_st03 .MainImage img {width:100%;height:100%;object-fit:cover;}
.ro_lst .ft_prop_st03 .MainImage span {display: none ;}
.ro_lst .ft_prop_st03 .ro_title {bottom:0px;}
.ro_lst .ft_prop_st03 .add_shortlist {top:10px;left:10px;font-size:20px;}
.ro_lst .ft_prop_st03 .icons_wh .col:before {display:block;margin:0 auto;}
.ro_lst .no-pagination {display:none;}

@media only screen and (max-width:1100px) and (min-width:981px) {
	.ro_lst {grid-template-columns: auto auto auto;grid-auto-rows: minmax(150px,300px); }
	.ro_lst .ft_prop_st03 {grid-column:auto!important;grid-row:auto!important;}
}	
	
@media only screen and (max-width:980px) and (min-width:768px) {
	.ro_lst {grid-template-columns: auto auto;grid-auto-rows: minmax(150px,300px); }
	.ro_lst .ft_prop_st03 {grid-column:auto!important;grid-row:auto!important;}
}
	
@media only screen and (max-width:767px){
	.ro_lst {grid-template-columns: repeat(1,1fr);grid-auto-rows: minmax(150px,300px); }
	.ro_lst .ft_prop_st03:nth-child(1) {grid-column:1/1; grid-row:1/2;}
	.ro_lst .ft_prop_st03:nth-child(2) {grid-column:1/1; grid-row:2/3;}
	.ro_lst .ft_prop_st03:nth-child(3) {grid-column:1/1; grid-row:3/4;}
	.ro_lst .ft_prop_st03:nth-child(4) {grid-column:1/1; grid-row:4/5;}
	.ro_lst .ft_prop_st03:nth-child(5) {grid-column:1/1; grid-row:5/6;}
	.ro_lst .ft_prop_st03:nth-child(6) {grid-column:1/1; grid-row:6/7;}
	.ro_lst .ft_prop_st03:nth-child(7) {grid-column:1/1; grid-row:7/8;}
	.ro_lst .ft_prop_st03:nth-child(8) {grid-column:1/1; grid-row:8/9;}
	.ro_lst .ft_prop_st03:nth-child(9) {grid-column:1/1; grid-row:9/10;}
}
</style>