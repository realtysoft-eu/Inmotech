<?php
require_once(INMO__PLUGIN_DIR.'Connection.php');
class InmolinkSettings {

  /**
   * Holds the values to be used in the fields callbacks
   */
  private $options;

  /**
   * Start up
   */
  public function __construct() {
    add_action( 'admin_menu', array( $this, 'inmolink_plugin_page' ) );
    add_action( 'admin_init', array( $this, 'page_init' ) );
  }

  /**
   * Add options page
   */
  public function inmolink_plugin_page() {
    // This page will be under "Settings"
    add_options_page(
      'Inmolink Settings',
      'InmoTech API',
      'manage_options',
      'inmolink',
      array( $this, 'inmolink_admin_page' )
    );

    // This page will be under "Settings"
    add_options_page(
      'Inmolink Slugs',
      'InmoTech Slugs',
      'manage_options',
      'inmolink-slugs',
      array( $this, 'inmolink_admin_page_slugs' )
    );
  }

  /**
   * Options page callback
   */
  public function inmolink_admin_page() {
    // Set class property
    $this->options = get_option( 'inmolink_option_name' );
    ?>
    <div class="wrap">
        <h1>Inmolink API Settings</h1>
        <form method="post" action="options.php">
        <?php
          // This prints out all hidden setting fields
          settings_fields( 'inmolink_option_group' );
          do_settings_sections( 'inmolink-setting-admin' );
          submit_button();
        ?>
        </form>
    </div>

    <BR>
    <h2>Kyero Search</h2>
    <p>Kyero search template settings</p>
    <?php if ( isset($_GET['kyero_submit']) && $_GET['kyero_submit'] == 'ok' ){

      update_option('clabel', $_POST['clabel']);

      update_option('section_status_list', $_POST['section_status_list']);
      // update_option('section_features_list', $_POST['section_features_list']);

            
      if( isset($_POST['section_outside_space_list_enable']) ){
        update_option('section_outside_space_list_enable', '1');
      } else {
        update_option('section_outside_space_list_enable', '0');
      }

      update_option('section_outside_space_list', $_POST['section_outside_space_list']);


      if( isset($_POST['section_pool_list_enable']) ){
        update_option('section_pool_list_enable', '1');
      } else {
        update_option('section_pool_list_enable', '0');
      }

      update_option('section_pool_list', $_POST['section_pool_list']);


      if( isset($_POST['section_location_list_enable']) ){
        update_option('section_location_list_enable', '1');
      } else {
        update_option('section_location_list_enable', '0');
      }

      update_option('section_location_list', $_POST['section_location_list']);


      if( isset($_POST['sec_feature']) ){
        update_option('sec_feature', $_POST['sec_feature']);
      } else {
        update_option('sec_feature', '');
      }

      echo '<script>window.location="'.add_query_arg( array('success'=>'2'), remove_query_arg( array('kyero_submit') ) ).'"</script>';

    } ?>

    <form method="post" action="<?php echo add_query_arg( array('kyero_submit'=>'ok') ); ?>">

      <table class="form-table" role="presentation">
         <tbody>
            <tr>
               <th scope="row">Labels:</th>
               <td>
                  <?php 
                  if( function_exists('inmolink_get_languages') ){
                    $languages = inmolink_get_languages();
                  } 
                  else if ( function_exists( 'trp_get_languages' ) ) {
                    $translatepress_languages = trp_get_languages();
                    $languages = [];
                    foreach($translatepress_languages as $local => $name){
                      $languages[$local] = $local;
                    }
                  }
                  else {
                    $languages = apply_filters( 'wpml_active_languages', NULL, 'orderby=id&order=desc' );
                  }

                  $langs = [];
                  foreach( $languages as $lang_slug => $lang_arra ){
                    
                    if( isset($lang_arra['default_locale']) && !empty($lang_arra['default_locale']) ){
                      $langs[] = $lang_arra['default_locale'];
                    }
                    $langs[] = $lang_arra['locale'];

                  }
    
                  if ( function_exists( 'trp_get_languages' ) ) {
                    $translatepress_languages = trp_get_languages();
                    foreach($translatepress_languages as $local => $name){
                      $langs[] = $local;
                    }
                  } 
                    
                  echo '<div style="display:flex;gap:20px;flex-wrap:wrap;">';
                  foreach( $langs as $lang ){
                    
                    echo '<div style="width:23%;">';

                      echo '<h3>Language: '.explode("_", $lang)[0].'</h3>';

                      $cform_labls[$lang] = array(
                        'plstype' => 'Please type minimum {count} characters...', 
                        'loading_results' => 'Loading results...', 
                        'area' => 'Area', 
                        'municipality' => 'Municipality',
                        'city' => 'City',
                        'province' => 'Province',
                        'any' => 'Any',
                        'more_filters' => 'More Filters',
                        'min' => 'Min.',
                        'max' => 'Max.',
                        'outside_space' => 'Outside Space',
                        'pool' => 'Pool'
                      );

                      $clabels = get_option('clabel');

                      foreach( $cform_labls[$lang] as $lbl_key => $lbl_name ){
                        $vl = ( isset($clabels[$lang][$lbl_key]) ) ? $clabels[$lang][$lbl_key] : "";
                        echo '<p>
                          <label style="display:block;margin:0 0 4px;">'.$lbl_name.'</label>
                          <input type="text" name="clabel['.$lang.']['.$lbl_key.']" value="'.$vl.'" />
                        </p>';
                      }

                    echo '</div>';

                  }
                  echo '</div>';
                  ?>
               </td>
            </tr>
            <tr>
               <th scope="row">"Status" section:</th>
               <td>
                  <select name="section_status_list[]" multiple class="select2" style="width:100%;height:120px;">
                  <?php 
                  $selected_section_status_list = get_option('section_status_list');
                  $label_status_dropdown = ( !empty(getlabels('label_status_dropdown')) ) ? getlabels('label_status_dropdown') : "resale|Sale,development|New Developments,long_rental|Rent,short_rental|Holiday";
                  if( !empty($label_status_dropdown) ){
                    $label_status_dropdown_exp = explode(",", $label_status_dropdown);
                    foreach( $label_status_dropdown_exp as $opt ){

                      $opt_exp = explode("|", $opt);
                      $val = ( isset($opt_exp[0]) && !empty($opt_exp[0]) ) ? $opt_exp[0] : "";
                      $name = ( isset($opt_exp[1]) && !empty($opt_exp[1]) ) ? $opt_exp[1] : "";

                      $selected_ltype = (is_array($selected_section_status_list) && in_array($val.'___'.$name, $selected_section_status_list)) ? "selected" : "";

                      echo '<option '.$selected_ltype.' value="'.$val.'___'.$name.'">'.$name.'</option>';

                    }
                  } ?>
                  </select>
               </td>
            </tr>

            <?php /*<tr>
               <th scope="row">Choose features to show in "Features" section:</th>
               <td>
                  <select name="section_features_list[]" multiple class="select2" style="width:100%;height:120px;">
                  <?php $selected_section_features_list = get_option('section_features_list');
                  $features = getfeatures();
                  foreach( $features as $ftr ){

                    $selected_main_feature = (is_array($selected_section_features_list) && in_array($ftr['id'], $selected_section_features_list)) ? "selected" : "";
                    echo '<option '.$selected_main_feature.' value="'.$ftr['id'].'">'.$ftr['name'].'</option>';

                    if( isset($ftr['value_ids']) && count($ftr['value_ids']) > 0 ){
                      foreach( $ftr['value_ids'] as $vftr ){

                        $selected_sub_feature = (is_array($selected_section_features_list) && in_array($vftr['id'], $selected_section_features_list)) ? "selected" : "";
                        echo '<option '.$selected_sub_feature.' value="'.$vftr['id'].'">- '.$vftr['name'].'</option>';

                      }
                    }

                  } ?>
                  </select>
               </td>
            </tr>*/ ?>

            <tr>
               <th scope="row">Choose features to show in "Outside Space" section:</th>
               <td>
                  <label style="display:block;margin:0 0 20px;"><input style="width:auto;" type="checkbox" value="1" name="section_outside_space_list_enable" 
                    <?php echo ( get_option('section_outside_space_list_enable') == '1' ) ? 'checked' : ''; ?>
                  > Enable section?</label>

                  <select name="section_outside_space_list[]" multiple class="select2" style="width:100%;height:120px;">
                  <?php $selected_section_outside_space_list = get_option('section_outside_space_list');
                  $features = getfeatures();
                  foreach( $features as $ftr ){

                    $selected_main_outside_space = (is_array($selected_section_outside_space_list) && in_array($ftr['id'], $selected_section_outside_space_list)) ? "selected" : "";
                    echo '<option '.$selected_main_outside_space.' value="'.$ftr['id'].'">'.$ftr['name'].'</option>';

                    if( isset($ftr['value_ids']) && count($ftr['value_ids']) > 0 ){
                      foreach( $ftr['value_ids'] as $vftr ){

                        $selected_sub_outside_space = (is_array($selected_section_outside_space_list) && in_array($vftr['id'], $selected_section_outside_space_list)) ? "selected" : "";
                        echo '<option '.$selected_sub_outside_space.' value="'.$vftr['id'].'">- '.$vftr['name'].'</option>';

                      }
                    }

                  } ?>
                  </select>
               </td>
            </tr>

            <tr>
               <th scope="row">Choose features to show in "Pool" section:</th>
               <td>
                  <label style="display:block;margin:0 0 20px;"><input style="width:auto;" type="checkbox" value="1" name="section_pool_list_enable" 
                    <?php echo ( get_option('section_pool_list_enable') == '1' ) ? 'checked' : ''; ?>
                  > Enable section?</label>

                  <select name="section_pool_list[]" multiple class="select2" style="width:100%;height:120px;">
                  <?php $selected_section_pool_list = get_option('section_pool_list');
                  $features = getfeatures();
                  foreach( $features as $ftr ){

                    $selected_main_pool = (is_array($selected_section_pool_list) && in_array($ftr['id'], $selected_section_pool_list)) ? "selected" : "";
                    echo '<option '.$selected_main_pool.' value="'.$ftr['id'].'">'.$ftr['name'].'</option>';

                    if( isset($ftr['value_ids']) && count($ftr['value_ids']) > 0 ){
                      foreach( $ftr['value_ids'] as $vftr ){

                        $selected_sub_pool = (is_array($selected_section_pool_list) && in_array($vftr['id'], $selected_section_pool_list)) ? "selected" : "";
                        echo '<option '.$selected_sub_pool.' value="'.$vftr['id'].'">- '.$vftr['name'].'</option>';

                      }
                    }

                  } ?>
                  </select>
               </td>
            </tr>

            <tr>
               <th scope="row">Choose features to show in "Location" section:</th>
               <td>
                  <label style="display:block;margin:0 0 20px;"><input style="width:auto;" type="checkbox" value="1" name="section_location_list_enable" 
                    <?php echo ( get_option('section_location_list_enable') == '1' ) ? 'checked' : ''; ?>
                  > Enable section?</label>

                  <select name="section_location_list[]" multiple class="select2" style="width:100%;height:120px;">
                  <?php $selected_section_location_list = get_option('section_location_list');
                  $features = getfeatures();
                  foreach( $features as $ftr ){

                    $selected_main_location = (is_array($selected_section_location_list) && in_array($ftr['id'], $selected_section_location_list)) ? "selected" : "";
                    echo '<option '.$selected_main_location.' value="'.$ftr['id'].'">'.$ftr['name'].'</option>';

                    if( isset($ftr['value_ids']) && count($ftr['value_ids']) > 0 ){
                      foreach( $ftr['value_ids'] as $vftr ){
                        
                        $selected_sub_location = (is_array($selected_section_location_list) && in_array($vftr['id'], $selected_section_location_list)) ? "selected" : "";
                        echo '<option '.$selected_sub_location.' value="'.$vftr['id'].'">- '.$vftr['name'].'</option>';

                      }
                    }

                  } ?>
                  </select>
               </td>
            </tr>

            <tr>
              <th scope="row">Add features filter sections</th>
              <td>
                <div class="feature_filters_rw">
                    <?php 
                    $sec_feature = get_option('sec_feature');
                    if( is_array($sec_feature) ){
                      foreach( $sec_feature as $key => $val ) {

                        ?>
                        <div class="feature_sec_rw" style="background: #eee;padding: 15px;border-radius: 5px;margin: 0 0 20px;">

                          <p><b style="display:block;margin:0 0 5px;">Filter title:</b><input type="text" placeholder="Type here.. " name="sec_feature[<?php echo $key; ?>][title]" value="<?php echo $val['title']; ?>" /></p>

                          <p><b style="display:block;margin:0 0 5px;">Choose Features:</b>
                            <select name="sec_feature[<?php echo $key; ?>][list][]" multiple class="select2" style="width:100%;height:120px;">
                              <?php $selected_section_location_list = $val['list'];
                              $features = getfeatures();
                              foreach( $features as $ftr ){

                                $selected_main_location = (is_array($selected_section_location_list) && in_array($ftr['id'], $selected_section_location_list)) ? "selected" : "";
                                echo '<option '.$selected_main_location.' value="'.$ftr['id'].'">'.$ftr['name'].'</option>';

                                if( isset($ftr['value_ids']) && count($ftr['value_ids']) > 0 ){
                                  foreach( $ftr['value_ids'] as $vftr ){
                                    
                                    $selected_sub_location = (is_array($selected_section_location_list) && in_array($vftr['id'], $selected_section_location_list)) ? "selected" : "";
                                    echo '<option '.$selected_sub_location.' value="'.$vftr['id'].'">- '.$vftr['name'].'</option>';

                                  }
                                }

                              } ?>
                              </select>
                          </p>

                          <p><a href="javascript:;" onclick="jQuery(this).parent('p').parent('div').remove();">Remove</a></p>

                        </div>
                        <?php

                      }
                    }
                    ?>
                </div>
                <a href="javascript:;" class="add_feature_sec">Add feature section</a>
              </td>
            </tr>

         </tbody>
      </table>
      
      <p class="submit"><button type="submit" name="submit" id="submit" class="button button-primary">Save Changes</button></p>

    </form>

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
    jQuery(document).ready(function() {

        jQuery('.select2').select2();

        jQuery('.add_feature_sec').click(function(e){

          e.preventDefault();

          var len = jQuery('.feature_filters_rw .feature_sec_rw').length;
          var newlen = generateRandomKey();

          var html = '<div class="feature_sec_rw" style="background: #eee;padding: 15px;border-radius: 5px;margin: 0 0 20px;">\
            <p><b style="display:block;margin:0 0 5px;">Filter title:</b><input type="text" placeholder="Type here.. " name="sec_feature['+newlen+'][title]" /></p>\
            <p><b style="display:block;margin:0 0 5px;">Choose Features:</b>\
              <select name="sec_feature['+newlen+'][list][]" multiple class="select2" style="width:100%;height:120px;">\
                <?php $selected_section_location_list = '';
                $features = getfeatures();
                foreach( $features as $ftr ){

                  $selected_main_location = (is_array($selected_section_location_list) && in_array($ftr['id'], $selected_section_location_list)) ? "selected" : "";
                  echo '<option '.$selected_main_location.' value="'.$ftr['id'].'">'.$ftr['name'].'</option>';

                  if( isset($ftr['value_ids']) && count($ftr['value_ids']) > 0 ){
                    foreach( $ftr['value_ids'] as $vftr ){
                      
                      $selected_sub_location = (is_array($selected_section_location_list) && in_array($vftr['id'], $selected_section_location_list)) ? "selected" : "";
                      echo '<option '.$selected_sub_location.' value="'.$vftr['id'].'">- '.$vftr['name'].'</option>';

                    }
                  }

                } ?>
                </select>\
            </p>\
            <p><a href="javascript:;" onclick="jQuery(this).parent(\'p\').parent(\'div\').remove();">Remove</a></p>\
          </div>';

          jQuery('.feature_filters_rw').append(html);
          jQuery('.select2').select2();

        });

    });

    function generateRandomKey() {
      return Math.random().toString(36).substr(2, 9) + Date.now().toString(36);
    }
    </script>

    <?php if( isset($_GET['success']) && $_GET['success'] == '2' ){
      echo '<p style="color:green;">Form is submitted successfully.</p>';
    } ?>
    
    <BR>
    <h2>Import Data</h2>
    <p>NOTE: Allow several minutes for this process to complete.</p>
    <p><a href="javascript:;" onclick="import_loc()"><button type="button">Import</button></a></p>
    <div id="respp"></div>

    <script>function import_loc(){
      
      jQuery('#respp').html('<p>Data importing in progress..</p>');

      jQuery.ajax({
        url: "<?php echo admin_url('admin-ajax.php'); ?>",
        dataType: 'json',
        data: {
          action : 'import_data_ajax',
          nonce: '<?php echo rand(); ?>'
        },
        success: function(resp){
          jQuery('#respp').html(resp);
        },
        error: function(xhr, resp){
          jQuery('#respp').html(xhr.responseText);
        }
      });

    }</script>
    <?php 
    /*
    * Import forms
    */
    // if(isset($_POST['importlocation'])){
    //   inmolink_listing_location_data();
    // }
    // if(isset($_POST['importtype'])){
    //  inmolink_listing_property_types_data();
    // }
    // if(isset($_POST['importfeatures'])){
    //   inmolink_listing_property_features_data();
    // }
    /*?
    <form method="post">
      <h2>Import Location</h2>
      <input type="submit" name="importlocation" value="Import">
      <span>NOTE: Allow several minutes for this process to complete.</span>
    </form>

    <form method="post">
      <h2>Import Types</h2>
      <input type="submit" name="importtype" value="Import">
      <span>NOTE: Allow several minutes for this process to complete.</span>
    </form>

    <form method="post">
      <h2>Import Features</h2>
      <input type="submit" name="importfeatures" value="Import">
      <span>NOTE: Allow several minutes for this process to complete.</span>
    </form>
    <?php*/
  }

  /**
   * Options page callback
   */
  public function inmolink_admin_page_slugs() {

    wp_enqueue_script('jquery-ui-sortable');

    $inmolink_options = get_option('inmolink_option_name');
    $show_sequence_location = ( isset($inmolink_options['show_sequence_location']) ) ? $inmolink_options['show_sequence_location'] : "alphabetical";
    $show_sequence_property_type = ( isset($inmolink_options['show_sequence_property_type']) ) ? $inmolink_options['show_sequence_property_type'] : "alphabetical";
    ?>
    <div class="wrap">

        <h1>Inmolink Slugs</h1>
        <p style="color:red;font-style:italic;">For re-ordering, please set option to "Website Sequence" first in Inmotech API settings page.</p>

        <?php 
        if ( function_exists( 'trp_get_languages' ) ) {

          $translatepress_languages = trp_get_languages();
          $languages = [];
          foreach($translatepress_languages as $local => $name){
            $languages[$local] = $local;
          }
          ?>
          <form action="<?php echo remove_query_arg(array('trp_lang')); ?>" method="GET" style="background:rgba(0,0,0,.07);padding:15px;border-radius:10px;">
            <?php if ( isset($_GET) ){
              foreach($_GET as $name => $val){
                ?>
                <input type="hidden" name="<?php echo $name; ?>" value="<?php echo $val; ?>" />
                <?php
              }
            } ?>
            <select name="trp_lang" style="height:40px;">
              <?php
              foreach($languages as $lang){

                // $slug = explode("_", $lang)[0];
                $slug = $lang;
                $selected = ( isset($_GET['trp_lang']) && $_GET['trp_lang'] == $slug ) ? "selected" : "";
                ?>
                <option <?php echo $selected; ?> value="<?php echo $slug; ?>"><?php echo $lang; ?></option>
                <?php
              }
              ?>
            </select>
            &nbsp; <input style="height:40px;" type="submit" value="Change language" class="button-primary" />
            &nbsp; <a href="<?php echo remove_query_arg(array('trp_lang')); ?>">Reset</a>
          </form>
          <?php

          if( isset($_GET['trp_lang']) && !empty($_GET['trp_lang']) ){
            $_GET['lang'] = $_GET['trp_lang'];
          }

        }
        ?>

        <style>
        @media (min-width: 767px){
          .rw {
            display:flex; justify-content:space-between;
          }
          .cl {
            width: 30%;
          }
        }
        </style>

        <div class="rw">

          <div class="cl">
            <h2><a href="<?php echo add_query_arg(array('show'=>'locations'), remove_query_arg('show_typ')); ?>">Locations</a></h2>

            <?php if( isset($_GET['show']) && $_GET['show'] == 'locations' ){ 

              $locations = getlocations();
              $typp = [];
              foreach($locations as $loc) {
                $typp[] = $loc['type'];
              }
              $typp = array_unique($typp);
              foreach( $typp as $ty ){
                echo '<a href="'.add_query_arg(array('show_typ'=>$ty)).'">'.$ty.'</a><BR>';
              }

              if( isset($_GET['show_typ']) && !empty(trim($_GET['show_typ'])) ){
                echo '<BR><table width="100%;" border="0" cellpadding="10" cellspacing="0" style="background:#ddd;">
                <tbody id="sortable-list-'.$_GET['show_typ'].'">';
                $locations = getlocations($_GET['show_typ'], '0');
                $sub_loccc = []; 
                foreach( $locations as $loc ){

                  $tr = '<tr data-id="'.$loc['id'].'<<>>'.$loc['name'].'<<>>'.$loc['parent_id'].'<<>>'.$loc['type'].'<<>>'.$loc['zipcode'].'<<>>'.htmlspecialchars(serialize($loc['counts']), ENT_QUOTES).'<<>>'.htmlspecialchars(serialize($loc['coordinates']), ENT_QUOTES).'">
                    <td>'.str_replace("(Municipality)", "", $loc['name']).' (ID: '.$loc['id'].') - <strong>('.$loc['type'].')</strong>';

                      
                      if( isset($_GET['show_typ']) && $_GET['show_typ'] == 'area' ){
                        $locations_child[$loc['id']] = getlocations('municipality', $loc['id']);
                      }
                      else if( isset($_GET['show_typ']) && $_GET['show_typ'] == 'municipality' ){
                        $locations_child[$loc['id']] = getlocations('city', $loc['id']);
                      }

                      if( isset($locations_child[$loc['id']]) && count($locations_child[$loc['id']]) > 0 ){
                        $tr .= '<ul style="padding-left:20px;">';

                          $sub_sub_loc = [];

                          foreach( $locations_child[$loc['id']] as $sloc_child ){

                            if( $loc['id'] == $sloc_child['parent_id'] ){
                              $sub_sub_loc[ $sloc_child['name'] ] = '<li>- '.str_replace("(Municipality)", "", $sloc_child['name']).' (ID: '.$sloc_child['id'].') - <strong>('.$sloc_child['type'].')</strong></li>';
                            }

                          }

                          ksort($sub_sub_loc);
                          $tr .= implode(" ", $sub_sub_loc);

                        $tr .= '</ul>';
                      }

                    $tr .= '</td>
                  </tr>';
                  // echo $tr;

                  $sub_loccc[ $loc['name'] ] = $tr;

                }
                echo implode(" ", $sub_loccc);
                echo '</tbody>
                </table>';


                ?>
                <?php /**/ if($show_sequence_location == 'website') { ?>
                <button id="save_order_loc-<?php echo $_GET['show_typ']; ?>" parent_id="0">Save Order</button>
                <div class="resp_loc"></div>

                <script>
                jQuery(document).ready(function($) {
                    $("#sortable-list-<?php echo $_GET['show_typ']; ?>").sortable({
                        placeholder: "ui-state-highlight"
                    });

                    $("#save_order_loc-<?php echo $_GET['show_typ']; ?>").click(function() {
                        var sortedData = [];

                        // Loop through the main types
                        $("#sortable-list-<?php echo $_GET['show_typ']; ?> tr").each(function() {
                            var parentID = $(this).data("id");
                            sortedData.push(parentID);
                        });

                        // console.log(sortedData); // Debugging: See the structure in console

                        // // Send to server
                        $.post(ajaxurl, {
                            action: "web_save_location_order",
                            order: sortedData,
                            type: '<?php echo $_GET['show_typ']; ?>'
                        }, function(response) {
                            // console.log(response);
                            // alert("Order saved successfully!");
                            $('.resp_loc').html('<span style="color:green;display:block;margin-top:10px;">Order updated successfully... </span>');
                        });
                    });
                });
                </script>
                <?php } /**/ ?>
                <?php

              }

            } ?>

          </div>

          <div class="cl">
            <h2><a href="<?php echo add_query_arg(array('show'=>'property_type'), remove_query_arg('show_typ')); ?>">Property Types</a></h2>

            <?php if( isset($_GET['show']) && $_GET['show'] == 'property_type' ){ ?>

            <table width="100%;" border="0" cellpadding="10" cellspacing="0" style="background:#ddd;">
              <tbody id="sortable-list">
                <?php 
                $types = gettypes('0');
                // echo '<pre>';
                // var_dump($types);
                // echo '</pre>';
                foreach( $types as $typ ){

                  echo '<tr data-id="'.$typ['id'].'<<>>'.$typ['name'].'<<>>'.$typ['parent_id'].'<<>>'.$typ['slug'].'<<>>'.htmlspecialchars(serialize($typ['counts']), ENT_QUOTES).'">
                    <td>'.$typ['name'].' (ID: '.$typ['id'].')';

                      $child_type = gettypes( $typ['id'] );
                      if( isset($child_type) && count($child_type) > 0 ){
                        echo '<ul style="padding-left:20px;" class="sortable-child">';
                        foreach( $child_type as $ctyp ){
                          echo '<li data-id="'.$ctyp['id'].'<<>>'.$ctyp['name'].'<<>>'.$ctyp['parent_id'].'<<>>'.$ctyp['slug'].'<<>>'.htmlspecialchars(serialize($ctyp['counts']), ENT_QUOTES).'">- '.$ctyp['name'].' (ID: '.$ctyp['id'].')</li>';
                        }
                        echo '</ul>';
                      }

                    echo '</td>
                  </tr>';

                }
                ?>
              </tbody>
            </table>

            <?php /**/ if($show_sequence_property_type == 'website') { ?>
            <button id="save_order_property_type" parent_id="0">Save Order</button>
            <div class="resp_pt"></div>

            <script>
            jQuery(document).ready(function($) {
                $("#sortable-list").sortable({
                    placeholder: "ui-state-highlight"
                });

                $(".sortable-child").sortable({
                    connectWith: ".sortable-child"
                });

                $("#save_order_property_type").click(function() {
                    var sortedData = [];

                    // Loop through the main types
                    $("#sortable-list tr").each(function() {
                        var parentID = $(this).data("id");
                        var children = [];

                        // Loop through child types inside the current parent
                        $(this).find(".sortable-child li").each(function() {
                            children.push($(this).data("id"));
                        });

                        sortedData.push({
                            id: parentID,
                            children: children
                        });
                    });

                    // console.log(sortedData); // Debugging: See the structure in console

                    // Send to server
                    $.post(ajaxurl, {
                        action: "web_save_property_type_order",
                        lang: '<?php echo ( isset($_GET['lang']) && !empty($_GET['lang']) ) ? $_GET['lang'] : "en"; ?>',
                        order: sortedData
                    }, function(response) {
                        // console.log(response);
                        // alert("Order saved successfully!");
                        $('.resp_pt').html('<span style="color:green;display:block;margin-top:10px;">Order updated successfully... </span>');
                    });
                });
            });
            </script>
            <?php } /**/ ?>

            <?php } ?>

          </div>

          <div class="cl">
            <h2><a href="<?php echo add_query_arg(array('show'=>'features'), remove_query_arg('show_typ')); ?>">Features</a></h2>

            <?php if( isset($_GET['show']) && $_GET['show'] == 'features' ){ ?>

            <table width="100%;" border="0" cellpadding="10" cellspacing="0" style="background:#ddd;">
                <?php 
                $features = getfeatures();
                // echo '<pre>';
                // var_dump($features);
                // echo '</pre>';
                foreach( $features as $ftr ){

                  echo '<tr>
                    <td>'.$ftr['name'].' (ID: '.$ftr['id'].')';

                      if( isset($ftr['value_ids']) && count($ftr['value_ids']) > 0 ){
                        echo '<ul style="padding-left:20px;">';
                        foreach( $ftr['value_ids'] as $vftr ){
                          echo '<li>- '.$vftr['name'].' (ID: '.$vftr['id'].')</li>';
                        }
                        echo '</ul>';
                      }

                    echo '</td>
                  </tr>';

                }
                ?>
            </table>

            <?php } ?>

          </div>

        </div>

    </div>
    <?php 

  }

  /**
   * Register and add settings
   */
  public function page_init() {

      register_setting(
        'inmolink_option_group', // Option group
        'inmolink_option_name', // Option name
        array( $this, 'sanitize' ) // Sanitize
      );

      add_settings_section(
        'inmolink_setting_section', // ID
        'InmoTech API', // Title
        array( $this, 'print_section_info' ), // Callback
        'inmolink-setting-admin' // Page
      );

      add_settings_field(
        'api_access_token',
        'API Access Token',
        array( $this, 'api_access_token_callback' ),
        'inmolink-setting-admin', // Page
        'inmolink_setting_section' // Section
      );

      add_settings_field(
        'api_base_url',
        'API Base URL',
        array( $this, 'api_baseurl_callback' ),
        'inmolink-setting-admin', // Page
        'inmolink_setting_section' // Section
      );

      add_settings_field(
        'google_api_key',
        'Google API Key',
        array( $this, 'google_api_key_callback' ),
        'inmolink-setting-admin', // Page
        'inmolink_setting_section' // Section
      );

      add_settings_field(
        'property_slug',//id
        'Property page slug:',//name
        array( $this, 'property_slug_callback' ),
        'inmolink-setting-admin', // Page
        'inmolink_setting_section' // Section
      );

      add_settings_field(
        'show_areas_as_main',//id
        'Show areas/municipality:',//name
        array( $this, 'show_areas_as_main_callback' ),
        'inmolink-setting-admin', // Page
        'inmolink_setting_section' // Section
      );

      add_settings_field(
        'show_sequence_location',//id
        'Show location sequence:',//name
        array( $this, 'show_sequence_location_callback' ),
        'inmolink-setting-admin', // Page
        'inmolink_setting_section' // Section
      );

      add_settings_field(
        'show_sequence_property_type',//id
        'Show property types sequence:',//name
        array( $this, 'show_sequence_property_type_callback' ),
        'inmolink-setting-admin', // Page
        'inmolink_setting_section' // Section
      );

      add_settings_field(
        'location_api_version',//id
        'Location API Version:',//name
        array( $this, 'location_api_version_callback' ),
        'inmolink-setting-admin', // Page
        'inmolink_setting_section' // Section
      );

      add_settings_field(
        'default_language_slug',//id
        'Default Language Slug:',//name
        array( $this, 'default_language_slug_callback' ),
        'inmolink-setting-admin', // Page
        'inmolink_setting_section' // Section
      );

      add_settings_field(
        'default_ref_param',//id
        'Reference parameter:',//name
        array( $this, 'default_ref_param_callback' ),
        'inmolink-setting-admin', // Page
        'inmolink_setting_section' // Section
      );

  }

  /**
   * Sanitize each setting field as needed
   *
   * @param array $input Contains all settings fields as array keys
   */
  public function sanitize( $input ) {
      $new_input = array();

      if( isset( $input['api_access_token'] ) )
          $new_input['api_access_token'] = sanitize_text_field( $input['api_access_token'] );

      if( isset( $input['api_base_url'] ) )
          $new_input['api_base_url'] = sanitize_text_field( $input['api_base_url'] );

      if( isset( $input['google_api_key'] ) )
          $new_input['google_api_key'] = sanitize_text_field( $input['google_api_key'] );

      if( isset( $input['property_slug'] ) )
          $new_input['property_slug'] = sanitize_text_field( $input['property_slug'] ); 

      if( isset( $input['show_areas_as_main'] ) )
          $new_input['show_areas_as_main'] = sanitize_text_field( $input['show_areas_as_main'] ); 

      if( isset( $input['show_sequence_location'] ) )
          $new_input['show_sequence_location'] = sanitize_text_field( $input['show_sequence_location'] ); 

      if( isset( $input['show_sequence_property_type'] ) )
          $new_input['show_sequence_property_type'] = sanitize_text_field( $input['show_sequence_property_type'] ); 

      if( isset( $input['location_api_version'] ) )
          $new_input['location_api_version'] = sanitize_text_field( $input['location_api_version'] );  

      if( isset( $input['default_language_slug'] ) )
          $new_input['default_language_slug'] = sanitize_text_field( $input['default_language_slug'] ); 

      if( isset( $input['default_ref_param'] ) )
          $new_input['default_ref_param'] = sanitize_text_field( $input['default_ref_param'] ); 
        
      return $new_input;
  }

  /**
   * Print the Section text
   */
  public function print_section_info() {
      print 'Enter API settings below:';
  }

  /**
   * Get the settings option array and print one of its values
   */
  public function api_baseurl_callback() {
      printf(
          '<input type="text" id="api_base_url" name="inmolink_option_name[api_base_url]" value="%s" />',
          isset( $this->options['api_base_url'] ) ? esc_attr( $this->options['api_base_url']) : ''
      );
  }

  /**
   * Get the settings option array and print one of its values
   */
  public function api_access_token_callback() {
      printf(
          '<input type="text" id="api_access_token" name="inmolink_option_name[api_access_token]" value="%s" />',
          isset( $this->options['api_access_token'] ) ? esc_attr( $this->options['api_access_token']) : ''
      );
  }

  /**
   * Get the settings option array and print one of its values
   */

  function property_slug_callback() {
    ?>
    <select name="inmolink_option_name[property_slug]" id="selectpage"  >
      <?php
        $inmolink_options = get_option('inmolink_option_name');
        $propertyslugval=( isset($inmolink_options['property_slug']) ) ? $inmolink_options['property_slug'] : "";
      ?>
      <option value= "<?php echo $propertyslugval; ?>" selected>
      <?php echo "Select page"; ?> </option>
      <?php
      $pages = get_pages();
      foreach ( $pages as $page ) {
        $a = $page->post_title;
        if( !empty($a) ){ 
          ?><option  value=" <?php echo esc_attr($a) ?>"<?php if($propertyslugval==$a) echo 'selected="selected"'; ?> id="property_slug"><?php echo $page->post_title;?></option><?php 
        }
      } ?>
    </select>
    <?php
    echo '<span class="setting-description" style="display:block;margin-top:10px;font-style:italic;">
      <b>Note:</b> Save the permalinks after modifying any of the above property page slugs.
    </span>';

  }

  public function google_api_key_callback() {
    printf(
      '<input type="text" id="google_api_key" name="inmolink_option_name[google_api_key]" value="%s" />',
      isset( $this->options['google_api_key'] ) ? esc_attr( $this->options['google_api_key']) : ''
    );
  }

  function show_areas_as_main_callback() {
    ?>
    <select name="inmolink_option_name[show_areas_as_main]">
      <?php
        $inmolink_options = get_option('inmolink_option_name');
        $show_areas_as_main= ( isset($inmolink_options['show_areas_as_main']) ) ? $inmolink_options['show_areas_as_main'] : "no";
      ?>
      <option value="yes" <?php if($show_areas_as_main == 'yes'){ echo 'selected'; } ?> >Yes</option>
      <option value="no" <?php if($show_areas_as_main == 'no'){ echo 'selected'; } ?> >No</option>
    </select>
    <?php
    $inmolink_options = get_option('inmolink_option_name');
    $show_areas_as_main= ( isset($inmolink_options['show_areas_as_main']) ) ? $inmolink_options['show_areas_as_main'] : "no";
    // echo $show_areas_as_main;
  }


  function show_sequence_location_callback() {
    ?>
    <select name="inmolink_option_name[show_sequence_location]">
      <?php
        $inmolink_options = get_option('inmolink_option_name');
        $show_sequence_location= ( isset($inmolink_options['show_sequence_location']) ) ? $inmolink_options['show_sequence_location'] : "alphabetical";
      ?>
      <option value="alphabetical" <?php if($show_sequence_location == 'alphabetical'){ echo 'selected'; } ?> >Alphabetical Sequence</option>
      <option value="crm" <?php if($show_sequence_location == 'crm'){ echo 'selected'; } ?> >CRM Sequence</option>
      <option value="website" <?php if($show_sequence_location == 'website'){ echo 'selected'; } ?> >Website Sequence</option>
    </select>
    <?php
  }

  function show_sequence_property_type_callback() {
    ?>
    <select name="inmolink_option_name[show_sequence_property_type]">
      <?php
        $inmolink_options = get_option('inmolink_option_name');
        $show_sequence_property_type= ( isset($inmolink_options['show_sequence_property_type']) ) ? $inmolink_options['show_sequence_property_type'] : "alphabetical";
      ?>
      <option value="alphabetical" <?php if($show_sequence_property_type == 'alphabetical'){ echo 'selected'; } ?> >Alphabetical Sequence</option>
      <option value="crm" <?php if($show_sequence_property_type == 'crm'){ echo 'selected'; } ?> >CRM Sequence</option>
      <option value="website" <?php if($show_sequence_property_type == 'website'){ echo 'selected'; } ?> >Website Sequence</option>
    </select>
    <?php
  }

  function location_api_version_callback() {
    ?>
    <select name="inmolink_option_name[location_api_version]">
      <?php
        $inmolink_options = get_option('inmolink_option_name');
        $location_api_version = ( isset($inmolink_options['location_api_version']) ) ? $inmolink_options['location_api_version'] : "v2";
      ?>
      <option value="v1" <?php if($location_api_version == 'v1'){ echo 'selected'; } ?> >V1</option>
      <option value="v2" <?php if($location_api_version == 'v2'){ echo 'selected'; } ?> >V2</option>
    </select>
    <?php
  }

  function default_language_slug_callback() {

      $inmolink_options = get_option('inmolink_option_name');
      $default_language_slug = ( isset($inmolink_options['default_language_slug']) ) ? $inmolink_options['default_language_slug'] : "en";
      ?>
      <input type="text" name="inmolink_option_name[default_language_slug]" value="<?php echo $default_language_slug; ?>" />

    <?php
  }

  function default_ref_param_callback() {

      $inmolink_options = get_option('inmolink_option_name');
      $default_ref_param = ( isset($inmolink_options['default_ref_param']) ) ? $inmolink_options['default_ref_param'] : "ref_no";
      ?>
      <input type="text" name="inmolink_option_name[default_ref_param]" value="<?php echo $default_ref_param; ?>" />

    <?php
  }
  
}
?>