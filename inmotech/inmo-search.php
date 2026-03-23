<?php

/**
 *
 */
error_reporting(E_ALL ^ E_DEPRECATED);
require_once(INMO__PLUGIN_DIR.'Connection.php');

class InmoLinkResults {

    function __construct() {
        $settings_option = get_option('inmolink_option_name');

        // $token = Connection::get_token();
        $token = (isset($settings_option['api_access_token'])) ? $settings_option['api_access_token'] : "";

        // $base_url = Connection::get_base_url();
        $base_url = (isset($settings_option['api_base_url'])) ? $settings_option['api_base_url'] : "";

        $this->api_base_url = $base_url;
        $this->api_access_token = $token;
        $this->reset();
    }

    public function reset() {
        $this->requestUrl = '';
        $this->count = 0;
        $this->page = 1;
        $this->i = 0;
        $this->results = array();
    }

    public static function shortlist_fav($atts = array(), $content = NULL) {

        $inmolink_options = get_option('inmolink_option_name');
        $default_ref_param = ( isset($inmolink_options['default_ref_param']) ) ? $inmolink_options['default_ref_param'] : "ref_no";

        require_once("/assets/css/CSSfile.css");
        if(!empty($atts['shortlist'])) {
            if(!isset($_COOKIE['shortlist']) || empty($_COOKIE['shortlist']))
                $args[$default_ref_param] = 'noref';
            else
                $args[$default_ref_param] = $_COOKIE['shortlist'];
            
            return $args;
        }

    }

    public static function fav_back_func($atts = array(), $content = NULL){
        
        global $wpdb;
        $results = new self();
        $inmolink_options = get_option('inmolink_option_name');
        $default_ref_param = ( isset($inmolink_options['default_ref_param']) ) ? $inmolink_options['default_ref_param'] : "ref_no";

        $defaults = array(
            $default_ref_param => get_query_var($default_ref_param)
        );

        $defaults = shortcode_atts($defaults, $_GET);
        $atts = shortcode_atts($defaults, $atts); 
        $results->fetch_properties($atts);
        if($results->count != 1){
            $results->reset();
        }

        add_shortcode('inmolink_shortlist_button',array($results,'shortlist_button'));
        add_shortcode('inmolink_property_detail',array($results,'property_field'));
        $output = '<a href="javascript:history.back();" class="back_btn btn btn-floating btn-small bg_color btn_link p-0"><i class="fa fa-reply-all" ></i></a>'. do_shortcode('[inmolink_shortlist_button class="btn btn-floating btn-small bg_color btn_link p-0"][inmolink_property_detail field="pdf" class="btn btn-floating btn-small bg_color btn_link pdf_btn p-0" ]');

        return $output;

    }

    private function get_locale() {

        $locale = get_locale();
        return $locale;

    }

    public function fetch_properties($atts = array()) {

        static $cache = array();
        if(!isset($atts['locale']))
        $atts['ln'] =  $this->get_locale();
        $url = $this->api_base_url . 'v1/property';
        $url.= '?'.http_build_query($atts);
        
        $this->requestUrl = $url;
       
        $transient_key = 'url_json_'.md5($url); 
        if(isset($cache[$transient_key])) {
            $this->log("curl cached: $url");
            $return = json_decode($cache[$transient_key]);
        } else {
            $this->log("curl start: $url"); 
            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 5,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "GET",
                CURLOPT_HTTPHEADER => array(
                    "access_token: ".$this->api_access_token,
                    "User-Agent: wp-inmolink-property",
                    "Accept: */*",
                    "WP-Inmolink-Token: ".md5("Inmolink" . microtime()),
                    "Referer: ".$_SERVER['SERVER_NAME'],
                    "Cache-Control: no-cache"
                    )
                )
            );
            $responseData = curl_exec($curl);
            $json = json_decode($responseData);

            //if successful then save to cache and set transient
            if(!curl_errno($curl) && json_last_error() == JSON_ERROR_NONE) {
                $this->log($json);
                $cache[$transient_key] = $responseData;
            }
            else {
                $this->log("curl error: ".curl_error($curl));
            }
            
            curl_close($curl);
            $return = $json;
        }

        $this->results = is_array($return->data) ? $return->data : array();
        $this->count = isset($return->count) ? $return->count : 0;
        $this->page = isset($return->page) ? $return->page : 1;
        $this->pages = isset($return->pages) ? $return->pages : 0;

    }

    public function parseGetParams($atts = array(), $post_id = 0) {

        if($post_id == 0)
            $post_id = get_the_id();
        
        if(isset($_GET['il_page']) && is_numeric($_GET['il_page'])) {
            $args['page'] = (int)$_GET['il_page'];
        }

        if(isset($_GET['order'])) {
            $args['order'] = $_GET['order'];
        }

        $inmolink_options = get_option('inmolink_option_name');
        $default_ref_param = ( isset($inmolink_options['default_ref_param']) ) ? $inmolink_options['default_ref_param'] : "ref_no";

        if(isset($_GET[$default_ref_param])) {
            $args[$default_ref_param] = $_GET[$default_ref_param];
        }
        if( isset($atts[$default_ref_param]) && !empty($atts[$default_ref_param]) ){
            $args[$default_ref_param] = $atts[$default_ref_param];
        }

        if( isset($_GET['golf_holes']) && !empty(trim($_GET['golf_holes'])) ){
            $args['golf_holes'] = $_GET['golf_holes'];
        }

        if( isset($_GET['ownfirst']) && !empty($_GET['ownfirst']) ){
            $args['is_own'] = true;
        }

        if( isset($_GET['ownfirst']) && $_GET['ownfirst'] == '1' ){
            $args['order'] = 'is_own';
        } else if( isset($atts['ownfirst']) && $atts['ownfirst'] == '1' ){
            $args['order'] = 'is_own';
        }

        if( isset($_GET['ownonly']) && $_GET['ownonly'] == '1' ){
            $args['is_own'] = true;
        } else if( isset($atts['ownonly']) && $atts['ownonly'] == '1' ){
            $args['is_own'] = true;
        }

        if( isset($_GET['sold']) && $_GET['sold'] == '1' ){
            $args['sold'] = true;
        } else if( isset($atts['sold']) && !empty(trim($atts['sold'])) ){
            $args['sold'] = true;
        }

        if( isset($atts['is_featured']) && $atts['is_featured'] == "1" ){
            $args['is_featured'] = true;
        }

        $perpage = "";
        if( isset($atts['perpage']) ){
            $perpage = $atts['perpage'];
        }
        $args['limit'] = $perpage;
        
        if(!empty($atts['shortlist'])) {

            $inmolink_options = get_option('inmolink_option_name');
            $default_ref_param = ( isset($inmolink_options['default_ref_param']) ) ? $inmolink_options['default_ref_param'] : "ref_no";

            if(!isset($_COOKIE['shortlist']) || empty($_COOKIE['shortlist']))
                $args[$default_ref_param] = 'noref';
            else
                $args[$default_ref_param] = $_COOKIE['shortlist'];
            
            return $args;
        
        }

        //filter by tags
        if( isset($atts['tag']) && !empty(trim($atts['tag'])) ){
            $args['tag'] = $atts['tag'];
        }
        
        /*
        * Filter locations
        */

        $term_ids = array();
        
        // keep backward compatibility with single slug parameter
        if(empty($atts['locations']) && !empty($atts['location']))
            $atts['locations'] = $atts['location'];

        if(!empty($atts['locations'])){
            $term_slugs = explode(',',$atts['locations']);
            $term_ids[] = $atts['locations'];
            foreach($term_slugs as $slug){
                $term = getlocations('', $slug);
                if( isset($term) && count($term) > 0 ) {
                    foreach( $term as $trm ){
                        $term_ids[] = $trm['id'];
                    }
                    // $term_ids[] = $term['id'];
                } else {
                    $term_ids[] = $slug;
                }
            }
        }

        if(empty($term_ids) && isset($_GET['location']))
        {
            $term_ids = $_GET['location'];
            if(!is_array($term_ids)){
                $term_ids = array($term_ids);
            }
        }
        if(empty($term_ids))
        {
            // $term_ids = array_map( function($term){ return $term->term_id; }, wp_get_post_terms($post_id, 'locations') );
        }

        if(!empty($term_ids))
        {
            $remote_ids = array();

            foreach ($term_ids as $term_id) {
                if($remote_id = $term_id) {
                    $remote_ids[] = $remote_id;
                }
                else
                {
                    $child_terms = getlocations( '', $term_id );
                    foreach($child_terms as $child_term_id){
                        $remote_ids[] = $child_term_id['id'];
                    }
                }
            }

            $args['location_id'] = implode(',', $remote_ids);
        }
        
        /**
         * Filter property types
         */

        $term_ids = array();
        
        // keep backward compatibility with single slug parameter
        if(empty($atts['types']) && !empty($atts['type']))
            $atts['types'] = $atts['type'];

        if(!empty($atts['types'])){
            $term_slugs = explode(',',$atts['types']);
            $term_ids[] = $atts['types'];
            foreach($term_slugs as $slug){
                $term = gettypes( $slug );
                if( $term && count($term) > 0 ){
                    foreach($term as $trm){
                        $term_ids[] = $trm['id'];
                    }
                } else {
                    $term_ids[] = $slug;
                }
            }
        }

        if(empty($term_ids) && isset($_GET['type']))
        {
            $term_ids = $_GET['type'];
            if(is_string($term_ids)){
                $term_ids = array($term_ids);
            }
        }
        if(empty($term_ids) && !isset($_GET['type']) && isset($atts['type']))
        {
            $term_ids = $atts['type'];
            if(!is_array($term_ids)){
                $term_ids = array($term_ids);
            }
        }
        if(empty($term_ids))
        {
            // $term_ids = array_map( function($term){ return $term->term_id; }, wp_get_post_terms($post_id, 'types') );
        }

        if(!empty($term_ids))
        {
            $remote_ids = array();
            foreach ($term_ids as $term_id) {
                if($remote_id = $term_id){
                    $remote_ids[] = $remote_id;
                }
                else
                {
                    $child_terms = gettypes( $term_id );
                    if( $child_terms && count($child_terms) > 0 ){
                        foreach($child_terms as $child_term_id) {
                            $remote_ids[] = $child_term_id['id'];
                        }
                    }
                }
            }

            $args['type_id'] = implode(',', $remote_ids);
        }

        /**
         * Filter features
         */

        $term_ids = array();
        
        if(!empty($atts['features'])){
            $term_slugs = explode(',',$atts['features']);
            $term_ids[] = $atts['features'];
            foreach($term_slugs as $slug){
                $term = getfeatures( $slug );
                if( isset($term) && count($term)>0 ){
                    foreach($term as $trmmm){
                        if( is_array($trmmm) ){
                            foreach($trmmm as $trmmmmmm){
                                $term_ids[] = ( isset($trmmmmmm['id']) ) ? $trmmmmmm['id'] : '';
                            }
                        } else {
                            $term_ids[] = ( isset($trmmm['id']) ) ? $trmmm['id'] : '';  
                        }
                    }
                } else {
                    $term_ids[] = $slug;
                }
            }
        }

        if(empty($term_ids) && isset($_GET['features']))
        {
            $term_ids = $_GET['features'];
            if(is_string($term_ids)){
                $term_ids = array($term_ids);
            }
        }
        if(empty($term_ids) && !isset($_GET['features']) && isset($atts['features']))
        {
            $term_ids = $atts['features'];
            if(is_string($term_ids)){
                $term_ids = array($term_ids);
            }
        }
        if(empty($term_ids))
        {
            // $term_ids = array_map( function($term){ return $term->term_id; }, wp_get_post_terms($post_id, 'features') );
        }

        if(!empty($term_ids))
        {
            $remote_ids = array();
            foreach ($term_ids as $term_id) {
                if($remote_id = $term_id) {
                    $remote_ids[] = $remote_id;
                }
                else
                {
                    $child_terms = getfeatures( $term_id );
                    if( isset($child_terms['value_ids']) && count($child_terms['value_ids'])>0 ){
                        foreach($child_terms['value_ids'] as $child_term_id){
                            $remote_ids[] = $child_term_id['id'];
                        }
                    }
                }
            }

            $args['features'] = implode(',', $remote_ids);
        }

        $inmolink_options = get_option('inmolink_option_name');
        $default_ref_param = ( isset($inmolink_options['default_ref_param']) ) ? $inmolink_options['default_ref_param'] : "ref_no";

        if($refs = get_query_var($default_ref_param)){
            //$args[$default_ref_param] = $refs;
        }

        $params = array(
            'listing_type',
            'bedrooms_min',
            'bedrooms_max',
            'bathrooms_min',
            'bathrooms_max',
            'list_price_min',
            'list_price_max',
            'build_size_min',
            'build_size_max',
            'plot_size_min',
            'plot_size_max',
            'terrace_size_min',
            'terrace_size_max',
            'ownonly',
            'status'
        );

        $query_string = $_SERVER['QUERY_STRING'];
        parse_str($query_string, $query_params);

        foreach ($params as $param)
        {
            if(isset($_GET[$param]) && !empty($_GET[$param]))
            {
                $args[$param] = $_GET[$param];
            }
        }

        if( (!isset($args['listing_type']) || empty($args['listing_type'])) && isset($atts['listing_type']) && !empty($atts['listing_type']) ){
            $args['listing_type'] = $atts['listing_type'];
        } 

        /**
         * Filter similar
         */
        
        if(!empty($atts['similar'])){
            
            $inmolink_options = get_option('inmolink_option_name');
            $default_ref_param = ( isset($inmolink_options['default_ref_param']) ) ? $inmolink_options['default_ref_param'] : "ref_no";

            $id=get_query_var($default_ref_param);
            $settings_option = get_option('inmolink_option_name');
            $base_url = (isset($settings_option['api_base_url'])) ? $settings_option['api_base_url'] : "";

            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => $base_url.'v1/property?'.$default_ref_param.'='.$id.'&ln=en_GB', //https://cp.inmolink.xyz/
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'GET',
                CURLOPT_HTTPHEADER => array(
                    "access_token: ".$this->api_access_token)
                )
            );

            $response = curl_exec($curl);
            $json = json_decode($response,true);
            curl_close($curl);

            // $args['location_id'] = $json['data'][0]['location_id']['id'];
            $args['location_id'] = $json['data'][0]['municipality_id']['id'];
            $args['type_id'] = $json['data'][0]['type_id']['id'];
            // $args['ref_no'] = $json['data'][0]['ref_no'];

            if( isset($json['data'][0]['similar_property_ids']) && !empty($json['data'][0]['similar_property_ids']) ){
                $similar_ids = $json['data'][0]['similar_property_ids'];
                if($similar_ids){
                    if( sizeof($similar_ids) == 0 ){
                        $args['id'] = 'noid';
                        return $args;   
                    }
                    else{
                        $args['id'] = implode(',',$similar_ids);
                        return $args;
                    }
                }
            }

        }

        $args = apply_filters('modify_parseGetParams', $args, $atts, $post_id);

        // echo '<pre>';
        // var_dump($args);
        // echo '</pre>';
        return $args;

    }
      
      
    public static function property_shortcode($atts = array(), $content = NULL) {

        $results = new self();

        $inmolink_options = get_option('inmolink_option_name');
        $default_ref_param = ( isset($inmolink_options['default_ref_param']) ) ? $inmolink_options['default_ref_param'] : "ref_no";

        $defaults = array(
            $default_ref_param => get_query_var($default_ref_param)
        );
        $defaults = shortcode_atts($defaults, $_GET);
        $atts = shortcode_atts($defaults, $atts);
        $results->fetch_properties($atts);
        if($results->count != 1){
            $results->reset();
        }

        add_shortcode('inmolink_social_twiter',array($results,'inmolink_social_sharing_twiter'));
        add_shortcode('inmolink_social_facebook',array($results,'inmolink_social_sharing_facebook'));
        add_shortcode('inmolink_social_email',array($results,'inmolink_social_sharing_email'));
        add_shortcode('inmolink_social_whatsapp',array($results,'inmolink_social_sharing_whatsapp'));
        add_shortcode('inmolink_social_pinterest',array($results,'inmolink_social_sharing_pinterest'));
        add_shortcode('property_field',array($results,'property_field'));
        add_shortcode('inmolink_property_detail',array($results,'property_field'));
        add_shortcode('inmolink_shortlist_button',array($results,'shortlist_button'));
        add_shortcode('inmolink_property_detail_slider',array($results,'property_slider'));
        add_shortcode('inmolink_property_detail_gallery',array($results,'property_gallery'));
        add_shortcode('inmolink_property_detail_gallery_newdev',array($results,'newdev_property_gallery'));
        add_shortcode('inmolink_property_detail_agentlogo',array($results,'property_agent_logo'));
        add_shortcode('inmolink_agent',array($results,'agent_details'));
        add_shortcode( 'inmolink_property_detail_map', array($results, 'property_location_map') );
        add_shortcode( 'inmolink_property_detail_features', array($results, 'property_featuressection') );
        add_shortcode('inmolink_social_sharing',array($results,'inmolink_social_sharing_link'));

        if(empty($atts[$default_ref_param]))
            return '';

        $return = '';
        if($pixel_url = $results->get_tracking_pixel_url())
            $return .= '<img src="'.$pixel_url.'" class="inmolink_pixel" />';
            
        $return .= do_shortcode($content);

        return $return;
    }

    public function agent_details($atts = array(), $content = NULL) { 
        
        $property = &$this->results[$this->i];
        if(!isset($property->agent_id) || !isset($property->agent_id->id) || (int)$property->agent_id->id == 0){
            return '';
        }

        $property_agent = new InmolinkAgent($property->agent_id->id);
        return do_shortcode($content);

    }

    public function get_tracking_pixel_url() {

        $property = &$this->results[$this->i];

        $inmolink_options = get_option('inmolink_option_name');
        $default_ref_param = ( isset($inmolink_options['default_ref_param']) ) ? $inmolink_options['default_ref_param'] : "ref_no";

        if(!isset($property) || !isset($property->{$default_ref_param}) ||  !isset($property->id))
            return false;

        $url = $this->api_base_url . 'inmolink/property/'.$property->id.'/'.md5(time()).'/'.$property->{$default_ref_param}.'.gif';
        return $url;

    }

    private function prepare_results_args($atts=array()) {
        
        $inmolink_options = get_option('inmolink_option_name');
        $default_ref_param = ( isset($inmolink_options['default_ref_param']) ) ? $inmolink_options['default_ref_param'] : "ref_no";

        $defaults = array(
            $default_ref_param => '',
            'type' => '',
            'location' => '', 
            'types' => '',
            'locations' => '',
            'features' => '',
            'pagination_class' => '',
            'similar' => ( is_array($atts) && is_int(array_search('similar',$atts)) ) ? '1' : '',
            'listing_type' => '',
            'status' => '',
            'tag' => '',
            'perpage' => 12,
            'shortlist' => ( is_array($atts) && is_int(array_search('shortlist',$atts)) ) ? '1' : '',
            'project_id' => '',
        );

        $args = $this->parseGetParams(shortcode_atts($defaults, $atts));

        // pass-through values will be sent directly as-is to the API
        $apiDefaults = array(
            $default_ref_param => '',
            'bedrooms_min' => '',
            'bedrooms_max' => '',
            'bathrooms_min' => '',
            'bathrooms_max' => '',
            'list_price_min' => '',
            'list_price_max' => '',
            'order' => '',
            'ownfirst' => '',
            'similar' => '',
            'ownonly' => '',
            'listing_type' => '',
            'status' => ''
        ); 

        $apiAtts = shortcode_atts($apiDefaults, $atts);
        $args = array_merge(array_filter($apiAtts),array_filter($args));

        $args = array_filter($args);
        return $args;
        
    }

    public function noresults_shortcode($atts = array(), $content = NULL) {

        $results = new self();
        $args = $results->prepare_results_args($atts);
        
        $results->fetch_properties($args);

        if(count($results->results) == 0){
            return do_shortcode($content);
        }
        
        return '';

    }

    public static function introtext_shortcode($atts = array(), $content = NULL) {

        $content = empty($content) ? "<p>At the moment we can offer you a selection ".
            "of #COUNT# #TYPE#s for sale in #LOCATION#. Although you will find some smaller ".
            "#LOCATION# #TYPE#s for as little as #MINPRICE#, the average price for #TYPE#s ".
            "for sale in or around #LOCATION# is #AVGPRICE#.</p><p>Browse through the #LOCATION# ".
            "#TYPE#s on this page and create a list of favourites to review later in more detail. ".
            "You can send the list to yourself or request more detailed information from one of our ".
            "#LOCATION# Estate agents.</p>" : $content;
        
        $vars = array(
            'TYPE' => '',
            'LOCATION' => '',
            'COUNT' => '',
            'MINPRICE' => '',
            'MAXPRICE' => '',
            'AVGPRICE' => ''
        );
        
        $results = new self();
        $args = $results->prepare_results_args($atts);
        $args['order'] = 'list_price_asc';
        $results->fetch_properties($args);
        if($results->count == 0){
            return '';
        }
        $vars['COUNT'] = $results->count;
        $price = (isset($results->results[0]->list_price)) ? $results->results[0]->list_price : '';
        $vars['MINPRICE'] = number_format((int)$price,0,'',',');
        $vars['AVGPRICE'] = number_format((int)$price*2.5,0,'',',');

        $results = new self();
        $args['order'] = 'list_price_desc';
        $price = (isset($results->results[0]->list_price)) ? $results->results[0]->list_price : '';
        $vars['MAXPRICE'] = number_format((int)$price,0,'',',');

        $locations = get_specific_location( $atts['location'] );
        $lcccc = [];
        foreach($locations as $loc) {
            $lcccc[] = $loc['name'];
        }
        $vars['LOCATION'] = implode(', ', $lcccc);

        $types = gettypes();
        $tp = [];
        foreach($types as $tpp) {
            $tp[] = $tpp['name'];
        }
        $vars['TYPE'] = implode(', ',$tp);

        foreach($vars as $k => $v){
            $content = str_replace('#'.$k.'#',$v,$content);
        }
        
        return $content;

    }

    public static function properties_shortcode($atts = array(), $content = NULL) {
        
        $results = new self();
        $args = $results->prepare_results_args($atts);
        $results->fetch_properties($args);
        add_shortcode('property_field',array($results,'property_field'));
        add_shortcode('inmolink_property_result_field',array($results,'property_field'));
        add_shortcode('property_permalink',array($results,'permalink'));
        add_shortcode('inmolink_property_permalink',array($results,'permalink'));
        add_shortcode('inmolink_shortlist_button',array($results,'shortlist_button'));

        $return = '';
        $permalink_to_redirect = '';
        for ($i=0; $i < count($results->results); $i++) {
            $results->i = $i;
            $return .= do_shortcode($content);
            $inmolink_options = get_option('inmolink_option_name');
            $default_ref_param = ( isset($inmolink_options['default_ref_param']) ) ? $inmolink_options['default_ref_param'] : "ref_no";

            // $return .= $results->results[$i]->{$default_ref_param};
            $ref_no = $results->results[$i]->{$default_ref_param};
            $type_id_name = $results->results[$i]->type_id->name;
            $location_id_name = $results->results[$i]->location_id->name;
            $permalink_to_redirect = permalink_url_only($ref_no, $type_id_name, $location_id_name);
        }

        /*if($results->pages > 1) {
            $return .= '<div class="'.$atts['pagination_class'].'" style="clear:both;">';
            $return .= paginate_links(array(
                'total' => $results->pages,
                'format' => '?il_page=%#%',
                'current' => $results->page,
                'mid_size' => 2
            ));
            $return .= '</div>';
        }*/

        if ( $results->pages > 1 ) {
            // Default args
            $pagination_args = array(
                'total'   => $results->pages,
                'format'  => '?il_page=%#%',
                'current' => $results->page,
                'mid_size'=> 2,
            );

            // ✅ Apply only if TranslatePress is active
            if ( defined( 'TRP_PLUGIN_VERSION' ) ) {
                // Preserve all current GET params except pagination itself
                $query_args = $_GET;
                unset( $query_args['il_page'] );

                $pagination_args['add_args'] = $query_args;
            }

            $return .= '<div class="' . esc_attr( $atts['pagination_class'] ) . '" style="clear:both;">';
            $return .= paginate_links( $pagination_args );
            $return .= '</div>';
        }

        if( !isset($atts['shortlist']) && count($results->results) == 1 && !empty(trim($permalink_to_redirect)) && count($_GET) > 1 ){
            @header("Location: ".$permalink_to_redirect);
            die;
        }

        return $return;

    }

    public function permalink($atts = array(), $content = NULL) {

        $slug = Connection::get_list_slug();
        $property = &$this->results[$this->i];
        $defaults = array(
            'target' => '',
            'class'  => '',
            'rel'    => '',
            'href'   =>$slug,
            'pretty' => '',
        );

        $atts = wp_parse_args( $atts, $defaults );
        $target = $atts['target'];
        $class = $atts['class'];
        $rel = $atts['rel'];
        // $href = get_site_url().'/'.$atts['href'] . '/';
        $detail_page_url = ( !empty(getlabels('property_listing_detail_page_url')) ) ? getlabels('property_listing_detail_page_url') : "en/property";
        if( !function_exists('pll_current_language') ){
            $inmolink_options = get_option('inmolink_option_name');
            $default_language_slug = ( isset($inmolink_options['default_language_slug']) ) ? $inmolink_options['default_language_slug'] : "en";
            $detail_page_url = str_replace($default_language_slug.'/', '', $detail_page_url);
        }
        $href = get_site_url().'/'.$detail_page_url.'/';

        $inmolink_options = get_option('inmolink_option_name');
        $default_ref_param = ( isset($inmolink_options['default_ref_param']) ) ? $inmolink_options['default_ref_param'] : "ref_no";

        if($atts['pretty'] != '') 
            $href .= $property->{$default_ref_param}.'_'.sanitize_title($property->type_id->name . ' ' . $property->location_id->name).'/';      
        else
            $href .= '?'.$default_ref_param.'='.$property->{$default_ref_param}; 

        $link = '<a href="'.$href.'" class="'.$class.'" rel="'.$rel.'" target="'.$target.'">'.do_shortcode($content).'</a>';
        return $link;

    }

    public function property_field($atts = array(), $content = NULL) {

        $slug = Connection::get_list_slug();
        $property = &$this->results[$this->i];
        $l = $this->i;
        global $wpdb;
        
        $langs = explode("_", get_locale())[0];

        $month = ( !empty(getlabels('property_listing_month')) ) ? getlabels('property_listing_month') : "Month";
        $week = ( !empty(getlabels('property_listing_week')) ) ? getlabels('property_listing_week') : "Week";
        $from = ( !empty(getlabels('property_listing_from')) ) ? getlabels('property_listing_from') : "From";
        
        $inmolink_options = get_option('inmolink_option_name');
        $default_ref_param = ( isset($inmolink_options['default_ref_param']) ) ? $inmolink_options['default_ref_param'] : "ref_no";

        $atts = shortcode_atts( array (
            'field'  => $default_ref_param,
            'format'  => '%s',
            'maxlength' => '',
            'class'  => '',
            'class'  => '',
            'from'  => $from.' ',
            'separator' => ' - ',
            'per_month' => ' / '.$month,
            'per_week' => ' / '.$week,
            'thousands' => '',
             'id' =>( ( isset($atts['id']) ) ? $atts['id'] : "" ),
        ), $atts );
     
        $displaydata = '';

        if(isset($property->is_own) && $property->is_own == true) {
            $atts['class'] .= ' own';
        }

        if(isset($property->is_featured) && $property->is_featured == true) {
            $atts['class'] .= ' featured';
        }

        if(isset($property->is_onsale) && $property->is_onsale == true) {
            $atts['class'] .= ' onsale';
        }

        if(isset($property->sold) && $property->sold == true) {
            $atts['class'] .= ' sold';
        }
    
        $field = $atts['field'];

        if($field == 'slider') {
            
            $defaults = array(
                'target' => '',
                'class'  => '',
                'rel'    => '',
                'href'   =>$slug,
                'pretty' => '',
                'id' =>$atts['id'],
            );
            $atts = wp_parse_args( $atts, $defaults );
            $target = $atts['target'];
            $class = $atts['class'];
            $rel = $atts['rel'];
            $id = $atts['id'];
            $href = get_site_url().'/'.$atts['href'] . '/';

            $srccc = ( isset($property->images[0]->src) ) ? $property->images[0]->src : "";
            $nameee = ( isset($property->images[0]->name) ) ? $property->images[0]->name : "";
              
            $href .= $property->{$default_ref_param}.'_'.sanitize_title($property->type_id->name . ' ' . $property->location_id->name).'/';     
            $displaydata .= '<div id="slide_cont_'.$id.'_'.$l.'">';
            //$displaydata .='<a href="'.$href.'" class="'.$class.'" rel="'.$rel.'" target="'.$target.'">';
            $displaydata .= '<div id="slide_cont" class="'.$atts['class'].'" style="margin-top: 0px;" >';
            $displaydata .= '<img src="'.$srccc.'" srcset="'.$srccc.' 1x, '.$srccc.' 2x" sizes="(max-width: 768px) 100vw, 50vw" alt="'.$nameee.'" loading="lazy" class="MainImage" />';
            $displaydata .= '</div>';
            $displaydata .= '<a id="prevv_image" class="results-prev-image"></a>';
            $displaydata .= '<a id="nextt_image" class="results-next-image"></a>';
            $displaydata .= "<input type='hidden' id='img_no' name='test_name' value='0'>";
            //$displaydata .='</a>';
            $displaydata .= '</div>'; 
            ?>
            <script>
            jQuery(document).ready(function(){
                var images = [
                <?php foreach($property->images as $image){ ?>
                "<?php echo $image->src; ?>" ,<?php }?> ]
                //previous
                jQuery("#slide_cont_<?php echo $id.'_'?><?php echo $l ?> a#prevv_image").click(function() {
                    jQuery( '#slide_cont_<?php echo $id.'_'?><?php echo $l ?> img.MainImage' ).fadeOut(1,function() {
                        var prev_val = jQuery( "#slide_cont_<?php echo $id.'_'?><?php echo $l ?> input#img_no" ).val();
                        var prev_val = Number(prev_val)-1;
                        if(prev_val <= -1) {
                            prev_val = images.length - 1;
                        }
                        jQuery( '#slide_cont_<?php echo $id.'_'?><?php echo $l ?> img.MainImage' ).attr( 'src' , images[prev_val] );
                        jQuery( '#slide_cont_<?php echo $id.'_'?><?php echo $l ?> img.MainImage' ).attr( 'srcset' , images[prev_val]+' 1x, '+images[prev_val]+" 2x" );
                        jQuery( "#slide_cont_<?php echo $id.'_'?><?php echo $l ?> input#img_no" ).val(prev_val);
                    });
                    jQuery( '#slide_cont_<?php echo $id.'_'?><?php echo $l ?> img.MainImage' ).fadeIn(0);
                });

                // next image 
                jQuery( "#slide_cont_<?php echo $id.'_'?><?php echo $l ?> a#nextt_image" ).click(function() {
                    jQuery( '#slide_cont_<?php echo $id.'_'?><?php echo $l ?> img.MainImage' ).fadeOut(1,function() {
                        var next_val = jQuery( "#slide_cont_<?php echo $id.'_'?><?php echo $l ?> input#img_no" ).val();
                        var next_val = Number(next_val)+1;
                        if(next_val >= images.length) {
                            next_val = 0;
                        }
                        jQuery( '#slide_cont_<?php echo $id.'_'?><?php echo $l ?> img.MainImage' ).attr( 'src' , images[next_val] );
                        jQuery( '#slide_cont_<?php echo $id.'_'?><?php echo $l ?> img.MainImage' ).attr( 'srcset' , images[next_val]+' 1x, '+images[next_val]+" 2x" );
                        jQuery( "#slide_cont_<?php echo $id.'_'?><?php echo $l ?> input#img_no" ).val(next_val);
                    });
                    jQuery( '#slide_cont_<?php echo $id.'_'?><?php echo $l ?> img.MainImage' ).fadeIn(0);
                });
            });
            </script>
            <?php 
        }

        elseif($field == 'all_images') {
            $all_prop_images = $property->images;
            $displaydata .= '<style>
                .images_only_list {
                    display:flex;
                    flex-wrap:wrap;
                    gap:20px;
                }
                .images_only_list a {
                    width:calc(100% / 4 - 20px);
                }
                .images_only_list img {
                    width:100%;
                    height:200px;
                    object-fit:cover;
                }
                @media (max-width:980px){
                    .images_only_list a {
                        width:calc(100% / 3 - 20px);
                    }
                }
                @media (max-width:570px){
                    .images_only_list a {
                        width:calc(100% / 2 - 20px);
                    }
                }
                </style>
                <div class="images_only_list">';
                foreach ($all_prop_images as $image){
                    $displaydata .= '<a href="'.$image->src.'" title="">
                            <img src="'.$image->src.'" alt="">
                        </a>';
                }
            $displaydata .= '</div>';
            $displaydata .= "<script>
            jQuery('.images_only_list').magnificPopup({
                delegate: 'a',
                type: 'image',
                tLoading: 'Loading image #%curr%...',
                mainClass: 'mfp-img-mobile',
                gallery: {
                    enabled: true,
                    navigateByImgClick: true,
                    preload: [0,1] // Will preload 0 - before current, and 1 after the current image
                },
                image: {
                    tError: '<a href=\"%url%\">The image #%curr%</a> could not be loaded.',
                    titleSrc: function(item) {
                        return item.el.attr('title') + '<small></small>';
                    }
                }
            });
            </script>";
        }

        elseif( $field == 'image' && isset($property->images[0]) ) {
            $displaydata .= '<span id="inmolink-image_'.$l.'" class="MainImage '.$atts['class'].'">';
            $displaydata .= '<img src="'.$property->images[0]->src.'" class="MainImage" alt="'.$property->images[0]->name.'">';
            $displaydata .= '</span>';
        }

        elseif( $field == $default_ref_param && isset($property->{$default_ref_param}) ) {
            $displaydata .= $property->{$default_ref_param};
        }

        elseif($field == 'bedrooms' && isset($property->bedrooms) && isset($atts['class']) && $atts['class'] !='' && $atts['class'] !='px-2 Bedrooms') {
            //if($property->bedrooms != 0){
                $displaydata .='<span class="'.$atts['class'].'">';
                $displaydata .=$property->bedrooms;
                $displaydata .='</span>';
            //}
        }

        elseif($field == 'bathrooms' && isset($property->bathrooms) && isset($atts['class']) && $atts['class'] !='' && $atts['class'] !='px-2 Bedrooms') {
            //if($property->bathrooms != 0){
                $displaydata .='<span class="'.$atts['class'].'">';
                $displaydata .=$property->bathrooms;
                $displaydata .='</span>';
            //}
        }

        elseif( $field == 'calendar' ){
            $from = array();
            $to = array();
            if ( isset($property->date_ranges) ){
                foreach($property->date_ranges->Range as $range){
                    $start = $range->Start;
                    $end = $range->End;
                    $date_start= str_replace('-', ', ', $start);
                    $date_end= str_replace('-', ', ', $end);
                    $from[] = $date_start;
                    $to[] = $date_end;
                    // array_push($from, $date_start);
                    // array_push($to, $date_end);
                }
                $displaydata .= "<input type='hidden' id='date_start' value='".json_encode($from)."'>";
                $displaydata .= "<input type='hidden' id='date_end' value='".json_encode($to)."'>";
                $displaydata .= '<div id="my-property-calendar"></div>';
            }
        }

        elseif($field == 'pdf') {
            $pdflinkk = ( isset($property->pdf) && !empty(trim($property->pdf)) ) ?  $property->pdf : "";
            $displaydata .= '<span id="inmolink-pdf_'.$l.'">';
            $displaydata .= '<a href="'.$pdflinkk.'" target="_blank" class="'.$atts['class'].'">PDF</a>';
            // $displaydata .= '<form action="'.home_url('view-pdf').'" method="post" style="display:inline-block;" target="_blank"><input type="hidden" name="pdf_link" value="'.$pdflinkk.'"><button type="submit" class="btn btn-floating btn-small bg_color btn_link pdf_btn p-0">PDF</button></form>';
            $displaydata .= '</span>';
        }

        elseif( $field == 'pdf_link_only' ) {
            $displaydata .= ( isset($property->pdf) && !empty(trim($property->pdf)) ) ? '<a href="'.$property->pdf.'" target="_blank" class="pdf_link_only"><i class="fa fa-download"></i> PDF</a>' : "";
            $displaydata .= '<style>.pdf_link_only {
                display: inline-block;
                background: #ffffff !important;
                padding: 10px 20px !important;
                color: #6c757d !important;
                border: 1px solid #e5e5e5 !important;
                border-radius: 32px !important;
                font-weight: 300 !important;
            } 
            .pdf_link_only * { 
                font-size:14px; 
                color: #6c757d !important; 
                letter-spacing: 0.1em; 
                font-weight: 300 !important; 
            }</style>';
        }

        elseif( $field == 'floor_plan_pdf' && isset($property->documents) && isset($property->documents[0]) && !empty($property->documents[0]) ) {
            
            $docnum=1;
            foreach( $property->documents as $floor_plan_pdf ){
                $displaydata .= '<span id="inmolink-pdf_'.$l.'" class="document-'.$docnum.'">';
                $displaydata .= '<a href="'.$floor_plan_pdf.'" target="_blank" class="'.$atts['class'].'">Floor Plan PDF</a>';
                $displaydata .= '</span><BR>';

                $docnum++;
            }
            // $floor_plan_pdf = $property->documents[0];
            // $displaydata .= '<span id="inmolink-pdf_'.$l.'">';
            // $displaydata .= '<a href="'.$floor_plan_pdf.'" target="_blank" class="'.$atts['class'].'">Floor Plan PDF</a>';
            // $displaydata .= '</span>';
        }

        elseif( $field == 'listing_agent' ) {

            $author_name = '';
            if( isset($property->listing_agent) && isset($property->listing_agent->name) && !empty($property->listing_agent->name) ){
                $author_name = '<h5 class="pb-0">'.$property->listing_agent->name.'</h5>';
            }

            $author_phone = '';
            if( isset($property->listing_agent) && isset($property->listing_agent->phone) && !empty($property->listing_agent->phone) ){
                $author_phone = '<h6 class="pb-2">'.$property->listing_agent->phone.'</h6>';
            }

            $author_email = '';
            if( isset($property->listing_agent) && isset($property->listing_agent->email) && !empty($property->listing_agent->email) ){
                $author_email = '<h6 class="pb-2">'.$property->listing_agent->email.'</h6>';
            }

            $author_image = '';
            if( isset($property->listing_agent) && isset($property->listing_agent->image) && !empty($property->listing_agent->image) ){
                $author_image = '<img src="'.$property->listing_agent->image.'" alt="" />';
            }

            if( !empty($author_name) ){
                $displaydata .= '<div class="d-flex justify-content-between align-items-center">
                  <div class="box1">
                    '.$author_name.'
                    <h6 class="pb-2">Broker</h6>
                    '.$author_phone.'
                    '.$author_email.'
                    <a href="#prop_form"><i class="fa fa-commenting-o"></i> Message</a>
                  </div>
                  <div class="box2">
                    '.$author_image.'
                  </div>
                </div>';
            } else {
                $displaydata .= '<div style="text-align:right;">
                    <a href="#prop_form"><i class="fa fa-commenting-o"></i> Message</a>
                </div>';
            }

        }

        elseif( $field == 'seo_page_title' && isset($property->seo_info->page_title) ){
            $displaydata .= $property->seo_info->page_title;
        }

        elseif( $field == 'seo_meta_title' && isset($property->seo_info->meta_title) ){
            $displaydata .= $property->seo_info->meta_title;
        }

        elseif( $field == 'seo_meta_keywords' && isset($property->seo_info->meta_keywords) ){
            $displaydata .= $property->seo_info->meta_keywords;
        }

        elseif( $field == 'seo_meta_description' && isset($property->seo_info->meta_description) ){
            $displaydata .= $property->seo_info->meta_description;
        }

        elseif( $field == 'plot_size' && isset($property->plot_size) ){
            $displaydata .= $property->plot_size.' m<sup>2</sup>';
        }

        elseif( $field == 'build_size' && isset($property->build_size) ){
            
            if( isset($atts['class']) AND $atts['class'] !='' AND $atts['class'] !='px-2 Built' ){

                $displaydata .='<span class="'.$atts['class'].'">';
                $displaydata .= $property->build_size.' m<sup>2</sup>';
                $displaydata .='</span>';

            } else {
                $displaydata .= $property->build_size.' m<sup>2</sup>';
            }

        }

        elseif( $field == 'terrace_size' && isset($property->terrace_size) ){

            if( isset($atts['class']) AND $atts['class'] !='' AND $atts['class'] !='px-2 Terrace' ){

                $displaydata .='<span class="'.$atts['class'].'">';
                $displaydata .= $property->terrace_size.' m<sup>2</sup>';
                $displaydata .='</span>';

            } else {
                $displaydata .= $property->terrace_size.' m<sup>2</sup>';
            }
            
        }

        elseif($field == 'virtualtour' ) {
            if(isset($property->virtual_tour_url) && $property->virtual_tour_url != '') {
                $url = (string)$property->virtual_tour_url;
                $matches = array();
                preg_match('~vimeo.com/(\d+)/?~',$url,$matches);
                if(isset($matches[1])){
                    $url = 'https://player.vimeo.com/video/'.$matches[1];
                }
                preg_match('~(?:youtube\.com/watch[\?&]v=|youtu\.be/)([\w\-\_]+)~',$url,$matches);
                if(isset($matches[1])){
                    $url = 'https://www.youtube.com/embed/'.$matches[1];
                }
                $displaydata .= '<span id="inmolink-virtualtour_'.$l.'" class="'.$atts['class'].'">';
                $displaydata .= '<iframe src="'.$url.'" width="100%" height="100%" ></iframe>';
                $displaydata .= '</span>';
            }
        }

        elseif($field == 'video' ) {
            if(isset($property->video_url) && $property->video_url != '') {
                $url = (string)$property->video_url;
                $matches = array();
                preg_match('~vimeo.com/(\d+)/?~',$url,$matches);
                if(isset($matches[1])){
                    $url = 'https://player.vimeo.com/video/'.$matches[1];
                }
                preg_match('~(?:youtube\.com/watch[\?&]v=|youtu\.be/)([\w\-\_]+)~',$url,$matches);
                if(isset($matches[1])){
                    $url = 'https://www.youtube.com/embed/'.$matches[1];
                }
                $displaydata .= '<span id="inmolink-video_'.$l.'" class="'.$atts['class'].'">';
                $displaydata .= '<iframe src="'.$url.'" width="100%" height="100%" ></iframe>';
                $displaydata .= '</span>';
            }
        }
    
        elseif(isset($property->{$field}) && !is_array($property->{$field})) {

            if( $property->listing_type == 'development' ){
                ?><style>
                .resale_hide.development_show, .development_show { display: block !important; }
                .development_hide { display: none !important; }
                </style><?php   
            }

            if( $property->listing_type == 'resale' ){
                ?><style>
                .development_hide.resale_show, .resale_show { display: block !important; }
                .resale_hide { display: none !important; }
                </style><?php   
            }

            $value = $property->{$field};
            if( $field == 'desc' ){
                $value = nl2br($value);
            }
            $style='';
            if($field == 'bedrooms' && $value ==0){
                $style='style="display:none;"';
            }
            $displaydata .= '<span class="'.$atts['class'].'" '.$style.'>';
            $formatted = apply_filters('property_field_value',$value,$field,$atts,$property);
            if($field == 'list_price') 
                $formatted = apply_filters('printed_price_value', $formatted, $value, $atts);
    
             // if {field}_2 is 0, it means field is a starting value
            if((int)$property->{$field} != 0 && isset($property->{$field.'_2'}) && (int)$property->{$field.'_2'}  != 0 ) {
                $displaydata .= $atts['from'];
            }
          
            if($field == 'list_price'){
                $displaydata .= '<span '.($field == 'list_price' ? 'data-price="'.$value.'"' : '' ).' class="Numeric_pricevalues" >';
            }

            if (filter_var($formatted, FILTER_VALIDATE_URL)) { 
                $displaydata .= '<img src="'.$formatted.'" />';
            }
            else {
                $displaydata .= $formatted;
            }

            if($field == 'list_price') {
                $displaydata .= '</span>';
            }
                
            // if {field}_2 is present, append with separator
            if(isset($property->{$field.'_2'}) && (int)$property->{$field.'_2'} > (int)$property->{$field} ) {
                $value = $property->{$field.'_2'};
                $formatted = apply_filters('property_field_value',$value,$field,$atts,$property);
                if($field == 'list_price')
                    $formatted = apply_filters('printed_price_value', $formatted, $value, $atts);

                $displaydata .= $atts['separator'];
                $displaydata .= '<span '.($field == 'list_price' ? 'data-price="'.$value.'"' : '' ).' >';
                $displaydata .= $formatted;
                $displaydata .= '</span>';
            }

            if($field == 'list_price') {
                if($property->listing_type == 'long_rental')
                    $displaydata .= $atts['per_month'];

                if($property->listing_type == 'short_rental')
                    $displaydata .= $atts['per_week'];
            }

            $displaydata .= '</span>';
            
        }
    
        elseif(isset($property->{$field.'_id'}->name)) {
            $displaydata .= '<span class="'.$atts['class'].'">';
            $value = $property->{$field.'_id'}->name;
            $value = apply_filters('property_field_value',$value,$field,$atts,$property);
            $displaydata .= sprintf($atts['format'],$value);
            $displaydata .= '</span>';
        }
       
        return $displaydata;

    }
        
    public function shortlist_button($atts=array(), $content=NULL){
        
        $defaults = array(
            'class' =>  '',
            'add' =>    '&#9734;',
            'remove' => '&#9733;',
        );
        $atts = shortcode_atts($defaults, $atts);
        
        $property = &$this->results[$this->i];
        $class = 'add_shortlist btn btn-floating btn-small bg_color btn_link border-0 p-0 '.$atts['class'];
        $label_add = $atts['add'];
        $label_remove = $atts['remove'];

        $inmolink_options = get_option('inmolink_option_name');
        $default_ref_param = ( isset($inmolink_options['default_ref_param']) ) ? $inmolink_options['default_ref_param'] : "ref_no";
    
        $ref = ( isset($property->{$default_ref_param}) && !empty($property->{$default_ref_param}) ) ? $property->{$default_ref_param} : "";
    
        if(isset($_COOKIE['shortlist']) && in_array($ref,explode(',',$_COOKIE['shortlist'])))
           $label = $label_remove;
        else
            $label = $label_add;
    
        // return "<button class='$class' data-ref='". $ref ."' data-label-add='".$label_add."' data-label-remove='".$label_remove."'>".$label."</button>";
        if( shortcode_exists('inmo_favorite_button') ){
            $c = do_shortcode('[inmo_favorite_button class="'.esc_attr($class).'" refno="'.$ref.'" label_add="'.esc_attr($label_add).'" label_remove="'.esc_attr($label_remove).'" label="'.esc_attr($label).'"]');
            return $c;
        } else {
            return "<button class='$class' data-ref='". $ref ."' data-label-add='".$label_add."' data-label-remove='".$label_remove."'>".$label."</button>";
        }

    }

    public function property_gallery($atts=array(), $content=NULL){
        
        $defaults = array( );
        $atts = shortcode_atts( $defaults, $atts);
        $data = array(
            'property' => $this->results[$this->i],
        );

        $return_data = '';
        $return_data ='<div class="clearfix">';
            $return_data .= '<ul id="image-gallery" class="gallery list-unstyled cS-hidden">';
                foreach($data['property']->images as $image): 
                    $return_data .=' <li data-thumb="'.$image->src.' "> <img src="'.$image->src.'"/></li>';
                endforeach; 
            $return_data .='</ul>';
            $return_data .= '<div class="popup-gallery">';
                foreach ($data['property']->images as $image) :
                    $return_data .= '<a href="'.$image->src.'" title=""> <img src="'.$image->src.'" width="75" height="75"> </a>';
                endforeach; 
            $return_data .= '</div>';
        $return_data .='</div>';

        return $return_data;

    }   

    public function newdev_property_gallery($atts=array(), $content=NULL){
        
        $defaults = array( );
        $atts = shortcode_atts( $defaults, $atts);
        $data = array(
            'property' => $this->results[$this->i],
        );

        $return_data ='<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
        <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>

        <div class="swiper-container" style="overflow:hidden;">
            <div class="swiper-wrapper">';

                foreach($data['property']->images as $image): 

                    $return_data .= '<div class="swiper-slide">
                        <div class="wpcp-single-item">
                            <a class="wcp-light-box" data-buttons="[&quot;close&quot;]" data-wpc_url="'.$image->src.'" href="'.$image->src.'" data-fancybox="wpcp_view">
                                <figure>
                                    <img loading="lazy" decoding="async" class="skip-lazy" src="'.$image->src.'" alt="" width="400" height="284" />
                                </figure>
                            </a>
                        </div>
                    </div>';

                endforeach; 

            $return_data .='</div>

            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>
        </div>

        <script>
        document.addEventListener("DOMContentLoaded", function () {
            var mySwiper = new Swiper(".swiper-container", {
                speed: 400,
                spaceBetween:25,
                loop: true,
                autoplay: {
                    delay: 5000,
                    disableOnInteraction: false
                },
                navigation: {
                    nextEl: ".swiper-button-next",
                    prevEl: ".swiper-button-prev"
                },
                effect: "slide",
                slidesPerView: 2,
                centeredSlides: true,
                grabCursor: true
            });
        });
        </script>
        <style>
        .swiper-button-next,
        .swiper-button-prev {
            color: white !important;
            font-size: 20px !important;
        }
        .swiper-button-next::after,
        .swiper-button-prev::after {
            font-size: 20px !important;
        }
        .swiper-button-next,
        .swiper-button-prev {
            background: rgba(0,0,0, 0.2);
            padding: 10px;
            border-radius: 5%;
        }
        </style>';

        return $return_data;

    } 

    function property_agent_logo( $atts=array() ) {
        $defaults = array(
            'class' =>  '',
            'default' => '',
            'class_no_logo' => 'no_logo'
        );
        $atts = shortcode_atts($defaults, $atts);
        $property = $this->results[$this->i];
        $class = $atts["class"];
        if(!isset($property) || !isset($property->agent_id->logo) || empty($property->agent_id->logo) ){
            $class .= " ".$atts["class_no_logo"];
            $img = !empty($atts["default"]) ? '<img src="' . (string)$atts["default"] . '" />' : '';
        } else {
            $img = '<img src="' . (string)$property->agent_id->logo . '" />';
        }
        return '<div class="' . $class . '">'.$img.'</div>';
    }

    function property_location_map( $atts=array(), $content=NULL ) {
        $data = array(
            'property' => $this->results[$this->i],
        );
        ob_start();
        inmolink_get_template('property-map.php', $data);
        $return_data = ob_get_clean();
        return $return_data;
    } 

    function inmolink_social_sharing_link($atts=array(), $content=NULL){
        $data =$this->results[$this->i];
        $URL= '';
        $variable='';
        // $main=( isset($wp->request) ) ? home_url($wp->request) : "";
        $main = site_url();
        $URL = $main."$_SERVER[REQUEST_URI]";
        $Title =$data->name;
        $twitterURL = 'https://twitter.com/intent/tweet?text='.$URL;
        $facebookURL = 'https://www.facebook.com/sharer/sharer.php?u='.$URL.'&t='.$Title;
        // $facebookURL = 'https://www.facebook.com/sharer/sharer.php?u='.$URL.'&t='.$Title.'&img='.$imggg;
        $whatsappURL='https://api.whatsapp.com/send?text='.$URL;
        $variable .= '<div class="resale-social">';
            $variable .= '<a class="resale-facebook" href="'.$facebookURL.'" target="_blank">`Facebook</a>';    
            $variable .= '<a class="resale-twitter" href="'. $twitterURL .'" target="_blank">Twitter</a>';
            $variable .= '<a class="resale-email" href="mailto:?Subject='.$Title.'&amp;Body='.$URL.'">Email</a>';
            $variable .= '<a class="resale-whatsapp" href="'.$whatsappURL.'" data-pin-custom="true" target="_blank">Whatsapp</a>';
        $variable .= '</div>';
        return $variable;
    }

    function inmolink_social_sharing_twiter(){
        $data =$this->results[$this->i];
        $URL= '';
        $variable='';
        // $main=( isset($wp->request) ) ? home_url($wp->request) : "";
        $main = site_url();
        $URL = $main."$_SERVER[REQUEST_URI]";
        $Title =$data->name;
        $twitterURL = 'https://www.twitter.com/share?text='.$URL;
        $variable .= '<div class="resale-social">';
            $variable .= '<a class="resale-twitter" href="'. $twitterURL .'" target="_blank">Twitter</a>';
        $variable .= '</div>';
        return $variable;
    }

    function inmolink_social_sharing_facebook(){
        $data =$this->results[$this->i];
        $URL= '';
        $variable='';
        // $main=( isset($wp->request) ) ? home_url($wp->request) : "";
        $main = site_url();
        $URL = $main."$_SERVER[REQUEST_URI]";
        $Title =$data->name;
        $facebookURL = 'https://www.facebook.com/sharer/sharer.php?u='.$URL.'&t='.$Title;
        $variable .= '<div class="resale-social">';
            $variable .= '<a class="resale-facebook" href="'.$facebookURL.'" target="_blank">Facebook</a>';
        $variable .= '</div>';
        return $variable;
    }

    function inmolink_social_sharing_email(){
        $data =$this->results[$this->i];
        $URL= '';
        $variable='';
        // $main=( isset($wp->request) ) ? home_url($wp->request) : "";
        $main = site_url();
        $URL = $main."$_SERVER[REQUEST_URI]";
        $Title =$data->name;
        $variable .= '<div class="resale-social">';
            $variable .= '<a class="resale-email" href="mailto:?Subject='.$Title.'&amp;Body='.$URL.'">Email</a>';
        $variable .= '</div>';
        return $variable;
    }

    function inmolink_social_sharing_whatsapp(){
        $data =$this->results[$this->i];
        $URL= '';
        $variable='';
        // $main=( isset($wp->request) ) ? home_url($wp->request) : "";
        $main = site_url();
        $URL = $main."$_SERVER[REQUEST_URI]";
        $Title =$data->name;
        $whatsappURL='https://api.whatsapp.com/send?text='.$URL;
        $variable .= '<div class="resale-social">';
            $variable .= '<a class="resale-whatsapp" href="'.$whatsappURL.'" data-pin-custom="true" target="_blank">Whatsapp</a>';
        $variable .= '</div>';
        return $variable;
    }

    function inmolink_social_sharing_pinterest(){
        $data =$this->results[$this->i];
        $URL= '';
        $variable='';
        // $main=( isset($wp->request) ) ? home_url($wp->request) : "";
        $main = site_url();
        $URL = $main."$_SERVER[REQUEST_URI]";
        $Title =$data->name;

        $images = ( !empty($data->images) ) ? $data->images : "";
        $imageUrl = ( isset($images[0]) && !empty($images[0]->src) ) ? $images[0]->src : "";

        $pinterestURL = 'https://pinterest.com/pin/create/button/?url=' . $URL . '&media=' . $imageUrl . '&description=' . $Title;

        $variable .= '<div class="resale-social">';
            $variable .= '<a class="resale-pinterest" href="'.$pinterestURL.'" target="_blank">Pinterest</a>';
        $variable .= '</div>';

        return $variable;
    }

    public function property_slider($atts=array(), $content=NULL) {
        $defaults = array( );
        $atts = shortcode_atts( $defaults, $atts);
        $data = array(
            'property' => $this->results[$this->i],
        );
        $template = 'property-detail-slider.php';
        ob_start();
        inmolink_get_template($template, $data);
        $return_data = ob_get_clean();
        return $return_data;
    }
    
    function property_featuressection( $atts=array(), $content=NULL ) {
        $data = array(
            'property' => $this->results[$this->i],
        );
        ob_start();
        inmolink_get_template('property-feature.php', $data);
        $return_data = ob_get_clean();
        return $return_data;
    }

    public function pagination($atts) {
        $atts = array(
            'total' => $as->pages,
            'current' => $as->page,
            'show_all' => false,
            'mid_size' => $mid,
            'show' => 2
        );
        return paginate_links($args);
    }

    private function log($message) {
        if(is_super_admin() && !wp_doing_ajax()) {
            echo "";
        }
    }
}

add_filter('property_field_value', function($value,$field,$atts) {
    if(!isset($atts['format']))
        return $value;

    // Handle objects/arrays before formatting
    if (is_object($value) || is_array($value)) {
        // Example: convert object to JSON or extract a property
        if (isset($value->name)) {
            $value = $value->name; // adjust depending on what property you need
        } else {
            $value = json_encode($value); // fallback
        }
    }
        
    return sprintf($atts['format'],$value);
},15,3);

add_filter('property_field_value', function($value,$field,$atts) {
    
    if(is_numeric($value) && isset($atts['thousands']) && !empty($atts['thousands'])) {
        $value = number_format($value, 0, '',$atts['thousands']);
    }
    return $value;

},10,3);

add_filter('property_field_value', function($value,$field,$atts) {

    if(isset($atts['maxlength']) && intval($atts['maxlength']) > 0 ) {
        $value = mb_substr($value,0,(int)$atts['maxlength']);
    }
    return $value;

},10,3);

// Gravity
add_filter( 'property_field_value_refs', 'resalesonline_gform_refs_field' );
function resalesonline_gform_refs_field( $value ) {
  
    if(!isset($_COOKIE['shortlist']))
        return '';
    if(is_array($_COOKIE['shortlist']))
        return implode(',',$_COOKIE['shortlist']);
    else
        return $_COOKIE['shortlist']; 
}

add_filter( 'gform_field_value_refs', 'gform_refs_field' );
function gform_refs_field( $value ) {
    
    if(!isset($_COOKIE['shortlist']) && isset($refs))
        return $refs;

    if(isset($_COOKIE['shortlist']) && is_array($_COOKIE['shortlist']))
        return implode(',',$_COOKIE['shortlist']);
    else
        return (isset($_COOKIE['shortlist'])) ? $_COOKIE['shortlist'] : "";
}

add_filter( 'gform_field_value_singlerefs', 'gform_singlerefs_field' );
function gform_singlerefs_field( $value ) {
    $inmolink_options = get_option('inmolink_option_name');
    $default_ref_param = ( isset($inmolink_options['default_ref_param']) ) ? $inmolink_options['default_ref_param'] : "ref_no";

    $refs = get_query_var($default_ref_param);
    return $refs;
}

function permalink_url_only($ref_no, $type_id_name, $location_id_name) {

    $slug = Connection::get_list_slug();
    $defaults = array(
        'target' => '',
        'class'  => '',
        'rel'    => '',
        'href'   =>$slug,
        'pretty' => '',
    );

    $atts = array();
    $atts = wp_parse_args( $atts, $defaults );
    $target = $atts['target'];
    $class = $atts['class'];
    $rel = $atts['rel'];

    $detail_page_url = ( !empty(getlabels('property_listing_detail_page_url')) ) ? getlabels('property_listing_detail_page_url') : "en/property";
    if( !function_exists('pll_current_language') ){
        $inmolink_options = get_option('inmolink_option_name');
        $default_language_slug = ( isset($inmolink_options['default_language_slug']) ) ? $inmolink_options['default_language_slug'] : "en";
        $detail_page_url = str_replace($default_language_slug.'/', '', $detail_page_url);
    }

    // $href = get_site_url().'/'.$atts['href'] . '/';
    $href = get_site_url().'/'.$detail_page_url.'/';

    $inmolink_options = get_option('inmolink_option_name');
    $default_ref_param = ( isset($inmolink_options['default_ref_param']) ) ? $inmolink_options['default_ref_param'] : "ref_no";

    if($atts['pretty'] != '') {
        $href .= $ref_no.'_'.sanitize_title($type_id_name . ' ' . $location_id_name).'/';      
    } else {
        $href .= '?'.$default_ref_param.'='.$ref_no;
    }

    $link = $href;
    return $link;

}
?>