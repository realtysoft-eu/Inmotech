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
	$id = ( isset($atts['id']) && !empty($atts['id']) ) ? $atts['id'] : "";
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

if($lang_slug == 'en'){
	$Price = 'Price';
	$Reference = 'Reference';
	$Bedrooms = 'Bedrooms';
	$Bathrooms = 'Bathrooms';
	$Built = 'Built Area';
	$Terrace = 'Terrace';
	$Plot = 'Plot';
}
else if($lang_slug == 'es'){
	$Price = 'Precio';
	$Reference = 'Referencia';
	$Bedrooms = 'Dormitorios';
	$Bathrooms = 'Baños';
	$Built = 'Construido';
	$Terrace = 'Terraza';
	$Plot = 'Parcela';
}
else if($lang_slug == 'fr'){
	$Price = 'Prix';
	$Reference = 'Référence';
	$Bedrooms = 'Chambres';
	$Bathrooms = 'Salles de bain';
	$Built = 'Construit';
	$Terrace = 'Terrasse';
	$Plot = 'Terrain';
}
else if($lang_slug == 'de'){
	$Price = 'Preis';
	$Reference = 'Referenz';
	$Bedrooms = 'Schlafzimmer';
	$Bathrooms = 'Badezimmer';
	$Built = 'Gebaut';
	$Terrace = 'Terrasse';
	$Plot = 'Grundstück';
}
else if($lang_slug == 'nl'){
	$Price = 'Prijs';
	$Reference = 'Referentie';
	$Bedrooms = 'Slaapkamers';
	$Bathrooms = 'Badkamers';
	$Built = 'Gebouwd';
	$Terrace = 'Terras';
	$Plot = 'Stuk Grond';
}
else if($lang_slug == 'sv'){
	$Price = 'Pris';
	$Reference = 'Referens';
	$Bedrooms = 'Sovrum';
	$Bathrooms = 'Badrum';
	$Built = 'Byggd';
	$Terrace = 'Terrass';
	$Plot = 'Tomtstorlek';
}
else if($lang_slug == 'nn'){
	$Price = 'Pris';
	$Reference = 'Referanse';
	$Bedrooms = 'Baderom';
	$Bathrooms = 'Soverom';
	$Built = 'Bygget';
	$Terrace = 'Terrasse';
	$Plot = 'Tomt';
}
else if($lang_slug == 'pl'){
	$Price = 'Cena';
	$Reference = 'Referencja';
	$Bedrooms = 'Sypialnie';
	$Bathrooms = 'Łazienki';
	$Built = 'Zbudowany Rozmiar';
	$Terrace = 'Taras';
	$Plot = 'Wielkość Działki';
}
else if($lang_slug == 'ru'){
	$Price = 'Цена';
	$Reference = 'Ссылка';
	$Bedrooms = 'Спальни';
	$Bathrooms = 'Ванные';
	$Built = 'Построен';
	$Terrace = 'Терраса';
	$Plot = 'Размер участка';
}
else if($lang_slug == 'fi'){
	$Price = 'Hinta';
	$Reference = 'Referenssi';
	$Bedrooms = 'Makuuhuoneita';
	$Bathrooms = 'Kylpyhuoneet';
	$Built = 'Rakennettu Koko';
	$Terrace = 'Terassi';
	$Plot = 'Tonttikoko';
}
else if($lang_slug == 'da'){
	$Price = 'Pris';
	$Reference = 'Reference';
	$Bedrooms = 'Soveværelser';
	$Bathrooms = 'Badeværelser';
	$Built = 'Bygget Størrelse';
	$Terrace = 'Terrasse';
	$Plot = 'Plottet Størrelse';
}

echo do_shortcode('<div class="row ro_lst">
	[inmolink_property_results pagination_class="pagination clearfix" perpage='. $qty .' '. $filter .' class="row"]
	<div class="card mb-4 rounded-0">
	<div class="row no-gutters">
		<div class="col-lg-6 lak_img">
		[inmolink_property_result_field field="slider" pretty=1 class="MainImage"]
		[inmolink_shortlist_button class="position-absolute"]
		</div>
		<div class="col-lg-6">
		<div class="card-body">
			<h5 class="card-title lak_title btn_link bg_color btn btn-sm d-block d-lg-inline-block">[inmolink_property_result_field field="location"] [inmolink_property_result_field field="type"]</h5>
			<div class="row lak_highlights py-2 card-text">
			<div class="col-sm-6">
				<div class="row no-gutters py-1">
				<div class="col-5">'.$Price.':</div>
				<div class="col-7 text-right">[inmolink_property_result_field field="list_price" format="€%s" thousands=","]</div>
				</div>
				<div class="row no-gutters py-1">
				<div class="col-5">'.$Reference.':</div>
				<div class="col-7 text-right">[inmolink_property_result_field field="unique_ref"]</div>
				</div>
				<div class="row no-gutters py-1">
				<div class="col-5">'.$Bedrooms.':</div>
				<div class="col-7 text-right">[inmolink_property_result_field field="bedrooms" format="%d"]</div>
				</div>
				<div class="row no-gutters py-1">
				<div class="col-5">'.$Bathrooms.':</div>
				<div class="col-7 text-right">[inmolink_property_result_field field="bathrooms" format="%d"]</div>
				</div>
			</div>
			<div class="col-sm-6 d-none d-sm-block">
				<div class="row no-gutters py-1">
				<div class="col-5">'.$Built.':</div>
				<div class="col-7 text-right">[inmolink_property_result_field field="build_size" format="%d m<sup>2</sup>"]</div>
				</div>
				<div class="row no-gutters py-1">
				<div class="col-5">'.$Terrace.':</div>
				<div class="col-7 text-right">[inmolink_property_result_field field="terrace_size" format="%d m<sup>2</sup>"]</div>
				</div>
				<div class="row no-gutters py-1">
				<div class="col-5">'.$Plot.':</div>
				<div class="col-7 text-right">[inmolink_property_result_field field="plot_size" format="%d m<sup>2</sup>"]</div>
				</div>
			</div>
			</div>
			<p class="card-text lak_desc py-2 py-md-4">[inmolink_property_result_field field="desc" maxlength="220" format="%s ..."]</p>
			<div class="col-12 px-0 text-center text-lg-left mt-4 mt-lg-0">[inmolink_property_permalink href="'. $detail_page_url .'" pretty=1 class="btn lak_btn color py-2 m-0 border"]'.$rm_btn.'[/inmolink_property_permalink]</div>
		</div>
		</div>
	</div>
	</div>
	[/inmolink_property_results]
</div>');
?>

<style>
.add_shortlist.btn {font-size:20px;}
#slide_cont.MainImage, img.MainImage {width:100%;object-fit:cover;height: 420px;}
.add_shortlist.btn {top:0px;}
</style>