<?php
//shortcode to call map.. [custom_map_popup_btn show_icon="1" label=""]
add_shortcode('custom_map_popup_btn', 'custom_map_popup_btn_func');
function custom_map_popup_btn_func( $attr ){

  $cc = '';
  $show_icon = ( isset($attr['show_icon']) && !empty($attr['show_icon']) ) ? $attr['show_icon'] : "0";
  $map_c_label = ( isset($attr['label']) && !empty($attr['label']) ) ? $attr['label'] : "Map Seach";

  global $label_2;
  global $label_10;
  global $not_found_message;

  $label_2 = ( isset($attr['label_2']) ) ? $attr['label_2'] : "";
  $label_10 = ( isset($attr['submit_label']) ) ? $attr['submit_label'] : "";
  $not_found_message = ( isset($attr['not_found_label']) ) ? $attr['not_found_label'] : "";

  $icn = '';
  if( $show_icon == '1' ){
    $icn = '<i class="fa fa-map-marker"></i> ';
  }
  $cc .= '<a href="javascript:;" class="showmap_butn">'.$icn.$map_c_label.'</a>';

  add_action('wp_footer', 'embed_map_popup_in_footer');

  return $cc;

} 

// add_action('wp_footer', 'embed_map_popup_in_footer');
function embed_map_popup_in_footer(){

  global $label_2;
  global $label_10;
  global $not_found_message;

  echo do_shortcode('[custom_map_popup_markup label_2="'.$label_2.'" submit_label="'.$label_10.'" not_found_label="'.$not_found_message.'"]');

}

//shortcode to call map html.. [custom_map_popup_markup]
add_shortcode('custom_map_popup_markup', 'custom_map_popup_markup_func');
function custom_map_popup_markup_func( $atts ){

  $html_markup = '';

  $label_2 = $atts['label_2'];
  $label_10 = $atts['submit_label'];
  $not_found_message = $atts['not_found_label'];

  //locations dropdown.. start
  $get_googleAPI_option = get_option('inmolink_option_name');
  $get_google_api_key = $get_googleAPI_option['google_api_key'];
  $loc_to_show = [];

  $cust_locs = array("Sotogrande (Municipality) & San Roque", "Manilva (Municipality) & La Duquesa", "Casares (Municipality)", "Serranía de Ronda", "Estepona (Municipality)", "Benahavís (Municipality)", "Marbella West/Oeste", "Valle del Guadalhorce", "Marbella Central/Centro", "Marbella East/Este", "Sierra de las Nieves", "Mijas (Municipality)", "Fuengirola (Municipality)", "Benalmádena (Municipality)", "Torremolinos (Municipality)", "", "Málaga (Municipality)", "Málaga East & Axarquia");
  $cc=0;
  foreach( $cust_locs as $trm_name ){

    $trm_id = $cc;

    $loc_to_show[] = $trm_name.'<<>>'.$trm_id;

    $cc++;

  }
  //locations dropdown.. end 

  $html_markup .= '<div class="showmap_butn_div">
    <div class="showmap_butn_div_container">
      <a href="javascript:;" class="showmap_butn_div_container_close">&times;</a>
    
      <div class="search_map">
        <svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 1067 383" enable-background="new 0 0 1067 383" xml:space="preserve">
        <g id="areas">';

          $polygon_shapes = array("80.125,165.001 145.293,255.657 120.793,271.157 0,276.99 4.626,171.824", "300, 120 220,210 145.293,255.49 79.168,164.99", "161.053,111.349 245.252,77.406 269.827,124.57 245.248,166.914 248.08,192.148 227.902,203.952 219.293,164.74 164.113,145.808 167.763,135.681", "124.293,2.049 160.959,110.324 202.959,94.99 245.626,77.588 269.959,124.687 313.96,111.195 375.328,22.223 411.961,59.492 435.96,55.657 459.96,2.049", "269.293,124.824 244.876,165.99 248.46,191.5 278.793,205.157 307.46,197.49 400.96,200.324 384.293,90.954", "375.793,22.99 314.46,110.954 333.293,159.157 366.126,163.824 423.793,92.407 412.46,60.49", "423.543,92.49 365.043,164.115 395.793,168.865 404.043,202.24 418.293,203.865 439.668,194.865 475.168,126.99", "485.918, 2.048 549.418,250.115 1068.668,43.49 943.668,-2.365 649.668,2.048", "474.794,126.824 440.147,194.78 509.735,239.989 549.96,177.157", "550.043,176.865 509.537,239.861 568.668,278.615 609.168,280.115 600.418,210.865", "596.668,-400 400, 50.99 426.918,97 571.543,190.615 594.293,138.803, 595.293,94.49 620.793,68.657 595.293,37.49", "580.918,170.365 571.543,190.865 600.043,230.49 611.793,280.49 670.793,247.74 656.168,152.24", "660.25,172.998 671.5,246.25 676.525,246.25 691.125,259 768.875,218.875 689.144,166.125", "768.125,219.314 689.144,166.25 799.361,139.125 842.942,185.375 807.125,185.75 785.627,191.5 778,214.291", "798.361,139.5 838.43,129.667 841.942,111 902.613,142.275 922.057,184.5 842.942,185.5", "792.865,2 765.395,18.082 848.507,59.5 944.834,40.531 948,2.05", "945.25,40.531 849.522,59.216 841.839,110.917 901.993,142.275 921.057,184.418 1008.123,182.75", "948,2 945,40.531 1008.194,183.25 1065,182.25 1065.676,2.048");

          $lpw=0;
          foreach($polygon_shapes as $pshape){
            $lc_exp = explode("<<>>", $loc_to_show[$lpw]);
            $html_markup .= '<polygon class="map-location" fill="none" data-location="'.$lc_exp[0].'" data-id="'.$lc_exp[1].'" points="'.$pshape.'"></polygon>';
            $lpw++;
          }

        $html_markup .= '</g>
        </svg>
        <div class="main_text">Mediterranean Sea</div>
        <div class="selected_loc"></div>
      </div>

    </div>
  </div>';

  ?>
  <style>
  .showmap_butn_div {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0,0,0,.5);
      z-index: 9999999999;
      display: none;
  }
  .showmap_butn_div_container {
      position: relative;
      margin: 20vh auto;
      max-height: 400px;
      background: #fff;
      max-width: 1067px;
      overflow-x: unset !important;
      overflow-y: hidden !important;
  }
  .showmap_butn_div_container_close {
      position: absolute;
      top: 0;
      right: 0;
      width: 30px;
      height: 30px;
      background: #000;
      color: #fff;
      font-size: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 999999;
      text-decoration: none;
  }
  .search_map {
      position: relative;
      margin: 0 auto;
      width: 1067px;
      text-align: center;
      height: auto;
  }
  .search_map .main_text {
    position: absolute;
    left: 0;
    right: 0;
    bottom: 20px;
    color: #ccc;
    font-size: 30px;
    z-index: 11;
  }
  .search_map svg {
    width: 1067px;
    height: 383px;
    background-color: #eee;
  }
  .search_map polygon {
      stroke: #fff;
      stroke-width: 4;
      stroke-miterlimit: 10;
      cursor: pointer;
      fill:#eee;
  }
  .search_map polygon:hover,
  .search_map polygon.hover {
    stroke: #fff;
    fill: #f9dabb;
  }
  .search_map .labels {
      position: absolute;
      left: 0;
      top: 0;
      display: inline-block;
      font-size: 11px;
      width: 50px;
      height: 60px;
      word-break: break-word;
      text-align: center;
      text-decoration: none;
      color: #555;
      line-height: normal;
  }
  .search_map a#label_area_0 {
    margin-left: -28px;
    margin-top: -14px;
  }
  .search_map a#label_area_1 {
    margin-left: -45px;
    margin-top: -10px;
  }
  .search_map a#label_area_2 {
    margin-top: -22px;
    margin-left: -16px;
    width: 70px !important;
  }
  .search_map a#label_area_3 {
    margin-top: -24px;
    margin-left: -60px;
  }
  .search_map a#label_area_4 {
    margin-left: -40px;
    margin-top: 15px;
  }
  .search_map a#label_area_5 {
    margin-left: -22px;
    margin-top: 0px;
    width: 75px !important;
  }
  .search_map a#label_area_6 {
    margin-top: -10px;
    width: 70px !important;
    margin-left: -15px;
  }
  .search_map a#label_area_7 {
    margin-top: -40px;
    margin-left: -100px;
  }
  .search_map a#label_area_8 {
    width: 90px !important;
    margin-top: -10px;
    margin-left: -30px;
  }
  .search_map a#label_area_9 {
    margin-top: -10px;
    margin-left: -10px;
  }
  .search_map a#label_area_10 {
    margin-top: 200px;
    margin-left: -20px;
    height: auto !important;
  }
  .search_map a#label_area_11 {
    margin-top: -22px;
    margin-left: -12px;
    width: 70px !important;
  }
  .search_map a#label_area_12 {
    margin-left: -22px;
    width: 70px !important;
    margin-top: -5px;
  }
  .search_map a#label_area_13 {
    margin-top: -15px;
    margin-left: -20px;
  }
  .search_map a#label_area_14 {
    width: 80px !important;
    margin-left: -13px;
  }
  .search_map a#label_area_16 {
    margin-left: -20px;
    margin-top: -15px;
  }
  .search_map a#label_area_17 {
    margin-top: -30px;
  }
  .selected_loc {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      min-height: 100%;
      background: rgba(255,255,255,.9);
      display: none;
      align-items: center;
      justify-content: center;
      flex-direction: column;
      flex-wrap: wrap;
      padding: 20px 20%;
      z-index: 999;
      overflow-x:hidden;
  }
  .selected_loc.shw {
    display: flex;
  }
  h3.maincat_title_heading {
      font-size: 20px;
      margin: 0 0 20px;
  }
  .mp_btns {
    display:flex;
    flex-wrap: wrap;
    flex-direction: column;
  }
  .mp_btns  {
    margin-top:20px;
  }
  .mp_btns a {
      background: #000;
      color: #fff;
      display: inline-block;
      margin-top: 5px;
      border-radius: 50px;
      padding: 10px 40px;
  }
  .psublocs {
      display: flex;
      align-items: flex-start;
      justify-content: center;
      flex-wrap: wrap;
  }
  .psublocs label {
      display: inline-flex;
      justify-content: center;
      align-items: flex-start;
      margin: 4px 8px;
  }
  .psublocs input {
      width: 15px;
      height: 15px;
      margin-top: 3px;
      margin-right: 3px;
  }
  .psublocs span.nme {
      font-size: 13px;
      font-weight: bold;
      display: inline-block;
      text-align: left;
  }
  @media (max-width: 800px){
    .search_map svg {
      display: none;
    }
    .search_map .labels {
      position: relative !important;
      top: auto !important;
      left: auto !important;
      width: auto !important;
      height: auto !important;
      display: block !important;
      line-height: normal !important;
      font-size: 13px !important;
      margin: auto !important;
      padding: 10px 15px;
      border-top: 1px solid #eee;
    }
    .selected_loc {
      padding: 15px 10%;
    }
    .selected_loc.shw {
      position: fixed;
    }
    h3.maincat_title_heading {
      font-size: 18px;
      margin: 0 0 20px;
      padding: 0;
    }
    .psublocs {
      max-height: 150px;
      overflow-x: hidden;
    }
    .mp_btns a {
      display: block;
      padding: 10px 20px;
      width: 100%;
    }
  }
  </style>
  <script>
  jQuery(document).ready(function(){
    jQuery(".showmap_butn").click(function(){
      jQuery(".showmap_butn_div").show();
      var ii=0;
      var maindiv_top = jQuery('.search_map svg').offset().top;
      var maindiv_left = jQuery('.search_map svg').offset().left;
      jQuery(".search_map #areas polygon").each(function(){
        var el = jQuery(this);

        var loc_name = el.attr('data-location');
        var loc_id = el.attr('data-id');
        
        var newid = 'area_'+ii;
        el.attr('id', newid);

        var width = parseFloat(el[0].getBBox().width) / parseInt(2);
        var height = parseFloat(el[0].getBBox().height) / parseInt(3);
        var top = parseFloat(parseFloat(el.offset().top) - parseFloat(maindiv_top)) + (parseFloat(el[0].getBBox().height) / parseFloat(2.3));
        var left = parseFloat(parseFloat(el.offset().left) - parseFloat(maindiv_left)) + (parseFloat(el[0].getBBox().width) / parseFloat(3));

        var el_html = el[0].outerHTML;
        
        if( loc_name != '' && loc_id != '' ){
          
          el.attr('onclick', 'pop("'+loc_name+'", "'+loc_id+'")');
          
          var g_html = '<a href="javascript:;" class="labels" onmouseover="jQuery(\'polygon#'+newid+'\').addClass(\'hover\')" onmouseout="jQuery(\'polygon#'+newid+'\').removeClass(\'hover\')" onclick="pop(\''+loc_name+'\', \''+loc_id+'\')" style="top:'+top+'px;left:'+left+'px;width:'+width+'px;height:'+height+'px;" id="label_'+newid+'">'+loc_name+'</a>';

          jQuery(".search_map").append( g_html );

        }

        ii++;
      });
    });

    jQuery(".showmap_butn_div_container_close").click(function(){
      jQuery(".showmap_butn_div").hide();
      jQuery('.selected_loc').removeClass('shw');
      jQuery('.selected_loc').html('');
      jQuery('select[name="location[]"]').html("");
    }); 

  });

  function pop(locname, locid){
    
    if( locid != "" ){
      jQuery.ajax({
        url: '<?php echo admin_url('admin-ajax.php'); ?>',
        data: {
          "action" : "fetch_subloc",
          "loc_name" : locname,
          "loc_id" : locid
        },
        success: function(resp){
          // console.log(resp);
          if( resp != '' ){
            jQuery('.selected_loc').html('<h3 class="maincat_title_heading">'+locname+'</h3><div class="chk_responses">'+resp+'</div><div class="mp_btns"><a href="javascript:;" onclick="jQuery(\'.chk_responses input\').prop(\'checked\', true);check_selected_locs()">Select All</a> <a href="javascript:;" onclick="clse_selected_loc()">Back to Map</a> <a href="javascript:;" onclick="view_results_btn()" id="viewresults"><?php echo $label_10; ?> <span></span></a></div>');
          } else {
            jQuery('.selected_loc').html('<h3 class="maincat_title_heading">'+locname+'</h3><?php echo $not_found_message; ?><div class="mp_btns"><a href="javascript:;" onclick="clse_selected_loc()">Back to Map</a></div>');
          }
          jQuery('.selected_loc').addClass('shw');
        },
        error: function(xhr, resp, msg){
          // console.log(xhr.responseText);
          // console.log(resp);
          // console.log(msg);
        }
      });
    }

  }

  function clse_selected_loc(){

    jQuery('.selected_loc').removeClass('shw');
    jQuery('.selected_loc').html('');
    jQuery('select[name="location[]"]').html("");

  }

  function view_results_btn(){

    jQuery(".showmap_butn_div").hide();
    jQuery('.selected_loc').removeClass('shw');
    jQuery('.selected_loc').html('');
    jQuery('#submit').click();

  }

  function check_selected_locs(){

    jQuery('.location_dv_inr input').prop("checked", false);
    jQuery('select[name="location[]"]').html("");
    jQuery('.psublocs input:checked').each(function(){
      var ell = jQuery(this);
      var locid = ell.val();
      jQuery('.location_dv_inr input[value="'+locid+'"]').prop("checked", true);
      jQuery('select[name="location[]"]').append('<option value="'+locid+'" selected></option>');
    });

    var loc_len = jQuery('.location_dv_inr input:checked').length;
    if( loc_len == 0 ){
      jQuery('.location_label').text('<?php echo $label_2; ?>');
    }
    if( loc_len == 1 ){
      jQuery('.location_label').text( jQuery('.location_dv_inr input:checked ~ span.title').text() );
    }
    if( loc_len > 1 ){
      jQuery('.location_label').text(loc_len+' selected');
    } 

    jQuery('#viewresults span').text( '(...)' );
    var q =  jQuery("#details").serialize();
    jQuery.ajax({
      type : "POST",
      url : ajaxScript.ajaxurl,
      dataType: "json",
      data:{
          action:'GetInstantdResponse',
          get_args:q,
      },
      success: function(data) {
        jQuery('#viewresults span').text( '('+data.count+')' );
      }
    });

  }
  </script>
  <?php

  return $html_markup;

}

//ajax call for sub locations - new search
add_action('wp_ajax_fetch_subloc', 'fetch_subloc_func');
add_action('wp_ajax_nopriv_fetch_subloc', 'fetch_subloc_func');
function fetch_subloc_func(){

  $subloc = [];
  $parent_location_id = [];

  $parent_location_name = (isset($_REQUEST['loc_name']) && !empty($_REQUEST['loc_name'])) ? $_REQUEST['loc_name'] : "";

  if( !empty(trim($parent_location_name)) ){
    $parent_location_name_exp = explode(" & ", $parent_location_name);
    if( count($parent_location_name_exp)>0 ){
        
        foreach( $parent_location_name_exp as $lcnm ){ //starts foreach

          $get_locccc = getlocations('municipality');
          foreach( $get_locccc as $parent_locId ){
            if( str_contains($parent_locId['name'], $lcnm) && $parent_locId['type'] == 'municipality' ){

              //
              $parent_location_id[] = $parent_locId['id'];
              //
              $allloc = getlocations( 'city', $parent_locId['id'] );
              foreach( $allloc as $child_term ) {

                if($child_term['name'] == 'Melilla'){ $child_location=str_replace(' ', '%20',$child_term['name'].',Málaga,Spain'); }
                else if($child_term['name'] == 'Benalmadena Costa'){ $child_location='BenalmádenaCosta'; }
                else if($child_term['name'] == 'Benalmádena'){ $child_location='Benalmádena'; }
                //else if($child_term['name'] == 'Benalmadena Pueblo'){ $child_location='PuebloBenalmádena'; }
                //else if($child_term['name'] == 'Casares Pueblo'){ $child_location='PuebloCasaresMarbella'; }
                else if($child_term['name'] == 'Monte Halcones'){ $child_location=str_replace(' ', '%20',$child_term['name'].',Málaga,Spain'); }
                else{ $child_location=str_replace(' ', '%20',$child_term['name'].','.$slug.',Málaga,Spain'); }

                $child_termId=$child_term['id'];

                if( !in_array('(Municipality)', explode(' ', $child_term['name'])) ){
                  $subloc[] = '<label for="subloc_'.$child_termId.'"><input type="checkbox" value="'.$child_termId.'" id="subloc_'.$child_termId.'" name="locss[]" onchange="check_selected_locs()"> <span class="nme">'.$child_term['name'].'</span></label>';
                }

              }
              //

            }
          }

        } //end foreach

    }
  }

  if( count($subloc) > 0 ){
    echo '<div class="psublocs">'.implode(" ", $subloc).'</div>';
  }

  die;

}