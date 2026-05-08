<?php
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $q1_path = $_POST['q1_path'] ?? '';
    $q1_other = $_POST['q1_other'] ?? '';
    $q2_info = isset($_POST['q2_info']) ? json_encode($_POST['q2_info'], JSON_UNESCAPED_UNICODE) : '[]';
    $q3_impression = $_POST['q3_impression'] ?? '';
    $q4_easy = $_POST['q4_easy'] ?? '';
    $q5_impressive = $_POST['q5_impressive'] ?? '';
    $q6_features = isset($_POST['q6_features']) ? json_encode($_POST['q6_features'], JSON_UNESCAPED_UNICODE) : '[]';
    $q6_other = $_POST['q6_other'] ?? '';
    $q7_recommend = isset($_POST['q7_recommend']) ? (int)$_POST['q7_recommend'] : 5;

    $stmt = $pdo->prepare("INSERT INTO responses (q1_path, q1_other, q2_info, q3_impression, q4_easy, q5_impressive, q6_features, q6_other, q7_recommend) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    if($stmt->execute([$q1_path, $q1_other, $q2_info, $q3_impression, $q4_easy, $q5_impressive, $q6_features, $q6_other, $q7_recommend])) {
        header("Location: success.php");
        exit();
    } else {
        $error = "오류가 발생했습니다. 다시 시도해주세요.";
    }
}
?>
