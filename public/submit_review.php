<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'user_name' => htmlspecialchars($_POST['user_name']),
        'town' => htmlspecialchars($_POST['town']),
        'review_text' => htmlspecialchars($_POST['review_text']),
        'rating' => intval($_POST['rating']),
        'tags' => array_filter(array_map('trim', explode(',', $_POST['tags']))),
    ];

    require_once __DIR__ . '/../includes/functions.php';
    if (saveReview($data)) {
        header("Location: property-detail.php?town=" . urlencode($data['town']) . "&success=1");
        exit;
    } else {
        header("Location: property-detail.php?town=" . urlencode($data['town']) . "&success=0");
        exit;
    }
} else {
    echo "Invalid request.";
}
?>
