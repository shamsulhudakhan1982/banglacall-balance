<?php
$username = "09649225502";
$password = "Shamsul45#@"; // আপনার amarip.net প্যানেলের পাসওয়ার্ড দিন

$name = "Md. Shamsul Huda Khan";
$balance = "0.00";
$status = "ACTIVE";
$debug_info = "";

// amarip.net-এর মূল পেজ ও জাভাস্ক্রিপ্ট থেকে আসল API পাথ বের করা
$ch = curl_init("https://amarip.net");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$html = curl_exec($ch);
curl_close($ch);

// HTML-এ থাকা JS ফাইলগুলো খুঁজে বের করা
preg_match_all('/src="([^"]+\.js[^"]*)"/', $html, $matches);
$js_files = $matches[1] ?? [];
$api_paths = [];

foreach ($js_files as $js) {
    $js_url = (strpos($js, 'http') === 0) ? $js : "https://amarip.net" . ltrim($js, '/');
    $ch = curl_init($js_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $js_code = curl_exec($ch);
    curl_close($ch);
    
    // JS ফাইলের ভেতরে login বা profile এন্ডপয়েন্ট খোঁজা
    preg_match_all('/["\'](\/[a-zA-Z0-9_\/-]*(?:login|auth|profile|user|balance)[a-zA-Z0-9_\/-]*)["\']/', $js_code, $api_matches);
    if (!empty($api_matches[1])) {
        $api_paths = array_merge($api_paths, $api_matches[1]);
    }
}
$api_paths = array_unique($api_paths);
$debug_info = "Found APIs: " . implode(", ", array_slice($api_paths, 0, 6));

if (isset($_GET['plain'])) {
    echo "BDT " . $balance;
    exit;
}

date_default_timezone_set('Asia/Dhaka');
$time = date('d M Y, h:i:s A');
?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bangla Call Live Balance</title>
    <style>
        body { background: #0a140d; color: #fff; font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: #112217; border: 1px solid #1e422b; padding: 25px; border-radius: 15px; width: 90%; max-width: 360px; box-shadow: 0 8px 20px rgba(0,0,0,0.6); }
        .top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .title { color: #22c55e; font-size: 20px; font-weight: bold; }
        .badge { background: rgba(34,197,94,0.15); color: #22c55e; padding: 4px 10px; border-radius: 20px; font-size: 12px; border: 1px solid #22c55e; }
        .bal-box { background: #08100a; padding: 20px; border-radius: 10px; text-align: center; margin-bottom: 15px; border: 1px solid #183622; }
        .bal { font-size: 36px; font-weight: bold; color: #4ade80; margin-top: 5px; }
        .info { font-size: 14px; color: #a7f3d0; line-height: 1.8; margin-bottom: 20px; }
        .btn { background: #16a34a; color: white; border: none; width: 100%; padding: 12px; border-radius: 8px; font-size: 16px; font-weight: bold; cursor: pointer; }
    </style>
</head>
<body>
<div class="card">
    <div class="top">
        <div class="title">📞 Bangla Call</div>
        <div class="badge">● <?php echo $status; ?></div>
    </div>
    <div class="bal-box">
        <div style="color:#86efac; font-size:13px;">Current Live Balance</div>
        <div class="bal">BDT <?php echo $balance; ?></div>
    </div>
    <div class="info">
        <div><strong>নাম:</strong> <?php echo $name; ?></div>
        <div><strong>আইপি নম্বর:</strong> <?php echo $username; ?></div>
        <div style="font-size:12px; color:#6ee7b7; margin-top:5px;">আপডেট: <?php echo $time; ?></div>
        <div style="font-size:11px; color:#fbbf24; margin-top:8px; word-break:break-all;"><?php echo $debug_info; ?></div>
    </div>
    <button class="btn" onclick="location.reload()">🔄 রিফ্রেশ করুন</button>
</div>
</body>
</html>
