<?php
require_once(INMO__PLUGIN_DIR.'Connection.php');
require_once(INMO__PLUGIN_DIR.'inmo-result.php');

class InmoLinkMapReshome {

    public function inmolink_property_map_res_home(){
        ?>
    	<style>
        .firstHeading {
            font-size: 16px;
            margin-bottom: 10px;
        }
        #map-img {
            float: left;
            width: 50%;
        }
        #bodyContent {
            width: 50%;
            float: left;
            padding-left: 10px;
        }
        #bodyContent a {
            display: inline-block;
            background: #EFEFEF;
            padding: 10px;
            text-transform: uppercase;
            margin-top: 5px;
            font-size: 13px;
            font-weight: 400;
            border: 1px solid #ccc;
        }
        </style>
        <?php
    }

}