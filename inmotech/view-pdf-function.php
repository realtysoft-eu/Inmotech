<?php
add_filter('theme_page_templates', 'inmotech_page_templates_func');
add_filter('template_include', 'pt_change_page_template', 99);

/**
 * Add page templates.
 *
 * @param  array  $templates  The list of page templates
 *
 * @return array  $templates  The modified list of page templates
 */
function inmotech_page_templates_func($templates){

    $templates[plugin_dir_path( __FILE__ ) . 'view-pdf-page.php'] = __( 'View PDF (Inmotech)', 'text-domain' );

    return $templates;

}

/**
 * Change the page template to the selected template on the dropdown
 * 
 * @param $template
 *
 * @return mixed
 */
function pt_change_page_template($template){

    if( is_page('view-pdf') ) {
        $meta = get_post_meta(get_the_ID());

        if (!empty($meta['_wp_page_template'][0]) && $meta['_wp_page_template'][0] != $template) {
            $template = $meta['_wp_page_template'][0];
        }
    }

    return $template;

}