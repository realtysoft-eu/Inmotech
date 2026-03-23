<?php
 if(isset($_POST["ThemeSetting"])){
    global $wpdb;
    $table_name = $wpdb->prefix.'Inmolink_theme_setting';
    if(isset($_POST["series"])){
        for ($a = 0; $a < count($_POST["lang_slug"]); $a++){
            $wpdb->insert( 
                $table_name, array(
                    'lang_slug' => $_POST['lang_slug'][$a], 
                    'button_url' => $_POST['button_url'][$a], 
                    'button_text' => $_POST['button_text'][$a],
                    'property_sale' => $_POST['property_sale'][$a], 
                    'property_rent' => $_POST['property_rent'][$a], 
                    'holiday_homes' => $_POST['holiday_homes'][$a],
                    'no_property_sale' => $_POST['no_property_sale'][$a],
                    'no_property_rent' => $_POST['no_property_rent'][$a],
                    'no_property_holiday_homes' => $_POST['no_property_holiday_homes'][$a],  
                ),
                array( '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s') 
            );
        }
    }
} 

if(isset($_POST["remove"])){
    global $wpdb;
    $getid=$_POST['getid'];
    $table_name = $wpdb->prefix.'Inmolink_theme_setting';
    $wpdb->delete( $table_name, array( 'id' => $getid ) );
    $wpdb->show_errors();
}

if(isset($_POST['editControl'])) {

    $getid=$_POST['getid'];

    global $wpdb;   
    $table_name = $wpdb->prefix.'Inmolink_theme_setting';
    $wpdb->query("UPDATE $table_name SET `lang_slug`='".$_POST['lang_slug']."', `button_url`='".$_POST['button_url']."',`button_text`='".$_POST['button_text']."',`property_sale`='".$_POST['property_sale']."',`property_rent`='".$_POST['property_rent']."',`holiday_homes`='".$_POST['holiday_homes']."',`no_property_sale`='".$_POST['no_property_sale']."',`no_property_rent`='".$_POST['no_property_rent']."',`no_property_holiday_homes`='".$_POST['no_property_holiday_homes']."' WHERE `id`='$getid'"); 

}

//----------------footer_settings---------------
if(isset($_POST["addset"])){
    global $wpdb;
    $table_name = $wpdb->prefix.'Inmolink_footer_settings';
    if(isset($_POST["series"])){
        for ($a = 0; $a < count($_POST["lang_slug"]); $a++){
            $wpdb->insert( $table_name, 
                array(
                    'lang_slug' => $_POST['lang_slug'][$a], 
                    'properties_qty' => $_POST['properties_qty'][$a], 
                    'properties_filter' => $_POST['properties_filter'][$a], 
                    'property_url' => $_POST['property_url'][$a], 
                ),
                array( '%s', '%s', '%s', '%s') 
            );
        }
    }
}

if(isset($_POST["deleteeset"])){
    global $wpdb;
    $getid=$_POST['getid'];
    $table_name = $wpdb->prefix.'Inmolink_footer_settings';
    $wpdb->delete( $table_name, array( 'id' => $getid ) );
}

if(isset($_POST["edittset"])) {
    $getid=$_POST["getid"];
    global $wpdb;   
    $table_name = $wpdb->prefix.'Inmolink_footer_settings';
    $wpdb->query("UPDATE $table_name SET `lang_slug`='".$_POST['lang_slug']."', `properties_qty`='".$_POST['properties_qty']."',`properties_filter`='".$_POST['properties_filter']."',`property_url`='".$_POST['property_url']."' WHERE `id`='$getid'"); 
}

//----------------detail---------------
if(isset($_POST["addDetail"])) {
    global $wpdb;
    $table_name = $wpdb->prefix.'Inmolink_property_detail';
    if(isset($_POST["series"])){
        for ($a = 0; $a < count($_POST["lang_slug"]); $a++){
            $wpdb->insert( 
                $table_name, 
                array(
                'lang_slug' => $_POST['lang_slug'][$a], 
                'title' => $_POST['title'][$a], 
                'ref_no' => $_POST['ref_no'][$a], 
                'price' => $_POST['price'][$a], 
                'location' => $_POST['location'][$a],
                'sublocation' => $_POST['sublocation'][$a],
                'area' => $_POST['area'][$a], 
                'country' => $_POST['country'][$a],
                'property_type' => $_POST['property_type'][$a], 
                'bedrooms' => $_POST['bedrooms'][$a], 
                'bathrooms' => $_POST['bathrooms'][$a], 
                'plot_size' => $_POST['plot_size'][$a], 
                'living_area' => $_POST['living_area'][$a], 
                'terrace' => $_POST['terrace'][$a]),
                array( '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s') 
            );
        }
    }
}

if(isset($_POST["deleteeDetail"])){
    global $wpdb;
    $table_name = $wpdb->prefix.'Inmolink_property_detail';
    $getid=$_POST['getid'];
    $wpdb->delete( $table_name, array( 'id' => $getid ) );
}

if(isset($_POST['editDetail'])){
    $getid=$_POST['getid'];
    global $wpdb;
    $table_name = $wpdb->prefix.'Inmolink_property_detail';
    $wpdb->query("UPDATE $table_name SET `lang_slug`='".$_POST['lang_slug']."', `title`='".$_POST['title']."',`ref_no`='".$_POST['ref_no']."',`price`='".$_POST['price']."',`location`='".$_POST['location']."',`sublocation`='".$_POST['sublocation']."',`area`='".$_POST['area']."',`country`='".$_POST['country']."',`property_type`='".$_POST['property_type']."',`bedrooms`='".$_POST['bedrooms']."',`bathrooms`='".$_POST['bathrooms']."',`plot_size`='".$_POST['plot_size']."',`living_area`='".$_POST['living_area']."',`terrace`='".$_POST['terrace']."' WHERE `id`='$getid'"); 
}

//----------------search---------------
if(isset($_POST["addSearching"])){
    global $wpdb;
    $table_name = $wpdb->prefix.'Inmolink_property_search';
    if(isset($_POST["series"])){
        for ($a = 0; $a < count($_POST["lang_slug"]); $a++){
            $lang_slug = $_POST['lang_slug'][$a]; 
            $close_button = $_POST['close_button'][$a]; 
            $tab_sale = $_POST['tab_sale'][$a];
            $tab_rent_url = $_POST['tab_rent_url'][$a];
            $tab_dev = $_POST['tab_dev'][$a];
            $result_page_url= $_POST['result_page_url'][$a];
            $more_button = $_POST['more_button'][$a];
            $tab_sale_url = $_POST['tab_sale_url'][$a];
            $tab_holiday = $_POST['tab_holiday'][$a];
            $tab_dev_url = $_POST['tab_dev_url'][$a];
            $order_button = $_POST['order_button'][$a];
            $less_button = $_POST['less_button'][$a];
            $tab_rent = $_POST['tab_rent'][$a];
            $order_drop_down = $_POST['order_drop_down'][$a];
            $advanced_search = $_POST['advanced_search'][$a];
            $sale_price = $_POST['sale_price'][$a];
            $not_found_message = $_POST['not_found_message'][$a];
            $label_status_dropdown = $_POST['label_status_dropdown'][$a];
            $map_search = $_POST['map_search'][$a];
            $rent_price = $_POST['rent_price'][$a];
            $no_property_url = $_POST['no_property_url'][$a];
            $features_heading = $_POST['features_heading'][$a];
            $map_search_url = $_POST['map_search_url'][$a];
            $holiday_price = $_POST['holiday_price'][$a];
            $ref = $_POST['ref'][$a];
            $location = $_POST['location'][$a];
            $sublocation = $_POST['sublocation'][$a];
            $property_type = $_POST['property_type'][$a];
            $status = $_POST['status'][$a];
            $bed = $_POST['bed'][$a];
            $bath = $_POST['bath'][$a];
            $price = $_POST['price'][$a];
            $min_price = $_POST['min_price'][$a];
            $max_price = $_POST['max_price'][$a];
            $submit = $_POST['submit'][$a];
            $reset = $_POST['reset'][$a];
            $min_build = $_POST['min_build'][$a];
            $max_build = $_POST['max_build'][$a];
            $min_plot = $_POST['min_plot'][$a];
            $max_plot = $_POST['max_plot'][$a];
            $min_terrace = $_POST['min_terrace'][$a];
            $max_terrace = $_POST['max_terrace'][$a];
            $build_size_value = $_POST['build_size_value'][$a];
            $plot_size_value = $_POST['plot_size_value'][$a];
            $terrace_size_value = $_POST['terrace_size_value'][$a];
            $tab_holiday_url = $_POST['tab_holiday_url'][$a];
            $wpdb->query("INSERT INTO $table_name (`lang_slug`, `close_button`, `tab_sale`, `tab_rent_url`, `tab_dev`, `result_page_url`, `more_button`, `tab_sale_url`, `tab_holiday`, `tab_dev_url`, `order_button`, `less_button`, `tab_rent`, `order_drop_down`, `advanced_search`, `sale_price`, `not_found_message`, `label_status_dropdown`, `map_search`, `rent_price`, `no_property_url`, `features_heading`, `map_search_url`, `holiday_price`,`tab_holiday_url`,`ref`, `location`, `sublocation`, `property_type`, `status`, `bed`, `bath`, `price`, `min_price`, `max_price`, `submit`, `reset`, `min_build`, `max_build`, `min_plot`, `max_plot`, `min_terrace`,`max_terrace`, `build_size_value`, `plot_size_value`, `terrace_size_value`) VALUES ('$lang_slug','$close_button','$tab_sale', '$tab_rent_url','$tab_dev','$result_page_url','$more_button','$tab_sale_url','$tab_holiday','$tab_dev_url','$order_button','$less_button','$tab_rent','$order_drop_down','$advanced_search','$sale_price','$not_found_message','$label_status_dropdown','$map_search','$rent_price','$no_property_url','$features_heading','$map_search_url','$holiday_price','$tab_holiday_url','$ref','$location','$sublocation','$property_type','$status','$bed','$bath','$price','$min_price','$max_price','$submit','$reset','$min_build','$max_build','$min_plot','$max_plot','$min_terrace','$max_terrace','$build_size_value','$plot_size_value','$terrace_size_value')");
           // $lastid = $wpdb->insert_id;
           //$wpdb->query("INSERT INTO $tablename ( `Inmolink_property_search_id`) VALUES ('$ref','$location','$sublocation','$property_type','$status','$bed','$bath','$price','$min_price','$max_price','$submit','$reset','$lastid')");
        }
    }
}

if(isset($_POST['editsearch'])){
    global $wpdb;   
    $table_name = $wpdb->prefix.'Inmolink_property_search';
    $gettid=$_POST['gettid'];
    $wpdb->query("UPDATE $table_name SET `lang_slug`='".$_POST['lang_slug']."', `close_button`='".$_POST['close_button']."',`tab_sale`='".$_POST['tab_sale']."',`tab_rent_url`='".$_POST['tab_rent_url']."',`tab_dev`='".$_POST['tab_dev']."',`result_page_url`='".$_POST['result_page_url']."',`more_button`='".$_POST['more_button']."',`tab_sale_url`='".$_POST['tab_sale_url']."',`tab_holiday`='".$_POST['tab_holiday']."',`tab_dev_url`='".$_POST['tab_dev_url']."',`order_button`='".$_POST['order_button']."',`less_button`='".$_POST['less_button']."',`tab_rent`='".$_POST['tab_rent']."',`order_drop_down`='".$_POST['order_drop_down']."',`advanced_search`='".$_POST['advanced_search']."',`sale_price`='".$_POST['sale_price']."',`not_found_message`='".$_POST['not_found_message']."',`label_status_dropdown`='".$_POST['label_status_dropdown']."',`map_search`='".$_POST['map_search']."',`rent_price`='".$_POST['rent_price']."',`no_property_url`='".$_POST['no_property_url']."',`features_heading`='".$_POST['features_heading']."',`map_search_url`='".$_POST['map_search_url']."',`holiday_price`='".$_POST['holiday_price']."',`tab_holiday_url`='".$_POST['tab_holiday_url']."', `ref`='".$_POST['ref']."',`location`='".$_POST['location']."',`sublocation`='".$_POST['sublocation']."',`property_type`='".$_POST['property_type']."',`status`='".$_POST['status']."',`bed`='".$_POST['bed']."',`bath`='".$_POST['bath']."',`price`='".$_POST['price']."',`min_price`='".$_POST['min_price']."',`max_price`='".$_POST['max_price']."',`submit`='".$_POST['submit']."',`reset`='".$_POST['reset']."',`min_build`='".$_POST['min_build']."',`max_build`='".$_POST['max_build']."',`min_plot`='".$_POST['min_plot']."',`max_plot`='".$_POST['max_plot']."',`min_terrace`='".$_POST['min_terrace']."',`max_terrace`='".$_POST['max_terrace']."',`build_size_value`='".$_POST['build_size_value']."',`plot_size_value`='".$_POST['plot_size_value']."',`terrace_size_value`='".$_POST['terrace_size_value']."' WHERE `id`='$gettid'"); 
}

if(isset($_POST["deleteesearch"])){
    global $wpdb;
    $table_name = $wpdb->prefix.'Inmolink_property_search';
    $gettid=$_POST['gettid'];
    $wpdb->delete( $table_name, array( 'id' => $gettid ) );
}

//-----------listing---------
if(isset($_POST["addListing"])){
    global $wpdb;
    $table_name = $wpdb->prefix.'Inmolink_property_listing';
    if(isset($_POST["series"])){
    for ($a = 0; $a < count($_POST["lang_slug"]); $a++){
        $wpdb->insert( $table_name, 
            array(
                'lang_slug' => $_POST['lang_slug'][$a], 
                'read_more_button' => $_POST['read_more_button'][$a], 
                'properties_qty' => $_POST['properties_qty'][$a], 
                'detail_page_url' => $_POST['detail_page_url'][$a], 
                'from_list' => $_POST['from_list'][$a],
                'per_month' => $_POST['per_month'][$a], 
                'per_week' => $_POST['per_week'][$a],
                ),
                array( '%s', '%s', '%s', '%s', '%s', '%s', '%s') 
            );
        }
    }
}

if(isset($_POST["deleteelist"])){
    global $wpdb;
    $getid=$_POST['getid'];
    $table_name = $wpdb->prefix.'Inmolink_property_listing';
    $wpdb->delete( $table_name, array( 'id' => $getid ) );
}

if(isset($_POST['editlist'])) {
    $getid=$_POST['getid'];
    global $wpdb;
    $table_name = $wpdb->prefix.'Inmolink_property_listing';
    $wpdb->query("UPDATE $table_name SET `lang_slug`='".$_POST['lang_slug']."', `read_more_button`='".$_POST['read_more_button']."', `properties_qty`='".$_POST['properties_qty']."', `detail_page_url`='".$_POST['detail_page_url']."', `from_list`='".$_POST['from_list']."', `per_month`='".$_POST['per_month']."',  `per_week`='".$_POST['per_week']."' WHERE `id`='$getid'");
}
?>