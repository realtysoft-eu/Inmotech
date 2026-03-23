<?php
function my_text() {
    return 'nested shortcode';
}
 
function my_link($atts, $content = null) {
    extract(shortcode_atts(array(
        "href" => 'http://'
    ), $atts));
    return '<a href="'.$href.'">'.do_shortcode($content).'</a>';
}
?>