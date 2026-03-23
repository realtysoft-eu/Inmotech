<?php
require_once(INMO__PLUGIN_DIR.'Connection.php');
class InmoLinkMapRes {

    public function inmolink_property_map_res($param){
        global $wpdb;
        $token = Connection::get_token();
        $base_url = Connection::get_base_url();
        $url= $base_url.'v1/property?';
        $get_googleAPI_option = get_option('inmolink_option_name');
        $get_google_api_key = $get_googleAPI_option['google_api_key'];
        
        $lang = explode("_", get_locale())[0];
        
        $url_site[] = ( !empty(getlabels('property_listing_detail_page_url')) ) ? getlabels('property_listing_detail_page_url') : array();

        $page_url = ( !empty(getlabels('result_page_url')) ) ? getlabels('result_page_url') : "/property-search/";
        $PageUrl= array('page_url'=>$page_url);
        $area_name = ( !empty(getlabels('location')) ) ? getlabels('location') : "Location";
        $bed = ( !empty(getlabels('bed')) ) ? getlabels('bed') : "Bedrooms";
        $bath = ( !empty(getlabels('bath')) ) ? getlabels('bath') : "Bathrooms";
        $status = ( !empty(getlabels('status')) ) ? getlabels('status') : "Status";
        $price_name = ( !empty(getlabels('price')) ) ? getlabels('price') : "Price";

        $sale = ( !empty(getlabels('property_property_sale')) ) ? getlabels('property_property_sale') : "Properties for sale";
        $rent = ( !empty(getlabels('property_property_rent')) ) ? getlabels('property_property_rent') : "Properties for rent";
        $homes = ( !empty(getlabels('property_holiday_homes')) ) ? getlabels('property_holiday_homes') : "Holiday homes";
        $nopropsale = ( !empty(getlabels('property_no_property_sale')) ) ? getlabels('property_no_property_sale') : "Properties for sale";
        $noproprent = ( !empty(getlabels('property_no_property_rent')) ) ? getlabels('property_no_property_rent') : "Properties for rent";
        $nopropholidayhomes = ( !empty(getlabels('property_no_property_holiday_homes')) ) ? getlabels('property_no_property_holiday_homes') : "Holiday homes";
        $PageText= array('sale'=>$sale, 'rent'=>$rent,'homes'=>$homes,'nopropsale'=>$nopropsale,'noproprent'=>$noproprent,'nopropholidayhomes'=>$nopropholidayhomes );

        $defaults = array(
            'target' => '',
            'class'  => 'slider_href',
            'rel'    => '',
            'href'   =>$slug,
            'pretty' => '',
        );
        $atts = wp_parse_args( $atts, $defaults );
        $target = $atts['target'];
        $class = $atts['class'];
        $rel = $atts['rel'];
        $href = get_site_url().'/'.$atts['href'] . '/';
        ?>
        <style>
        #map-canvas {
            width: 100%;
            height: 0px;
            margin: 0px;
            padding: 0px;
            padding-bottom:60%;
        }
        .body{
            width: 100%;
            height: 100%;
        }
        #panel {
            position: absolute;
            /*top: 5px;*/
            margin-left: 100px;
            /*left: 50%;*/
            /*margin-left: -180px;*/
            z-index: 5;
            /*background-color: #fff;*/
            padding: 5px;
            /*border: 1px solid #999;*/
        }
        #map_wrapper {
            /*height: 400px;*/
        }
        #map_canvas {
            width: 100%;
            height: 100%;
        }
        .hidden_btn{
            display:none;
        }
        .gm-style img{
            max-width:none !important;
        }
        </style>
        <script src="https://maps.googleapis.com/maps/api/js?key=<?php echo $get_google_api_key; ?>" defer></script>       
        <script type="text/javascript">
        var image = "<?php echo plugins_url( '/images/marker.png', __FILE__ )?>";
        var centerCords = { lat: 36.726181944876686, lng: -4.4224900096202795 };
        // marker start
        var markers = [
            <?php
            $inmolink_options = get_option('inmolink_option_name');
            $default_ref_param = ( isset($inmolink_options['default_ref_param']) ) ? $inmolink_options['default_ref_param'] : "ref_no";

            $parentLocation = $_GET['location'];
            $search_location = $_GET['search_location_1'];
            $loc_count = count($childLocation);
            $all_location =array();
            if(isset($_GET['search_location_1'])) {
                if($search_location == 0) {
                    $loc_array = getlocations();
                    foreach( $loc_array as $parent_term ) {
                        $all_location[] = $parent_term['id'];
                        $sub_location = $all_location;
                    }
                }
                else {
                    $sub_location = $_GET['location'];
                }
            }
            elseif($param){
                $sub_location = array($param);
            }
            $res_url = array();
            foreach ($sub_location as $location) {
                $id = $location;
                $res_url[] = $default_ref_param."=&location%5B%5D=$id&search_location_1=$id&search_location_2%5B%5D=$id&list_price_min=&bedrooms_min=&bathrooms_min=&listing_type=";
            }

            // array of URL 
            foreach($res_url as $resurl){
                parse_str($resurl, $_GET);
                $results = new InmoLinkResults();
                $args = $results->parseGetParams();
                $args = array_filter($args);
                $results->fetch_properties($args);
                // $array[]=$results->count;
                $array[]=$results->results;

                $stats = array(
                    'sale' => $array[0],
                    'rent_lt' =>$array[1],
                    'rent_st' => $array[2],
                    'holiday' => $array[3]
                );
            }

            // fetching properties 
            foreach ($stats as $key => $listing) {
                for ($i=0; $i < count($listing); $i++) {
                    if($listing[$i]->longitude != 0){
                        $lati= $listing[$i]->longitude;
                        $ref_no=$listing[$i]->{$default_ref_param};
                        $zipcode = $listing[$i]->zipcode;
                        $type_id = sanitize_title($listing[$i]->type_id->name);
                        $location_id = $listing[$i]->location_id->name;
                        $href = get_site_url().'/'.$url_site[0] . '/'.$ref_no.'_'.sanitize_title($type_id . ' ' . $location_id).'/'; 
                        $name = $listing[$i]->name;
                        $long = $listing[$i]->longitude;
                        $lat = $listing[$i]->latitude;
                        $id = $listing[$i]->id;
                        $image = $listing[$i]->images[0]->src;
                        $price = $listing[$i]->list_price;
                        $bedrooms = $listing[$i]->bedrooms;
                        $bathrooms = $listing[$i]->bathrooms;
                        $listing_type = $listing[$i]->listing_type;
                        $maindesc = $listing[$i]->desc;
                        $build_size = $listing[$i]->build_size;
                        $area = $listing[$i]->area_id->name;
                        $desc = str_replace("."," ",$maindesc);
                        $description = substr($desc, 0,75);
                        $street=$listing[$i]->area_id->name;
                        $state=$listing[$i]->agent_id->state;
                        $city=$listing[$i]->agent_id->city;
                        $address = $street.','.$location_id.','.$zipcode.','.$city.','.$state;
                        
                        ?> { 
                            "name":"<?php echo $name; ?>",
                            "count":<?php echo $i; ?>,
                            "lat":"<?php echo $lat; ?>",
                            "long":" <?php echo $long; ?>",
                            "zipcode":"<?php echo $zipcode; ?>",
                            <!--"image":"<?php //echo $image; ?>",-->
                            "image":"<?php echo $image; ?>",
                            "price":"<?php echo $price; ?>",
                            "bedrooms":"<?php echo $bedrooms; ?>",
                            "bathrooms":"<?php echo $bathrooms; ?>",
                            "listing_type":"<?php echo $listing_type; ?>",
                            "desc":"<?php echo $description; ?>",
                            "area":"<?php echo $area; ?>",
                            "build_size":"<?php echo $build_size; ?>",
                            "href":"<?php echo $href;?>"
                        }, <?php
                    }
                }
            } 
            ?>
        ];
        </script>
        <script type="text/javascript">
        window.onload = function () {
            LoadMap();
        }
        function LoadMap() {
            var mapOptions = {
                center: centerCords,
                zoom: 10,
                disableDefaultUI: true,
    			mapTypeControlOptions: {
                    mapTypeIds: ["roadmap", "satellite", "hybrid", "terrain", "styled_map"],
                },
            };
            const styledMapType = new google.maps.StyledMapType(
                [
                    {
                        "featureType": "landscape.natural",
                        "elementType": "geometry.fill",
                        "stylers": [
                            { "visibility": "on" },
                            { "color": "#E0EFEF" }
                        ]
                    },
                    {
                        "featureType": "poi",
                        "elementType": "geometry.fill",
                        "stylers": [
                            { "visibility": "on" },
                            { "hue": "#1900FF" },
                            { "color": "#C0E8E8" }
                        ]
                    },
                    {
                        "featureType": "road",
                        "elementType": "geometry",
                        "stylers": [
                            { "lightness": 100 },
                            { "visibility": "simplified" }
                        ]
                    },
                    {
                        "featureType": "road",
                        "elementType": "labels",
                        "stylers": [
                            { "visibility": "off" }
                        ]
                    },
                    {
                        "featureType": "transit.line",
                        "elementType": "geometry",
                        "stylers": [
                            { "visibility": "on" },
                            { "lightness": 700 }
                        ]
                    },
                    {
                        "featureType": "water",
                        "elementType": "all",
                        "stylers": [
                            { "color": "#7DCDCD" }
                        ]
                    }
                ], { name: "Styled Map" }
            );

            var map = new google.maps.Map(document.getElementById("dvMap"), mapOptions);
            //Create and open InfoWindow.
            var infoWindow = new google.maps.InfoWindow();

            for (var i = 0; i < markers.length; i++) {
                var data = markers[i];
                var myLatlng = new google.maps.LatLng(data['lat'], data['long']);
                var marker = new google.maps.Marker({
                    position: myLatlng,
                    map: map,
                    title: data['name'],
                    icon:image,
                    animation:google.maps.Animation.DROP
                });
     
                //Attach click event to the marker.
                (function (marker, data) {
                    google.maps.event.addListener(marker, "click", function (e) {
                        //Wrap the content inside an HTML DIV in order to set height and width of InfoWindow.
                        infoWindow.setContent('<div id="content">' +
                            '<div id="siteNotice">' +
            				 '<h1 id="firstHeading" class="firstHeading defmargin">'+data['name']+'</h1>' +
            				 '<h1 id="firstHeading" class="firstHeading defmargin"><?php echo $address;?></h1>' +
            				 '<div id="map-img" class="defmargin">'+
            				    '<img src="'+data['image']+'">'+
            				 '</div>'+
            				 '<div id="bodyContent" class="defmargin">' +
                             '<div class="defmargin">'+data['desc']+'</div>'+
                             '<div class="defmargin">' +data['listing_type']+':'+data['price']+'</div>'+
                             "<a class='defmargin' target='_blank' href="+data['href']+">View Property</a>"+
                            '</div>' +
                        "</div>");
                        infoWindow.open(map, marker);
                    });
                })(marker, data);

                google.maps.event.addListener(marker,'click',function() {
                    map.setZoom(12);
                    map.setCenter(marker.getPosition());
                });

                google.maps.event.addListener(infoWindow,'closeclick',function() {
                    map.setZoom(10);
                    map.setCenter(marker.getPosition());
                });
            }

            map.mapTypes.set("styled_map", styledMapType);
            map.setMapTypeId("styled_map");
        }
        </script>
        <?php
        $map_search ='<div class="map_div">
            <div id="dvMap" style="width: 100%; height: 550px"></div>
        </div>';

        return $map_search;
 
    }
    
}
?>