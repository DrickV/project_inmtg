<?php
// analytics.php
require 'db.php';

$formId = $_GET['form_id'] ?? 0;

// Calculate Stats based on new Data Dictionary
// 1. Average Rating
$avgStmt = $pdo->prepare("SELECT AVG(rating) FROM responses WHERE form_id = ?");
$avgStmt->execute([$formId]);
$avgRating = number_format($avgStmt->fetchColumn(), 1);

// 2. Fetch Comments with Sentiment Scores (Table 5: comment, sentiment_score)
$commStmt = $pdo->prepare("SELECT comment, sentiment_score FROM responses WHERE form_id = ? AND comment != ''");
$commStmt->execute([$formId]);
$comments = $commStmt->fetchAll();

pageHeader("Evaluation Analytics");
?>
<div class="container mx-auto p-6">
    <h1 class="text-3xl font-bold mb-6">Analytics Dashboard</h1>
    
    <div class="grid grid-cols-2 gap-6">
        <div class="bg-white p-6 rounded shadow text-center">
            <h2 class="text-xl text-gray-600">Average Performance</h2>
            <p class="text-5xl font-bold text-blue-600 mt-2"><?php echo $avgRating; ?>/5</p>
        </div>

        <div class="bg-white p-6 rounded shadow">
            <h2 class="text-xl font-bold mb-4">Sentiment Analysis (AI Simulation)</h2>
            <div class="h-64 overflow-y-auto">
                <?php foreach($comments as $c): 
                    $color = 'bg-gray-100';
                    $label = 'Neutral';
                    if($c['sentiment_score'] > 0) { $color = 'bg-green-100 border-green-500'; $label='Positive'; }
                    if($c['sentiment_score'] < 0) { $color = 'bg-red-100 border-red-500'; $label='Negative'; }
                ?>
                <div class="border-l-4 <?php echo $color; ?> p-3 mb-2">
                    <p class="italic">"<?php echo htmlspecialchars($c['comment']); ?>"</p>
                    <span class="text-xs font-bold uppercase mt-1 block"><?php echo $label; ?> (Score: <?php echo $c['sentiment_score']; ?>)</span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>