<?php
$username = "09649225502";
$password = "Shamsul45#@"; // আপনার amarip.net প্যানেলের পাসওয়ার্ড দিন

$name = "Md. Shamsul Huda Khan";
$balance = "0.00";
$status = "ACTIVE";

function get_url($u) {
    $c = curl_init($u);
    curl_setopt($c, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($c, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($c, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($c, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36");
    $r = curl_exec($c);
    curl_close($c);
    return $r;
}

$html = get_url("https://amarip.net");
preg_match_all('/src=["\']([^"\']+)["\']/', $html, $all);

$login_path = "";
$profile_path = "";
foreach (($all[1] ?? []) as $p) {
    if (strpos($p, 'login.js') !== false) $login_path = $p;
    if (strpos($p, 'profile.js') !== false) $profile_path = $p;
}

$login_js = $login_path ? get_url("https://amarip.net" . ltrim($login_path, '/')) : "Not found";
$profile_js = $profile_path ? get_url("https://amarip.net" . ltrim($profile_path, '/')) : "Not found";

// JS কোডের ভেতর থেকে API বা Fetch/Ajax কলগুলো ফিল্টার করা
preg_match_all('/(?:fetch|ajax|post|get|url|api|endpoint|server)[^\n;]{0,120}/i', $login_js, $l_matches);
preg_match_all('/(?:fetch|ajax|post|get|url|api|endpoint|server)[^\n;]{0,120}/i', $profile_js, $p_matches);

$l_out = htmlspecialchars(implode(" | ", array_slice($l_matches[0] ?? [], 0, 5)));
$p_out = htmlspecialchars(implode(" | ", array_slice($p_matches[0] ?? [], 0, 5)));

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
        body { background: #0a140d; color: #fff; font-family: sans-serif; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 15px; }
        .card { background: #112217; border: 1px solid #1e422b; padding: 25px; border-radius: 15px; width: 100%; max-width: 380px; box-shadow: 0 8px 20px rgba(0,0,0,0.6); }
        .top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .title { color: #22c55e; font-size: 20px; font-weight: bold; }
        .badge { background: rgba(34,197,94,0.15); color: #22c55e; padding: 4px 10px; border-radius: 20px; font-size: 12px; border: 1px solid #22c55e; }
        .bal-box { background: #08100a; padding: 20px; border-radius: 10px; text-align: center; margin-bottom: 15px; border: 1px solid #183622; }
        .bal { font-size: 36px; font-weight: bold; color: #4ade80; margin-top: 5px; }
        .info { font-size: 14px; color: #a7f3d0; line-height: 1.8; margin-bottom: 20px; }
        .btn { background: #16a34a; color: white; border: none; width: 100%; padding: 12px; border-radius: 8px; font-size: 16px; font-weight: bold; cursor: pointer; }
        .debug { font-size: 10px; color: #fbbf24; margin-top: 10px; word-break: break-all; background: #08100a; padding: 8px; border-radius: 6px; }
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
        <div class="debug">
            <strong>Paths:</strong> <?php echo "$login_path | $profile_path"; ?><br><br>
            <strong>Login Calls:</strong> <?php echo $l_out; ?><br><br>
            <strong>Profile Calls:</strong> <?php echo $p_out; ?>
        </div>
    </div>
    <button class="btn" onclick="location.reload()">🔄 রিফ্রেশ করুন</button>
</div>
</body>
</html>
