<?php
// ১. এখানে আপনার বাংলা কল সার্ভার থেকে ব্যালেন্স আনার কোড থাকবে
// (আপনার বর্তমান কোডে যেভাবে $balance বা ব্যালেন্স ভেরিয়েবলটি আছে, সেটি এখানেই থাকবে)

// ২. Softphone অ্যাপের পপ-আপ ব্যালেন্সের জন্য এই অংশটি বসান:
if (isset($_GET['raw'])) {
    header('Content-Type: text/plain');
    echo "BDT " . $balance; // আপনার কোডে ব্যালেন্সের ভেরিয়েবল নাম অন্য কিছু হলে সেটি দিন
    exit;
}
?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bangla Call Live Balance</title>
    <!-- আপনার বর্তমান CSS স্টাইলগুলো এখানে থাকবে -->
</head>
<body>
    <!-- আপনার বর্তমান কার্ডের HTML কোডগুলো এখানে থাকবে -->
    <!-- (খেয়াল রাখবেন একদম নিচে যেন বাড়তি ?raw=1 লেখা না থাকে) -->
</body>
</html>
<?php
echo "BANGLA CALL SERVER WORKING";
?>
<?php
$username = "09649225502";
$password = "Shamsul45#@"; // আপনার amarip.net প্যানেলের পাসওয়ার্ড দিন

$name = "Md. Shamsul Huda Khan";
$balance = "0.00";
$status = "ACTIVE";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://amarip.net");
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(["username" => $username, "password" => $password]));
curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json", "Accept: application/json"]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$login_res = curl_exec($ch);
$login_data = json_decode($login_res, true);
$token = $login_data['token'] ?? ($login_data['access_token'] ?? '');

$headers = ["Accept: application/json"];
if (!empty($token)) {
    $headers[] = "Authorization: Bearer " . $token;
}

curl_setopt($ch, CURLOPT_URL, "https://amarip.net");
curl_setopt($ch, CURLOPT_POST, false);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
$profile_res = curl_exec($ch);
curl_close($ch);

$profile_data = json_decode($profile_res, true);
if (isset($profile_data['balance'])) {
    $balance = number_format((float)$profile_data['balance'], 2);
} elseif (isset($profile_data['data']['balance'])) {
    $balance = number_format((float)$profile_data['data']['balance'], 2);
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
    </div>
    <button class="btn" onclick="location.reload()">🔄 রিফ্রেশ করুন</button>
</div>
</body>
</html>
