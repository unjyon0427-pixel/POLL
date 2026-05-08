<?php
session_start();
if(file_exists(__DIR__ . '/config.php')) require_once __DIR__ . '/config.php';
$admin_password = defined('ADMIN_PASS') ? ADMIN_PASS : 'admin';

if (isset($_POST['password'])) {
    if ($_POST['password'] === $admin_password) {
        $_SESSION['admin_logged_in'] = true;
    } else {
        $error = "비밀번호가 일치하지 않습니다.";
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin.php");
    exit();
}

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>관리자 로그인</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700&family=Noto+Sans+KR:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { background: #0b0d14; color: white; font-family: 'Noto Sans KR', 'Outfit', sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; background-image: radial-gradient(circle at top right, rgba(59, 130, 246, 0.1), transparent 40%); }
        .login-card { background: rgba(255,255,255,0.03); padding: 3rem; border-radius: 20px; border: 1px solid rgba(255,255,255,0.08); text-align: center; backdrop-filter: blur(12px); box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5); width: 100%; max-width: 400px; }
        h2 { margin-top: 0; margin-bottom: 1.5rem; background: linear-gradient(to right, #3b82f6, #10b981); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-family: 'Outfit', sans-serif; font-size: 2rem; }
        input[type="password"] { padding: 1rem; width: 100%; box-sizing: border-box; margin-bottom: 1.5rem; border-radius: 10px; border: 1px solid rgba(255,255,255,0.2); background: rgba(0,0,0,0.2); color: white; outline: none; transition: 0.3s; font-size: 1rem; font-family: inherit; }
        input[type="password"]:focus { border-color: #3b82f6; box-shadow: 0 0 15px rgba(59, 130, 246, 0.3); }
        button { background: linear-gradient(135deg, #3b82f6, #10b981); color: white; border: none; padding: 1rem; width: 100%; border-radius: 10px; cursor: pointer; font-weight: bold; transition: 0.3s; font-size: 1.1rem; font-family: inherit; }
        button:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(59, 130, 246, 0.4); }
        .error { color: #f87171; margin-bottom: 1.5rem; font-size: 0.95rem; background: rgba(248,113,113,0.1); padding: 0.8rem; border-radius: 8px; border: 1px solid rgba(248,113,113,0.3); }
    </style>
</head>
<body>
    <div class="login-card">
        <h2>Admin Login</h2>
        <?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>
        <form method="POST">
            <input type="password" name="password" placeholder="비밀번호 입력" required autofocus>
            <button type="submit">로그인</button>
        </form>
    </div>
</body>
</html>
<?php
    exit();
}
require_once 'db.php';

// Handle CSV Download
if (isset($_GET['download_csv'])) {
    $stmt = $pdo->query("SELECT * FROM responses ORDER BY created_at DESC");
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Set headers for CSV download
    header('Content-Type: text/csv; charset=utf-8');
    // Add BOM for Excel compatibility with UTF-8
    echo "\xEF\xBB\xBF";
    header('Content-Disposition: attachment; filename="poll_responses_' . date('Ymd_His') . '.csv"');
    
    $output = fopen('php://output', 'w');
    // Header row
    fputcsv($output, ['ID', '날짜', '방문경로', '기타(방문경로)', '찾는정보', '첫인상', '정보 직관성', '인상깊은 콘텐츠', '추가기능', '기타(추가기능)', '추천점수(10점 만점)']);
    
    // Data rows
    foreach ($data as $row) {
        $q2_info = implode(', ', json_decode($row['q2_info'], true) ?: []);
        $q6_features = implode(', ', json_decode($row['q6_features'], true) ?: []);
        
        fputcsv($output, [
            $row['id'],
            $row['created_at'],
            $row['q1_path'],
            $row['q1_other'],
            $q2_info,
            $row['q3_impression'],
            $row['q4_easy'],
            $row['q5_impressive'],
            $q6_features,
            $row['q6_other'],
            $row['q7_recommend']
        ]);
    }
    fclose($output);
    exit();
}

// Fetch all responses
$stmt = $pdo->query("SELECT * FROM responses ORDER BY created_at DESC");
$responses = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate Stats
$total_responses = count($responses);
$avg_recommend = 0;

$q1_stats = [];
$q2_stats = [];
$q3_stats = [];
$q4_stats = [];

if($total_responses > 0) {
    $sum = 0;
    foreach($responses as $r) {
        $sum += $r['q7_recommend'];
        
        $q1 = $r['q1_path'];
        $q1_stats[$q1] = ($q1_stats[$q1] ?? 0) + 1;
        
        $q2_arr = json_decode($r['q2_info'], true) ?: [];
        foreach($q2_arr as $item) {
            $q2_stats[$item] = ($q2_stats[$item] ?? 0) + 1;
        }
        
        $q3 = $r['q3_impression'];
        $q3_stats[$q3] = ($q3_stats[$q3] ?? 0) + 1;

        $q4 = $r['q4_easy'];
        $q4_stats[$q4] = ($q4_stats[$q4] ?? 0) + 1;
    }
    $avg_recommend = round($sum / $total_responses, 1);
}

// Prepare JSON for JS
$chart_data = json_encode([
    'q1' => ['labels' => array_keys($q1_stats), 'data' => array_values($q1_stats)],
    'q2' => ['labels' => array_keys($q2_stats), 'data' => array_values($q2_stats)],
    'q3' => ['labels' => array_keys($q3_stats), 'data' => array_values($q3_stats)],
    'q4' => ['labels' => array_keys($q4_stats), 'data' => array_values($q4_stats)],
]);
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>피드백 관리 도구</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&family=Noto+Sans+KR:wght@300;400;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --bg-color: #0b0d14;
            --card-bg: rgba(255, 255, 255, 0.03);
            --card-border: rgba(255, 255, 255, 0.08);
            --primary: #3b82f6;
            --secondary: #10b981;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
        }

        body {
            font-family: 'Noto Sans KR', 'Outfit', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-main);
            margin: 0;
            padding: 2rem;
            background-image: radial-gradient(circle at top right, rgba(59, 130, 246, 0.1), transparent 40%);
            min-height: 100vh;
        }

        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--card-border);
        }

        h1 {
            margin: 0;
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(to right, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }

        .stat-card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 15px;
            padding: 1.5rem;
            backdrop-filter: blur(10px);
        }

        .stat-card h3 {
            margin: 0;
            color: var(--text-muted);
            font-size: 1rem;
            font-weight: 400;
        }

        .stat-card .value {
            font-size: 2.5rem;
            font-weight: 800;
            margin-top: 0.5rem;
            font-family: 'Outfit', sans-serif;
        }

        .table-container {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 15px;
            overflow-x: auto;
            backdrop-filter: blur(10px);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            white-space: nowrap;
        }

        th, td {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid var(--card-border);
        }

        th {
            background: rgba(255,255,255,0.02);
            color: var(--text-muted);
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        tbody tr:hover {
            background: rgba(255,255,255,0.05);
        }

        .tag {
            display: inline-block;
            padding: 0.3rem 0.6rem;
            background: rgba(59, 130, 246, 0.2);
            color: #60a5fa;
            border-radius: 20px;
            font-size: 0.8rem;
            margin: 0.2rem;
        }

        .text-wrap {
            white-space: normal;
            min-width: 250px;
            line-height: 1.5;
        }
        
        .score {
            font-weight: bold;
            color: #34d399;
        }
        .score.low { color: #f87171; }
        .score.med { color: #fbbf24; }

        .charts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }
        
        .chart-container {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 15px;
            padding: 1.5rem;
            backdrop-filter: blur(10px);
            position: relative;
            height: 320px;
        }

    </style>
</head>
<body>
    <div class="dashboard-header">
        <h1>Admin Dashboard</h1>
        <div style="color: var(--text-muted); display: flex; align-items: center; gap: 1.5rem;">
            <a href="?download_csv=1" style="color: #10b981; text-decoration: none; border: 1px solid rgba(16,185,129,0.5); padding: 0.4rem 1rem; border-radius: 8px; font-size: 0.9rem; transition: all 0.3s; background: rgba(16,185,129,0.1);">📥 CSV 다운로드</a>
            <a href="?logout=1" style="color: #f87171; text-decoration: none; border: 1px solid rgba(248,113,113,0.5); padding: 0.4rem 1rem; border-radius: 8px; font-size: 0.9rem; transition: all 0.3s; background: rgba(248,113,113,0.1);">로그아웃</a>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <h3>총 응답 수</h3>
            <div class="value"><?= $total_responses ?></div>
        </div>
        <div class="stat-card">
            <h3>평균 추천 점수</h3>
            <div class="value" style="color: var(--secondary)"><?= $avg_recommend ?> <span style="font-size:1rem; color:var(--text-muted)">/ 10</span></div>
        </div>
    </div>

    <div class="charts-grid">
        <div class="chart-container"><canvas id="q1Chart"></canvas></div>
        <div class="chart-container"><canvas id="q2Chart"></canvas></div>
        <div class="chart-container"><canvas id="q3Chart"></canvas></div>
        <div class="chart-container"><canvas id="q4Chart"></canvas></div>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>날짜</th>
                    <th>1. 방문경로</th>
                    <th>2. 찾는정보</th>
                    <th>3. 첫인상</th>
                    <th>4. 직관성</th>
                    <th>5. 인상깊은콘텐츠</th>
                    <th>6. 추가기능</th>
                    <th>7. 추천의향</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($responses)): ?>
                    <tr><td colspan="9" style="text-align:center; padding: 3rem; color: var(--text-muted);">데이터가 없습니다.</td></tr>
                <?php else: ?>
                    <?php foreach($responses as $row): ?>
                    <tr>
                        <td>#<?= $row['id'] ?></td>
                        <td style="color:var(--text-muted)"><?= date('y.m.d H:i', strtotime($row['created_at'])) ?></td>
                        <td>
                            <?= htmlspecialchars($row['q1_path']) ?>
                            <?php if($row['q1_path'] == '기타') echo '<br><span style="color:#aaa; font-size:0.8rem;">('.htmlspecialchars($row['q1_other']).')</span>'; ?>
                        </td>
                        <td class="text-wrap">
                            <?php 
                            $infos = json_decode($row['q2_info'], true) ?: [];
                            foreach($infos as $info) echo '<span class="tag">'.htmlspecialchars($info).'</span>';
                            ?>
                        </td>
                        <td><?= htmlspecialchars($row['q3_impression']) ?></td>
                        <td><?= htmlspecialchars($row['q4_easy']) ?></td>
                        <td class="text-wrap" style="color:#e2e8f0; font-size:0.9rem;"><?= nl2br(htmlspecialchars($row['q5_impressive'])) ?></td>
                        <td class="text-wrap">
                            <?php 
                            $features = json_decode($row['q6_features'], true) ?: [];
                            foreach($features as $f) {
                                if($f == '기타') {
                                    echo '<span class="tag" style="background:rgba(16,185,129,0.2); color:#34d399;">기타: '.htmlspecialchars($row['q6_other']).'</span>';
                                } else {
                                    echo '<span class="tag" style="background:rgba(16,185,129,0.2); color:#34d399;">'.htmlspecialchars($f).'</span>';
                                }
                            }
                            ?>
                        </td>
                        <td>
                            <?php 
                            $score = $row['q7_recommend'];
                            $class = 'score';
                            if($score <= 4) $class .= ' low';
                            elseif($score <= 7) $class .= ' med';
                            ?>
                            <span class="<?= $class ?>"><?= $score ?> / 10</span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <script>
        const chartData = <?= $chart_data ?>;
        
        Chart.defaults.color = '#94a3b8';
        Chart.defaults.font.family = "'Noto Sans KR', 'Outfit', sans-serif";
        
        const commonOptions = {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom', labels: { color: '#f8fafc', padding: 20 } }
            }
        };

        const bgColors = [
            'rgba(124, 58, 237, 0.7)',
            'rgba(236, 72, 153, 0.7)',
            'rgba(59, 130, 246, 0.7)',
            'rgba(16, 185, 129, 0.7)',
            'rgba(245, 158, 11, 0.7)',
            'rgba(239, 68, 68, 0.7)'
        ];
        const borderColors = bgColors.map(color => color.replace('0.7', '1'));

        // Q1 Chart (Doughnut)
        new Chart(document.getElementById('q1Chart'), {
            type: 'doughnut',
            data: {
                labels: chartData.q1.labels,
                datasets: [{
                    data: chartData.q1.data,
                    backgroundColor: bgColors,
                    borderColor: borderColors,
                    borderWidth: 1
                }]
            },
            options: {
                ...commonOptions,
                plugins: { ...commonOptions.plugins, title: { display: true, text: '1. 방문 경로', color: '#fff', font: {size: 16} } }
            }
        });

        // Q2 Chart (Bar)
        new Chart(document.getElementById('q2Chart'), {
            type: 'bar',
            data: {
                labels: chartData.q2.labels,
                datasets: [{
                    label: '응답 수',
                    data: chartData.q2.data,
                    backgroundColor: bgColors[2],
                    borderColor: borderColors[2],
                    borderWidth: 1,
                    borderRadius: 5
                }]
            },
            options: {
                ...commonOptions,
                plugins: { ...commonOptions.plugins, legend: { display: false }, title: { display: true, text: '2. 찾는 정보', color: '#fff', font: {size: 16} } }
            }
        });

        // Q3 Chart (Pie)
        new Chart(document.getElementById('q3Chart'), {
            type: 'pie',
            data: {
                labels: chartData.q3.labels,
                datasets: [{
                    data: chartData.q3.data,
                    backgroundColor: bgColors,
                    borderColor: borderColors,
                    borderWidth: 1
                }]
            },
            options: {
                ...commonOptions,
                plugins: { ...commonOptions.plugins, title: { display: true, text: '3. 사이트 첫인상', color: '#fff', font: {size: 16} } }
            }
        });

        // Q4 Chart (Horizontal Bar)
        new Chart(document.getElementById('q4Chart'), {
            type: 'bar',
            data: {
                labels: chartData.q4.labels,
                datasets: [{
                    label: '응답 수',
                    data: chartData.q4.data,
                    backgroundColor: bgColors[3],
                    borderColor: borderColors[3],
                    borderWidth: 1,
                    borderRadius: 5
                }]
            },
            options: {
                ...commonOptions,
                indexAxis: 'y',
                plugins: { ...commonOptions.plugins, legend: { display: false }, title: { display: true, text: '4. 정보 찾기 (직관성)', color: '#fff', font: {size: 16} } }
            }
        });
    </script>
</body>
</html>
