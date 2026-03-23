<?php
add_action("wp_ajax_GetSearchStatus",'GetSearchStatus');
add_action("wp_ajax_nopriv_GetSearchStatus",'GetSearchStatus');
function GetSearchStatus() {

	$Destination = $_POST['Destination'];
	$locaton_parent = $_POST['locaton_parent'];
	$sub_location = $_POST['locaton_child'];
	$type= $_POST['type'];
	$Bed=$_POST['Bed'];
	$Bath=$_POST['Bath'];
	$Status=$_POST['Status'];
	$MinPrice = $_POST['MinPrice'];
	$MaxPrice=$_POST['MaxPrice'];
	$features= $_POST['Features'];
	$array = array('destination'=>$Destination,'location'=>$locaton_parent,'childlocation' =>$sub_location,'type'=>$type,'bed'=>$Bed,'bath'=>$Bath,'status'=>$Status,'minprice'=>$MinPrice,'maxprice'=>$MaxPrice,'features'=>$features);
    $encrypt_result=base64_encode(serialize($array));

}
	
add_action("wp_ajax_GetChildResponse",  'GetChildResponse');
add_action("wp_ajax_nopriv_GetChildResponse", 'GetChildResponse');
function GetChildResponse(){

    $parentid= $_POST['parentid'];
    $parentloc_arr = getlocations( $parentid );
	foreach( $parentloc_arr as $child_term ) {
        ?><option value="<?php echo $child_term['id'];?>"> <?php echo $child_term['name']; ?></option><?php 
    }
	
}

add_action("wp_ajax_GetInstantdResponse_b", 'GetInstantdResponse_b_func');
add_action("wp_ajax_nopriv_GetInstantdResponse_b",'GetInstantdResponse_b_func');
function GetInstantdResponse_b_func(){

    //
    parse_str($_POST['get_args'], $_GET);
    if(isset($_POST['priceToggle'])) {
        global $wpdb;
        $langs = explode("_", get_locale())[0];
        //
        $sale_price = ( !empty(getlabels('sale_price')) ) ? getlabels('sale_price') : "50000,100000,125000,150000,175000,200000,225000,250000,275000,300000,350000,400000,450000,500000,550000,600000,650000,700000,800000,900000,1000000,1250000,1500000,1750000,2000000,2500000,3000000,4000000,5000000,6000000,7000000,8000000,9000000,1000000";
        $rent_price = ( !empty(getlabels('rent_price')) ) ? getlabels('rent_price') : "300,500,750,1000,1250,1500,2000,2500,3000,5000,10000,25000";
        $holiday_price = ( !empty(getlabels('holiday_price')) ) ? getlabels('holiday_price') : "150,250,350,500,750,1000,1250,1500,2000,2500,3000,5000,10000,25000";
        $label_8 = ( !empty(getlabels('min_price')) ) ? getlabels('min_price') : "Min. Price";
        $label_9 = ( !empty(getlabels('max_price')) ) ? getlabels('max_price') : "Max. Price";
        $status = $_POST['status'];
        if( empty($status) ){
            $status = 0;
        }
        $search_typee = ( isset($_POST['search_type']) && !empty(trim($_POST['search_type'])) ) ? $_POST['search_type'] : 'b';
        $selected_listing_type = $status;
        if( !isset($selected_listing_type) || empty(trim($selected_listing_type)) ){
            $selected_listing_type = '';
        }
        $getStatus = new InmoLinkSearch();
        if($status == 'resale'){ $getPriceOf = $sale_price; }
        elseif ($status == 'development'){ $getPriceOf = $sale_price; }
        elseif ($status == 'long_rental'){ $getPriceOf = $rent_price; }
        elseif ($status == 'short_rental'){ $getPriceOf = $holiday_price; }
        elseif ($status == 0){ $getPriceOf = $sale_price; }
        $list_price_min = array(
            'field'=>"list_price_min_ajax",
            'label'=>$label_8,
            'data'=>$getPriceOf,
            'format'=>"€%s",
            'thousands'=>",",
            'search_typee'=>"b"
        );

        $list_price_max = array(
            'field'=>"list_price_max_ajax",
            'label'=>$label_9,
            'data'=>$getPriceOf,
            'format'=>"€%s",
            'thousands'=>",",
            'search_typee'=>"b"
        );

        //get types content start..
        $types_content = '';
        $type_label = ( !empty(getlabels('property_type')) ) ? getlabels('property_type') : "Property Type";
        $postlabel = $type_label;
        if( isset($search_typee) && $search_typee == 'b' ){ //new start

            $all_types = gettypes();
            $types_content .= '<div class="main_typ_search">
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
                if( isset($typ['counts']) && isset($selected_listing_type) && !empty(trim($selected_listing_type)) ) {
                    if ( !empty(trim($tt_count)) && $tt_count > 0 ){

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
                            ksort($styar);
                            $mtyar[ $typ['name'] ] .= ( is_array($styar) && count($styar) > 0 ) ? implode(" ", $styar) : "";

                        $mtyar[ $typ['name'] ] .= '</div>';

                    }
                 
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
                        ksort($styar);
                        $mtyar[ $typ['name'] ] .= ( is_array($styar) && count($styar) > 0 ) ? implode(" ", $styar) : "";

                    $mtyar[ $typ['name'] ] .= '</div>';
                    
                }

            }
            ksort($mtyar);
            $types_content .= ( is_array($mtyar) && count($mtyar) > 0 ) ? implode(" ", $mtyar) : "";

            $types_content .= '</div>';

        } //new end
        //get types content end.. 

        //get locations content start..
        $locations_content = '';
        $search_location_1 = '';
        $search_location_2 = '';
        $label_2 = ( !empty(getlabels('location')) ) ? getlabels('location') : "Location";
        $label_sub = ( !empty(getlabels('sublocation')) ) ? getlabels('sublocation') : "Sublocation";
        if( isset($search_typee) && $search_typee == 'b' ){ //new start

            $inmolink_options = get_option('inmolink_option_name');
            $show_areas_as_main=( isset($inmolink_options['show_areas_as_main']) ) ? $inmolink_options['show_areas_as_main'] : "no";
            
            if( $show_areas_as_main == 'yes' ){
                $all_loc = getlocations('area');
            } else {
                $all_loc = getlocations('municipality');
            }
            $locations_content .= '<div class="main_loc_search">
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
                        if( isset($loc['counts']) && isset($selected_listing_type) && !empty(trim($selected_listing_type)) ){
                            if ( !empty(trim($tt_count)) && $tt_count > 0 ){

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

                        ksort($sblcc);
                        $mnlcc[ $loc['name'] ] .= ( is_array($sblcc) && count($sblcc) > 0 ) ? implode(" ", $sblcc) : "";

                    }

                    ksort($mnlcc);
                    $locations_content .= ( is_array($mnlcc) && count($mnlcc) > 0 ) ? implode(" ", $mnlcc) : "";

                $locations_content .= '</select>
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
                if( isset($loc['counts']) && isset($selected_listing_type) && !empty(trim($selected_listing_type))  ){
                    if( !empty(trim($tt_count)) && $tt_count > 0 ){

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
                            ksort($chksblc);
                            $chkmnlc[ $loc['name'] ] .= ( is_array($chksblc) && count($chksblc) > 0 ) ? implode(" ", $chksblc) : "";

                        $chkmnlc[ $loc['name'] ] .= '</div>';

                    }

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
                        ksort($chksblc);
                        $chkmnlc[ $loc['name'] ] .= ( is_array($chksblc) && count($chksblc) > 0 ) ? implode(" ", $chksblc) : "";

                    $chkmnlc[ $loc['name'] ] .= '</div>';
                    
                }

            }
            ksort($chkmnlc);
            $locations_content .= ( is_array($chkmnlc) && count($chkmnlc) > 0 ) ? implode(" ", $chkmnlc) : "";

            $locations_content .= '</div>';

        } //new end
        //get locations content end.. 

        $pricesToggled = array(
            'list_price_min' => $getStatus->field($list_price_min),
            'list_price_max' => $getStatus->field($list_price_max),
            'types_content' => $types_content,
            'type_label' => $type_label,
            'locations_content' => $locations_content,
            'search_location_1' => $search_location_1,
            'search_location_2' => $search_location_2,
            'location_label' => $label_2,
            'sublocation_label' => $label_sub,
        );
        echo json_encode($pricesToggled);
        //
        wp_die();  
    }
    else {
        $results = new InmoLinkResults();
        $args = $results->parseGetParams();
        $args = array_filter($args);
        $results->fetch_properties($args);
        $stats = array(
            'count' => $results->count,
            'params' => $args,
            'get' => $_GET
        );
        echo json_encode($stats);
        wp_die();
    }
    //
}


add_action("wp_ajax_GetInstantdResponse", 'GetInstantdResponse');
add_action("wp_ajax_nopriv_GetInstantdResponse",'GetInstantdResponse');
function GetInstantdResponse(){

    parse_str($_POST['get_args'], $_GET);
    if(isset($_POST['priceToggle'])){
        global $wpdb;

        $langs = explode("_", get_locale())[0];
        
        //
        $sale_price = ( !empty(getlabels('sale_price')) ) ? getlabels('sale_price') : "50000,100000,125000,150000,175000,200000,225000,250000,275000,300000,350000,400000,450000,500000,550000,600000,650000,700000,800000,900000,1000000,1250000,1500000,1750000,2000000,2500000,3000000,4000000,5000000,6000000,7000000,8000000,9000000,1000000";
        $rent_price = ( !empty(getlabels('rent_price')) ) ? getlabels('rent_price') : "300,500,750,1000,1250,1500,2000,2500,3000,5000,10000,25000";
        $holiday_price = ( !empty(getlabels('holiday_price')) ) ? getlabels('holiday_price') : "150,250,350,500,750,1000,1250,1500,2000,2500,3000,5000,10000,25000";
        $label_8 = ( !empty(getlabels('min_price')) ) ? getlabels('min_price') : "Min. Price";
        $label_9 = ( !empty(getlabels('max_price')) ) ? getlabels('max_price') : "Max. Price";
        $status = $_POST['status'];
        if( empty($status) ){
            $status = 0;
        }
        $search_typee = ( isset($_POST['search_type']) && !empty(trim($_POST['search_type'])) ) ? $_POST['search_type'] : 'a';
        $selected_listing_type = $status;
        if( !isset($selected_listing_type) || empty(trim($selected_listing_type)) ){
            $selected_listing_type = '';
        }
        $getStatus = new InmoLinkSearch();
        if($status == 'resale'){ $getPriceOf = $sale_price; }
        elseif ($status == 'development'){ $getPriceOf = $sale_price; }
        elseif ($status == 'long_rental'){ $getPriceOf = $rent_price; }
        elseif ($status == 'short_rental'){ $getPriceOf = $holiday_price; }
        elseif ($status == 0){ $getPriceOf = $sale_price; }
        $list_price_min = array(
          'field'=>"list_price_min_ajax",
          'label'=>$label_8,
          'data'=>$getPriceOf,
          'format'=>"€%s",
          'thousands'=>","
        );

        $list_price_max = array(
          'field'=>"list_price_max_ajax",
          'label'=>$label_9,
          'data'=>$getPriceOf,
          'format'=>"€%s",
          'thousands'=>","
        );

        //get types content start..
        $types_content = '';
        $type_label = ( !empty(getlabels('property_type')) ) ? getlabels('property_type') : "Property Type";
        $postlabel = $type_label;
        if( isset($search_typee) && $search_typee == 'a' ){

            $types_content .= '<select multiple="" name="type[]" id="second" class="PropertyType">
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
                    if( isset($typ['counts']) && isset($selected_listing_type) && !empty(trim($selected_listing_type)) ) { 
                        if ( !empty(trim($tt_count)) && $tt_count > 0 ){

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

                    ksort($ostypar);
                    $omtypar[ $typ['name'] ] .= ( is_array($ostypar) && count($ostypar) > 0 ) ? implode(" ", $ostypar) : "";

                }
                ksort($omtypar);
                $types_content .= ( is_array($omtypar) && count($omtypar) > 0 ) ? implode(" ", $omtypar) : "";

            $types_content .= '</select>';

        } //old end
        //get types content end.. 

        //get locations content start..
        $locations_content = '';
        $search_location_1 = '';
        $search_location_2 = '';
        $label_2 = ( !empty(getlabels('location')) ) ? getlabels('location') : "Location";
        $label_sub = ( !empty(getlabels('sublocation')) ) ? getlabels('sublocation') : "Sublocation";
        if( isset($search_typee) && $search_typee == 'a' ){ //new start

            $inmolink_options = get_option('inmolink_option_name');
            $show_areas_as_main=( isset($inmolink_options['show_areas_as_main']) ) ? $inmolink_options['show_areas_as_main'] : "no";
            
            if( $show_areas_as_main == 'yes' ){
                $all_loc = getlocations('area');
            } else {
                $all_loc = getlocations('municipality');
            }
            $search_location_1 .= '<select name="search_location_1" id="search_location_1" class="search_location search_location_1">
                <option value="">'.$label_2.'</option>';
                $main_arr = [];
                foreach( $all_loc as $loc ){

                    $selected = '';
                    if( isset($_GET['search_location_1']) && $loc['id'] == $_GET['search_location_1'] ){
                        $selected = 'selected';
                    }

                    $parentt = $loc['id'];
                    $tt_count = '';
                    if( isset( $loc['counts'][$selected_listing_type] ) && !empty(trim($loc['counts'][$selected_listing_type])) ){
                        $tt_count = $loc['counts'][$selected_listing_type];
                    }
                    if( isset($loc['counts']) && isset($selected_listing_type) && !empty(trim($selected_listing_type)) ) {
                        if( !empty(trim($tt_count)) && $tt_count > 0 ){

                            $main_arr[ $loc['name'] ] = '<option '.$selected.' class="level-0" value="'.$loc['id'].'">'.str_replace("(Municipality)", "", $loc['name']).'</option>';

                        }

                    } else {
                        $main_arr[ $loc['name'] ] = '<option '.$selected.' class="level-0" value="'.$loc['id'].'">'.str_replace("(Municipality)", "", $loc['name']).'</option>';  
                    }

                }
                ksort($main_arr);
                $search_location_1 .= ( is_array($main_arr) && count($main_arr) ) ? implode(" ", $main_arr) : "" ;
            $search_location_1 .= '</select>';


            $search_location_2 .= '<select data-lbl="'.$label_sub.'" multiple name="search_location_2[]" id="search_location_2" class="search_location search_location_2">
                <option value="">'.$label_sub.'</option>
            </select>';

        } //old end
        //get locations content end.. 

        $pricesToggled = array(
            'list_price_min' => $getStatus->field($list_price_min),
            'list_price_max' => $getStatus->field($list_price_max),
            'types_content' => $types_content,
            'type_label' => $type_label,
            'locations_content' => $locations_content,
            'search_location_1' => $search_location_1,
            'search_location_2' => $search_location_2,
            'location_label' => $label_2,
            'sublocation_label' => $label_sub,
        );
        echo json_encode($pricesToggled);
        //  
        wp_die();  
    }
    else {
        $results = new InmoLinkResults();
        $args = $results->parseGetParams();
        $args = array_filter($args);
        $results->fetch_properties($args);
        $stats = array(
            'count' => $results->count,
            'params' => $args,
            'get' => $_GET
        );
        echo json_encode($stats);
        wp_die();
    }

}

add_action("wp_ajax_GetMapResponse", 'GetMapResponse');
add_action("wp_ajax_nopriv_GetMapResponse",'GetMapResponse');
function GetMapResponse(){  

    $inmolink_options = get_option('inmolink_option_name');
    $default_ref_param = ( isset($inmolink_options['default_ref_param']) ) ? $inmolink_options['default_ref_param'] : "ref_no";

    $id= $_POST['term_id'];
    $a =array("sale"=>$default_ref_param."=&location%5B%5D=$id&search_location_1=$id&bedrooms_min=&bathrooms_min=&list_price_min=&list_price_max=&listing_type=resale","rent"=>$default_ref_param."=&location%5B%5D=$id&search_location_1=$id&bedrooms_min=&bathrooms_min=&list_price_min=&list_price_max=&listing_type=long_rental","holiday"=>$default_ref_param."=&location%5B%5D=$id&search_location_1=$id&bedrooms_min=&bathrooms_min=&list_price_min=&list_price_max=&listing_type=short_rental");
	foreach($a as $a){
        parse_str($a, $_GET);
        $results = new InmoLinkResults();
        $args = $results->parseGetParams();
        $args = array_filter($args);
        $results->fetch_properties($args);
        $array[]=$results->count;
    }

    $stats = array(
        'sale' => $array[0],
        'rent_lt' =>$array[1],
        'rent_st' => $array[2]
    );
    echo json_encode($stats);
    wp_die();

}

// ajax map response --------------------------------------------------
add_action('wp_head', 'formap_func');
function formap_func(){

    $get_googleAPI_option = get_option('inmolink_option_name');
    $get_google_api_key = ( isset($get_googleAPI_option['google_api_key']) ) ? $get_googleAPI_option['google_api_key'] : "";
    ?>
    <script src='https://maps.googleapis.com/maps/api/js?callback=mapLoad&key=<?php echo $get_google_api_key; ?>' defer></script>
    <?php

}

add_shortcode("horizontal_search_map","GetMapResponsehome");
add_action('wp_ajax_GetMapResponsehome', 'GetMapResponsehome');
add_action('wp_ajax_nopriv_GetMapResponsehome','GetMapResponsehome');
function GetMapResponsehome($atts){ 

    $map = '';

    require_once(INMO__PLUGIN_DIR.'Connection.php');
    global $wpdb;
    if (empty($atts['listing_type'])) {
        $params ='';
    }
    else{
        $params = $atts['listing_type']; 
    }
    $map .= '<input type="hidden" value="'.$params.'" id="typeList"/>';
    
    $url_site[] = ( !empty(getlabels('property_listing_detail_page_url')) ) ? getlabels('property_listing_detail_page_url') : array();

    $page_url = ( !empty(getlabels('result_page_url')) ) ? getlabels('result_page_url') : "/property-search/";
    $PageUrl= array('page_url'=>$page_url);

    $area_name = ( !empty(getlabels('location')) ) ? getlabels('location') : "Location";
    $bed = ( !empty(getlabels('bed')) ) ? getlabels('bed') : "Bedrooms";
    $bath = ( !empty(getlabels('bath')) ) ? getlabels('bath') : "Bathrooms";
    $status = ( !empty(getlabels('status')) ) ? getlabels('status') : "Status";
    $price_name = ( !empty(getlabels('price')) ) ? getlabels('price') : "Price";

    $token = Connection::get_token();
    $slug =  Connection::get_list_slug();
    $defaults = array(
        'perpage'    => '300',
    );
    $atts = wp_parse_args( $atts, $defaults );

    $base_url = Connection::get_base_url();
    $url= $base_url.'v1/property?';
    $get_googleAPI_option = get_option('inmolink_option_name');
    $get_google_api_key = $get_googleAPI_option['google_api_key'];
    
    $map .= '<style>
    #ajax-map {
        width: 100%;
        height: 0px;
        margin: 0px;
        padding: 0px;
        padding-bottom:60%;
    }
    .body{
        width: 100%;
        height: 100%;
    }
    #panel {
        position: absolute;
        /*top: 5px;*/
        margin-left: 100px;
        /*left: 50%;*/
        /*margin-left: -180px;*/
        z-index: 5;
        /*background-color: #fff;*/
        padding: 5px;
        /*border: 1px solid #999;*/
    }
    #map_wrapper_all {
        /*height: 400px;*/
    }
    #ajax-map {
        width: 100%;
        height: 100%;
    }
    .hidden_btn{
        display:none;
    }
    .gm-style img{max-width:none !important}
    </style>';

    /*<script src="https://maps.googleapis.com/maps/api/js?callback=mapLoad&key=<?php echo $get_google_api_key; ?" defer></script>*/
    ?>
    <script type="text/javascript">
    var image = "<?php echo plugins_url( '/images/marker.png', __FILE__ )?>";
    var centerCords = { lat: 36.512775, lng: -4.896031 };
    // marker start ajax
    var markers = [
        <?php
        $c_all_locations = [];
        $val_from_link = [];
        $all_locccc = getlocations('municipality');
        foreach( $all_locccc as $loc ){
            $c_all_locations[] = $loc['id'];
            $parentt = $loc['id'];
            $sub_loccc = getlocations( 'city', $parentt );
            foreach( $sub_loccc as $sloc ){
                $c_all_locations[] = $sloc['id'];
            }
        }

        //get locations from get.. start
        if( isset($_REQUEST['location']) && !empty($_REQUEST['location']) && count($_REQUEST['location'])>0 ){
            $c_all_locations = [];
            foreach( $_REQUEST['location'] as $locccc ){
                $val_from_link[] = $locccc;
            }
        }

        $value = "";
        if( isset($_POST['value']) && !empty($_POST['value']) ){
            $value = $_POST['value'];
        } else {
            $value = $val_from_link;
        }

        if( isset($value) && !empty($value) ){
            $all_location = $_POST['assignedRoleId'];
        } 
        else {
            $all_location = $c_all_locations;
        }

        $locations = "";
        if( isset($_POST['locations']) && !empty($_POST['locations']) ){
            $locations = $_POST['locations'];
        }

        $stat= ( isset($_POST['stat']) && !empty($_POST['stat']) ) ? $_POST['stat'] : $params;

        $inmolink_options = get_option('inmolink_option_name');
        $default_ref_param = ( isset($inmolink_options['default_ref_param']) ) ? $inmolink_options['default_ref_param'] : "ref_no";

        if(!empty($all_location)){
            $a = array();
            if(!empty($stat)){
                foreach ($all_location as $alloc) {
                    $id = $alloc;
                    $a[] ="limit=21&".$default_ref_param."=&location%5B%5D=&search_location_1=&bedrooms_min=&bathrooms_min=&list_price_min=&list_price_max=&listing_type=$stat";
                }
                $sub_location = $a;
                unset($sub_location[0]); 
            }
            else {
                foreach ($all_location as $alloc) {
                    $id = $alloc;
                    $a[] ="limit=21&".$default_ref_param."=&location%5B%5D=$locations&search_location_1=$id&bedrooms_min=&bathrooms_min=&list_price_min=&list_price_max=&listing_type=$stat";
                }
                $sub_location = $a[1];
                unset($sub_location[0]); 
            }

            //foreach($sub_location[1] as $resurl){
                // parse_str($sub_location[1], $_GET);
                $results = new InmoLinkResults();
                $args = $results->parseGetParams($atts);
                $args = array_filter($args);
                $results->fetch_properties($args);
                $array[]=$results->results;
                $stats = array(
                    'sale' => $array[0],
                    'rent_lt' =>$array[1],
                    'rent_st' => $array[2],
                    'holiday' => $array[3]
                ); 
            //}
        }
        elseif(!empty($value)){
            $sub_locations = $value;
            $sub_location = array($sub_locations);
            foreach($sub_location as $resurl){
                parse_str($resurl, $_GET);
                $results = new InmoLinkResults();
                $args = $results->parseGetParams();
                $args = array_filter($args);
                $results->fetch_properties($args);
                $array[]=$results->results;
                $stats = array(
                    'sale' => $array[0],
                    'rent_lt' =>$array[1],
                    'rent_st' => $array[2],
                    'holiday' => $array[3]
                ); 
            }
        }

        // fetching properties 
        $lati= array();
        foreach ($stats as $key => $listing) {
			for ($i=0; $i < count((array)$listing); $i++) {
				if($listing[$i]->longitude != 0){
                    $lati= $listing[$i]->longitude;
                    $ref_no=$listing[$i]->{$default_ref_param};
                    $zipcode = $listing[$i]->zipcode;
                    $type_id = sanitize_title($listing[$i]->type_id->name);
                    $location_id = $listing[$i]->location_id->name;
                    $href = get_site_url().'/'.$url_site[0] . '/'.$ref_no.'_'.sanitize_title($type_id . ' ' . $location_id).'/'; 
                    $name = $listing[$i]->name;
                    $long = $listing[$i]->longitude;
                    $lat = $listing[$i]->latitude;
                    $id = $listing[$i]->id;
                    $image = $listing[$i]->images[0]->src;
                    if($listing_type == 'short_rental'){
                        $per = 'From ';
                        $price = number_format($listing[$i]->list_price).' /NIGHT'; 
                        $listing_type = '';
                    }
                    else{
                        $per = '';
                        $price = number_format($listing[$i]->list_price); 
                        $listing_type = $listing[$i]->listing_type;
                    }
                    $bedrooms = $listing[$i]->bedrooms;
                    $bathrooms = $listing[$i]->bathrooms;
                    $municipality_id=$listing[$i]->municipality_id->name;
                    $maindesc = $listing[$i]->desc;
                    $build_size = $listing[$i]->build_size;
                    $plot_size = $listing[$i]->plot_size;
                    $area = $listing[$i]->area_id->name;
                    $desc = str_replace("."," ",$maindesc);
                    $des= str_replace('\'', '', $desc);
                    $descrp= preg_replace("/\s+/", " ", $des);
                    $description = substr($descrp, 0,250);
                    $street=$listing[$i]->area_id->name;
                    $address = $location_id.', '.$area.', '.$zipcode;

                    ?>{'name':'<?php echo $name ?>',
                        'count':<?php echo $i ?>,
                        'lat':'<?php echo $lat ?>',
                        'long':' <?php echo $long ?>',
                        'zipcode':'<?php echo $zipcode ?>',
                        'image':'<?php echo $image ?>',
                        'price':'<?php echo $price ?>',
                        'bedrooms':'<?php echo $bedrooms ?>',
                        'bathrooms':'<?php echo $bathrooms ?>',
                        'listing_type':'<?php echo $listing_type ?>',
                        'desc':'<?php echo $description ?>',
                        'area':'<?php echo $area ?>',
                        'build_size':'<?php echo $build_size ?>',
                        'plot_size':'<?php echo $plot_size ?>',
                        'href':'<?php echo $href ?>',
                        'address':'<?php echo $address ?>',
                        'per':'<?php echo $per ?>'
                    },<?php

                }
            }
        }
        ?>
    ];
    // window.onload = function () {
    //     mapLoad();
    // }
    function mapLoad() {
        var mapOptions = {
            zoom: 10,
            center: centerCords,
			mapTypeControlOptions: {
                mapTypeIds: ["roadmap", "satellite", "hybrid", "terrain", "styled_map"],
            },
        };
        const styledMapType = new google.maps.StyledMapType(
        [
            {
                "featureType": "landscape.natural",
                "elementType": "geometry.fill",
                "stylers": [
                    { "visibility": "on" },
                    { "color": "#E0EFEF" }
                ]
            },
            {
                "featureType": "poi",
                "elementType": "geometry.fill",
                "stylers": [
                    { "visibility": "on" },
                    { "hue": "#1900FF" },
                    { "color": "#C0E8E8" }
                ]
            },
            {
                "featureType": "road",
                "elementType": "geometry",
                "stylers": [
                    { "lightness": 100 },
                    { "visibility": "simplified" }
                ]
            },
            {
                "featureType": "road",
                "elementType": "labels",
                "stylers": [
                    { "visibility": "off" }
                ]
            },
            {
                "featureType": "transit.line",
                "elementType": "geometry",
                "stylers": [
                    { "visibility": "on" },
                    { "lightness": 700 }
                ]
            },
            {
                "featureType": "water",
                "elementType": "all",
                "stylers": [
                    { "color": "#7DCDCD" }
                ]
            }
        ],
        { name: "Styled Map" }
    );

    var map = new google.maps.Map(document.getElementById("ajax-map"), mapOptions);

    //Create and open InfoWindow.
    var infoWindow = new google.maps.InfoWindow();

    for (var i = 0; i < markers.length; i++) {
        var data = markers[i];
        var myLatlng = new google.maps.LatLng(data['lat'], data['long']);
        var marker = new google.maps.Marker({
            position: myLatlng,
            map: map,
            icon:image,
            title: data['name'],
            animation:google.maps.Animation.DROP
        });

        //Attach click event to the marker.
        (function (marker, data) {
			// console.log(data);
            google.maps.event.addListener(marker, "click", function (e) {
                //Wrap the content inside an HTML DIV in order to set height and width of InfoWindow.
                // New Map Styling - Shahzaeb
            infoWindow.setContent('<div id="content">' +
            '<div id="siteNotice">' +
			 '<h1 id="firstHeading" class="firstHeading defmargin">'+data['name']+'</h1>' +
			 '<h1 id="firstHeading" class="firstHeading defmargin"><?php echo $address;?></h1>' +
			 '<div id="map-img" class="defmargin">'+
			 '<img src="'+data['image']+'">'+
			 "</div>"+
			 '<div id="bodyContent" class="defmargin vip_map_four">' +
             '<div class="defmargin  vip_map_five">'+data['desc']+'</div>'+
             '<div class="defmargin vip_map_six_a"> ' +data['listing_type']+'</div>'+
             '<div class="defmargin vip_map_six_b">' +data['per']+ '€' +data['price']+'</div>'+
             '<div class="defmargin vip_map_eight_a"> ' +data['bedrooms']+'</div>'+
             '<div class="defmargin vip_map_eight_b"> ' +data['bathrooms']+'</div>'+
             '<div class="defmargin vip_map_eight_c"> ' +data['plot_size']+'</div>'+
             '<div class="defmargin vip_map_eight_d"> ' +data['build_size']+'</div>'+
             '<a class="defmargin vip_map_seven" target="_blank" href="'+data['href']+'">View Property</a>'+
             '</div>'+
             '</div>');infoWindow.open(map, marker);
            });
        })(marker, data);

        google.maps.event.addListener(marker,'click',function() {
        map.setZoom(12);
        map.setCenter(marker.getPosition());
        });
        
        google.maps.event.addListener(infoWindow,'closeclick',function() {
        map.setZoom(10);
        map.setCenter(marker.getPosition());
        });
    }
	map.mapTypes.set("styled_map", styledMapType);
    map.setMapTypeId("styled_map");
    }
    </script>

    <?php
    $map .= '<div id="ajax-map" style="width: 100%; height: 550px;"></div>';
    
    return $map;
    die();

}


//vita vip map filter... 
add_shortcode('vip_map_style_filter', 'vip_map_style_filter_func');
function vip_map_style_filter_func( $atts ){

    $inmolink_options = get_option('inmolink_option_name');
    $default_ref_param = ( isset($inmolink_options['default_ref_param']) ) ? $inmolink_options['default_ref_param'] : "ref_no";

    $c = '';    

    $listing_type = ( isset($atts['listing_type']) && !empty($atts['listing_type']) ) ? $atts['listing_type'] : "";

    $sale_price = ( !empty(getlabels('sale_price')) ) ? getlabels('sale_price') : "50000,100000,125000,150000,175000,200000,225000,250000,275000,300000,350000,400000,450000,500000,550000,600000,650000,700000,800000,900000,1000000,1250000,1500000,1750000,2000000,2500000,3000000,4000000,5000000,6000000,7000000,8000000,9000000,1000000";

    $rent_price = ( !empty(getlabels('rent_price')) ) ? getlabels('rent_price') : "300,500,750,1000,1250,1500,2000,2500,3000,5000,10000,25000";
    
    $holiday_price = ( !empty(getlabels('holiday_price')) ) ? getlabels('holiday_price') : "150,250,350,500,750,1000,1250,1500,2000,2500,3000,5000,10000,25000";

    $label_2 = ( !empty(getlabels('location')) ) ? getlabels('location') : "Location";
    $label_sub = ( !empty(getlabels('sublocation')) ) ? getlabels('sublocation') : "Sublocation";

    $label_3 = ( !empty(getlabels('property_type')) ) ? getlabels('property_type') : "Property Type";
    $label_5 = ( !empty(getlabels('bed')) ) ? getlabels('bed') : "Bedrooms";
    $label_8 = ( !empty(getlabels('min_price')) ) ? getlabels('min_price') : "Min. Price";
    $label_9 = ( !empty(getlabels('max_price')) ) ? getlabels('max_price') : "Max. Price";
    $label_10 = ( !empty(getlabels('filter')) ) ? getlabels('filter') : "Filter";
    $label_11 = ( !empty(getlabels('reset')) ) ? getlabels('reset') : "Reset";
    $sublocation = array($label_sub);
    $location= array($label_2);
    $property_type= array($label_3);

    $selected_location = '';
    $selected_type = '';
    $selected_list_price_min = '';

    $default_price = $sale_price;

    $c .= do_shortcode('
    [inmolink_property_search_form action="'. esc_url( home_url('map') ) .'" class="ro_search horizontal_search row col-sm-12 mx-0 p-3 " ]
    [inmolink_property_search_field field="location" selected="'.$selected_location.'" multiselect label="'. $label_2 .'"]
    [inmolink_property_search_field field="type" selected="'.$selected_type.'" multiselect label="'. $label_3 .'"]
    [inmolink_property_search_field field="bedrooms_min" data="1|1+,2|2+,3|3+,4|4+,5|5+,6|6+,7|7+,8|8+,9|9+,10|10+" label="'. $label_5 .'"]
    [inmolink_property_search_field field="list_price_min" selected="'.$selected_list_price_min.'" label="'. $label_8 .'" data="'. $default_price .'" format="€%s" thousands=","]
    [inmolink_property_search_field field="list_price_max" selected="'.$selected_list_price_max.'" label="'. $label_9 .'" data="'. $default_price .'" format="€%s" thousands=","]
    <input type="hidden" name="listing_type" value="'.$listing_type.'">
    [inmolink_property_search_field field="submit" label="'. $label_10 .'" ]
    [inmolink_property_search_field field="reset" label="'. $label_11 .'" ]
    [/inmolink_property_search_form]
    ');

    $c .= '<script>
    jQuery(".search_location_2").multiselect({
      noneSelectedText: "'.$sublocation[0].'",
      selectedList:1,
    }).multiselectfilter();

    jQuery(".PropertyType").multiselect({
      noneSelectedText: "'.$property_type[0].'",
      selectedList:1,
    }).multiselectfilter(); 

    jQuery(".LocationType").multiselect({
      noneSelectedText: "'.$location[0].'",
      selectedList:1,
    }).multiselectfilter();


    jQuery(".inmoReset").click(function(e) {
        e.preventDefault();
        jQuery("select[name=\'bedrooms_min\']").find("option:selected").removeAttr("selected");
        jQuery("select[name=\'bathrooms_min\']").find("option:selected").removeAttr("selected");
        jQuery("select[name=\'list_price_min\']").find("option:selected").removeAttr("selected");
        jQuery("select[name=\'list_price_max\']").find("option:selected").removeAttr("selected");
        jQuery("select[name=\'listing_type\']").find("option:selected").removeAttr("selected");
        jQuery("select[name=\'location[]\']").find("option:selected").removeAttr("selected");
        jQuery("select[name=\'search_location_1\']").find("option:selected").removeAttr("selected");
        // jQuery("select[name=\'search_location_2[]\']").find("option:selected").removeAttr("selected");
        jQuery("select[name=\'search_location_1\']").val("").trigger("change");
        jQuery("select[name=\'type[]\']").find("option:selected").removeAttr("selected");
        jQuery("select").val("");
        jQuery("input[type=\'text\'], input.search_location_field_hidden").val("");
        jQuery("input[type=\'radio\'], input[type=\'checkbox\']").each(function(){
          jQuery(this).prop("checked", false);
        });
        jQuery("#details").trigger("change");

        jQuery(".search_location_2").multiselect({
          noneSelectedText: "'.$sublocation[0].'",
          selectedList:1,
        }).multiselectfilter();

        jQuery(".PropertyType").multiselect({
          noneSelectedText: "'.$property_type[0].'",
          selectedList:1,
        }).multiselectfilter(); 

        jQuery(".LocationType").multiselect({
          noneSelectedText: "'.$location[0].'",
          selectedList:1,
        }).multiselectfilter();
      });
    </script>

    <style>
    .horizontal_search > input,
    .horizontal_search > select,
    .horizontal_search > button {width: 12.5% !important; margin: 6px; border: 1px solid #e1e1e1; background: #fff !important; color: #727272; font-size: 14px; font-weight:400; height: 40px;}
    .horizontal_search > button span {color: #727272;font-size: 14px; font-weight:400;} 
    .horizontal_search > input[type="submit"] { color: #040000;border-color: #040000;line-height:10px;}
    .horizontal_search > input[type="submit"]:hover { color: #fff;background-color: #040000;cursor:pointer;}
    .horizontal_search .expand_sch ul {display:block;width:100%;}
    .horizontal_search > input[name="'.$default_ref_param.'"] {height:34px;}
     
      @media (max-width:760px) {
        .horizontal_search > input, .horizontal_search > select, .horizontal_search > button, #search_location_1, #'.$default_ref_param.', .PropertyType + button {width:100% !important;}
      }
    </style>';

    return $c;

}


//vita vip map style.. for all properties.. 
add_shortcode('vip_map_style', 'vip_map_style_func');
function vip_map_style_func( $atts ){

    $inmolink_options = get_option('inmolink_option_name');
    $default_ref_param = ( isset($inmolink_options['default_ref_param']) ) ? $inmolink_options['default_ref_param'] : "ref_no";

    $map = '';

    $property_listing_detail_page_url = ( !empty(getlabels('property_listing_detail_page_url')) ) ? getlabels('property_listing_detail_page_url') : "en/property";

    $stat = ( isset($atts['listing_type']) && !empty($atts['listing_type']) ) ? $atts['listing_type'] : '';

    $bedrooms_min = "";
    if( isset($atts['bedrooms_min']) && !empty($atts['bedrooms_min']) ){
        $bedrooms_min = $atts['bedrooms_min'];
    }
    if( isset($_GET['bedrooms_min']) && !empty($_GET['bedrooms_min']) ){
        $bedrooms_min = $_GET['bedrooms_min'];
    }

    $list_price_min = "";
    if( isset($atts['list_price_min']) && !empty($atts['list_price_min']) ) {
        $list_price_min = $atts['list_price_min'];
    }
    if( isset($_GET['list_price_min']) && !empty($_GET['list_price_min']) ) {
        $list_price_min = $_GET['list_price_min'];
    }

    $list_price_max = "";
    if( isset($atts['list_price_max']) && !empty($atts['list_price_max']) ){
        $list_price_max = $atts['list_price_max'];
    }
    if( isset($_GET['list_price_max']) && !empty($_GET['list_price_max']) ){
        $list_price_max = $_GET['list_price_max'];
    }

    $location = "";
    if( isset($atts['location']) ) {
        $location = implode(",", $atts['location']);
    }
    if( isset($_GET['location']) ) {
        $location = implode(",", $_GET['location']);
    }

    $prop_types = "";
    if( isset($atts['type']) ) {
        $prop_types = implode(",", $atts['type']);
    }
    if( isset($_GET['type']) ) {
        $prop_types = implode(",", $_GET['type']);
    }

    $attsss ="limit=100000&perpage=100000&".$default_ref_param."=&location_id=".$location."&type_id=".$prop_types."&bedrooms_min=".$bedrooms_min."&bathrooms_min=&list_price_min=".$list_price_min."&list_price_max=".$list_price_max."&listing_type=".$stat;
    $attsss = ( isset($attsss) && !empty($attsss) ) ? explode("&", $attsss) : "";

    $attss = [];
    foreach($attsss as $ar){
        $ar_exp = explode("=", $ar);
        $attss[ $ar_exp[0] ] = $ar_exp[1];
    }

    $results = new InmoLinkResults();
    $args = $results->parseGetParams($attss);
    $args = array_filter($attss);
    $results->fetch_properties($args);
    $array[]=$results->results;

    $lati = array();
    $mppp = [];
    foreach ($array as $key => $listing) {
        for ($i=0; $i < count($listing); $i++) {
            if($listing[$i]->longitude != 0){
                $lati= $listing[$i]->longitude;
                $ref_no=$listing[$i]->{$default_ref_param};
                $zipcode = $listing[$i]->zipcode;
                $type_id = sanitize_title($listing[$i]->type_id->name);
                $location_id = $listing[$i]->location_id->name;
                $href = get_site_url().'/'.$property_listing_detail_page_url . '/'.$ref_no.'_'.sanitize_title($type_id . ' ' . $location_id).'/'; 
                $name = $listing[$i]->name;
                $long = $listing[$i]->longitude;
                $lat = $listing[$i]->latitude;
                $id = $listing[$i]->id;
                $image = $listing[$i]->images[0]->src;
                if(isset($listing_type) && $listing_type == 'short_rental'){
                    $per = 'From ';
                    $price = number_format($listing[$i]->list_price).' /NIGHT'; 
                    $listing_type = '';
                }
                else{
                    $per = '';
                    $price = number_format($listing[$i]->list_price); 
                    $listing_type = $listing[$i]->listing_type;
                }
                $bedrooms = $listing[$i]->bedrooms;
                $bathrooms = $listing[$i]->bathrooms;
                $municipality_id=$listing[$i]->municipality_id->name;
                $maindesc = $listing[$i]->desc;
                $build_size = $listing[$i]->build_size;
                $plot_size = $listing[$i]->plot_size;
                $area = $listing[$i]->area_id->name;
                $desc = str_replace("."," ",$maindesc);
                $des= str_replace('\'', '', $desc);
                $descrp= preg_replace("/\s+/", " ", $des);
                $description = substr($descrp, 0,250);
                $street=$listing[$i]->area_id->name;
                $address = $location_id.', '.$area.', '.$zipcode;

                $mppp[] = "{
                    'name':'".$name."',
                    'count':".$i.",
                    'lat':".$lat.",
                    'long':".$long.",
                    'zipcode':'".$zipcode."',
                    'image':'".$image."',
                    'price':'".$price."',
                    'bedrooms':'".$bedrooms."',
                    'bathrooms':'".$bathrooms."',
                    'listing_type':'".$listing_type."',
                    'desc':'".$description."',
                    'area':'".$area."',
                    'build_size':'".$build_size."',
                    'plot_size':'".$plot_size."',
                    'href':'".$href."',
                    'address':'".$address."',
                    'per':'".$per."'
                }";

            }
        }
    }

    $map .= '<style>#vip-map { width: 100%; height: 550px; } #panel { position: absolute; margin-left: 100px; z-index: 5; padding: 5px; } .hidden_btn{ display:none; }.gm-style img{max-width:100% !important}</style>';

    $map .= do_shortcode('[vip_map_style_filter listing_type="'.$stat.'"]');

    $map .= '<div id="vip-map"></div>

    <script type="text/javascript">
    var image = "https://nusunrealty.com/wp-content/uploads/2024/10/marker-1.png";
    var centerCords = { lat: 36.512775, lng: -4.896031 };
    var markers = ['.implode(",", $mppp).'];

    function mapLoad(){
        var mapOptions = {
            zoom: 10,
            center: centerCords,
            mapTypeControl: true,
            mapTypeControlOptions: {
                style: google.maps.MapTypeControlStyle.HORIZONTAL_BAR,
                position: google.maps.ControlPosition.TOP_CENTER,
            },
            zoomControl: true,
            zoomControlOptions: {
                position: google.maps.ControlPosition.RIGHT_BELOW,
            },
            fullscreenControl: true,
            scaleControl: true,
            mapTypeIds: google.maps.MapTypeId.ROADMAP,
        };
        const styledMapTypeVIP = new google.maps.StyledMapType(
            [
                {
                    "featureType": "landscape.natural",
                    "elementType": "geometry.fill",
                    "stylers": [ { "visibility": "on" }, { "color": "#E0EFEF" } ]
                },
                {
                    "featureType": "poi",
                    "elementType": "geometry.fill",
                    "stylers": [ { "visibility": "on" }, { "hue": "#1900FF" }, { "color": "#C0E8E8" } ]
                },
                {
                    "featureType": "road",
                    "elementType": "geometry",
                    "stylers": [ { "lightness": 100 }, { "visibility": "simplified" } ]
                },
                {
                    "featureType": "road",
                    "elementType": "labels",
                    "stylers": [ { "visibility": "off" } ]
                },
                {
                    "featureType": "transit.line",
                    "elementType": "geometry",
                    "stylers": [ { "visibility": "on" }, { "lightness": 700 } ]
                },
                {
                    "featureType": "water",
                    "elementType": "all",
                    "stylers": [ { "color": "#7DCDCD" } ]
                }
            ], { name: "Styled Map" }
        );

        var map = new google.maps.Map(document.getElementById("vip-map"), mapOptions);
        var infoWindow = new google.maps.InfoWindow();

        for (var i = 0; i < markers.length; i++) {
            var data = markers[i];
            var myLatlng = new google.maps.LatLng(data["lat"], data["long"]);
            var marker = new google.maps.Marker({
                position: myLatlng,
                map: map,
                icon:image,
                title: data["name"],
                animation:google.maps.Animation.DROP
            });

            (function (marker, data) {
                google.maps.event.addListener(marker, "click", function (e) {

                    infoWindow.setContent("<div id=\'siteNotice\'>" +
                        "<h1 id=\'firstHeading\' style=\'font-size: 17px !important; margin: 0 !important; font-weight: bold;\' class=\'firstHeading defmargin\'>"+data["name"]+"</h1>" +
                        "<h1 id=\'secondHeading\' style=\'font-size: 14px !important; margin:0 0 15px !important;\' class=\'secondHeading defmargin\'>"+data["address"]+"</h1>" +
                        "<div id=\'map-img\' class=\'defmargin locimage\'><img style=\'height: 200px; object-fit: cover;\' src=\'"+data["image"]+"\'></div>"+
                        "<div id=\'bodyContent\' class=\'defmargin vip_map_four\'>" +
                            "<div style=\'margin: 0 0 10px !important;\' class=\'defmargin vip_map_five\'>"+data["desc"]+"</div>"+
                            "<div style=\'margin: 0 0 10px !important;\' class=\'defmargin vip_map_six_b\'>" +data["per"]+ "€" +data["price"]+"</div>"+
                            "<div style=\'margin: 0 0 10px !important;\' class=\'defmargin vip_map_eight_a\'> <b>Bedrooms:</b> " +data["bedrooms"]+"</div>"+
                            "<div style=\'margin: 0 0 10px !important;\' class=\'defmargin vip_map_eight_b\'> <b>Bathrooms:</b> " +data["bathrooms"]+"</div>"+
                            "<div style=\'margin: 0 0 10px !important;\' class=\'defmargin vip_map_eight_c\'> <b>Plot Size:</b> " +data["plot_size"]+"</div>"+
                            "<div style=\'margin: 0 0 10px !important;\' class=\'defmargin vip_map_eight_d\'> <b>Build Size:</b> " +data["build_size"]+"</div>"+
                            "<a style=\'background: #f6a42a !important; color: #fff !important; border-radius: 50px !important; border: none !important; font-size: 13px !important; text-transform: none !important; padding: 10px 25px !important; display: inline-block !important; margin:0 !important;\' class=\'defmargin vip_map_seven locbtnn\' target=\'_blank\' href=\'"+data["href"]+"\'>View Property</a>"+
                        "</div>"+
                    "</div>");
                    infoWindow.open(map, marker);

                });
            })(marker, data);

            google.maps.event.addListener(marker,"click",function() {
                //map.setZoom(10);
                //map.setCenter(marker.getPosition());
            });
            
            google.maps.event.addListener(infoWindow,"closeclick",function() {
                //map.setZoom(10);
                //map.setCenter(marker.getPosition());
            });
        }

        map.mapTypes.set("styled_map_vip", styledMapTypeVIP);
        map.setMapTypeId("styled_map_vip");
    }
    </script>';

    return $map;

}
?>