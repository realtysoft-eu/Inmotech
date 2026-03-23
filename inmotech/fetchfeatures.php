<?php
//custom function for fetching features
function getfeatures( $parent_cat_id = '0' ){
  $locale = get_locale();
  if( get_locale() == 'en_US' ){
    $locale = 'en_GB';
  }
  // if( get_locale() == 'en_GB' ){
  //   $locale = 'en_US';
  // }
  if( isset($_GET['lang']) && $_GET['lang'] == 'all' ){
    $_GET['lang'] = 'en';
  }
  if( is_admin() && function_exists('pll_current_language') && isset($_GET['lang']) && $_GET['lang'] != 'en' ){
    $locale = pll_current_language('locale');
  }
  if( is_admin() && function_exists('trp_get_current_language') && isset($_GET['lang']) && $_GET['lang'] != 'en' ){
    $trp_settings = get_option('trp_settings');
    $current_language = trp_get_current_language();
    $locale = isset($trp_settings['translation-languages'][$current_language]) ? $trp_settings['translation-languages'][$current_language]['locale'] : 'en_US';
  }
  if( isset($_GET['lang']) && $_GET['lang'] == 'en' && $locale != 'en_GB' ){
      $locale = 'en_US';
  }
  if( function_exists( 'trp_get_languages' ) && isset($_GET['trp_lang']) && !empty($_GET['trp_lang']) ){
      $locale = $_GET['trp_lang'];
  }
  // $data = array(
  //   'ln' => $locale,
  //   'limit' => 1000
  // );

  // if( isset($_SESSION['all_features']) && !empty(trim($_SESSION['all_features'])) ){

  //    $result = unserialize( stripcslashes($_SESSION['all_features']) );

  // } else {

  //   $fetchFeature  = Connection::get_feature();
  //   $url= $fetchFeature.'?ln='.$data['ln'];
  //   $response = Connection::executeCurlRequest($url);
  //   $result = json_decode($response, true);
  //   $_SESSION['all_features'] = serialize($result);
    
  // }

  $result = get_option('result_features');
  if( !empty(trim($result)) ){
    $result = unserialize( stripslashes($result) );
    $result = ( isset($result[ $locale ]) ) ? $result[ $locale ] : "";
  }

  // var_dump($result);
  // die;

  if( !empty(trim($parent_cat_id)) && $parent_cat_id != '0' ){ //parent start

    $data = [];
    if( isset($result['data']) && is_array($result['data']) && count($result['data'])>0 ){
        foreach ( $result['data'] as $value) {

          if( isset($value['id']) && ( $value['id'] == $parent_cat_id || str_contains($value['name'], $parent_cat_id) ) ){
            $data = $value;
          }

        }
    }

    return $data;

  } //parent end

  else { //no parent start

    $data = [];
    if( isset($result['data']) && is_array($result['data']) && count($result['data'])>0 ){
        foreach ( $result['data'] as $value) {

          $data[] = $value;

        }
    }
    return $data;

  } //no parent - end

}

// echo '<pre>';
// var_dump(getfeatures());
// echo '</pre>';
// die;


//custom function for fetching specific feature
function get_specific_feature( $feature_id = '0', $data_type = 'parent' ){ 

  $locale = get_locale();
  if( isset($_GET['lang']) && $_GET['lang'] == 'all' ){
    $_GET['lang'] = 'en';
  }
  if( is_admin() && function_exists('pll_current_language') && isset($_GET['lang']) && $_GET['lang'] != 'en' ){
    $locale = pll_current_language('locale');
  }
  if( is_admin() && function_exists('trp_get_current_language') && isset($_GET['lang']) && $_GET['lang'] != 'en' ){
    $trp_settings = get_option('trp_settings');
    $current_language = trp_get_current_language();
    $locale = isset($trp_settings['translation-languages'][$current_language]) ? $trp_settings['translation-languages'][$current_language]['locale'] : 'en_US';
  }

  $value_ids = $feature_id;
  $feature_ids = $feature_id;

  // $data = array(
  //   'ln' => $locale,
  //   'limit' => 1000,
  //   'value_ids' => $value_ids,
  //   'feature_ids' => $feature_ids
  // );

  // if( $data_type == 'parent' ){
  //   $filter_by = 'feature_ids='.$data['feature_ids'];
  // } else {
  //   $filter_by = 'value_ids='.$data['value_ids'];
  // }

  // // $fetchFeature  = Connection::get_feature();
  // // $url= $fetchFeature.'?ln='.$data['ln'].'&'.$filter_by;
  // // // echo $url; die; 
  // // $response = Connection::executeCurlRequest($url);
  // // $result = json_decode($response, true);

  $result = get_option('result_features');
  if( !empty(trim($result)) ){
    $result = unserialize( stripslashes($result) );
    $result = ( isset($result[ $locale ]) ) ? $result[ $locale ] : "";
  }

  // if( $data_type == 'parent' ){

  //   $return_data = $result['data'];

  // } else {

  //   $return_data = [];
  //   foreach( $result['data'] as $dt ){
  //     foreach($dt['value_ids'] as $value) {
  //         $return_data[] = $value;
  //     }
  //   }

  // }

  $feature_id_exp = explode(",", $feature_id);

  $return_data = [];
  if( $data_type == 'parent' ){
    
    if( isset($result['data']) ){
      foreach( $result['data'] as $rw ){
        if( in_array($rw['id'], $feature_id_exp) ){
            $return_data[] = $rw;
        }
      }
    }

  } else {

    if( isset($result['data']) ){
      foreach( $result['data'] as $rw ){
        foreach($rw['value_ids'] as $value) {
          if( in_array($value['id'], $feature_id_exp) ){
              $return_data[] = $value;
          }
        }
      }
    }

  }

  return $return_data;

}