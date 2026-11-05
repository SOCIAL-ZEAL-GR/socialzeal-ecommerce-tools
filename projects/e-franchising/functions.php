<?php
//UNIVERSAL

//logistics_public_class
function logistic_class($value) {
    if ($value >= 0 && $value <= 2) {
        echo "small";
    } elseif ($value > 2 && $value <= 4) {
        echo "medium";
    } else { 
        echo "large";
    }
}

//manufacturer

function manuf($xa) {
if  (strpos($xa, 'awei') !==false) {return 'AWEI';}
else if  (strpos($xa, 'ANDOWL') !==false) {return 'ANDOWL';}
else if  (strpos($xa, 'BAOFENG') !==false) {return 'BAOFENG';}
else if  (strpos($xa, 'WEIBO') !==false) {return 'WEIBO';}
else if  (strpos($xa, 'GEMEI') !==false) {return 'GEMEI';}
else if  (strpos($xa, 'KEMEI') !==false) {return 'KEMEI';}

else return 'OEM';
}


// create_sku

function SKU_FIN($original_sku, $title, $mpn, $tag = "CA") {
    global $wpdb;

    static $existing_skus = []; // Prevent duplicate SKUs in the same session

    // Ensure tag is uppercase and exactly 2 characters
    $tag = strtoupper(substr($tag, 0, 2));

    // Allowed characters (A-Z, 0-9)
    $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';

    do {
        // Generate first two random characters
        $prefix = $characters[rand(0, strlen($characters) - 1)] . $characters[rand(0, strlen($characters) - 1)];

        // Generate last 12 random characters
        $suffix = '';
        for ($i = 0; $i < 12; $i++) {
            $suffix .= $characters[rand(0, strlen($characters) - 1)];
        }

        // Construct the SKU (Format: XXTAGXXXXXXXXXX)
        $generated_sku = $prefix . $tag . $suffix;

        // **Check if SKU exists in WooCommerce (_sku field)**
        $sku_exists = $wpdb->get_var($wpdb->prepare(
            "SELECT meta_value FROM {$wpdb->postmeta} WHERE meta_key = '_sku' AND meta_value = %s LIMIT 1",
            $generated_sku
        ));

    } while (isset($existing_skus[$generated_sku]) || $sku_exists); // Prevent duplicates

    // Store SKU to prevent duplication in session
    $existing_skus[$generated_sku] = true;

    // Get WooCommerce Product ID by searching for the original SKU
    $product_id = $wpdb->get_var($wpdb->prepare(
        "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_sku' AND meta_value = %s LIMIT 1",
        $original_sku
    ));

    if ($product_id) {
        // **Update WooCommerce Product SKU Field**
        update_post_meta($product_id, '_sku', $generated_sku);
    }

    // Define the table name (wp_product_skus)
    $table_name = $wpdb->prefix . "product_skus";

    // **Ensure Table Exists**
    $wpdb->query("CREATE TABLE IF NOT EXISTS $table_name (
        id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        product_id BIGINT UNSIGNED NOT NULL,
        original_sku VARCHAR(255) NOT NULL,
        product_title TEXT NOT NULL,
        product_mpn VARCHAR(255) NOT NULL,
        generated_sku VARCHAR(255) UNIQUE NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // **Insert SKU into the table**
    $insert_result = $wpdb->replace(
        $table_name,
        array(
            'product_id'    => $product_id ? $product_id : 0, // Handle missing product ID
            'original_sku'  => $original_sku,
            'product_title' => $title,
            'product_mpn'   => $mpn,
            'generated_sku' => $generated_sku,
        ),
        array('%d', '%s', '%s', '%s', '%s')
    );

    // **Debugging: Check if the insert was successful**
    if ($insert_result === false) {
        error_log("DB Insert Error: " . $wpdb->last_error); // Log the error
    }

    return $generated_sku;
}


function status_check($prefix, $field_value) {
    $prefix = strtoupper($prefix); // Normalize prefix to uppercase

    // Normalize field value for case-insensitive string matching
    if (is_string($field_value)) {
        $field_value = trim($field_value);
    }

    switch ($prefix) {
        case 'CA':
        case 'CH':
            return ($field_value === 'Y') ? 'Διαθέσιμο από 4 έως 10 ημέρες' : 'Μη Διαθέσιμο';

        case 'CB':
        case 'CJ':
            return ($field_value === 'instock') ? 'Διαθέσιμο από 4 έως 10 ημέρες' : 'Μη Διαθέσιμο';

        case 'CL':
            return ($field_value === 'in stock') ? 'Διαθέσιμο από 4 έως 10 ημέρες' : 'Μη Διαθέσιμο';

        case 'CF':
            return ($field_value === 'Σε απόθεμα') ? 'Διαθέσιμο από 4 έως 10 ημέρες' : 'Μη Διαθέσιμο';

        case 'CC':
        case 'CD':
        case 'CG':
        case 'CI':
        case 'CK':
        case 'DA':
            return (is_numeric($field_value) && $field_value >= 1) ? 'Διαθέσιμο από 1 έως 3 ημέρες' : 'Μη Διαθέσιμο';

        case 'CE':
        case 'CN':
        case 'CO':
        case 'CP':
        case 'CQ':
        case 'CR':
        case 'CS':
        case 'CT':
        case 'CU':
        case 'CV':
        case 'CW':
        case 'CX':
        case 'DB':
        case 'DD':
            return (is_numeric($field_value) && $field_value >= 1) ? 'Διαθέσιμο από 4 έως 10 ημέρες' : 'Μη Διαθέσιμο';

        case 'CY':
            return (is_numeric($field_value) && $field_value >= 4) ? 'Διαθέσιμο από 4 έως 10 ημέρες' : 'Μη Διαθέσιμο';

        case 'CZ':
        case 'DA':
            return (is_numeric($field_value) && $field_value >= 4) ? 'Διαθέσιμο από 1 έως 3 ημέρες' : 'Μη Διαθέσιμο';

        case 'DC':
            return (is_numeric($field_value) && $field_value >= 3) ? 'Διαθέσιμο από 4 έως 10 ημέρες' : 'Μη Διαθέσιμο';

        case 'CM':
            if ($field_value === 'Διαθέσιμο') {
                return 'Διαθέσιμο από 4 έως 10 ημέρες';
            } elseif ($field_value === 'Κατόπιν Παραγγελίας' || $field_value === 'Αναμένεται') {
                return 'Διαθέσιμο από 10 έως 30 ημέρες';
            } else {
                return 'Διαθέσιμο από 10 έως 30 ημέρες';
            }

        default:
            return 'Μη Διαθέσιμο'; // If no valid prefix is matched
    }
}

function cog_calculate($prefix, $product_price) {
    $prefix = strtoupper($prefix); // Normalize prefix to uppercase

    // Define the cost multipliers for each tag
    $multipliers = [
        'CA' => 1.08, 
		'CB' => 1.08, 
		'CC' => 1.16, 
		'CD' => 1.16, 
		'CE' => 1.06,
        'CF' => 1.12, 
		'CG' => 1.02, 
		'CH' => 1.12, 
		'CI' => 1.04, 
		'CJ' => 1.12,
        'CK' => 1.12, 
		'CL' => 1.12, 
		'CM' => 1.05, 
		'CN' => 1.05, 
		'CO' => 1.15,
        'CP' => 1.15, 
		'CQ' => 1.15, 
		'CR' => 1.15, 
		'CS' => 1.15, 
		'CT' => 1.15,
        'CU' => 1.15, 
		'CV' => 1.15, 
		'CW' => 1.15, 
		'CX' => 1.15, 
		'CY' => 1.15,
        'CZ' => 1.15, 
		'DA' => 1.05, 
		'DB' => 1.06, 
		'DC' => 1.07, 
		'DD' => 1.07
    ];

    // Check if the prefix exists in our multiplier list, else use a default multiplier
    $multiplier = isset($multipliers[$prefix]) ? $multipliers[$prefix] : 1.05;

    // Calculate the COG price
    return $product_price * $multiplier;
}

function number_convert_to_integer($field_value) {
    // Convert the field value to a float to handle decimals
    $formatted_value = floatval($field_value);
    
    // If it's a whole number, cast it to an integer
    if ($formatted_value == intval($formatted_value)) {
        return intval($formatted_value); // Return as an integer
    } else {
        // If it's a decimal, format it with a comma
        // Convert the number to string and replace '.' with ','
        return str_replace('.', ',', (string)$formatted_value);
    }
}

// PROMITHEUTES

// ALLSALES-CA 
function final_price_ca($product_price) {
    // Convert comma to dot (for European number formatting)
    $product_price = str_replace(",", ".", $product_price);

    // Ensure price is a float
    $product_price = floatval($product_price);

    // Apply the 8% increase with 45 metric condition
    if ($product_price < 45) {
        $increased_price = $product_price * 1.08;  // Increase by 8% for prices below 45
    } else {
        $increased_price = $product_price * 1.08;  // Increase by 8% for prices above 45
    }

    // Return rounded price
    return round($increased_price, 2);
}

// TRADESOR-CB
function final_price_cb($product_price) {
    // Convert comma to dot (for European number formatting)
    $product_price = str_replace(",", ".", $product_price);

    // Ensure price is a float
    $product_price = floatval($product_price);

    // Apply the 8% increase with 45 metric condition
    if ($product_price < 45) {
        $increased_price = $product_price * 1.08;  // Increase by 8% for prices below 45
    } else {
        $increased_price = $product_price * 1.08;  // Increase by 8% for prices above 45
    }

    // Return rounded price
    return round($increased_price, 2);
}

// AGC-CC
function final_price_cc($product_price, $min_order) {
    // Ensure that the price is treated as a float, and handle localization
    $product_price = str_replace(',', '.', $product_price); // Replace comma with dot if necessary
    $product_price = floatval($product_price); // Ensure it's a float

    // Determine pricing multiplier based on min_order
    if ($min_order == 1) {
        // Original repricing logic
        if ($product_price <= 10) {
            $increased_price = $product_price * 1.16;
        } elseif ($product_price <= 50) {
            $increased_price = $product_price * 1.16;
        } else {
            $increased_price = $product_price * 1.16;
        }
    } else {
        // New repricing logic for min_order > 1
        if ($product_price <= 10) {
            $increased_price = $product_price * 1.16;
        } elseif ($product_price <= 50) {
            $increased_price = $product_price * 1.16;
        } else {
            $increased_price = $product_price * 1.16;
        }
    }
    
    // Multiply by the minimum order quantity (if greater than 1)
    $final_price = $increased_price * $min_order;
    
    return round($final_price, 2); // Round to two decimal places for currency formatting
}


// TSAGOGEORGAS-CD
function final_price_cd($product_price, $min_order) {
    // Ensure that the price is treated as a float, and handle localization
    $product_price = str_replace(',', '.', $product_price); // Replace comma with dot if necessary
    $product_price = floatval($product_price); // Ensure it's a float

    // Determine pricing multiplier based on min_order
    if ($min_order == 1) {
        // Original repricing logic
        if ($product_price <= 10) {
            $increased_price = $product_price * 1.16;
        } elseif ($product_price <= 50) {
            $increased_price = $product_price * 1.16;
        } else {
            $increased_price = $product_price * 1.16;
        }
    } else {
        // New repricing logic for min_order > 1
        if ($product_price <= 10) {
            $increased_price = $product_price * 1.16;
        } elseif ($product_price <= 50) {
            $increased_price = $product_price * 1.16;
        } else {
            $increased_price = $product_price * 1.16;
        }
    }
    
    // Multiply by the minimum order quantity (if greater than 1)
    $final_price = $increased_price * $min_order;
    
    return round($final_price, 2); // Round to two decimal places for currency formatting
}

function apply_weight_TS($weight) {
	$true_weight_tsagko = $weight / 1000; 
		return $true_weight_tsagko;
}


// MEGAPAP-CE

function product_title($xa) {
    if (stripos($xa, 'megapap') !== false) {
        $xa = str_ireplace('megapap', '', $xa);
    }

    return $xa;
}

// ISELF-DINEON-CF
function final_price_cf($product_price) {
    // Convert comma to dot (for European number formatting)
    $product_price = str_replace(",", ".", $product_price);

    // Ensure price is treated as a float
    $product_price = floatval($product_price);

    // Apply the 12% increase while keeping the 45 metric condition
    if ($product_price < 45) {
        $increased_price = $product_price * 1.12;  // Increase by 12% for prices below 45
    } else {
        $increased_price = $product_price * 1.12;  // Increase by 12% for prices above 45
    }

    // Return rounded price
    return round($increased_price, 2);
}

// BRANDSHOP-CG
function final_price_cg($product_price) {
    // Convert comma to dot (for European number formatting)
    $product_price = str_replace(",", ".", $product_price);

    // Ensure price is a float
    $product_price = floatval($product_price);

    // Apply the 8% increase with 45 metric condition
    if ($product_price < 45) {
        $increased_price = $product_price * 1.08;  // Increase by 8% for prices below 45
    } else {
        $increased_price = $product_price * 1.08;  // Increase by 8% for prices above 45
    }

    // Return rounded price
    return round($increased_price, 2);
}

// GERASIS-CH
function final_price_ch($product_price) {
    // Convert comma to dot (for European number formatting)
    $product_price = str_replace(",", ".", $product_price);

    // Ensure price is treated as a float
    $product_price = floatval($product_price);

    // Apply the 8% increase while keeping the 45 metric condition
    if ($product_price < 45) {
        $increased_price = $product_price * 1.08;  // Increase by 8% for prices below 45
    } else {
        $increased_price = $product_price * 1.08;  // Increase by 8% for prices above 45
    }

    // Return rounded price
    return round($increased_price, 2);
}

// ZEGETRON-CI
function final_price_ci($product_price) {
    // Convert comma to dot (for European formatted numbers)
    $product_price = str_replace(",", ".", $product_price);

    // Ensure it's treated as a float (decimal number)
    $product_price = floatval($product_price);

    // Apply the increase
    if ($product_price < 45) {
        $increased_price = $product_price * 1.08;
    } elseif ($product_price < 100) {
        $increased_price = $product_price * 1.08;
    } else {
        $increased_price = $product_price * 1.08;
    }

    return round($increased_price, 2);
}

// VISUALSTORE-CJ
function final_price_cj($product_price) {
    // Convert comma to dot (for European number formatting)
    $product_price = str_replace(",", ".", $product_price);

    // Ensure price is a float
    $product_price = floatval($product_price);

    // Apply the 8% increase with 45 metric condition
    if ($product_price < 45) {
        $increased_price = $product_price * 1.12;  // Increase by 8% for prices below 45
    } else {
        $increased_price = $product_price * 1.12;  // Increase by 8% for prices above 45
    }

    // Return rounded price
    return round($increased_price, 2);
}

// ENARXIS-CK
function final_price_ck($product_price) {
    // Convert comma to dot (for European formatted numbers)
    $product_price = str_replace(",", ".", $product_price);

    // Ensure it's treated as a float (decimal number)
    $product_price = floatval($product_price);

    // Apply the increase
    if ($product_price < 45) {
        $increased_price = $product_price * 1.12;
    } elseif ($product_price < 100) {
        $increased_price = $product_price * 1.12;
    } else {
        $increased_price = $product_price * 1.12;
    }

    return round($increased_price, 2);
}

// EUROLAMP-CL
function final_price_cl($product_price) {
    // Convert comma to dot (for European number formatting)
    $product_price = str_replace(",", ".", $product_price);

    // Ensure price is a float
    $product_price = floatval($product_price);

    // Apply the 8% increase with 45 metric condition
    if ($product_price < 45) {
        $increased_price = $product_price * 1.12;  // Increase by 8% for prices below 45
    } else {
        $increased_price = $product_price * 1.12;  // Increase by 8% for prices above 45
    }

    // Return rounded price
    return round($increased_price, 2);
}

// PAKOWORLD-CM
function final_price_cm($product_price) {
    // Convert comma to dot (for European number formatting)
    $product_price = str_replace(",", ".", $product_price);

    // Ensure price is a float
    $product_price = floatval($product_price);

    // Apply the 8% increase with 45 metric condition
    if ($product_price < 45) {
        $increased_price = $product_price * 1.05;  // Increase by 8% for prices below 45
    } else {
        $increased_price = $product_price * 1.05;  // Increase by 8% for prices above 45
    }

    // Return rounded price
    return round($increased_price, 2);
}

// ALPHAB2B-CN
function final_price_cn($product_price) {
    // Convert comma to dot (for European number formatting)
    $product_price = str_replace(",", ".", $product_price);

    // Ensure price is treated as a float
    $product_price = floatval($product_price);

    // Apply the 12% increase while keeping the 45 metric condition
    if ($product_price < 45) {
        $increased_price = $product_price * 1.05;  // Increase by 12% for prices below 45
    } else {
        $increased_price = $product_price * 1.05;  // Increase by 12% for prices above 45
    }

    // Return rounded price
    return round($increased_price, 2);
}

// BIGBUY-SPITI-KIPOS-CO
function final_price_co($price, $category, $width, $height, $depth, $weight) {
    // Convert the category field to a string if it’s not already
    $category = (string)$category;

    // Define multipliers for prices less than 30
    $multipliers_less_than_30 = [
       '2399,24' => 1.15, '2399,2435' => 1.15, '2399,2443' => 1.15, '2399,2468' => 1.15,
        '2399,2725' => 1.15, '2401' => 1.15, '2402' => 1.15, '2404' => 1.15,
        '2408' => 1.15, '2419' => 1.15, '2420' => 1.15, '2421' => 1.15,
        '2633' => 1.15, '2655' => 1.15, '2698' => 1.15, '2699' => 1.15,
        '2700' => 1.15, '2701' => 1.15, '2703' => 1.15, '2953' => 1.15,
        '2992' => 1.15, '2427' => 1.15, '2431' => 1.15, '3004' => 1.15,
        '2438' => 1.15, '2440' => 1.15, '2441' => 1.15, '2735' => 1.15,
        '2736' => 1.15, '2952' => 1.15, '2444' => 1.15, '2445' => 1.15,
        '2446' => 1.15, '2447' => 1.15, '2448' => 1.15, '3476' => 1.15,
        '2451' => 1.15, '2452' => 1.15, '2453' => 1.15, '2457' => 1.15,
        '2459' => 1.15, '2461' => 1.15, '2463' => 1.15, '2466' => 1.15,
        '2651' => 1.15, '2903' => 1.15, '3180' => 1.15, '3181' => 1.15,
        '3182' => 1.15, '3186' => 1.15, '3187' => 1.15, '3188' => 1.15,
        '3205' => 1.15, '3206' => 1.15, '3208' => 1.15, '3209' => 1.15,
        '3210' => 1.15, '3211' => 1.15, '2413' => 1.15, '2414' => 1.15,
        '2707' => 1.15, '3003' => 1.15, '3423' => 1.15, '3424' => 1.15,
        '3426' => 1.15, '3427' => 1.15, '3428' => 1.15, '3429' => 1.15,
        '3430' => 1.15, '3431' => 1.15, '3432' => 1.15, '2709' => 1.15,
        '2710' => 1.15, '2711' => 1.15, '2712' => 1.15, '2713' => 1.15,
        '2714' => 1.15, '2715' => 1.15, '2716' => 1.15, '2717' => 1.15,
        '2718' => 1.15, '2719' => 1.15, '2720' => 1.15, '2721' => 1.15,
        '2722' => 1.15, '2723' => 1.15, '2724' => 1.15, '2958' => 1.15,
        '2959' => 1.15
    ];

    // Define multipliers for prices 30 or more
    $multipliers_greater_than_30 = [
        '2399,24' => 1.15, '2399,2435' => 1.15, '2399,2443' => 1.15, '2399,2468' => 1.15,
        '2399,2725' => 1.15, '2401' => 1.15, '2402' => 1.15, '2404' => 1.15,
        '2408' => 1.15, '2419' => 1.15, '2420' => 1.15, '2421' => 1.15,
        '2633' => 1.15, '2655' => 1.15, '2698' => 1.15, '2699' => 1.15,
        '2700' => 1.15, '2701' => 1.15, '2703' => 1.15, '2953' => 1.15,
        '2992' => 1.15, '2427' => 1.15, '2431' => 1.15, '3004' => 1.15,
        '2438' => 1.15, '2440' => 1.15, '2441' => 1.15, '2735' => 1.15,
        '2736' => 1.15, '2952' => 1.15, '2444' => 1.15, '2445' => 1.15,
        '2446' => 1.15, '2447' => 1.15, '2448' => 1.15, '3476' => 1.15,
        '2451' => 1.15, '2452' => 1.15, '2453' => 1.15, '2457' => 1.15,
        '2459' => 1.15, '2461' => 1.15, '2463' => 1.15, '2466' => 1.15,
        '2651' => 1.15, '2903' => 1.15, '3180' => 1.15, '3181' => 1.15,
        '3182' => 1.15, '3186' => 1.15, '3187' => 1.15, '3188' => 1.15,
        '3205' => 1.15, '3206' => 1.15, '3208' => 1.15, '3209' => 1.15,
        '3210' => 1.15, '3211' => 1.15, '2413' => 1.15, '2414' => 1.15,
        '2707' => 1.15, '3003' => 1.15, '3423' => 1.15, '3424' => 1.15,
        '3426' => 1.15, '3427' => 1.15, '3428' => 1.15, '3429' => 1.15,
        '3430' => 1.15, '3431' => 1.15, '3432' => 1.15, '2709' => 1.15,
        '2710' => 1.15, '2711' => 1.15, '2712' => 1.15, '2713' => 1.15,
        '2714' => 1.15, '2715' => 1.15, '2716' => 1.15, '2717' => 1.15,
        '2718' => 1.15, '2719' => 1.15, '2720' => 1.15, '2721' => 1.15,
        '2722' => 1.15, '2723' => 1.15, '2724' => 1.15, '2958' => 1.15,
        '2959' => 1.15
    ];

    // Initial category-based multiplier
    $multiplier = 1.15; // Default multiplier if no category matches
    if ($price < 30) {
        foreach ($multipliers_less_than_30 as $cat_id => $cat_multiplier) {
            if (strpos($category, $cat_id) !== false) {
                $multiplier = $cat_multiplier;
                break;
            }
        }
    } else {
        foreach ($multipliers_greater_than_30 as $cat_id => $cat_multiplier) {
            if (strpos($category, $cat_id) !== false) {
                $multiplier = $cat_multiplier;
                break;
            }
        }
    }
    $price *= $multiplier;

    // Calculate dimensional weight based on dimensions
    $dimensional_weight = ($width * $height * $depth) / 5000;
    
    // Choose the larger weight between actual weight and calculated dimensional weight
    $final_weight = max($weight, $dimensional_weight);

    // Apply additional multiplier based on final weight
    if ($final_weight <= 9.99) $price *= 1.154;
    elseif ($final_weight <= 19.99) $price *= 1.152;
    elseif ($final_weight <= 29.99) $price *= 1.150;
    elseif ($final_weight <= 39.99) $price *= 1.148;
    elseif ($final_weight <= 49.99) $price *= 1.146;
    elseif ($final_weight <= 59.99) $price *= 1.144;
    elseif ($final_weight <= 69.99) $price *= 1.142;
    elseif ($final_weight <= 79.99) $price *= 1.140;
    elseif ($final_weight <= 89.99) $price *= 1.138;
    elseif ($final_weight <= 99.99) $price *= 1.136;
    elseif ($final_weight <= 109.99) $price *= 1.134;
    elseif ($final_weight <= 119.99) $price *= 1.132;
    elseif ($final_weight <= 129.99) $price *= 1.130;
    elseif ($final_weight <= 139.99) $price *= 1.128;
    elseif ($final_weight <= 149.99) $price *= 1.126;
    elseif ($final_weight <= 159.99) $price *= 1.124;
    elseif ($final_weight <= 169.99) $price *= 1.122;
    elseif ($final_weight <= 179.99) $price *= 1.120;
    elseif ($final_weight <= 189.99) $price *= 1.118;
    elseif ($final_weight <= 199.99) $price *= 1.116;
    elseif ($final_weight <= 209.99) $price *= 1.114;
    elseif ($final_weight <= 219.99) $price *= 1.112;
    elseif ($final_weight <= 229.99) $price *= 1.110;
    elseif ($final_weight <= 239.99) $price *= 1.108;
    elseif ($final_weight <= 399.99) $price *= 1.106;

    // Return the final calculated price
    return $price;
}

// BIGBUY-AROMATA-KALLINTIKA-CP
function final_price_cp($price, $category, $width, $height, $depth, $weight) {
    // Convert the category field to a string if it’s not already
    $category = (string)$category;

    // Define multipliers for prices less than 30
    $multipliers_less_than_30 = [
       '2399,24' => 1.15, '2399,2435' => 1.15, '2399,2443' => 1.15, '2399,2468' => 1.15,
        '2399,2725' => 1.15, '2401' => 1.15, '2402' => 1.15, '2404' => 1.15,
        '2408' => 1.15, '2419' => 1.15, '2420' => 1.15, '2421' => 1.15,
        '2633' => 1.15, '2655' => 1.15, '2698' => 1.15, '2699' => 1.15,
        '2700' => 1.15, '2701' => 1.15, '2703' => 1.15, '2953' => 1.15,
        '2992' => 1.15, '2427' => 1.15, '2431' => 1.15, '3004' => 1.15,
        '2438' => 1.15, '2440' => 1.15, '2441' => 1.15, '2735' => 1.15,
        '2736' => 1.15, '2952' => 1.15, '2444' => 1.15, '2445' => 1.15,
        '2446' => 1.15, '2447' => 1.15, '2448' => 1.15, '3476' => 1.15,
        '2451' => 1.15, '2452' => 1.15, '2453' => 1.15, '2457' => 1.15,
        '2459' => 1.15, '2461' => 1.15, '2463' => 1.15, '2466' => 1.15,
        '2651' => 1.15, '2903' => 1.15, '3180' => 1.15, '3181' => 1.15,
        '3182' => 1.15, '3186' => 1.15, '3187' => 1.15, '3188' => 1.15,
        '3205' => 1.15, '3206' => 1.15, '3208' => 1.15, '3209' => 1.15,
        '3210' => 1.15, '3211' => 1.15, '2413' => 1.15, '2414' => 1.15,
        '2707' => 1.15, '3003' => 1.15, '3423' => 1.15, '3424' => 1.15,
        '3426' => 1.15, '3427' => 1.15, '3428' => 1.15, '3429' => 1.15,
        '3430' => 1.15, '3431' => 1.15, '3432' => 1.15, '2709' => 1.15,
        '2710' => 1.15, '2711' => 1.15, '2712' => 1.15, '2713' => 1.15,
        '2714' => 1.15, '2715' => 1.15, '2716' => 1.15, '2717' => 1.15,
        '2718' => 1.15, '2719' => 1.15, '2720' => 1.15, '2721' => 1.15,
        '2722' => 1.15, '2723' => 1.15, '2724' => 1.15, '2958' => 1.15,
        '2959' => 1.15
    ];

    // Define multipliers for prices 30 or more
    $multipliers_greater_than_30 = [
        '2399,24' => 1.15, '2399,2435' => 1.15, '2399,2443' => 1.15, '2399,2468' => 1.15,
        '2399,2725' => 1.15, '2401' => 1.15, '2402' => 1.15, '2404' => 1.15,
        '2408' => 1.15, '2419' => 1.15, '2420' => 1.15, '2421' => 1.15,
        '2633' => 1.15, '2655' => 1.15, '2698' => 1.15, '2699' => 1.15,
        '2700' => 1.15, '2701' => 1.15, '2703' => 1.15, '2953' => 1.15,
        '2992' => 1.15, '2427' => 1.15, '2431' => 1.15, '3004' => 1.15,
        '2438' => 1.15, '2440' => 1.15, '2441' => 1.15, '2735' => 1.15,
        '2736' => 1.15, '2952' => 1.15, '2444' => 1.15, '2445' => 1.15,
        '2446' => 1.15, '2447' => 1.15, '2448' => 1.15, '3476' => 1.15,
        '2451' => 1.15, '2452' => 1.15, '2453' => 1.15, '2457' => 1.15,
        '2459' => 1.15, '2461' => 1.15, '2463' => 1.15, '2466' => 1.15,
        '2651' => 1.15, '2903' => 1.15, '3180' => 1.15, '3181' => 1.15,
        '3182' => 1.15, '3186' => 1.15, '3187' => 1.15, '3188' => 1.15,
        '3205' => 1.15, '3206' => 1.15, '3208' => 1.15, '3209' => 1.15,
        '3210' => 1.15, '3211' => 1.15, '2413' => 1.15, '2414' => 1.15,
        '2707' => 1.15, '3003' => 1.15, '3423' => 1.15, '3424' => 1.15,
        '3426' => 1.15, '3427' => 1.15, '3428' => 1.15, '3429' => 1.15,
        '3430' => 1.15, '3431' => 1.15, '3432' => 1.15, '2709' => 1.15,
        '2710' => 1.15, '2711' => 1.15, '2712' => 1.15, '2713' => 1.15,
        '2714' => 1.15, '2715' => 1.15, '2716' => 1.15, '2717' => 1.15,
        '2718' => 1.15, '2719' => 1.15, '2720' => 1.15, '2721' => 1.15,
        '2722' => 1.15, '2723' => 1.15, '2724' => 1.15, '2958' => 1.15,
        '2959' => 1.15
    ];

    // Initial category-based multiplier
    $multiplier = 1.15; // Default multiplier if no category matches
    if ($price < 30) {
        foreach ($multipliers_less_than_30 as $cat_id => $cat_multiplier) {
            if (strpos($category, $cat_id) !== false) {
                $multiplier = $cat_multiplier;
                break;
            }
        }
    } else {
        foreach ($multipliers_greater_than_30 as $cat_id => $cat_multiplier) {
            if (strpos($category, $cat_id) !== false) {
                $multiplier = $cat_multiplier;
                break;
            }
        }
    }
    $price *= $multiplier;

    // Calculate dimensional weight based on dimensions
    $dimensional_weight = ($width * $height * $depth) / 5000;
    
    // Choose the larger weight between actual weight and calculated dimensional weight
    $final_weight = max($weight, $dimensional_weight);

    // Apply additional multiplier based on final weight
    if ($final_weight <= 9.99) $price *= 1.154;
    elseif ($final_weight <= 19.99) $price *= 1.152;
    elseif ($final_weight <= 29.99) $price *= 1.150;
    elseif ($final_weight <= 39.99) $price *= 1.148;
    elseif ($final_weight <= 49.99) $price *= 1.146;
    elseif ($final_weight <= 59.99) $price *= 1.144;
    elseif ($final_weight <= 69.99) $price *= 1.142;
    elseif ($final_weight <= 79.99) $price *= 1.140;
    elseif ($final_weight <= 89.99) $price *= 1.138;
    elseif ($final_weight <= 99.99) $price *= 1.136;
    elseif ($final_weight <= 109.99) $price *= 1.134;
    elseif ($final_weight <= 119.99) $price *= 1.132;
    elseif ($final_weight <= 129.99) $price *= 1.130;
    elseif ($final_weight <= 139.99) $price *= 1.128;
    elseif ($final_weight <= 149.99) $price *= 1.126;
    elseif ($final_weight <= 159.99) $price *= 1.124;
    elseif ($final_weight <= 169.99) $price *= 1.122;
    elseif ($final_weight <= 179.99) $price *= 1.120;
    elseif ($final_weight <= 189.99) $price *= 1.118;
    elseif ($final_weight <= 199.99) $price *= 1.116;
    elseif ($final_weight <= 209.99) $price *= 1.114;
    elseif ($final_weight <= 219.99) $price *= 1.112;
    elseif ($final_weight <= 229.99) $price *= 1.110;
    elseif ($final_weight <= 239.99) $price *= 1.108;
    elseif ($final_weight <= 399.99) $price *= 1.106;

    // Return the final calculated price
    return $price;
}

// BIGBUY-MODA-AKSESOUAR-CQ
function final_price_cq($price, $category, $width, $height, $depth, $weight) {
    // Convert the category field to a string if it’s not already
    $category = (string)$category;

    // Define multipliers for prices less than 30
    $multipliers_less_than_30 = [
       '2399,24' => 1.15, '2399,2435' => 1.15, '2399,2443' => 1.15, '2399,2468' => 1.15,
        '2399,2725' => 1.15, '2401' => 1.15, '2402' => 1.15, '2404' => 1.15,
        '2408' => 1.15, '2419' => 1.15, '2420' => 1.15, '2421' => 1.15,
        '2633' => 1.15, '2655' => 1.15, '2698' => 1.15, '2699' => 1.15,
        '2700' => 1.15, '2701' => 1.15, '2703' => 1.15, '2953' => 1.15,
        '2992' => 1.15, '2427' => 1.15, '2431' => 1.15, '3004' => 1.15,
        '2438' => 1.15, '2440' => 1.15, '2441' => 1.15, '2735' => 1.15,
        '2736' => 1.15, '2952' => 1.15, '2444' => 1.15, '2445' => 1.15,
        '2446' => 1.15, '2447' => 1.15, '2448' => 1.15, '3476' => 1.15,
        '2451' => 1.15, '2452' => 1.15, '2453' => 1.15, '2457' => 1.15,
        '2459' => 1.15, '2461' => 1.15, '2463' => 1.15, '2466' => 1.15,
        '2651' => 1.15, '2903' => 1.15, '3180' => 1.15, '3181' => 1.15,
        '3182' => 1.15, '3186' => 1.15, '3187' => 1.15, '3188' => 1.15,
        '3205' => 1.15, '3206' => 1.15, '3208' => 1.15, '3209' => 1.15,
        '3210' => 1.15, '3211' => 1.15, '2413' => 1.15, '2414' => 1.15,
        '2707' => 1.15, '3003' => 1.15, '3423' => 1.15, '3424' => 1.15,
        '3426' => 1.15, '3427' => 1.15, '3428' => 1.15, '3429' => 1.15,
        '3430' => 1.15, '3431' => 1.15, '3432' => 1.15, '2709' => 1.15,
        '2710' => 1.15, '2711' => 1.15, '2712' => 1.15, '2713' => 1.15,
        '2714' => 1.15, '2715' => 1.15, '2716' => 1.15, '2717' => 1.15,
        '2718' => 1.15, '2719' => 1.15, '2720' => 1.15, '2721' => 1.15,
        '2722' => 1.15, '2723' => 1.15, '2724' => 1.15, '2958' => 1.15,
        '2959' => 1.15
    ];

    // Define multipliers for prices 30 or more
    $multipliers_greater_than_30 = [
        '2399,24' => 1.15, '2399,2435' => 1.15, '2399,2443' => 1.15, '2399,2468' => 1.15,
        '2399,2725' => 1.15, '2401' => 1.15, '2402' => 1.15, '2404' => 1.15,
        '2408' => 1.15, '2419' => 1.15, '2420' => 1.15, '2421' => 1.15,
        '2633' => 1.15, '2655' => 1.15, '2698' => 1.15, '2699' => 1.15,
        '2700' => 1.15, '2701' => 1.15, '2703' => 1.15, '2953' => 1.15,
        '2992' => 1.15, '2427' => 1.15, '2431' => 1.15, '3004' => 1.15,
        '2438' => 1.15, '2440' => 1.15, '2441' => 1.15, '2735' => 1.15,
        '2736' => 1.15, '2952' => 1.15, '2444' => 1.15, '2445' => 1.15,
        '2446' => 1.15, '2447' => 1.15, '2448' => 1.15, '3476' => 1.15,
        '2451' => 1.15, '2452' => 1.15, '2453' => 1.15, '2457' => 1.15,
        '2459' => 1.15, '2461' => 1.15, '2463' => 1.15, '2466' => 1.15,
        '2651' => 1.15, '2903' => 1.15, '3180' => 1.15, '3181' => 1.15,
        '3182' => 1.15, '3186' => 1.15, '3187' => 1.15, '3188' => 1.15,
        '3205' => 1.15, '3206' => 1.15, '3208' => 1.15, '3209' => 1.15,
        '3210' => 1.15, '3211' => 1.15, '2413' => 1.15, '2414' => 1.15,
        '2707' => 1.15, '3003' => 1.15, '3423' => 1.15, '3424' => 1.15,
        '3426' => 1.15, '3427' => 1.15, '3428' => 1.15, '3429' => 1.15,
        '3430' => 1.15, '3431' => 1.15, '3432' => 1.15, '2709' => 1.15,
        '2710' => 1.15, '2711' => 1.15, '2712' => 1.15, '2713' => 1.15,
        '2714' => 1.15, '2715' => 1.15, '2716' => 1.15, '2717' => 1.15,
        '2718' => 1.15, '2719' => 1.15, '2720' => 1.15, '2721' => 1.15,
        '2722' => 1.15, '2723' => 1.15, '2724' => 1.15, '2958' => 1.15,
        '2959' => 1.15
    ];

    // Initial category-based multiplier
    $multiplier = 1.15; // Default multiplier if no category matches
    if ($price < 30) {
        foreach ($multipliers_less_than_30 as $cat_id => $cat_multiplier) {
            if (strpos($category, $cat_id) !== false) {
                $multiplier = $cat_multiplier;
                break;
            }
        }
    } else {
        foreach ($multipliers_greater_than_30 as $cat_id => $cat_multiplier) {
            if (strpos($category, $cat_id) !== false) {
                $multiplier = $cat_multiplier;
                break;
            }
        }
    }
    $price *= $multiplier;

    // Calculate dimensional weight based on dimensions
    $dimensional_weight = ($width * $height * $depth) / 5000;
    
    // Choose the larger weight between actual weight and calculated dimensional weight
    $final_weight = max($weight, $dimensional_weight);

    // Apply additional multiplier based on final weight
    if ($final_weight <= 9.99) $price *= 1.154;
    elseif ($final_weight <= 19.99) $price *= 1.152;
    elseif ($final_weight <= 29.99) $price *= 1.150;
    elseif ($final_weight <= 39.99) $price *= 1.148;
    elseif ($final_weight <= 49.99) $price *= 1.146;
    elseif ($final_weight <= 59.99) $price *= 1.144;
    elseif ($final_weight <= 69.99) $price *= 1.142;
    elseif ($final_weight <= 79.99) $price *= 1.140;
    elseif ($final_weight <= 89.99) $price *= 1.138;
    elseif ($final_weight <= 99.99) $price *= 1.136;
    elseif ($final_weight <= 109.99) $price *= 1.134;
    elseif ($final_weight <= 119.99) $price *= 1.132;
    elseif ($final_weight <= 129.99) $price *= 1.130;
    elseif ($final_weight <= 139.99) $price *= 1.128;
    elseif ($final_weight <= 149.99) $price *= 1.126;
    elseif ($final_weight <= 159.99) $price *= 1.124;
    elseif ($final_weight <= 169.99) $price *= 1.122;
    elseif ($final_weight <= 179.99) $price *= 1.120;
    elseif ($final_weight <= 189.99) $price *= 1.118;
    elseif ($final_weight <= 199.99) $price *= 1.116;
    elseif ($final_weight <= 209.99) $price *= 1.114;
    elseif ($final_weight <= 219.99) $price *= 1.112;
    elseif ($final_weight <= 229.99) $price *= 1.110;
    elseif ($final_weight <= 239.99) $price *= 1.108;
    elseif ($final_weight <= 399.99) $price *= 1.106;

    // Return the final calculated price
    return $price;
}

// BIGBUY-YPOLOGISTES-ILEKTRONIKA-CR
function final_price_cr($price, $category, $width, $height, $depth, $weight) {
    // Convert the category field to a string if it’s not already
    $category = (string)$category;

    // Define multipliers for prices less than 30
    $multipliers_less_than_30 = [
       '2399,24' => 1.15, '2399,2435' => 1.15, '2399,2443' => 1.15, '2399,2468' => 1.15,
        '2399,2725' => 1.15, '2401' => 1.15, '2402' => 1.15, '2404' => 1.15,
        '2408' => 1.15, '2419' => 1.15, '2420' => 1.15, '2421' => 1.15,
        '2633' => 1.15, '2655' => 1.15, '2698' => 1.15, '2699' => 1.15,
        '2700' => 1.15, '2701' => 1.15, '2703' => 1.15, '2953' => 1.15,
        '2992' => 1.15, '2427' => 1.15, '2431' => 1.15, '3004' => 1.15,
        '2438' => 1.15, '2440' => 1.15, '2441' => 1.15, '2735' => 1.15,
        '2736' => 1.15, '2952' => 1.15, '2444' => 1.15, '2445' => 1.15,
        '2446' => 1.15, '2447' => 1.15, '2448' => 1.15, '3476' => 1.15,
        '2451' => 1.15, '2452' => 1.15, '2453' => 1.15, '2457' => 1.15,
        '2459' => 1.15, '2461' => 1.15, '2463' => 1.15, '2466' => 1.15,
        '2651' => 1.15, '2903' => 1.15, '3180' => 1.15, '3181' => 1.15,
        '3182' => 1.15, '3186' => 1.15, '3187' => 1.15, '3188' => 1.15,
        '3205' => 1.15, '3206' => 1.15, '3208' => 1.15, '3209' => 1.15,
        '3210' => 1.15, '3211' => 1.15, '2413' => 1.15, '2414' => 1.15,
        '2707' => 1.15, '3003' => 1.15, '3423' => 1.15, '3424' => 1.15,
        '3426' => 1.15, '3427' => 1.15, '3428' => 1.15, '3429' => 1.15,
        '3430' => 1.15, '3431' => 1.15, '3432' => 1.15, '2709' => 1.15,
        '2710' => 1.15, '2711' => 1.15, '2712' => 1.15, '2713' => 1.15,
        '2714' => 1.15, '2715' => 1.15, '2716' => 1.15, '2717' => 1.15,
        '2718' => 1.15, '2719' => 1.15, '2720' => 1.15, '2721' => 1.15,
        '2722' => 1.15, '2723' => 1.15, '2724' => 1.15, '2958' => 1.15,
        '2959' => 1.15
    ];

    // Define multipliers for prices 30 or more
    $multipliers_greater_than_30 = [
        '2399,24' => 1.15, '2399,2435' => 1.15, '2399,2443' => 1.15, '2399,2468' => 1.15,
        '2399,2725' => 1.15, '2401' => 1.15, '2402' => 1.15, '2404' => 1.15,
        '2408' => 1.15, '2419' => 1.15, '2420' => 1.15, '2421' => 1.15,
        '2633' => 1.15, '2655' => 1.15, '2698' => 1.15, '2699' => 1.15,
        '2700' => 1.15, '2701' => 1.15, '2703' => 1.15, '2953' => 1.15,
        '2992' => 1.15, '2427' => 1.15, '2431' => 1.15, '3004' => 1.15,
        '2438' => 1.15, '2440' => 1.15, '2441' => 1.15, '2735' => 1.15,
        '2736' => 1.15, '2952' => 1.15, '2444' => 1.15, '2445' => 1.15,
        '2446' => 1.15, '2447' => 1.15, '2448' => 1.15, '3476' => 1.15,
        '2451' => 1.15, '2452' => 1.15, '2453' => 1.15, '2457' => 1.15,
        '2459' => 1.15, '2461' => 1.15, '2463' => 1.15, '2466' => 1.15,
        '2651' => 1.15, '2903' => 1.15, '3180' => 1.15, '3181' => 1.15,
        '3182' => 1.15, '3186' => 1.15, '3187' => 1.15, '3188' => 1.15,
        '3205' => 1.15, '3206' => 1.15, '3208' => 1.15, '3209' => 1.15,
        '3210' => 1.15, '3211' => 1.15, '2413' => 1.15, '2414' => 1.15,
        '2707' => 1.15, '3003' => 1.15, '3423' => 1.15, '3424' => 1.15,
        '3426' => 1.15, '3427' => 1.15, '3428' => 1.15, '3429' => 1.15,
        '3430' => 1.15, '3431' => 1.15, '3432' => 1.15, '2709' => 1.15,
        '2710' => 1.15, '2711' => 1.15, '2712' => 1.15, '2713' => 1.15,
        '2714' => 1.15, '2715' => 1.15, '2716' => 1.15, '2717' => 1.15,
        '2718' => 1.15, '2719' => 1.15, '2720' => 1.15, '2721' => 1.15,
        '2722' => 1.15, '2723' => 1.15, '2724' => 1.15, '2958' => 1.15,
        '2959' => 1.15
    ];

    // Initial category-based multiplier
    $multiplier = 1.15; // Default multiplier if no category matches
    if ($price < 30) {
        foreach ($multipliers_less_than_30 as $cat_id => $cat_multiplier) {
            if (strpos($category, $cat_id) !== false) {
                $multiplier = $cat_multiplier;
                break;
            }
        }
    } else {
        foreach ($multipliers_greater_than_30 as $cat_id => $cat_multiplier) {
            if (strpos($category, $cat_id) !== false) {
                $multiplier = $cat_multiplier;
                break;
            }
        }
    }
    $price *= $multiplier;

    // Calculate dimensional weight based on dimensions
    $dimensional_weight = ($width * $height * $depth) / 5000;
    
    // Choose the larger weight between actual weight and calculated dimensional weight
    $final_weight = max($weight, $dimensional_weight);

    // Apply additional multiplier based on final weight
    if ($final_weight <= 9.99) $price *= 1.154;
    elseif ($final_weight <= 19.99) $price *= 1.152;
    elseif ($final_weight <= 29.99) $price *= 1.150;
    elseif ($final_weight <= 39.99) $price *= 1.148;
    elseif ($final_weight <= 49.99) $price *= 1.146;
    elseif ($final_weight <= 59.99) $price *= 1.144;
    elseif ($final_weight <= 69.99) $price *= 1.142;
    elseif ($final_weight <= 79.99) $price *= 1.140;
    elseif ($final_weight <= 89.99) $price *= 1.138;
    elseif ($final_weight <= 99.99) $price *= 1.136;
    elseif ($final_weight <= 109.99) $price *= 1.134;
    elseif ($final_weight <= 119.99) $price *= 1.132;
    elseif ($final_weight <= 129.99) $price *= 1.130;
    elseif ($final_weight <= 139.99) $price *= 1.128;
    elseif ($final_weight <= 149.99) $price *= 1.126;
    elseif ($final_weight <= 159.99) $price *= 1.124;
    elseif ($final_weight <= 169.99) $price *= 1.122;
    elseif ($final_weight <= 179.99) $price *= 1.120;
    elseif ($final_weight <= 189.99) $price *= 1.118;
    elseif ($final_weight <= 199.99) $price *= 1.116;
    elseif ($final_weight <= 209.99) $price *= 1.114;
    elseif ($final_weight <= 219.99) $price *= 1.112;
    elseif ($final_weight <= 229.99) $price *= 1.110;
    elseif ($final_weight <= 239.99) $price *= 1.108;
    elseif ($final_weight <= 399.99) $price *= 1.106;

    // Return the final calculated price
    return $price;
}

// BIGBUY-PROTOTIPA-DORA-CS
function final_price_cs($price, $category, $width, $height, $depth, $weight) {
    // Convert the category field to a string if it’s not already
    $category = (string)$category;

    // Define multipliers for prices less than 30
    $multipliers_less_than_30 = [
       '2399,24' => 1.15, '2399,2435' => 1.15, '2399,2443' => 1.15, '2399,2468' => 1.15,
        '2399,2725' => 1.15, '2401' => 1.15, '2402' => 1.15, '2404' => 1.15,
        '2408' => 1.15, '2419' => 1.15, '2420' => 1.15, '2421' => 1.15,
        '2633' => 1.15, '2655' => 1.15, '2698' => 1.15, '2699' => 1.15,
        '2700' => 1.15, '2701' => 1.15, '2703' => 1.15, '2953' => 1.15,
        '2992' => 1.15, '2427' => 1.15, '2431' => 1.15, '3004' => 1.15,
        '2438' => 1.15, '2440' => 1.15, '2441' => 1.15, '2735' => 1.15,
        '2736' => 1.15, '2952' => 1.15, '2444' => 1.15, '2445' => 1.15,
        '2446' => 1.15, '2447' => 1.15, '2448' => 1.15, '3476' => 1.15,
        '2451' => 1.15, '2452' => 1.15, '2453' => 1.15, '2457' => 1.15,
        '2459' => 1.15, '2461' => 1.15, '2463' => 1.15, '2466' => 1.15,
        '2651' => 1.15, '2903' => 1.15, '3180' => 1.15, '3181' => 1.15,
        '3182' => 1.15, '3186' => 1.15, '3187' => 1.15, '3188' => 1.15,
        '3205' => 1.15, '3206' => 1.15, '3208' => 1.15, '3209' => 1.15,
        '3210' => 1.15, '3211' => 1.15, '2413' => 1.15, '2414' => 1.15,
        '2707' => 1.15, '3003' => 1.15, '3423' => 1.15, '3424' => 1.15,
        '3426' => 1.15, '3427' => 1.15, '3428' => 1.15, '3429' => 1.15,
        '3430' => 1.15, '3431' => 1.15, '3432' => 1.15, '2709' => 1.15,
        '2710' => 1.15, '2711' => 1.15, '2712' => 1.15, '2713' => 1.15,
        '2714' => 1.15, '2715' => 1.15, '2716' => 1.15, '2717' => 1.15,
        '2718' => 1.15, '2719' => 1.15, '2720' => 1.15, '2721' => 1.15,
        '2722' => 1.15, '2723' => 1.15, '2724' => 1.15, '2958' => 1.15,
        '2959' => 1.15
    ];

    // Define multipliers for prices 30 or more
    $multipliers_greater_than_30 = [
        '2399,24' => 1.15, '2399,2435' => 1.15, '2399,2443' => 1.15, '2399,2468' => 1.15,
        '2399,2725' => 1.15, '2401' => 1.15, '2402' => 1.15, '2404' => 1.15,
        '2408' => 1.15, '2419' => 1.15, '2420' => 1.15, '2421' => 1.15,
        '2633' => 1.15, '2655' => 1.15, '2698' => 1.15, '2699' => 1.15,
        '2700' => 1.15, '2701' => 1.15, '2703' => 1.15, '2953' => 1.15,
        '2992' => 1.15, '2427' => 1.15, '2431' => 1.15, '3004' => 1.15,
        '2438' => 1.15, '2440' => 1.15, '2441' => 1.15, '2735' => 1.15,
        '2736' => 1.15, '2952' => 1.15, '2444' => 1.15, '2445' => 1.15,
        '2446' => 1.15, '2447' => 1.15, '2448' => 1.15, '3476' => 1.15,
        '2451' => 1.15, '2452' => 1.15, '2453' => 1.15, '2457' => 1.15,
        '2459' => 1.15, '2461' => 1.15, '2463' => 1.15, '2466' => 1.15,
        '2651' => 1.15, '2903' => 1.15, '3180' => 1.15, '3181' => 1.15,
        '3182' => 1.15, '3186' => 1.15, '3187' => 1.15, '3188' => 1.15,
        '3205' => 1.15, '3206' => 1.15, '3208' => 1.15, '3209' => 1.15,
        '3210' => 1.15, '3211' => 1.15, '2413' => 1.15, '2414' => 1.15,
        '2707' => 1.15, '3003' => 1.15, '3423' => 1.15, '3424' => 1.15,
        '3426' => 1.15, '3427' => 1.15, '3428' => 1.15, '3429' => 1.15,
        '3430' => 1.15, '3431' => 1.15, '3432' => 1.15, '2709' => 1.15,
        '2710' => 1.15, '2711' => 1.15, '2712' => 1.15, '2713' => 1.15,
        '2714' => 1.15, '2715' => 1.15, '2716' => 1.15, '2717' => 1.15,
        '2718' => 1.15, '2719' => 1.15, '2720' => 1.15, '2721' => 1.15,
        '2722' => 1.15, '2723' => 1.15, '2724' => 1.15, '2958' => 1.15,
        '2959' => 1.15
    ];

    // Initial category-based multiplier
    $multiplier = 1.15; // Default multiplier if no category matches
    if ($price < 30) {
        foreach ($multipliers_less_than_30 as $cat_id => $cat_multiplier) {
            if (strpos($category, $cat_id) !== false) {
                $multiplier = $cat_multiplier;
                break;
            }
        }
    } else {
        foreach ($multipliers_greater_than_30 as $cat_id => $cat_multiplier) {
            if (strpos($category, $cat_id) !== false) {
                $multiplier = $cat_multiplier;
                break;
            }
        }
    }
    $price *= $multiplier;

    // Calculate dimensional weight based on dimensions
    $dimensional_weight = ($width * $height * $depth) / 5000;
    
    // Choose the larger weight between actual weight and calculated dimensional weight
    $final_weight = max($weight, $dimensional_weight);

    // Apply additional multiplier based on final weight
    if ($final_weight <= 9.99) $price *= 1.154;
    elseif ($final_weight <= 19.99) $price *= 1.152;
    elseif ($final_weight <= 29.99) $price *= 1.150;
    elseif ($final_weight <= 39.99) $price *= 1.148;
    elseif ($final_weight <= 49.99) $price *= 1.146;
    elseif ($final_weight <= 59.99) $price *= 1.144;
    elseif ($final_weight <= 69.99) $price *= 1.142;
    elseif ($final_weight <= 79.99) $price *= 1.140;
    elseif ($final_weight <= 89.99) $price *= 1.138;
    elseif ($final_weight <= 99.99) $price *= 1.136;
    elseif ($final_weight <= 109.99) $price *= 1.134;
    elseif ($final_weight <= 119.99) $price *= 1.132;
    elseif ($final_weight <= 129.99) $price *= 1.130;
    elseif ($final_weight <= 139.99) $price *= 1.128;
    elseif ($final_weight <= 149.99) $price *= 1.126;
    elseif ($final_weight <= 159.99) $price *= 1.124;
    elseif ($final_weight <= 169.99) $price *= 1.122;
    elseif ($final_weight <= 179.99) $price *= 1.120;
    elseif ($final_weight <= 189.99) $price *= 1.118;
    elseif ($final_weight <= 199.99) $price *= 1.116;
    elseif ($final_weight <= 209.99) $price *= 1.114;
    elseif ($final_weight <= 219.99) $price *= 1.112;
    elseif ($final_weight <= 229.99) $price *= 1.110;
    elseif ($final_weight <= 239.99) $price *= 1.108;
    elseif ($final_weight <= 399.99) $price *= 1.106;

    // Return the final calculated price
    return $price;
}

// BIGBUY-PROSFORES-EUKAIRIES-CT
function final_price_ct($price, $category, $width, $height, $depth, $weight) {
    // Convert the category field to a string if it’s not already
    $category = (string)$category;

    // Define multipliers for prices less than 30
    $multipliers_less_than_30 = [
       '2399,24' => 1.15, '2399,2435' => 1.15, '2399,2443' => 1.15, '2399,2468' => 1.15,
        '2399,2725' => 1.15, '2401' => 1.15, '2402' => 1.15, '2404' => 1.15,
        '2408' => 1.15, '2419' => 1.15, '2420' => 1.15, '2421' => 1.15,
        '2633' => 1.15, '2655' => 1.15, '2698' => 1.15, '2699' => 1.15,
        '2700' => 1.15, '2701' => 1.15, '2703' => 1.15, '2953' => 1.15,
        '2992' => 1.15, '2427' => 1.15, '2431' => 1.15, '3004' => 1.15,
        '2438' => 1.15, '2440' => 1.15, '2441' => 1.15, '2735' => 1.15,
        '2736' => 1.15, '2952' => 1.15, '2444' => 1.15, '2445' => 1.15,
        '2446' => 1.15, '2447' => 1.15, '2448' => 1.15, '3476' => 1.15,
        '2451' => 1.15, '2452' => 1.15, '2453' => 1.15, '2457' => 1.15,
        '2459' => 1.15, '2461' => 1.15, '2463' => 1.15, '2466' => 1.15,
        '2651' => 1.15, '2903' => 1.15, '3180' => 1.15, '3181' => 1.15,
        '3182' => 1.15, '3186' => 1.15, '3187' => 1.15, '3188' => 1.15,
        '3205' => 1.15, '3206' => 1.15, '3208' => 1.15, '3209' => 1.15,
        '3210' => 1.15, '3211' => 1.15, '2413' => 1.15, '2414' => 1.15,
        '2707' => 1.15, '3003' => 1.15, '3423' => 1.15, '3424' => 1.15,
        '3426' => 1.15, '3427' => 1.15, '3428' => 1.15, '3429' => 1.15,
        '3430' => 1.15, '3431' => 1.15, '3432' => 1.15, '2709' => 1.15,
        '2710' => 1.15, '2711' => 1.15, '2712' => 1.15, '2713' => 1.15,
        '2714' => 1.15, '2715' => 1.15, '2716' => 1.15, '2717' => 1.15,
        '2718' => 1.15, '2719' => 1.15, '2720' => 1.15, '2721' => 1.15,
        '2722' => 1.15, '2723' => 1.15, '2724' => 1.15, '2958' => 1.15,
        '2959' => 1.15
    ];

    // Define multipliers for prices 30 or more
    $multipliers_greater_than_30 = [
        '2399,24' => 1.15, '2399,2435' => 1.15, '2399,2443' => 1.15, '2399,2468' => 1.15,
        '2399,2725' => 1.15, '2401' => 1.15, '2402' => 1.15, '2404' => 1.15,
        '2408' => 1.15, '2419' => 1.15, '2420' => 1.15, '2421' => 1.15,
        '2633' => 1.15, '2655' => 1.15, '2698' => 1.15, '2699' => 1.15,
        '2700' => 1.15, '2701' => 1.15, '2703' => 1.15, '2953' => 1.15,
        '2992' => 1.15, '2427' => 1.15, '2431' => 1.15, '3004' => 1.15,
        '2438' => 1.15, '2440' => 1.15, '2441' => 1.15, '2735' => 1.15,
        '2736' => 1.15, '2952' => 1.15, '2444' => 1.15, '2445' => 1.15,
        '2446' => 1.15, '2447' => 1.15, '2448' => 1.15, '3476' => 1.15,
        '2451' => 1.15, '2452' => 1.15, '2453' => 1.15, '2457' => 1.15,
        '2459' => 1.15, '2461' => 1.15, '2463' => 1.15, '2466' => 1.15,
        '2651' => 1.15, '2903' => 1.15, '3180' => 1.15, '3181' => 1.15,
        '3182' => 1.15, '3186' => 1.15, '3187' => 1.15, '3188' => 1.15,
        '3205' => 1.15, '3206' => 1.15, '3208' => 1.15, '3209' => 1.15,
        '3210' => 1.15, '3211' => 1.15, '2413' => 1.15, '2414' => 1.15,
        '2707' => 1.15, '3003' => 1.15, '3423' => 1.15, '3424' => 1.15,
        '3426' => 1.15, '3427' => 1.15, '3428' => 1.15, '3429' => 1.15,
        '3430' => 1.15, '3431' => 1.15, '3432' => 1.15, '2709' => 1.15,
        '2710' => 1.15, '2711' => 1.15, '2712' => 1.15, '2713' => 1.15,
        '2714' => 1.15, '2715' => 1.15, '2716' => 1.15, '2717' => 1.15,
        '2718' => 1.15, '2719' => 1.15, '2720' => 1.15, '2721' => 1.15,
        '2722' => 1.15, '2723' => 1.15, '2724' => 1.15, '2958' => 1.15,
        '2959' => 1.15
    ];

    // Initial category-based multiplier
    $multiplier = 1.15; // Default multiplier if no category matches
    if ($price < 30) {
        foreach ($multipliers_less_than_30 as $cat_id => $cat_multiplier) {
            if (strpos($category, $cat_id) !== false) {
                $multiplier = $cat_multiplier;
                break;
            }
        }
    } else {
        foreach ($multipliers_greater_than_30 as $cat_id => $cat_multiplier) {
            if (strpos($category, $cat_id) !== false) {
                $multiplier = $cat_multiplier;
                break;
            }
        }
    }
    $price *= $multiplier;

    // Calculate dimensional weight based on dimensions
    $dimensional_weight = ($width * $height * $depth) / 5000;
    
    // Choose the larger weight between actual weight and calculated dimensional weight
    $final_weight = max($weight, $dimensional_weight);

    // Apply additional multiplier based on final weight
    if ($final_weight <= 9.99) $price *= 1.154;
    elseif ($final_weight <= 19.99) $price *= 1.152;
    elseif ($final_weight <= 29.99) $price *= 1.150;
    elseif ($final_weight <= 39.99) $price *= 1.148;
    elseif ($final_weight <= 49.99) $price *= 1.146;
    elseif ($final_weight <= 59.99) $price *= 1.144;
    elseif ($final_weight <= 69.99) $price *= 1.142;
    elseif ($final_weight <= 79.99) $price *= 1.140;
    elseif ($final_weight <= 89.99) $price *= 1.138;
    elseif ($final_weight <= 99.99) $price *= 1.136;
    elseif ($final_weight <= 109.99) $price *= 1.134;
    elseif ($final_weight <= 119.99) $price *= 1.132;
    elseif ($final_weight <= 129.99) $price *= 1.130;
    elseif ($final_weight <= 139.99) $price *= 1.128;
    elseif ($final_weight <= 149.99) $price *= 1.126;
    elseif ($final_weight <= 159.99) $price *= 1.124;
    elseif ($final_weight <= 169.99) $price *= 1.122;
    elseif ($final_weight <= 179.99) $price *= 1.120;
    elseif ($final_weight <= 189.99) $price *= 1.118;
    elseif ($final_weight <= 199.99) $price *= 1.116;
    elseif ($final_weight <= 209.99) $price *= 1.114;
    elseif ($final_weight <= 219.99) $price *= 1.112;
    elseif ($final_weight <= 229.99) $price *= 1.110;
    elseif ($final_weight <= 239.99) $price *= 1.108;
    elseif ($final_weight <= 399.99) $price *= 1.106;

    // Return the final calculated price
    return $price;
}

// BIGBUY-YGEIA-OMORFIA-CU
function final_price_cu($price, $category, $width, $height, $depth, $weight) {
    // Convert the category field to a string if it’s not already
    $category = (string)$category;

    // Define multipliers for prices less than 30
    $multipliers_less_than_30 = [
       '2399,24' => 1.15, '2399,2435' => 1.15, '2399,2443' => 1.15, '2399,2468' => 1.15,
        '2399,2725' => 1.15, '2401' => 1.15, '2402' => 1.15, '2404' => 1.15,
        '2408' => 1.15, '2419' => 1.15, '2420' => 1.15, '2421' => 1.15,
        '2633' => 1.15, '2655' => 1.15, '2698' => 1.15, '2699' => 1.15,
        '2700' => 1.15, '2701' => 1.15, '2703' => 1.15, '2953' => 1.15,
        '2992' => 1.15, '2427' => 1.15, '2431' => 1.15, '3004' => 1.15,
        '2438' => 1.15, '2440' => 1.15, '2441' => 1.15, '2735' => 1.15,
        '2736' => 1.15, '2952' => 1.15, '2444' => 1.15, '2445' => 1.15,
        '2446' => 1.15, '2447' => 1.15, '2448' => 1.15, '3476' => 1.15,
        '2451' => 1.15, '2452' => 1.15, '2453' => 1.15, '2457' => 1.15,
        '2459' => 1.15, '2461' => 1.15, '2463' => 1.15, '2466' => 1.15,
        '2651' => 1.15, '2903' => 1.15, '3180' => 1.15, '3181' => 1.15,
        '3182' => 1.15, '3186' => 1.15, '3187' => 1.15, '3188' => 1.15,
        '3205' => 1.15, '3206' => 1.15, '3208' => 1.15, '3209' => 1.15,
        '3210' => 1.15, '3211' => 1.15, '2413' => 1.15, '2414' => 1.15,
        '2707' => 1.15, '3003' => 1.15, '3423' => 1.15, '3424' => 1.15,
        '3426' => 1.15, '3427' => 1.15, '3428' => 1.15, '3429' => 1.15,
        '3430' => 1.15, '3431' => 1.15, '3432' => 1.15, '2709' => 1.15,
        '2710' => 1.15, '2711' => 1.15, '2712' => 1.15, '2713' => 1.15,
        '2714' => 1.15, '2715' => 1.15, '2716' => 1.15, '2717' => 1.15,
        '2718' => 1.15, '2719' => 1.15, '2720' => 1.15, '2721' => 1.15,
        '2722' => 1.15, '2723' => 1.15, '2724' => 1.15, '2958' => 1.15,
        '2959' => 1.15
    ];

    // Define multipliers for prices 30 or more
    $multipliers_greater_than_30 = [
        '2399,24' => 1.15, '2399,2435' => 1.15, '2399,2443' => 1.15, '2399,2468' => 1.15,
        '2399,2725' => 1.15, '2401' => 1.15, '2402' => 1.15, '2404' => 1.15,
        '2408' => 1.15, '2419' => 1.15, '2420' => 1.15, '2421' => 1.15,
        '2633' => 1.15, '2655' => 1.15, '2698' => 1.15, '2699' => 1.15,
        '2700' => 1.15, '2701' => 1.15, '2703' => 1.15, '2953' => 1.15,
        '2992' => 1.15, '2427' => 1.15, '2431' => 1.15, '3004' => 1.15,
        '2438' => 1.15, '2440' => 1.15, '2441' => 1.15, '2735' => 1.15,
        '2736' => 1.15, '2952' => 1.15, '2444' => 1.15, '2445' => 1.15,
        '2446' => 1.15, '2447' => 1.15, '2448' => 1.15, '3476' => 1.15,
        '2451' => 1.15, '2452' => 1.15, '2453' => 1.15, '2457' => 1.15,
        '2459' => 1.15, '2461' => 1.15, '2463' => 1.15, '2466' => 1.15,
        '2651' => 1.15, '2903' => 1.15, '3180' => 1.15, '3181' => 1.15,
        '3182' => 1.15, '3186' => 1.15, '3187' => 1.15, '3188' => 1.15,
        '3205' => 1.15, '3206' => 1.15, '3208' => 1.15, '3209' => 1.15,
        '3210' => 1.15, '3211' => 1.15, '2413' => 1.15, '2414' => 1.15,
        '2707' => 1.15, '3003' => 1.15, '3423' => 1.15, '3424' => 1.15,
        '3426' => 1.15, '3427' => 1.15, '3428' => 1.15, '3429' => 1.15,
        '3430' => 1.15, '3431' => 1.15, '3432' => 1.15, '2709' => 1.15,
        '2710' => 1.15, '2711' => 1.15, '2712' => 1.15, '2713' => 1.15,
        '2714' => 1.15, '2715' => 1.15, '2716' => 1.15, '2717' => 1.15,
        '2718' => 1.15, '2719' => 1.15, '2720' => 1.15, '2721' => 1.15,
        '2722' => 1.15, '2723' => 1.15, '2724' => 1.15, '2958' => 1.15,
        '2959' => 1.15
    ];

    // Initial category-based multiplier
    $multiplier = 1.15; // Default multiplier if no category matches
    if ($price < 30) {
        foreach ($multipliers_less_than_30 as $cat_id => $cat_multiplier) {
            if (strpos($category, $cat_id) !== false) {
                $multiplier = $cat_multiplier;
                break;
            }
        }
    } else {
        foreach ($multipliers_greater_than_30 as $cat_id => $cat_multiplier) {
            if (strpos($category, $cat_id) !== false) {
                $multiplier = $cat_multiplier;
                break;
            }
        }
    }
    $price *= $multiplier;

    // Calculate dimensional weight based on dimensions
    $dimensional_weight = ($width * $height * $depth) / 5000;
    
    // Choose the larger weight between actual weight and calculated dimensional weight
    $final_weight = max($weight, $dimensional_weight);

    // Apply additional multiplier based on final weight
    if ($final_weight <= 9.99) $price *= 1.154;
    elseif ($final_weight <= 19.99) $price *= 1.152;
    elseif ($final_weight <= 29.99) $price *= 1.150;
    elseif ($final_weight <= 39.99) $price *= 1.148;
    elseif ($final_weight <= 49.99) $price *= 1.146;
    elseif ($final_weight <= 59.99) $price *= 1.144;
    elseif ($final_weight <= 69.99) $price *= 1.142;
    elseif ($final_weight <= 79.99) $price *= 1.140;
    elseif ($final_weight <= 89.99) $price *= 1.138;
    elseif ($final_weight <= 99.99) $price *= 1.136;
    elseif ($final_weight <= 109.99) $price *= 1.134;
    elseif ($final_weight <= 119.99) $price *= 1.132;
    elseif ($final_weight <= 129.99) $price *= 1.130;
    elseif ($final_weight <= 139.99) $price *= 1.128;
    elseif ($final_weight <= 149.99) $price *= 1.126;
    elseif ($final_weight <= 159.99) $price *= 1.124;
    elseif ($final_weight <= 169.99) $price *= 1.122;
    elseif ($final_weight <= 179.99) $price *= 1.120;
    elseif ($final_weight <= 189.99) $price *= 1.118;
    elseif ($final_weight <= 199.99) $price *= 1.116;
    elseif ($final_weight <= 209.99) $price *= 1.114;
    elseif ($final_weight <= 219.99) $price *= 1.112;
    elseif ($final_weight <= 229.99) $price *= 1.110;
    elseif ($final_weight <= 239.99) $price *= 1.108;
    elseif ($final_weight <= 399.99) $price *= 1.106;

    // Return the final calculated price
    return $price;
}

// BIGBUY-KOUZINA-GOURMET-CV
function final_price_cv($price, $category, $width, $height, $depth, $weight) {
    // Convert the category field to a string if it’s not already
    $category = (string)$category;

    // Define multipliers for prices less than 30
    $multipliers_less_than_30 = [
       '2399,24' => 1.15, '2399,2435' => 1.15, '2399,2443' => 1.15, '2399,2468' => 1.15,
        '2399,2725' => 1.15, '2401' => 1.15, '2402' => 1.15, '2404' => 1.15,
        '2408' => 1.15, '2419' => 1.15, '2420' => 1.15, '2421' => 1.15,
        '2633' => 1.15, '2655' => 1.15, '2698' => 1.15, '2699' => 1.15,
        '2700' => 1.15, '2701' => 1.15, '2703' => 1.15, '2953' => 1.15,
        '2992' => 1.15, '2427' => 1.15, '2431' => 1.15, '3004' => 1.15,
        '2438' => 1.15, '2440' => 1.15, '2441' => 1.15, '2735' => 1.15,
        '2736' => 1.15, '2952' => 1.15, '2444' => 1.15, '2445' => 1.15,
        '2446' => 1.15, '2447' => 1.15, '2448' => 1.15, '3476' => 1.15,
        '2451' => 1.15, '2452' => 1.15, '2453' => 1.15, '2457' => 1.15,
        '2459' => 1.15, '2461' => 1.15, '2463' => 1.15, '2466' => 1.15,
        '2651' => 1.15, '2903' => 1.15, '3180' => 1.15, '3181' => 1.15,
        '3182' => 1.15, '3186' => 1.15, '3187' => 1.15, '3188' => 1.15,
        '3205' => 1.15, '3206' => 1.15, '3208' => 1.15, '3209' => 1.15,
        '3210' => 1.15, '3211' => 1.15, '2413' => 1.15, '2414' => 1.15,
        '2707' => 1.15, '3003' => 1.15, '3423' => 1.15, '3424' => 1.15,
        '3426' => 1.15, '3427' => 1.15, '3428' => 1.15, '3429' => 1.15,
        '3430' => 1.15, '3431' => 1.15, '3432' => 1.15, '2709' => 1.15,
        '2710' => 1.15, '2711' => 1.15, '2712' => 1.15, '2713' => 1.15,
        '2714' => 1.15, '2715' => 1.15, '2716' => 1.15, '2717' => 1.15,
        '2718' => 1.15, '2719' => 1.15, '2720' => 1.15, '2721' => 1.15,
        '2722' => 1.15, '2723' => 1.15, '2724' => 1.15, '2958' => 1.15,
        '2959' => 1.15
    ];

    // Define multipliers for prices 30 or more
    $multipliers_greater_than_30 = [
        '2399,24' => 1.15, '2399,2435' => 1.15, '2399,2443' => 1.15, '2399,2468' => 1.15,
        '2399,2725' => 1.15, '2401' => 1.15, '2402' => 1.15, '2404' => 1.15,
        '2408' => 1.15, '2419' => 1.15, '2420' => 1.15, '2421' => 1.15,
        '2633' => 1.15, '2655' => 1.15, '2698' => 1.15, '2699' => 1.15,
        '2700' => 1.15, '2701' => 1.15, '2703' => 1.15, '2953' => 1.15,
        '2992' => 1.15, '2427' => 1.15, '2431' => 1.15, '3004' => 1.15,
        '2438' => 1.15, '2440' => 1.15, '2441' => 1.15, '2735' => 1.15,
        '2736' => 1.15, '2952' => 1.15, '2444' => 1.15, '2445' => 1.15,
        '2446' => 1.15, '2447' => 1.15, '2448' => 1.15, '3476' => 1.15,
        '2451' => 1.15, '2452' => 1.15, '2453' => 1.15, '2457' => 1.15,
        '2459' => 1.15, '2461' => 1.15, '2463' => 1.15, '2466' => 1.15,
        '2651' => 1.15, '2903' => 1.15, '3180' => 1.15, '3181' => 1.15,
        '3182' => 1.15, '3186' => 1.15, '3187' => 1.15, '3188' => 1.15,
        '3205' => 1.15, '3206' => 1.15, '3208' => 1.15, '3209' => 1.15,
        '3210' => 1.15, '3211' => 1.15, '2413' => 1.15, '2414' => 1.15,
        '2707' => 1.15, '3003' => 1.15, '3423' => 1.15, '3424' => 1.15,
        '3426' => 1.15, '3427' => 1.15, '3428' => 1.15, '3429' => 1.15,
        '3430' => 1.15, '3431' => 1.15, '3432' => 1.15, '2709' => 1.15,
        '2710' => 1.15, '2711' => 1.15, '2712' => 1.15, '2713' => 1.15,
        '2714' => 1.15, '2715' => 1.15, '2716' => 1.15, '2717' => 1.15,
        '2718' => 1.15, '2719' => 1.15, '2720' => 1.15, '2721' => 1.15,
        '2722' => 1.15, '2723' => 1.15, '2724' => 1.15, '2958' => 1.15,
        '2959' => 1.15
    ];

    // Initial category-based multiplier
    $multiplier = 1.15; // Default multiplier if no category matches
    if ($price < 30) {
        foreach ($multipliers_less_than_30 as $cat_id => $cat_multiplier) {
            if (strpos($category, $cat_id) !== false) {
                $multiplier = $cat_multiplier;
                break;
            }
        }
    } else {
        foreach ($multipliers_greater_than_30 as $cat_id => $cat_multiplier) {
            if (strpos($category, $cat_id) !== false) {
                $multiplier = $cat_multiplier;
                break;
            }
        }
    }
    $price *= $multiplier;

    // Calculate dimensional weight based on dimensions
    $dimensional_weight = ($width * $height * $depth) / 5000;
    
    // Choose the larger weight between actual weight and calculated dimensional weight
    $final_weight = max($weight, $dimensional_weight);

    // Apply additional multiplier based on final weight
    if ($final_weight <= 9.99) $price *= 1.154;
    elseif ($final_weight <= 19.99) $price *= 1.152;
    elseif ($final_weight <= 29.99) $price *= 1.150;
    elseif ($final_weight <= 39.99) $price *= 1.148;
    elseif ($final_weight <= 49.99) $price *= 1.146;
    elseif ($final_weight <= 59.99) $price *= 1.144;
    elseif ($final_weight <= 69.99) $price *= 1.142;
    elseif ($final_weight <= 79.99) $price *= 1.140;
    elseif ($final_weight <= 89.99) $price *= 1.138;
    elseif ($final_weight <= 99.99) $price *= 1.136;
    elseif ($final_weight <= 109.99) $price *= 1.134;
    elseif ($final_weight <= 119.99) $price *= 1.132;
    elseif ($final_weight <= 129.99) $price *= 1.130;
    elseif ($final_weight <= 139.99) $price *= 1.128;
    elseif ($final_weight <= 149.99) $price *= 1.126;
    elseif ($final_weight <= 159.99) $price *= 1.124;
    elseif ($final_weight <= 169.99) $price *= 1.122;
    elseif ($final_weight <= 179.99) $price *= 1.120;
    elseif ($final_weight <= 189.99) $price *= 1.118;
    elseif ($final_weight <= 199.99) $price *= 1.116;
    elseif ($final_weight <= 209.99) $price *= 1.114;
    elseif ($final_weight <= 219.99) $price *= 1.112;
    elseif ($final_weight <= 229.99) $price *= 1.110;
    elseif ($final_weight <= 239.99) $price *= 1.108;
    elseif ($final_weight <= 399.99) $price *= 1.106;

    // Return the final calculated price
    return $price;
}

// BIGBUY-ATHLITISMOS-FITNESS-CW
function final_price_cw($price, $category, $width, $height, $depth, $weight) {
    // Convert the category field to a string if it’s not already
    $category = (string)$category;

    // Define multipliers for prices less than 30
    $multipliers_less_than_30 = [
       '2399,24' => 1.15, '2399,2435' => 1.15, '2399,2443' => 1.15, '2399,2468' => 1.15,
        '2399,2725' => 1.15, '2401' => 1.15, '2402' => 1.15, '2404' => 1.15,
        '2408' => 1.15, '2419' => 1.15, '2420' => 1.15, '2421' => 1.15,
        '2633' => 1.15, '2655' => 1.15, '2698' => 1.15, '2699' => 1.15,
        '2700' => 1.15, '2701' => 1.15, '2703' => 1.15, '2953' => 1.15,
        '2992' => 1.15, '2427' => 1.15, '2431' => 1.15, '3004' => 1.15,
        '2438' => 1.15, '2440' => 1.15, '2441' => 1.15, '2735' => 1.15,
        '2736' => 1.15, '2952' => 1.15, '2444' => 1.15, '2445' => 1.15,
        '2446' => 1.15, '2447' => 1.15, '2448' => 1.15, '3476' => 1.15,
        '2451' => 1.15, '2452' => 1.15, '2453' => 1.15, '2457' => 1.15,
        '2459' => 1.15, '2461' => 1.15, '2463' => 1.15, '2466' => 1.15,
        '2651' => 1.15, '2903' => 1.15, '3180' => 1.15, '3181' => 1.15,
        '3182' => 1.15, '3186' => 1.15, '3187' => 1.15, '3188' => 1.15,
        '3205' => 1.15, '3206' => 1.15, '3208' => 1.15, '3209' => 1.15,
        '3210' => 1.15, '3211' => 1.15, '2413' => 1.15, '2414' => 1.15,
        '2707' => 1.15, '3003' => 1.15, '3423' => 1.15, '3424' => 1.15,
        '3426' => 1.15, '3427' => 1.15, '3428' => 1.15, '3429' => 1.15,
        '3430' => 1.15, '3431' => 1.15, '3432' => 1.15, '2709' => 1.15,
        '2710' => 1.15, '2711' => 1.15, '2712' => 1.15, '2713' => 1.15,
        '2714' => 1.15, '2715' => 1.15, '2716' => 1.15, '2717' => 1.15,
        '2718' => 1.15, '2719' => 1.15, '2720' => 1.15, '2721' => 1.15,
        '2722' => 1.15, '2723' => 1.15, '2724' => 1.15, '2958' => 1.15,
        '2959' => 1.15
    ];

    // Define multipliers for prices 30 or more
    $multipliers_greater_than_30 = [
        '2399,24' => 1.15, '2399,2435' => 1.15, '2399,2443' => 1.15, '2399,2468' => 1.15,
        '2399,2725' => 1.15, '2401' => 1.15, '2402' => 1.15, '2404' => 1.15,
        '2408' => 1.15, '2419' => 1.15, '2420' => 1.15, '2421' => 1.15,
        '2633' => 1.15, '2655' => 1.15, '2698' => 1.15, '2699' => 1.15,
        '2700' => 1.15, '2701' => 1.15, '2703' => 1.15, '2953' => 1.15,
        '2992' => 1.15, '2427' => 1.15, '2431' => 1.15, '3004' => 1.15,
        '2438' => 1.15, '2440' => 1.15, '2441' => 1.15, '2735' => 1.15,
        '2736' => 1.15, '2952' => 1.15, '2444' => 1.15, '2445' => 1.15,
        '2446' => 1.15, '2447' => 1.15, '2448' => 1.15, '3476' => 1.15,
        '2451' => 1.15, '2452' => 1.15, '2453' => 1.15, '2457' => 1.15,
        '2459' => 1.15, '2461' => 1.15, '2463' => 1.15, '2466' => 1.15,
        '2651' => 1.15, '2903' => 1.15, '3180' => 1.15, '3181' => 1.15,
        '3182' => 1.15, '3186' => 1.15, '3187' => 1.15, '3188' => 1.15,
        '3205' => 1.15, '3206' => 1.15, '3208' => 1.15, '3209' => 1.15,
        '3210' => 1.15, '3211' => 1.15, '2413' => 1.15, '2414' => 1.15,
        '2707' => 1.15, '3003' => 1.15, '3423' => 1.15, '3424' => 1.15,
        '3426' => 1.15, '3427' => 1.15, '3428' => 1.15, '3429' => 1.15,
        '3430' => 1.15, '3431' => 1.15, '3432' => 1.15, '2709' => 1.15,
        '2710' => 1.15, '2711' => 1.15, '2712' => 1.15, '2713' => 1.15,
        '2714' => 1.15, '2715' => 1.15, '2716' => 1.15, '2717' => 1.15,
        '2718' => 1.15, '2719' => 1.15, '2720' => 1.15, '2721' => 1.15,
        '2722' => 1.15, '2723' => 1.15, '2724' => 1.15, '2958' => 1.15,
        '2959' => 1.15
    ];

    // Initial category-based multiplier
    $multiplier = 1.15; // Default multiplier if no category matches
    if ($price < 30) {
        foreach ($multipliers_less_than_30 as $cat_id => $cat_multiplier) {
            if (strpos($category, $cat_id) !== false) {
                $multiplier = $cat_multiplier;
                break;
            }
        }
    } else {
        foreach ($multipliers_greater_than_30 as $cat_id => $cat_multiplier) {
            if (strpos($category, $cat_id) !== false) {
                $multiplier = $cat_multiplier;
                break;
            }
        }
    }
    $price *= $multiplier;

    // Calculate dimensional weight based on dimensions
    $dimensional_weight = ($width * $height * $depth) / 5000;
    
    // Choose the larger weight between actual weight and calculated dimensional weight
    $final_weight = max($weight, $dimensional_weight);

    // Apply additional multiplier based on final weight
    if ($final_weight <= 9.99) $price *= 1.154;
    elseif ($final_weight <= 19.99) $price *= 1.152;
    elseif ($final_weight <= 29.99) $price *= 1.150;
    elseif ($final_weight <= 39.99) $price *= 1.148;
    elseif ($final_weight <= 49.99) $price *= 1.146;
    elseif ($final_weight <= 59.99) $price *= 1.144;
    elseif ($final_weight <= 69.99) $price *= 1.142;
    elseif ($final_weight <= 79.99) $price *= 1.140;
    elseif ($final_weight <= 89.99) $price *= 1.138;
    elseif ($final_weight <= 99.99) $price *= 1.136;
    elseif ($final_weight <= 109.99) $price *= 1.134;
    elseif ($final_weight <= 119.99) $price *= 1.132;
    elseif ($final_weight <= 129.99) $price *= 1.130;
    elseif ($final_weight <= 139.99) $price *= 1.128;
    elseif ($final_weight <= 149.99) $price *= 1.126;
    elseif ($final_weight <= 159.99) $price *= 1.124;
    elseif ($final_weight <= 169.99) $price *= 1.122;
    elseif ($final_weight <= 179.99) $price *= 1.120;
    elseif ($final_weight <= 189.99) $price *= 1.118;
    elseif ($final_weight <= 199.99) $price *= 1.116;
    elseif ($final_weight <= 209.99) $price *= 1.114;
    elseif ($final_weight <= 219.99) $price *= 1.112;
    elseif ($final_weight <= 229.99) $price *= 1.110;
    elseif ($final_weight <= 239.99) $price *= 1.108;
    elseif ($final_weight <= 399.99) $price *= 1.106;

    // Return the final calculated price
    return $price;
}

// BIGBUY-PAIXNIDIA-KOSTOUMIA-CX
function final_price_cx($price, $category, $width, $height, $depth, $weight) {
    // Convert the category field to a string if it’s not already
    $category = (string)$category;

    // Define multipliers for prices less than 30
    $multipliers_less_than_30 = [
       '2399,24' => 1.15, '2399,2435' => 1.15, '2399,2443' => 1.15, '2399,2468' => 1.15,
        '2399,2725' => 1.15, '2401' => 1.15, '2402' => 1.15, '2404' => 1.15,
        '2408' => 1.15, '2419' => 1.15, '2420' => 1.15, '2421' => 1.15,
        '2633' => 1.15, '2655' => 1.15, '2698' => 1.15, '2699' => 1.15,
        '2700' => 1.15, '2701' => 1.15, '2703' => 1.15, '2953' => 1.15,
        '2992' => 1.15, '2427' => 1.15, '2431' => 1.15, '3004' => 1.15,
        '2438' => 1.15, '2440' => 1.15, '2441' => 1.15, '2735' => 1.15,
        '2736' => 1.15, '2952' => 1.15, '2444' => 1.15, '2445' => 1.15,
        '2446' => 1.15, '2447' => 1.15, '2448' => 1.15, '3476' => 1.15,
        '2451' => 1.15, '2452' => 1.15, '2453' => 1.15, '2457' => 1.15,
        '2459' => 1.15, '2461' => 1.15, '2463' => 1.15, '2466' => 1.15,
        '2651' => 1.15, '2903' => 1.15, '3180' => 1.15, '3181' => 1.15,
        '3182' => 1.15, '3186' => 1.15, '3187' => 1.15, '3188' => 1.15,
        '3205' => 1.15, '3206' => 1.15, '3208' => 1.15, '3209' => 1.15,
        '3210' => 1.15, '3211' => 1.15, '2413' => 1.15, '2414' => 1.15,
        '2707' => 1.15, '3003' => 1.15, '3423' => 1.15, '3424' => 1.15,
        '3426' => 1.15, '3427' => 1.15, '3428' => 1.15, '3429' => 1.15,
        '3430' => 1.15, '3431' => 1.15, '3432' => 1.15, '2709' => 1.15,
        '2710' => 1.15, '2711' => 1.15, '2712' => 1.15, '2713' => 1.15,
        '2714' => 1.15, '2715' => 1.15, '2716' => 1.15, '2717' => 1.15,
        '2718' => 1.15, '2719' => 1.15, '2720' => 1.15, '2721' => 1.15,
        '2722' => 1.15, '2723' => 1.15, '2724' => 1.15, '2958' => 1.15,
        '2959' => 1.15
    ];

    // Define multipliers for prices 30 or more
    $multipliers_greater_than_30 = [
        '2399,24' => 1.15, '2399,2435' => 1.15, '2399,2443' => 1.15, '2399,2468' => 1.15,
        '2399,2725' => 1.15, '2401' => 1.15, '2402' => 1.15, '2404' => 1.15,
        '2408' => 1.15, '2419' => 1.15, '2420' => 1.15, '2421' => 1.15,
        '2633' => 1.15, '2655' => 1.15, '2698' => 1.15, '2699' => 1.15,
        '2700' => 1.15, '2701' => 1.15, '2703' => 1.15, '2953' => 1.15,
        '2992' => 1.15, '2427' => 1.15, '2431' => 1.15, '3004' => 1.15,
        '2438' => 1.15, '2440' => 1.15, '2441' => 1.15, '2735' => 1.15,
        '2736' => 1.15, '2952' => 1.15, '2444' => 1.15, '2445' => 1.15,
        '2446' => 1.15, '2447' => 1.15, '2448' => 1.15, '3476' => 1.15,
        '2451' => 1.15, '2452' => 1.15, '2453' => 1.15, '2457' => 1.15,
        '2459' => 1.15, '2461' => 1.15, '2463' => 1.15, '2466' => 1.15,
        '2651' => 1.15, '2903' => 1.15, '3180' => 1.15, '3181' => 1.15,
        '3182' => 1.15, '3186' => 1.15, '3187' => 1.15, '3188' => 1.15,
        '3205' => 1.15, '3206' => 1.15, '3208' => 1.15, '3209' => 1.15,
        '3210' => 1.15, '3211' => 1.15, '2413' => 1.15, '2414' => 1.15,
        '2707' => 1.15, '3003' => 1.15, '3423' => 1.15, '3424' => 1.15,
        '3426' => 1.15, '3427' => 1.15, '3428' => 1.15, '3429' => 1.15,
        '3430' => 1.15, '3431' => 1.15, '3432' => 1.15, '2709' => 1.15,
        '2710' => 1.15, '2711' => 1.15, '2712' => 1.15, '2713' => 1.15,
        '2714' => 1.15, '2715' => 1.15, '2716' => 1.15, '2717' => 1.15,
        '2718' => 1.15, '2719' => 1.15, '2720' => 1.15, '2721' => 1.15,
        '2722' => 1.15, '2723' => 1.15, '2724' => 1.15, '2958' => 1.15,
        '2959' => 1.15
    ];

    // Initial category-based multiplier
    $multiplier = 1.15; // Default multiplier if no category matches
    if ($price < 30) {
        foreach ($multipliers_less_than_30 as $cat_id => $cat_multiplier) {
            if (strpos($category, $cat_id) !== false) {
                $multiplier = $cat_multiplier;
                break;
            }
        }
    } else {
        foreach ($multipliers_greater_than_30 as $cat_id => $cat_multiplier) {
            if (strpos($category, $cat_id) !== false) {
                $multiplier = $cat_multiplier;
                break;
            }
        }
    }
    $price *= $multiplier;

    // Calculate dimensional weight based on dimensions
    $dimensional_weight = ($width * $height * $depth) / 5000;
    
    // Choose the larger weight between actual weight and calculated dimensional weight
    $final_weight = max($weight, $dimensional_weight);

    // Apply additional multiplier based on final weight
    if ($final_weight <= 9.99) $price *= 1.154;
    elseif ($final_weight <= 19.99) $price *= 1.152;
    elseif ($final_weight <= 29.99) $price *= 1.150;
    elseif ($final_weight <= 39.99) $price *= 1.148;
    elseif ($final_weight <= 49.99) $price *= 1.146;
    elseif ($final_weight <= 59.99) $price *= 1.144;
    elseif ($final_weight <= 69.99) $price *= 1.142;
    elseif ($final_weight <= 79.99) $price *= 1.140;
    elseif ($final_weight <= 89.99) $price *= 1.138;
    elseif ($final_weight <= 99.99) $price *= 1.136;
    elseif ($final_weight <= 109.99) $price *= 1.134;
    elseif ($final_weight <= 119.99) $price *= 1.132;
    elseif ($final_weight <= 129.99) $price *= 1.130;
    elseif ($final_weight <= 139.99) $price *= 1.128;
    elseif ($final_weight <= 149.99) $price *= 1.126;
    elseif ($final_weight <= 159.99) $price *= 1.124;
    elseif ($final_weight <= 169.99) $price *= 1.122;
    elseif ($final_weight <= 179.99) $price *= 1.120;
    elseif ($final_weight <= 189.99) $price *= 1.118;
    elseif ($final_weight <= 199.99) $price *= 1.116;
    elseif ($final_weight <= 209.99) $price *= 1.114;
    elseif ($final_weight <= 219.99) $price *= 1.112;
    elseif ($final_weight <= 229.99) $price *= 1.110;
    elseif ($final_weight <= 239.99) $price *= 1.108;
    elseif ($final_weight <= 399.99) $price *= 1.106;

    // Return the final calculated price
    return $price;
}

// -CY
function final_price_cy($price, $category, $width, $height, $depth, $weight) {
    // Convert the category field to a string if it’s not already
    $category = (string)$category;

    // Define multipliers for prices less than 30
    $multipliers_less_than_30 = [
       '2399,24' => 1.15, '2399,2435' => 1.15, '2399,2443' => 1.15, '2399,2468' => 1.15,
        '2399,2725' => 1.15, '2401' => 1.15, '2402' => 1.15, '2404' => 1.15,
        '2408' => 1.15, '2419' => 1.15, '2420' => 1.15, '2421' => 1.15,
        '2633' => 1.15, '2655' => 1.15, '2698' => 1.15, '2699' => 1.15,
        '2700' => 1.15, '2701' => 1.15, '2703' => 1.15, '2953' => 1.15,
        '2992' => 1.15, '2427' => 1.15, '2431' => 1.15, '3004' => 1.15,
        '2438' => 1.15, '2440' => 1.15, '2441' => 1.15, '2735' => 1.15,
        '2736' => 1.15, '2952' => 1.15, '2444' => 1.15, '2445' => 1.15,
        '2446' => 1.15, '2447' => 1.15, '2448' => 1.15, '3476' => 1.15,
        '2451' => 1.15, '2452' => 1.15, '2453' => 1.15, '2457' => 1.15,
        '2459' => 1.15, '2461' => 1.15, '2463' => 1.15, '2466' => 1.15,
        '2651' => 1.15, '2903' => 1.15, '3180' => 1.15, '3181' => 1.15,
        '3182' => 1.15, '3186' => 1.15, '3187' => 1.15, '3188' => 1.15,
        '3205' => 1.15, '3206' => 1.15, '3208' => 1.15, '3209' => 1.15,
        '3210' => 1.15, '3211' => 1.15, '2413' => 1.15, '2414' => 1.15,
        '2707' => 1.15, '3003' => 1.15, '3423' => 1.15, '3424' => 1.15,
        '3426' => 1.15, '3427' => 1.15, '3428' => 1.15, '3429' => 1.15,
        '3430' => 1.15, '3431' => 1.15, '3432' => 1.15, '2709' => 1.15,
        '2710' => 1.15, '2711' => 1.15, '2712' => 1.15, '2713' => 1.15,
        '2714' => 1.15, '2715' => 1.15, '2716' => 1.15, '2717' => 1.15,
        '2718' => 1.15, '2719' => 1.15, '2720' => 1.15, '2721' => 1.15,
        '2722' => 1.15, '2723' => 1.15, '2724' => 1.15, '2958' => 1.15,
        '2959' => 1.15
    ];

    // Define multipliers for prices 30 or more
    $multipliers_greater_than_30 = [
        '2399,24' => 1.15, '2399,2435' => 1.15, '2399,2443' => 1.15, '2399,2468' => 1.15,
        '2399,2725' => 1.15, '2401' => 1.15, '2402' => 1.15, '2404' => 1.15,
        '2408' => 1.15, '2419' => 1.15, '2420' => 1.15, '2421' => 1.15,
        '2633' => 1.15, '2655' => 1.15, '2698' => 1.15, '2699' => 1.15,
        '2700' => 1.15, '2701' => 1.15, '2703' => 1.15, '2953' => 1.15,
        '2992' => 1.15, '2427' => 1.15, '2431' => 1.15, '3004' => 1.15,
        '2438' => 1.15, '2440' => 1.15, '2441' => 1.15, '2735' => 1.15,
        '2736' => 1.15, '2952' => 1.15, '2444' => 1.15, '2445' => 1.15,
        '2446' => 1.15, '2447' => 1.15, '2448' => 1.15, '3476' => 1.15,
        '2451' => 1.15, '2452' => 1.15, '2453' => 1.15, '2457' => 1.15,
        '2459' => 1.15, '2461' => 1.15, '2463' => 1.15, '2466' => 1.15,
        '2651' => 1.15, '2903' => 1.15, '3180' => 1.15, '3181' => 1.15,
        '3182' => 1.15, '3186' => 1.15, '3187' => 1.15, '3188' => 1.15,
        '3205' => 1.15, '3206' => 1.15, '3208' => 1.15, '3209' => 1.15,
        '3210' => 1.15, '3211' => 1.15, '2413' => 1.15, '2414' => 1.15,
        '2707' => 1.15, '3003' => 1.15, '3423' => 1.15, '3424' => 1.15,
        '3426' => 1.15, '3427' => 1.15, '3428' => 1.15, '3429' => 1.15,
        '3430' => 1.15, '3431' => 1.15, '3432' => 1.15, '2709' => 1.15,
        '2710' => 1.15, '2711' => 1.15, '2712' => 1.15, '2713' => 1.15,
        '2714' => 1.15, '2715' => 1.15, '2716' => 1.15, '2717' => 1.15,
        '2718' => 1.15, '2719' => 1.15, '2720' => 1.15, '2721' => 1.15,
        '2722' => 1.15, '2723' => 1.15, '2724' => 1.15, '2958' => 1.15,
        '2959' => 1.15
    ];

    // Initial category-based multiplier
    $multiplier = 1.15; // Default multiplier if no category matches
    if ($price < 30) {
        foreach ($multipliers_less_than_30 as $cat_id => $cat_multiplier) {
            if (strpos($category, $cat_id) !== false) {
                $multiplier = $cat_multiplier;
                break;
            }
        }
    } else {
        foreach ($multipliers_greater_than_30 as $cat_id => $cat_multiplier) {
            if (strpos($category, $cat_id) !== false) {
                $multiplier = $cat_multiplier;
                break;
            }
        }
    }
    $price *= $multiplier;

    // Calculate dimensional weight based on dimensions
    $dimensional_weight = ($width * $height * $depth) / 5000;
    
    // Choose the larger weight between actual weight and calculated dimensional weight
    $final_weight = max($weight, $dimensional_weight);

    // Apply additional multiplier based on final weight
    if ($final_weight <= 9.99) $price *= 1.154;
    elseif ($final_weight <= 19.99) $price *= 1.152;
    elseif ($final_weight <= 29.99) $price *= 1.150;
    elseif ($final_weight <= 39.99) $price *= 1.148;
    elseif ($final_weight <= 49.99) $price *= 1.146;
    elseif ($final_weight <= 59.99) $price *= 1.144;
    elseif ($final_weight <= 69.99) $price *= 1.142;
    elseif ($final_weight <= 79.99) $price *= 1.140;
    elseif ($final_weight <= 89.99) $price *= 1.138;
    elseif ($final_weight <= 99.99) $price *= 1.136;
    elseif ($final_weight <= 109.99) $price *= 1.134;
    elseif ($final_weight <= 119.99) $price *= 1.132;
    elseif ($final_weight <= 129.99) $price *= 1.130;
    elseif ($final_weight <= 139.99) $price *= 1.128;
    elseif ($final_weight <= 149.99) $price *= 1.126;
    elseif ($final_weight <= 159.99) $price *= 1.124;
    elseif ($final_weight <= 169.99) $price *= 1.122;
    elseif ($final_weight <= 179.99) $price *= 1.120;
    elseif ($final_weight <= 189.99) $price *= 1.118;
    elseif ($final_weight <= 199.99) $price *= 1.116;
    elseif ($final_weight <= 209.99) $price *= 1.114;
    elseif ($final_weight <= 219.99) $price *= 1.112;
    elseif ($final_weight <= 229.99) $price *= 1.110;
    elseif ($final_weight <= 239.99) $price *= 1.108;
    elseif ($final_weight <= 399.99) $price *= 1.106;

    // Return the final calculated price
    return $price;
}

// VIDAXL-CZ
function final_price_cz($product_price) {
    // Convert comma to dot (for European number formatting)
    $product_price = str_replace(",", ".", $product_price);

    // Ensure price is a float
    $product_price = floatval($product_price);

    // Apply the 8% increase with 45 metric condition
    if ($product_price < 45) {
        $increased_price = $product_price * 1.17;  // Increase by 8% for prices below 45
    } else {
        $increased_price = $product_price * 1.17;  // Increase by 8% for prices above 45
    }

    // Return rounded price
    return round($increased_price, 2);
}

// LEFKADITIS-DA
function final_price_da($product_price) {
    // Convert comma to dot (for European number formatting)
    $product_price = str_replace(",", ".", $product_price);

    // Ensure price is a float
    $product_price = floatval($product_price);

    // Apply the 8% increase with 45 metric condition
    if ($product_price < 45) {
        $increased_price = $product_price * 0.85;  // Increase by 8% for prices below 45
    } else {
        $increased_price = $product_price * 0.85;  // Increase by 8% for prices above 45
    }

    // Return rounded price
    return round($increased_price, 2);
}

// KLIKARETO-DB
function final_price_db($product_price) {
    // Convert comma to dot (for European number formatting)
    $product_price = str_replace(",", ".", $product_price);

    // Ensure price is a float
    $product_price = floatval($product_price);

    // Apply the 8% increase with 45 metric condition
    if ($product_price < 45) {
        $increased_price = $product_price * 1.08;  // Increase by 8% for prices below 45
    } else {
        $increased_price = $product_price * 1.08;  // Increase by 8% for prices above 45
    }

    // Return rounded price
    return round($increased_price, 2);
}

// ARTELIBRE-DC
function final_price_dc($product_price, $min_order) {
    // Ensure that the price is treated as a float, and handle localization
    $product_price = str_replace(',', '.', $product_price); // Replace comma with dot if necessary
    $product_price = floatval($product_price); // Ensure it's a float

    // Determine pricing multiplier based on min_order
    if ($min_order == 1) {
        // Original repricing logic
        if ($product_price <= 10) {
            $increased_price = $product_price * 1.05;
        } elseif ($product_price <= 50) {
            $increased_price = $product_price * 1.05;
        } else {
            $increased_price = $product_price * 1.05;
        }
    } else {
        // New repricing logic for min_order > 1
        if ($product_price <= 10) {
            $increased_price = $product_price * 1.05;
        } elseif ($product_price <= 50) {
            $increased_price = $product_price * 1.05;
        } else {
            $increased_price = $product_price * 1.05;
        }
    }
    
    // Multiply by the minimum order quantity (if greater than 1)
    $final_price = $increased_price * $min_order;

    // Remove 24% tax
    $final_price_without_tax = $final_price / 1.24;

    return round($final_price_without_tax, 2); // Round to two decimal places for currency formatting
}

// POLIHOME-DD
function final_price_dd($product_price, $min_order) {
    // Ensure that the price is treated as a float, and handle localization
    $product_price = str_replace(',', '.', $product_price); // Replace comma with dot if necessary
    $product_price = floatval($product_price); // Ensure it's a float

    // Determine pricing multiplier based on min_order
    if ($min_order == 1) {
        // Original repricing logic
        if ($product_price <= 10) {
            $increased_price = $product_price * 1.05;
        } elseif ($product_price <= 50) {
            $increased_price = $product_price * 1.05;
        } else {
            $increased_price = $product_price * 1.05;
        }
    } else {
        // New repricing logic for min_order > 1
        if ($product_price <= 10) {
            $increased_price = $product_price * 1.05;
        } elseif ($product_price <= 50) {
            $increased_price = $product_price * 1.05;
        } else {
            $increased_price = $product_price * 1.05;
        }
    }
    
    // Multiply by the minimum order quantity (if greater than 1)
    $final_price = $increased_price * $min_order;
    
    return round($final_price, 2); // Round to two decimal places for currency formatting
}

// NAUGHTYDOGS-DE


// B2B AMERICAT-DF


// B2BMARKT-DG


// KESKOR-DH


// PETSTEP-DI


// OHMYPET-DJ


?>
