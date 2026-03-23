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
	$id = (isset($atts['id']) && !empty(trim($atts['id']))) ? $atts['id'] : "0";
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

echo do_shortcode('<div class="row ro_lst '.$class.'">
	[inmolink_property_results pagination_class="pagination clearfix" perpage='. $qty .' '. $filter .' class="row"]
	<div class="col-sm-12 col-md-6 col-lg-4 mb-5 marbella">
		<div class="col-sm-12 z-depth-1 hoverable m-0 p-0 pb-4 white">
			<div class="position-relative">
				[inmolink_shortlist_button class="position-absolute p-0"]
				[inmolink_property_permalink href="'. $detail_page_url .'" pretty=1 class="slider_href"][inmolink_property_result_field field="slider" pretty=1 class="MainImage" id="'.$id.'"][/inmolink_property_permalink]
			</div>
			[inmolink_property_permalink href="'. $detail_page_url .'" pretty=1 class="ro_title h3 color col-sm-12 pt-4 d-block text-center"]<b>[inmolink_property_result_field field="location"]</b>[/inmolink_property_permalink]
			[inmolink_property_permalink href="'. $detail_page_url .'" pretty=1 class="ro_title h5 color col-sm-12 pt-0 d-block text-center"][inmolink_property_result_field field="type"][/inmolink_property_permalink]
			<div class="d-block col-sm-12"><span class="description">[inmolink_property_result_field field="desc" maxlength="130" format="%s ..." class="description pb-0 mb-0 text-center" ]</span></div>
			<div class="row col-sm-11 mx-auto my-2 px-0 pb-1 pt-2 icons">
				<span  class="col p-0 Bedrooms">[inmolink_property_result_field field="bedrooms" format="%d"]</span>
				<span  class="col p-0 Bathrooms">[inmolink_property_result_field field="bathrooms" format="%d"]</span>
				<span  class="col p-0 Built">[inmolink_property_result_field field="build_size" format="%d m<sup>2</sup>"]</span>
				<span  class="col p-0 Terrace">[inmolink_property_result_field field="terrace_size" format="%d m<sup>2</sup>"]</span>
			</div>
			<div class="d-block col-sm-12 color h4 text-center">[inmolink_property_result_field field="list_price" format="€%s" thousands=","]</div>
		</div>
	</div>
	[/inmolink_property_results]
</div>');
?>

<style>
.ro_lst .marbella .add_shortlist {font-size:20px;}
.ro_lst .marbella #slide_cont.MainImage {height:220px;width:100%;display:block;overflow:hidden;}
.ro_lst .marbella img.MainImage {min-height:220px;width:100%;object-fit:cover;}
.ro_lst .marbella .ro_title {min-height:35px;text-decoration:none;}
.ro_lst .marbella .description {display:block;min-height:75px;text-align:left;padding: 0px !important;color:#000;}
.ro_lst .marbella .icons .col {font-size:11px;}
.ro_lst .Bedrooms span{ display:block !important; }
.ro_lst .marbella .icons .col:before {content:'';display: block;width: 30px; height: 30px; vertical-align: middle; margin: 0 auto;}
.ro_lst .marbella .icons .col span {display:block; text-align:center;color:#000;}	
span.page-numbers.current {padding:4px 10px;margin:0px 4px;border:1px solid #000;}
a.page-numbers {padding:0px 10px;margin:0px 4px;}	

@media (max-width:700px) {
	.ro_lst .marbella .icons .col::before {height:20px;}
	.ro_lst .icons .Bedrooms::before, .ro_lst .icons_wh .Bedrooms::before { background-position: 2px 0;}
	.ro_lst .icons .Bathrooms::before, .ro_lst .icons_wh .Bathrooms::before { background-position: -33px 0;}
	.ro_lst .icons .Built::before, .ro_lst .icons_wh .Built::before { background-position: -70px 0;}
	.ro_lst .icons .Terrace::before, .ro_lst .icons_wh .Terrace::before { background-position: -105px 0;}
}
</style>