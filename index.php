<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$username = "09649225502";
$password = "Shamsul45#@"; // এখানে আপনার amarip.net প্যানেলের পাসওয়ার্ড দিন

$name = "Md. Shamsul Huda Khan";
$balance = "0.00";
$status = "ACTIVE";

$cookie = "/tmp/cookie.txt";
$ch = curl_init("https://amarip.net");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_COOKIEJAR, $cookie);
curl_setopt($ch, CURLOPT_COOKIEFILE, $cookie);
curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36");
curl_exec($ch);
curl_close($ch);

function fetch_file($path, $cookie) {
    $ch = curl_init("https://amarip.net" . $path);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_COOKIEFILE, $cookie);
    curl_setopt($ch, CURLOPT_REFERER, "https://amarip.net");
    curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36");
    $res = curl_exec($ch);
    curl_close($ch);
    return $res;
}

$login_js = fetch_file("/static/js/pages/login.js", $cookie);
$profile_js = fetch_file("/static/js/pages/profile.js", $cookie);
$dashboard_js = fetch_file("/static/js/pages/dashboard.js", $cookie);

preg_match_all('/["\'](\/api\/[a-zA-Z0-9_\/-]+)["\']/', $login_js . "\n" . $profile_js . "\n" . $dashboard_js, $m);
$apis = array_unique($m[1] ?? []);
$found_apis = implode(" | ", $apis);

$login_ep = "";
$prof_ep = "";
foreach ($apis as $ep) {
    if (strpos($ep, 'login') !== false || strpos($ep, 'auth') !== false) {
        $login_ep = $ep;
    }
    if (strpos($ep, 'profile') !== false || strpos($ep, 'dashboard') !== false || strpos($ep, 'user') !== false) {
        $prof_ep = $ep;
    }
}

$api_debug = "";
if ($login_ep) {
    $ch = curl_init("https://amarip.net" . $login_ep);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(["username" => $username, "password" => $password]));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json", "Accept: application/json"]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_COOKIEJAR, $cookie);
    curl_setopt($ch, CURLOPT_COOKIEFILE, $cookie);
    curl_setopt($ch, CURLOPT_REFERER, "https://amarip.net");
    $l_res = curl_exec($ch);
    curl_close($ch);

    $l_data = json_decode($l_res, true);
    $token = $l_data['token'] ?? ($l_data['access_token'] ?? ($l_data['data']['token'] ?? ''));

    if ($prof_ep) {
        $headers = ["Accept: application/json"];
        if ($token) {
            $headers[] = "Authorization: Bearer " . $token;
        }
        $ch = curl_init("https://amarip.net" . $prof_ep);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_COOKIEFILE, $cookie);
        curl_setopt($ch, CURLOPT_REFERER, "https://amarip.net");
        $p_res = curl_exec($ch);
        curl_close($ch);

        if (preg_match('/"(?:balance|credit|amount)"\s*:\s*"?([0-9.]+)"?/i', $p_res, $bm)) {
            $balance = number_format((float)$bm[1], 2);
        } else {
            $api_debug = "Prof Res: " . htmlspecialchars(substr($p_res, 0, 150));
        }
    }
}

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
        <?php if ($balance == "0.00"): ?>
        <div class="debug">
            <strong>APIs:</strong> <?php echo $found_apis; ?><br><br>
            <?php echo $api_debug; ?>
        </div>
        <?php endif; ?>
    </div>
    <button class="btn" onclick="location.reload()">🔄 রিফ্রেশ করুন</button>
</div>
</body>
</html>
