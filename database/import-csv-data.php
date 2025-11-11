<?php
/**
 * CSV Data Import Utility for HDB Analytics
 * 
 * This script imports real datasets from data.gov.sg into MariaDB:
 * - 5 Resale Flat Prices CSV files (1990-2025, 1M+ records)
 * - 1 HDB Property Information CSV file (13K+ records)
 * 
 * Usage: php database/import-csv-data.php
 * 
 * IMPORTANT: Place CSV files in the 'attached_assets' directory with these exact names:
 * - Resale Flat Prices (Based on Approval Date), 1990 - 1999_*.csv
 * - Resale Flat Prices (Based on Approval Date), 2000 - Feb 2012_*.csv
 * - Resale Flat Prices (Based on Registration Date), From Mar 2012 to Dec 2014_*.csv
 * - Resale Flat Prices (Based on Registration Date), From Jan 2015 to Dec 2016_*.csv
 * - Resale flat prices based on registration date from Jan-2017 onwards_*.csv
 * - HDBPropertyInformation_*.csv
 */

// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'hdb_analytics');
define('DB_USER', 'hdb_user');        // New user you just created
define('DB_PASS', '123');   // Password you set above


// Batch size for bulk inserts (adjust based on available memory)
define('BATCH_SIZE', 1000);

// CSV file paths
$csvFiles = [
    'resale_1990_1999' => 'attached_assets/Resale Flat Prices (Based on Approval Date), 1990 - 1999_1762775665753.csv',
    'resale_2000_2012' => 'attached_assets/Resale Flat Prices (Based on Approval Date), 2000 - Feb 2012_1762775665754.csv',
    'resale_2012_2014' => 'attached_assets/Resale Flat Prices (Based on Registration Date), From Mar 2012 to Dec 2014_1762775665754.csv',
    'resale_2015_2016' => 'attached_assets/Resale Flat Prices (Based on Registration Date), From Jan 2015 to Dec 2016_1762775665754.csv',
    'resale_2017_onwards' => 'attached_assets/Resale flat prices based on registration date from Jan-2017 onwards_1762775665754.csv',
    'property_info' => 'attached_assets/HDBPropertyInformation_1762775665754.csv'
];

class CSVImporter {
    private $pdo;
    private $townMap = [];
    private $flatTypeMap = [];
    private $stats = [
        'towns_imported' => 0,
        'flat_types_imported' => 0,
        'transactions_imported' => 0,
        'properties_imported' => 0,
        'errors' => []
    ];

    public function __construct($host, $dbname, $user, $pass) {
        try {
            $this->pdo = new PDO(
                "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
                $user,
                $pass,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );
            echo "✓ Database connection established\n";
        } catch (PDOException $e) {
            die("✗ Database connection failed: " . $e->getMessage() . "\n");
        }
    }

    /**
     * Main import orchestrator
     */
    public function importAll($csvFiles) {
        echo "\n=== HDB Analytics CSV Import ===\n\n";
        
        // Step 1: Verify all files exist
        $this->verifyFiles($csvFiles);
        
        // Step 2: Import towns and flat types (needed for foreign keys)
        $this->importMasterData($csvFiles);
        
        // Step 3: Import resale transactions
        $this->importResaleTransactions($csvFiles);
        
        // Step 4: Import property information
        $this->importPropertyInfo($csvFiles['property_info']);
        
        // Display statistics
        $this->displayStats();
    }

    /**
     * Verify all CSV files exist
     */
    private function verifyFiles($csvFiles) {
        echo "Step 1: Verifying CSV files...\n";
        $allExist = true;
        
        foreach ($csvFiles as $key => $file) {
            if (!file_exists($file)) {
                echo "  ✗ Missing: $file\n";
                $allExist = false;
            } else {
                $lineCount = $this->countLines($file);
                echo "  ✓ Found: $key ($lineCount rows)\n";
            }
        }
        
        if (!$allExist) {
            die("\n✗ Some files are missing. Please check the file paths.\n");
        }
        echo "\n";
    }

    /**
     * Count lines in CSV file
     */
    private function countLines($file) {
        $count = 0;
        $handle = fopen($file, 'r');
        while (fgets($handle) !== false) {
            $count++;
        }
        fclose($handle);
        return $count - 1; // Exclude header
    }

    /**
     * Import master data (towns and flat types)
     */
    private function importMasterData($csvFiles) {
        echo "Step 2: Importing master data (towns and flat types)...\n";
        
        $towns = [];
        $flatTypes = [];
        
        // Scan all resale CSV files to collect unique towns and flat types
        foreach ($csvFiles as $key => $file) {
            if (strpos($key, 'resale_') !== 0) continue;
            
            $handle = fopen($file, 'r');
            $header = fgetcsv($handle);
            
            while (($row = fgetcsv($handle)) !== false) {
                $data = array_combine($header, $row);
                $towns[$data['town']] = true;
                $flatTypes[$data['flat_type']] = true;
            }
            fclose($handle);
        }
        
        // Import towns
        foreach (array_keys($towns) as $town) {
            $this->insertTown($town);
        }
        
        // Import flat types with room numbers
        $flatTypeInfo = [
            '1 ROOM' => ['num_rooms' => 1, 'category' => 'Studio'],
            '2 ROOM' => ['num_rooms' => 2, 'category' => 'Small'],
            '3 ROOM' => ['num_rooms' => 3, 'category' => 'Medium'],
            '4 ROOM' => ['num_rooms' => 4, 'category' => 'Large'],
            '5 ROOM' => ['num_rooms' => 5, 'category' => 'Large'],
            'EXECUTIVE' => ['num_rooms' => 6, 'category' => 'Premium'],
            'MULTI-GENERATION' => ['num_rooms' => 7, 'category' => 'Multi-Gen'],
            'MULTI GENERATION' => ['num_rooms' => 7, 'category' => 'Multi-Gen']
        ];
        
        foreach (array_keys($flatTypes) as $flatType) {
            $info = $flatTypeInfo[$flatType] ?? ['num_rooms' => null, 'category' => 'Other'];
            $this->insertFlatType($flatType, $info['num_rooms'], $info['category']);
        }
        
        echo "  ✓ Imported {$this->stats['towns_imported']} towns\n";
        echo "  ✓ Imported {$this->stats['flat_types_imported']} flat types\n\n";
    }

    /**
     * Insert town into database
     */
    private function insertTown($townName) {
        try {
            $stmt = $this->pdo->prepare("INSERT IGNORE INTO town (town_name) VALUES (?)");
            $stmt->execute([$townName]);
            
            // Get town_id
            $stmt = $this->pdo->prepare("SELECT town_id FROM town WHERE town_name = ?");
            $stmt->execute([$townName]);
            $this->townMap[$townName] = $stmt->fetchColumn();
            $this->stats['towns_imported']++;
        } catch (PDOException $e) {
            $this->stats['errors'][] = "Town insert error: " . $e->getMessage();
        }
    }

    /**
     * Insert flat type into database
     */
    private function insertFlatType($flatType, $numRooms, $category) {
        try {
            $stmt = $this->pdo->prepare("INSERT IGNORE INTO flattype (flat_type, num_rooms, category) VALUES (?, ?, ?)");
            $stmt->execute([$flatType, $numRooms, $category]);
            
            // Get flat_type_id
            $stmt = $this->pdo->prepare("SELECT flat_type_id FROM flattype WHERE flat_type = ?");
            $stmt->execute([$flatType]);
            $this->flatTypeMap[$flatType] = $stmt->fetchColumn();
            $this->stats['flat_types_imported']++;
        } catch (PDOException $e) {
            $this->stats['errors'][] = "Flat type insert error: " . $e->getMessage();
        }
    }

    /**
     * Import all resale transactions
     */
    private function importResaleTransactions($csvFiles) {
        echo "Step 3: Importing resale transactions...\n";
        
        foreach ($csvFiles as $key => $file) {
            if (strpos($key, 'resale_') !== 0) continue;
            
            echo "  Processing: $key...\n";
            $this->importResaleCSV($file, $key);
        }
        
        echo "  ✓ Total transactions imported: {$this->stats['transactions_imported']}\n\n";
    }

    /**
     * Import single resale CSV file
     */
    private function importResaleCSV($file, $fileKey) {
        $handle = fopen($file, 'r');
        $header = fgetcsv($handle);
        
        $batch = [];
        $batchCount = 0;
        $rowCount = 0;
        
        while (($row = fgetcsv($handle)) !== false) {
            $data = array_combine($header, $row);
            
            // Transform data
            $transformed = $this->transformResaleRow($data, $fileKey);
            if ($transformed) {
                $batch[] = $transformed;
                $batchCount++;
                
                // Insert batch when reaching batch size
                if ($batchCount >= BATCH_SIZE) {
                    $this->insertResaleBatch($batch);
                    $batch = [];
                    $batchCount = 0;
                }
            }
            
            $rowCount++;
            if ($rowCount % 10000 == 0) {
                echo "    - Processed $rowCount rows...\n";
            }
        }
        
        // Insert remaining rows
        if (count($batch) > 0) {
            $this->insertResaleBatch($batch);
        }
        
        fclose($handle);
        echo "    ✓ Completed: $rowCount rows from $fileKey\n";
    }

    /**
     * Transform resale transaction row
     */
    private function transformResaleRow($data, $fileKey) {
        try {
            // Handle remaining_lease field (format varies by period)
            $remainingLease = null;
            if (isset($data['remaining_lease']) && !empty($data['remaining_lease'])) {
                $remainingLease = $data['remaining_lease'];
            }
            
            return [
                'town_id' => $this->townMap[$data['town']] ?? null,
                'flat_type_id' => $this->flatTypeMap[$data['flat_type']] ?? null,
                'block' => $data['block'],
                'street_name' => $data['street_name'],
                'storey_range' => $data['storey_range'],
                'floor_area_sqm' => $data['floor_area_sqm'],
                'flat_model' => $data['flat_model'],
                'lease_commence_date' => $data['lease_commence_date'],
                'remaining_lease' => $remainingLease,
                'resale_price' => $data['resale_price'],
                'month' => $data['month']
            ];
        } catch (Exception $e) {
            $this->stats['errors'][] = "Row transformation error: " . $e->getMessage();
            return null;
        }
    }

    /**
     * Insert batch of resale transactions
     */
    private function insertResaleBatch($batch) {
        try {
            $sql = "INSERT INTO resaletransaction 
                    (town_id, flat_type_id, block, street_name, storey_range, floor_area_sqm, 
                     flat_model, lease_commence_year, remaining_lease, resale_price, month) 
                    VALUES ";
            
            $values = [];
            $params = [];
            
            foreach ($batch as $row) {
                $values[] = "(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                $params[] = $row['town_id'];
                $params[] = $row['flat_type_id'];
                $params[] = $row['block'];
                $params[] = $row['street_name'];
                $params[] = $row['storey_range'];
                $params[] = $row['floor_area_sqm'];
                $params[] = $row['flat_model'];
                $params[] = $row['lease_commence_date'];
                $params[] = $row['remaining_lease'];
                $params[] = $row['resale_price'];
                $params[] = $row['month'];
            }
            
            $sql .= implode(', ', $values);
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            
            $this->stats['transactions_imported'] += count($batch);
        } catch (PDOException $e) {
            $this->stats['errors'][] = "Batch insert error: " . $e->getMessage();
        }
    }

    /**
     * Import HDB property information
     */
    private function importPropertyInfo($file) {
        echo "Step 4: Importing property information...\n";
        
        $handle = fopen($file, 'r');
        $header = fgetcsv($handle);
        
        $batch = [];
        $batchCount = 0;
        $rowCount = 0;
        
        while (($row = fgetcsv($handle)) !== false) {
            $data = array_combine($header, $row);
            
            // Get town_id from bldg_contract_town
            $townId = null;
            if (isset($data['bldg_contract_town']) && !empty($data['bldg_contract_town'])) {
                // Map town codes to full names (you may need to expand this)
                $townCodeMap = [
                    'AMK' => 'ANG MO KIO',
                    'BD' => 'BEDOK',
                    'BH' => 'BISHAN',
                    'BB' => 'BUKIT BATOK',
                    'BM' => 'BUKIT MERAH',
                    'BP' => 'BUKIT PANJANG',
                    'BT' => 'BUKIT TIMAH',
                    'CCK' => 'CHOA CHU KANG',
                    'CL' => 'CLEMENTI',
                    'CT' => 'CENTRAL AREA',
                    'GL' => 'GEYLANG',
                    'HG' => 'HOUGANG',
                    'JE' => 'JURONG EAST',
                    'JW' => 'JURONG WEST',
                    'KWN' => 'KALLANG/WHAMPOA',
                    'MP' => 'MARINE PARADE',
                    'PG' => 'PUNGGOL',
                    'PRC' => 'PASIR RIS',
                    'QT' => 'QUEENSTOWN',
                    'SB' => 'SEMBAWANG',
                    'SGN' => 'SERANGOON',
                    'SK' => 'SENGKANG',
                    'TAP' => 'TAMPINES',
                    'TP' => 'TOA PAYOH',
                    'WL' => 'WOODLANDS',
                    'YS' => 'YISHUN'
                ];
                
                $code = $data['bldg_contract_town'];
                $townName = $townCodeMap[$code] ?? null;
                
                if ($townName && isset($this->townMap[$townName])) {
                    $townId = $this->townMap[$townName];
                }
            }
            
            $transformed = [
                'blk_no' => $data['blk_no'],
                'street' => $data['street'],
                'max_floor_lvl' => $data['max_floor_lvl'] ?: null,
                'year_completed' => $data['year_completed'] ?: null,
                'residential' => $data['residential'],
                'commercial' => $data['commercial'],
                'market_hawker' => $data['market_hawker'],
                'miscellaneous' => $data['miscellaneous'],
                'multistorey_carpark' => $data['multistorey_carpark'],
                'precinct_pavilion' => $data['precinct_pavilion'],
                'bldg_contract_town' => $data['bldg_contract_town'],
                'total_dwelling_units' => $data['total_dwelling_units'] ?: null,
                '1room_sold' => $data['1room_sold'] ?: null,
                '2room_sold' => $data['2room_sold'] ?: null,
                '3room_sold' => $data['3room_sold'] ?: null,
                '4room_sold' => $data['4room_sold'] ?: null,
                '5room_sold' => $data['5room_sold'] ?: null,
                'exec_sold' => $data['exec_sold'] ?: null,
                'multigen_sold' => $data['multigen_sold'] ?: null,
                'studio_apartment_sold' => $data['studio_apartment_sold'] ?: null,
                '1room_rental' => $data['1room_rental'] ?: null,
                '2room_rental' => $data['2room_rental'] ?: null,
                '3room_rental' => $data['3room_rental'] ?: null,
                'other_room_rental' => $data['other_room_rental'] ?: null,
                'town_id' => $townId
            ];
            
            $batch[] = $transformed;
            $batchCount++;
            
            if ($batchCount >= BATCH_SIZE) {
                $this->insertPropertyBatch($batch);
                $batch = [];
                $batchCount = 0;
            }
            
            $rowCount++;
        }
        
        // Insert remaining rows
        if (count($batch) > 0) {
            $this->insertPropertyBatch($batch);
        }
        
        fclose($handle);
        echo "  ✓ Imported {$this->stats['properties_imported']} properties\n\n";
    }

    /**
     * Insert batch of property info
     */
    private function insertPropertyBatch($batch) {
        try {
            $sql = "INSERT INTO propertyinfo 
                    (blk_no, street, max_floor_lvl, year_completed, residential, commercial, 
                     market_hawker, miscellaneous, multistorey_carpark, precinct_pavilion, 
                     bldg_contract_town, total_dwelling_units, `1room_sold`, `2room_sold`, 
                     `3room_sold`, `4room_sold`, `5room_sold`, exec_sold, multigen_sold, 
                     studio_apartment_sold, `1room_rental`, `2room_rental`, `3room_rental`, 
                     other_room_rental, town_id) 
                    VALUES ";
            
            $values = [];
            $params = [];
            
            foreach ($batch as $row) {
                $values[] = "(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                foreach ($row as $value) {
                    $params[] = $value;
                }
            }
            
            $sql .= implode(', ', $values);
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            
            $this->stats['properties_imported'] += count($batch);
        } catch (PDOException $e) {
            $this->stats['errors'][] = "Property batch insert error: " . $e->getMessage();
        }
    }

    /**
     * Display import statistics
     */
    private function displayStats() {
        echo "=== Import Complete ===\n\n";
        echo "Summary:\n";
        echo "  Towns: {$this->stats['towns_imported']}\n";
        echo "  Flat Types: {$this->stats['flat_types_imported']}\n";
        echo "  Resale Transactions: {$this->stats['transactions_imported']}\n";
        echo "  Properties: {$this->stats['properties_imported']}\n";
        
        if (count($this->stats['errors']) > 0) {
            echo "\nErrors (" . count($this->stats['errors']) . "):\n";
            foreach (array_slice($this->stats['errors'], 0, 10) as $error) {
                echo "  - $error\n";
            }
            if (count($this->stats['errors']) > 10) {
                echo "  ... and " . (count($this->stats['errors']) - 10) . " more errors\n";
            }
        }
        
        echo "\n✓ Import process completed!\n";
    }
}

// Run the import
try {
    $importer = new CSVImporter(DB_HOST, DB_NAME, DB_USER, DB_PASS);
    $importer->importAll($csvFiles);
} catch (Exception $e) {
    echo "✗ Fatal error: " . $e->getMessage() . "\n";
    exit(1);
}
