<?php
$langs = explode("_", get_locale())[0];

$inmolink_options = get_option('inmolink_option_name');
$default_ref_param = ( isset($inmolink_options['default_ref_param']) ) ? $inmolink_options['default_ref_param'] : "ref_no";

$refs = get_query_var($default_ref_param);
$results = new InmoLinkResults();
$results->fetch_properties(array($default_ref_param=>$refs));

if( $results->count == 0 && isset($_GET[$default_ref_param]) ){
	
	global $wpdb;

	$langSlug = explode("_", get_locale())[0];

	$not_found_message = ( !empty(getlabels('not_found_message')) ) ? getlabels('not_found_message') : "Not found";
	$not_found_url = ( !empty(getlabels('no_property_url')) ) ? getlabels('no_property_url') : "";

	echo '<div class="notFound"><p class="p1">'.$not_found_message.'</p></div>';

}
?>