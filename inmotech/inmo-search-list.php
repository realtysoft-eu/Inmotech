<?php
require_once(dirname(__FILE__).'/Connection.php');
class InmoLinkSearch {
    
    static public function form_shortcode($atts = array(), $content = NULL) {
        $search_slug = Connection::get_search_slug();
        $slug=  $search_slug;
        $form = new self();
        $defaults = array (
            'class' => '',
            'action' => '',
            'method' => 'get',
            'addurlparams' => '',
        );
        $atts = shortcode_atts($defaults,$atts);
        add_shortcode("inmolink_property_search_field", array($form, 'field'));
        add_shortcode("inmolink_featurecheckboxes", array($form, 'inmolink_feature_checkboxes_field'));
        add_shortcode( 'inmolink_multilevel_location',array($form,'shortcode'));
        // $class = str_replace('-',' ',$atts['class']);
        $return = '<form id="details" class="'.$atts['class'].'" action="'.$atts['action'].'" method="'.$atts['method'].'">';

            $fields = do_shortcode($content);
            if( $atts['addurlparams'] != '' ) {
                foreach($_REQUEST as $k => $v) {
                    if(strpos($fields, 'name="'.$k))
                        continue;

                    if(!is_array($v)) {
                        $return .= '<input type="hidden" name="'.$k.'" value="'.$v.'" />';
                    } else {
                        foreach($v as $v2) {
                            $return .= '<input type="hidden" name="'.$k.'[]" value="'.$v2.'" />';
                        }
                    }
                }
            }
            $return .= $fields;

        $return .= '</form>';

        return $return;
    }    

    public function field($atts = array(), $content = NULL ) {
		$atts2 = $atts;
        $defaults = array (
            'field' => '',
            'label' => '',
            'data' => '',
            'thousands' => ',',
            'slug' => '',
            'parent' => '',
            'class' => '',
			'format'  => '%s',
            'selected' => '',
            'location_label' => '',
            'location_data' => '',
            'pool_label' => '',
            'pool_data' => '',
            'outside_space_label' => '',
            'outside_space_data' => ''
        );
        $search_typee = ( isset($atts['search_typee']) && !empty($atts['search_typee']) ) ? $atts['search_typee'] : "";
        $atts = shortcode_atts($defaults,$atts);
        $script = "";
        $postfield = $atts['field'];
        $postlabel = $atts['label'];
        $postdata = $atts['data'];
		$postformat = $atts['format'];

        $sselected = ( isset($atts['selected']) && !empty($atts['selected']) ) ? explode(",", $atts['selected']) : [];

        foreach($atts2 as $k => $v) {
            if(strpos($k,'data_')===0) {
                list($field,$value) = explode('__',substr($k,5),2);
                $d = explode(',',$v);
                if( isset($_GET[$field]) && $_GET[$field]==$value )
                    $postdata = $v;

                $options_string = '<option value="">'.$postlabel.'</option>';
                foreach($d as $v2){
                    $k2 = $v2;
                    $options_string .= '<option value="'.$k2.'">'.$v2.'</option>';
                }

                $script .= '<script>
                jQuery("[name=\''.$field.'\']").change(function(){
                    var value = jQuery(this).children(\'option:selected\').first().val();
                    console.log(value);
                    if(value == "'.$value.'"){
                        jQuery("[name=\''.$postfield.'\']").children("option").remove();
                        jQuery("[name=\''.$postfield.'\']").append(\''.$options_string.'\');

                        if(typeof(jQuery("select[name=\''.$postfield.'\']").multiselect) == "function"){
                            jQuery("select[name=\''.$postfield.'\']").multiselect("refresh");
                        }
                    }
                });
                </script>';
            }
        }
        $dispalydata = '';
    
        $inmolink_options = get_option('inmolink_option_name');
        $default_ref_param = ( isset($inmolink_options['default_ref_param']) ) ? $inmolink_options['default_ref_param'] : "ref_no";

        if($postfield == $default_ref_param){
            $selected_val = ( isset($_GET[$default_ref_param]) && !empty($_GET[$default_ref_param]) ) ? $_GET[$default_ref_param] : "";
            $dispalydata .='<input type="text" placeholder="'.$postlabel.'" id="'.$default_ref_param.'" name="'.$default_ref_param.'" value="'.$selected_val.'">';
        }

        if($postfield == 'listing_type'){

            if( !isset($_GET['listing_type']) || empty($_GET['listing_type']) ){
                $default_listing = ( isset($atts['selected']) && !empty($atts['selected']) ) ? $atts['selected'] : "resale";
            } else {
                $default_listing = $_GET['listing_type'];
            }
          
            $postdata = explode(',', $postdata);
            //$postdata = str_replace('-',' ',$postdata);

            if( isset($search_typee) && $search_typee == 'c' ){

                foreach ($postdata as $v) {
                    if(strpos($v,'|'))
                        list($k,$v) = explode('|',$v,2);
                    else
                        $k = $v;
                     
                    $selected = isset($default_listing) && $default_listing == $k ? ' checked ' : ' ';
                    
                    $dispalydata .= '<div class="property-radio width33">
                        <label class="radio" for="listing_'.$k.'">
                            <input class="radio-input" '.$selected.' type="radio" name="listing_type" value="'.$k.'" id="listing_'.$k.'">
                            <span class="radio-label">'.$v.'</span>
                        </label>
                    </div>';
                }


            } else {
            
                if( isset($search_typee) && $search_typee == 'b' ){ //new start
                    $dispalydata .='<select name="listing_type" class="statuslist statuslist_b">';
                } //new end
                else { //old start
                    $dispalydata .='<select name="listing_type" class="statuslist statuslist_a">';
                } //old end
        
                    if(!empty($postlabel))
                        //$postlabel = str_replace('-',' ',$postlabel);
                        $dispalydata .='<option value="">'.$postlabel.'</option>';
                    
                    foreach ($postdata as $v) {
                        if(strpos($v,'|'))
                            list($k,$v) = explode('|',$v,2);
                        else
                            $k = $v;
                         
                        $selected = isset($default_listing) && $default_listing == $k ? ' selected ' : ' ';
                        $dispalydata .='<option value="'.$k.'" '.$selected.'>'.$v.'</option>';
                    }

                $dispalydata .='</select>';

            }

        } 

        if($postfield == 'furnished') {
            $postdata = explode(',', $postdata);
            $dispalydata .='<select name="furnished">';
    
                if(!empty($postlabel))
                    $dispalydata .='<option value="">'.$postlabel.'</option>';
        
                foreach ($postdata as $v) {
                    if(strpos($v,'|'))
                        list($k,$v) = explode('|',$v,2);
                    else
                        $k = $v;

                    $selected = isset($_GET[$postfield]) && $_GET[$postfield] == $k ? ' selected ' : ' ';
                    $dispalydata .='<option value="'.$k.'" '.$selected.'>'.$v.'</option>';
                }

            $dispalydata .='</select>';
        } 

        if($postfield == 'location') {

            if( !isset($_GET['location']) || empty($_GET['location']) ){
                $_GET['location'] = $sselected;
            }
            // var_dump($_GET['location']);

            if ( isset($_GET['location']) && is_array($_GET['location']) ){
                $location= isset($_GET['location']) && is_array($_GET['location']) ? $_GET['location'] : [];
                $valueloc = implode("",$location);
            }
            else {
                $valueloc = ( isset($_GET['location']) && !empty($_GET['location']) ) ? $_GET['location'] : "";
            }

            $inmolink_options = get_option('inmolink_option_name');
            $show_areas_as_main=( isset($inmolink_options['show_areas_as_main']) ) ? $inmolink_options['show_areas_as_main'] : "no";
            $show_sequence_location= ( isset($inmolink_options['show_sequence_location']) ) ? $inmolink_options['show_sequence_location'] : "alphabetical";
            
            if( $show_areas_as_main == 'yes' ){
                $all_loc = getlocations('area');
            } else {
                $all_loc = getlocations('municipality');
            }

            $dispalydata .= '<select multiple name="location[]" id="location" class="LocationType">
                <option value="0">'.$postlabel.'</option>';
                $mnlc = [];
                foreach( $all_loc as $loc ){

                    $selected_parent_id = isset( $_GET['location'] ) ? $valueloc : '';
                    $selected = '';
                    if( isset($_GET['location']) && in_array($loc['id'], $_GET['location']) ){
                        $selected = 'selected';
                    }

                    $parentt = $loc['id'];
                    $mnlc[ $loc['name'] ] = '<option '.$selected.' class="level-0" value="'.$loc['id'].'">'.str_replace("(Municipality)", "", $loc['name']).'</option>';

                    if( $show_areas_as_main == 'yes' ){
                        $sub_loc = getlocations( 'municipality', $parentt );
                    } else {
                        $sub_loc = getlocations( 'city', $parentt );
                    }
                    
                    $sblc = [];
                    foreach( $sub_loc as $sloc ){

                        if( $sloc['parent_id'] == $parentt ){
                            $selected_child_id = isset( $_GET['location'] ) ? $valueloc : '';
                            $selected_child = '';
                            if( isset($_GET['location']) && in_array($sloc['id'], $_GET['location']) ){
                                $selected_child = 'selected';
                            }

                            $sblc[ $sloc['name'] ] = '<option '.$selected_child.' class="level-1" value="'.$sloc['id'].'">'.str_replace("(Municipality)", "", $sloc['name']).'</option>';
                        }
                        
                    }
                    if($show_sequence_location == 'alphabetical'){
                        ksort($sblc);
                    }
                    $mnlc[ $loc['name'] ] .= ( is_array($sblc) && count($sblc) > 0 ) ? implode(" ", $sblc) : "";

                }
                if($show_sequence_location == 'alphabetical'){
                    ksort($mnlc);
                }

                $dispalydata .= ( is_array($mnlc) && count($mnlc) > 0 ) ? implode(" ", $mnlc) : "";

            $dispalydata .= '</select>';

        }

        if($postfield == 'type') {

            if( !isset($_GET['type']) || empty($_GET['type']) ){
                $_GET['type'] = $sselected;
            }

			if(isset($_GET['type'])) {
                if( is_array($_GET['type']) ) {
                    $value = implode(',', $_GET['type']);
                }
                else {
                    $value = $_GET['type']; 
                }
			}

            $inmolink_options = get_option('inmolink_option_name');
            $show_sequence_property_type= ( isset($inmolink_options['show_sequence_property_type']) ) ? $inmolink_options['show_sequence_property_type'] : "alphabetical";

            $selected_listing_type = ( isset($_GET['listing_type']) && !empty(trim($_GET['listing_type'])) ) ? $_GET['listing_type'] : 'resale';

            if( isset($search_typee) && $search_typee == 'c' ){ //new start

                $all_types = gettypes();
                $mtyar = [];
                foreach( $all_types as $typ ){

                    $selected_parent_typ = '';
                    if(isset($_GET['type']) && is_array($_GET['type']) && in_array($typ['id'],$_GET['type'])) {
                        $selected_parent_typ = ' checked ';
                    }

                    $parentt = $typ['id'];
                    $tt_count = '';
                    if( isset( $typ['counts'][$selected_listing_type] ) && !empty(trim($typ['counts'][$selected_listing_type])) ){
                        $tt_count = $typ['counts'][$selected_listing_type];
                    }
                    /*if( isset($typ['counts']) && isset($selected_listing_type) && !empty(trim($selected_listing_type)) && ( !empty(trim($tt_count)) && $tt_count > 0 ) ) {

                        $mtyar[ $typ['name'] ] = '<div class="select-type">
                            <label class="checkbox-field-label" data-testid="'.$typ['name'].'">
                                <input type="checkbox" class="checkbox-field-input" name="type[]" '.$selected_parent_typ.' id="main_'.$typ['id'].'" value="'.$typ['id'].'">
                                <span class="checkbox-field-check" role="checkbox" tabindex="0"></span>
                                <span class="checkbox-field-span " style="font-weight:bold;">'.$typ['name'].'</span>
                            </label>
                        </div>';
                        
                        // $mtyar[ $typ['name'] ] .= '<div class="sub_loc_div sub_type_div sub_type_div_'.$typ['id'].'" style="display:none;">';
                            $sub_typ = gettypes( $parentt );
                            $styar = [];
                            foreach( $sub_typ as $styp ){

                                $selected_child_typ = '';
                                if(isset($_GET['type']) && is_array($_GET['type']) && in_array($styp['id'],$_GET['type'])) {
                                    $selected_child_typ = ' checked ';
                                }

                                $sub_tt_count = '';
                                if( isset( $styp['counts'][$selected_listing_type] ) && !empty(trim($styp['counts'][$selected_listing_type])) ){
                                    $sub_tt_count = $styp['counts'][$selected_listing_type];
                                }
                                if( isset($styp['counts']) && isset($selected_listing_type) && !empty(trim($selected_listing_type)) ) {
                                    if ( !empty(trim($sub_tt_count)) && $sub_tt_count > 0 ){
                                    
                                        $styar[ $styp['name'] ] = '<div class="select-type">
                                            <label class="checkbox-field-label" data-testid="'.$styp['name'].'">
                                                <input type="checkbox" class="checkbox-field-input" name="type[]" '.$selected_child_typ.' id="main_'.$styp['id'].'" value="'.$styp['id'].'">
                                                <span class="checkbox-field-check" role="checkbox" tabindex="0"></span>
                                                <span class="checkbox-field-span ">'.$styp['name'].'</span>
                                            </label>
                                        </div>';

                                    }

                                } else {
                                    $styar[ $styp['name'] ] = '<div class="select-type">
                                        <label class="checkbox-field-label" data-testid="'.$styp['name'].'">
                                            <input type="checkbox" class="checkbox-field-input" name="type[]" '.$selected_child_typ.' id="main_'.$styp['id'].'" value="'.$styp['id'].'">
                                            <span class="checkbox-field-check" role="checkbox" tabindex="0"></span>
                                            <span class="checkbox-field-span ">'.$styp['name'].'</span>
                                        </label>
                                    </div>';
                                }

                            }
                            if($show_sequence_property_type == 'alphabetical'){
                                ksort($styar);
                            }
                            $mtyar[ $typ['name'] ] .= ( is_array($styar) && count($styar) > 0 ) ? implode(" ", $styar) : "";

                        // $mtyar[ $typ['name'] ] .= '</div>';
                     
                    } else {*/

                        $mtyar[ $typ['name'] ] = '<div class="select-type">
                            <label class="checkbox-field-label" data-testid="'.$typ['name'].'">
                                <input type="checkbox" class="checkbox-field-input" name="type[]" '.$selected_parent_typ.' id="main_'.$typ['id'].'" value="'.$typ['id'].'">
                                <span class="checkbox-field-check" role="checkbox" tabindex="0"></span>
                                <span class="checkbox-field-span " style="font-weight:bold;">'.$typ['name'].'</span>
                            </label>
                        </div>';
                        
                        // $mtyar[ $typ['name'] ] .= '<div class="sub_loc_div sub_type_div sub_type_div_'.$typ['id'].'" style="display:none;">';
                            $sub_typ = gettypes( $parentt );
                            $styar = [];
                            foreach( $sub_typ as $styp ){

                                $selected_child_typ = '';
                                if(isset($_GET['type']) && is_array($_GET['type']) && in_array($styp['id'],$_GET['type'])) {
                                    $selected_child_typ = ' checked ';
                                }

                                $sub_tt_count = '';
                                if( isset( $styp['counts'][$selected_listing_type] ) && !empty(trim($styp['counts'][$selected_listing_type])) ){
                                    $sub_tt_count = $styp['counts'][$selected_listing_type];
                                }
                                /*if( isset($styp['counts']) && isset($selected_listing_type) && !empty(trim($selected_listing_type))  ){
                                    if ( !empty(trim($sub_tt_count)) && $sub_tt_count > 0 ){

                                        $styar[ $styp['name'] ] = '<div class="select-type">
                                            <label class="checkbox-field-label" data-testid="'.$styp['name'].'">
                                                <input type="checkbox" class="checkbox-field-input" name="type[]" '.$selected_child_typ.' id="main_'.$styp['id'].'" value="'.$styp['id'].'">
                                                <span class="checkbox-field-check" role="checkbox" tabindex="0"></span>
                                                <span class="checkbox-field-span ">'.$styp['name'].'</span>
                                            </label>
                                        </div>';

                                    }

                                } else {*/
                                    $styar[ $styp['name'] ] = '<div class="select-type">
                                        <label class="checkbox-field-label" data-testid="'.$styp['name'].'">
                                            <input type="checkbox" class="checkbox-field-input" name="type[]" '.$selected_child_typ.' id="main_'.$styp['id'].'" value="'.$styp['id'].'">
                                            <span class="checkbox-field-check" role="checkbox" tabindex="0"></span>
                                            <span class="checkbox-field-span ">'.$styp['name'].'</span>
                                        </label>
                                    </div>';   
                                // }

                            }
                            if($show_sequence_property_type == 'alphabetical'){
                                ksort($styar);
                            }
                            $mtyar[ $typ['name'] ] .= ( is_array($styar) && count($styar) > 0 ) ? implode(" ", $styar) : "";

                        // $mtyar[ $typ['name'] ] .= '</div>';
                        
                    /*}*/

                }
                if($show_sequence_property_type == 'alphabetical'){
                    ksort($mtyar);
                }
                $dispalydata .= ( is_array($mtyar) && count($mtyar) > 0 ) ? implode(" ", $mtyar) : "";
                
            } //new end
            else if( isset($search_typee) && $search_typee == 'b' ){ //new start

                $all_types = gettypes();
                $dispalydata .= '<div class="main_typ_search">
                    <input type="search" id="tp_search" placeholder="Search here.. " class="c_searchfield">
                </div>
                <div class="main_loc_div main_type_div tp_search_sec">';
                $mtyar = [];
                foreach( $all_types as $typ ){

                    $selected_parent_typ = '';
                    if(isset($_GET['type']) && is_array($_GET['type']) && in_array($typ['id'],$_GET['type'])) {
                        $selected_parent_typ = ' checked ';
                    }

                    $parentt = $typ['id'];
                    $tt_count = '';
                    if( isset( $typ['counts'][$selected_listing_type] ) && !empty(trim($typ['counts'][$selected_listing_type])) ){
                        $tt_count = $typ['counts'][$selected_listing_type];
                    }
                    if( isset($typ['counts']) && isset($selected_listing_type) && !empty(trim($selected_listing_type)) && ( !empty(trim($tt_count)) && $tt_count > 0 ) ) {

                        $mtyar[ $typ['name'] ] = '<div class="main_loc_label main_type_label mnlabel">
                            <input type="checkbox" name="type[]" '.$selected_parent_typ.' id="main_'.$typ['id'].'" value="'.$typ['id'].'">
                            <span class="title">'.$typ['name'].'</span>
                            <span class="toggle" onclick="jQuery(\'.sub_type_div_'.$typ['id'].'\').slideToggle();">+</span>
                        </div>';
                        
                        $mtyar[ $typ['name'] ] .= '<div class="sub_loc_div sub_type_div sub_type_div_'.$typ['id'].'" style="display:none;">';
                            $sub_typ = gettypes( $parentt );
                            $styar = [];
                            foreach( $sub_typ as $styp ){

                                $selected_child_typ = '';
                                if(isset($_GET['type']) && is_array($_GET['type']) && in_array($styp['id'],$_GET['type'])) {
                                    $selected_child_typ = ' checked ';
                                }

                                $sub_tt_count = '';
                                if( isset( $styp['counts'][$selected_listing_type] ) && !empty(trim($styp['counts'][$selected_listing_type])) ){
                                    $sub_tt_count = $styp['counts'][$selected_listing_type];
                                }
                                if( isset($styp['counts']) && isset($selected_listing_type) && !empty(trim($selected_listing_type)) ) {
                                    if ( !empty(trim($sub_tt_count)) && $sub_tt_count > 0 ){
                                    
                                        $styar[ $styp['name'] ] = '<div class="sub_loc_label sub_type_label mnlabel">
                                            <input type="checkbox" name="type[]" '.$selected_child_typ.' id="sub_'.$styp['id'].'" value="'.$styp['id'].'">
                                            <span class="title">'.$styp['name'].'</span>
                                        </div>';

                                    }

                                } else {
                                    $styar[ $styp['name'] ] = '<div class="sub_loc_label sub_type_label mnlabel">
                                        <input type="checkbox" name="type[]" '.$selected_child_typ.' id="sub_'.$styp['id'].'" value="'.$styp['id'].'">
                                        <span class="title">'.$styp['name'].'</span>
                                    </div>';   
                                }

                            }
                            if($show_sequence_property_type == 'alphabetical'){
                                ksort($styar);
                            }
                            $mtyar[ $typ['name'] ] .= ( is_array($styar) && count($styar) > 0 ) ? implode(" ", $styar) : "";

                        $mtyar[ $typ['name'] ] .= '</div>';
                     
                    } else {

                        $mtyar[ $typ['name'] ] = '<div class="main_loc_label main_type_label mnlabel">
                            <input type="checkbox" name="type[]" '.$selected_parent_typ.' id="main_'.$typ['id'].'" value="'.$typ['id'].'">
                            <span class="title">'.$typ['name'].'</span>
                            <span class="toggle" onclick="jQuery(\'.sub_type_div_'.$typ['id'].'\').slideToggle();">+</span>
                        </div>';
                        
                        $mtyar[ $typ['name'] ] .= '<div class="sub_loc_div sub_type_div sub_type_div_'.$typ['id'].'" style="display:none;">';
                            $sub_typ = gettypes( $parentt );
                            $styar = [];
                            foreach( $sub_typ as $styp ){

                                $selected_child_typ = '';
                                if(isset($_GET['type']) && is_array($_GET['type']) && in_array($styp['id'],$_GET['type'])) {
                                    $selected_child_typ = ' checked ';
                                }

                                $sub_tt_count = '';
                                if( isset( $styp['counts'][$selected_listing_type] ) && !empty(trim($styp['counts'][$selected_listing_type])) ){
                                    $sub_tt_count = $styp['counts'][$selected_listing_type];
                                }
                                if( isset($styp['counts']) && isset($selected_listing_type) && !empty(trim($selected_listing_type))  ){
                                    if ( !empty(trim($sub_tt_count)) && $sub_tt_count > 0 ){

                                        $styar[ $styp['name'] ] = '<div class="sub_loc_label sub_type_label mnlabel">
                                            <input type="checkbox" name="type[]" '.$selected_child_typ.' id="sub_'.$styp['id'].'" value="'.$styp['id'].'">
                                            <span class="title">'.$styp['name'].'</span>
                                        </div>';

                                    }

                                } else {
                                    $styar[ $styp['name'] ] = '<div class="sub_loc_label sub_type_label mnlabel">
                                        <input type="checkbox" name="type[]" '.$selected_child_typ.' id="sub_'.$styp['id'].'" value="'.$styp['id'].'">
                                        <span class="title">'.$styp['name'].'</span>
                                    </div>';   
                                }

                            }
                            if($show_sequence_property_type == 'alphabetical'){
                                ksort($styar);
                            }
                            $mtyar[ $typ['name'] ] .= ( is_array($styar) && count($styar) > 0 ) ? implode(" ", $styar) : "";

                        $mtyar[ $typ['name'] ] .= '</div>';
                        
                    }

                }
                if($show_sequence_property_type == 'alphabetical'){
                    ksort($mtyar);
                }
                $dispalydata .= ( is_array($mtyar) && count($mtyar) > 0 ) ? implode(" ", $mtyar) : "";

                $dispalydata .= '</div>';

            } //new end
            else { //old start

                $dispalydata .= '<select multiple="" name="type[]" id="second" class="PropertyType">
                    <option value="0">'.$postlabel.'</option>';
                    $all_types = gettypes();
                    $omtypar = [];
                    foreach( $all_types as $typ ){

                        $selected_type_parent_id = isset( $_GET['type'] ) ? $value : '';
                        $selected = '';
                        if( isset($_GET['type']) && in_array($typ['id'], $_GET['type']) ){
                            $selected = 'selected';
                        }

                        $parentt = $typ['id'];
                        $tt_count = '';
                        if( isset( $typ['counts'][$selected_listing_type] ) && !empty(trim($typ['counts'][$selected_listing_type])) ){
                            $tt_count = $typ['counts'][$selected_listing_type];
                        }
                        $ostypar = [];
                        if( isset($typ['counts']) && isset($selected_listing_type) && !empty(trim($selected_listing_type)) && ( !empty(trim($tt_count)) && $tt_count > 0 ) ) { 

                            $omtypar[ $typ['name'] ] = '<option '.$selected.' class="level-0" value="'.$typ['id'].'">'.$typ['name'].'</option>';

                            $sub_typ = gettypes( $parentt );
                            $ostypar = [];
                            foreach( $sub_typ as $styp ){

                                $selected_type_child_id = isset( $_GET['type'] ) ? $value : '';
                                $selected_child = '';
                                if( isset($_GET['type']) && in_array($styp['id'], $_GET['type']) ){
                                    $selected_child = 'selected';
                                }

                                $sub_tt_count = '';
                                if( isset( $styp['counts'][$selected_listing_type] ) && !empty(trim($styp['counts'][$selected_listing_type])) ){
                                    $sub_tt_count = $styp['counts'][$selected_listing_type];
                                }
                                if( isset($styp['counts']) && isset($selected_listing_type) && !empty(trim($selected_listing_type)) ) {
                                    if ( !empty(trim($sub_tt_count)) && $sub_tt_count > 0 ){

                                        $ostypar[ $styp['name'] ] = '<option '.$selected_child.' class="level-1" value="'.$styp['id'].'">'.$styp['name'].'</option>';

                                    }
                                    
                                } else {
                                    $ostypar[ $styp['name'] ] = '<option '.$selected_child.' class="level-1" value="'.$styp['id'].'">'.$styp['name'].'</option>';
                                }
                                
                            }
                            
                        } else {
                            $omtypar[ $typ['name'] ] = '<option '.$selected.' class="level-0" value="'.$typ['id'].'">'.$typ['name'].'</option>';

                            $sub_typ = gettypes( $parentt );
                            $ostypar = [];
                            foreach( $sub_typ as $styp ){

                                $selected_type_child_id = isset( $_GET['type'] ) ? $value : '';
                                $selected_child = '';
                                if( isset($_GET['type']) && in_array($styp['id'], $_GET['type']) ){
                                    $selected_child = 'selected';
                                }

                                $sub_tt_count = '';
                                if( isset( $styp['counts'][$selected_listing_type] ) && !empty(trim($styp['counts'][$selected_listing_type])) ){
                                    $sub_tt_count = $styp['counts'][$selected_listing_type];
                                }
                                if( isset($styp['counts']) && isset($selected_listing_type) && !empty(trim($selected_listing_type)) ) { 
                                    if ( !empty(trim($sub_tt_count)) && $sub_tt_count > 0 ){
                                    
                                        $ostypar[ $styp['name'] ] = '<option '.$selected_child.' class="level-1" value="'.$styp['id'].'">'.$styp['name'].'</option>';

                                    }

                                } else {
                                    $ostypar[ $styp['name'] ] = '<option '.$selected_child.' class="level-1" value="'.$styp['id'].'">'.$styp['name'].'</option>';
                                }
                                
                            }
                        }

                        if($show_sequence_property_type == 'alphabetical'){
                            ksort($ostypar);
                        }  

                        if( is_array($ostypar) && count($ostypar) > 0 ){
                            $omtypar[ $typ['name'] ] .= implode(" ", $ostypar);
                        } 

                    }
                    if($show_sequence_property_type == 'alphabetical'){
                        ksort($omtypar);
                    }
                    $dispalydata .= ( is_array($omtypar) && count($omtypar) > 0 ) ? implode(" ", $omtypar) : "";

                $dispalydata .= '</select>';

            } //old end

        }
                
        if( $postfield == 'feature' && $term = get_specific_feature( $atts['slug'], $postdata ) ){
            $checkbox_id = 0;
            $checkbox_id++;

            foreach( $term as $fid ){

                /*if(!$postlabel) {
                    $postlabel = $fid['name'];
                }*/

                $selected = '';
                if( isset($_GET['features']) && is_array($_GET['features']) && in_array($fid['id'], $_GET['features'])) {
                    $selected = ' checked ';
                }

                if( isset($search_typee) && $search_typee == 'b' ){ //new start
                    $dispalydata .= '<div class="select-type width33 '.$atts['class'].'">
                        <label class="checkbox-field-label" data-testid="'.$fid['name'].'">
                            <input id="feature_'.$checkbox_id.'" class="checkbox-field-input" type="checkbox" name="features[]" '.$selected.' value="'.$fid['id'].'" >
                            <span class="checkbox-field-check" role="checkbox" tabindex="0"></span>
                            <span class="checkbox-field-span ">'.$fid['name'].'</span>
                        </label>
                    </div>';
                } else {
                    $dispalydata .= '<span class="'.$atts['class'].'">';
                    $dispalydata .= '<input id="feature_'.$checkbox_id.'" type="checkbox" name="features[]" '.$selected.' value="'.$fid['id'].'" >';
                    $dispalydata .= '<label for="feature_'.$checkbox_id.'">'.$fid['name'].'</label>';
                    $dispalydata .= '</span>';
                }

            }

        }

        if( $postfield == 'dynamic_feature_sections' ){
            $checkbox_id = 0;
            $checkbox_id++;

            $sec_feature = get_option('sec_feature');

            //outsider space {start}
            $outside_space_label = ( isset($atts['outside_space_label']) ) ? $atts['outside_space_label'] : '';
            $outside_space_data = ( isset($atts['outside_space_data']) ) ? $atts['outside_space_data'] : "";
            $section_outside_space_list_enable = get_option('section_outside_space_list_enable');
            if(!empty($outside_space_label) && !empty($outside_space_data) && $section_outside_space_list_enable == '1') {

                $dispalydata .= '<div class="price-content">
                    <div class="price-h">
                        <svg width="23" height="22" viewBox="0 0 23 22" fill="none" xmlns="http://www.w3.org/2000/svg"><g clip-path="url(#icon-outsidespace_svg__clip0)"><g clip-path="url(#icon-outsidespace_svg__clip1)" fill="currentColor"><path d="M22.199 14.879a.951.951 0 00-.678-.28c-.255 0-.496.099-.677.28l-3.436 3.436H3.701c-.31 0-.602.15-.782.403l-1.243 1.753a.959.959 0 001.562 1.108l.957-1.35h12.598v.796a.959.959 0 001.915 0v-1.301l3.49-3.491a.959.959 0 000-1.354zm-.678.12z"></path><path d="M2.11 10.654l2.671.879c.003 0 .133.038.237.038.103 0 .232-.037.233-.037l2.25-.742 2.244.74a.758.758 0 00.41.019l1.077-.251v5.9a.759.759 0 001.515 0v-5.9l1.077.251a.76.76 0 00.41-.018l2.244-.741 2.245.74s.134.039.237.039c.088 0 .222-.03.256-.045l2.653-.872a.76.76 0 00.52-.697 8.89 8.89 0 00-.731-3.766 9.449 9.449 0 00-1.505-2.393 10.55 10.55 0 00-2.169-1.911A11.222 11.222 0 0015.414.62a11.774 11.774 0 00-1.509-.407c-.45-.09-.9-.154-1.348-.192a6.9 6.9 0 00-1.135 0A11.804 11.804 0 008.566.62c-.916.315-1.78.741-2.572 1.267a10.55 10.55 0 00-2.168 1.91A9.444 9.444 0 002.32 6.192a8.887 8.887 0 00-.733 3.73c.01.354.22.634.522.733zm9.88-1.238c-.03 0-.058.008-.086.014.027-.006.054-.014.083-.014h.002c.098 0 .203.047.203.047s-.105-.046-.203-.047zm-8.88-.028a7.332 7.332 0 01.601-2.595 7.937 7.937 0 011.265-2.009 8.973 8.973 0 011.557-1.427c-.667.981-1.2 2.11-1.588 3.37a16.037 16.037 0 00-.62 3.06l-1.216-.399zm7.855-7.789C9.694 4.096 9.27 6.32 9.138 7.771a13.77 13.77 0 00-.04 1.952l-1.36-.449a.755.755 0 00-.475 0l-1.408.465c.077-.663.232-1.574.538-2.565.79-2.558 2.167-4.407 4.094-5.496.159-.03.318-.056.478-.079zm7.16 8.14l-1.41-.464a.757.757 0 00-.474 0l-1.36.448c.034-.623.02-1.278-.04-1.952-.13-1.451-.556-3.675-1.827-6.171.16.022.32.048.477.078 1.928 1.089 3.305 2.938 4.095 5.496.306.991.46 1.902.538 2.565zm-3.463.267zm-1.336-2.15c.079.84.063 1.458.03 1.893l-1.084-.47a.784.784 0 00-.28-.063.712.712 0 00-.265.06l-1.104.474c-.033-.435-.05-1.053.03-1.894.106-1.143.426-2.892 1.336-4.892.91 2 1.23 3.75 1.337 4.892zm-1.46 1.581c-.034.01-.058.021-.058.021s.024-.01.058-.021zm1.665-6.21c.24.603.431 1.182.584 1.729a16.406 16.406 0 000 0 17.302 17.302 0 00-.584-1.728zm6.123 6.56a16.017 16.017 0 00-.62-3.06c-.39-1.26-.922-2.389-1.588-3.37.58.42 1.103.898 1.557 1.427a7.93 7.93 0 011.265 2.01 7.373 7.373 0 01.601 2.594l-1.215.4zm1.39-.776zm-18.109 0zm7.047 2.36zm4.014 0z"></path></g></g><defs><clipPath id="icon-outsidespace_svg__clip0"><path fill="#fff" transform="translate(.5)" d="M0 0h22v22H0z"></path></clipPath><clipPath id="icon-outsidespace_svg__clip1"><path fill="#fff" transform="translate(1.5)" d="M0 0h20.979v21.983H0z"></path></clipPath></defs></svg>
                        <p>'.$outside_space_label.'</p>
                    </div>
                </div>

                <div class="values">
                    <div class="select-type-sec">';

                        if( !empty($outside_space_data) ){
                            $term = get_specific_feature( $outside_space_data, '' );
                            if( $term ){
                                foreach( $term as $fid ){

                                    $selected = '';
                                    if( isset($_GET['features']) && is_array($_GET['features']) && in_array($fid['id'], $_GET['features'])) {
                                        $selected = ' checked ';
                                    }

                                    if( isset($search_typee) && $search_typee == 'b' ){ //new start
                                        $dispalydata .= '<div class="select-type width33 '.$atts['class'].'">
                                            <label class="checkbox-field-label" data-testid="'.$fid['name'].'">
                                                <input id="feature_'.$checkbox_id.'" class="checkbox-field-input" type="checkbox" name="features[]" '.$selected.' value="'.$fid['id'].'" >
                                                <span class="checkbox-field-check" role="checkbox" tabindex="0"></span>
                                                <span class="checkbox-field-span ">'.$fid['name'].'</span>
                                            </label>
                                        </div>';
                                    } else {
                                        $dispalydata .= '<span class="'.$atts['class'].'">';
                                        $dispalydata .= '<input id="feature_'.$checkbox_id.'" type="checkbox" name="features[]" '.$selected.' value="'.$fid['id'].'" >';
                                        $dispalydata .= '<label for="feature_'.$checkbox_id.'">'.$fid['name'].'</label>';
                                        $dispalydata .= '</span>';
                                    }

                                }
                            }

                            $term = get_specific_feature( $outside_space_data, 'parent' );
                            if( $term ){
                                foreach( $term as $fid ){

                                    $selected = '';
                                    if( isset($_GET['features']) && is_array($_GET['features']) && in_array($fid['id'], $_GET['features'])) {
                                        $selected = ' checked ';
                                    }

                                    if( isset($search_typee) && $search_typee == 'b' ){ //new start
                                        $dispalydata .= '<div class="select-type width33 '.$atts['class'].'">
                                            <label class="checkbox-field-label" data-testid="'.$fid['name'].'">
                                                <input id="feature_'.$checkbox_id.'" class="checkbox-field-input" type="checkbox" name="features[]" '.$selected.' value="'.$fid['id'].'" >
                                                <span class="checkbox-field-check" role="checkbox" tabindex="0"></span>
                                                <span class="checkbox-field-span ">'.$fid['name'].'</span>
                                            </label>
                                        </div>';
                                    } else {
                                        $dispalydata .= '<span class="'.$atts['class'].'">';
                                        $dispalydata .= '<input id="feature_'.$checkbox_id.'" type="checkbox" name="features[]" '.$selected.' value="'.$fid['id'].'" >';
                                        $dispalydata .= '<label for="feature_'.$checkbox_id.'">'.$fid['name'].'</label>';
                                        $dispalydata .= '</span>';
                                    }

                                }
                            }
                        }

                    $dispalydata .= '</div>
                </div>';

            }
            //outsider space {end}

            //pool {start}
            $pool_label = ( isset($atts['pool_label']) ) ? $atts['pool_label'] : '';
            $pool_data = ( isset($atts['pool_data']) ) ? $atts['pool_data'] : "";
            $section_pool_list_enable = get_option('section_pool_list_enable');
            if(!empty($pool_label) && !empty($pool_data) && $section_pool_list_enable == '1') {

                $dispalydata .= '<div class="price-content">
                    <div class="price-h">
                        <svg width="23" height="22" viewBox="0 0 23 22" fill="none" xmlns="http://www.w3.org/2000/svg"><g clip-path="url(#icon-pool_svg__clip0)" fill="currentColor"><path d="M3.88 14.405a3.723 3.723 0 00-3.128 1.057.86.86 0 101.215 1.215 2.01 2.01 0 012.84 0 3.732 3.732 0 005.272 0 2.011 2.011 0 012.841 0 3.725 3.725 0 005.271 0 2.01 2.01 0 012.841 0 .86.86 0 001.216-1.215 3.732 3.732 0 00-5.272 0 2.01 2.01 0 01-2.84 0 3.706 3.706 0 00-1.777-.99c-.003-10.85.006-10.251-.007-10.48A4.241 4.241 0 008.12 0a.86.86 0 100 1.719 2.521 2.521 0 012.516 2.372c.008.128.003.15.004.98H5.6c-.002-.81.005-.875-.007-1.08A4.241 4.241 0 001.359 0a.86.86 0 000 1.719A2.521 2.521 0 013.876 4.09c.008.141.003-.504.004 10.315zm4.984 1.057a2.011 2.011 0 01-2.84 0 3.759 3.759 0 00-.425-.365v-3.238h5.041v2.613a3.706 3.706 0 00-1.776.99zm1.776-8.673v3.351H5.6V6.79h5.041z"></path><path d="M16.976 19.692a2.011 2.011 0 01-2.84 0 3.726 3.726 0 00-5.272 0 2.011 2.011 0 01-2.84 0 3.726 3.726 0 00-5.272 0 .86.86 0 101.215 1.215 2.008 2.008 0 012.84 0 3.732 3.732 0 005.272 0 2.008 2.008 0 012.841 0 3.725 3.725 0 005.272 0 2.008 2.008 0 012.84 0 .86.86 0 101.216-1.215 3.726 3.726 0 00-5.272 0z"></path></g><defs><clipPath id="icon-pool_svg__clip0"><path fill="#fff" transform="translate(.5)" d="M0 0h22v22H0z"></path></clipPath></defs></svg>
                        <p>'.$pool_label.'</p>
                    </div>
                </div>

                <div class="values">
                    <div class="select-type-sec">';

                        if( !empty($pool_data) ){
                            $term = get_specific_feature( $pool_data, '' );
                            if( $term ){
                                foreach( $term as $fid ){

                                    $selected = '';
                                    if( isset($_GET['features']) && is_array($_GET['features']) && in_array($fid['id'], $_GET['features'])) {
                                        $selected = ' checked ';
                                    }

                                    if( isset($search_typee) && $search_typee == 'b' ){ //new start
                                        $dispalydata .= '<div class="select-type width33 '.$atts['class'].'">
                                            <label class="checkbox-field-label" data-testid="'.$fid['name'].'">
                                                <input id="feature_'.$checkbox_id.'" class="checkbox-field-input" type="checkbox" name="features[]" '.$selected.' value="'.$fid['id'].'" >
                                                <span class="checkbox-field-check" role="checkbox" tabindex="0"></span>
                                                <span class="checkbox-field-span ">'.$fid['name'].'</span>
                                            </label>
                                        </div>';
                                    } else {
                                        $dispalydata .= '<span class="'.$atts['class'].'">';
                                        $dispalydata .= '<input id="feature_'.$checkbox_id.'" type="checkbox" name="features[]" '.$selected.' value="'.$fid['id'].'" >';
                                        $dispalydata .= '<label for="feature_'.$checkbox_id.'">'.$fid['name'].'</label>';
                                        $dispalydata .= '</span>';
                                    }

                                }
                            }

                            $term = get_specific_feature( $pool_data, 'parent' );
                            if( $term ){
                                foreach( $term as $fid ){

                                    $selected = '';
                                    if( isset($_GET['features']) && is_array($_GET['features']) && in_array($fid['id'], $_GET['features'])) {
                                        $selected = ' checked ';
                                    }

                                    if( isset($search_typee) && $search_typee == 'b' ){ //new start
                                        $dispalydata .= '<div class="select-type width33 '.$atts['class'].'">
                                            <label class="checkbox-field-label" data-testid="'.$fid['name'].'">
                                                <input id="feature_'.$checkbox_id.'" class="checkbox-field-input" type="checkbox" name="features[]" '.$selected.' value="'.$fid['id'].'" >
                                                <span class="checkbox-field-check" role="checkbox" tabindex="0"></span>
                                                <span class="checkbox-field-span ">'.$fid['name'].'</span>
                                            </label>
                                        </div>';
                                    } else {
                                        $dispalydata .= '<span class="'.$atts['class'].'">';
                                        $dispalydata .= '<input id="feature_'.$checkbox_id.'" type="checkbox" name="features[]" '.$selected.' value="'.$fid['id'].'" >';
                                        $dispalydata .= '<label for="feature_'.$checkbox_id.'">'.$fid['name'].'</label>';
                                        $dispalydata .= '</span>';
                                    }

                                }
                            }
                        }

                    $dispalydata .= '</div>
                </div>';

            }
            //pool {end}

            //location {start}
            $location_label = ( isset($atts['location_label']) ) ? $atts['location_label'] : '';
            $location_data = ( isset($atts['location_data']) ) ? $atts['location_data'] : "";
            $section_location_list_enable = get_option('section_location_list_enable');
            if(!empty($location_label) && !empty($location_data) && $section_location_list_enable == '1') {

                $dispalydata .= '<div class="price-content">
                    <div class="price-h">
                        <svg width="18" height="22" viewBox="0 0 18 22" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9 21c-.406 0-.795-.18-1.065-.496-.659-.767-6.435-7.637-6.435-12.66C1.5 3.52 4.865 0 9 0c4.136 0 7.5 3.52 7.5 7.845 0 5.022-5.776 11.892-6.435 12.659-.27.315-.658.496-1.064.496H9zM9 1.735c-3.22 0-5.838 2.74-5.838 6.11 0 3.466 3.722 8.785 5.838 11.298 2.116-2.515 5.838-7.833 5.838-11.298 0-3.37-2.618-6.11-5.838-6.11z" fill="#3B3C54"></path></svg>
                        <p>'.$location_label.'</p>
                    </div>
                </div>

                <div class="values">
                    <div class="select-type-sec">';

                        if( !empty($location_data) ){
                            $term = get_specific_feature( $location_data, '' );
                            if( $term ){
                                foreach( $term as $fid ){

                                    $selected = '';
                                    if( isset($_GET['features']) && is_array($_GET['features']) && in_array($fid['id'], $_GET['features'])) {
                                        $selected = ' checked ';
                                    }

                                    if( isset($search_typee) && $search_typee == 'b' ){ //new start
                                        $dispalydata .= '<div class="select-type width33 '.$atts['class'].'">
                                            <label class="checkbox-field-label" data-testid="'.$fid['name'].'">
                                                <input id="feature_'.$checkbox_id.'" class="checkbox-field-input" type="checkbox" name="features[]" '.$selected.' value="'.$fid['id'].'" >
                                                <span class="checkbox-field-check" role="checkbox" tabindex="0"></span>
                                                <span class="checkbox-field-span ">'.$fid['name'].'</span>
                                            </label>
                                        </div>';
                                    } else {
                                        $dispalydata .= '<span class="'.$atts['class'].'">';
                                        $dispalydata .= '<input id="feature_'.$checkbox_id.'" type="checkbox" name="features[]" '.$selected.' value="'.$fid['id'].'" >';
                                        $dispalydata .= '<label for="feature_'.$checkbox_id.'">'.$fid['name'].'</label>';
                                        $dispalydata .= '</span>';
                                    }

                                }
                            }

                            $term = get_specific_feature( $location_data, 'parent' );
                            if( $term ){
                                foreach( $term as $fid ){

                                    $selected = '';
                                    if( isset($_GET['features']) && is_array($_GET['features']) && in_array($fid['id'], $_GET['features'])) {
                                        $selected = ' checked ';
                                    }

                                    if( isset($search_typee) && $search_typee == 'b' ){ //new start
                                        $dispalydata .= '<div class="select-type width33 '.$atts['class'].'">
                                            <label class="checkbox-field-label" data-testid="'.$fid['name'].'">
                                                <input id="feature_'.$checkbox_id.'" class="checkbox-field-input" type="checkbox" name="features[]" '.$selected.' value="'.$fid['id'].'" >
                                                <span class="checkbox-field-check" role="checkbox" tabindex="0"></span>
                                                <span class="checkbox-field-span ">'.$fid['name'].'</span>
                                            </label>
                                        </div>';
                                    } else {
                                        $dispalydata .= '<span class="'.$atts['class'].'">';
                                        $dispalydata .= '<input id="feature_'.$checkbox_id.'" type="checkbox" name="features[]" '.$selected.' value="'.$fid['id'].'" >';
                                        $dispalydata .= '<label for="feature_'.$checkbox_id.'">'.$fid['name'].'</label>';
                                        $dispalydata .= '</span>';
                                    }

                                }
                            }
                        }

                    $dispalydata .= '</div>
                </div>';

            }
            //location {end}
            
            if( is_array($sec_feature) ){
                foreach( $sec_feature as $key => $val ) {

                    $dispalydata .= '<div class="price-content">
                        <div class="price-h">
                            <svg width="26" height="22" viewBox="0 0 26 22" fill="none" xmlns="http://www.w3.org/2000/svg"><g clip-path="url(#icon-interior_svg__clip0)" fill="currentColor"><path d="M20.654 1.184h-5.116V.84a.843.843 0 00-.845-.84c-.04 0-.08.003-.12.009L6.226 1.193a.846.846 0 00-.726.831v16.951c0 .415.312.773.726.831l5.093.723C14.632 21 14.632 21 14.68 21a.847.847 0 00.857-.84v-.345h5.116a.844.844 0 00.846-.84V2.025c0-.464-.38-.84-.846-.84zm-1.539 15.422V4.393c0-.463-.38-.84-.845-.84h-2.732v-.689h4.27v15.271h-4.27v-.689h2.732a.844.844 0 00.845-.84zm-3.577-.84V5.233h1.886v10.533h-1.886zM15.235.6zM15.19.533a.59.59 0 00-.095-.125c.039.036.067.08.095.125zm-.497-.285c.036 0 .067.014.1.02-.06-.01-.12-.023-.185-.014a.598.598 0 01.085-.006zm.325.109zm-1.171 1.451v17.383l-6.656-.944V2.753l6.656-.945zm.742 18.934l-.032-.005.032.005zm-.227-.032l-.125-.017.125.017zm-7-.993l-1.1-.156 1.1.156zm3.76.534l.523.075-.523-.075zm-3.364-.477l.201.028-.201-.028zm1.036.147l1.075.152-1.075-.152zm3.383.48zm2.502.351h0zm-.048-.005l.008.001h-.008zm.034.004zm.02.001h.007-.007zm.24-.047z"></path><path d="M11.115 11.34h1.192a.844.844 0 00.846-.84c0-.464-.38-.84-.846-.84h-1.192a.844.844 0 00-.845.84c0 .463.379.84.845.84z"></path></g><defs><clipPath id="icon-interior_svg__clip0"><path fill="#fff" transform="translate(5.5)" d="M0 0h16v21H0z"></path></clipPath></defs></svg>
                            <p>'.$val['title'].'</p>
                        </div>
                    </div>';

                    $dispalydata .= '<div class="values">
                        <div class="select-type-sec">';

                            $listt = implode(",", $val['list']);

                            $term = get_specific_feature( $listt, '' );
                            if( $term ){
                                foreach( $term as $fid ){

                                    $selected = '';
                                    if( isset($_GET['features']) && is_array($_GET['features']) && in_array($fid['id'], $_GET['features'])) {
                                        $selected = ' checked ';
                                    }

                                    if( isset($search_typee) && $search_typee == 'b' ){ //new start
                                        $dispalydata .= '<div class="select-type width33 '.$atts['class'].'">
                                            <label class="checkbox-field-label" data-testid="'.$fid['name'].'">
                                                <input id="feature_'.$checkbox_id.'" class="checkbox-field-input" type="checkbox" name="features[]" '.$selected.' value="'.$fid['id'].'" >
                                                <span class="checkbox-field-check" role="checkbox" tabindex="0"></span>
                                                <span class="checkbox-field-span ">'.$fid['name'].'</span>
                                            </label>
                                        </div>';
                                    } else {
                                        $dispalydata .= '<span class="'.$atts['class'].'">';
                                        $dispalydata .= '<input id="feature_'.$checkbox_id.'" type="checkbox" name="features[]" '.$selected.' value="'.$fid['id'].'" >';
                                        $dispalydata .= '<label for="feature_'.$checkbox_id.'">'.$fid['name'].'</label>';
                                        $dispalydata .= '</span>';
                                    }

                                }
                            }

                            $term = get_specific_feature( $listt, 'parent' );
                            if( $term ){
                                foreach( $term as $fid ){

                                    $selected = '';
                                    if( isset($_GET['features']) && is_array($_GET['features']) && in_array($fid['id'], $_GET['features'])) {
                                        $selected = ' checked ';
                                    }

                                    if( isset($search_typee) && $search_typee == 'b' ){ //new start
                                        $dispalydata .= '<div class="select-type width33 '.$atts['class'].'">
                                            <label class="checkbox-field-label" data-testid="'.$fid['name'].'">
                                                <input id="feature_'.$checkbox_id.'" class="checkbox-field-input" type="checkbox" name="features[]" '.$selected.' value="'.$fid['id'].'" >
                                                <span class="checkbox-field-check" role="checkbox" tabindex="0"></span>
                                                <span class="checkbox-field-span ">'.$fid['name'].'</span>
                                            </label>
                                        </div>';
                                    } else {
                                        $dispalydata .= '<span class="'.$atts['class'].'">';
                                        $dispalydata .= '<input id="feature_'.$checkbox_id.'" type="checkbox" name="features[]" '.$selected.' value="'.$fid['id'].'" >';
                                        $dispalydata .= '<label for="feature_'.$checkbox_id.'">'.$fid['name'].'</label>';
                                        $dispalydata .= '</span>';
                                    }

                                }
                            }

                        $dispalydata .= '</div>
                    </div>';

                }
            }

        }

        if($postfield == 'custom_features'){

            $all_features = getfeatures();
            $dispalydata .= '<div class="main_loc_div main_cfeature_div">
            <div class="cfeature_collss">';
            foreach( $all_features as $mfeature ){

                $selected_parent = '';
                if(isset($_GET['features']) && is_array($_GET['features']) && in_array($mfeature['id'],$_GET['features'])) {
                    $selected_parent = ' checked ';
                } 

                $sselected = ( isset($atts['selected']) && !empty($atts['selected']) ) ? explode(",", $atts['selected']) : [];
                if( isset($sselected) && is_array($sselected) && in_array($mfeature['id'],$sselected) ) {
                    $selected_parent = ' checked ';
                } 

                $parentt = $mfeature['id'];
                $dispalydata .= '<div class="cfeature_col">';
                    $dispalydata .= '<div class="main_loc_label main_cfeature_label">
                        <input type="checkbox" '.$selected_parent.' name="features[]" id="main_'.$mfeature['id'].'" value="'.$mfeature['id'].'">
                        <span class="title">'.$mfeature['name'].'</span>';
                        $dispalydata .= '<span class="toggle" onclick="jQuery(\'.sub_cfeature_div'.$mfeature['id'].'\').slideToggle();">+</span>';
                    $dispalydata .= '</div>';
                    
                    $dispalydata .= '<div class="sub_loc_div sub_cfeature_div sub_cfeature_div'.$mfeature['id'].'" style="display:none;">';
                        // $sub_feature = getfeatures( $parentt );
                        ///
                        if( isset($mfeature['value_ids']) && count($mfeature['value_ids'])>0 ){
                            foreach( $mfeature['value_ids'] as $sfeature ){

                                $selected_child = '';
                                if(isset($_GET['features']) && is_array($_GET['features']) && in_array($sfeature['id'], $_GET['features'])) {
                                    $selected_child = ' checked ';
                                }

                                $sselected = ( isset($atts['selected']) && !empty($atts['selected']) ) ? explode(",", $atts['selected']) : [];
                                if( isset($sselected) && is_array($sselected) && in_array($sfeature['id'],$sselected) ) {
                                    $selected_child = ' checked ';
                                } 

                                $dispalydata .= '<div class="sub_loc_label sub_cfeature_label">
                                    <input type="checkbox" '.$selected_child.' name="features[]" id="sub_'.$sfeature['id'].'" value="'.$sfeature['id'].'">
                                    <span class="title">'.$sfeature['name'].'</span>
                                </div>';

                            }
                        }
                        ///
                    $dispalydata .= '</div>';
                $dispalydata .= '</div>';

            }
            $dispalydata .= '</div>
            </div>';

        }

        if($postfield == 'custom_features_dropdown'){

            $all_features = getfeatures();
            $parent_dropdown_id = ( isset($atts['parent']) && !empty(trim($atts['parent'])) ) ? $atts['parent'] : "";
            if( isset($parent_dropdown_id) && !empty(trim($parent_dropdown_id)) ){
                $all_features = get_specific_feature( $parent_dropdown_id, 'parent' );
            }
            $dispalydata .= '<div class="feature_dropdowns row">';
            foreach( $all_features as $mfeature ){

                $selected_parent = '';
                if(isset($_GET['features']) && is_array($_GET['features']) && in_array($mfeature['id'],$_GET['features'])) {
                    $selected_parent = ' selected ';
                }

                $parentt = $mfeature['id']; 
                $dispalydata .= '<div class="cfeature_col col-md-3">
                    <select name="features[]" class="feature_dropdown_'.$mfeature['id'].' form-control">';
                        
                        $dispalydata .= '<option '.$selected_parent.' value="">'.$mfeature['name'].'</option>';

                        // $sub_feature = getfeatures( $parentt );
                        if( isset($mfeature['value_ids']) && count($mfeature['value_ids'])>0 ){
                            foreach( $mfeature['value_ids'] as $sfeature ){

                                $selected_child = '';
                                if(isset($_GET['features']) && is_array($_GET['features']) && in_array($sfeature['id'], $_GET['features'])) {
                                    $selected_child = ' selected ';
                                }

                                $dispalydata .= '<option '.$selected_child.' value="'.$sfeature['id'].'">'.$sfeature['name'].'</option>';

                            }
                        }

                    $dispalydata .= '</select>
                </div>';

            }
            $dispalydata .= '</div>';

        }
    
        if($postfield == 'bedrooms_min'){

            $postdata = explode(',', $postdata);
            if( isset($search_typee) && $search_typee == 'b' ){ //new start

                $dispalydata .='<div class="bedlist_maindv">';
                foreach ($postdata as $v){
                    if(strpos($v,'|'))
                        list($k,$v) = explode('|',$v,2);
                    else
                        $k = $v;

                    $selected = isset($_GET[$postfield]) && $_GET[$postfield] == $k ? ' checked ' : ' ';

                    $dispalydata .='<label class="bedlist_label" for="bed_'.$k.'">
                            <input type="radio" '.$selected.' name="bedrooms_min" class="bedlist" value="'.$k.'" id="bed_'.$k.'">
                            <span>'.$v.'</span>
                        </label>';

                }
                $dispalydata .='</div>';

            } //new end
            else { //old start

                $dispalydata .='<select name="bedrooms_min" class="bedlist">
                <option value="">'.$postlabel.'</option>';
                foreach ($postdata as $v){
                    if(strpos($v,'|'))
                        list($k,$v) = explode('|',$v,2);
                    else
                        $k = $v;

                    $selected = isset($_GET[$postfield]) && $_GET[$postfield] == $k ? ' selected ' : ' ';
                    $dispalydata .='<option value="'.$k.'" '.$selected.'>'.$v.'</option>';
                }
                $dispalydata .='</select>';

            } //old end

        }

        if($postfield == 'bedrooms_max'){

            $postdata = explode(',', $postdata);
            if( isset($search_typee) && $search_typee == 'b' ){ //new start

                $dispalydata .='<div class="bedlist_maindv">';
                foreach ($postdata as $v){
                    if(strpos($v,'|'))
                        list($k,$v) = explode('|',$v,2);
                    else
                        $k = $v;

                    $selected = isset($_GET[$postfield]) && $_GET[$postfield] == $k ? ' checked ' : ' ';

                    $dispalydata .='<label class="bedlist_label" for="bed_'.$k.'">
                            <input type="radio" '.$selected.' name="bedrooms_max" class="bedlist" value="'.$k.'" id="bed_'.$k.'">
                            <span>'.$v.'</span>
                        </label>';

                }
                $dispalydata .='</div>';

            } //new end
            else { //old start

                $dispalydata .='<select name="bedrooms_max" class="bedlist">
                <option value="">'.$postlabel.'</option>';
                foreach ($postdata as $v){
                    if(strpos($v,'|'))
                        list($k,$v) = explode('|',$v,2);
                    else
                        $k = $v;

                    $selected = isset($_GET[$postfield]) && $_GET[$postfield] == $k ? ' selected ' : ' ';
                    $dispalydata .='<option value="'.$k.'" '.$selected.'>'.$v.'</option>';
                }
                $dispalydata .='</select>';

            } //old end

        }

        if($postfield == 'bathrooms_min'){

            $postdata = explode(',', $postdata);
            if( isset($search_typee) && $search_typee == 'b' ){ //new start

                $dispalydata .='<div class="bathlist_maindv">';
                foreach ($postdata as $v){
                    if(strpos($v,'|'))
                        list($k,$v) = explode('|',$v,2);
                    else
                        $k = $v;

                    $selected = isset($_GET[$postfield]) && $_GET[$postfield] == $k ? ' checked ' : ' ';

                    $dispalydata .='<label class="bathlist_label" for="bath_'.$k.'">
                            <input type="radio" '.$selected.' name="bathrooms_min" class="bathlist" value="'.$k.'" id="bath_'.$k.'">
                            <span>'.$v.'</span>
                        </label>';

                }
                $dispalydata .='</div>';

            } //new end
            else { //old start

                $dispalydata .='<select name="bathrooms_min" class="bathlist">
                <option value="">'.$postlabel.'</option>';
                foreach ($postdata as $v){
                    if(strpos($v,'|'))
                        list($k,$v) = explode('|',$v,2);
                    else
                        $k = $v;
                    $selected = isset($_GET[$postfield]) && $_GET[$postfield] == $k ? ' selected ' : ' ';
                    $dispalydata .='<option value="'.$k.'" '.$selected.'>'.$v.'</option>';
                }
                $dispalydata .='</select>';

            } //old end

        }

        if($postfield == 'bathrooms_max'){

            $postdata = explode(',', $postdata);
            if( isset($search_typee) && $search_typee == 'b' ){ //new start

                $dispalydata .='<div class="bathlist_maindv">';
                foreach ($postdata as $v){
                    if(strpos($v,'|'))
                        list($k,$v) = explode('|',$v,2);
                    else
                        $k = $v;

                    $selected = isset($_GET[$postfield]) && $_GET[$postfield] == $k ? ' checked ' : ' ';

                    $dispalydata .='<label class="bathlist_label" for="bath_'.$k.'">
                            <input type="radio" '.$selected.' name="bathrooms_max" class="bathlist" value="'.$k.'" id="bath_'.$k.'">
                            <span>'.$v.'</span>
                        </label>';

                }
                $dispalydata .='</div>';

            } //new end
            else { //old start

                $dispalydata .='<select name="bathrooms_max" class="bathlist">
                <option value="">'.$postlabel.'</option>';
                foreach ($postdata as $v){
                    if(strpos($v,'|'))
                        list($k,$v) = explode('|',$v,2);
                    else
                        $k = $v;
                    $selected = isset($_GET[$postfield]) && $_GET[$postfield] == $k ? ' selected ' : ' ';
                    $dispalydata .='<option value="'.$k.'" '.$selected.'>'.$v.'</option>';
                }
                $dispalydata .='</select>';

            } //old end

        }

        if($postfield == 'build_size_min'){
        // if($postfield == 'build_size_min' && !empty($postdata)){

            $postdata = explode(',', $postdata);
            if( isset($search_typee) && $search_typee == 'b' ){ //new start

                $selected_build_size_min = ( isset($_GET['build_size_min']) && !empty($_GET['build_size_min']) ) ? $_GET['build_size_min'] : "";
                $dispalydata .= '<input type="text" id="build_size_min" name="build_size_min" value="'.$selected_build_size_min.'" placeholder="'.$postlabel.'">';

            } //new end
            else { //old start

                $dispalydata .='<select id="build_size_min" name="build_size_min">
                <option value="">'.$postlabel.'</option>';
                if( !empty($postdata) ){
                    foreach ($postdata as $k){
                        // $v = number_format($k, 0, '',$atts['thousands']);
                        $v = ( is_numeric($atts['thousands']) ) ? number_format($k, 0, '', $atts['thousands']) : $atts['thousands'];
                        $selected = isset($_GET[$postfield]) && $_GET[$postfield] == $k ? ' selected ' : ' ';
                        $dispalydata .='<option value="'.$k.'" '.$selected.'>'.$v.'</option>';
                    }
                }
                $dispalydata .='</select>';

            } //old end

        }

        if($postfield == 'build_size_max'){
        // if($postfield == 'build_size_max' && !empty($postdata)){

            $postdata = explode(',', $postdata);
            if( isset($search_typee) && $search_typee == 'b' ){ //new start

                $selected_build_size_max = ( isset($_GET['build_size_max']) && !empty($_GET['build_size_max']) ) ? $_GET['build_size_max'] : "";
                $dispalydata .= '<input type="text" id="build_size_max" name="build_size_max" value="'.$selected_build_size_max.'" placeholder="'.$postlabel.'">';

            } //new end
            else { //old start

                $dispalydata .='<select id="build_size_max" name="build_size_max">
                <option value="">'.$postlabel.'</option>';
                if( !empty($postdata) ){
                    foreach ($postdata as $k){
                        $v = number_format((int)$k, 0, '',$atts['thousands']);
                        $selected = isset($_GET[$postfield]) && $_GET[$postfield] == $k ? ' selected ' : ' ';
                        $dispalydata .='<option value="'.$k.'" '.$selected.'>'.$v.'</option>';
                    }
                }
                $dispalydata .='</select>';

            } //old end

        }

        if($postfield == 'plot_size_min'){
        // if($postfield == 'plot_size_min' && !empty($postdata)){

            $postdata = explode(',', $postdata);
            if( isset($search_typee) && $search_typee == 'b' ){ //new start

                $selected_plot_size_min = ( isset($_GET['plot_size_min']) && !empty($_GET['plot_size_min']) ) ? $_GET['plot_size_min'] : "";
                $dispalydata .= '<input type="text" id="plot_size_min" name="plot_size_min" value="'.$selected_plot_size_min.'" placeholder="'.$postlabel.'">';

            } //new end
            else { //old start

                $dispalydata .='<select id="plot_size_min" name="plot_size_min">
                <option value="">'.$postlabel.'</option>';
                if( !empty($postdata) ){
                    foreach ($postdata as $k){
                        $v = number_format((int)$k, 0, '',$atts['thousands']);
                        $selected = isset($_GET[$postfield]) && $_GET[$postfield] == $k ? ' selected ' : ' ';
                        $dispalydata .='<option value="'.$k.'" '.$selected.'>'.$v.'</option>';
                    }
                }
                $dispalydata .='</select>';

            } //old end
            
        }
        if($postfield == 'plot_size_max'){
        // if($postfield == 'plot_size_max' && !empty($postdata)){

            $postdata = explode(',', $postdata);
            if( isset($search_typee) && $search_typee == 'b' ){ //new start

                $selected_plot_size_max = ( isset($_GET['plot_size_max']) && !empty($_GET['plot_size_max']) ) ? $_GET['plot_size_max'] : "";
                $dispalydata .= '<input type="text" id="plot_size_max" name="plot_size_max" value="'.$selected_plot_size_max.'" placeholder="'.$postlabel.'">';

            } //new end
            else { //old start

                $dispalydata .='<select id="plot_size_max" name="plot_size_max">
                <option value="">'.$postlabel.'</option>';
                if( !empty($postdata) ){
                    foreach ($postdata as $k){
                        $v = number_format((int)$k, 0, '',$atts['thousands']);
                        $selected = isset($_GET[$postfield]) && $_GET[$postfield] == $k ? ' selected ' : ' ';
                        $dispalydata .='<option value="'.$k.'" '.$selected.'>'.$v.'</option>';
                    }
                }
                $dispalydata .='</select>';

            } //old end

        }

        if($postfield == 'terrace_size_min'){
        // if($postfield == 'terrace_size_min' && !empty($postdata)){

		    $postdata = explode(',', $postdata);
            $postdata=  array_filter($postdata);
            if( isset($search_typee) && $search_typee == 'b' ){ //new start

                $selected_terrace_size_min = ( isset($_GET['terrace_size_min']) && !empty($_GET['terrace_size_min']) ) ? $_GET['terrace_size_min'] : "";
                $dispalydata .= '<input type="text" id="terrace_size_min" name="terrace_size_min" value="'.$selected_terrace_size_min.'" placeholder="'.$postlabel.'">';

            } //new end
            else { //old start

                $dispalydata .='<select id="terrace_size_min" name="terrace_size_min">
                <option value="">'.$postlabel.'</option>';
                if( !empty($postdata) ){
                    foreach ($postdata as $k){
                        $v = number_format((int)$k, 0, '',$atts['thousands']);
                        $selected = isset($_GET[$postfield]) && $_GET[$postfield] == $k ? ' selected ' : ' ';
                        $dispalydata .='<option value="'.$k.'" '.$selected.'>'.$v.'</option>';
                    }
                }
                $dispalydata .='</select>';

            } //old end

		}
        if($postfield == 'terrace_size_max'){
        // if($postfield == 'terrace_size_max' && !empty($postdata)){

            $postdata = explode(',', $postdata);
            if( isset($search_typee) && $search_typee == 'b' ){ //new start

                $selected_terrace_size_max = ( isset($_GET['terrace_size_max']) && !empty($_GET['terrace_size_max']) ) ? $_GET['terrace_size_max'] : "";
                $dispalydata .= '<input type="text" id="terrace_size_max" name="terrace_size_max" value="'.$selected_terrace_size_max.'" placeholder="'.$postlabel.'">';

            } //new end
            else { //old start

                $dispalydata .='<select id="terrace_size_max" name="terrace_size_max">
                <option value="">'.$postlabel.'</option>';
                if( !empty($postdata) ){
                    foreach ($postdata as $k){
                        $v = number_format((int)$k, 0, '',$atts['thousands']);
                        $selected = isset($_GET[$postfield]) && $_GET[$postfield] == $k ? ' selected ' : ' ';
                        $dispalydata .='<option value="'.$k.'" '.$selected.'>'.$v.'</option>';
                    }
                }
                $dispalydata .='</select>';

            } //old end

        }

        if($postfield == 'list_price_min' && !empty($postdata)){

            if( !isset($_GET['list_price_min']) || empty($_GET['list_price_min']) ){
                $_GET['list_price_min'] = ( isset($sselected[0]) && !empty($sselected[0]) ) ? $sselected[0] : $sselected;
            }

            $postdata = explode(',', $postdata);
			$x= 1;
			$length = count($postdata);

            if( isset($search_typee) && $search_typee == 'b' ){ //new start

                $dispalydata .='<div class="min_pricelist_maindv"><h5>'.$postlabel.'</h5>';
                foreach ($postdata as $k){
                    
                    $v = number_format($k, 0, '',$atts['thousands']);
                    if($x === $length){
                     $v = $v.'+'; 
                    }
                    else{$v = $v;}
                    
                    $selected = ' ';
                    if( isset($_GET['list_price_min']) && $_GET['list_price_min'] == $k ){
                    // if( isset($_GET['list_price_min']) && ( $_GET['list_price_min'] == $k || in_array($k, $_GET['list_price_min']) ) ){
                        $selected = ' checked ';
                    }

                    $dispalydata .='<label class="min_pricelist_label" for="price_min_'.$k.'">
                            <input type="radio" '.$selected.' name="list_price_min" class="list_price_min" value="'.$k.'" id="price_min_'.$k.'">
                            <span>'.sprintf($atts['format'],$v).'</span>
                        </label>';

                    $x++;
                }
                $dispalydata .='</div>';
            
            } //new end
            else { //old start

                $dispalydata .='<select id="list_price_min" name="list_price_min">
                    <option value="">'.$postlabel.'</option>';
                    foreach ($postdata as $k){
                        
                        $v = number_format($k, 0, '',$atts['thousands']);
                        if($x === $length){
                         $v = $v.'+'; 
                        }
                        else{$v = $v;}
                        
                        $selected = ' ';
                        if( isset($_GET['list_price_min']) && $_GET['list_price_min'] == $k ){
                        // if( isset($_GET['list_price_min']) && ( $_GET['list_price_min'] == $k ) ){
                            $selected = ' selected ';
                        }

                        $dispalydata .='<option value="'.$k.'" '.$selected.'>'.sprintf($atts['format'],$v).'</option>';
                        $x++;
                    }
                $dispalydata .='</select>';

            } //old end

        }

        if($postfield == 'list_price_max' && !empty($postdata)){

            if( !isset($_GET['list_price_max']) || empty($_GET['list_price_max']) ){
                $_GET['list_price_max'] = ( isset($sselected[0]) && !empty($sselected[0]) ) ? $sselected[0] : $sselected;
            }

            $postdata = explode(',', $postdata);
			$x= 1;
			$length = count($postdata);

            if( isset($search_typee) && $search_typee == 'b' ){ //new start

                $dispalydata .='<div class="max_pricelist_maindv"><h5>'.$postlabel.'</h5>';
                foreach ($postdata as $k){
                    
                    $v = number_format($k, 0, '',$atts['thousands']);
                    if($x === $length){
                     $v = $v.'+'; 
                    }
                    else{$v = $v;}
                    
                    $selected = ' ';
                    if( isset($_GET['list_price_max']) && $_GET['list_price_max'] == $k ){
                    // if( isset($_GET['list_price_max']) && ( $_GET['list_price_max'] == $k || in_array($k, $_GET['list_price_max']) ) ){
                        $selected = ' checked ';
                    }

                    $dispalydata .='<label class="max_pricelist_label" for="price_max_'.$k.'">
                            <input type="radio" '.$selected.' name="list_price_max" class="list_price_max" value="'.$k.'" id="price_max_'.$k.'">
                            <span>'.sprintf($atts['format'],$v).'</span>
                        </label>';

                    $x++;
                }
                $dispalydata .='</div>';

            } //new end
            else { //old start

                $dispalydata .='<select id="list_price_max" name="list_price_max">
                    <option value="">'.$postlabel.'</option>';
                    foreach ($postdata as $k){
                        
                        $v = number_format($k, 0, '',$atts['thousands']);
                        if($x === $length){
                         $v = $v.'+'; 
                        }
                        else{$v = $v;}
                        
                        $selected = ' ';
                        if( isset($_GET['list_price_max']) && $_GET['list_price_max'] == $k ){
                        // if( isset($_GET['list_price_max']) && ( $_GET['list_price_max'] == $k ) ){
                            $selected = ' selected ';
                        }
                        
                        $dispalydata .='<option value="'.$k.'" '.$selected.'>'.sprintf($atts['format'],$v).'</option>';
                        $x++;
                    }
                $dispalydata .='</select>';

            } //old end

        }

        if($postfield == 'list_price_min_ajax' && !empty($postdata)) {

            $postdata = explode(',', $postdata);
			$x= 1;
			$length = count($postdata);

            if( isset($search_typee) && $search_typee == 'b' ){ //new start

                foreach ($postdata as $k){
                    $v = number_format($k, 0, '',$atts['thousands']);
                    if($x === $length){
                     $v = $v.'+'; 
                    }
                    else{$v = $v;}
                    $selected = isset($_GET[$postfield]) && $_GET[$postfield] == $k ? ' checked ' : ' ';

                    $dispalydata .= '<label class="min_pricelist_label" for="price_min_'.$k.'">
                            <input type="radio" '.$selected.' name="list_price_min" class="list_price_min" onchange="updatelabels_price()" value="'.$k.'" id="price_min_'.$k.'">
                            <span>'.sprintf($atts['format'],$v).'</span>
                        </label>';

                    $x++;
                }

            } //new end
            else { //old start

                $dispalydata .='<option value="">'.$postlabel.'</option>';
                foreach ($postdata as $k){
                    $v = number_format($k, 0, '',$atts['thousands']);
    				if($x === $length){
                     $v = $v.'+'; 
                    }
    				else{$v = $v;}
                    $selected = isset($_GET[$postfield]) && $_GET[$postfield] == $k ? ' selected ' : ' ';
                    $dispalydata .='<option value="'.$k.'" '.$selected.'>'.sprintf($atts['format'],$v).'</option>';
    				$x++;
                }

            } //old end

        }

        if($postfield == 'list_price_max_ajax' && !empty($postdata)){

            $postdata = explode(',', $postdata);
			$x= 1;
			$length = count($postdata);

            if( isset($search_typee) && $search_typee == 'b' ){ //new start

                foreach ($postdata as $k){
                    $v = number_format($k, 0, '',$atts['thousands']);
                    if($x === $length){
                     $v = $v.'+'; 
                    }
                    else{$v = $v;}
                    $selected = isset($_GET[$postfield]) && $_GET[$postfield] == $k ? ' checked ' : ' ';

                    $dispalydata .='<label class="max_pricelist_label" for="price_max_'.$k.'">
                            <input type="radio" '.$selected.' name="list_price_max" class="list_price_max" onchange="updatelabels_price()" value="'.$k.'" id="price_max_'.$k.'">
                            <span>'.sprintf($atts['format'],$v).'</span>
                        </label>';

                    $x++;
                }

            } //new end
            else { //old start

                $dispalydata .='<option value="">'.$postlabel.'</option>';
                foreach ($postdata as $k){
                    $v = number_format($k, 0, '',$atts['thousands']);
    				if($x === $length){
                     $v = $v.'+'; 
                    }
    				else{$v = $v;}
                    $selected = isset($_GET[$postfield]) && $_GET[$postfield] == $k ? ' selected ' : ' ';
                    $dispalydata .='<option value="'.$k.'" '.$selected.'>'.sprintf($atts['format'],$v).'</option>';
    				$x++;
                }

            } //old end

        }

        if($postfield == 'order' && !empty($postdata)) {

            if( str_contains($postlabel, "|") ){ //

                $dispalydata .='<select name="'.$postfield.'" onchange="if (jQuery(this).parent(\'form\').hasClass(\'autosubmit\')) { jQuery(this).parent(\'form\').submit(); }">
                    <option value="">'.$postdata.'</option>';
                    $postlabel_exp = explode(",", $postlabel);
                    foreach ($postlabel_exp as $v) {
                        if(strpos($v,'|'))
                            list($k,$v) = explode('|',$v,2);
                        else
                            $k = $v;

                        $selected = isset($_GET[$postfield]) && $_GET[$postfield] == $k ? ' selected ' : ' ';
                        $dispalydata .='<option value="'.$k.'" '.$selected.'>'.$v.'</option>';
                    }
                $dispalydata .='</select>';

            } else { //

                $postdata = explode(',', $postdata);
                $dispalydata .='<select name="'.$postfield.'" onchange="if (jQuery(this).parent(\'form\').hasClass(\'autosubmit\')) { jQuery(this).parent(\'form\').submit(); }">
                    <option value="">'.$postlabel.'</option>';
                    foreach ($postdata as $v) {
                        if(strpos($v,'|'))
                            list($k,$v) = explode('|',$v,2);
                        else
                            $k = $v;

                        $selected = isset($_GET[$postfield]) && $_GET[$postfield] == $k ? ' selected ' : ' ';
                        $dispalydata .='<option value="'.$k.'" '.$selected.'>'.$v.'</option>';
                    }
                $dispalydata .='</select>';

            } //

        }

        if($postfield == 'golf_holes'){
            $postdata = explode(',', $postdata);
            $dispalydata .='<select name="'.$postfield.'">
                <option value="">'.$postlabel.'</option>';
                foreach ($postdata as $v) {
                    if(strpos($v,'|'))
                        list($k,$v) = explode('|',$v,2);
                    else
                        $k = $v;

                    $selected = isset($_GET[$postfield]) && $_GET[$postfield] == $k ? ' selected ' : ' ';
                    $dispalydata .='<option value="'.$k.'" '.$selected.'>'.$v.'</option>';
                }
            $dispalydata .='</select>';
        }

        if( $postfield == 'search_location' ){

            $searched_loc_name = '';
            $searched_loc_id = ( ( isset($_GET['location']) && !empty($_GET['location']) ) ? implode(",", $_GET['location']) : "" );
            if( !empty($searched_loc_id) ){
                $searched_loc = get_specific_location($searched_loc_id);
                $searched_loc_name = ( isset($searched_loc[0]['name']) && !empty($searched_loc[0]['name']) ) ? $searched_loc[0]['name'] : "";
            }

            $c .= '<div class="dh-search-field-main">
                <div class="dh-search-field">
                    <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg" class="text-ocean-100 pointer-events-none absolute left-3 top-1/2 m-auto -translate-y-1/2 transform"><path d="M3.2267 13.1308C4.01016 14.9742 5.49385 16.431 7.35137 17.1805C9.20889 17.9301 11.2881 17.911 13.1316 17.1276C14.975 16.3441 16.4318 14.8604 17.1813 13.0029C17.9309 11.1454 17.9118 9.06617 17.1284 7.2227C16.3449 5.37922 14.8612 3.92248 13.0037 3.17294C11.1462 2.42339 9.06697 2.44244 7.2235 3.2259C5.38003 4.00936 3.92328 5.49305 3.17374 7.35057C2.42419 9.20809 2.44325 11.2873 3.2267 13.1308V13.1308Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><path d="M15.5175 15.5166L21.375 21.3749" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                    <input type="text" class="search_location_field" placeholder="'.$postlabel.'" value="'.$searched_loc_name.'">
                    <input type="hidden" class="search_location_field_hidden" name="location[]" value="'.$searched_loc_id.'">
                    <input type="hidden" class="search_location_field_hidden" name="search_location_1" value="'.$searched_loc_id.'">
                </div>
                <div class="searched_locations_div"></div>
            </div>';

        }

        if($postfield == 'reset'){
            $dispalydata .= '<input type="reset" value="'.$atts['label'].'" class="'.$atts['class'].' inmoReset" />';
        }
    
        if($postfield == 'submit'){
            $dispalydata .= '<input type="submit" id="submit" data-label="'.$atts['label'].'" value="'.$atts['label'].'" class="'.$atts['class'].' inmoSubmit" />';
        }

        $dispalydata.= '<input type="hidden" class="slug" value="search"/>';
        $dispalydata .= $script;

        return $dispalydata;

    }

    private static function getDictionary(){
        return array(
            'area' => __('Area','inmolink'),
            'sublocation' => __('Sublocation','inmolink'),
            'n_selected' => __('#selected','inmolink'),
            'n_selected' => __('#selected','inmolink'),
            'loading' => __('Loading ...','inmolink'),
            'ajaxurl' => admin_url('admin-ajax.php')
        );
    }
 

    public function shortcode($atts) {

		$defaults = array(
			'levels'  => 1,
			'id'      => 'search_location',
			'class'   => 'search_location',
			'label'   => '',
			'parent'  => '',
            'selected' => ''
		);
        $lang = '';
        $ssselected = ( isset($atts['selected']) && !empty($atts['selected']) ) ? explode(",", $atts['selected']) : [];
        if( !isset($_GET['location']) || empty($_GET['location']) ){
            $_GET['location'] = $ssselected;
        }
        // var_dump($_GET['location']);

        $search_typee = ( isset($atts['search_typee']) && !empty($atts['search_typee']) ) ? $atts['search_typee'] : "";

		$atts = shortcode_atts($defaults, $atts);
		$dictionary = self::getDictionary();
		$levels = $atts['levels'];
		$fid = $atts['id'];
		$class = $atts['class'];
		$label = $atts['label'];
		$parent_slug = $atts['parent'];
		$multiple = in_array('multiselect',$atts) ? ' multiple ' : '';

		if($parent_slug && $parent = getlocations( '', $parent_slug )){
			$parent_id = $parent['id'];
		}
		else{
			$parent_id = 0;
		}

	    $return = '';

        $inmolink_options = get_option('inmolink_option_name');
        $show_sequence_location= ( isset($inmolink_options['show_sequence_location']) ) ? $inmolink_options['show_sequence_location'] : "alphabetical";

        $selected_listing_type = ( isset($_GET['listing_type']) && !empty(trim($_GET['listing_type'])) ) ? $_GET['listing_type'] : 'resale';

        if( isset($search_typee) && $search_typee == 'b' ){ //new start

            $inmolink_options = get_option('inmolink_option_name');
            $show_areas_as_main=( isset($inmolink_options['show_areas_as_main']) ) ? $inmolink_options['show_areas_as_main'] : "no";
            
            if( $show_areas_as_main == 'yes' ){
                $all_loc = getlocations('area');
            } else {
                $all_loc = getlocations('municipality');
            }
            $return .= '<div class="main_loc_search">
                <input type="search" id="loc_search" placeholder="Search here.. " class="c_searchfield">
                <select name="search_location_1" id="search_location_1" style="display:none;">
                    <option value="0">Areas</option>';

                    $mnlcc = [];
                    foreach( $all_loc as $loc ){
                        $parentt = $loc['id'];
                        
                        $tt_count = '';
                        if( isset( $loc['counts'][$selected_listing_type] ) && !empty(trim($loc['counts'][$selected_listing_type])) ){
                            $tt_count = $loc['counts'][$selected_listing_type];
                        }
                        $sblcc = [];
                        if( isset($loc['counts']) && isset($selected_listing_type) && !empty(trim($selected_listing_type)) && ( !empty(trim($tt_count)) && $tt_count > 0 ) ){

                            $mnlcc[ $loc['name'] ] = '<option value="'.$loc['id'].'">'.str_replace("(Municipality)", "", $loc['name']).'</option>';

                            if( $show_areas_as_main == 'yes' ){
                                $sub_loc = getlocations( 'municipality', $parentt );
                            } else {
                                $sub_loc = getlocations( 'city', $parentt );
                            }

                            $sblcc = [];
                            foreach( $sub_loc as $sloc ){

                                $stt_count = '';
                                if( isset( $sloc['counts'][$selected_listing_type] ) && !empty(trim($sloc['counts'][$selected_listing_type])) ){
                                    $stt_count = $sloc['counts'][$selected_listing_type];
                                }
                                if( isset($sloc['counts']) && isset($selected_listing_type) && !empty(trim($selected_listing_type)) ){
                                    if ( !empty(trim($stt_count)) && $stt_count > 0 ){

                                        $sblcc[ $sloc['name'] ] = '<option value="'.$sloc['id'].'">'.str_replace("(Municipality)", "", $sloc['name']).'</option>';

                                    }

                                } else {
                                    $sblcc[ $sloc['name'] ] = '<option value="'.$sloc['id'].'">'.str_replace("(Municipality)", "", $sloc['name']).'</option>';
                                }

                            }

                        } else {

                            $mnlcc[ $loc['name'] ] = '<option value="'.$loc['id'].'">'.str_replace("(Municipality)", "", $loc['name']).'</option>';

                            if( $show_areas_as_main == 'yes' ){
                                $sub_loc = getlocations( 'municipality', $parentt );
                            } else {
                                $sub_loc = getlocations( 'city', $parentt );
                            }

                            $sblcc = [];
                            foreach( $sub_loc as $sloc ){

                                $stt_count = '';
                                if( isset( $sloc['counts'][$selected_listing_type] ) && !empty(trim($sloc['counts'][$selected_listing_type])) ){
                                    $stt_count = $sloc['counts'][$selected_listing_type];
                                }
                                if( isset($sloc['counts']) && isset($selected_listing_type) && !empty(trim($selected_listing_type)) ){
                                    if( !empty(trim($stt_count)) && $stt_count > 0 ){
                                    
                                        $sblcc[ $sloc['name'] ] = '<option value="'.$sloc['id'].'">'.str_replace("(Municipality)", "", $sloc['name']).'</option>';

                                    }

                                } else {
                                    $sblcc[ $sloc['name'] ] = '<option value="'.$sloc['id'].'">'.str_replace("(Municipality)", "", $sloc['name']).'</option>';
                                }

                            }
                            
                        }
                        if($show_sequence_location == 'alphabetical'){
                            ksort($sblcc);
                        }
                        $mnlcc[ $loc['name'] ] .= ( is_array($sblcc) && count($sblcc) > 0 ) ? implode(" ", $sblcc) : "";

                    }

                    if($show_sequence_location == 'alphabetical'){
                        ksort($mnlcc);
                    }  

                    $return .= ( is_array($mnlcc) && count($mnlcc) > 0 ) ? implode(" ", $mnlcc) : "";

                $return .= '</select>
            </div>
            <div class="main_loc_div loc_search_sec">';
            $chkmnlc = [];
            foreach( $all_loc as $loc ){

                $selected_parent_loc = '';
                if(isset($_GET['location']) && is_array($_GET['location']) && in_array($loc['id'],$_GET['location'])) {
                    $selected_parent_loc = ' checked ';
                }

                $parentt = $loc['id'];
                $tt_count = '';

                if( isset( $loc['counts'][$selected_listing_type] ) && !empty(trim($loc['counts'][$selected_listing_type])) ){
                    $tt_count = $loc['counts'][$selected_listing_type];
                }
                if( isset($loc['counts']) && isset($selected_listing_type) && !empty(trim($selected_listing_type)) && ( !empty(trim($tt_count)) && $tt_count > 0 ) ){

                    $chkmnlc[ $loc['name'] ] = '<div class="main_loc_label mnlabel">
                        <input type="checkbox" name="location[]" '.$selected_parent_loc.' id="main_'.$loc['id'].'" value="'.$loc['id'].'">
                        <span class="title">'.str_replace("(Municipality)", "", $loc['name']).'</span>
                        <span class="toggle" onclick="jQuery(\'.sub_loc_div_'.$loc['id'].'\').slideToggle();">+</span>
                    </div>';
                    
                    $chkmnlc[ $loc['name'] ] .= '<div class="sub_loc_div sub_loc_div_'.$loc['id'].'" style="display:none;">';
                        
                        if( $show_areas_as_main == 'yes' ){
                            $sub_loc = getlocations( 'municipality', $parentt );
                        } else {
                            $sub_loc = getlocations( 'city', $parentt );
                        }

                        $chksblc = [];
                        foreach( $sub_loc as $sloc ){

                            $selected_child_loc = '';
                            if(isset($_GET['location']) && is_array($_GET['location']) && in_array($sloc['id'],$_GET['location'])) {
                                $selected_child_loc = ' checked ';
                            }

                            $sub_tt_count = '';
                            if( isset( $styp['counts'][$selected_listing_type] ) && !empty(trim($styp['counts'][$selected_listing_type])) ){
                                $sub_tt_count = $styp['counts'][$selected_listing_type];
                            }
                            if( isset($styp['counts']) && isset($selected_listing_type) && !empty(trim($selected_listing_type))  ){
                                if( !empty(trim($sub_tt_count)) && $sub_tt_count > 0 ){

                                    $chksblc[ $sloc['name'] ] = '<div class="sub_loc_label mnlabel">
                                        <input type="checkbox" name="location[]" '.$selected_child_loc.' id="sub_'.$sloc['id'].'" value="'.$sloc['id'].'">
                                        <span class="title">'.str_replace("(Municipality)", "", $sloc['name']).'</span>
                                    </div>';

                                }

                            } else {

                                $chksblc[ $sloc['name'] ] = '<div class="sub_loc_label mnlabel">
                                    <input type="checkbox" name="location[]" '.$selected_child_loc.' id="sub_'.$sloc['id'].'" value="'.$sloc['id'].'">
                                    <span class="title">'.str_replace("(Municipality)", "", $sloc['name']).'</span>
                                </div>';
                                
                            }

                        }

                        if($show_sequence_location == 'alphabetical'){
                            ksort($chksblc);
                        }

                        $chkmnlc[ $loc['name'] ] .= ( is_array($chksblc) && count($chksblc) > 0 ) ? implode(" ", $chksblc) : "";

                    $chkmnlc[ $loc['name'] ] .= '</div>';

                } else {

                    $chkmnlc[ $loc['name'] ] = '<div class="main_loc_label mnlabel">
                        <input type="checkbox" name="location[]" '.$selected_parent_loc.' id="main_'.$loc['id'].'" value="'.$loc['id'].'">
                        <span class="title">'.str_replace("(Municipality)", "", $loc['name']).'</span>
                        <span class="toggle" onclick="jQuery(\'.sub_loc_div_'.$loc['id'].'\').slideToggle();">+</span>
                    </div>';
                    
                    $chkmnlc[ $loc['name'] ] .= '<div class="sub_loc_div sub_loc_div_'.$loc['id'].'" style="display:none;">';
                        
                        if( $show_areas_as_main == 'yes' ){
                            $sub_loc = getlocations( 'municipality', $parentt );
                        } else {
                            $sub_loc = getlocations( 'city', $parentt );
                        }

                        $chksblc = [];
                        foreach( $sub_loc as $sloc ){

                            $selected_child_loc = '';
                            if(isset($_GET['location']) && is_array($_GET['location']) && in_array($sloc['id'],$_GET['location'])) {
                                $selected_child_loc = ' checked ';
                            }

                            $sub_tt_count = '';
                            if( isset( $styp['counts'][$selected_listing_type] ) && !empty(trim($styp['counts'][$selected_listing_type])) ){
                                $sub_tt_count = $styp['counts'][$selected_listing_type];
                            }
                            if( isset($styp['counts']) && isset($selected_listing_type) && !empty(trim($selected_listing_type)) ){
                                if( !empty(trim($sub_tt_count)) && $sub_tt_count > 0 ){

                                    $chksblc[ $sloc['name'] ] = '<div class="sub_loc_label mnlabel">
                                        <input type="checkbox" name="location[]" '.$selected_child_loc.' id="sub_'.$sloc['id'].'" value="'.$sloc['id'].'">
                                        <span class="title">'.str_replace("(Municipality)", "", $sloc['name']).'</span>
                                    </div>';

                                }
                                
                            } else {

                                $chksblc[ $sloc['name'] ] = '<div class="sub_loc_label mnlabel">
                                    <input type="checkbox" name="location[]" '.$selected_child_loc.' id="sub_'.$sloc['id'].'" value="'.$sloc['id'].'">
                                    <span class="title">'.str_replace("(Municipality)", "", $sloc['name']).'</span>
                                </div>';
                                
                            }

                        }
                        if($show_sequence_location == 'alphabetical'){
                            ksort($chksblc);
                        }

                        $chkmnlc[ $loc['name'] ] .= ( is_array($chksblc) && count($chksblc) > 0 ) ? implode(" ", $chksblc) : "";

                    $chkmnlc[ $loc['name'] ] .= '</div>';
                    
                }

            }

            if($show_sequence_location == 'alphabetical'){
                ksort($chkmnlc);
            }

            $return .= ( is_array($chkmnlc) && count($chkmnlc) > 0 ) ? implode(" ", $chkmnlc) : "";

            $return .= '</div>';

        } //new end
        else { //old start

            $return .= '<select multiple class="hidden" style="display:none" name="location[]" />';

                // $selectedArea = '';
                // if($parent_slug && $parents = getlocations( '', $parent_slug )){
                //     $selectedArea = $parents['id'];
                //     $return .= '<option value="'.$parents['id'].'" selected>'.$parents['id'].'</option>';
                // }

                if(isset($_GET['location'])){
                    foreach($_GET['location'] as $v){
                        $return .= '<option value="'.$v.'" selected>'.$v.'</option>';
                    }
                }

            $return .= '</select>';
            
            // for($i=1 ; $i<=$levels ; $i++) {

            //     $name = $fid.'_'.$i;
            //     $id = $fid.'_'.$i;
            //     $class_i = $class . ' ' .$class .'_'.$i;
                
            //     $langs = explode("_", get_locale())[0];
                
            //     global $wpdb;

            //     $area[] = ( !empty(getlabels('property_detail_area')) ) ? getlabels('property_detail_area') : "";
            //     $sublocation[] = ( !empty(getlabels('property_detail_sublocation')) ) ? getlabels('property_detail_sublocation') : "";

            //     $areas = array_unique($area);
            //     $sublocations = array_unique($sublocation);
            //     $dictionary['area'] = implode(',',$areas);
            //     $dictionary['sublocation'] = implode(',',$sublocations);
            //     if(isset($_GET[$fid.'_'.($i-1)])){
            //         $get_location = $_GET[$fid.'_'.($i-1)];
            //     }
            //     else{
            //         $get_location = '';
            //     }


            //     if($i == 1 || $parent_id = $get_location) {
            //         $show_option_none = ($i==1) ? $dictionary['area'] : $dictionary['sublocation'];
            //         //ARJUN
            //         $return.= wp_dropdown_categories(array(
            //             'taxonomy'          => 'locations',
            //             'hierarchical'      => true,
            //             'depth'             => (int)($i!=$levels), //depth 0 will display the whole rest of the tree if reached final location
            //             'name'              => $name,
            //             'orderby'           => 'name',
            //             'order'             => 'ASC',
            //             'class'             => $class_i,
            //             'hide_empty'        => false,
            //             'selected'          => isset($_REQUEST[$name]) ? $_REQUEST[$name] : $selectedArea,
            //             'echo'              => false,
            //             'show_option_none'  => $show_option_none,
            //             'option_none_value' => /* isset($_GET[$fid.'_'.($i-1)]) ? $_GET[$fid.'_'.($i-1)] : ''*/ '0' ,
            //             'child_of'          => $parent_id,
            //             'value_field'       => 'term_id',
            //             'multiple'          => ($i == $levels), //send true for multiselect else - ($i == $levels)
            //         ));
            //     }
            //     elseif($i == $levels && $selectedArea !='') {
            //         $show_option_none = ($i==1) ? $dictionary['area'] : $dictionary['sublocation'];
            //         //ARJUN
            //         $return.= wp_dropdown_categories(array(
            //             'taxonomy'          => 'locations',
            //             'hierarchical'      => true,
            //             'depth'             => (int)($i!=$levels), //depth 0 will display the whole rest of the tree if reached final location
            //             'name'              => $name,
            //             'orderby'           => 'name',
            //             'order'             => 'ASC',
            //             'class'             => $class_i,
            //             'hide_empty'        => false,
            //             'selected'          => isset($_REQUEST[$name]) ? $_REQUEST[$name] : $selectedArea,
            //             'echo'              => false,
            //             'show_option_none'  =>$show_option_none,
            //             'option_none_value' => /* isset($_GET[$fid.'_'.($i-1)]) ? $_GET[$fid.'_'.($i-1)] : ''*/ '0' ,
            //             'child_of'          => $selectedArea,
            //             'value_field'       => 'term_id',
            //             'multiple'          => ($i == $levels), //send true for multiselect else - ($i == $levels)
            //         ));
            //     }
            //     elseif($i == $levels) {
            //         $return.= '<select multiple name="'.$name.'[]" id="'.$name.'" class="'.$class_i.'"  ><option value="0">'.$dictionary['sublocation'].'</option></select>';
            //     }
            //     else {
            //         $return.= '<select name="'.$name.'" id="'.$name.'" class="'.$class_i.'"  ><option value="">'.$dictionary['sublocation'].'</option></select>';
            //     }

            // }

            // $parent_id = $selectedArea;

            $label_2 = ( !empty(getlabels('location')) ) ? getlabels('location') : "Location";
            $label_sub = ( !empty(getlabels('sublocation')) ) ? getlabels('sublocation') : "Sublocation";

            $inmolink_options = get_option('inmolink_option_name');
            $show_areas_as_main=( isset($inmolink_options['show_areas_as_main']) ) ? $inmolink_options['show_areas_as_main'] : "no";
            
            if( $show_areas_as_main == 'yes' ){
                $all_loc = getlocations('area');
            } else {
                $all_loc = getlocations('municipality');
            }
            $return .= '<select name="search_location_1" id="search_location_1" class="search_location search_location_1">
                <option value="">'.$label_2.'</option>';
                $main_arr = [];
                foreach( $all_loc as $loc ){

                    $selected = '';
                    // if( isset($_GET['search_location_1']) && in_array($loc['id'], $_GET['search_location_1']) ){
                    if( isset($_GET['search_location_1']) && $loc['id'] == $_GET['search_location_1'] ){
                        $selected = 'selected';
                    }
                    else if( isset($_GET['location']) && in_array($loc['id'], $_GET['location']) ){
                        $selected = 'selected';
                    }

                    $parentt = $loc['id'];
                    $tt_count = '';
                    if( isset( $loc['counts'][$selected_listing_type] ) && !empty(trim($loc['counts'][$selected_listing_type])) ){
                        $tt_count = $loc['counts'][$selected_listing_type];
                    }
                    if( isset($loc['counts']) && isset($selected_listing_type) && !empty(trim($selected_listing_type)) && ( !empty(trim($tt_count)) && $tt_count > 0 ) ) {

                        $main_arr[ $loc['name'] ] = '<option '.$selected.' class="level-0" value="'.$loc['id'].'">'.str_replace("(Municipality)", "", $loc['name']).'</option>';

                    } else {
                        $main_arr[ $loc['name'] ] = '<option '.$selected.' class="level-0" value="'.$loc['id'].'">'.str_replace("(Municipality)", "", $loc['name']).'</option>';  
                    }

                    // if( $show_areas_as_main == 'yes' ){
                    //     $sub_loc = getlocations( 'municipality', $parentt );
                    // } else {
                    //     $sub_loc = getlocations( 'city', $parentt );
                    // }
                    // foreach( $sub_loc as $sloc ){

                    //     $selected_child = '';
                    //     if( isset($_GET['search_location_1']) && in_array($sloc['id'], $_GET['search_location_1']) ){
                    //         $selected_child = 'selected';
                    //     }

                    //     $return .= '<option '.$selected_child.' class="level-1" value="'.$sloc['id'].'">'.str_replace("(Municipality)", "", $sloc['name']).'</option>';
                    // }
                }

                if($show_sequence_location == 'alphabetical'){
                    ksort($main_arr);
                }

                $return .= ( is_array($main_arr) && count($main_arr) > 0 ) ? implode(" ", $main_arr) : "";
            $return .= '</select>';


            //show sub locations if have parent already selected  - start
            if( isset($_GET['search_location_1']) && !empty(trim($_GET['search_location_1'])) ){
                // foreach($_GET['search_location_1'] as $v){

                    $parent_id = trim($_GET['search_location_1']);
                    
                    $inmolink_options = get_option('inmolink_option_name');
                    $show_areas_as_main=( isset($inmolink_options['show_areas_as_main']) ) ? $inmolink_options['show_areas_as_main'] : "no";

                    $label_sub = ( !empty(getlabels('sublocation')) ) ? getlabels('sublocation') : "Sublocation";

                    if( $show_areas_as_main == 'yes' ){
                        $sub_locations = getlocations('municipality', $parent_id);
                    } else {
                        $sub_locations = getlocations('city', $parent_id);
                    }

                    $return .= '<select multiple name="search_location_2[]" id="search_location_2" class="search_location search_location_2">
                        <option value="">'.$label_sub.'</option>';
                        $arr = [];
                        if( isset($sub_locations) && count($sub_locations) > 0 ){
                            foreach( $sub_locations as $sloc ){

                                if( $parent_id == $sloc['parent_id'] ){

                                    $selected = '';
                                    if( isset($_GET['search_location_2']) && in_array($sloc['id'], $_GET['search_location_2']) ){
                                        $selected = 'selected';
                                    }

                                    // $return .= '<option class="level-0" value="'.$sloc['id'].'">'.$sloc['name'].'</option>';
                                    $tt_count = '';
                                    if( isset( $sloc['counts'][$selected_listing_type] ) && !empty(trim($sloc['counts'][$selected_listing_type])) ){
                                        $tt_count = $sloc['counts'][$selected_listing_type];
                                    }
                                    if( isset($sloc['counts']) && isset($selected_listing_type) && !empty(trim($selected_listing_type)) && ( !empty(trim($tt_count)) && $tt_count > 0 ) ){

                                        $arr[ $sloc['name'] ]  = '<option '.$selected.' class="level-0" value="'.$sloc['id'].'">'.str_replace("(Municipality)", "", $sloc['name']).'</option><><>'.$sloc['id'];

                                    } else {
                                        $arr[ $sloc['name'] ]  = '<option '.$selected.' class="level-0" value="'.$sloc['id'].'">'.str_replace("(Municipality)", "", $sloc['name']).'</option><><>'.$sloc['id'];
                                    }

                                }

                            }
                            if($show_sequence_location == 'alphabetical'){
                                ksort($arr);
                            }
                            // $return .= implode(" ", $arr);

                            $nearr = [];
                            foreach( $arr as $option_id ){
                                $option_id_exp = explode("<><>", $option_id);
                                $return .= $option_id_exp[0];

                                if( $show_areas_as_main == 'yes' ){
                                    $sub_loccc = getlocations( 'city', $option_id_exp[1] );
                                    $citynms = [];
                                    if( isset($sub_loccc) && count($sub_loccc) > 0 ){
                                        foreach( $sub_loccc as $sloccc ){
                                            
                                            if( $option_id_exp[1] == $sloccc['parent_id'] ){

                                                $selected = '';
                                                if( isset($_GET['search_location_2']) && in_array($sloccc['id'], $_GET['search_location_2']) ){
                                                    $selected = 'selected';
                                                }

                                                $citynms[ $sloccc['name'] ] = '<option class="level-1" value="'.$sloccc['id'].'">'.str_replace("(Municipality)", "", $sloccc['name']).'</option>';
                                            }
                                            
                                        }

                                        if($show_sequence_location == 'alphabetical'){
                                            ksort($citynms);
                                        }

                                        $return .= ( is_array($citynms) && count($citynms) > 0 ) ? implode(" ", $citynms) : "";
                                    }
                                }

                            }
                            // $return .= implode(" ", $nearr);
                        }
                    $return .= '</select>';

                // }
            } 
            else if( isset($_GET['location']) && count($_GET['location']) > 0 ){
                // foreach($_GET['location'] as $v){

                    $parent_id = trim($_GET['location'][0]);
                    
                    $inmolink_options = get_option('inmolink_option_name');
                    $show_areas_as_main=( isset($inmolink_options['show_areas_as_main']) ) ? $inmolink_options['show_areas_as_main'] : "no";

                    $label_sub = ( !empty(getlabels('sublocation')) ) ? getlabels('sublocation') : "Sublocation";

                    if( $show_areas_as_main == 'yes' ){
                        $sub_locations = getlocations('municipality', $parent_id);
                    } else {
                        $sub_locations = getlocations('city', $parent_id);
                    }

                    $return .= '<select multiple name="search_location_2[]" id="search_location_2" class="search_location search_location_2">
                        <option value="">'.$label_sub.'</option>';
                        $arr = [];
                        if( isset($sub_locations) && count($sub_locations) > 0 ){
                            foreach( $sub_locations as $sloc ){

                                if( $parent_id == $sloc['parent_id'] ){

                                    $selected = '';
                                    if( isset($_GET['search_location_2']) && in_array($sloc['id'], $_GET['search_location_2']) ){
                                        $selected = 'selected';
                                    }

                                    // $return .= '<option class="level-0" value="'.$sloc['id'].'">'.$sloc['name'].'</option>';
                                    $tt_count = '';
                                    if( isset( $sloc['counts'][$selected_listing_type] ) && !empty(trim($sloc['counts'][$selected_listing_type])) ){
                                        $tt_count = $sloc['counts'][$selected_listing_type];
                                    }
                                    if( isset($sloc['counts']) && isset($selected_listing_type) && !empty(trim($selected_listing_type)) && ( !empty(trim($tt_count)) && $tt_count > 0 ) ){

                                        $arr[ $sloc['name'] ]  = '<option '.$selected.' class="level-0" value="'.$sloc['id'].'">'.str_replace("(Municipality)", "", $sloc['name']).'</option><><>'.$sloc['id'];

                                    } else {
                                        $arr[ $sloc['name'] ]  = '<option '.$selected.' class="level-0" value="'.$sloc['id'].'">'.str_replace("(Municipality)", "", $sloc['name']).'</option><><>'.$sloc['id'];
                                    }

                                }

                            }

                            if($show_sequence_location == 'alphabetical'){
                                ksort($arr);
                            }

                            // $return .= implode(" ", $arr);

                            $nearr = [];
                            foreach( $arr as $option_id ){
                                $option_id_exp = explode("<><>", $option_id);
                                $return .= $option_id_exp[0];

                                if( $show_areas_as_main == 'yes' ){
                                    $sub_loccc = getlocations( 'city', $option_id_exp[1] );
                                    $citynms = [];
                                    if( isset($sub_loccc) && count($sub_loccc) > 0 ){
                                        foreach( $sub_loccc as $sloccc ){
                                            
                                            if( $option_id_exp[1] == $sloccc['parent_id'] ){

                                                $selected = '';
                                                if( isset($_GET['search_location_2']) && in_array($sloccc['id'], $_GET['search_location_2']) ){
                                                    $selected = 'selected';
                                                }

                                                $citynms[ $sloccc['name'] ] = '<option class="level-1" value="'.$sloccc['id'].'">'.str_replace("(Municipality)", "", $sloccc['name']).'</option>';
                                            }
                                            
                                        }

                                        if($show_sequence_location == 'alphabetical'){
                                            ksort($citynms);
                                        }

                                        $return .= ( is_array($citynms) && count($citynms) > 0 ) ? implode(" ", $citynms) : "";
                                    }
                                }

                            }
                            // $return .= implode(" ", $nearr);
                        }
                    $return .= '</select>';

                // }
            } 
            //show sub locations if have parent already selected  - end
            else {

                $return .= '<select data-lbl="'.$label_sub.'" multiple name="search_location_2[]" id="search_location_2" class="search_location search_location_2">
                    <option value="">'.$label_sub.'</option>
                </select>';

            }

        } //old end

		return $return;
	}

    public static function ajax($data) {
		$parent_id = (int)$_POST['parent'];
        /*$args = array(
            'taxonomy'          => 'locations',
            'orderby'           => 'name',
            'order'             => 'ASC',
            'name'              => '',
            'class'             => '',
            'hierarchical'      => true,
            'depth'             => (int)$_POST['depth'], 
            'hide_empty'        => false,
            'child_of'          => (int)$parent_id,
            'value_field'       => 'term_id'
        );
        wp_dropdown_categories($args);*/

        $selected_listing_type = ( isset($_POST['listing_type']) && !empty(trim($_POST['listing_type'])) ) ? $_POST['listing_type'] : '';

        $inmolink_options = get_option('inmolink_option_name');
        $show_areas_as_main=( isset($inmolink_options['show_areas_as_main']) ) ? $inmolink_options['show_areas_as_main'] : "no";
        $show_sequence_location= ( isset($inmolink_options['show_sequence_location']) ) ? $inmolink_options['show_sequence_location'] : "alphabetical";

        $label_sub = ( !empty(getlabels('sublocation')) ) ? getlabels('sublocation') : "Sublocation";

        if( $show_areas_as_main == 'yes' ){
            $sub_locations = getlocations('municipality', $parent_id);
        } else {
            $sub_locations = getlocations('city', $parent_id);
        }

        $return = '<select name="">';
            $arr = [];
            if( isset($sub_locations) && count($sub_locations) > 0 ){
                foreach( $sub_locations as $sloc ){

                    if( $parent_id == $sloc['parent_id'] ){
                        // $return .= '<option class="level-0" value="'.$sloc['id'].'">'.$sloc['name'].'</option>';

                        $tt_count = '';
                        if( isset( $sloc['counts'][$selected_listing_type] ) && !empty(trim($sloc['counts'][$selected_listing_type])) ){
                            $tt_count = $sloc['counts'][$selected_listing_type];
                        }
                        if( isset($sloc['counts']) && isset($selected_listing_type) && !empty(trim($selected_listing_type)) && ( !empty(trim($tt_count)) && $tt_count > 0 ) ){

                            $arr[ $sloc['name'] ]  = '<option class="level-0" value="'.$sloc['id'].'">'.str_replace("(Municipality)", "", $sloc['name']).'</option><><>'.$sloc['id'];

                        } else {
                            $arr[ $sloc['name'] ]  = '<option class="level-0" value="'.$sloc['id'].'">'.str_replace("(Municipality)", "", $sloc['name']).'</option><><>'.$sloc['id'];
                        }

                    }

                }

                if($show_sequence_location == 'alphabetical'){
                    ksort($arr);
                }
                // $return .= implode(" ", $arr);

                $nearr = [];
                foreach( $arr as $option_id ){
                    $option_id_exp = explode("<><>", $option_id);
                    $return .= $option_id_exp[0];

                    if( $show_areas_as_main == 'yes' ){
                        $sub_loccc = getlocations( 'city', $option_id_exp[1] );
                        $citynms = [];
                        if( isset($sub_loccc) && count($sub_loccc) > 0 ){
                            foreach( $sub_loccc as $sloccc ){
                                
                                if( $option_id_exp[1] == $sloccc['parent_id'] ){
                                    $citynms[ $sloccc['name'] ] = '<option class="level-1" value="'.$sloccc['id'].'">'.str_replace("(Municipality)", "", $sloccc['name']).'</option>';
                                }
                                
                            }

                            if($show_sequence_location == 'alphabetical'){
                                ksort($citynms);
                            }  
                            
                            $return .= ( is_array($citynms) && count($citynms) > 0 ) ? implode(" ", $citynms) : "";
                        }
                    }

                }
                // $return .= implode(" ", $nearr);
            }
        $return .= '</select>';

        echo $return;

        exit;
    }

    public function inmolink_feature_checkboxes_field($atts){

        $defaults = array(
            'id'            => 'search_feature',
            'class'         => 'search_feature',
            'label'         => '',
            'category'      => '',
        );

        $atts = wp_parse_args( $atts, $defaults );
        $fid = $atts['id'];
        $class = $atts['class'] ;
        $label = $atts['label'] ;
        $parent_slug = $atts['category'];

        if($parent_slug && $parent = getfeatures( $parent_slug )){
            $parent_id = $parent['id'];
        }
        else{
            $parent_id = 0; 
        }
         
        $return = '';
        //  $return .= '<div class="advance-search">';
        //  $return .= '<label class="title-search">Advance Search</label>';
        //  $return .= '<div class="search-detail" style="display: none;">';
        //  $return .=  '<h3 class="feature-title">Features1234</h3>';
        $return.= '<div class="advance__search">';
        $terms = getfeatures( $parent_id );
        if( isset($terms) && count($terms)>0 ){
            foreach($terms as $term) {
                if(isset($_GET['features']) && is_array($_GET['features']) && in_array($term['id'],$_GET['features'])) {
                    $checked = ' checked="checked" ';
                }
                else {
                    $checked = '';
                }

                static $checkbox_id = 0;

                $return .= '<details class="feature_'.$term['id'].'"><span class="expand"></span><summary>';
                    if($parent_id != 0){
                        $checkbox_id++;
                        $return .= '<input type="checkbox" id="feature_checkbox_'.$checkbox_id.'" name="features['.$term['id'].']" value="'.$term['id'].'" '.$checked.'>';
                    }

                    $return .= '<label for="feature_checkbox_'.$checkbox_id.'">'.$term['name'].'</label></summary>';

                    if($parent_id == 0) {
                        // $terms_2 = getfeatures( $term['id'] );
                        $return.= '<ul>';
                            if( isset($term['value_ids']) && count($term['value_ids'])>0 ){
                                foreach($term['value_ids'] as $term_22) {
                                    $checkbox_id++;
                                    $checked = (isset($_GET['features']) && is_array($_GET['features']) && in_array($term_22['id'],$_GET['features'])) ? ' checked="checked" ' : '';
                                    $return .= '<li class="feature_'.$term_22['id'].'">';
                                    $return .= '<input id="feature_checkbox_'.$checkbox_id.'" type="checkbox" name="features['.$term_22['id'].']" value="'.$term_22['id'].'"'.$checked.'>';
                                    $return .= '<label for="feature_checkbox_'.$checkbox_id.'">'.$term_22['name'].'</label>';
                                    $return .= '</li>';
                                }
                            }
                        $return .= '</ul>';
                    }
                $return .= '</details>';
            }
        }

        $return .= '</div>';
        //  $return .= '</div>';
        //  $return .= '</div>';
        return $return;
    
    }

}
?>