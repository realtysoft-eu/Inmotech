<?php
//custom function for fetching labels
function getlabels( $code = '', $lang = '' ){
  if( empty(trim($lang)) ){
    $lang = get_locale();
    // if( get_locale() == 'en_GB' ){
    //   $lang = 'en_US';
    // }
    // if( isset($_GET['lang']) && $_GET['lang'] == 'all' ){
    //   $_GET['lang'] = 'en';
    // }
    // if( is_admin() && function_exists('pll_current_language') && isset($_GET['lang']) && $_GET['lang'] != 'en' ){
    //   $lang = pll_current_language('locale');
    // }
  }

  // if( isset($_SESSION['all_labels_'.$lang]) && !empty(trim($_SESSION['all_labels_'.$lang])) ){

  //    $result = unserialize( stripcslashes($_SESSION['all_labels_'.$lang]) );

  // } else {

  //   $fetchLabels = Connection::get_labels( $lang );
  //   $response = Connection::executeCurlRequest($fetchLabels);
  //   $result = json_decode($response, true);
  //   $_SESSION['all_labels_'.$lang] = serialize($result);

  // }

  $result = get_option('result_labels');
  if( !empty(trim($result)) ){
    $result = unserialize( stripslashes($result) );
  }

  // var_dump($result);
  // die;

  //if have code start
  if( isset($code) && !empty(trim($code)) ){

    $data = '';
    if( is_array($result['data']) && count($result['data'])>0 ){
        foreach ( $result['data'] as $value ) {
          $code_name = $value['code'];
          $lang_name = $value[ $lang ];
          if( isset($code_name) && $code_name == $code ){ 
            $data = $lang_name; 
          }
        }
    }
    return $data;

  } //if have code end
  else {

    $data = [];
    if( is_array($result['data']) && count($result['data'])>0 ){
        foreach ( $result['data'] as $value ) {
          $data[] = $value;
        }
    }
    return $data;

  }

}

// echo '<pre>';
// var_dump(getlabels());
// echo '</pre>';
// die;