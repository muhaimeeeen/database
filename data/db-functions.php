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
?>