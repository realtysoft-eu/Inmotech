<?php
/**
 * Property Google Map template.
 */
 
require_once(INMO__PLUGIN_DIR.'Connection.php');
$get_googleAPI_option = get_option('inmolink_option_name');
$get_google_api_key = $get_googleAPI_option['google_api_key'];
// echo '<pre>';
// print_r($property);
?>

<?php /*<script src="https://maps.googleapis.com/maps/api/js?key=<?php echo $get_google_api_key; ?>"></script>
<iframe width="100%" height="480" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" src="https://maps.google.it/maps?q=<?php echo $property->location_id->name . ' '. $property->province_id->name; ?>&output=embed"></iframe>*/ ?>

<script src="https://maps.googleapis.com/maps/api/js?key=<?php echo $get_google_api_key; ?>"></script>
<?php 
//for latitude and longitude
if( ( isset($property->latitude) && !empty($property->latitude) && $property->latitude != '0.0' ) && 
	( isset($property->longitude) && !empty($property->longitude) && $property->longitude != '0.0' ) ){

	$propname = $property->name;
	$latitude = $property->latitude;
	$longitude = $property->longitude;
	$zipcode = $property->zipcode;

	?><iframe width="100%" height="480" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" src="https://maps.google.it/maps?q=<?php echo $property->latitude.','.$property->longitude; ?>&output=embed"></iframe><?php
	
}

//for zip code 
else if( isset($property->zipcode) && !empty($property->zipcode) ){
	?><iframe width="100%" height="480" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" src="https://maps.google.it/maps?q=<?php echo $property->zipcode.' '.$property->location_id->name . ' '. $property->province_id->name; ?>&output=embed"></iframe><?php
}

//for location / province name
else {
	?><iframe width="100%" height="480" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" src="https://maps.google.it/maps?q=<?php echo $property->location_id->name . ' '. $property->province_id->name; ?>&output=embed"></iframe><?php
}
?>