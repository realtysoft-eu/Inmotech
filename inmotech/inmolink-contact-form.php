<?php
class InmoLinkContact {

    public function contactform_shortcode($atts = array(), $content = NULL) {

        $defaults = array( 'class' );
        $atts = shortcode_atts($defaults, $atts);

        $inmolink_options = get_option('inmolink_option_name');
        $default_ref_param = ( isset($inmolink_options['default_ref_param']) ) ? $inmolink_options['default_ref_param'] : "ref_no";

        $refs = get_query_var($default_ref_param);

        if (empty($refs) && isset($_COOKIE['shortlist'])) {
            $refs = $_COOKIE['shortlist'];
        }

        return '<div id="contactform"></div>
        <form id="property_contact" method="post" class="'.$atts['class'].'">
            <input type="hidden" name="'.$default_ref_param.'" id="'.$default_ref_param.'" value="'.$refs.'">
            '.do_shortcode('[inmolink_property_contact_field field="name" label="name"]
            [inmolink_property_contact_field field="phone" label="phone"]
            [inmolink_property_contact_field field="email" label="email"]
			[inmolink_property_contact_field field="type" label="type" ]
            [inmolink_property_contact_field field="comment" label="comment"]
            [inmolink_property_contact_field field="submit" label="submit"]').'
        </form>';

    }

    function contactform_field($atts = array()) {

        $defaults = array(
            'field' => '',
            'label' => ''
        );

        $atts = shortcode_atts($defaults, $atts);

        $dispalydata = '';
        if($atts['field'] == 'name'){
            $dispalydata .='<input type="text" id="name" name="name" placeholder="'.$atts['label'].'">';
        }

        if($atts['field'] == 'email'){
            $dispalydata .='<input type="email" id="email" name="email" placeholder="'.$atts['label'].'">';
        }

        if($atts['field'] == 'phone'){
            $dispalydata .='<input type="text" id="phone" name="phone" placeholder="'.$atts['label'].'">';
        }

        if($atts['field'] == 'type'){
            $dispalydata .='<select id="type" name="type">
                <option value="details">Details</option>
                <option value="call">Call</option>
            </select>';
        } else {
            $dispalydata .='<input type="hidden" id="type" name="type" value="details">';
        }

        if($atts['field'] == 'comment'){
            $dispalydata .='<textarea id="comment" name="comment" placeholder="'.$atts['label'].'" style="height:200px"></textarea>';
        }

        if($atts['field'] == 'submit'){
            $dispalydata .='<input type="submit" value="'.$atts['label'].'">';
        }

        return $dispalydata;

    }
    
}