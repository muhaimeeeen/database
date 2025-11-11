<?php
/**
 * HDB Analytics Mock Data Service
 * This file provides sample HDB data until MySQL database is connected
 * DELETE or COMMENT OUT this file when switching to real MySQL database
 */

$towns = [
    1 => ['town_id' => 1, 'town_name' => 'ANG MO KIO'],
    2 => ['town_id' => 2, 'town_name' => 'BEDOK'],
    3 => ['town_id' => 3, 'town_name' => 'BISHAN'],
    4 => ['town_id' => 4, 'town_name' => 'BUKIT BATOK'],
    5 => ['town_id' => 5, 'town_name' => 'BUKIT MERAH'],
    6 => ['town_id' => 6, 'town_name' => 'BUKIT PANJANG'],
    9 => ['town_id' => 9, 'town_name' => 'CHOA CHU KANG'],
    10 => ['town_id' => 10, 'town_name' => 'CLEMENTI'],
    12 => ['town_id' => 12, 'town_name' => 'HOUGANG'],
    13 => ['town_id' => 13, 'town_name' => 'JURONG EAST'],
    14 => ['town_id' => 14, 'town_name' => 'JURONG WEST'],
    17 => ['town_id' => 17, 'town_name' => 'PASIR RIS'],
    18 => ['town_id' => 18, 'town_name' => 'PUNGGOL'],
    20 => ['town_id' => 20, 'town_name' => 'SEMBAWANG'],
    21 => ['town_id' => 21, 'town_name' => 'SENGKANG'],
    22 => ['town_id' => 22, 'town_name' => 'SERANGOON'],
    23 => ['town_id' => 23, 'town_name' => 'TAMPINES'],
    25 => ['town_id' => 25, 'town_name' => 'WOODLANDS'],
    26 => ['town_id' => 26, 'town_name' => 'YISHUN'],
];

$flatTypes = [
    1 => ['flat_type_id' => 1, 'flat_type' => '1 ROOM', 'num_rooms' => 1, 'category' => 'HDB'],
    2 => ['flat_type_id' => 2, 'flat_type' => '2 ROOM', 'num_rooms' => 2, 'category' => 'HDB'],
    3 => ['flat_type_id' => 3, 'flat_type' => '3 ROOM', 'num_rooms' => 3, 'category' => 'HDB'],
    4 => ['flat_type_id' => 4, 'flat_type' => '4 ROOM', 'num_rooms' => 4, 'category' => 'HDB'],
    5 => ['flat_type_id' => 5, 'flat_type' => '5 ROOM', 'num_rooms' => 5, 'category' => 'HDB'],
    6 => ['flat_type_id' => 6, 'flat_type' => 'EXECUTIVE', 'num_rooms' => 6, 'category' => 'HDB'],
    7 => ['flat_type_id' => 7, 'flat_type' => 'MULTI-GENERATION', 'num_rooms' => 7, 'category' => 'HDB'],
];

$resaleTransactions = [
    1 => [
        'resale_id' => 1,
        'town_id' => 1,
        'town_name' => 'ANG MO KIO',
        'flat_type_id' => 3,
        'flat_type' => '3 ROOM',
        'num_rooms' => 3,
        'block' => '108',
        'street_name' => 'ANG MO KIO AVE 4',
        'storey_range' => '01 TO 03',
        'floor_area_sqm' => 67.00,
        'flat_model' => 'New Generation',
        'lease_commence_year' => 1978,
        'remaining_lease' => '60 years 07 months',
        'resale_price' => 320000.00,
        'month' => '2017-01',
    ],
    2 => [
        'resale_id' => 2,
        'town_id' => 1,
        'town_name' => 'ANG MO KIO',
        'flat_type_id' => 4,
        'flat_type' => '4 ROOM',
        'num_rooms' => 4,
        'block' => '406',
        'street_name' => 'ANG MO KIO AVE 10',
        'storey_range' => '10 TO 12',
        'floor_area_sqm' => 91.00,
        'flat_model' => 'Improved',
        'lease_commence_year' => 1979,
        'remaining_lease' => '61 years 04 months',
        'resale_price' => 450000.00,
        'month' => '2017-02',
    ],
    3 => [
        'resale_id' => 3,
        'town_id' => 2,
        'town_name' => 'BEDOK',
        'flat_type_id' => 5,
        'flat_type' => '5 ROOM',
        'num_rooms' => 5,
        'block' => '538',
        'street_name' => 'BEDOK NORTH ST 3',
        'storey_range' => '07 TO 09',
        'floor_area_sqm' => 110.00,
        'flat_model' => 'Improved',
        'lease_commence_year' => 1981,
        'remaining_lease' => '63 years 08 months',
        'resale_price' => 580000.00,
        'month' => '2017-03',
    ],
    4 => [
        'resale_id' => 4,
        'town_id' => 23,
        'town_name' => 'TAMPINES',
        'flat_type_id' => 4,
        'flat_type' => '4 ROOM',
        'num_rooms' => 4,
        'block' => '201',
        'street_name' => 'TAMPINES ST 21',
        'storey_range' => '04 TO 06',
        'floor_area_sqm' => 92.00,
        'flat_model' => 'Model A',
        'lease_commence_year' => 1985,
        'remaining_lease' => '67 years 05 months',
        'resale_price' => 485000.00,
        'month' => '2017-04',
    ],
    5 => [
        'resale_id' => 5,
        'town_id' => 14,
        'town_name' => 'JURONG WEST',
        'flat_type_id' => 3,
        'flat_type' => '3 ROOM',
        'num_rooms' => 3,
        'block' => '675',
        'street_name' => 'JURONG WEST ST 65',
        'storey_range' => '10 TO 12',
        'floor_area_sqm' => 68.00,
        'flat_model' => 'New Generation',
        'lease_commence_year' => 1988,
        'remaining_lease' => '70 years 02 months',
        'resale_price' => 310000.00,
        'month' => '2017-05',
    ],
    6 => [
        'resale_id' => 6,
        'town_id' => 21,
        'town_name' => 'SENGKANG',
        'flat_type_id' => 5,
        'flat_type' => '5 ROOM',
        'num_rooms' => 5,
        'block' => '312',
        'street_name' => 'SENGKANG EAST WAY',
        'storey_range' => '13 TO 15',
        'floor_area_sqm' => 113.00,
        'flat_model' => 'Improved',
        'lease_commence_year' => 2000,
        'remaining_lease' => '82 years 06 months',
        'resale_price' => 620000.00,
        'month' => '2017-06',
    ],
    7 => [
        'resale_id' => 7,
        'town_id' => 18,
        'town_name' => 'PUNGGOL',
        'flat_type_id' => 4,
        'flat_type' => '4 ROOM',
        'num_rooms' => 4,
        'block' => '110A',
        'street_name' => 'PUNGGOL FIELD',
        'storey_range' => '07 TO 09',
        'floor_area_sqm' => 90.00,
        'flat_model' => 'Model A',
        'lease_commence_year' => 2012,
        'remaining_lease' => '94 years 03 months',
        'resale_price' => 535000.00,
        'month' => '2017-07',
    ],
    8 => [
        'resale_id' => 8,
        'town_id' => 3,
        'town_name' => 'BISHAN',
        'flat_type_id' => 6,
        'flat_type' => 'EXECUTIVE',
        'num_rooms' => 6,
        'block' => '230',
        'street_name' => 'BISHAN ST 23',
        'storey_range' => '10 TO 12',
        'floor_area_sqm' => 146.00,
        'flat_model' => 'Maisonette',
        'lease_commence_year' => 1984,
        'remaining_lease' => '66 years 08 months',
        'resale_price' => 750000.00,
        'month' => '2017-08',
    ],
    9 => [
        'resale_id' => 9,
        'town_id' => 12,
        'town_name' => 'HOUGANG',
        'flat_type_id' => 3,
        'flat_type' => '3 ROOM',
        'num_rooms' => 3,
        'block' => '321',
        'street_name' => 'HOUGANG AVE 5',
        'storey_range' => '04 TO 06',
        'floor_area_sqm' => 69.00,
        'flat_model' => 'New Generation',
        'lease_commence_year' => 1986,
        'remaining_lease' => '68 years 09 months',
        'resale_price' => 340000.00,
        'month' => '2017-09',
    ],
    10 => [
        'resale_id' => 10,
        'town_id' => 25,
        'town_name' => 'WOODLANDS',
        'flat_type_id' => 4,
        'flat_type' => '4 ROOM',
        'num_rooms' => 4,
        'block' => '788',
        'street_name' => 'WOODLANDS AVE 6',
        'storey_range' => '07 TO 09',
        'floor_area_sqm' => 93.00,
        'flat_model' => 'Model A',
        'lease_commence_year' => 1990,
        'remaining_lease' => '72 years 04 months',
        'resale_price' => 420000.00,
        'month' => '2017-10',
    ],
];

$townDemographics = [
    1 => [
        'demo_id' => 1,
        'town_id' => 21,
        'town_name' => 'SENGKANG',
        'shs_year' => 2003,
        'total_population' => 123726
    ],
    2 => [
        'demo_id' => 2,
        'town_id' => 18,
        'town_name' => 'PUNGGOL',
        'shs_year' => 2003,
        'total_population' => 38290
    ],
    3 => [
        'demo_id' => 3,
        'town_id' => 23,
        'town_name' => 'TAMPINES',
        'shs_year' => 2003,
        'total_population' => 228722
    ],
    4 => [
        'demo_id' => 4,
        'town_id' => 14,
        'town_name' => 'JURONG WEST',
        'shs_year' => 2003,
        'total_population' => 216722
    ],
];

function getAllTransactions($limit = 100) {
    global $resaleTransactions;
    return array_slice($resaleTransactions, 0, $limit);
}

function getTransactionById($id) {
    global $resaleTransactions;
    return $resaleTransactions[$id] ?? null;
}

function getFeaturedTransactions($limit = 6) {
    global $resaleTransactions;
    return array_slice($resaleTransactions, 0, $limit);
}

function searchTransactions($filters = []) {
    global $resaleTransactions;
    $results = $resaleTransactions;
    
    if (!empty($filters['search'])) {
        $search = strtolower($filters['search']);
        $results = array_filter($results, function($t) use ($search) {
            return strpos(strtolower($t['town_name']), $search) !== false ||
                   strpos(strtolower($t['street_name']), $search) !== false ||
                   strpos(strtolower($t['block']), $search) !== false;
        });
    }
    
    if (!empty($filters['town_id'])) {
        $results = array_filter($results, function($t) use ($filters) {
            return $t['town_id'] == $filters['town_id'];
        });
    }
    
    if (!empty($filters['flat_type_id'])) {
        $results = array_filter($results, function($t) use ($filters) {
            return $t['flat_type_id'] == $filters['flat_type_id'];
        });
    }
    
    if (!empty($filters['min_price'])) {
        $results = array_filter($results, function($t) use ($filters) {
            return $t['resale_price'] >= $filters['min_price'];
        });
    }
    
    if (!empty($filters['max_price'])) {
        $results = array_filter($results, function($t) use ($filters) {
            return $t['resale_price'] <= $filters['max_price'];
        });
    }
    
    if (!empty($filters['num_rooms'])) {
        $results = array_filter($results, function($t) use ($filters) {
            return $t['num_rooms'] >= $filters['num_rooms'];
        });
    }
    
    if (!empty($filters['sort'])) {
        $sortField = $filters['sort'];
        $sortOrder = $filters['order'] ?? 'asc';
        
        usort($results, function($a, $b) use ($sortField, $sortOrder) {
            $comparison = $a[$sortField] <=> $b[$sortField];
            return $sortOrder === 'desc' ? -$comparison : $comparison;
        });
    }
    
    return $results;
}

function getTowns() {
    global $towns;
    return $towns;
}

function getFlatTypes() {
    global $flatTypes;
    return $flatTypes;
}

function getTownById($id) {
    global $towns;
    return $towns[$id] ?? null;
}

function getFlatTypeById($id) {
    global $flatTypes;
    return $flatTypes[$id] ?? null;
}

function getTownDemographics() {
    global $townDemographics;
    return $townDemographics;
}

function getTransactionStats() {
    global $resaleTransactions;
    
    $totalTransactions = count($resaleTransactions);
    $totalValue = array_sum(array_column($resaleTransactions, 'resale_price'));
    $avgPrice = $totalValue / $totalTransactions;
    $minPrice = min(array_column($resaleTransactions, 'resale_price'));
    $maxPrice = max(array_column($resaleTransactions, 'resale_price'));
    
    return [
        'total_transactions' => $totalTransactions,
        'total_value' => $totalValue,
        'average_price' => $avgPrice,
        'min_price' => $minPrice,
        'max_price' => $maxPrice
    ];
}

function getTransactionsByTown() {
    global $resaleTransactions;
    $byTown = [];
    
    foreach ($resaleTransactions as $t) {
        $townName = $t['town_name'];
        if (!isset($byTown[$townName])) {
            $byTown[$townName] = [
                'count' => 0,
                'total_value' => 0,
                'avg_price' => 0
            ];
        }
        $byTown[$townName]['count']++;
        $byTown[$townName]['total_value'] += $t['resale_price'];
    }
    
    foreach ($byTown as $town => &$data) {
        $data['avg_price'] = $data['total_value'] / $data['count'];
    }
    
    return $byTown;
}

function getTransactionsByFlatType() {
    global $resaleTransactions;
    $byType = [];
    
    foreach ($resaleTransactions as $t) {
        $flatType = $t['flat_type'];
        if (!isset($byType[$flatType])) {
            $byType[$flatType] = [
                'count' => 0,
                'total_value' => 0,
                'avg_price' => 0
            ];
        }
        $byType[$flatType]['count']++;
        $byType[$flatType]['total_value'] += $t['resale_price'];
    }
    
    foreach ($byType as $type => &$data) {
        $data['avg_price'] = $data['total_value'] / $data['count'];
    }
    
    return $byType;
}

function addTransaction($data) {
    global $resaleTransactions, $towns, $flatTypes;
    
    if (!isset($_SESSION)) {
        session_start();
    }
    
    if (!isset($_SESSION['next_transaction_id'])) {
        $_SESSION['next_transaction_id'] = count($resaleTransactions) + 1;
    }
    
    $newId = $_SESSION['next_transaction_id']++;
    
    $town = $towns[$data['town_id']] ?? null;
    $flatType = $flatTypes[$data['flat_type_id']] ?? null;
    
    if (!$town || !$flatType) {
        return false;
    }
    
    $newTransaction = [
        'resale_id' => $newId,
        'town_id' => (int)$data['town_id'],
        'town_name' => $town['town_name'],
        'flat_type_id' => (int)$data['flat_type_id'],
        'flat_type' => $flatType['flat_type'],
        'num_rooms' => $flatType['num_rooms'],
        'block' => $data['block'],
        'street_name' => $data['street_name'],
        'storey_range' => $data['storey_range'],
        'floor_area_sqm' => (float)$data['floor_area_sqm'],
        'flat_model' => $data['flat_model'],
        'lease_commence_year' => (int)$data['lease_commence_year'],
        'remaining_lease' => $data['remaining_lease'],
        'resale_price' => (float)$data['resale_price'],
        'month' => $data['month'],
    ];
    
    if (!isset($_SESSION['hdb_transactions'])) {
        $_SESSION['hdb_transactions'] = $resaleTransactions;
    }
    
    $_SESSION['hdb_transactions'][$newId] = $newTransaction;
    $resaleTransactions = $_SESSION['hdb_transactions'];
    
    return $newId;
}

function updateTransaction($id, $data) {
    global $resaleTransactions, $towns, $flatTypes;
    
    if (!isset($_SESSION)) {
        session_start();
    }
    
    if (!isset($_SESSION['hdb_transactions'])) {
        $_SESSION['hdb_transactions'] = $resaleTransactions;
    }
    
    if (!isset($_SESSION['hdb_transactions'][$id])) {
        return false;
    }
    
    $town = $towns[$data['town_id']] ?? null;
    $flatType = $flatTypes[$data['flat_type_id']] ?? null;
    
    if (!$town || !$flatType) {
        return false;
    }
    
    $_SESSION['hdb_transactions'][$id] = [
        'resale_id' => $id,
        'town_id' => (int)$data['town_id'],
        'town_name' => $town['town_name'],
        'flat_type_id' => (int)$data['flat_type_id'],
        'flat_type' => $flatType['flat_type'],
        'num_rooms' => $flatType['num_rooms'],
        'block' => $data['block'],
        'street_name' => $data['street_name'],
        'storey_range' => $data['storey_range'],
        'floor_area_sqm' => (float)$data['floor_area_sqm'],
        'flat_model' => $data['flat_model'],
        'lease_commence_year' => (int)$data['lease_commence_year'],
        'remaining_lease' => $data['remaining_lease'],
        'resale_price' => (float)$data['resale_price'],
        'month' => $data['month'],
    ];
    
    $resaleTransactions = $_SESSION['hdb_transactions'];
    
    return true;
}

function deleteTransaction($id) {
    global $resaleTransactions;
    
    if (!isset($_SESSION)) {
        session_start();
    }
    
    if (!isset($_SESSION['hdb_transactions'])) {
        $_SESSION['hdb_transactions'] = $resaleTransactions;
    }
    
    if (!isset($_SESSION['hdb_transactions'][$id])) {
        return false;
    }
    
    unset($_SESSION['hdb_transactions'][$id]);
    $resaleTransactions = $_SESSION['hdb_transactions'];
    
    return true;
}

function initSessionTransactions() {
    global $resaleTransactions;
    
    if (!isset($_SESSION)) {
        session_start();
    }
    
    if (isset($_SESSION['hdb_transactions'])) {
        $resaleTransactions = $_SESSION['hdb_transactions'];
    }
}

initSessionTransactions();

?>
