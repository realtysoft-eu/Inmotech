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
	if (in_array("ownfirst=1", $filter_array)) {
		$class="own-property";
	} 
}
else{ 
	$class="";
}

if(isset($atts['filter'])){
	if (in_array("similar", $filter_array)) {
		$class="own-similar";
	}
} else { 
	$class="";
}

echo do_shortcode('<div class="row ro_lst prop_slider_02 ">
	[inmolink_property_results pagination_class="no-pagination" perpage='. $qty .'   '. $filter .']
	<li>
	<div class="col-sm-12 px-0">
		<div class="mx-2 mb-2">
				[inmolink_shortlist_button class="btn-floating btn-sm bg_color btn_link border-0 position-absolute p-0"]
				[inmolink_property_permalink href="'. $detail_page_url .'" pretty=1 class="MainImage"][inmolink_property_result_field field="image"][/inmolink_property_permalink]
				<div class="row mx-auto text-center text-white">
					<div class="col-5 py-2 elegant-color">[inmolink_property_result_field field="list_price" format="€%s" thousands=","]</div>
					<div class="col-7 py-2 special-color">[inmolink_property_result_field field="type"]</div>
				</div>
				<div class="row mx-auto col-sm-12">
					<div class="ro_title h5 mt-3"><b>[inmolink_property_result_field field="location"] [inmolink_property_result_field field="type"]</b></div>
					<span class="description d-block">[inmolink_property_result_field field="desc" maxlength="110" format="%s ..." class="description pb-0 mb-0" ]</span>
				</div>
				<div class="col-sm-12 grey lighten-3 py-2">
					<div class="row icons pt-1 text-center mx-auto">
						[inmolink_property_result_field field="bedrooms" format="%d" class="col p-0 Bedrooms"]
						[inmolink_property_result_field field="bathrooms" format="%d" class="col p-0 Bathrooms"]
						[inmolink_property_result_field field="build_size" format="%d m<sup>2</sup>" class="col p-0 Built"]
						[inmolink_property_result_field field="terrace_size" format="%d m<sup>2</sup>" class="col p-0 Terrace"]
					</div>
				</div>
		</div>
	</div>
	</li>
	[/inmolink_property_results]
</div>');
?>

<style>
.lSSlideWrapper {background-color:transparent !important;}
.ro_lst.prop_slider_02 {padding-top:30px;}	
.ro_lst.prop_slider_02 .add_shortlist {left:0px;font-size:20px;}
.ro_lst.prop_slider_02 .MainImage {height:190px;width:100%;display:block;overflow:hidden;}
.ro_lst.prop_slider_02 .MainImage img {min-height:190px;width:100%;object-fit:cover;}
.ro_lst.prop_slider_02 .icons span:before {display: inline-block;}
.ro_lst.prop_slider_02 .icons_wh span span:before {display:none;}
.ro_lst.prop_slider_02 .ro_title {min-height:50px;}
.ro_lst.prop_slider_02 .Description {min-height:115px;}
.ro_lst.prop_slider_02 .lSAction>a {top: 7%;background-color:#000;border-radius:0px;right:20px;}
.ro_lst.prop_slider_02 .lSAction>.lSPrev {left: auto;right: 55px;}
.ro_lst.prop_slider_02 ul.lSPager {display:none;}
.ro_lst.prop_slider_02 + .lSAction > .lSNext, .ro_lst.prop_slider_02 + .lSAction > .lSPrev {top: 15px;border-radius: 18px;width: 28px;height: 28px;}
.ro_lst.prop_slider_02 + .lSAction > .lSNext {right: 2%;background-position: -35px -2px;}
.ro_lst.prop_slider_02 + .lSAction > .lSPrev {left: 92%;background-position: -1px -2px;}	
@media (max-width:750px) {
	.ro_lst.prop_slider_02 {padding:0px 0px 0px 0px;}	
	.ro_lst.prop_slider_02 + .lSAction > .lSNext, .ro_lst.prop_slider_02 + .lSAction > .lSPrev{ display:none; }
}
</style>
<script>
jQuery(document).ready(function($){
	$(".prop_slider_02 .no-pagination").remove();
	$(".prop_slider_02").lightSlider({
        item: 3,
        autoWidth: false,
        slideMove: 1, 
        speed: 400, 
        auto: true,
        loop: true,
        pause: 10000,
	 	pager : false,
        responsive : [
         	{
	          breakpoint: 680,
	          settings: { item: 1 }
         	}
        ]
    });
});
</script>