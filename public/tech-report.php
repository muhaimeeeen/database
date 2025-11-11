<?php
require_once '../includes/db-config.php';
require_once '../includes/functions.php';

$page_title = 'SQL vs. NoSQL Performance Report';

// --- Performance Measurement ---

$limit = 10; // Get top 10 for a good comparison

// Measure MongoDB (NoSQL) Execution Time
$start_mongo = microtime(true);
$popular_mongo = getPopularSearches($limit);
$end_mongo = microtime(true);
$time_mongo = ($end_mongo - $start_mongo) * 1000; // Time in milliseconds

// Measure MySQL (SQL) Execution Time
$start_mysql = microtime(true);
$popular_mysql = getPopularSearchesMySQL($limit);
$end_mysql = microtime(true);
$time_mysql = ($end_mysql - $start_mysql) * 1000; // Time in milliseconds

include '../includes/header.php';
?>

<div class="page-header bg-light py-5">
    <div class="container">
        <h1 class="display-4">SQL vs. NoSQL Comparison</h1>
        <p class="lead">A technical report on database performance for aggregating popular search terms.</p>
    </div>
</div>

<div class="container my-5">

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header">
                    <h4 class="mb-0">Executive Summary</h4>
                </div>
                <div class="card-body">
                    <p>This report compares the implementation and performance of a relational database (MySQL) against a non-relational database (MongoDB) for a common web application task: logging user search queries and calculating the most popular terms. This involves frequent writes and a periodic, heavy-read aggregation query.</p>
                    <p><strong>The Goal:</strong> To determine which database technology is better suited for this specific use case by analyzing query structure, performance metrics (execution time), and scalability considerations.</p>
                </div>
            </div>

            <div class="card shadow-sm mb-4">
                <div class="card-header">
                    <h4 class="mb-0">Query Implementation</h4>
                </div>
                <div class="card-body">
                    <h5>MongoDB (NoSQL) Aggregation Pipeline</h5>
                    <p>MongoDB uses a multi-stage aggregation pipeline. This approach is highly flexible and processes data in a stream, which can be very efficient for large, unstructured datasets.</p>
                    <pre><code class="language-javascript">
$pipeline = [
    ['$match' => ['search_term' => ['$ne' => null, '$ne' => '']]],
    ['$group' => [
        '_id' => '$search_term',
        'count' => ['$sum' => 1]
    ]],
    ['$sort' => ['count' => -1]],
    ['$limit' => 10]
];
$collection->aggregate($pipeline);
                    </code></pre>

                    <hr class="my-4">

                    <h5>MySQL (SQL) Query</h5>
                    <p>The SQL equivalent uses a standard, declarative approach. It groups rows by the `search_term`, counts them, and orders the results. This is a classic and highly optimized operation in relational databases, especially with proper indexing.</p>
                    <pre><code class="language-sql">
SELECT 
    search_term AS _id, 
    COUNT(search_term) AS count
FROM search_logs
GROUP BY search_term
ORDER BY count DESC
LIMIT 10;
                    </code></pre>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header">
                    <h4 class="mb-0">Analysis and Conclusion</h4>
                </div>
                <div class="card-body">
                    <p><strong>For Write Performance (Logging Searches):</strong> MongoDB often has an edge in raw write speed for simple inserts, as it doesn't need to enforce a rigid schema or transactional integrity to the same extent as MySQL's InnoDB engine. This makes it ideal for high-throughput logging.</p>
                    <p><strong>For Read Performance (This Aggregation):</strong> For this specific `GROUP BY` and `COUNT` query, MySQL is often surprisingly fast, and can even outperform MongoDB, especially if the dataset fits well in memory. Relational databases have spent decades optimizing this exact type of query. An index on `search_term` is crucial for performance.</p>
                    <p><strong>Conclusion:</strong></p>
                    <ul>
                        <li><strong>MongoDB (NoSQL)</strong> is an excellent choice if the primary concern is capturing a high volume of search data quickly, especially if that data might include varied structures (e.g., different filters, user metadata). Its flexible schema shines here.</li>
                        <li><strong>MySQL (SQL)</strong> is a very strong contender for the aggregation task itself. Its declarative query language is simple and its query optimizer is highly mature for this workload.</li>
                    </ul>
                    <p class="fw-bold">For this project's use case, MongoDB is arguably the better overall fit due to its superior flexibility and write performance for logging diverse events. However, if the *only* goal was to count popular terms, MySQL would be an equally valid and potentially faster choice for the read query.</p>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm sticky-top" style="top: 20px;">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Live Performance Test</h4>
                </div>
                <div class="card-body">
                    <p>Execution time to fetch the top <?php echo $limit; ?> popular searches.</p>
                    
                    <div class="alert alert-info">
                        <h5><i class="fab fa-mdb"></i> MongoDB (NoSQL)</h5>
                        <p class="display-6 mb-0"><?php echo number_format($time_mongo, 4); ?> ms</p>
                    </div>

                    <div class="alert alert-success">
                        <h5><i class="fas fa-database"></i> MySQL (SQL)</h5>
                        <p class="display-6 mb-0"><?php echo number_format($time_mysql, 4); ?> ms</p>
                    </div>

                    <div class="d-grid">
                        <a href="tech-report.php" class="btn btn-secondary">
                            <i class="fas fa-redo"></i> Retest Performance
                        </a>
                    </div>

                    <hr>

                    <h5>Top Searches (MySQL)</h5>
                    <?php if (!empty($popular_mysql)): ?>
                        <ul class="list-group">
                            <?php foreach ($popular_mysql as $item): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <?php echo htmlspecialchars($item['_id']); ?>
                                    <span class="badge bg-primary rounded-pill"><?php echo $item['count']; ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p class="text-muted">No search data in MySQL yet.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>