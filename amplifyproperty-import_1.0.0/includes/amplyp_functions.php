<?php
/* cURL */
function amplyp_xml($url) {
		$amplyp_ch = curl_init($url);
		curl_setopt($amplyp_ch, CURLOPT_HEADER, 0);
		curl_setopt($amplyp_ch, CURLOPT_TIMEOUT, 30);
		curl_setopt($amplyp_ch, CURLOPT_RETURNTRANSFER,1);
		$feed = curl_exec($amplyp_ch);
		curl_close($amplyp_ch);	
		$amplyp_xml = simplexml_load_string($feed) or die("Error: cannot create object");
        return $amplyp_xml;
}

function amplyp_new_attachment($att_id){
	// the post this was sideloaded into is the attachments parent!
	$p = get_post($att_id);
	update_post_meta($p->post_parent,'_thumbnail_id',$att_id);
}

/*========================== update property-type HOOK========= /
/**
 * Update property_type inside Elementor widget houzez_elementor_property-card-v3
 *
 * @param int    $post_id Post ID.
 * @param array  $new_property_types Array of new property types.
 * @return bool
 */
/**
 * Create or update Elementor _elementor_data with property_type.
 *
 * @param int   $post_id           Post ID.
 * @param array $new_property_types Array of property types.
 * @return bool
 */
function wp_add_or_update_elementor_property_type($post_id, $new_property_types = array()) {
    $elementor_data = get_post_meta($post_id, '_elementor_data', true);

    if (empty($elementor_data)) {
        // --- Case 1: No Elementor data yet, create a fresh structure ---
        $data = [
            [
                "id" => uniqid(),
                "elType" => "section",
                "settings" => [],
                "elements" => [
                    [
                        "id" => uniqid(),
                        "elType" => "column",
                        "settings" => [
                            "_column_size" => 100
                        ],
                        "elements" => [
                            [
                                "id" => uniqid(),
                                "elType" => "widget",
                                "widgetType" => "houzez_elementor_property-card-v3",
                                "settings" => [
                                    "property_type" => $new_property_types
                                ],
                                "elements" => []
                            ]
                        ]
                    ]
                ]
            ]
        ];
    } else {
        // --- Case 2: Elementor data exists, decode and update ---
        $data = json_decode($elementor_data, true);

        if (!is_array($data)) {
            return false;
        }

        $updated = false;

        $update_property_type = function (&$elements) use (&$update_property_type, $new_property_types, &$updated) {
            foreach ($elements as &$element) {
                if (isset($element['elType']) && $element['elType'] === 'widget') {
                    if (isset($element['widgetType']) && $element['widgetType'] === 'houzez_elementor_property-card-v3') {
                        $element['settings']['property_type'] = $new_property_types;
                        $updated = true;
                    }
                }
                if (!empty($element['elements'])) {
                    $update_property_type($element['elements']);
                }
            }
        };

        $update_property_type($data);

        // If no widget found, optionally insert one
        if (!$updated) {
            $data[] = [
                "id" => uniqid(),
                "elType" => "section",
                "settings" => [],
                "elements" => [
                    [
                        "id" => uniqid(),
                        "elType" => "column",
                        "settings" => [
                            "_column_size" => 100
                        ],
                        "elements" => [
                            [
                                "id" => uniqid(),
                                "elType" => "widget",
                                "widgetType" => "houzez_elementor_property-card-v3",
                                "settings" => [
                                    "property_type" => $new_property_types
                                ],
                                "elements" => []
                            ]
                        ]
                    ]
                ]
            ];
        }
    }

    // Save back
    $new_data = wp_slash(json_encode($data));
    return update_post_meta($post_id, '_elementor_data', $new_data);
}

/*===========================Add Property Post Type===========================*/
function amplyp_add_articles_to_db() {

    $amplyp_token   = get_option('amplyp_token');		
    $amplyp_basepath = get_option('amplyp_basepath');	
    $amplyp_nr      = get_option('amplyp_nr');

	if($_POST['amplyp_nr_manual']){
		$amplyp_nr=esc_html($_POST['amplyp_nr_manual']);
	}

    if (!$amplyp_token || !$amplyp_basepath) {
        return 'Note: API Authentication missing or incorrect settings.';
    }

    $token   = $amplyp_token;
    $baseUrl = $amplyp_basepath;

    // ---- 1. Fetch Properties ----
	
	$propertyUrl = $baseUrl . "/Property?\$top=" . intval($amplyp_nr) .
    "&\$select=" . rawurlencode("ListingKey,AccessToProperty,BuildingAreaTotal,ListOfficeName,ListPrice,City,UnparsedAddress,Country,BuildingAreaUnits,BuildingAreaTotal,PostalCode,PropertyType,VirtualTourURLUnbranded,BedroomsTotal,BathroomsTotalInteger,GarageYN") .
    "&\$orderby=" . rawurlencode("ModificationTimestamp desc") .
    "&\$filter=ListOfficeName eq 'RE/MAX COMMUNITY REALTY INC.'";


    $propertyRes = wp_remote_get($propertyUrl, array(
        'headers' => array('Authorization' => 'Bearer ' . $token),
        'timeout' => 20,
    ));

    if (is_wp_error($propertyRes)) {
        return 'Error fetching properties: ' . esc_html($propertyRes->get_error_message());
    }

    $propertyData = json_decode(wp_remote_retrieve_body($propertyRes), true);
    $properties   = isset($propertyData['value']) && is_array($propertyData['value']) ? $propertyData['value'] : array();

    if (empty($properties)) {
        return 'No properties found.';
    }

    foreach ($properties as $property) {
        $listingKey = sanitize_text_field($property['ListingKey']);

        // ---- 2. Check if property already exists ----
        $existing = get_posts(array(
            'post_type'  => 'property',
            'meta_key'   => 'listing_key',
            'meta_value' => $listingKey,
            'post_status'=> 'any',
            'fields'     => 'ids',
            'numberposts'=> 1,
        ));

        if ($existing) {
            continue; // skip duplicates
        }

        // ---- 3. Fetch latest media (image) ----
        $mediaFilter = "ResourceRecordKey eq '" . $listingKey . "'";
        $mediaUrl = $baseUrl . "/Media?\$filter=" . rawurlencode($mediaFilter) .
            "&\$orderby=" . rawurlencode("MediaModificationTimestamp desc") .
            "&\$top=1";

        $mediaRes = wp_remote_get($mediaUrl, array(
            'headers' => array('Authorization' => 'Bearer ' . $token),
            'timeout' => 20,
        ));

        $mediaUrlImg = '';
        if (!is_wp_error($mediaRes)) {
            $mediaData = json_decode(wp_remote_retrieve_body($mediaRes), true);
            if (!empty($mediaData['value'][0]['MediaURL'])) {
                $mediaUrlImg = esc_url_raw($mediaData['value'][0]['MediaURL']);
            }
        }

        // ---- 4. Insert new property post ----
        $post_id = wp_insert_post(array(
            'post_title'   => $property['StandardAddress'] ?? $listingKey,
            'post_type'    => 'property',
            'post_status'  => 'publish',
            'post_content' => sprintf(
                '<ul>
                    <li><strong>City:</strong> %s</li>
                    <li><strong>Access To Property:</strong> %s</li>
                    <li><strong>Building Area:</strong> %s</li>
                    <li><strong>Office Name:</strong> %s</li>
                    <li><strong>Price:</strong> $%s</li>
                    <li><strong>Type:</strong> %s</li>
                </ul>',
                esc_html($property['City'] ?? '-'),
                esc_html($property['AccessToProperty'] ?? '-'),
                esc_html($property['BuildingAreaTotal'] ?? '-'),
                esc_html($property['ListOfficeName'] ?? '-'),
                number_format(floatval($property['ListPrice'] ?? 0)),
                esc_html($property['PropertyType'] ?? '-')
            ),
        ));

        if ($post_id && !is_wp_error($post_id)) {
            // ---- Save meta ----
            update_post_meta($post_id, 'listing_key', $listingKey);
            update_post_meta($post_id, 'fave_property_id', $listingKey);

            update_post_meta($post_id, 'fave_property_price', $property['ListPrice'] ?? '');
           // update_post_meta($post_id, 'property_type', $property['PropertyType'] ?? '');
            update_post_meta($post_id, 'building_area', $property['BuildingAreaTotal'] ?? '');
            update_post_meta($post_id, 'fave_property_address', $property['UnparsedAddress'] ?? '');
            update_post_meta($post_id, 'fave_property_country', $property['Country'] ?? '');
            update_post_meta($post_id, 'fave_property_size', $property['BuildingAreaTotal'] ?? '0.0'); 
            update_post_meta($post_id, 'fave_property_size_prefix', $property['BuildingAreaUnits'] ?? '');

			update_post_meta($post_id, 'fave_property_zip', $property['PostalCode'] ?? '');
			//update_post_meta($post_id, 'fave_property_country', $property['PropertyType'] ?? '');
			update_post_meta($post_id, 'fave_virtual_tour', $property['VirtualTourURLUnbranded'] ?? '');

			update_post_meta($post_id, 'fave_property_bedrooms', $property['BedroomsTotal'] ?? '0.0');
            update_post_meta($post_id, 'fave_property_bathrooms', $property['BathroomsTotalInteger'] ?? '');
            if($property['GarageYN']=='true'){$GarageYN='Yes';}else{$GarageYN='No';}
            update_post_meta($post_id, 'fave_property_garage', $GarageYN ?? '');
            
            if($property['PropertyType']){
                wp_add_or_update_elementor_property_type($post_id, array($property['PropertyType']));
            }


            // ---- 6. Set featured image ----
            if ($mediaUrlImg) {
                require_once(ABSPATH . 'wp-admin/includes/file.php');
                require_once(ABSPATH . 'wp-admin/includes/media.php');
                require_once(ABSPATH . 'wp-admin/includes/image.php');

                $image_id = media_sideload_image($mediaUrlImg, $post_id, null, 'id');
                if (!is_wp_error($image_id)) {
                    set_post_thumbnail($post_id, $image_id);
                }
            }
        }
    }

    return "Import completed!";
}

//======================== [property_media_list]
function ampre_property_media_list_shortcode($atts) {

	$amplyp_token = 		get_option('amplyp_token');		
	$amplyp_basepath = 		get_option('amplyp_basepath');		
	$amplyp_nr = 		    get_option('amplyp_nr');

    $atts = shortcode_atts(array(
        'limit' => 10, // default: 10 properties
    ), $atts, 'property_media_list');

	if($amplyp_token){
		$token=$amplyp_token;
	}

	if($amplyp_basepath){
		$baseUrl=$amplyp_basepath;
	}
    
	if(isset($token) && isset($baseUrl) ){


    // ---- 1. Fetch 10 properties ----
    $propertyUrl = $baseUrl . "/Property?\$top=" . intval($amplyp_nr) .
        "&\$select=" . rawurlencode("ListingKey,AccessToProperty,BuildingAreaTotal,ListOfficeName,ListPrice,PropertyType,City") .
        "&\$orderby=" . rawurlencode("ModificationTimestamp desc");

    $propertyRes = wp_remote_get($propertyUrl, array(
        'headers' => array('Authorization' => 'Bearer ' . $token),
        'timeout' => 20,
    ));

    if (is_wp_error($propertyRes)) {
        return '<p>Error fetching properties: ' . esc_html($propertyRes->get_error_message()) . '</p>';
    }

    $propertyData = json_decode(wp_remote_retrieve_body($propertyRes), true);
    $properties = isset($propertyData['value']) && is_array($propertyData['value']) ? $propertyData['value'] : array();

    if (empty($properties)) {
        return '<p>No properties found.</p>';
    }

    // ---- 2. Build HTML output ----
    ob_start();
    echo '<div class="properties-list">';

    foreach ($properties as $property) {
        $listingKey = $property['ListingKey'];

        // ---- 3. Fetch latest media image for this property ----
        $mediaFilter = "ResourceRecordKey eq '" . $listingKey . "'";
        $mediaUrl = $baseUrl . "/Media?\$filter=" . rawurlencode($mediaFilter) .
            "&\$orderby=" . rawurlencode("MediaModificationTimestamp desc") .
            "&\$top=1";

        $mediaRes = wp_remote_get($mediaUrl, array(
            'headers' => array('Authorization' => 'Bearer ' . $token),
            'timeout' => 20,
        ));

        $mediaUrlImg = '';
        if (!is_wp_error($mediaRes)) {
            $mediaData = json_decode(wp_remote_retrieve_body($mediaRes), true);
            if (!empty($mediaData['value'][0]['MediaURL'])) {
                $mediaUrlImg = esc_url($mediaData['value'][0]['MediaURL']);
            }
        }

        // ---- 4. Print property card ----
        echo '<div class="property-block" style="border:1px solid #ddd; padding:15px; margin:15px 0;">';

        if ($mediaUrlImg) {
            echo "<div class='property-thumb'><img src='{$mediaUrlImg}' alt='Property Image' style='max-width:250px; height:auto; display:block; margin-bottom:10px;'></div>";
        }

        echo '<h3>' . esc_html($property['StandardAddress'] ?? $listingKey) . '</h3>';
        echo '<ul>';
        echo '<li><strong>City:</strong> ' . esc_html($property['City'] ?? '-') . '</li>';
        echo '<li><strong>Access To Property:</strong> ' . esc_html($property['AccessToProperty'] ?? '-') . '</li>';
        echo '<li><strong>Building Area:</strong> ' . esc_html($property['BuildingAreaTotal'] ?? '-') . '</li>';
        echo '<li><strong>Office Name:</strong> ' . esc_html($property['ListOfficeName'] ?? '-') . '</li>';
        echo '<li><strong>Price:</strong> $' . number_format(floatval($property['ListPrice'] ?? 0)) . '</li>';
        echo '<li><strong>Type:</strong> ' . esc_html($property['PropertyType'] ?? '-') . '</li>';
        echo '</ul>';

        echo '</div>';
    }

    echo '</div>';
    return ob_get_clean();
 }else{

	print('Note : ApI Authentication missing or incorrect setting path');
 }
}

?>