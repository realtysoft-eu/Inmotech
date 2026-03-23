<?php
//custom function for fetching locations
function getlocations( $loc_type = '', $parent_cat_id = '' ){

  // if( isset($_SESSION['all_locations']) && !empty(trim($_SESSION['all_locations'])) ){

  //    $result = unserialize( stripcslashes($_SESSION['all_locations']) );

  // } else {

  // $fetchLocation = Connection::get_location( $loc_type, $parent_cat_id );
  // $response = Connection::executeCurlRequest($fetchLocation);
  // $result = json_decode($response, true);
  // $_SESSION['all_locations'] = serialize($result);

  // }

  $inmolink_options = get_option('inmolink_option_name');
  $show_sequence_location = ( isset($inmolink_options['show_sequence_location']) ) ? $inmolink_options['show_sequence_location'] : "alphabetical";

  $result = get_option('result_locations');
  if( !empty(trim($result)) ){
    $result = unserialize( stripslashes($result) );
  }

  if( $show_sequence_location == 'website' ){
    $web_order_locations = get_option('web_order_locations_'.$loc_type);
    if( !empty(trim($web_order_locations)) ){
      // var_dump($web_order_locations);
      $result = unserialize( stripslashes($web_order_locations) );
    }
  }

  // echo '<pre>';
  // var_dump($result);
  // echo '</pre>';
  // die;

  if( !empty(trim($parent_cat_id)) ){ //parent start

    $data = [];
    if( is_array($result['data']) && count($result['data'])>0 ){
        foreach ( $result['data'] as $value) {

          if( ( isset($loc_type) && $loc_type == $value['type'] ) && isset($value['parent_id']) && ( $value['parent_id'] == $parent_cat_id || str_contains($value['name'], $parent_cat_id) ) ){
            $data[ $value['name'] ] = $value;
          }
          else if( ( !isset($loc_type) || empty(trim($loc_type)) ) && isset($value['parent_id']) && ( $value['parent_id'] == $parent_cat_id || str_contains($value['name'], $parent_cat_id) ) ){
            $data[ $value['name'] ] = $value;
          }

        }
    }

    if( $show_sequence_location == 'alphabetical' ){
      sort($data);
    }

    return $data;

  } //parent end

  else { //no parent start

    $data = [];
    if( is_array($result['data']) && count($result['data'])>0 ){
        foreach ( $result['data'] as $value) {

          if( isset($loc_type) && $loc_type == $value['type'] ){
            $data[ $value['name'] ] = $value;
          } else if( !isset($loc_type) || empty(trim($loc_type)) ) {
            $data[ $value['name'] ] = $value;
          }

        }
    }

    if( $show_sequence_location == 'alphabetical' ){
      sort($data);
    }

    return $data;

  } //no parent - end

}

function get_specific_location( $locid = '0' ){

  $inmolink_options = get_option('inmolink_option_name');
  $show_sequence_location = ( isset($inmolink_options['show_sequence_location']) ) ? $inmolink_options['show_sequence_location'] : "alphabetical";

  $result = get_option('result_locations');
  if( !empty(trim($result)) ){
    $result = unserialize( stripslashes($result) );
  }

  $data = [];
  $locid_exp = explode(", ", $locid);
  if( is_array($result['data']) && count($result['data'])>0 ){
    foreach ( $result['data'] as $value) {

      if( in_array($value['id'], $locid_exp) ){
        $data[ $value['name'] ] = $value;
      }

    }
  }

  if( $show_sequence_location == 'alphabetical' ){
    sort($data);
  }

  return $data;

}

// echo '<pre>';
// var_dump( getlocations("municipality") );
// echo '</pre>';
// die;


//for website ordering.. 
add_action('wp_ajax_web_save_location_order', 'web_save_location_order_func');
add_action('wp_ajax_nopriv_web_save_location_order', 'web_save_location_order_func');
function web_save_location_order_func(){

  $order = ( isset($_REQUEST['order']) && !empty($_REQUEST['order']) ) ? $_REQUEST['order'] : "";
  $type = ( isset($_REQUEST['type']) && !empty($_REQUEST['type']) ) ? $_REQUEST['type'] : "";

  $seq_web_locations = [];

  foreach( $order as $oo ){
    ///
    $oo_exp = explode("<<>>", $oo);
    $seq_web_locations[] = array(
      "id" => $oo_exp['0'],
      "name" => $oo_exp['1'],
      "parent_id" => $oo_exp['2'],
      "type" => $oo_exp['3'],
      "zipcode" => $oo_exp['4'],
      "counts" => unserialize(stripslashes(htmlspecialchars_decode($chl_exp['5'], ENT_QUOTES))),
      "coordinates" => unserialize(stripslashes(htmlspecialchars_decode($chl_exp['6'], ENT_QUOTES)))
    );
    ///
  }

  $data = array(
    'counts' => count($seq_web_locations),
    'data' => $seq_web_locations,
    'page' => '1',
    'pages' => '1'
  );

  // echo '<pre>';
  // var_dump($data);
  // echo '</pre>';

  $data = addslashes(serialize($data));
  if( !empty($type) ){
    update_option('web_order_locations_'.$type, $data);
  }

  die;

}