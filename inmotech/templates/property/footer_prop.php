<?php
include plugin_dir_path( __FILE__ ). '../no_property_message.php';
global $wpdb;

$langs = explode("_", get_locale())[0];

$class=""; 

$lang_slug = explode("_", get_locale())[0];
$qty = ( !empty(getlabels('property_footer_qty')) ) ? getlabels('property_footer_qty') : "12";
$bottom_filter = ( !empty(getlabels('property_footer_bottom_filter')) ) ? getlabels('property_footer_bottom_filter') : "";
$detail_page_url = ( !empty(getlabels('property_footer_details_url')) ) ? getlabels('property_footer_details_url') : "";

echo do_shortcode('<div class="row ro_footer_lst ml-0">
	[inmolink_property_results pagination_class="pagination clearfix"  perpage='. $qty .'  order="'. $bottom_filter .']
	[inmolink_property_permalink href="'. $detail_page_url .'" pretty=1 class="row col-sm-12 text-white py-1 color"]
	[inmolink_property_result_field field="location"]
	[inmolink_property_result_field field="type"]
	[inmolink_property_result_field field="list_price" format="€%s" thousands=","]
	[/inmolink_property_permalink]
	[/inmolink_property_results]
</div>');
?>

<style>
.ro_footer_lst 	.pagination {display:none;}
.ro_footer_lst a {text-decoration:none;}
</style>