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
if(isset($atts['filter'])) {
	$filter = ($atts['filter']);
	$filter_array =explode(" ",$atts['filter']);
	if (in_array("ownfirst=1", $filter_array)) {
		$class="own-property";
	} 
} else { 
	$class="";
}
if(isset($atts['filter'])){
	if (in_array("similar", $filter_array)) {
		$class="own-similar";
	}
} else { 
	$class="";
}

echo do_shortcode('<div class="row ro_lst prop_slider_03">
	[inmolink_property_results pagination_class="no-pagination" perpage='. $qty .'   '. $filter .']
	<li>
	<div class="col-sm-12 px-0">
		<div class="mx-2 z-depth-1 mb-2">
			[inmolink_property_permalink href="'. $detail_page_url .'" pretty=1 class="MainImage"][inmolink_property_result_field field="image"][/inmolink_property_permalink]
			<div class="bg_color btn_link p-1"><div class="ro_title pl-2">[inmolink_property_result_field field="location"]<br>[inmolink_property_result_field field="type"]</div></div>
			<div class="row mx-auto white">
				<div class="col-sm-10 text-left">[inmolink_property_result_field field="unique_ref"]<hr class="my-0">[inmolink_property_result_field field="list_price" format="€%s" thousands=","]</div>
				<div class="col-sm-2 pt-3 link-square">[inmolink_property_permalink href="'. $detail_page_url .'" pretty=1 class="color"]<i class="fa fa-external-link-square"></i>[/inmolink_property_permalink]</div>
				<div class="col-sm-12 grey lighten-3 py-2">
					<div class="row icons">
						[inmolink_property_result_field field="bedrooms" format="%d" class="col-6 Bedrooms" ]
						[inmolink_property_result_field field="bathrooms" format="%d" class="col-6 Bathrooms" ]
						[inmolink_property_result_field field="build_size" format="%d m<sup>2</sup>" class="col-6 Built" ]
						[inmolink_property_result_field field="terrace_size" format="%d m<sup>2</sup>" class="col-6 Terrace" ]
					</div>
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
.ro_lst.prop_slider_03 {padding:30px 0px 0px 5px;height:385px !important;}	
.ro_lst.prop_slider_03 .MainImage {height:170px;width:100%;display:block;overflow:hidden;}
.ro_lst.prop_slider_03 .MainImage img {min-height:170px;width:100%;object-fit:cover;}
.ro_lst.prop_slider_03 .icons .col-6 {font-size:11px;}
.ro_lst.prop_slider_03 .icons .col-6:before {display: inline-block;}
.ro_lst.prop_slider_03 ul.lSPager {display:none;}
.ro_lst.prop_slider_03 + .lSAction > .lSNext, .ro_lst.prop_slider_03 + .lSAction > .lSPrev {top: 15px;border-radius: 18px;width: 28px;height: 28px;}
.ro_lst.prop_slider_03 + .lSAction > .lSNext {right: 2%;background-position: -35px -2px;}
.ro_lst.prop_slider_03 + .lSAction > .lSPrev {left: 93%;background-position: -1px -2px;}
@media (max-width:750px) {
	.ro_lst.prop_slider_03 {padding:0px 0px 0px 10px;height:385px !important;}	
	.ro_lst.prop_slider_03 + .lSAction > .lSNext, .ro_lst.prop_slider_03 + .lSAction > .lSPrev, .link-square { display:none; }
}
</style>

<script>
jQuery(document).ready(function($){
	$(".prop_slider_03 .no-pagination").remove();
 	$(".prop_slider_03").lightSlider({
        item: 5,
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