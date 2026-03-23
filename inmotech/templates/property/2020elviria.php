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
	<div class="col-sm-12 col-md-6 col-lg-4 mb-5 elviria">
		<div class="col-sm-12 z-depth-1 hoverable m-0 p-0 pb-4">
			<div class="position-relative">
				[inmolink_shortlist_button class="position-absolute"]
				[inmolink_property_result_field field="slider" pretty=1 class="MainImage"]
			</div>
			<div class="row mx-auto fold text-white">
				[inmolink_property_permalink href="'. $detail_page_url .'" pretty=1 class="ro_title pt-2 col-sm-12"]<b>[inmolink_property_result_field field="location"] [inmolink_property_result_field field="type"]</b>[/inmolink_property_permalink]
				<div class="col-sm-9 h5 pt-2">[inmolink_property_result_field field="list_price" format="€%s" thousands=","]</div>
				<div class="col-sm-3">[inmolink_property_permalink href="'. $detail_page_url .'" pretty=1 class="btn btn-sm float-right btn-rounded bg_color btn_link"]<i class="fa fa-info"></i>[/inmolink_property_permalink]</div>
				[inmolink_property_result_field field="desc" maxlength="160" format="%s ..." class="p-2 mb-0 mx-auto col-sm-12" ]
				<div class="row col-sm-12 mx-auto">
					<div class="col-sm-11 p-0 pb-3 row mx-auto icons_wh ">
						[inmolink_property_result_field field="bedrooms" format="%d" class="col p-0 Bedrooms"]
						[inmolink_property_result_field field="bathrooms" format="%d" class="col p-0 Bathrooms"]
						[inmolink_property_result_field field="build_size" format="%d m<sup>2</sup>" class="col p-0 Built"]
						[inmolink_property_result_field field="terrace_size" format="%d m<sup>2</sup>" class="col p-0 Terrace"]
					</div>
				</div>
			</div>
		</div>
	</div>
	[/inmolink_property_results]
</div>');
?>

<style>
.ro_lst .elviria .add_shortlist {font-size:20px;}
.ro_lst .elviria .hoverable {max-height:222px;overflow:hidden;}
.ro_lst .elviria .ro_title {height:27px;overflow:hidden;text-decoration:none;color:#fff;}
.ro_lst .elviria #slide_cont.MainImage {height:220px;width:100%;display:block;overflow:hidden;}
.ro_lst .elviria #slide_cont.MainImage img {min-height:220px;width:100%;object-fit:cover;}
.ro_lst .elviria .Description {height:105px;overflow:hidden;}
.ro_lst .elviria .icons_wh .col {font-size:12px;}
.ro_lst .elviria .icons_wh .col:before {display: inline-block;}
.ro_lst .elviria .icons_wh .Built {left:-12px;}
.ro_lst .elviria .fold {background: rgba(0,0,0,0.7);margin-top: -75px;-webkit-transition: all 0.3s ease;transition: all 0.3s ease; position:relative; z-index:999;}
.ro_lst .elviria .fold:hover {margin-top:-222px;}
.ro_lst .elviria a.btn[rel="lightbox"] {width:auto;display:inherit;}
	
@media (max-width:680px) {
	.ro_lst .elviria .hoverable {max-height:512px;overflow:hidden;}
	.ro_lst .elviria .fold,
	.ro_lst .elviria .fold:hover {margin-top:0px;}
	.ro_lst .elviria .icons_wh .col {text-align:center;}
	.ro_lst .elviria .icons_wh .col:before {display:block;margin:0 auto;}
	.ro_lst .icons .Bathrooms:before, .ro_lst .icons_wh .Bathrooms:before { background-position: -45px 0;}
	.ro_lst .icons .Built:before, .ro_lst .icons_wh .Built:before { background-position: -87px 0;}
	.ro_lst .icons .Terrace:before, .ro_lst .icons_wh .Terrace:before { background-position: -133px 0;}
}
</style>