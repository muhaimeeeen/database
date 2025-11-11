<?php
/**
 * HDB Analytics - Database Functions
 * Optimized for performance with 968K+ records
 */

/**
 * Get featured transactions (homepage)
 * OPTIMIZED: Reduced default from 6 to 3, uses table instead of view
 */
function getFeaturedTransactions($limit = 3) {
    global $pdo;
    try {
        $limit = (int)$limit;
        // Use base table with JOIN - faster than view
        $sql = "SELECT r.*, t.town_name, f.flat_type 
                FROM resaletransaction r
                JOIN town t ON r.town_id = t.town_id
                JOIN flattype f ON r.flat_type_id = f.flat_type_id
                ORDER BY r.month DESC 
                LIMIT " . $limit;
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error in getFeaturedTransactions: " . $e->getMessage());
        return [];
    }
}

/**
 * Get all transactions with pagination
 */
function getAllTransactions($page = 1, $limit = 20) {
    global $pdo;
    try {
        $limit = (int)$limit;
        $offset = (int)(($page - 1) * $limit);
        $sql = "SELECT * FROM resale_details ORDER BY month DESC LIMIT " . $limit . " OFFSET " . $offset;
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error in getAllTransactions: " . $e->getMessage());
        return [];
    }
}

/**
 * Get transaction by ID
 * OPTIMIZED: Uses resale_id index
 */
function getTransactionById($id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT * FROM resale_details WHERE resale_id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Error in getTransactionById: " . $e->getMessage());
        return null;
    }
}

/**
 * Search transactions with filters
 * OPTIMIZED: Added text search with indexes
 */
function searchTransactions($filters = [], $page = 1, $limit = 20) {
    global $pdo;
    try {
        $offset = ($page - 1) * $limit;
        $sql = "SELECT * FROM resale_details WHERE 1=1";
        $params = [];
        
        // Text search
        if (!empty($filters['search'])) {
            $sql .= " AND (town_name LIKE ? OR street_name LIKE ? OR block LIKE ?)";
            $searchPattern = "%{$filters['search']}%";
            $params[] = $searchPattern;
            $params[] = $searchPattern;
            $params[] = $searchPattern;
        }
        
        // Town filter
        if (!empty($filters['town_id'])) {
            $sql .= " AND town_id = ?";
            $params[] = $filters['town_id'];
        }
        
        // Flat type filter
        if (!empty($filters['flat_type_id'])) {
            $sql .= " AND flat_type_id = ?";
            $params[] = $filters['flat_type_id'];
        }
        
        // Price range filters
        if (!empty($filters['min_price'])) {
            $sql .= " AND resale_price >= ?";
            $params[] = $filters['min_price'];
        }
        
        if (!empty($filters['max_price'])) {
            $sql .= " AND resale_price <= ?";
            $params[] = $filters['max_price'];
        }
        
        // Add sorting
        if (!empty($filters['sort'])) {
            $sortField = in_array($filters['sort'], ['resale_price', 'floor_area_sqm', 'month']) 
                        ? $filters['sort'] : 'month';
            $order = (!empty($filters['order']) && $filters['order'] == 'asc') ? 'ASC' : 'DESC';
            $sql .= " ORDER BY {$sortField} {$order}";
        } else {
            $sql .= " ORDER BY month DESC";
        }
        
        $limit = (int)$limit;
        $offset = (int)$offset;
        $sql .= " LIMIT {$limit} OFFSET {$offset}";
        
        if (empty($params)) {
            $stmt = $pdo->query($sql);
        } else {
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
        }
        
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error in searchTransactions: " . $e->getMessage());
        return [];
    }
}

/**
 * Get transaction statistics
 * OPTIMIZED: Hardcoded with manual update option
 * Update these values monthly or use the refreshStats() function
 */
function getTransactionStats($forceRefresh = false) {
    global $pdo;
    
    // Hardcoded stats for instant load (update monthly)
    $hardcodedStats = [
        'total_transactions' => 968319,
        'avg_price' => 493821,
        'min_price' => 50000,
        'max_price' => 1500000
    ];
    
    // Return hardcoded stats unless refresh is forced
    if (!$forceRefresh) {
        return $hardcodedStats;
    }
    
    // Only calculate when forced (for admin updates)
    $cacheFile = '/tmp/hdb_stats_cache.json';
    $cacheTime = 86400; // Cache for 24 hours
    
    if (file_exists($cacheFile) && (time() - filemtime($cacheFile)) < $cacheTime) {
        return json_decode(file_get_contents($cacheFile), true);
    }
    
    try {
        $stmt = $pdo->query("
            SELECT 
                COUNT(*) as total_transactions,
                ROUND(AVG(resale_price), 0) as avg_price,
                MIN(resale_price) as min_price,
                MAX(resale_price) as max_price
            FROM resaletransaction
        ");
        $stats = $stmt->fetch();
        
        // Cache the results
        file_put_contents($cacheFile, json_encode($stats));
        
        return $stats;
    } catch (PDOException $e) {
        error_log("Error in getTransactionStats: " . $e->getMessage());
        return $hardcodedStats;
    }
}

/**
 * Refresh stats cache (call this after importing new data)
 */
function refreshStats() {
    return getTransactionStats(true);
}

/**
 * Get all unique towns
 * OPTIMIZED: Simple query on small table
 */
function getAllTowns() {
    global $pdo;
    try {
        $stmt = $pdo->query("SELECT DISTINCT town_name FROM town ORDER BY town_name");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    } catch (PDOException $e) {
        error_log("Error in getAllTowns: " . $e->getMessage());
        return [];
    }
}

/**
 * Get all flat types
 * OPTIMIZED: Simple query on small table
 */
function getAllFlatTypes() {
    global $pdo;
    try {
        $stmt = $pdo->query("SELECT DISTINCT flat_type FROM flattype ORDER BY flat_type_id");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    } catch (PDOException $e) {
        error_log("Error in getAllFlatTypes: " . $e->getMessage());
        return [];
    }
}

/**
 * Get transactions by town
 * OPTIMIZED: Default limit prevents loading all records
 */
function getTransactionsByTown($town = null, $limit = 20) {
    global $pdo;
    try {
        $limit = (int)$limit;
        
        if (empty($town)) {
            $sql = "SELECT * FROM resale_details ORDER BY month DESC LIMIT " . $limit;
            $stmt = $pdo->query($sql);
            return $stmt->fetchAll();
        } else {
            $sql = "SELECT * FROM resale_details WHERE town_name = ? ORDER BY month DESC LIMIT " . $limit;
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$town]);
            return $stmt->fetchAll();
        }
    } catch (PDOException $e) {
        error_log("Error in getTransactionsByTown: " . $e->getMessage());
        return [];
    }
}

/**
 * Get transactions by flat type
 * OPTIMIZED: Default limit prevents loading all records
 */
if (!function_exists('getTransactionsByFlatType')) {
    function getTransactionsByFlatType($flatType = null, $limit = 20) {
        global $pdo;
        try {
            $limit = (int)$limit;

            if (empty($flatType)) {
                $sql = "SELECT * FROM resale_details ORDER BY month DESC LIMIT " . $limit;
                $stmt = $pdo->query($sql);
                return $stmt->fetchAll();
            } else {
                $sql = "SELECT * FROM resale_details WHERE flat_type = ? ORDER BY month DESC LIMIT " . $limit;
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$flatType]);
                return $stmt->fetchAll();
            }
        } catch (PDOException $e) {
            error_log("Error in getTransactionsByFlatType: " . $e->getMessage());
            return [];
        }
    }
}


/**
 * Get towns with IDs
 * OPTIMIZED: Cached result
 */
function getTowns() {
    global $pdo;
    static $cache = null;
    
    if ($cache !== null) {
        return $cache;
    }
    
    try {
        $stmt = $pdo->query("SELECT town_id, town_name FROM town ORDER BY town_name");
        $cache = $stmt->fetchAll();
        return $cache;
    } catch (PDOException $e) {
        error_log("Error in getTowns: " . $e->getMessage());
        return [];
    }
}

/**
 * Get flat types with IDs
 * OPTIMIZED: Cached result
 */
function getFlatTypes() {
    global $pdo;
    static $cache = null;
    
    if ($cache !== null) {
        return $cache;
    }
    
    try {
        $stmt = $pdo->query("SELECT flat_type_id, flat_type FROM flattype ORDER BY flat_type_id");
        $cache = $stmt->fetchAll();
        return $cache;
    } catch (PDOException $e) {
        error_log("Error in getFlatTypes: " . $e->getMessage());
        return [];
    }
}

/**
 * Get price trends by year for chart visualization
 */
function getPriceTrendsByYear($townId = null) {
    global $pdo;
    try {
        $sql = "SELECT 
                    YEAR(STR_TO_DATE(CONCAT(month, '-01'), '%Y-%m-%d')) as year,
                    ROUND(AVG(resale_price), 0) as avg_price,
                    COUNT(*) as transaction_count
                FROM resaletransaction";
        
        if ($townId) {
            $sql .= " WHERE town_id = ?";
        }
        
        $sql .= " GROUP BY year
                  HAVING year >= 2000
                  ORDER BY year ASC";
        
        if ($townId) {
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$townId]);
        } else {
            $stmt = $pdo->query($sql);
        }
        
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error in getPriceTrendsByYear: " . $e->getMessage());
        return [];
    }
}

/**
 * Get price trends comparison for multiple towns
 */
function getPriceTrendsByTown($townIds = []) {
    global $pdo;
    try {
        if (empty($townIds)) {
            return [];
        }
        
        $placeholders = str_repeat('?,', count($townIds) - 1) . '?';
        
        $sql = "SELECT 
                    t.town_name,
                    YEAR(STR_TO_DATE(CONCAT(r.month, '-01'), '%Y-%m-%d')) as year,
                    ROUND(AVG(r.resale_price), 0) as avg_price
                FROM resaletransaction r
                JOIN town t ON r.town_id = t.town_id
                WHERE r.town_id IN ($placeholders)
                AND YEAR(STR_TO_DATE(CONCAT(r.month, '-01'), '%Y-%m-%d')) >= 2000
                GROUP BY t.town_name, year
                ORDER BY year ASC, t.town_name";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($townIds);
        
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error in getPriceTrendsByTown: " . $e->getMessage());
        return [];
    }
}

/**
 * Get affordable properties based on budget
 */
function getAffordableProperties($maxPrice, $limit = 10) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("
            SELECT * FROM resale_details 
            WHERE resale_price <= ?
            ORDER BY resale_price DESC
            LIMIT ?
        ");
        $limit = (int)$limit;
        $stmt->execute([$maxPrice, $limit]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error in getAffordableProperties: " . $e->getMessage());
        return [];
    }
}

/**
 * Get recommended towns based on budget
 */
function getRecommendedTowns($maxPrice, $limit = 5) {
    global $pdo;
    try {
        $limit = (int)$limit;
        $sql = "
            SELECT 
                t.town_name,
                COUNT(*) as available_units,
                ROUND(AVG(r.resale_price), 0) as avg_price,
                MIN(r.resale_price) as min_price,
                MAX(r.resale_price) as max_price
            FROM resaletransaction r
            JOIN town t ON r.town_id = t.town_id
            WHERE r.resale_price <= ?
            GROUP BY t.town_name
            HAVING available_units >= 10
            ORDER BY available_units DESC, avg_price ASC
            LIMIT $limit
        ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$maxPrice]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error in getRecommendedTowns: " . $e->getMessage());
        return [];
    }
}

/**
 * Get smart recommendations based on user budget
 */
function getSmartRecommendations($maxPrice, $limit = 5) {
    global $pdo;
    try {
        $limit = (int)$limit;
        $sql = "
            SELECT 
                t.town_name,
                COUNT(*) as available_units,
                ROUND(AVG(r.resale_price), 0) as avg_price,
                MIN(r.resale_price) as min_price,
                MAX(r.resale_price) as max_price
            FROM resaletransaction r
            JOIN town t ON r.town_id = t.town_id
            WHERE r.resale_price <= ?
            GROUP BY t.town_name
            HAVING available_units >= 5
            ORDER BY available_units DESC, avg_price ASC
            LIMIT $limit
        ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$maxPrice]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error in getSmartRecommendations: " . $e->getMessage());
        return [];
    }
}

/**
 * Get advanced smart recommendations with more filters and sorting
 * - Filters: maxPrice, flatTypeId, minSqm
 * - Sorting: 'value' (psm), 'price', 'units'
 * - Limit is now optional (null = all)
 */
function getAdvancedRecommendations($maxPrice, $flatTypeId = null, $minSqm = null, $sortBy = 'value', $limit = null) {
    global $pdo;
    try {
        $params = [];

        // Base query
        $sql = "
            SELECT 
                town_name,
                town_id,
                COUNT(*) as available_units,
                ROUND(AVG(resale_price), 0) as avg_price,
                MIN(resale_price) as min_price,
                MAX(resale_price) as max_price,
                ROUND(AVG(resale_price / floor_area_sqm), 0) as avg_psm
            FROM resale_details
            WHERE resale_price <= ?
        ";
        $params[] = $maxPrice;

        // Add flat type filter
        if (!empty($flatTypeId)) {
            $sql .= " AND flat_type_id = ?";
            $params[] = $flatTypeId;
        }

        // Add minimum size filter
        if (!empty($minSqm)) {
            $sql .= " AND floor_area_sqm >= ?";
            $params[] = (int)$minSqm;
        }

        $sql .= "
            GROUP BY town_name, town_id
            HAVING available_units >= 5
        ";

        // Add dynamic sorting
        switch ($sortBy) {
            case 'price':
                // Lowest average price
                $sql .= " ORDER BY avg_price ASC, available_units DESC";
                break;
            case 'units':
                // Most available units
                $sql .= " ORDER BY available_units DESC, avg_psm ASC";
                break;
            case 'value':
            default:
                // Best value (lowest price per sqm)
                $sql .= " ORDER BY avg_psm ASC, available_units DESC";
                break;
        }
        
        // ** MODIFICATION **
        // Only add a LIMIT clause if $limit is provided
        if (!empty($limit)) {
            $limit = (int)$limit;
            $sql .= " LIMIT $limit";
        }
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error in getAdvancedRecommendations: ". $e->getMessage());
        return [];
    }
}

?>