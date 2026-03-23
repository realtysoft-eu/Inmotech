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
	[inmolink_property_results pagination_class="pagination clearfix" perpage='. $qty .'  '. $filter .']
	
	<div class="col-sm-12 col-md-6 col-lg-6 mb-5 puertobanus d-none d-lg-block">
		<div class="col-sm-12 z-depth-1 hoverable m-0 p-0 view overlay">
			<div class="position-relative text-left">
				[inmolink_shortlist_button class="position-absolute"]
				[inmolink_property_result_field field="slider" pretty=1 class="MainImage"]
			</div>
			<div class="row mx-auto bg_color py-2">
				<div class="col-sm-8 text-left">
					[inmolink_property_permalink href="'. $detail_page_url .'" pretty=1 class="ro_title h4 col-sm-12 p-0 text-white"]
						<strong>[inmolink_property_result_field field="location" class="pt-2 d-inline-block"] [inmolink_property_result_field field="type" class="pt-2 d-inline-block"]</strong>
					[/inmolink_property_permalink]
				</div>
				<div class="col-sm-4 text-right text-white">
					[inmolink_property_result_field field="'.$default_ref_param.'"]<br>
					<strong>[inmolink_property_result_field field="list_price" format="€%s" thousands=","]</strong>
				</div>
			</div>
			    <div class="mask pt-3 bg_color text-center">
					[inmolink_property_permalink href="'. $detail_page_url .'" pretty=1 class="ro_title h3 col-sm-12 p-0 pt-2 text-white d-block"]
						<strong>[inmolink_property_result_field field="location" class="pt-2 d-inline-block"] [inmolink_property_result_field field="type" class="pt-2 d-inline-block"]</strong>
					[/inmolink_property_permalink]
					<div class="row col-sm-11 mx-auto my-2 px-0 pb-1 pt-2 icons_wh text-center">
						[inmolink_property_result_field field="bedrooms" format="%d" class="col p-0 Bedrooms"]
						[inmolink_property_result_field field="bathrooms" format="%d" class="col p-0 Bathrooms"]
						[inmolink_property_result_field field="build_size" format="%d m<sup>2</sup>" class="col p-0 Built"]
						[inmolink_property_result_field field="terrace_size" format="%d m<sup>2</sup>" class="col p-0 Terrace"]
					</div>
					[inmolink_property_result_field field="desc"  maxlength="150" format="%s ..." class="d-block px-2 text-white " ]
					[inmolink_property_permalink href="'. $detail_page_url .'" pretty=1 class="btn rm_btn bg_color btn_link"]'. $rm_btn .'[/inmolink_property_permalink]
					<h4 class="d-block pt-2 text-white"><strong>[inmolink_property_result_field field="list_price" format="€%s" thousands=","]</strong></h4>
				</div>
		</div>
	</div>
	
	<div class="col-sm-12 col-md-6 col-lg-4 mb-5 marbella d-xl-none d-lg-none d-md-block">
		<div class="col-sm-12 z-depth-1 hoverable m-0 p-0 pb-4">
			<div class="position-relative">
				[inmolink_shortlist_button add=\'<i class="fa fa-star-o" ></i>\' remove=\'<i class="fa fa-star" aria-hidden="true"></i>\'  class="position-absolute"]
				[inmolink_property_result_field field="slider" pretty=1 class="MainImage"]
			</div>
			[inmolink_property_permalink class="ro_title h4 col-sm-12 pt-2 d-block text-center"][inmolink_property_result_field field="location"] [inmolink_property_result_field field="type"][/inmolink_property_permalink]
			<div class="d-block text-center h4 color">[inmolink_property_result_field field="list_price" format="€%s" thousands=","]</div>
			<div class="row col-sm-11 mx-auto my-2 px-0 pb-1 pt-2 icons text-center">
				[inmolink_property_result_field field="bedrooms" format="%d" class="col p-0 Bedrooms"]
				[inmolink_property_result_field field="bathrooms" format="%d" class="col p-0 Bathrooms"]
				[inmolink_property_result_field field="build_size" format="%d m<sup>2</sup>" class="col p-0 Built"]
				[inmolink_property_result_field field="terrace_size" format="%d m<sup>2</sup>" class="col p-0 Terrace"]
			</div>
			<div class="text-center d-block">
				[inmolink_property_result_field field="desc" maxlength="150" format="%s ..." class="d-block px-2" ]
				<div class="row col-sm-12 p-0 mx-0">
					[inmolink_property_permalink href="'. $detail_page_url .'" pretty=1 class="btn btn_primary mx-auto bg_color btn_link"]'. $rm_btn .'[/inmolink_property_permalink]
				</div>
			</div>
		</div>
	</div>
	
	[/inmolink_property_results]
</div>');
?>

<style>
.ro_lst .puertobanus .add_to_shortlist {font-size:20px;}
.ro_lst .puertobanus #slide_cont.MainImage {height:270px;width:100%;display:block;overflow:hidden;}
.ro_lst .puertobanus #slide_cont.MainImage img {min-height:270px;width:100%;object-fit:cover;}
.ro_lst .puertobanus .ro_title {min-height:50px;}
.ro_lst .puertobanus .Description {min-height:75px;}
.ro_lst .puertobanus .rm_btn {text-transform:uppercase; z-index:999;position: relative;}
.ro_lst .puertobanus .icons_wh .col {font-size:13px;color:#fff;}
.ro_lst .puertobanus .icons_wh .col:before {display: inline-block;}
.ro_lst .puertobanus .view .mask {-webkit-transform: scale(0);transform: scale(0);}
.ro_lst .puertobanus .view:hover .mask {-webkit-transform: scale(1);transform: scale(1);}
.ro_lst .marbella .add_shortlist {left:0px;}
.ro_lst .marbella #slide_cont.MainImage {height:220px;width:100%;display:block;overflow:hidden;}
.ro_lst .marbella #slide_cont.MainImage img {min-height:220px;width:100%;object-fit:cover;}
.ro_lst .marbella .add_to_shortlist {font-size:20px;}
.ro_lst .marbella .ro_title {min-height:90px;}
.ro_lst .marbella .Description {min-height:95px;}
.ro_lst .marbella .icons {border-top:1px solid #000;border-bottom:1px solid #000;}
.ro_lst .marbella .icons .col {font-size:11px;}
.ro_lst .marbella .icons .col:before {display: inline-block;}
.ro_lst .marbella .Bathrooms:before {background-position: -47px 0;}
.ro_lst .marbella .Built:before {background-position: -88px 0;}
.ro_lst .marbella .Terrace:before {background-position: -130px 0;}
</style>