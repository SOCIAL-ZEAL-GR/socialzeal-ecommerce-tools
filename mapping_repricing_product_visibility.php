<?php
function calculate_price1($original_category, $wholesale_price, $user_group = 'starter', $price_type = 'regular') {
    // Step 1: Mapping
    $map = array(
        'Αυτοκίνητο-Μηχανή-Ποδήλατο > Αξεσουάρ Αυτοκινήτου' => 'shop > AUTO-MOTO > ΑΥΤΟΚΙΝΗΤΟ > ΑΞΕΣΟΥΑΡ ΑΥΤΟΚΙΝΗΤΟΥ > ΔΙΑΦΟΡΑ ΑΞΕΣΟΥΑΡ',
        'Αυτοκίνητο-Μηχανή-Ποδήλατο > Αξεσουάρ Μηχανής' => 'shop > AUTO-MOTO > ΜΗΧΑΝΗ > ΑΞΕΣΟΥΑΡ ΜΗΧΑΝΗΣ > ΔΙΑΦΟΡΑ ΑΞΕΣΟΥΑΡ',
        'Σπίτι > Μπάνιο' => 'shop > GADGETS-ΔΩΡΑ > ΕΞΥΠΝΑ ΔΩΡΑ',
        // Add all mappings here...
    );

    // Normalize input
    $user_group = strtoupper($user_group);
    $price_type = strtoupper($price_type);
    $column_name = "{$user_group}_" . ($price_type === 'regular' ? 'REGURAL' : 'SALE');

    // Apply mapping
    if (isset($map[$original_category])) {
        $mapped_category = $map[$original_category];
    } else {
        $mapped_category = $original_category;
    }

    // Step 2: Load CSV (cached for performance)
    static $markup_data = null;
    if ($markup_data === null) {
        $csv_url = 'https://orders.e-franchising.gr/wp-content/uploads/functions/categories.csv';
        $csv = array_map('str_getcsv', file($csv_url));
        $headers = array_map('trim', $csv[0]);
        $markup_data = [];

        foreach (array_slice($csv, 1) as $row) {
            $row_assoc = array_combine($headers, $row);
            $key = trim($row_assoc['ΚΑΤΗΓΟΡΙΑ']);
            $markup_data[$key] = $row_assoc;
        }
    }

    // Step 3: Get markup
    if (isset($markup_data[$mapped_category][$column_name])) {
        $markup_str = str_replace(['%', ','], ['', '.'], $markup_data[$mapped_category][$column_name]);
        $markup_multiplier = 1 + floatval($markup_str) / 100;
    } else {
        $markup_multiplier = 1.00; // fallback
    }

    // Step 4: Calculate price
    return round($wholesale_price * $markup_multiplier, 2);
}




function calculate_price($original_category, $wholesale_price, $user_group = 'starter', $price_type = 'regular') {
    static $map = null;
    if ($map === null) {
        $map_json = file_get_contents('https://orders.e-franchising.gr/wp-content/uploads/functions/category-mapping.json');
		$map = json_decode($map_json, true);
    }

    // Normalize input
    $user_group = strtoupper($user_group);
    $price_type = strtoupper($price_type);
    $column_name = "{$user_group}_" . ($price_type === 'regular' ? 'REGURAL' : 'SALE');

    // Apply mapping
    if (isset($map[$original_category])) {
        $mapped_category = $map[$original_category];
    } else {
        $mapped_category = $original_category;
    }

    // Step 2: Load CSV (cached for performance)
    static $markup_data = null;
    if ($markup_data === null) {
        $csv_url = 'https://orders.e-franchising.gr/wp-content/uploads/functions/categories.csv';
        $csv = array_map('str_getcsv', file($csv_url));
        $headers = array_map('trim', $csv[0]);
        $markup_data = [];

        foreach (array_slice($csv, 1) as $row) {
            $row_assoc = array_combine($headers, $row);
            $key = trim($row_assoc['ΚΑΤΗΓΟΡΙΑ']);
            $markup_data[$key] = $row_assoc;
        }
    }

    // Step 3: Get markup
    if (isset($markup_data[$mapped_category][$column_name])) {
        $markup_str = str_replace(['%', ','], ['', '.'], $markup_data[$mapped_category][$column_name]);
        $markup_multiplier = 1 + floatval($markup_str) / 100;
    } else {
        $markup_multiplier = 1.00; // fallback
    }

    // Step 4: Calculate price
    return round($wholesale_price * $markup_multiplier, 2);
}


------------------------------------------------------------------------------------


// Load JSON mapping (direct mappings)
function load_category_map_json() {
    $json_file = 'https://orders.e-franchising.gr/wp-content/uploads/functions/category-mapping.json';
    $json = @file_get_contents($json_file);
    return $json ? json_decode($json, true) : [];
}

// Load markup CSV and parse to array
function load_markups_csv() {
    $csv_url = 'https://orders.e-franchising.gr/wp-content/uploads/functions/categories.csv';
    $rows = array_map('str_getcsv', file($csv_url));
    $header = array_map('trim', array_shift($rows));

    $data = [];
    foreach ($rows as $row) {
        $row = array_map('trim', $row);
        $assoc = array_combine($header, $row);
        $data[$assoc['category']] = $assoc;
    }

    return $data;
}

// STEP 1: Get Mapped Category
function get_mapped_category($raw_category, $tag = '') {
    $map = load_category_map_json();
    return isset($map[$raw_category]) ? $map[$raw_category] : "old > " . $tag . " > " . $raw_category;
}

// STEP 2: Get Markup
function get_markup_for_category($mapped_category, $user_group, $price_type = 'regular') {
    $markups = load_markups_csv();

    if (!isset($markups[$mapped_category])) return 1.00;

    $markup_string = $markups[$mapped_category][$user_group . '_' . $price_type];
    $markup_clean = str_replace(',', '.', $markup_string);
    $markup_float = is_numeric($markup_clean) ? floatval($markup_clean) : 0;

    return $markup_float > 1 ? $markup_float : 1 + ($markup_float / 100); // accepts both "1.06" and "6"
}

// STEP 3: Set Visibility
function get_visibility($raw_category, $tag = '') {
    $map = load_category_map_json();
    return isset($map[$raw_category]) ? 'publish' : 'private';
}

// STEP 4: Calculate Final Price
function get_final_price($raw_category, $original_price, $user_group, $price_type = 'regular', $tag = '') {
    $mapped_category = get_mapped_category($raw_category, $tag);
    $markup = get_markup_for_category($mapped_category, $user_group, $price_type);
    return round($original_price * $markup, 2);
}

------------------------------------------------------------------------------------------------------------

[calculate_price({category[1]}, {price[1]}, "basic", "regular", "ca")]
[calculate_price({category[1]}, {price[1]}, "basic", "sales", "ca")]

[calculate_price({category[1]}, {price[1]}, "starter", "regular", "ca")]
[calculate_price({category[1]}, {price[1]}, "starter", "sales", "ca")]

[calculate_price({category[1]}, {price[1]}, "advanced", "regular", "ca")]
[calculate_price({category[1]}, {price[1]}, "advanced", "sales", "ca")]

[calculate_price({category[1]}, {price[1]}, "pro", "regular", "ca")]
[calculate_price({category[1]}, {price[1]}, "pro", "sales", "ca")]

[calculate_price({category[1]}, {price[1]}, "elite", "regular", "ca")]
[calculate_price({category[1]}, {price[1]}, "elite", "sales", "ca")]


[get_mapped_category({category[1]}, "ca")]
[get_visibility({category[1]}, "ca")]
