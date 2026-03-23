<?php
class Connection {
	
	// public static function get_location(){
	public static function get_location( $loc_type = '', $parent_cat_id = '' ){
		$settings_option = get_option('inmolink_option_name');
		$base_url = (isset($settings_option['api_base_url'])) ? $settings_option['api_base_url'] : "";

		$filters[] = "limit=1000";
		if( isset($loc_type) && !empty(trim($loc_type)) ){
			$filters[] = "type=".$loc_type;
		}
		if( isset($parent_cat_id) && !empty(trim($parent_cat_id)) ){
			$filters[] = "parent_id=".$parent_cat_id;
		}
		$filters[] = "order=name";

		$inmolink_options = get_option('inmolink_option_name');
        $location_api_version = ( isset($inmolink_options['location_api_version']) ) ? $inmolink_options['location_api_version'] : "v2";

		$fetchLocxation_url =  $base_url.$location_api_version.'/location?'.implode("&", $filters);
		return $fetchLocxation_url;
	}
	public static function get_relevant_locations( $location_id ){
	  	$settings_option = get_option('inmolink_option_name');
		$base_url = (isset($settings_option['api_base_url'])) ? $settings_option['api_base_url'] : "";
		$fetchPropertyType_url =  str_replace("resales6/", "", $base_url).'v1/relevant_location?id='.$location_id;
	  	return $fetchPropertyType_url;
	}
    public static function get_search_location( $term ){
		$settings_option = get_option('inmolink_option_name');
		$base_url = (isset($settings_option['api_base_url'])) ? $settings_option['api_base_url'] : "";
		$fetchPropertyType_url =  str_replace("resales6/", "", $base_url).'v1/search_location?name='.$term;
		return $fetchPropertyType_url;
	}
    public static function get_type(){
		$settings_option = get_option('inmolink_option_name');
		$base_url = (isset($settings_option['api_base_url'])) ? $settings_option['api_base_url'] : "";
		$fetchPropertyType_url =  $base_url.'v1/property_types?limit=1000';
		return $fetchPropertyType_url;
	}
    public static function get_global_types( $langs ){
		$settings_option = get_option('inmolink_option_name');
		$base_url = (isset($settings_option['api_base_url'])) ? $settings_option['api_base_url'] : "";
		$fetchPropertyType_url =  $base_url.'v1/property_types?limit=1000&ln='.$langs;
		return $fetchPropertyType_url;
	}
   	public static function get_feature(){
		$settings_option = get_option('inmolink_option_name');
		$base_url = (isset($settings_option['api_base_url'])) ? $settings_option['api_base_url'] : "";
		$fetchFeature_url =  $base_url.'v1/property_features';
		return $fetchFeature_url;
	}
   	public static function get_global_feature( $langs ){
		$settings_option = get_option('inmolink_option_name');
		$base_url = (isset($settings_option['api_base_url'])) ? $settings_option['api_base_url'] : "";
		$fetchFeature_url =  $base_url.'v1/property_features?ln='.$langs;
		return $fetchFeature_url;
	}
	public static function get_labels( $langs ){
		$settings_option = get_option('inmolink_option_name');
		$base_url = (isset($settings_option['api_base_url'])) ? str_replace("/resales6", "", $settings_option['api_base_url']) : "";

		$langs = get_locale();
		if( get_locale() == 'en_GB' ){
		  $langs = 'en_US';
		}

		$fetchLabels_url =  $base_url.'v1/plugin_labels?lang='.$langs;
		return $fetchLabels_url;
	}
	public static function get_global_labels( $langs ){
		$settings_option = get_option('inmolink_option_name');
		$base_url = (isset($settings_option['api_base_url'])) ? str_replace("/resales6", "", $settings_option['api_base_url']) : "";
		$fetchLabels_url =  $base_url.'v1/plugin_labels?lang='.$langs;
		return $fetchLabels_url;
	}
    static function responseSample(){
    	return array('error' => true, 'messsage' => '', 'data' =>  '');
	}
	public static function get_token(){
		$settings_option = get_option('inmolink_option_name');
		$token = (isset($settings_option['api_access_token'])) ? $settings_option['api_access_token'] : "";
		return $token;
	}
	public static function get_base_url(){
		$settings_option = get_option('inmolink_option_name');
		$base_url = (isset($settings_option['api_base_url'])) ? $settings_option['api_base_url'] : "";
		return $base_url;
	}
	public static function get_search_slug(){
		$settings_option = get_option('inmolink_option_name');
		$page_slug = (isset($settings_option['property_slug'])) ? $settings_option['property_slug'] : "";
		return $page_slug;
	}
	public static function get_list_slug(){
		$settings_option = get_option('inmolink_option_name');
        $list_slug = ( isset($settings_option['detail_slug']) ) ? $settings_option['detail_slug'] : "";
		return $list_slug;
	}
   	public static function executeCurlRequest($url){
		$settings_option = get_option('inmolink_option_name');
		$token = (isset($settings_option['api_access_token'])) ? $settings_option['api_access_token'] : "";
		$curl = curl_init();
		curl_setopt_array($curl, array( 
			CURLOPT_URL => $url,
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => '',
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 0,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => 'GET',
			CURLOPT_HTTPHEADER => array(
				'access_token: '.$token,
				'Cookie: session_id=7100aa026fa481922507e405c88b56500ef6ea05'
          	),
        ));
       	$response = curl_exec($curl);
       	curl_close($curl);
       	return $response;
   	}
    public static function executeCurlproperty($url){
	    $settings_option = get_option('inmolink_option_name');
        $token = (isset($settings_option['api_access_token'])) ? $settings_option['api_access_token'] : "";
		$curl = curl_init();
		curl_setopt_array($curl, array(
			CURLOPT_URL => $url,
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => '',
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 0,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => 'GET',
			CURLOPT_HTTPHEADER => array(
				'access_token: '.$token,
				'Cookie: session_id=7100aa026fa481922507e405c88b56500ef6ea05'
          	),
        ));
		$response = curl_exec($curl);
		curl_close($curl);
		$result = json_decode($response, true);
		$count = $result['count'];
		return $count;
   }

}
?>