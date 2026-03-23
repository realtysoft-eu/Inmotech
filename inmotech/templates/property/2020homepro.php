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

$inmolink_options = get_option('inmolink_option_name');
$default_ref_param = ( isset($inmolink_options['default_ref_param']) ) ? $inmolink_options['default_ref_param'] : "ref_no";

echo do_shortcode('<div class="row ro_lst">
	[inmolink_property_results pagination_class="pagination clearfix mx-auto" perpage='. $qty .' '. $filter .']
	<div class="col-sm-12 mb-5">
		<div class="row mx-auto m-0 p-0 pb-4 ro_homepro">
			<div class="col-sm-6 p-0 position-relative">
				<span class="btn btn-sm bg_color btn_link border-0 position-absolute z-index">[inmolink_property_result_field field="'.$default_ref_param.'"]</span>
				[inmolink_shortlist_button class="position-absolute"]
				[inmolink_property_result_field field="slider" pretty=1 class="MainImage"]
			</div>
			<div class="col-sm-6">
				[inmolink_property_permalink href="'. $detail_page_url .'" pretty=1 class="ro_title h4 py-2 px-1 col-sm-12"]<b>[inmolink_property_result_field field="location"] [inmolink_property_result_field field="type"]</b>[/inmolink_property_permalink]
				<h3 class="color pb-0 pt-2"><b>[inmolink_property_result_field field="list_price" format="€%s" thousands=","]</b></h3>						
				[inmolink_property_result_field field="desc" maxlength="360" format="%s ..." class="p-2 mx-uto col-sm-12 d-block text-left description mb-0" ]
				<div class="d-block text-right mb-3">[inmolink_property_permalink href="'. $detail_page_url .'" pretty=1 class="btn btn-sm read_more bg_color btn_link"]'. $rm_btn .'[/inmolink_property_permalink]</div>
				<div class="row col-sm-12 border border-stylish-color-dark border-right-0 border-left-0 pt-2 mx-auto d-block">
					<span class="row mx-auto icons">
						[inmolink_property_result_field field="bedrooms" format="%d" class="col p-0 Bedrooms"]
						[inmolink_property_result_field field="bathrooms" format="%d" class="col p-0 Bathrooms"]
						[inmolink_property_result_field field="build_size" format="%d m<sup>2</sup>" class="col p-0 Built"]
						[inmolink_property_result_field field="terrace_size" format="%d m<sup>2</sup>" class="col p-0 Terrace"]
					</span>
				</div>
			</div>
		</div>
	</div>
	[/inmolink_property_results]
</div>');

?>

<style>
.ro_lst .ro_homepro .ro_title {min-height: 50px;margin-bottom: 0px;text-transform: uppercase;font-weight: 400;text-decoration:none;}
.ro_lst .ro_homepro .add_shortlist {right:0px;font-size:20px;}
.ro_lst .ro_homepro #slide_cont.MainImage {height:280px;width:100%;display:block;overflow:hidden;position:relative;}
.ro_lst .ro_homepro #slide_cont.MainImage img {min-height:280px;object-fit:cover;}
.ro_lst .ro_homepro .description {min-height:98px;}
.ro_lst .ro_homepro .icons span:before {display: inline-block;}
.page-numbers { margin: 4px; padding: 5px 8px; }
@media (max-width:650px){
	.ro_lst .ro_homepro .icons {text-align:center;}
	.ro_lst .ro_homepro .icons span:before {display: block;margin:0 auto;}
}
</style>