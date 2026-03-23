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
	if (in_array("similar", $filter_array)) {
		$class="own-similar";
	}
} else{ 
	$class="";
}

echo do_shortcode('<div class="row no-gutters ro_lst prop_slider_01">
	[inmolink_property_results pagination_class="no-pagination" order="'. $prop_order .'" '. $filter .']
	<li class="position-relative">
    <div class="w-100 px-0 position-relative">
        [inmolink_property_permalink  href="'. $detail_page_url .'" pretty=1 class="w-100"][inmolink_property_result_field field="image"][/inmolink_property_permalink]
        <div class="row mx-auto col-sm-12 p-3 rgba-black-strong text-white slider-overlay position-absolute z-index">
        <div class="ro_title mb-0 d-block w-100 h3 text-left">[inmolink_property_result_field field="location"] [inmolink_property_result_field field="type"] -  [inmolink_property_result_field field="list_price" format="€%s" thousands=","]</div>
        <div class="col-sm-10 mt-2 p-0">
        <div class="row icons_wh pl-2">
				<span  class="p-0 px-2 Bedrooms">[inmolink_property_result_field field="bedrooms" format="%d"]</span>
				<span  class="p-0 px-2 Bathrooms">[inmolink_property_result_field field="bathrooms" format="%d"]</span>
				<span  class="p-0 px-2 Built">[inmolink_property_result_field field="build_size" format="%d m<sup>2</sup>"]</span>
				<span  class="p-0 px-2 Terrace">[inmolink_property_result_field field="terrace_size" format="%d m<sup>2</sup>"]</span>
        </div>
        </div>
        <div class="col-sm-2 h3 text-right">
        [inmolink_property_permalink  href="'. $detail_page_url .'" pretty=1 class="btn-more btn btn-sm bg_color btn_link waves-effect waves-light ml-0 slider-btn"] &raquo; [/inmolink_property_permalink]
        </div>
        </div>
    </div>
	</li>
	[/inmolink_property_results]
</div>');
?>

<style>
.ro_lst.prop_slider_01	#property_results_1 {width:100%;}
.ro_lst.prop_slider_01 .MainImage {height:500px;width:100%;display:block;overflow:hidden;}
.ro_lst.prop_slider_01 .MainImage img {height:500px;width:100%;object-fit:cover;}
.ro_lst.prop_slider_01 .icons_wh span {font-size:11px;}
.ro_lst.prop_slider_01 .icons_wh span:before {display: inline-block;}
.ro_lst.prop_slider_01 .icons_wh span span:before {display:none;}
.ro_lst.prop_slider_01 .lSAction>a {top: 42%;background-color: #000;border-radius:0px;right:20px;}
.ro_lst.prop_slider_01 .lSAction>.lSPrev {left: 20px;right: 55px;}
.ro_lst.prop_slider_01 ul.lSPager {display:none;}
.slider-overlay {bottom:0px;}
.slider-btn {font-size: 40px !important; text-decoration: none !important;  padding: 0px !important; height: 20px; line-height: 10px;}
@media (max-width:650px) {
	.ro_lst.prop_slider_01 .MainImage,
	.ro_lst.prop_slider_01 .MainImage img {min-height:300px;margin-bottom:-5px;}
	.ro_lst.prop_slider_01 .ro_title,
	.ro_lst.prop_slider_01 .price {font-size:17px !important;text-align: center !important;display: block;}
	.ro_lst.prop_slider_01 .slider-overlay {position:relative !important;}
	.ro_lst .icons .Bathrooms:before, .ro_lst .icons_wh .Bathrooms:before { background-position: -46px 0;}
	.ro_lst .icons .Built:before, .ro_lst .icons_wh .Built:before { background-position: -87px 0;}
	.ro_lst .icons .Terrace:before, .ro_lst .icons_wh .Terrace:before {background-position: -130px 0;}
}
</style>
<script>
jQuery(document).ready(function($){
	$(".prop_slider_01 .no-pagination").remove();
	$(".prop_slider_01").lightSlider({
        item: 1,
        autoWidth: false,
        slideMove: 1,
        speed: 400,
        auto: true,
        loop: true,
        pause: 10000,
	 	pager: false
	});
});
</script>