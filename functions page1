<?php
function manuf($xa) {
if  (strpos($xa, 'awei') !==false) {return 'AWEI';}
else if  (strpos($xa, 'ANDOWL') !==false) {return 'ANDOWL';}
else if  (strpos($xa, 'BAOFENG') !==false) {return 'BAOFENG';}
else if  (strpos($xa, 'WEIBO') !==false) {return 'WEIBO';}
else if  (strpos($xa, 'GEMEI') !==false) {return 'GEMEI';}
else if  (strpos($xa, 'KEMEI') !==false) {return 'KEMEI';}

else return 'OEM';
}
function manuf1($xa) {
if  (strpos($xa, 'awei') !==false) {return 'AWEI';}
else if  (strpos($xa, 'ANDOWL') !==false) {return 'ANDOWL';}
else if  (strpos($xa, 'BAOFENG') !==false) {return 'BAOFENG';}
else if  (strpos($xa, 'WEIBO') !==false) {return 'WEIBO';}
else if  (strpos($xa, 'GEMEI') !==false) {return 'GEMEI';}
else if  (strpos($xa, 'KEMEI') !==false) {return 'KEMEI';}

else return 'OEM';
}
function apply_increase($product_price) {
  if ($product_price < 45) {
    $increased_price = $product_price * 1.70;
  } else {
    $increased_price = ($product_price * 1.70)-3;
  }
  return $increased_price;
}
function apply_weight_TS($weight) {
	$true_weight_tsagko = $weight / 1000; 
		return $true_weight_tsagko;
}
function logistic_class($value) {
    if ($value >= 0 && $value <= 2) {
        echo "small";
    } elseif ($value > 2 && $value <= 4) {
        echo "medium";
    } else { 
        echo "large";
    }
}
function apply_increaseTS($product_price) {
    $increased_priceTS = $product_price * 0.98;
  return $increased_priceTS;
}
function mptitle($xa) {
    if (stripos($xa, 'megapap') !== false) {
        $xa = str_ireplace('megapap', '', $xa);
    }

    return $xa;
}
function cog_mp($product_price) {
    $cog_mp = $product_price * 0.60;
  return $cog_mp;
}
function add_suffix_to_another_field_xml($xml_data) {
    // Assuming $xml_data is a SimpleXMLElement object representing the XML data.

    foreach ($xml_data->product as $product) {
        // Check if the SKU element is present and not empty
        if (isset($product->sku) && !empty($product->sku)) {
            // Extract the SKU and suffix
            $sku = (string)$product->sku;
            $suffix = intval(substr($sku, strpos($sku, '-') + 1));

            // Check if a valid suffix is found
            if (!empty($suffix) && is_numeric($suffix)) {
                // Add the same suffix to another field (replace 'another_field' with your actual field name)
                $product->addChild('another_field', (string)$product->another_field . '-' . $suffix);
            }
        }
    }

    return $xml_data;
}


function ca_status($field_value) {
    if ($field_value === 'Y') {
        echo 'Διαθέσιμο από 4 έως 10 ημέρες';
    } else {
        echo 'Μη Διαθέσιμο'; // Show nothing
    }
}
function cb_status($field_value) {
    if ($field_value === 'instock') {
        echo 'Διαθέσιμο από 4 έως 10 ημέρες';
    } else {
        echo 'Μη Διαθέσιμο'; // Show nothing
    }
}
function cc_status($field_value) {
    if ($field_value >= 1 ) {
        echo 'Διαθέσιμο από 1 έως 3 ημέρες';
    } else {
        echo 'Μη Διαθέσιμο'; // Show nothing
    }
}
function cd_status($field_value) {
    if ($field_value >= 1 ) {
        echo 'Διαθέσιμο από 1 έως 3 ημέρες';
    } else {
        echo 'Μη Διαθέσιμο'; // Show nothing
    }
}
function ce_status($field_value) {
    if ($field_value >= 1 ) {
        echo 'Διαθέσιμο από 4 έως 10 ημέρες';
    } else {
        echo 'Μη Διαθέσιμο'; // Show nothing
    }
}
function cf_status($field_value) {
    if ($field_value === 'Σε απόθεμα') {
        echo 'Διαθέσιμο από 4 έως 10 ημέρες';
    } else {
        echo 'Μη Διαθέσιμο'; // Show nothing
    }
}
function cg_status($field_value) {
    if ($field_value >= 1 ) {
        echo 'Διαθέσιμο από 1 έως 3 ημέρες';
    } else {
        echo 'Μη Διαθέσιμο'; // Show nothing
    }
}
function ch_status($field_value) {
    if ($field_value === 'Y') {
        echo 'Διαθέσιμο από 4 έως 10 ημέρες';
    } else {
        echo 'Μη Διαθέσιμο'; // Show nothing
    }
}
function ci_status($field_value) {
    if ($field_value >= 1 ) {
        echo 'Διαθέσιμο από 1 έως 3 ημέρες';
    } else {
        echo 'Μη Διαθέσιμο'; // Show nothing
    }
}
function cj_status($field_value) {
    if ($field_value === 'instock' ) {
        echo 'Διαθέσιμο από 4 έως 10 ημέρες';
    } else {
        echo 'Μη Διαθέσιμο'; // Show nothing
    }
}
function ck_status($field_value) {
    if ($field_value >= 1 ) {
        echo 'Διαθέσιμο από 1 έως 3 ημέρες';
    } else {
        echo 'Μη Διαθέσιμο'; // Show nothing
    }
}
function cl_status($field_value) {
    if ($field_value === 'in stock') {
        echo 'Διαθέσιμο από 4 έως 10 ημέρες';
    } else {
        echo 'Μη Διαθέσιμο'; // Show nothing
    }
}
function cm_status($field_value) {
    if ($field_value === 'Διαθέσιμο') {
        echo 'Διαθέσιμο από 4 έως 10 ημέρες';
    } elseif ($field_value === 'Κατόπιν Παραγγελίας' || $field_value === 'Αναμένεται') {
        echo 'Διαθέσιμο από 10 έως 30 ημέρες';
    } else {
        echo 'Διαθέσιμο από 10 έως 30 ημέρες';
    }
}
function cn_status($field_value) {
    if ($field_value >= 1 ) {
        echo 'Διαθέσιμο από 4 έως 10 ημέρες';
    } else {
        echo 'Μη Διαθέσιμο'; // Show nothing
    }
}
function co_status($field_value) {
    if ($field_value >= 1 ) {
        echo 'Διαθέσιμο από 4 έως 10 ημέρες';
    } else {
        echo 'Μη Διαθέσιμο'; // Show nothing
    }
}
function cp_status($field_value) {
    if ($field_value >= 1 ) {
        echo 'Διαθέσιμο από 4 έως 10 ημέρες';
    } else {
        echo 'Μη Διαθέσιμο'; // Show nothing
    }
}
function cq_status($field_value) {
    if ($field_value >= 1 ) {
        echo 'Διαθέσιμο από 4 έως 10 ημέρες';
    } else {
        echo 'Μη Διαθέσιμο'; // Show nothing
    }
}
function cr_status($field_value) {
    if ($field_value >= 1 ) {
        echo 'Διαθέσιμο από 4 έως 10 ημέρες';
    } else {
        echo 'Μη Διαθέσιμο'; // Show nothing
    }
}
function cs_status($field_value) {
    if ($field_value >= 1 ) {
        echo 'Διαθέσιμο από 4 έως 10 ημέρες';
    } else {
        echo 'Μη Διαθέσιμο'; // Show nothing
    }
}
function ct_status($field_value) {
    if ($field_value >= 1 ) {
        echo 'Διαθέσιμο από 4 έως 10 ημέρες';
    } else {
        echo 'Μη Διαθέσιμο'; // Show nothing
    }
}
function cu_status($field_value) {
    if ($field_value >= 1 ) {
        echo 'Διαθέσιμο από 4 έως 10 ημέρες';
    } else {
        echo 'Μη Διαθέσιμο'; // Show nothing
    }
}
function cv_status($field_value) {
    if ($field_value >= 1 ) {
        echo 'Διαθέσιμο από 4 έως 10 ημέρες';
    } else {
        echo 'Μη Διαθέσιμο'; // Show nothing
    }
}
function cw_status($field_value) {
    if ($field_value >= 1 ) {
        echo 'Διαθέσιμο από 4 έως 10 ημέρες';
    } else {
        echo 'Μη Διαθέσιμο'; // Show nothing
    }
}
function cx_status($field_value) {
    if ($field_value >= 1 ) {
        echo 'Διαθέσιμο από 4 έως 10 ημέρες';
    } else {
        echo 'Μη Διαθέσιμο'; // Show nothing
    }
}
function cy_status($field_value) {
    if ($field_value >= 4 ) {
        echo 'Διαθέσιμο από 4 έως 10 ημέρες';
    } else {
        echo 'Μη Διαθέσιμο'; // Show nothing
    }
}
function cz_status($field_value) {
    if ($field_value >= 4 ) {
        echo 'Διαθέσιμο από 1 έως 3 ημέρες';
    } else {
        echo 'Μη Διαθέσιμο'; // Show nothing
    }
}
function da_status($field_value) {
    if ($field_value >= 4 ) {
        echo 'Διαθέσιμο από 1 έως 3 ημέρες';
    } else {
        echo 'Μη Διαθέσιμο'; // Show nothing
    }
}
function db_status($field_value) {
    if ($field_value >= 1 ) {
        echo 'Διαθέσιμο από 4 έως 10 ημέρες';
    } else {
        echo 'Μη Διαθέσιμο'; // Show nothing
    }
}
function dc_status($field_value) {
    if ($field_value >= 3 ) {
        echo 'Διαθέσιμο από 4 έως 10 ημέρες';
    } else {
        echo 'Μη Διαθέσιμο'; // Show nothing
    }
}
function divide_by_1000($value) {
    // Assuming $value is the amount you want to divide by 1000
    $result = $value / 1000;

    return $result;
}
function cd_stock($field_value) {
    if ($field_value >= 1 ) {
        echo 'yes';
    } else {
        echo 'no'; // Show nothing
    }
}
function cf_stock($field_value) {
    if ($field_value === 'Σε απόθεμα') {
        echo '20';
    } else {
        echo '0'; // Show nothing
    }
}

function convert_weight_function($original_weight) {
    // Remove "Kg" (case-insensitive) from the string
    $weight_without_unit = str_ireplace('Kg', '', $original_weight);

    // Remove non-numeric characters from the string
    $numeric_part = preg_replace('/[^0-9.]/', '', $weight_without_unit);
	
	// Convert the string to a float and multiply by 1000 to get the desired format
    $converted_weight = floatval($numeric_part) * 1000;

    // Do any additional processing if needed

    // Return the numeric part with the original unit
    return $numeric_part . $original_weight;
}
function cost_ca($product_price) {
  if ($product_price < 45) {
    $increased_price = $product_price * 1.04;
  } else {
    $increased_price = $product_price * 1.04;
  }
  return $increased_price;
}
function cost_cb($product_price) {
  if ($product_price < 45) {
    $increased_price = $product_price * 1.04;
  } else {
    $increased_price = $product_price * 1.04;
  }
  return $increased_price;
}
function cost_cc($product_price) {
  if ($product_price < 45) {
    $increased_price = $product_price * 1.04;
  } else {
    $increased_price = $product_price * 1.04;
  }
  return $increased_price;
}
function cost_cd($product_price) {
  if ($product_price < 45) {
    $increased_price = $product_price * 1.04;
  } else {
    $increased_price = $product_price * 1.04;
  }
  return $increased_price;
}
function cost_ce($product_price) {
  if ($product_price < 45) {
    $increased_price = $product_price * 1.04;
  } else {
    $increased_price = $product_price * 1.04;
  }
  return $increased_price;
}
function cost_cf($product_price) {
  if ($product_price < 45) {
    $increased_price = $product_price * 1.04;
  } else {
    $increased_price = $product_price * 1.04;
  }
  return $increased_price;
}
function cost_cg($product_price) {
  if ($product_price < 45) {
    $increased_price = $product_price * 1.04;
  } else {
    $increased_price = $product_price * 1.04;
  }
  return $increased_price;
}
function cost_ch($product_price) {
  if ($product_price < 45) {
    $increased_price = $product_price * 1.04;
  } else {
    $increased_price = $product_price * 1.04;
  }
  return $increased_price;
}
function cost_ci($product_price) {
  if ($product_price < 45) {
    $increased_price = $product_price * 1.04;
  } else {
    $increased_price = $product_price * 1.04;
  }
  return $increased_price;
}
function cost_cj($product_price) {
  if ($product_price < 45) {
    $increased_price = $product_price * 1.04;
  } else {
    $increased_price = $product_price * 1.04;
  }
  return $increased_price;
}
function cost_ck($product_price) {
  if ($product_price < 45) {
    $increased_price = $product_price * 1.04;
  } else {
    $increased_price = $product_price * 1.04;
  }
  return $increased_price;
}
function cost_cl($product_price) {
  if ($product_price < 45) {
    $increased_price = $product_price * 1.04;
  } else {
    $increased_price = $product_price * 1.04;
  }
  return $increased_price;
}
function cost_cm($product_price) {
  if ($product_price < 45) {
    $increased_price = $product_price * 1.04;
  } else {
    $increased_price = $product_price * 1.04;
  }
  return $increased_price;
}
function cost_cn($product_price) {
  if ($product_price < 45) {
    $increased_price = $product_price * 1.04;
  } else {
    $increased_price = $product_price * 1.04;
  }
  return $increased_price;
}
function cost_co($product_price) {
  if ($product_price < 45) {
    $increased_price = $product_price * 1.04;
  } else {
    $increased_price = $product_price * 1.04;
  }
  return $increased_price;
}
function cost_cp($product_price) {
  if ($product_price < 45) {
    $increased_price = $product_price * 1.04;
  } else {
    $increased_price = $product_price * 1.04;
  }
  return $increased_price;
}
function cost_cq($product_price) {
  if ($product_price < 45) {
    $increased_price = $product_price * 1.04;
  } else {
    $increased_price = $product_price * 1.04;
  }
  return $increased_price;
}
function cost_cr($product_price) {
  if ($product_price < 45) {
    $increased_price = $product_price * 1.04;
  } else {
    $increased_price = $product_price * 1.04;
  }
  return $increased_price;
}
function cost_cs($product_price) {
  if ($product_price < 45) {
    $increased_price = $product_price * 1.04;
  } else {
    $increased_price = $product_price * 1.04;
  }
  return $increased_price;
}
function cost_ct($product_price) {
  if ($product_price < 45) {
    $increased_price = $product_price * 1.04;
  } else {
    $increased_price = $product_price * 1.04;
  }
  return $increased_price;
}
function cost_cu($product_price) {
  if ($product_price < 45) {
    $increased_price = $product_price * 1.04;
  } else {
    $increased_price = $product_price * 1.04;
  }
  return $increased_price;
}
function cost_cv($product_price) {
  if ($product_price < 45) {
    $increased_price = $product_price * 1.04;
  } else {
    $increased_price = $product_price * 1.04;
  }
  return $increased_price;
}
function cost_cw($product_price) {
  if ($product_price < 45) {
    $increased_price = $product_price * 1.04;
  } else {
    $increased_price = $product_price * 1.04;
  }
  return $increased_price;
}
function cost_cx($product_price) {
  if ($product_price < 45) {
    $increased_price = $product_price * 1.04;
  } else {
    $increased_price = $product_price * 1.04;
  }
  return $increased_price;
}
function cost_cy($product_price) {
  if ($product_price < 45) {
    $increased_price = $product_price * 1.04;
  } else {
    $increased_price = $product_price * 1.04;
  }
  return $increased_price;
}
function cost_cz($product_price) {
  if ($product_price < 45) {
    $increased_price = $product_price * 1.04;
  } else {
    $increased_price = $product_price * 1.04;
  }
  return $increased_price;
}
function cost_db($product_price) {
  if ($product_price < 45) {
    $increased_price = $product_price * 1.04;
  } else {
    $increased_price = $product_price * 1.04;
  }
  return $increased_price;
}

function final_price_cc($product_price, $min_order) {
    // Ensure that the price is treated as a float, and handle localization
    $product_price = str_replace(',', '.', $product_price); // Replace comma with dot if necessary
    $product_price = floatval($product_price); // Ensure it's a float

    // Determine pricing multiplier based on min_order
    if ($min_order == 1) {
        // Original repricing logic
        if ($product_price <= 10) {
            $increased_price = $product_price * 2.90;
        } elseif ($product_price <= 50) {
            $increased_price = $product_price * 2.50;
        } else {
            $increased_price = $product_price * 2.20;
        }
    } else {
        // New repricing logic for min_order > 1
        if ($product_price <= 10) {
            $increased_price = $product_price * 2.40;
        } elseif ($product_price <= 50) {
            $increased_price = $product_price * 2.20;
        } else {
            $increased_price = $product_price * 2.10;
        }
    }
    
    // Multiply by the minimum order quantity (if greater than 1)
    $final_price = $increased_price * $min_order;
    
    return round($final_price, 2); // Round to two decimal places for currency formatting
}


function final_price_cd($product_price, $min_order) {
    // Ensure that the price is treated as a float, and handle localization
    $product_price = str_replace(',', '.', $product_price); // Replace comma with dot if necessary
    $product_price = floatval($product_price); // Ensure it's a float

    // Determine pricing multiplier based on min_order
    if ($min_order == 1) {
        // Original repricing logic
        if ($product_price <= 10) {
            $increased_price = $product_price * 1;
        } elseif ($product_price <= 50) {
            $increased_price = $product_price * 1;
        } else {
            $increased_price = $product_price * 1;
        }
    } else {
        // New repricing logic for min_order > 1
        if ($product_price <= 10) {
            $increased_price = $product_price * 1;
        } elseif ($product_price <= 50) {
            $increased_price = $product_price * 1;
        } else {
            $increased_price = $product_price * 1;
        }
    }
    
    // Multiply by the minimum order quantity (if greater than 1)
    $final_price = $increased_price * $min_order;
    
    return round($final_price, 2); // Round to two decimal places for currency formatting
}

function final_price_cdd($product_price,$posotita,$mmm) {
    if ($product_price < 10) {
        $increased_price = $product_price * 1.1;
    } elseif ($product_price <= 50) {
        $increased_price = $product_price * 1;
    } else {
        $increased_price = $product_price * 1;
    }

    if ( $mm == 'ΤΕΜ' ) {
        $increased_price = $increased_price * $posotita;
    }
    return $increased_price;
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
function DD_reprice_and_number_convert_to_integer($product_price) {
    // Apply price increase based on the value
    if ($product_price < 45) {
        $increased_price = $product_price * 1.04;  // Increase by 4%
    } else {
        $increased_price = $product_price * 1.04;  // Increase by 4% (same as above, but can be adjusted if needed)
    }

    // Convert the increased price to a float to handle decimals
    $formatted_value = floatval($increased_price);
    
    // If it's a whole number, cast it to an integer
    if ($formatted_value == intval($formatted_value)) {
        return intval($formatted_value); // Return as an integer
    } else {
        // If it's a decimal, format it with a comma
        return str_replace('.', ',', (string)$formatted_value);
    }
}

function co_reprice($price, $category, $width, $height, $depth, $weight) {
    // Convert the category field to a string if it’s not already
    $category = (string)$category;

    // Define multipliers for prices less than 30
    $multipliers_less_than_30 = [
        '2399,24' => 2.20, '2399,2435' => 2.05, '2399,2443' => 2.20, '2399,2468' => 2.30,
        '2399,2725' => 2.20, '2401' => 2.20, '2402' => 2.20, '2404' => 2.20,
        '2408' => 2.99, '2419' => 3.00, '2420' => 2.50, '2421' => 2.50,
        '2633' => 2.30, '2655' => 2.35, '2698' => 2.20, '2699' => 2.20,
        '2700' => 2.35, '2701' => 2.35, '2703' => 2.20, '2953' => 2.80,
        '2992' => 2.40, '2427' => 2.50, '2431' => 2.40, '3004' => 2.20,
        '2438' => 2.20, '2440' => 2.50, '2441' => 2.20, '2735' => 2.20,
        '2736' => 2.30, '2952' => 2.80, '2444' => 2.90, '2445' => 2.30,
        '2446' => 2.50, '2447' => 3.145, '2448' => 3.145, '3476' => 3.145,
        '2451' => 2.40, '2452' => 2.30, '2453' => 2.20, '2457' => 2.40,
        '2459' => 2.40, '2461' => 2.20, '2463' => 2.25, '2466' => 2.20,
        '2651' => 3.80, '2903' => 2.50, '3180' => 2.80, '3181' => 2.50,
        '3182' => 2.80, '3186' => 3.00, '3187' => 3.00, '3188' => 4.00,
        '3205' => 2.20, '3206' => 2.05, '3208' => 2.65, '3209' => 2.15,
        '3210' => 3.00, '3211' => 2.15, '2413' => 3.00, '2414' => 2.40,
        '2707' => 2.50, '3003' => 2.50, '3423' => 2.50, '3424' => 2.50,
        '3426' => 2.50, '3427' => 2.50, '3428' => 2.50, '3429' => 2.50,
        '3430' => 2.50, '3431' => 2.50, '3432' => 2.50, '2709' => 2.50,
        '2710' => 2.15, '2711' => 2.15, '2712' => 2.15, '2713' => 2.20,
        '2714' => 2.20, '2715' => 2.20, '2716' => 2.20, '2717' => 2.20,
        '2718' => 3.00, '2719' => 3.00, '2720' => 3.00, '2721' => 2.90,
        '2722' => 2.90, '2723' => 2.90, '2724' => 2.90, '2958' => 2.30,
        '2959' => 2.30
    ];

    // Define multipliers for prices 30 or more
    $multipliers_greater_than_30 = [
        '2399,24' => 2.15, '2399,2435' => 2.00, '2399,2443' => 2.15, '2399,2468' => 2.25,
        '2399,2725' => 2.18, '2401' => 2.18, '2402' => 2.18, '2404' => 2.18,
        '2408' => 2.90, '2419' => 2.90, '2420' => 2.47, '2421' => 2.47,
        '2633' => 2.28, '2655' => 2.32, '2698' => 2.18, '2699' => 2.18,
        '2700' => 2.32, '2701' => 2.32, '2703' => 2.18, '2953' => 2.76,
        '2992' => 2.34, '2427' => 2.47, '2431' => 2.38, '3004' => 2.18,
        '2438' => 2.18, '2440' => 2.47, '2441' => 2.18, '2735' => 2.18,
        '2736' => 2.28, '2952' => 2.76, '2444' => 2.87, '2445' => 2.24,
        '2446' => 2.46, '2447' => 3.14, '2448' => 3.135, '3476' => 3.135,
        '2451' => 2.38, '2452' => 2.28, '2453' => 2.18, '2457' => 2.37,
        '2459' => 2.37, '2461' => 2.17, '2463' => 2.21, '2466' => 2.17,
        '2651' => 3.77, '2903' => 2.45, '3180' => 2.76, '3181' => 2.46,
        '3182' => 2.76, '3186' => 2.96, '3187' => 2.96, '3188' => 3.90,
        '3205' => 2.18, '3206' => 2.00, '3208' => 2.60, '3209' => 2.10,
        '3210' => 2.95, '3211' => 2.10, '2413' => 2.95, '2414' => 2.35,
        '2707' => 2.46, '3003' => 2.46, '3423' => 2.46, '3424' => 2.46,
        '3426' => 2.46, '3427' => 2.46, '3428' => 2.46, '3429' => 2.46,
        '3430' => 2.46, '3431' => 2.46, '3432' => 2.46, '2709' => 2.46,
        '2710' => 2.12, '2711' => 2.12, '2712' => 2.12, '2713' => 2.16,
        '2714' => 2.16, '2715' => 2.16, '2716' => 2.16, '2717' => 2.16,
        '2718' => 2.946, '2719' => 2.946, '2720' => 2.946, '2721' => 2.846,
        '2722' => 2.846, '2723' => 2.846, '2724' => 2.846, '2958' => 2.25,
        '2959' => 2.25
    ];

    // Initial category-based multiplier
    $multiplier = 2.3; // Default multiplier if no category matches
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
    if ($final_weight <= 9.99) $price *= 2.00;
    elseif ($final_weight <= 19.99) $price *= 2.00;
    elseif ($final_weight <= 29.99) $price *= 1.95;
    elseif ($final_weight <= 39.99) $price *= 1.92;
    elseif ($final_weight <= 49.99) $price *= 1.92;
    elseif ($final_weight <= 59.99) $price *= 1.90;
    elseif ($final_weight <= 69.99) $price *= 1.85;
    elseif ($final_weight <= 79.99) $price *= 1.80;
    elseif ($final_weight <= 89.99) $price *= 1.75;
    elseif ($final_weight <= 99.99) $price *= 1.72;
    elseif ($final_weight <= 109.99) $price *= 1.69;
    elseif ($final_weight <= 119.99) $price *= 1.66;
    elseif ($final_weight <= 129.99) $price *= 1.63;
    elseif ($final_weight <= 139.99) $price *= 1.60;
    elseif ($final_weight <= 149.99) $price *= 1.57;
    elseif ($final_weight <= 159.99) $price *= 1.54;
    elseif ($final_weight <= 169.99) $price *= 1.51;
    elseif ($final_weight <= 179.99) $price *= 1.48;
    elseif ($final_weight <= 189.99) $price *= 1.45;
    elseif ($final_weight <= 199.99) $price *= 1.42;
    elseif ($final_weight <= 209.99) $price *= 1.39;
    elseif ($final_weight <= 219.99) $price *= 1.36;
    elseif ($final_weight <= 229.99) $price *= 1.33;
    elseif ($final_weight <= 239.99) $price *= 1.30;
    elseif ($final_weight <= 399.99) $price *= 1.30;

    // Return the final calculated price
    return $price;
}


function cp_reprice($price, $category, $width, $height, $depth, $weight) {
    // Convert the category field to a string if it’s not already
    $category = (string)$category;

    // Define multipliers for prices less than 30
    $multipliers_less_than_30 = [
        '2575' => 2.10, '2659' => 2.20, '2509' => 2.20, '2510' => 2.20,
        '2511' => 2.20, '3009' => 2.20, '3010' => 2.30, '3011' => 2.30,
        '2513' => 2.20, '2531' => 2.20, '2533' => 2.20, '2534' => 2.20,
        '2536' => 2.20, '2537' => 2.20, '2538' => 2.20, '2539' => 2.20,
        '3189' => 2.20, '3190' => 2.20, '3191' => 2.20, '2549' => 2.20,
        '2550' => 2.20, '2551' => 2.20, '2553' => 2.20, '2891' => 2.20,
        '2892' => 2.20, '3167' => 2.20, '3168' => 2.20, '3169' => 2.20,
        '3171' => 2.20, '2557' => 2.20, '2558' => 2.20, '2560' => 2.20,
        '2562' => 2.20, '2564' => 2.20, '2566' => 2.20, '2569' => 2.20,
        '2900' => 2.20
    ];

    // Define multipliers for prices 30 or more
    $multipliers_greater_than_30 = [
        '2575' => 2.07, '2659' => 2.16, '2509' => 2.16, '2510' => 2.16,
        '2511' => 2.16, '3009' => 2.16, '3010' => 2.26, '3011' => 2.26,
        '2513' => 2.16, '2531' => 2.16, '2533' => 2.16, '2534' => 2.16,
        '2536' => 2.16, '2537' => 2.16, '2538' => 2.16, '2539' => 2.16,
        '3189' => 2.16, '3190' => 2.16, '3191' => 2.16, '2549' => 2.16,
        '2550' => 2.16, '2551' => 2.16, '2553' => 2.16, '2891' => 2.16,
        '2892' => 2.16, '3167' => 2.16, '3168' => 2.16, '3169' => 2.16,
        '3171' => 2.16, '2557' => 2.16, '2558' => 2.16, '2560' => 2.16,
        '2562' => 2.16, '2564' => 2.16, '2566' => 2.16, '2569' => 2.16,
        '2900' => 2.16
    ];

    // Initial category-based multiplier
    $multiplier = 2.3; // Default multiplier if no category matches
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

    // Calculate dimensional weight
    $dimensional_weight = ($width * $height * $depth) / 5000;

    // Choose the larger weight between actual weight and calculated dimensional weight
    $final_weight = max($weight, $dimensional_weight);

    // Apply additional multiplier based on final weight
    if ($final_weight <= 9.99) $price *= 2.00;
    elseif ($final_weight <= 19.99) $price *= 2.00;
    elseif ($final_weight <= 29.99) $price *= 1.95;
    elseif ($final_weight <= 39.99) $price *= 1.92;
    elseif ($final_weight <= 49.99) $price *= 1.92;
    elseif ($final_weight <= 59.99) $price *= 1.90;
    elseif ($final_weight <= 69.99) $price *= 1.85;
    elseif ($final_weight <= 79.99) $price *= 1.80;
    elseif ($final_weight <= 89.99) $price *= 1.75;
    elseif ($final_weight <= 99.99) $price *= 1.72;
    elseif ($final_weight <= 109.99) $price *= 1.69;
    elseif ($final_weight <= 119.99) $price *= 1.66;
    elseif ($final_weight <= 129.99) $price *= 1.63;
    elseif ($final_weight <= 139.99) $price *= 1.60;
    elseif ($final_weight <= 149.99) $price *= 1.57;
    elseif ($final_weight <= 159.99) $price *= 1.54;
    elseif ($final_weight <= 169.99) $price *= 1.51;
    elseif ($final_weight <= 179.99) $price *= 1.48;
    elseif ($final_weight <= 189.99) $price *= 1.45;
    elseif ($final_weight <= 199.99) $price *= 1.42;
    elseif ($final_weight <= 209.99) $price *= 1.39;
    elseif ($final_weight <= 219.99) $price *= 1.36;
    elseif ($final_weight <= 229.99) $price *= 1.33;
    elseif ($final_weight <= 239.99) $price *= 1.30;
    elseif ($final_weight <= 399.99) $price *= 1.30;

    // Return the final calculated price
    return $price;
}



function cq_reprice($price, $category, $width, $height, $depth, $weight) {
    // Convert the category field to a string if it’s not already
    $category = (string)$category;

    // Define multipliers for prices less than 30
    $multipliers_less_than_30 = [
        '2575' => 2.75, '2577' => 2.29, '2580' => 2.29, '2582' => 2.15,
        '2962' => 2.15, '2963' => 3.20, '2964' => 2.10, '2967' => 3.01,
        '2969' => 2.15, '2970' => 2.15, '2971' => 2.15, '2972' => 2.15,
        '2973' => 2.15, '2974' => 2.15, '2975' => 2.15, '2976' => 2.15,
        '2977' => 2.15, '2978' => 2.15, '2980' => 2.30, '2982' => 2.30,
        '2984' => 2.30, '2985' => 2.30, '3370' => 2.30, '3372' => 2.30,
        '3373' => 2.30, '3375' => 2.30, '2588' => 2.50, '2590' => 2.50,
        '2591' => 2.50, '2899' => 2.50, '2966' => 2.50, '2998' => 2.10,
        '2999' => 2.10, '3000' => 2.10, '3001' => 2.10, '2595' => 2.30,
        '2600' => 2.30, '2602' => 2.10, '2604' => 2.30, '2606' => 2.30,
        '2661' => 2.30, '2954' => 2.40, '2994' => 2.20, '2995' => 2.20,
        '2996' => 2.20, '2997' => 2.20
    ];

    $multipliers_greater_than_30 = [
        '2575' => 2.73, '2577' => 2.25, '2580' => 2.25, '2582' => 2.12,
        '2962' => 2.12, '2963' => 3.18, '2964' => 2.07, '2967' => 3.01,
        '2969' => 2.12, '2970' => 2.12, '2971' => 2.12, '2972' => 2.12,
        '2973' => 2.12, '2974' => 2.12, '2975' => 2.12, '2976' => 2.12,
        '2977' => 2.12, '2978' => 2.12, '2980' => 2.27, '2982' => 2.27,
        '2984' => 2.27, '2985' => 2.27, '3370' => 2.27, '3372' => 2.27,
        '3373' => 2.27, '3375' => 2.27, '2588' => 2.47, '2590' => 2.47,
        '2591' => 2.47, '2899' => 2.47, '2966' => 2.47, '2998' => 2.07,
        '2999' => 2.07, '3000' => 2.07, '3001' => 2.07, '2595' => 2.27,
        '2600' => 2.27, '2602' => 2.07, '2604' => 2.27, '2606' => 2.27,
        '2661' => 2.27, '2954' => 2.37, '2994' => 2.17, '2995' => 2.17,
        '2996' => 2.17, '2997' => 2.17
    ];

    // Initial category-based multiplier
    $multiplier = 2.3; // Default multiplier if no category matches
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

    // Calculate dimensional weight
    $dimensional_weight = ($width * $height * $depth) / 5000;

    // Choose the larger weight between actual weight and calculated dimensional weight
    $final_weight = max($weight, $dimensional_weight);

    // Apply additional multiplier based on final weight
    if ($final_weight <= 9.99) $price *= 2.00;
    elseif ($final_weight <= 19.99) $price *= 2.00;
    elseif ($final_weight <= 29.99) $price *= 1.95;
    elseif ($final_weight <= 39.99) $price *= 1.92;
    elseif ($final_weight <= 49.99) $price *= 1.92;
    elseif ($final_weight <= 59.99) $price *= 1.90;
    elseif ($final_weight <= 69.99) $price *= 1.85;
    elseif ($final_weight <= 79.99) $price *= 1.80;
    elseif ($final_weight <= 89.99) $price *= 1.75;
    elseif ($final_weight <= 99.99) $price *= 1.72;
    elseif ($final_weight <= 109.99) $price *= 1.69;
    elseif ($final_weight <= 119.99) $price *= 1.66;
    elseif ($final_weight <= 129.99) $price *= 1.63;
    elseif ($final_weight <= 139.99) $price *= 1.60;
    elseif ($final_weight <= 149.99) $price *= 1.57;
    elseif ($final_weight <= 159.99) $price *= 1.54;
    elseif ($final_weight <= 169.99) $price *= 1.51;
    elseif ($final_weight <= 179.99) $price *= 1.48;
    elseif ($final_weight <= 189.99) $price *= 1.45;
    elseif ($final_weight <= 199.99) $price *= 1.42;
    elseif ($final_weight <= 209.99) $price *= 1.39;
    elseif ($final_weight <= 219.99) $price *= 1.36;
    elseif ($final_weight <= 229.99) $price *= 1.33;
    elseif ($final_weight <= 239.99) $price *= 1.30;
    elseif ($final_weight <= 399.99) $price *= 1.30;

    // Return the final calculated price
    return $price;
}



?>
