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
	[inmolink_property_results pagination_class="pagination clearfix" perpage='. $qty .' '. $filter .' class="row"]
	<div class="col-sm-12 col-md-6 col-lg-4 mb-5 almeria">
		<div class="col-sm-12 z-depth-1 hoverable m-0 p-0 pb-4">
			<div class="position-relative">
				[inmolink_shortlist_button class="position-absolute"]
				[inmolink_property_result_field field="slider" pretty=1 class="MainImage"]
			</div>
			<div class="row mx-auto fold text-white">
				[inmolink_property_permalink href="'. $detail_page_url .'" pretty=1 class="ro_title h4 pt-3 col-sm-12"]<b>[inmolink_property_result_field field="location"] [inmolink_property_result_field field="type"]</b>[/inmolink_property_permalink]
				<div class="col-sm-8 h5 lst-price">[inmolink_property_result_field field="list_price" format="€%s" thousands=","]</div>
				<div class="col-sm-4 px-0 mx-0 lst-btn-more">[inmolink_property_permalink href="'. $detail_page_url .'" pretty=1 class="btn btn-sm float-right btn-rounded bg_color btn_link"]'. $rm_btn .'[/inmolink_property_permalink]</div>
				[inmolink_property_result_field field="desc" maxlength="320" format="%s ..." class="p-3 mb-0 mx-auto col-sm-12" ]
				<div class="row col-sm-12 mx-auto">
					<div class="col-sm-12 row p-0 pb-3 mx-auto icons_wh d-flex justify-content-center">
						<span class="col col-auto pl-0 pr-3 Bedrooms">[inmolink_property_result_field field="bedrooms" format="%d"]</span>
						<span class="col col-auto pl-0 pr-3 Bathrooms">[inmolink_property_result_field field="bathrooms" format="%d"]</span>
						<span class="col pl-0 pr-3 Built">[inmolink_property_result_field field="build_size" format="%d m<sup>2</sup>"]</span>
						<span class="col px-0 Terrace">[inmolink_property_result_field field="terrace_size" format="%d m<sup>2</sup>"]</span>
					</div>
				</div>
			</div>
		</div>
	</div>
	[/inmolink_property_results]
</div>');
?>

<style>
.ro_lst .almeria .hoverable {max-height:322px;overflow:hidden;}
.ro_lst .almeria .add_shortlist {right: 10px; background: none; font-size: 30px; top: 10px;line-height: 30px;}	
.ro_lst .almeria #slide_cont.MainImage {height:320px;width:100%;display:block;overflow:hidden;}
.ro_lst .almeria #slide_cont.MainImage img {min-height:320px;width:100%;object-fit:cover;}
.ro_lst .almeria .ro_title {text-decoration: none;}
.ro_lst .almeria .Description {height:185px;overflow:hidden;}
.ro_lst .almeria .icons_wh { min-height: 70px; }
.ro_lst .almeria .icons_wh .col {font-size:12px;}
.ro_lst .almeria .icons_wh .col:before {display: inline-block;}
.ro_lst .almeria .fold {background: -moz-linear-gradient(top, rgba(0,0,0,0) 0%, rgba(0,0,0,1) 20%, rgba(0,0,0,1) 100%);background: -webkit-linear-gradient(top, rgba(0,0,0,0) 0%,rgba(0,0,0,1) 20%,rgba(0,0,0,1) 100%);background: linear-gradient(to bottom, rgba(0,0,0,0) 0%,rgba(0,0,0,1) 20%,rgba(0,0,0,1) 100%);filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#00000000', endColorstr='#000000',GradientType=0 );	margin-top: -85px;-webkit-transition: all 0.3s ease;transition: all 0.3s ease; position:relative; z-index:999;}
.ro_lst .almeria .fold:hover {background: rgba(0,0,0,0.7);margin-top:-322px;-webkit-transition: all 0.3s ease;transition: all 0.3s ease;}
.ro_lst .almeria a.btn[rel="lightbox"] {width:auto;display:inherit;}
.lst-price { align-items: center; display: flex; }
.lst-btn-more .btn { padding: 8px 20px 9px; }
.lst-btn-more .btn, .lst-price { line-height: 1; }
.pagination { margin: auto; }
	
@media only screen and (max-width:767px) {
	.ro_lst .almeria #slide_cont.MainImage {height:220px;}
	.ro_lst .almeria #slide_cont.MainImage img {min-height:220px;}
	.ro_lst .almeria .hoverable {max-height:none;overflow:hidden;padding-bottom:0!important;}
	.ro_lst .almeria .fold,
	.ro_lst .almeria .fold:hover {margin-top:0px;background: rgba(0,0,0,1);}
	.ro_lst .almeria .Description {height:90px;overflow:hidden;margin-top:0px !important;}
	.ro_lst .almeria .icons_wh {margin-top:20px;}
	.ro_lst .almeria .icons_wh .col {text-align:center;}
	.ro_lst .almeria .icons_wh .col:before {display:block;margin:0 auto;}
}
</style>