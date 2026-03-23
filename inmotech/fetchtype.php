<?php
//custom function for fetching locations
function gettypes( $parent_cat_id = '0' ){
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

  // if( isset($_SESSION['all_types']) && !empty(trim($_SESSION['all_types'])) ){

  //    $result = unserialize( stripcslashes($_SESSION['all_types']) );

  // } else {

  //   $fetchType  = Connection::get_type();
  //   $url= $fetchType.'&ln='.$data['ln'];
  //   $response = Connection::executeCurlRequest($url);
  //   $result = json_decode($response, true);
  //   $_SESSION['all_types'] = serialize($result);

  // }

  $inmolink_options = get_option('inmolink_option_name');
  $show_sequence_property_type= ( isset($inmolink_options['show_sequence_property_type']) ) ? $inmolink_options['show_sequence_property_type'] : "alphabetical";

  $result = get_option('result_types');
  if( !empty(trim($result)) ){
    $result = unserialize( stripslashes($result) );
    $result = ( isset($result[ $locale ]) ) ? $result[ $locale ] : "";
  }

  if( $show_sequence_property_type == 'website' ){
    $web_order_property_type = get_option('web_order_property_type');
    if( !empty(trim($web_order_property_type)) ){
      $web_order_property_type = unserialize( stripslashes($web_order_property_type) );
      // echo '<pre>';
      // var_dump($web_order_property_type);
      // echo '</pre>';
      if( isset($web_order_property_type[ $locale ]) ){
        // var_dump($web_order_property_type);
        $result = $web_order_property_type[ $locale ];
      }
    }
  }
  
  if( !empty(trim($parent_cat_id)) ){ //parent start

    $data = [];
    if( isset($result['data']) && is_array($result['data']) && count($result['data'])>0 ){
        foreach ( $result['data'] as $value) {

          if( isset($value['parent_id']) && ( $value['parent_id'] == $parent_cat_id || str_contains($value['name'], $parent_cat_id) ) ){
            $data[ $value['name'] ] = $value;
          }

        }
    }
    if( $show_sequence_property_type == 'alphabetical' ){
      sort($data);
    }
    return $data;

  } //parent end

  else { //no parent start

    $data = [];
    if( isset($result['data']) && is_array($result['data']) && count($result['data'])>0 ){
        foreach ( $result['data'] as $value) {

          if( isset($value['parent_id']) && $value['parent_id'] == false ) {
            $data[ $value['name'] ] = $value;
          }

        }
    }
    if( $show_sequence_property_type == 'alphabetical' ){
      sort($data);
    }
    return $data;

  } //no parent - end

}

// echo '<pre>';
// var_dump(gettypes());
// echo '</pre>';
// die;

//for website ordering.. 
add_action('wp_ajax_web_save_property_type_order', 'web_save_property_type_order_func');
add_action('wp_ajax_nopriv_web_save_property_type_order', 'web_save_property_type_order_func');
function web_save_property_type_order_func(){

  $order = ( isset($_REQUEST['order']) && !empty($_REQUEST['order']) ) ? $_REQUEST['order'] : "";

  $locale = get_locale();
  if( get_locale() == 'en_US' ){
    $locale = 'en_GB';
  }
  // if( get_locale() == 'en_GB' ){
  //   $locale = 'en_US';
  // }
  if( isset($_REQUEST['lang']) && $_REQUEST['lang'] == 'all' ){
    $_REQUEST['lang'] = 'en';
  }
  if( is_admin() && function_exists('pll_current_language') && isset($_REQUEST['lang']) && $_REQUEST['lang'] != 'en' ){
    $locale = pll_current_language('locale');
  }
  if( is_admin() && function_exists('trp_get_current_language') && isset($_REQUEST['lang']) && $_REQUEST['lang'] != 'en' ){
    $trp_settings = get_option('trp_settings');
    $current_language = trp_get_current_language();
    $locale = isset($trp_settings['translation-languages'][$current_language]) ? $trp_settings['translation-languages'][$current_language]['locale'] : 'en_US';
  }
  if( isset($_REQUEST['lang']) && $_REQUEST['lang'] == 'en' && $locale != 'en_GB' ){
      $locale = 'en_US';
  }
  if( function_exists( 'trp_get_languages' ) && isset($_REQUEST['lang']) && !empty($_REQUEST['lang']) ){
      $locale = $_REQUEST['lang'];
  }

  $seq_web_property_types = [];

  foreach( $order as $oo ){
    ///
    if( isset($oo['id']) ){
      $oo_exp = explode("<<>>", $oo['id']);
      $seq_web_property_types[] = array(
        "id" => $oo_exp['0'],
        "name" => $oo_exp['1'],
        "parent_id" => $oo_exp['2'],
        "slug" => $oo_exp['3'],
        "counts" => unserialize(stripslashes(htmlspecialchars_decode($chl_exp['4'], ENT_QUOTES)))
      );
    }
    //
    if( isset($oo['children']) ){
      foreach($oo['children'] as $chl){

          $chl_exp = explode("<<>>", $chl);
          $seq_web_property_types[] = array(
            "id" => $chl_exp['0'],
            "name" => $chl_exp['1'],
            "parent_id" => $chl_exp['2'],
            "slug" => $chl_exp['3'],
            "counts" => unserialize(stripslashes(htmlspecialchars_decode($chl_exp['4'], ENT_QUOTES)))
          );

      }
    }
    ///
  }

  $web_order_property_type = get_option('web_order_property_type');
  if( !empty(trim($web_order_property_type)) ){
    $data = unserialize( stripslashes($web_order_property_type) );
  }

  $data[ $locale ] = array(
    'counts' => count($seq_web_property_types),
    'data' => $seq_web_property_types,
    'page' => '1',
    'lang' => '',
    'pages' => '1'
  );

  $data = addslashes(serialize($data));
  update_option('web_order_property_type', $data);

  die;

}