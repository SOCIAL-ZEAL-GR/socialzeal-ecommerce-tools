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
