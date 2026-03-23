<?php
remove_filter('the_content', 'wptexturize');
require_once(dirname(__FILE__).'/inmo-map.php'); 
require_once(dirname(__FILE__).'/inmo-home-map.php'); 
require_once(dirname(__FILE__).'/inmo-map-result.php');
require_once(dirname(__FILE__).'/Connection.php'); 
require_once(dirname(__FILE__).'/inmo-search.php');
require_once(dirname(__FILE__).'/inmo-setting.php');
require_once(dirname(__FILE__).'/inmo-result.php');
require_once(dirname(__FILE__).'/inmo-search-list.php');
// require_once(dirname(__FILE__).'/inmo-theme-setting.php');
// require_once(dirname(__FILE__).'/inmo-theme-setting-db.php');
require_once(dirname(__FILE__).'/inmolink-contact-form.php');
require_once(dirname(__FILE__).'/legacy.php');


add_action('wp_head','inmolink_og_fix',0,1);
function inmolink_og_fix() {

  global $wp, $post;
  $thisUrl = home_url( $wp->request ); 

  $inmolink_options = get_option('inmolink_option_name');
  $default_ref_param = ( isset($inmolink_options['default_ref_param']) ) ? $inmolink_options['default_ref_param'] : "ref_no";
  $refs = get_query_var($default_ref_param);
  
  if (empty($refs) || !isset($post) || stripos($post->post_content, '[inmolink_property') === false) {
    return;
  }

  $results = new InmoLinkResults();
  $results->fetch_properties(array($default_ref_param=>$refs));

  if ($results->count != 1) {
    wp_redirect(site_url());
    echo '<script type="text/javascript">window.location.href="'.site_url().'";</script>';
    exit;
  }
  $property = $results->results[0];

  $title = $property->location_id->name . ' ' . $property->type_id->name;
  if( !empty($property->seo_info->meta_title) ){
    $title = $property->seo_info->meta_title;
  }
  $prpName = $title;

  $description = ( !empty($property->desc) ) ? $property->desc : "";
  if( !empty($property->seo_info->meta_description) ){
    $description = $property->seo_info->meta_description;
  }
  $description = ( !empty($description) ) ? htmlspecialchars($description, ENT_QUOTES) : "";

  $images = ( !empty($property->images) ) ? $property->images : "";
  $imageUrl = ( isset($images[0]) && !empty($images[0]->src) ) ? $images[0]->src : "";
  $active_plugins = get_option('active_plugins');

  remove_action( 'wp_head', 'rel_canonical' );
  echo "\n". '<link rel="canonical" href="' . esc_url($thisUrl) . '" />' . "\n";

  if( in_array('wordpress-seo/wp-seo.php', apply_filters('active_plugins', $active_plugins))  OR in_array('seo-by-rank-math/rank-math.php', apply_filters('active_plugins', $active_plugins)) ) {  
    
    // RankMath integration
    add_action('rank_math/head', function () {
        remove_all_actions('rank_math/opengraph/facebook');
        remove_all_actions('rank_math/opengraph/twitter');
    });

    add_filter('rank_math/frontend/description', function () use ($description) {
        return $description;
    });

    add_filter('rank_math/frontend/title', function () use ($title) {
        return $title;
    });

    add_filter('wpseo_opengraph_title', function () use ($title) {
        return $title;
    });

    add_filter('wpseo_opengraph_description', function () use ($description) {
        return $description;
    });
    
    add_filter('wpseo_opengraph_desc', function () use ($description) {
      return $description;
    });

    add_filter('wpseo_opengraph_url', function () use ($thisUrl) {
        return $thisUrl;
    });

    add_filter('wpseo_opengraph_image', function () use ($imageUrl) {
        return $imageUrl;
    });

    echo '<meta property="og:url" content="'.esc_url($thisUrl).'"/>' . "\n";
    echo '<meta property="og:title" content="'.$title.'"/>' . "\n";
    echo '<title>'.$title.'</title>' . "\n";
    echo '<meta name="twitter:title" content="'.$title.'" />' . "\n";
    echo '<meta property="og:description" content="'.wp_trim_words( $description, 400 ).'"/>' . "\n";  
    echo '<meta name="description" content="'.wp_trim_words( $description, 400 ).'"/>' . "\n";  
    echo '<meta name="twitter:description" content="'.wp_trim_words( $description, 400 ).'" />' . "\n";

    remove_theme_support('title-tag');

  }
  else {

    echo '<meta property="og:url" content="'.esc_url($thisUrl).'"/>' . "\n";
    echo '<meta property="og:title" content="'.$title.'"/>' . "\n";
    echo '<title>'.$title.'</title>' . "\n";
    echo '<meta name="twitter:title" content="'.$title.'" />' . "\n";
    echo '<meta property="og:description" content="'.wp_trim_words( $description, 400 ).'"/>' . "\n";
    echo '<meta name="description" content="'.wp_trim_words( $description, 400 ).'"/>' . "\n";  
    echo '<meta name="twitter:description" content="'.wp_trim_words( $description, 400 ).'" />' . "\n";

    remove_theme_support('title-tag');

  }

  echo '<meta property="og:image" content="'.$imageUrl.'"/>' . "\n";
  // echo '<meta property="og:image:src" content="'.$imageUrl.'"/>' . "\n";
  // echo '<meta property="og:image:width" content="640"/>' . "\n";
  // echo '<meta property="og:image:height" content="480"/>' . "\n";
  // echo '<meta property="og:type" content="website" />' . "\n";
  // echo '<meta property="og:image:type" content="image/jpeg">' . "\n";
  echo '<meta name="twitter:card" content="summary_large_image"/>' . "\n";
  // echo '<meta name="twitter:image" content="http://109.228.15.38/webkit_image.php?src='.$imageUrl.'" />'. "\n";
  echo '<meta name="twitter:image" content="'.$imageUrl.'" />'. "\n";

}


add_action('admin_enqueue_scripts', 'addCustomScripts');
function addCustomScripts(){
  wp_register_script('ajax_option', plugins_url('assets/js/options.js', __FILE__), array('jquery'));
  wp_localize_script('ajax_option', 'ajaxoption', array( 'ajax_url' => admin_url( 'admin-ajax.php' )));
  wp_enqueue_style('Stylesheet', plugins_url( '/assets/css/adminCss.css', __FILE__ ));
  wp_enqueue_script('ajax_option');
}

add_action('wp_enqueue_scripts','addFontendScripts' );
function addFontendScripts(){
  wp_register_script('jquery', plugins_url( '/assets/js/jquery.js', __FILE__ ), array('jquery'));
  wp_register_script('jquery-min', plugins_url( '/assets/js/jquery-ui.min.js', __FILE__ ), array('jquery'));
  wp_register_style('multiselect_css', plugins_url( '/assets/css/jquery.multiselect.css', __FILE__ ));  
  wp_register_script('multiselect', plugins_url( '/assets/js/jquery.multiselect.js', __FILE__ ), array('jquery'));
  wp_register_script('multiselect_filter', plugins_url( '/assets/js/jquery.multiselect.filter.js', __FILE__ ), array('jquery'));
  wp_register_script('lightbox_min', plugins_url( '/assets/js/bootstraplightbox.js', __FILE__ ), array('jquery'));
  wp_register_script('lightbox_script', plugins_url( '/assets/js/bootstraplightbox.min.js', __FILE__ ), array('jquery'));
  wp_enqueue_style('lightbox_css', plugins_url( '/assets/css/bootstraplightbox.css', __FILE__ ));
  wp_enqueue_style('second_slider', plugins_url( '/assets/css/custom_second_slider.css', __FILE__ ));
  wp_enqueue_style('inmolink', plugins_url( '/assets/css/inmolink.css', __FILE__ ));
  wp_enqueue_style('inmolink-kyero', plugins_url( '/assets/css/kyero.css', __FILE__ ));

  wp_enqueue_script( 'script1', 'https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.11.0/umd/popper.min.js', array('jquery'), '1.0' );
  wp_enqueue_script( 'script2', 'https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta/js/bootstrap.min.js', array('jquery'), '4.0' );
  wp_enqueue_script( 'script3', 'https://cdnjs.cloudflare.com/ajax/libs/node-waves/0.7.5/waves.min.js', array('jquery'), '0.7' );
  wp_enqueue_style('cm-sheet', plugins_url( '/assets/css/compile.css', __FILE__ ));
  wp_enqueue_style('fa-stylesheet', plugins_url( '/assets/css/fa-icon.css', __FILE__ ));
  wp_enqueue_script('search', plugins_url( '/assets/js/Search.js', __FILE__ ), array('jquery'));
  wp_register_style( 'lightslider', plugins_url( '/assets/css/lightslider.css', __FILE__ ));
  wp_register_style( 'magnificPopup', plugins_url( '/assets/css/magnific-popup.css', __FILE__ ));
  wp_register_script( 'fontawsome_sript', plugins_url( '/assets/js/fontawsome.css', __FILE__ ));
  wp_register_script( 'lightslider_script', plugins_url( '/assets/js/lightslider.js', __FILE__ ), array('jquery'));
  wp_register_script( 'magnific', plugins_url( '/assets/js/jquery.magnific-popup.js', __FILE__ ), array('jquery'));
  wp_enqueue_script('customscript', plugins_url( '/assets/js/Scripnewt.js', __FILE__ ), array('jquery'));
  wp_enqueue_script('inmolink-multilevel-locationfield', plugins_url( '/assets/js/inmolink-multilevel-locationfield.js', __FILE__ )); 
	wp_register_script('ajax_script', plugins_url('assets/js/Script.js', __FILE__).'?v='.time(), array('jquery'));
	wp_localize_script('ajax_script', 'ajaxScript', array( 'ajaxurl' => admin_url( 'admin-ajax.php' ))); 
	wp_localize_script( 'inmolink-multilevel-locationfield', 'inmolink_multilevel_location',array( 'ajaxurl' => admin_url( 'admin-ajax.php' )));
	wp_enqueue_script( 'validate_min', plugins_url( '/assets/js/jquery.validate.min.js', __FILE__ ), array() );
	wp_register_script( 'jscookie', plugins_url( '/assets/js/js.cookie.js', __FILE__ ), array() );
	wp_localize_script( 'search', 'objectL10n', array(
  	'noneSelectedText' => esc_html__( "Select an Option", 'inmolink' ),
  	'checkAllText' => esc_html__( "Check All", 'inmolink-extras' ),
  	'uncheckAllText' => esc_html__( "Uncheck All", 'inmolink-extras' ),
  	'selectedText' => esc_html__( "#selected", 'inmolink-extras' ),
	) );
	wp_enqueue_script('lightbox_script');
	wp_enqueue_script('lightbox_min'); 
	wp_enqueue_script( 'lightslider_script');
	wp_enqueue_style( 'lightslider');
	wp_enqueue_style( 'magnificPopup');
	wp_enqueue_script( 'jscookie');
	wp_enqueue_script('jquery');
	wp_enqueue_script('magnific');
	wp_enqueue_script('jquery-min');
	wp_enqueue_script('multiselect');
	wp_enqueue_script('multiselect_filter');
	wp_enqueue_script('owlcarousel');
	wp_enqueue_style('multiselect_css');
	wp_enqueue_style('owlcarouselcss');
	wp_enqueue_style('owlcarousel_css');
	wp_enqueue_style('font-awesome');
	wp_enqueue_script('ajax_script');
	wp_enqueue_script('inmolink-multilevel-locationfield');	
}

add_action('wp_enqueue_scripts', 'property_calendar_assets', 99);
function property_calendar_assets(){
  wp_enqueue_style( 'datepicker_css', 'https://code.jquery.com/ui/1.13.1/themes/base/jquery-ui.css' );
  wp_enqueue_script( 'jquery_datepicker', 'https://code.jquery.com/ui/1.13.1/jquery-ui.js', array(), '1.0.10', true );
  wp_enqueue_style('my_property_datepicker', plugins_url( '/assets/css/my_property_datepicker.css', __FILE__ ));
}

if( is_admin() ) {
 $settings = new InmolinkSettings();
}

add_action('wp_ajax_get_multilevel_location', array('InmoLinkSearch','ajax'));
add_action('wp_ajax_nopriv_get_multilevel_location', array('InmoLinkSearch','ajax'));
add_shortcode('ro_polylang', 'ro_polylang_func');
add_shortcode('inmolink_property_results',array('InmoLinkResults','properties_shortcode'));
add_shortcode('inmolink_properties',array('InmoLinkResults','properties_shortcode'));
add_shortcode('inmolink_introtext',array('InmoLinkResults','introtext_shortcode'));
add_shortcode('inmolink_noresults',array('InmoLinkResults','noresults_shortcode'));
add_shortcode('ro_favourite','ro_favourite_func');
add_shortcode('ro_prop_title', 'ro_prop_title_func');
add_action('init','inmolink_rewrite_rule', 10, 0);
add_shortcode('order_form', 'order_form');
add_shortcode('inmolink_property_search_form', array('InmoLinkSearch','form_shortcode'));
add_shortcode('inmolink_property',array('InmoLinkResults','property_shortcode'));
add_shortcode('add_shortlist', array('InmoLinkResults','shortlist_fav'));
add_shortcode('inmolink_shortlist_button',array('InmoLinkResults','shortlist_button'));
add_shortcode('horizontal_search', 'property_search_func_1');
add_shortcode('fav_back', array('InmoLinkResults','fav_back_func'));
add_shortcode('property_highlights', 'property_higlights_func_1');
add_shortcode("inmolink_property_contact_form", array('InmoLinkContact','contactform_shortcode'));
add_shortcode("inmolink_property_contact_field", array('InmoLinkContact','contactform_field'));
add_shortcode("inmolink_property_map", array('InmoLinkMap','inmolink_property_map_list'));
add_shortcode('2020marbella', 'property_listing_func_1');
add_shortcode('2020cordoba', 'property_listing_func_2');
add_shortcode('2020malaga', 'property_listing_func_3');
add_shortcode('2020barcelona', 'property_listing_func_4');
add_shortcode('2020valencia', 'property_listing_func_5');
add_shortcode('2020madrid', 'property_listing_func_6');
add_shortcode('2020extra', 'property_listing_func_7');
add_shortcode('2020elviria', 'property_listing_func_8');
add_shortcode('2020agentpro', 'property_listing_func_9');
add_shortcode('2020quintestate', 'property_listing_func_10');
add_shortcode('2020estepona', 'property_listing_func_11');
add_shortcode('2020costablanca', 'property_listing_func_12');
add_shortcode('2020puertobanus', 'property_listing_func_13');
add_shortcode('2020sotogrande', 'property_listing_func_14');
add_shortcode('2020almeria', 'property_listing_func_15');
add_shortcode('2020cdsproperty', 'property_listing_func_16');
add_shortcode('2020alicante', 'property_listing_func_17');
add_shortcode('2020ibiza', 'property_listing_func_18');
add_shortcode('2020homepro', 'property_listing_func_19');
add_shortcode('2020inmolink', 'property_listing_func_20');
add_shortcode('2020manilva', 'property_listing_func_21');
add_shortcode('footer_prop', 'property_listing_func_22');
add_shortcode('ft_prop_style1', 'property_listing_func_23');
add_shortcode('ft_prop_style2', 'property_listing_func_24');
add_shortcode('ft_prop_style3', 'property_listing_func_25');
add_shortcode('property_slider_style01', 'property_listing_func_26');
add_shortcode('property_slider_style02', 'property_listing_func_27');
add_shortcode('property_slider_style03', 'property_listing_func_28');
add_shortcode('horizontal_search', 'property_search_func_1');
add_shortcode('vertical_search', 'property_search_func_2');
add_shortcode('tab_search', 'property_search_func_3');
add_shortcode('mobile_search', 'property_search_func_4');
add_shortcode('agentpro_search', 'property_search_func_5');
add_shortcode('valencia_search', 'property_search_func_6');
add_shortcode('one_line_search', 'property_search_func_7');
add_shortcode('vertical_expand_search', 'property_search_func_8');
add_shortcode('homepro_search', 'property_search_func_9' );
add_shortcode('inmolink_search', 'property_search_func_10');
add_shortcode('inmolink_search_filter', 'property_search_func_11');
add_shortcode('inmotech_search', 'property_search_func_12');
add_shortcode('location_search', 'property_search_func_13');
add_shortcode('kyero_search', 'property_search_func_14');
add_shortcode('map_home','map_search_func');
add_shortcode("inmolink_map_view", array('InmoLinkMapRes','inmolink_property_map_res'));
//add_shortcode("horizontal_search_map","horizontal_search_map_func");

// register post type
add_action( 'init','inmolink_listing');
function inmolink_listing(){ 

  register_post_type( 'inmolink', array(
    'labels' => array( 'name' => 'Inmolink Listing' ),
    'public' => true,
    'menu_icon' => 'dashicons-location-alt',
    'capability_type' => 'post',
    'capabilities' => array(
      'create_posts' => false, 
      'edit_posts' => false,
    ),
    'map_meta_cap' => false,
    'taxonomies' => array(''),
    'has_archive' => true
  ) );

}

  
/*add_action( 'init', 'inmolink_create_types_custom_taxonomy');
function inmolink_create_types_custom_taxonomy() {

  $labels = array(
    'name' => _x( 'Types', 'taxonomy general name' ),
    'parent_item' => __( 'Parent Type' ),
    'parent_item_colon' => __( 'Parent Type:' ),
    'edit_item' => __( 'Edit Type' ),
    'add_new_item' => __( 'Add New Type' ),
    'menu_name' => __( 'Types' ),
  );
  register_taxonomy('types',array('inmolink','page'), array(
    'hierarchical' => true,
    'labels' => $labels,
    'rewrite' => array( 'slug' => 'types' ),
  ));

}

add_action( 'init','inmolink_listingLocation_custom_taxonomy');
function inmolink_listingLocation_custom_taxonomy() {

  $labels = array(
    'name' => _x( 'Locations', 'taxonomy general name' ),
    'parent_item' => __( 'Parent Location' ),
    'parent_item_colon' => __( 'Parent Location:' ),
    'edit_item' => __( 'Edit Location' ),
    'add_new_item' => __( 'Add New Location' ),
    'menu_name' => __( 'Locations' ),
  );
  register_taxonomy('locations',array('inmolink','page'), array(
    'hierarchical' => true,
    'labels' => $labels,
    'rewrite' => array( 'slug' => 'locations' ),
  ));

}

add_action( 'init','inmolink_listingFeature_custom_taxonomy');
function inmolink_listingFeature_custom_taxonomy() {

  $labels = array(
    'name' => _x( 'Features', 'taxonomy general name' ),
    'parent_item' => __( 'Parent Feature' ),
    'parent_item_colon' => __( 'Parent Feature:' ),
    'edit_item' => __( 'Edit Feature' ),
    'add_new_item' => __( 'Add New Feature' ),
    'menu_name' => __( 'Features' ),
  );
  register_taxonomy('features', array('inmolink','page'), array(
    'hierarchical' => true,
    'labels' => $labels,
    'rewrite' => array( 'slug' => 'features' ),
  ));

}*/

/*
* Activation Hook
*/
function inmolink_plugin_flush_rewrites() {
  inmolink_listing();
  flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'inmolink_plugin_flush_rewrites' );

/*
* Deactivation Hook
*/
function inmolink_plugin_uninstall() {
  unregister_post_type( 'inmolink' );
}

register_uninstall_hook( __FILE__, 'inmolink_plugin_uninstall' );

// upload API data to post taxtonomy
/*//create function for add meta field
function save_locations_meta( $term_id, $type ){
  
  if( isset( $_POST['location_type'] )) {
    $type = sanitize_title( $_POST['location_type'] );
    add_term_meta( $term_id, 'location_type', $type, true );
  }

}

//create function for edit meta field
function edit_locations_field( $term, $taxonomy ){
  
  $location_type = get_term_meta( $term->term_id, 'location_type', true ); 
  ?
  <tr class="form-field term-group-wrap">
    <th scope="row">
      <label for="type-location"><?php _e( 'Type', 'Inmolink Listing' ); ?</label>
    </th>
    <td>
      <input type="text" class="postform" id="type-location" name="location_type" value="<?php echo $location_type; ?">
    </td>
  </tr>
  <?php

}
add_action( 'edited_locations','update_locations_meta' , 10, 2);

function update_locations_meta( $term_id, $tt_id ){
  
  if( isset( $_POST['location_type'] )){
    $group = sanitize_title( $_POST['location_type'] );
    update_term_meta( $term_id, 'location_type', $group );
  }

}
add_filter('manage_edit-locations_columns','add_locations_column' );

function add_locations_column( $columns ){

  $columns['location_type'] = __( 'Type' );
  $columns['location_remote_id'] = __( 'Remote Id' );
  return $columns;

}
add_action('manage_locations_custom_column', 'add_locations_column_content', 10, 3);

function add_locations_column_content( $content, $column_name, $term_id ){

  $term_id = absint( $term_id );
  if( $column_name == 'location_type' ){    
      $location_type = get_term_meta( $term_id, 'location_type', true );
      if( !empty( $location_type ) ){
        $content .= esc_attr( $location_type );
      }
  }

  if( $column_name == 'location_remote_id' ){
      $location_remote_id = get_term_meta( $term_id, 'location_id', true );
      if( !empty( $location_remote_id ) ){
        $content .= esc_attr( $location_remote_id );
      }
  }

  return $content;

}*/

//...................
add_action( 'init', 'inmolink_get_languages' );
function inmolink_get_languages() {

  $return  = array();
  $settings = get_option('inmolink_option_name');

  $base_url = Connection::get_list_slug();
  if ( function_exists('pll_current_language') ) {
    global $polylang;

    $hide_default = $polylang->links_model->model->options['hide_default'];
    $default_lang = isset($polylang->links_model->model->options['default_lang']) ? $polylang->links_model->model->options['default_lang'] : "en";
    $languages = $polylang->model->get_languages_list();
    $dir = '';
    foreach($languages as $language){
      $slug = (string)$language->slug;
      $locale = (string)$language->locale;
      if($hide_default && $slug == $default_lang) {
        $dir = '';
        $page = $base_url;
      }
      else {
        //$string = substr($base_url, 0, strpos($base_url, "-"));
        $dir = $slug.'/';
        $page = $base_url.'-'.$slug;
      }

      $return[$slug] = array(
        'locale' => $locale,
        'dir' => (isset($dir)) ? $dir : "",
        'detail_slug' => isset($settings['detail_slug'][$slug]) ? $settings['detail_slug'][$slug] : $page
      );
    }

  }
  elseif (function_exists('trp_get_languages')) { // Check for TranslatePress
    
    $trp_languages = trp_get_languages();
    $default_lang = get_option('trp_default_language', 'en');
    $dir = '';
    
    foreach ($trp_languages as $slug => $locale) {
      if ($slug == $default_lang) {
        $dir = '';
        $page = $base_url;
      } else {
        $dir = $slug . '/';
        $page = $base_url . '-' . $slug;
      }

      $slug_exp = explode("_", $slug);

      $return[ $slug_exp[0] ] = array(
        'locale' => $slug,
        'dir' => isset($dir) ? $dir : "",
        'detail_slug' => isset($settings['detail_slug'][$slug]) ? $settings['detail_slug'][$slug] : $page
      );
    }

  }
  else {

    $locale = get_locale();
    list($slug,)=explode('_',$locale,2);
    $page = $base_url;
    $return[$slug]  = array(
      'locale' => $locale,
      'dir' => (isset($dir)) ? $dir : "",
      'detail_slug' => isset($settings['detail_slug'][$slug]) ? $settings['detail_slug'][$slug] : $page
    );

  }
  
  return $return;

}


add_filter( 'wp_dropdown_cats', 'wp_dropdown_cats_multiple', 10, 2 );
function wp_dropdown_cats_multiple( $output, $r ) {

  if( isset( $r['multiple'] ) && $r['multiple'] ) {
    $output = preg_replace( '/^<select/i', '<select multiple', $output );
    $output = str_replace( "name='{$r['name']}'", "name='{$r['name']}[]'", $output );

    if( isset($r['selected']) && is_array($r['selected']) ){
      foreach ( $r['selected'] as $value ) {
        $output = str_replace( "value=\"{$value}\"", "value=\"{$value}\" selected", $output );
      }
    }
    
  }
  return $output;

}


function inmolink_get_template($template_name, $args = array(), $tempate_path = '', $default_path = '' ) {
  
  if(!is_array($args))
    return;

  extract($args);
  $template_file = inmolink_locate_template( $template_name, $tempate_path, $default_path );

  if ( ! file_exists( $template_file ) ) {
    _doing_it_wrong( __FUNCTION__, sprintf( '<code>%s</code> does not exist.', $template_file ), '1.0.0' );
    return;
  }

  include $template_file;

}


function property_listing_func_1( $atts ) {
  ob_start(); 
  require('templates/property/2020marbella.php'); 
  $return_string = ob_get_clean();  
  return $return_string;
}

function property_listing_func_2( $atts ) {
  ob_start(); 
  require('templates/property/2020cordoba.php'); 
  $return_string = ob_get_clean();  
  return $return_string;
}

function property_listing_func_3( $atts ) {
  ob_start(); 
  require('templates/property/2020malaga.php'); 
  $return_string = ob_get_clean();
  return $return_string;
}

function property_listing_func_4( $atts ) {
  ob_start(); 
  require('templates/property/2020barcelona.php'); 
  $return_string = ob_get_clean();
  return $return_string;
}

function property_listing_func_5( $atts ) {
  ob_start(); 
  require('templates/property/2020valencia.php'); 
  $return_string = ob_get_clean(); 
  return $return_string;
}

function property_listing_func_6( $atts ) {
  ob_start(); 
  require('templates/property/2020madrid.php'); 
  $return_string = ob_get_clean(); 
  return $return_string;
}

function property_listing_func_7( $atts ) {
  ob_start(); 
  require('templates/property/2020extra.php'); 
  $return_string = ob_get_clean(); 
  return $return_string;
}

function property_listing_func_8( $atts ) {
  ob_start(); 
  require('templates/property/2020elviria.php'); 
  $return_string = ob_get_clean(); 
  return $return_string;
}

function property_listing_func_9( $atts ) {
  ob_start(); 
  require('templates/property/2020agentpro.php'); 
  $return_string = ob_get_clean(); 
  return $return_string;
}

function property_listing_func_10( $atts ) {
  ob_start(); 
  require('templates/property/2020quintestate.php'); 
  $return_string = ob_get_clean(); 
  return $return_string;
}

function property_listing_func_11( $atts ) {
  ob_start(); 
  require('templates/property/2020estepona.php'); 
  $return_string = ob_get_clean(); 
  return $return_string;
}

function property_listing_func_12( $atts ) {
  ob_start(); 
  require('templates/property/2020costablanca.php'); 
  $return_string = ob_get_clean(); 
  return $return_string;
}

function property_listing_func_13( $atts ) {
  ob_start(); 
  require('templates/property/2020puertobanus.php'); 
  $return_string = ob_get_clean(); 
  return $return_string;
}

function property_listing_func_14( $atts ) {
  ob_start(); 
  require('templates/property/2020sotogrande.php'); 
  $return_string = ob_get_clean(); 
  return $return_string;
}

function property_listing_func_15( $atts ) {
  ob_start(); 
  require('templates/property/2020almeria.php'); 
  $return_string = ob_get_clean(); 
  return $return_string;
}

function property_listing_func_16( $atts ) {
  ob_start(); 
  require('templates/property/2020cdsproperty.php'); 
  $return_string = ob_get_clean(); 
  return $return_string;
}

function property_listing_func_17( $atts ) {
  ob_start(); 
  require('templates/property/2020alicante.php'); 
  $return_string = ob_get_clean(); 
  return $return_string;
}

function property_listing_func_18( $atts ) {
  ob_start(); 
  require('templates/property/2020ibiza.php'); 
  $return_string = ob_get_clean(); 
  return $return_string;
}

function property_listing_func_19( $atts ) {
  ob_start(); 
  require('templates/property/2020homepro.php'); 
  $return_string = ob_get_clean(); 
  return $return_string;
}

function property_listing_func_20( $atts ) {
  ob_start(); 
  require('templates/property/2020inmolink.php'); 
  $return_string = ob_get_clean(); 
  return $return_string;
}

function property_listing_func_21( $atts ) {
  ob_start(); 
  require('templates/property/2020manilva.php'); 
  $return_string = ob_get_clean(); 
  return $return_string;
}

function property_listing_func_22( $atts ) {
  ob_start(); 
  require('templates/property/footer_prop.php'); 
  $return_string = ob_get_clean(); 
  return $return_string;
}

function property_listing_func_23( $atts ) {
  ob_start(); 
  require('templates/property/ft_prop_style1.php'); 
  $return_string = ob_get_clean(); 
  return $return_string;
}

function property_listing_func_24( $atts ) {
  ob_start(); 
  require('templates/property/ft_prop_style2.php'); 
  $return_string = ob_get_clean(); 
  return $return_string;
}

function property_listing_func_25( $atts ) {
  ob_start(); 
  require('templates/property/ft_prop_style3.php'); 
  $return_string = ob_get_clean(); 
  return $return_string;
}

function property_listing_func_26( $atts ) {
  ob_start(); 
  require('templates/property/property_slider_style01.php'); 
  $return_string = ob_get_clean(); 
  return $return_string;
}

function property_listing_func_27( $atts ) {
  ob_start(); 
  require('templates/property/property_slider_style02.php'); 
  $return_string = ob_get_clean(); 
  return $return_string;
}

function property_listing_func_28( $atts ) {
  ob_start(); 
  require('templates/property/property_slider_style03.php'); 
  $return_string = ob_get_clean(); 
  return $return_string;
}

function property_search_func_1( $atts ) {
  ob_start(); 
  require('templates/search/horizontal_search.php'); 
  $return_string = ob_get_clean(); 
  return $return_string;
}

function property_search_func_2( $atts ) {
  ob_start(); 
  require('templates/search/vertical_search.php'); 
  $return_string = ob_get_clean(); 
  return $return_string;
}

function property_search_func_3( $atts ) {
  if(isset($atts['toplocation']))
		$str_location_atts = ' parent="'.$atts['toplocation'].'" ';
	else
		$str_location_atts = ''; 
  ob_start(); 
  require('templates/search/tab_search.php'); 
  $return_string = ob_get_clean();
  return $return_string;
}

function property_search_func_4( $atts ) {
  ob_start(); 
  require('templates/search/mobile_search.php'); 
  $return_string = ob_get_clean(); 
  return $return_string;
}

function property_search_func_5( $atts ) {
  ob_start(); 
  require('templates/search/agentpro_search.php'); 
  $return_string = ob_get_clean(); 
  return $return_string;
}

function property_search_func_6( $atts ) {
  ob_start(); 
  require('templates/search/valencia_search.php'); 
  $return_string = ob_get_clean(); 
  return $return_string;
}

function property_search_func_7( $atts ) {
  ob_start(); 
  require('templates/search/one_line_search.php'); 
  $return_string = ob_get_clean(); 
  return $return_string;
}

function property_search_func_8( $atts ) {
  ob_start(); 
  require('templates/search/vertical_expand_search.php'); 
  $return_string = ob_get_clean(); 
  return $return_string;
}

function property_search_func_9( $atts ) {
  ob_start(); 
  require('templates/search/homepro_search.php'); 
  $return_string = ob_get_clean(); 
  return $return_string;
}

function map_search_func( $atts ) {
  ob_start(); 
  require('templates/search/newmap_search_func.php'); 
  $return_string = ob_get_clean(); 
  return $return_string;
}

function property_search_func_10( $atts ) {
  ob_start(); 
  require('templates/search/inmolink_search.php'); 
  $return_string = ob_get_clean(); 
  return $return_string;
}

function property_search_func_11( $atts ) {
  ob_start(); 
  require('templates/search/inmolink_search_filter.php'); 
  $return_string = ob_get_clean(); 
  return $return_string;
}

function property_search_func_12( $atts ) {
  ob_start(); 
  require('templates/search/inmotech_search.php'); 
  $return_string = ob_get_clean(); 
  return $return_string;
}

function property_search_func_13( $atts ) {
  ob_start(); 
  require('templates/search/location_search.php'); 
  $return_string = ob_get_clean(); 
  return $return_string;
}

function property_search_func_14( $atts ) {
  ob_start(); 
  require('templates/search/kyero_search.php'); 
  $return_string = ob_get_clean(); 
  return $return_string;
}

function order_form() {	
	ob_start(); 
  require('templates/search/order_form.php');
  $return_string = ob_get_clean();
  return $return_string;
}

function property_higlights_func_1() {
  ob_start(); 
  require('templates/highlights.php'); 
  $return_string = ob_get_clean();
  return $return_string;
} 

function ro_prop_title_func(){
	$langs = explode("_", get_locale())[0];

  if($langs == 'en')  { 
    return ''.do_shortcode('[property_field field="name"]').''; 
  }
  else if($langs == 'es') { 
    return ''.do_shortcode('[property_field field="name"]').''; 
  }
  else if($langs == 'fr') { 
    return ''.do_shortcode('[property_field field="name"]').''; 
  }
  else if($langs == 'de') { 
    return ''.do_shortcode('[property_field field="name"]').''; 
  }
  else if($langs == 'nl') { 
    return ''.do_shortcode('[property_field field="name"]').''; 
  }
  else if($langs == 'ru') { 
    return ''.do_shortcode('[property_field field="name"]').''; 
  }
  else if($langs == 'no') { 
    return ''.do_shortcode('[property_field field="name"]').''; 
  }
  else if($langs == 'sv') { 
    return ''.do_shortcode('[property_field field="name"]').''; 
  }
  else if($langs == 'da') { 
    return ''.do_shortcode('[property_field field="name"]').''; 
  }
  else if($langs == 'pl') { 
    return ''.do_shortcode('[property_field field="name"]').''; 
  }
  else if($langs == 'nn') { 
    return ''.do_shortcode('[property_field field="name"]').''; 
  }
  else if($langs == 'fi') { 
    return ''.do_shortcode('[property_field field="name"]').''; 
  } 
  else {
    return ''.do_shortcode('[property_field field="name"]').''; 
  }
} 

function ro_favourite_func(){
  global $wpdb;
  
  $langs = explode("_", get_locale())[0];

  $button_url = ( !empty(getlabels('property_button_url')) ) ? getlabels('property_button_url') : "/favorites/";
  $button_text_html = ( !empty(getlabels('property_button_text')) ) ? getlabels('property_button_text') : '<i class="fa fa-heart"></i><sup>Fav <span class="shortlist_counter">0</span></sup>';
  $output = '<a style="color:#000;" href="'. $button_url .'" class="fav"><i class="fa fa-heart"></i><sup>Fav <span class="shortlist_counter">0</span></sup></a>';

  return $output;

}

function inmolink_locate_template( $template_name, $template_path = '', $default_path = '' ) {
  
  if ( ! $template_path ) :
    $template_path = 'inmolink/';
  endif; 
  if ( ! $default_path ) :
      $default_path = plugin_dir_path( __FILE__ ) . 'templates/'; // Path to the template folder
    endif;
    $template = locate_template( array(
      $template_path . $template_name,
      $template_name
    ) );
  if ( ! $template ) :
    $template = $default_path . $template_name;
  endif;

  return apply_filters( 'inmolink_locate_template', $template, $template_name, $template_path, $default_path );

}

function inmolink_rewrite_rule() {

  $inmolink_options = get_option('inmolink_option_name');
  $default_ref_param = ( isset($inmolink_options['default_ref_param']) ) ? $inmolink_options['default_ref_param'] : "ref_no";

  /*add_rewrite_tag('%ref_no%', '([^&]+)');

  $langs = explode("_", get_locale())[0];
  // echo $langs; die;

  $inmolink_options = get_option('inmolink_option_name');
  if($langs == 'en'){
    $slug=( isset($inmolink_options['detail_slug']) ) ? $inmolink_options['detail_slug'] : "";
  } else {
    $slug=(( isset($inmolink_options['detail_slug']) ) ? $inmolink_options['detail_slug'] : "").'-'.$langs;
  }
  // echo $slug; die;

  $languages = inmolink_get_languages();
  // var_dump($languages);

	global $wpdb;

  $lang_page = ( !empty(getlabels('property_listing_detail_page_url')) ) ? getlabels('property_listing_detail_page_url') : "en/property";
  $a =substr($lang_page, strrpos($lang_page, '/') + 1);
  // add_rewrite_rule('^'.$langs.$slug.'/([^_]+)','index.php?pagename='.$slug.'&ref_no=$matches[1]','top');
  add_rewrite_rule('^'.$lang_page.'/([^_]+)','index.php?pagename='.$a.'&ref_no=$matches[1]','top');*/

  add_rewrite_tag('%'.$default_ref_param.'%', '([^&]+)');

  if (function_exists('pll_current_language')){
    $langs = pll_current_language();
  } elseif (function_exists('trp_get_current_language')) {
    $langs = trp_get_current_language(); // TranslatePress language function
  } else {
    $langs = explode("_", get_locale())[0];
    // $langs = 'en'; 
  }

  /*$inmolink_options = get_option('inmolink_option_name');
  if($langs == 'en'){
    $slug=( isset($inmolink_options['detail_slug']) ) ? $inmolink_options['detail_slug'] : "";
  }
  else{
    $slug=(( isset($inmolink_options['detail_slug']) ) ? $inmolink_options['detail_slug'] : "").'-'.$langs;
  }*/

  if( function_exists('inmolink_get_languages') ){
    $languages = inmolink_get_languages();
  } 
  /*else if ( function_exists( 'trp_get_languages' ) ) {
    $translatepress_languages = trp_get_languages();
    $languages = [];
    foreach($translatepress_languages as $local => $name){
      $languages[$local] = $local;
    }
  }*/
  else {
    $languages = apply_filters( 'wpml_active_languages', NULL, 'orderby=id&order=desc' );
  }

  global $wpdb;

  $store_lang_permalinks_crm = [];
  foreach( $languages as $langg ){
    if( isset($langg['default_locale']) && !empty($langg['default_locale']) ){
      $langg['locale'] = $langg['default_locale'];
    }
    $lng = $langg['locale'];

    $settings_option = get_option('inmolink_option_name');
    $base_url = (isset($settings_option['api_base_url'])) ? str_replace("/resales6", "", $settings_option['api_base_url']) : "";

    $lang_page = getlabels('property_listing_detail_page_url', $lng);

    /*$fetchLabels_url =  $base_url.'v1/plugin_labels?lang='.$lng;
    // $fetchLabels = Connection::get_labels( $lng );
    $response = Connection::executeCurlRequest($fetchLabels_url);
    $result = json_decode($response, true);
    foreach($result['data'] as $dta){
      if( $dta['code'] == 'property_listing_detail_page_url' ){
        $lang_page = $dta[$lng];*/
        $a =substr($lang_page, strrpos($lang_page, '/') + 1);
        if( function_exists('trp_get_languages') ){
          $lang_page = explode('/', $lang_page);
          $lang_slugg = $lang_page[0];
          $lang_page = $lang_page[1];
          // $a = 'property';
          $store_lang_permalinks_crm[ $lang_slugg ] = $lang_page;
        }
        if( empty($lang_page) && empty($a) ){
          $lang_page = 'property';
          $a = $lang_page;
        }
        // echo $lang_page.' - '.$a.'<BR>';
        add_rewrite_rule('^'.$lang_page.'/([^_]+)','index.php?pagename='.$a.'&'.$default_ref_param.'=$matches[1]','top'); //if ref_no is before underscore
      /*}
    }*/
  }

  update_option('store_lang_permalinks_crm', $store_lang_permalinks_crm);

  // add_rewrite_rule('^property/?$','index.php?pagename='.$a.'&'.$default_ref_param.'=$matches[1]','top');
  // add_rewrite_rule('^'.$lang_page.'/([^_]+)_([^/]+)/?','index.php?pagename='.$a.'&'.$default_ref_param.'=$matches[2]','top'); //if ref_no is after underscore

}

add_action('wp_head', function(){

  $inmolink_options = get_option('inmolink_option_name');
  $default_ref_param = ( isset($inmolink_options['default_ref_param']) ) ? $inmolink_options['default_ref_param'] : "ref_no";

  $refs = get_query_var($default_ref_param);
  $locale = get_locale();
  $locale = explode("_", $locale);
  $locale = ( isset($locale[0]) ) ? $locale[0] : "en";
  $store_lang_permalinks_crm = get_option('store_lang_permalinks_crm');
  $current_slug = get_query_var('name');
  
  if( function_exists('trp_get_languages') && isset($store_lang_permalinks_crm[$locale]) && $current_slug == $store_lang_permalinks_crm[$locale] && isset($_COOKIE['redd']) ){
    unset($_COOKIE['redd']);
  }

  if( function_exists('trp_get_languages') && isset($store_lang_permalinks_crm[$locale]) && !empty($refs) && $locale != 'en' && !is_page($store_lang_permalinks_crm[$locale]) && !isset($_COOKIE['redd']) ){
    setcookie('redd', 1);
    $current_url = $_SERVER['REQUEST_URI'];
    $current_url = str_replace( $current_slug, 'property', $current_url );
    // wp_safe_redirect( $current_url );
    // die;
  }

});

add_action('init', function(){
  flush_rewrite_rules();
});

/*add_action('wp_footer', function(){
  if( get_query_var('ref_no') != "" && function_exists('icl_get_current_language') ){
    ?>
    <script>
    jQuery( document ).ready( function(){
      
      var url = window.location.href;
      var parts = url.split('/');
      var lastElement = parts[parts.length - 1];
      var secondLastElement = parts[parts.length - 2];

      var lastPart = lastElement;
      if( lastElement == "" ){
        lastPart = secondLastElement;
      }

      jQuery(".widget_polylang a").each(function(){
        var href = jQuery(this).attr('href');
        var wo = href.split('?ref_no=')[0];
        var woo = wo.replace('vastgoed', 'nl/vastgoed');
        jQuery(this).attr('href', woo+lastPart);
      });

      jQuery(".wpml-ls-item a").each(function(){
          var lang_link = jQuery(this).attr('href');

          if( lastPart.includes("?ref_no=") ) { } else {
            var lastPart_ref = lastPart.split('_'); 
            lastPart = "?ref_no="+lastPart_ref[0];
          }
          
          var new_lang_link = lang_link + lastPart;
          jQuery(this).attr('href', new_lang_link);
      });

    } );
    </script>
    <?php
  }
});*/

//add_action( 'init','inmolink_listing_property_features_data');
// function inmolink_listing_property_features_data() {
//   global $polylang;
//   $languages =inmolink_get_languages();
	
//   foreach($languages as $ln => $args) {
//     $locale = $args['locale'];
//     $data = array(
//       'ln' => $locale,
//       'limit' => 1000
//     ); 
//     $fetchFeature  = Connection::get_feature();
//     $url= $fetchFeature.'?ln='.$data['ln'];
//     $response = Connection::executeCurlRequest($url);
//     $result = json_decode($response, true);
	
//     foreach ($result['data'] as $feature) {
//       $taxonomy = 'features';
//       $name = $feature['name'];
//       $meta_key = 'category_id';
//       $meta_value = $feature['id'];
//       $args = array(
//         'taxonomy' => $taxonomy,
//         'hide_empty' => false,
//         'meta_key' => $meta_key,
//         'meta_value' => $meta_value,
//         'lang' => $ln
//       );
//       $terms = get_terms( $args );
//       if(empty($terms)) {
//         $args['slug'] = sanitize_title($name . '_' . $ln);
//         $term = wp_insert_term( $name, $taxonomy, $args );
//         if(!is_wp_error($term)){
//           $term_id = $term['term_id'];
//           update_term_meta($term_id, $meta_key, $meta_value);
//           if(isset($polylang))
//             $polylang->model->term->set_language($term_id, $ln);
    
//           $parent_id = $term_id;
//           $parent_slug = sanitize_title($name);
//         } else {
//           $parent_id = 0;
//         }
//       }
//       else {
//         $parent_id = $terms[0]->term_id;
//         $parent_slug = sanitize_title($terms[0]->name);
//       }
	 
//       if($parent_id){
//         foreach($feature['value_ids'] as $features) {

//           $name = $features['name'];
//           $meta_key = 'feature_id';
//           $meta_value = $features['id'];
//           $args = array(
//             'taxonomy' => $taxonomy,
//             'hide_empty' => false,
//             'meta_key' => $meta_key,
//             'meta_value' => $meta_value,
//             'lang' => $ln
//           );
		  
//           $terms = get_terms( $args );
//           if(empty($terms)) {
//             $args['parent'] = $parent_id;
//             $args['slug'] = sanitize_title($parent_slug.'_'.$name . '_' . $ln);
//             $term = wp_insert_term(
//                 $name,
//                 $taxonomy,
//                 $args
//             );
//             if(!is_wp_error($term)){
//                 $term_id = $term['term_id'];
//                 update_term_meta($term_id, $meta_key, $meta_value);
//                 if(isset($polylang))
//                     $polylang->model->term->set_language($term_id, $ln);
//             }
//           }

//         }
//       }

//     }
//   }

// } 

//add_action( 'init','inmolink_listing_location_data');
// function inmolink_listing_location_data(){

//   $fetchLocation = Connection::get_location();
//   $response = Connection::executeCurlRequest($fetchLocation);
//   $result = json_decode($response, true);
//   foreach($result['data'] as $value){
//     $api_id = $value['id'];
//     $api_name = $value['name'];
//     $api_type = $value['type'];
//     $api_parent_id = $value['parent_id'];
//     $terms = get_terms(array(
//       'taxonomy' => 'locations',
//       'hide_empty' => false, 
//       'meta_query' => array(
//         array(
//           'key' => 'location_id',
//           'value' => $api_id,
//           'compare' => '='
//         )
//       )
//     ));

//     if(!empty($terms)) {
//         continue;
//     }
//     $args = array(
//       'taxonomy' => 'locations',
//       'hide_empty' => false, 
//       'meta_query' => array(
//         array(
//          'key' => 'location_id',
//          'value' => $api_parent_id,
//          'compare' => '='
//         )
//       )
//     );
//     $terms = get_terms($args);
//     if (!empty($terms)){

//       $parent_term_id = $terms[0]->term_id;
//       $location = wp_insert_term(
//         $api_name, 'locations', 
//         array(
//           'description' => '',
//           'parent' => $parent_term_id,
//           'slug' => $api_name,
//         )
//       );
//       $lastid = $location['term_id'];
//       update_term_meta($lastid, 'location_type', $api_type);
//       update_term_meta($lastid, 'location_id', $api_id);

//     } else {
//       $location = wp_insert_term(
//         $api_name, 'locations',
//         array(
//           'description' => '',
//           'parent' => 0,
//           'slug' => $api_name,
//         )
//       );

//       if(is_wp_error($location)) {
//         wp_die("There was an error importing $api_name");
//         break;
//       }

//       $lastid = $location['term_id'];
//       update_term_meta($lastid, 'location_type', $api_type);
//       update_term_meta($lastid, 'location_id', $api_id);
//     }
//   }

// }

//add_action( 'init','inmolink_listing_property_types_data');
// function inmolink_listing_property_types_data(){

//   global $polylang;
//   $languages =inmolink_get_languages();
//   foreach($languages as $ln => $args) {
//     $locale = $args['locale'];
//     $data = array(
//       'ln' => $locale,
//       'limit' => 1000
//     );
//     $fetchType  = Connection::get_type();
//     $url= $fetchType.'&ln='.$data['ln'];
//     $response = Connection::executeCurlRequest($url);
//     $response = json_decode($response, true);
//     foreach ($response['data'] as $type) {
//       $taxonomy = 'types';
//       $name = $type['name'];
//       $meta_key = 'type_id';
//       $meta_value = $type['id'];
//       $remote_parent_id = $type['parent_id'];
//       $local_parent_id = 0;

//       if($remote_parent_id){
//         $args = array(
//           'taxonomy' => $taxonomy,
//           'hide_empty' => false,
//           'meta_key' => $meta_key,
//           'meta_value' => $remote_parent_id,
//           'lang' => $ln
//         );

//         $terms = get_terms( $args );
//         if(!empty($terms)){
//           $local_parent_id = $terms[0]->term_id;
//         }
//       }

//       $args = array(
//         'taxonomy' => $taxonomy,
//         'hide_empty' => false,
//         'meta_key' => $meta_key,
//         'meta_value' => $meta_value,
//         'lang' => $ln
//       );

//       $terms = get_terms( $args );
//       $args['parent'] = $local_parent_id;
//       if(empty($terms)) {
//         $args['slug'] = sanitize_title($name . '_' . $ln);
//         $term = wp_insert_term( $name, $taxonomy, $args );
//         if(!is_wp_error($term)){
//           $term_id = $term['term_id'];
//           update_term_meta($term_id, $meta_key, $meta_value);
//           if(isset($polylang))
//             $polylang->model->term->set_language($term_id, $ln);
//         }
//       }
//     }
//   }

// }

add_action("wp_ajax_Getid",  'Getid');
add_action("wp_ajax_nopriv_Getid", 'Getid');
function Getid(){
  $id=$_POST['id'];
  echo $id;
}

function ro_polylang_func(){
	
	if (function_exists('pll_current_language')){
    
    ob_start();
    pll_the_languages(array('show_flags' => 1, 'show_names' => 0));
    $flags = ob_get_clean();
    return $flags;

  } elseif (function_exists('trp_get_current_language')) {
    
    $languages = trp_custom_language_switcher();
    ob_start();
    foreach ($languages as $language) {
        echo '<a href="' . esc_url($language['url']) . '">';
        echo '<img src="' . esc_url($language['flag_url']) . '" alt="' . esc_attr($language['language_code']) . '">';
        echo '</a>';
    }
    $flags = ob_get_clean();
    return $flags;

  } else {
    
  }

} 

add_action("wp_ajax_inmolink_propertydetail_datapost", "inmolink_propertydetail_formdata");
add_action("wp_ajax_nopriv_inmolink_propertydetail_datapost", "inmolink_propertydetail_formdata");
function inmolink_propertydetail_formdata() {

    parse_str($_POST['formData'], $formData);//This will convert the string to array
    $inmolinkData = inmolink_fetch_properties('POST', 'v1/contact' , $formData);
    if($inmolinkData->data->contact_ref != 'None') {
      echo '<span style="color:green">'.__('Your message was sent successfully!','inmolink').'</span>';
    }
    else {
      echo '<span style="color:red">'.__('En error ocurred, please try again later.','inmolink').'</span>';
    }
    wp_die();

}

add_shortcode("only_on_first_page", function($atts = array(), $content=NULL){
	if(!isset($_GET['il_page']) || $_GET['il_page'] == "1")
		return do_shortcode($content);
});

add_filter('pll_translation_url', 'inmolink_pll_translation_urls', 10, 2);
function inmolink_pll_translation_urls($url, $ln) {
  $inmolink_options = get_option('inmolink_option_name');
  $default_ref_param = ( isset($inmolink_options['default_ref_param']) ) ? $inmolink_options['default_ref_param'] : "ref_no";

  $refs = get_query_var($default_ref_param);
  if(empty($refs))
    return $url;
  
  $url .= strpos($url,'?') === false ? '?' : '&';
  $url .= $default_ref_param . '=' . $refs;

  return $url;
}

/* Inmolink Currency Converter */
add_action( 'wp_ajax_exchange_rate', 'exchange_rate_ajax_callback' );
add_action( 'wp_ajax_nopriv_exchange_rate', 'exchange_rate_ajax_callback' );
function exchange_rate_ajax_callback() {
  echo ro_get_exchange_rate($_POST['from'],$_POST['to']);
  wp_die();
}

add_action( 'wp_ajax_convert_currency', 'convert_currency_ajax_callback' );
add_action( 'wp_ajax_nopriv_convert_currency', 'convert_currency_ajax_callback' );
function convert_currency_ajax_callback() {
	echo ro_convert_currency($_POST['price'],$_POST['from'],$_POST['to']);
	wp_die();
}

function ro_get_exchange_rate($from='eur', $to='usd'){
  $key = '249dd5cfdf55e001a2c8568ad1cd9cb0';
  $to = strtoupper($to);
  $from = strtoupper($from);
  $transient_name = 'conversion_rate_'.$from.'_'.$to;

  if ( false === ( $currencyValue = get_transient( $transient_name ) ) ) {
    if ( $from == $to ) {
      $currencyValue = 1;
    } else {
      $url = 'http://data.fixer.io/latest?symbols='.( $to ).'&base='.( $from ).'&access_key='.( $key );
      $response = wp_remote_get( $url, array ( 'sslverify' => false ) );
      $json = json_decode($response['body']);
      $currencyValue = $json->rates->{$to};
      set_transient( $transient_name, $currencyValue, 24 * 3600 );
    }
  }
  return $currencyValue;
}

function ro_convert_currency( $amount=10, $from='eur', $to='usd' ){
  $rate = ro_get_exchange_rate($from,$to);
  $return = $amount * $rate;
  $return = number_format((string)$return, 0 , '.',',') . ' ' .strtoupper($to);
  return $return;
}

add_shortcode('currency_converter','shortcode_currency_converter');
function shortcode_currency_converter($atts){
	$defaults = array(
		'from'    =>  'eur',
		'decimal'   =>  '.',
		'thousands' =>  ',',
		'precision' =>  0,
		'separator' =>  ' - ',
		'currencies' => 'eur,gbp,sek,nok,dkk,chf,usd,rub',
	);

	$atts = shortcode_atts($defaults, $atts);

	$all_currencies = array(
		'aed' => __( 'AED', 'currency' ),
		'ang' => __( 'ANG', 'currency' ),
		'ars' => __( 'ARS', 'currency' ),
		'aud' => __( 'AUD', 'currency' ),
		'bdt' => __( 'BDT', 'currency' ),
		'bgn' => __( 'BGN', 'currency' ),
		'bhd' => __( 'BHD', 'currency' ),
		'bnd' => __( 'BND', 'currency' ),
		'bob' => __( 'BOB', 'currency' ),
		'brl' => __( 'BRL', 'currency' ),
		'bwp' => __( 'BWP', 'currency' ),
		'cad' => __( 'CAD', 'currency' ),
		'chf' => __( 'CHF', 'currency' ),
		'clp' => __( 'CLP', 'currency' ),
		'cny' => __( 'CNY', 'currency' ),
		'cop' => __( 'COP', 'currency' ),
		'crc' => __( 'CRC', 'currency' ),
		'czk' => __( 'CZK', 'currency' ),
		'dkk' => __( 'DKK', 'currency' ),
		'dop' => __( 'DOP', 'currency' ),
		'dzd' => __( 'DZD', 'currency' ),
		'eek' => __( 'EEK', 'currency' ),
		'egp' => __( 'EGP', 'currency' ),
		'eur' => __( 'EUR', 'currency' ),
		'fjd' => __( 'FJD', 'currency' ),
		'gbp' => __( 'GBP', 'currency' ),
		'hkd' => __( 'HKD', 'currency' ),
		'hnl' => __( 'HNL', 'currency' ),
		'hrk' => __( 'HRK', 'currency' ),
		'huf' => __( 'HUF', 'currency' ),
		'idr' => __( 'IDR', 'currency' ),
		'ils' => __( 'ILS', 'currency' ),
		'inr' => __( 'INR', 'currency' ),
		'jmd' => __( 'JMD', 'currency' ),
		'jod' => __( 'JOD', 'currency' ),
		'jpy' => __( 'JPY', 'currency' ),
		'kes' => __( 'KES', 'currency' ),
		'krw' => __( 'KRW', 'currency' ),
		'kwd' => __( 'KWD', 'currency' ),
		'kyd' => __( 'KYD', 'currency' ),
		'kzt' => __( 'KZT', 'currency' ),
		'lbp' => __( 'LBP', 'currency' ),
		'lkr' => __( 'LKR', 'currency' ),
		'ltl' => __( 'LTL', 'currency' ),
		'lvl' => __( 'LVL', 'currency' ),
		'mad' => __( 'MAD', 'currency' ),
		'mdl' => __( 'MDL', 'currency' ),
		'mkd' => __( 'MKD', 'currency' ),
		'mur' => __( 'MUR', 'currency' ),
		'mvr' => __( 'MVR', 'currency' ),
		'mxn' => __( 'MXN', 'currency' ),
		'myr' => __( 'MYR', 'currency' ),
		'nad' => __( 'NAD', 'currency' ),
		'ngn' => __( 'NGN', 'currency' ),
		'nio' => __( 'NIO', 'currency' ),
		'nok' => __( 'NOK', 'currency' ),
		'npr' => __( 'NPR', 'currency' ),
		'nzd' => __( 'NZD', 'currency' ),
		'omr' => __( 'OMR', 'currency' ),
		'pen' => __( 'PEN', 'currency' ),
		'pgk' => __( 'PGK', 'currency' ),
		'php' => __( 'PHP', 'currency' ),
		'pkr' => __( 'PKR', 'currency' ),
		'pln' => __( 'PLN', 'currency' ),
		'pyg' => __( 'PYG', 'currency' ),
		'qar' => __( 'QAR', 'currency' ),
		'ron' => __( 'RON', 'currency' ),
		'rsd' => __( 'RSD', 'currency' ),
		'rub' => __( 'RUB', 'currency' ),
		'sar' => __( 'SAR', 'currency' ),
		'scr' => __( 'SCR', 'currency' ),
		'sek' => __( 'SEK', 'currency' ),
		'sgd' => __( 'SGD', 'currency' ),
		'skk' => __( 'SKK', 'currency' ),
		'sll' => __( 'SLL', 'currency' ),
		'svc' => __( 'SVC', 'currency' ),
		'thb' => __( 'THB', 'currency' ),
		'tnd' => __( 'TND', 'currency' ),
		'try' => __( 'TRY', 'currency' ),
		'ttd' => __( 'TTD', 'currency' ),
		'twd' => __( 'TWD', 'currency' ),
		'tzs' => __( 'TZS', 'currency' ),
		'uah' => __( 'UAH', 'currency' ),
		'ugx' => __( 'UGX', 'currency' ),
		'usd' => __( 'USD', 'currency' ),
		'uyu' => __( 'UYU', 'currency' ),
		'uzs' => __( 'UZS', 'currency' ),
		'vef' => __( 'VEF', 'currency' ),
		'vnd' => __( 'VND', 'currency' ),
		'xof' => __( 'XOF', 'currency' ),
		'yer' => __( 'YER', 'currency' ),
		'zar' => __( 'ZAR', 'currency' ),
		'zmk' => __( 'ZMK', 'currency' )
	);
	$currencies = explode(',',$atts['currencies']);

	$return = '<select style="min-width:100px;" class="currency_selector">';
  	$to = '';
  	if( isset($_COOKIE['currency_conversion']) && strpos($_COOKIE['currency_conversion'],'-') ) {
  		list(,$to) = explode('-',$_COOKIE['currency_conversion'],2);
  	}
  	foreach($currencies as $curr){
  		$selected = ($to==$curr) ? 'selected' : '';
  		if(isset($all_currencies[$curr])){
  			$return .= '<option value="'.$curr.'" '.$selected.'>'.$all_currencies[$curr].'</option>';
  		}
  	}
	$return.= '</select>';

	$ajaxurl = admin_url( 'admin-ajax.php' );
	ob_start();
	?>
	<script>
	jQuery(document).ready(function(){
		jQuery('select.currency_selector').change(function(){

			var to = jQuery(this).val();
			var from = '<?php echo $atts['from']; ?>';
			document.cookie = "currency_conversion="+from+"-"+to+" ; path=/";
      data = {
        'action': 'exchange_rate',
        'from'  : from,
        'to'    : to
      };

      jQuery.ajax({
        context: this,
        type: "POST",
        url: '<?php echo $ajaxurl; ?>',
        dataType: "text",
        data: data,
        success: function(rate) {
          console.log("conversion "+ rate);
          jQuery('[data-price]').each(function(){
            var price = jQuery(this).data('price');
            console.log("conver "+price+" from "+from+" into "+to );
            newprice = Math.round(price * rate).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            console.log(newprice);
            jQuery(this).text(newprice + ' ' + to.toUpperCase() );
          });
        }
      });

		})
	});
	</script>
	<?php
	$return .= ob_get_contents();
	ob_end_clean();
	return $return;
}

add_filter('printed_price_value','convert_printed_price_value',10,3);
function convert_printed_price_value($return,$price,$args){
	if(isset($_COOKIE['currency_conversion']) && strpos($_COOKIE['currency_conversion'],'-')){
		list($from,$to) = explode('-',$_COOKIE['currency_conversion'],2);
		if( $from != $to ) {
			$return = ro_convert_currency( $price, $from, $to);
		}
	}
	return $return;
}

//map div
function horizontal_search_map_func(){
  $map = '<div id="ajax-map" style="width: 100%; height: 550px;"></div>';
  return $map;
}


add_action('wp_ajax_import_data_ajax', 'import_data_ajax_func');
add_action('wp_ajax_nopriv_import_data_ajax', 'import_data_ajax_func');
function import_data_ajax_func(){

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

  $lng = [];
  $result_types = [];
  $result_features = [];
  foreach($languages as $lang){
    $languag = $lang['locale'];
    if( isset($lang['default_locale']) && !empty($lang['default_locale']) ){
      // $lang['locale'] = $lang['default_locale'];
      $languag = $lang['default_locale'];
    }
    if( $languag == 'en_GB' || $languag == 'en_US' ){
      $languag = 'en_GB';
    }
    $lng[] = $languag;

    //get property types..
    $fetchType  = Connection::get_global_types( $languag );
    $response_types = Connection::executeCurlRequest($fetchType);
    $result_types[ $languag ] = json_decode($response_types, true);

    //get features..
    $fetchFeature  = Connection::get_global_feature( $languag );
    $response_features = Connection::executeCurlRequest($fetchFeature);
    $result_features[ $languag ] = json_decode($response_features, true);
  }
  $lng = implode(",", $lng);

  //get locations..
  $fetchLocation = Connection::get_location();
  $response_locations = Connection::executeCurlRequest($fetchLocation);
  $result_locations = json_decode($response_locations, true);
  $result_locations = addslashes(serialize($result_locations));
  update_option('result_locations', $result_locations);

  //get labels..
  $fetchLabels = Connection::get_global_labels( $lng );
  $response_labels = Connection::executeCurlRequest($fetchLabels);
  $result_labels = json_decode($response_labels, true);
  $result_labels = addslashes(serialize($result_labels));
  update_option('result_labels', $result_labels);

  //get property types.. 
  $result_types = addslashes(serialize($result_types));
  update_option('result_types', $result_types);

  //get features.. 
  $result_features = addslashes(serialize($result_features));
  update_option('result_features', $result_features);

  echo '<p style="color:green;">Data imported successfully.. </p>';
  die;

}



// do this action every daily after 24 hours..
function get_fetch_data_from_api() {
    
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
  
  $lng = [];
  $result_types = [];
  $result_features = [];
  foreach($languages as $lang){
    if( isset($lang['default_locale']) && !empty($lang['default_locale']) ){
      $lang['locale'] = $lang['default_locale'];
    }
    if( $lang['locale'] == 'en_GB' ){
      $lang['locale'] == 'en_US';
    }
    $lng[] = $lang['locale'];

    //get property types..
    $fetchType  = Connection::get_global_types( $lang['locale'] );
    $response_types = Connection::executeCurlRequest($fetchType);
    $result_types[ $lang['locale'] ] = json_decode($response_types, true);

    //get features..
    $fetchFeature  = Connection::get_global_feature( $lang['locale'] );
    $response_features = Connection::executeCurlRequest($fetchFeature);
    $result_features[ $lang['locale'] ] = json_decode($response_features, true);
  }
  $lng = implode(",", $lng);

  //get locations..
  $fetchLocation = Connection::get_location();
  $response_locations = Connection::executeCurlRequest($fetchLocation);
  $result_locations = json_decode($response_locations, true);
  $result_locations = addslashes(serialize($result_locations));
  update_option('result_locations', $result_locations);

  //get labels..
  $fetchLabels = Connection::get_global_labels( $lng );
  $response_labels = Connection::executeCurlRequest($fetchLabels);
  $result_labels = json_decode($response_labels, true);
  $result_labels = addslashes(serialize($result_labels));
  update_option('result_labels', $result_labels);

  //get property types.. 
  $result_types = addslashes(serialize($result_types));
  update_option('result_types', $result_types);

  //get features.. 
  $result_features = addslashes(serialize($result_features));
  update_option('result_features', $result_features);

}

// Schedule the cron job when the plugin is activated.
function custom_schedule_daily_fetch_from_api() {
    if ( ! wp_next_scheduled( 'get_fetch_data_from_api_event' ) ) {
        // Schedule the cron event to run daily.
        wp_schedule_event( time(), 'daily', 'get_fetch_data_from_api_event' );
    }
}
add_action( 'wp', 'custom_schedule_daily_fetch_from_api' );

// Hook our custom function to the cron event.
add_action( 'get_fetch_data_from_api_event', 'get_fetch_data_from_api' );


// Unschedule the cron event when the plugin is deactivated.
function custom_unschedule_daily_api_event() {
    $timestamp = wp_next_scheduled( 'get_fetch_data_from_api_event' );
    wp_unschedule_event( $timestamp, 'get_fetch_data_from_api_event' );
}
register_deactivation_hook( __FILE__, 'custom_unschedule_daily_api_event' );


add_shortcode('search_location_shortcode', 'search_location_shortcode_func');
function search_location_shortcode_func( $atts ){

  $label = ( isset($atts['label']) && !empty($atts['label']) ) ? $atts['label'] : "Search Location";
  $selected_location = ( isset($atts['selected_location']) && !empty($atts['selected_location']) ) ? $atts['selected_location'] : "";

  $searched_loc_name = '';
  $searched_loc_id = ( isset($_GET['location']) && !empty($_GET['location']) ) ? implode(",", $_GET['location']) : $selected_location;
  if( !empty($searched_loc_id) ){
      $searched_loc = get_specific_location($searched_loc_id);
      $searched_loc_name = ( isset($searched_loc[0]['name']) && !empty($searched_loc[0]['name']) ) ? $searched_loc[0]['name'] : "";
  }

  return '<div class="dh-search-field-main">
        <div class="dh-search-field">
            <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg" class="text-ocean-100 pointer-events-none absolute left-3 top-1/2 m-auto -translate-y-1/2 transform"><path d="M3.2267 13.1308C4.01016 14.9742 5.49385 16.431 7.35137 17.1805C9.20889 17.9301 11.2881 17.911 13.1316 17.1276C14.975 16.3441 16.4318 14.8604 17.1813 13.0029C17.9309 11.1454 17.9118 9.06617 17.1284 7.2227C16.3449 5.37922 14.8612 3.92248 13.0037 3.17294C11.1462 2.42339 9.06697 2.44244 7.2235 3.2259C5.38003 4.00936 3.92328 5.49305 3.17374 7.35057C2.42419 9.20809 2.44325 11.2873 3.2267 13.1308V13.1308Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><path d="M15.5175 15.5166L21.375 21.3749" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg>
            <input type="text" class="search_location_field" placeholder="'.$label.'" value="'.$searched_loc_name.'">
            <input type="hidden" class="search_location_field_hidden" name="location[]" value="'.$searched_loc_id.'">
            <input type="hidden" class="search_location_field_hidden" name="search_location_1" value="'.$searched_loc_id.'">
        </div>
        <div class="searched_locations_div"></div>
    </div>';

}

//search for location with term.. 
add_action('wp_ajax_search_location_term', 'search_location_term_func');
add_action('wp_ajax_nopriv_search_location_term', 'search_location_term_func');
function search_location_term_func(){

  $c = "";
  $locations = [];

  $locale = get_locale();
  if( get_locale() == 'en_US' ){
    $locale = 'en_GB';
  }
  if( isset($_GET['lang']) && $_GET['lang'] == 'all' ){
    $_GET['lang'] = 'en';
  }
  if( is_admin() && function_exists('pll_current_language') && isset($_GET['lang']) && $_GET['lang'] != 'en' ){
    $locale = pll_current_language('locale');
  }
  if( isset($_GET['lang']) && $_GET['lang'] == 'en' && $locale != 'en_GB' ){
    $locale = 'en_US';
  }

  $clabels[$locale] = get_option('clabel')[$locale];

  $cus_labels  = array(
    'Area' => ( isset( $clabels[$locale]['area'] ) && !empty( $clabels[$locale]['area'] ) ) ? $clabels[$locale]['area'] : 'Area',
    'Municipality' => ( isset( $clabels[$locale]['municipality'] ) && !empty( $clabels[$locale]['municipality'] ) ) ? $clabels[$locale]['municipality'] : 'Municipality',
    'City' => ( isset( $clabels[$locale]['city'] ) && !empty( $clabels[$locale]['city'] ) ) ? $clabels[$locale]['city'] : 'City',
    'Province' => ( isset( $clabels[$locale]['province'] ) && !empty( $clabels[$locale]['province'] ) ) ? $clabels[$locale]['province'] : 'Province',
  );

  $term = ( isset($_POST['term']) && !empty($_POST['term']) ) ? sanitize_text_field($_POST['term']) : "";
  $location_clickable = ( isset($_POST['location_clickable']) && !empty($_POST['location_clickable']) ) ? $_POST['location_clickable'] : "no";
  $property_search_url = ( !empty(getlabels('result_page_url')) ) ? getlabels('result_page_url') : "/property-search/";

  if( $term ){

    // Normalize term to ignore accents
    $term = remove_accents($term);
    $term = urlencode($term);

    // $locations[] = $term;

    //search locally.. 
    /*$result = get_option('result_locations');
    if( !empty(trim($result)) ){
      $result = unserialize( stripslashes($result) );
    }*/

    // $all_loc = getlocations();
    $all_areas = getlocations( 'area' );
    $all_municpalities = getlocations( 'municipality' );
    $all_cities = getlocations( 'city' );
    $all_provinces = getlocations( 'province' );

    $all_loc = array_merge($all_areas, $all_municpalities, $all_cities, $all_provinces);

    $unique_locations = [];
    $municipality_names = [];

    // if (!empty($term) && !empty($result['data'])) {
    if ( !empty($term) && $all_loc ) {
      // foreach( $result['data'] as $location_data ){
      foreach( $all_loc as $location_data ){

        $location_name = remove_accents($location_data['name']);
        
        if( stripos($location_name, urldecode($term)) !== false ) { //

          // echo '<pre>';
          // echo $location_data['name'] .' = '. $location_data['type'];
          // echo '</pre>';

          /*$click = 'javascript:;';
          $onclick = 'onclick="jQuery(\'.search_location_field\').val(\''.$location_data['name'].'\');jQuery(\'.search_location_field_hidden\').val(\''.$location_data['id'].'\');jQuery(\'.search_location_ul\').remove();"';
          if( $location_clickable == 'yes' ){
            $click = $property_search_url."?location[]=".$location_data['id']."&search_location_1=".$location_data['id'];
            $onclick = '';
          }*/

          // Prioritize municipality over city for the same location name
          if (isset($unique_locations[$location_name]) && $location_data['type'] === 'municipality' && $unique_locations[$location_name]['type'] !== 'municipality') {
            // if ($location_data['type'] === 'municipality' && $unique_locations[$location_name]['type'] !== 'municipality') {
              $unique_locations[$location_name] = $location_data; // Replace with municipality type
            // }
          } else {
            $unique_locations[$location_name] = $location_data;
          }

          //$locations[] = "<li><a href='".$click."' ".$onclick."><span class='name'>".$location_data['name']."</span> <span class='type'>".ucfirst($location_data['type'])."</span></a></li>";

          // $unique_locations[$location_name] = $location_data;

          // Check if the location name already exists in unique_locations
          // if( isset($unique_locations[$location_name]) ) {
          //     // If current location is a municipality, replace the existing city
          //     $unique_locations[$location_name] = $location_data;
          // } else {
          //     $unique_locations[$location_name] = $location_data;
          // }

          // // Fetch and store all cities under the current location (likely a municipality)
          if( $unique_locations[$location_name]['type'] === 'municipality' ){
            $all_cities = getlocations('city', $unique_locations[$location_name]['id']);
            if (count($all_cities) > 0) {
                foreach ($all_cities as $cty) {
                    $city_name = remove_accents($cty['name']);
                    
                    // Add city only if it doesn't have the same name as an existing municipality
                    if (!isset($unique_locations[$city_name]) || $unique_locations[$city_name]['type'] !== 'municipality') {
                        $unique_locations[$city_name] = $cty;
                    }
                }
            }
          }
          
          
        } //

      }

      $loc['area'] = [];
      $loc['municipality'] = [];
      $loc['city'] = [];
      $loc['province'] = [];

      foreach( $unique_locations as $location_data ) {
        if( strtolower($location_data['type']) == 'area' ){
          $loc['area'][ $location_data['name'] ] = $location_data;
        }
      }
      ksort($loc['area']);

      foreach( $unique_locations as $location_data ) {
        if( strtolower($location_data['type']) == 'municipality' ){
          $loc['municipality'][ $location_data['name'] ] = $location_data;
        }
      }
      ksort($loc['municipality']);
      
      foreach( $unique_locations as $location_data ) {
        if( strtolower($location_data['type']) == 'city' ){
          $loc['city'][ $location_data['name'] ] = $location_data;
        }
      }
      ksort($loc['city']);
      
      foreach( $unique_locations as $location_data ) {
        if( strtolower($location_data['type']) == 'province' ){
          $loc['province'][ $location_data['name'] ] = $location_data;
        }
      }
      ksort($loc['province']);

      $sorted_locations = array_merge($loc['area'], $loc['municipality'], $loc['city'], $loc['province']);

      // foreach ($unique_locations as $location_data) {
      foreach ($sorted_locations as $location_data) {
        $click = 'href="javascript:void(0);"';
        $onclick = 'onclick="jQuery(\'.search_location_field\').val(\''.$location_data['name'].'\');jQuery(\'.search_location_field_hidden\').val(\''.$location_data['id'].'\');jQuery(\'form#details\').trigger(\'change\');jQuery(\'.search_location_ul\').remove();"';
        if( $location_clickable == 'yes' ){
          $click = "href='".$property_search_url."?location[]=".$location_data['id']."&search_location_1=".$location_data['id']."'";
          $onclick = '';
        }

        $typ_label = '';
        if( strtolower($location_data['type']) == 'area' ) {
          $typ_label = "<span class='type'>".$cus_labels['Area']."</span>";
        }
        if( strtolower($location_data['type']) == 'municipality' ){
          $typ_label = "<span class='type'>".$cus_labels['Municipality']."</span>";
        }
        if( strtolower($location_data['type']) == 'province' ){
          $typ_label = "<span class='type'>".$cus_labels['Province']."</span>";
        }
        /*if( strtolower($location_data['type']) == 'city' ){
          $typ_label = "<span class='type'>".$cus_labels['City']."</span>";
        }*/

        $locations[] = "<li><a ".$click." ".$onclick."><span class='name'>".$location_data['name']."</span> ".$typ_label."</a></li>";
      }
    }

    /*//search through API.. 
    $fetchlocations =  Connection::get_search_location( $term );
    $response_locations = Connection::executeCurlRequest($fetchlocations);
    $data = json_decode($response_locations, true);
    foreach( $data as $i => $inner_data ) {
      foreach( $inner_data[$i] as $location_data ){

        $click = 'javascript:;';
        $onclick = 'onclick="jQuery(\'.search_location_field\').val(\''.$location_data['name'].'\');jQuery(\'.search_location_field_hidden\').val(\''.$location_data['id'].'\');jQuery(\'.search_location_ul\').remove();"';
        if( $location_clickable == 'yes' ){
          $click = $property_search_url."?location[]=".$location_data['id']."&search_location_1=".$location_data['id'];
          $onclick = '';
        }

        $locations[] = "<li><a href='".$click."' ".$onclick."><span class='name'>".$location_data['name']."</span> <span class='type'>".ucfirst($location_data['type'])."</span></a></li>";

      }
    }*/

    $c = "<ul class='search_location_ul'>".implode(" ", $locations)."</ul>";

  }

  echo $c;

  die;

}



// [relevant_locations]
add_shortcode('relevant_locations', 'relevant_locations_func');
function relevant_locations_func( $atts ){

  $c = '';
  $locations = [];

  $location_id = ( isset($atts['id']) && !empty($atts['id']) ) ? $atts['id'] : ( ( isset($_GET['location']) ) ? implode(",",$_GET['location']) : "" );
  $property_search_url = ( !empty(getlabels('result_page_url')) ) ? getlabels('result_page_url') : "/property-search/";

  if( !empty($location_id) ){

    $relevant_locations = Connection::get_relevant_locations( $location_id );
    $response_locations_exec = Connection::executeCurlRequest($relevant_locations);
    if( isset($response_locations_exec) ){
      $results = ( !empty($response_locations_exec) ) ? json_decode($response_locations_exec, true) : "";
      if( $results ){
        $data = ( is_array($results['data']) && count($results['data']) > 0 ) ? $results['data'] : [];
        foreach( $data as $inner_data ) {
          foreach( $inner_data as $location_data ){
            $click = $property_search_url."?location[]=".$location_data['id']."&search_location_1=".$location_data['id'];
            $locations[] = "<li><a href='".$click."'>".$location_data['name']."</a></li>";
          }
        }
      }
    }

    $c .= "<div class='relevant_locations_maindiv'>
      <h3 class='relevant_location_heading'>Relevant Locations</h3>
      <ul class='relevant_location_list'>".implode(" ", $locations)."</ul>
    </div>";
    
  }

  return $c;

}
?>