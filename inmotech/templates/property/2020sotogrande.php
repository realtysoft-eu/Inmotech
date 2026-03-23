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
} else{ 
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
	[inmolink_property_results pagination_class="pagination clearfix d-block w-100 text-center" perpage='. $qty .' '. $filter .']
	<div class="col-sm-12 col-md-4 col-lg-3 mb-5 sotogrande">
		<div class="card-wrapper">
			<div class="card-rotating effect__click">
				<div class="col-sm-12 z-depth-1 face front">						
					<div class="row d-block position-relative">
						[inmolink_shortlist_button class="position-absolute"]
						[inmolink_property_result_field field="slider" pretty=1 class="MainImage"]
					</div>
					<div class="row p-1 bg_color"></div>
					[inmolink_property_permalink href="'. $detail_page_url .'" pretty=1 class="ro_title d-block text-center col-sm-12 py-2"]<b>[inmolink_property_result_field field="location"] [inmolink_property_result_field field="type"]</b>[/inmolink_property_permalink]
					<div class="d-block h5 text-right col-sm-12 py-2">
						<a class="rotate-btn float-left"><i class="fa fa-undo color"></i></a>
						[inmolink_property_result_field field="list_price" format="€%s" thousands=","]
					</div>
					<div class="row  px-0 py-2 icons bg_color btn_link">
						[inmolink_property_result_field field="bedrooms" format="%d" class="Bedrooms col p-0"]
						[inmolink_property_result_field field="bathrooms" format="%d" class="Bathrooms col p-0"]
						[inmolink_property_result_field field="build_size" format="%d m<sup>2</sup>" class="Built col p-0"]
					</div>
				</div>
				<div class="col-sm-12 z-depth-1 face back">
					<div class="row">
						[inmolink_property_result_field field="desc" maxlength="220" format="%s ..." class="p-3 text-center Description" ]
						<a class="rotate-btn mx-auto"><i class="fa fa-undo color"></i></a>
						[inmolink_property_permalink href="'. $detail_page_url .'" pretty=1 class="btn btn_primary mx-auto d-block w-100 bg_color btn_link py-3"]'. $rm_btn .'[/inmolink_property_permalink]
					</div>
				</div>
			</div>
		</div>
	</div>
	[/inmolink_property_results]
</div>');
?>

<style>
.ro_lst .sotogrande .card-wrapper {min-height: 350px;}
.ro_lst .sotogrande .add_shortlist {font-size:20px;left:0;}
.ro_lst .sotogrande #slide_cont.MainImage {height:160px;width:100%;display:block;overflow:hidden;}
.ro_lst .sotogrande #slide_cont.MainImage img {min-height:160px;width:100%;object-fit:cover;}
.ro_lst .sotogrande .ro_title {height: 50px;  margin-top: 10px; border-bottom: 2px solid #ddd; color:#000; overflow: hidden;text-decoration:none;}
.ro_lst .sotogrande .card-wrapper .fa-undo { margin-top: 0px;}
.ro_lst .sotogrande .Description {min-height:253px;}
.ro_lst .sotogrande .icons .col {font-size:11px;}
.ro_lst .sotogrande .icons .col:before {display: block;margin:0 auto;}
</style>
<script>
jQuery(document).ready(function($){
	$('.rotate-btn').click(function(){
		$(this).closest(".card-rotating").toggleClass("flipped");
	});
});
</script>