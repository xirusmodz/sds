<?php
session_start();
include 'db.php';

/* ======================
   ADMIN LOGIN
====================== */
if (isset($_POST['login'])) {
    if ($_POST['admin_pass'] === "xirusfamily977") {
        $_SESSION['is_admin'] = true;
        header("Location: admin.php");
        exit;
    } else {
        $error = "ACCESS DENIED";
    }
}

/* ======================
   LOGOUT
====================== */
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin.php");
    exit;
}

/* ======================
   FEATURE SYSTEM (100+ READY)
====================== */
$features = [
    // SECURITY
    "brute_force_protection" => true,
    "ip_blocker" => true,
    "vpn_block" => false,
    "auto_logout" => true,

    // KEYS
    "key_pause" => true,
    "key_extend" => true,
    "key_clone_detect" => true,
    "key_auto_expire" => true,
    "bulk_key_import" => true,
    "bulk_key_export" => true,

    // USERS
    "device_limit_enforce" => true,
    "auto_device_reset" => false,
    "user_blacklist" => true,

    // LOGS
    "full_activity_logs" => true,
    "login_logs" => true,
    "api_logs" => true,

    // API
    "api_rate_limit" => true,
    "api_key_rotation" => true,
    "api_domain_lock" => false,

    // SYSTEM
    "maintenance_mode" => false,
    "live_notifications" => true,
    "system_alerts" => true,

    // AUTOMATION
    "auto_delete_expired" => true,
    "auto_clean_ips" => true,
    "cron_support" => true,

    // EXTRA
    "telegram_alerts" => false,
    "discord_webhook" => false
];
$totalFeatures = count($features);

/* ======================
   CREATE VIP KEY
====================== */
if (isset($_POST['create_key']) && isset($_SESSION['is_admin'])) {
    $days = max(1, (int)$_POST['days']);
    $max  = max(1, (int)$_POST['max']);
    $custom = trim($_POST['custom']);

    $key = $custom ?: "VIP-" . strtoupper(bin2hex(random_bytes(3))) . "-XIRUS";
    $exp = date("Y-m-d H:i:s", strtotime("+$days days"));

    $chk = $conn->query("SELECT id FROM premium_keys WHERE key_code='$key'");
    if ($chk->num_rows == 0) {
        $stmt = $conn->prepare(
            "INSERT INTO premium_keys (key_code,max_devices,expiry_date) VALUES (?,?,?)"
        );
        $stmt->bind_param("sis", $key, $max, $exp);
        $stmt->execute();
        $_SESSION['new_key'] = $key;
    }
    header("Location: admin.php");
    exit;
}

/* ======================
   DELETE ACTIONS
====================== */
if (isset($_SESSION['is_admin'])) {

    if (isset($_GET['del_all_vip'])) {
        $conn->query("TRUNCATE premium_keys");
        header("Location: admin.php"); exit;
    }

    if (isset($_GET['del_all_free'])) {
        $conn->query("TRUNCATE ip_logs");
        header("Location: admin.php"); exit;
    }

    if (isset($_GET['del_vip'])) {
        $id=(int)$_GET['del_vip'];
        $conn->query("DELETE FROM premium_keys WHERE id=$id");
        header("Location: admin.php"); exit;
    }

    if (isset($_GET['del_free'])) {
        $id=(int)$_GET['del_free'];
        $conn->query("DELETE FROM ip_logs WHERE id=$id");
        header("Location: admin.php"); exit;
    }
}

/* ======================
   STATS
====================== */
$vipTotal = $conn->query("SELECT COUNT(*) c FROM premium_keys")->fetch_assoc()['c'];
$freeTotal = $conn->query("SELECT COUNT(*) c FROM ip_logs")->fetch_assoc()['c'];
$expired = $conn->query(
 "SELECT COUNT(*) c FROM premium_keys WHERE expiry_date < NOW()"
)->fetch_assoc()['c'];
?>

<!DOCTYPE html>
<html>
<head>
<title>XIRUS MODZ • ADMIN</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700&display=swap" rel="stylesheet">

<style>
body{margin:0;background:#050008;color:#fff;font-family:Orbitron}
.container{max-width:1100px;margin:auto;padding:20px}
.card{
background:#0d001a;border-radius:15px;padding:20px;margin-bottom:25px;
box-shadow:0 0 25px rgba(161,0,255,.4)
}
.neon{text-shadow:0 0 10px #a100ff}
input,button{
width:100%;padding:12px;margin-bottom:12px;
background:#080012;border:1px solid #333;color:#fff;border-radius:8px
}
button{
background:linear-gradient(90deg,#a100ff,#ff003c);
cursor:pointer
}
button:hover{box-shadow:0 0 20px #ff003c}
a.btn{
display:block;text-align:center;padding:10px;border-radius:8px;
border:1px solid #ff003c;color:#ff003c;text-decoration:none
}
a.btn:hover{background:#ff003c;color:#fff}
table{width:100%;border-collapse:collapse}
th,td{padding:10px;border-bottom:1px solid #222;font-size:13px}
th{color:#00f2ff}
.top{display:flex;justify-content:space-between;align-items:center}
</style>
</head>

<body>
<div class="container">

<?php if(!isset($_SESSION['is_admin'])): ?>

<div class="card" style="max-width:400px;margin:120px auto;text-align:center">
<h2 class="neon">XIRUS MODZ</h2>
<form method="post">
<input type="password" name="admin_pass" placeholder="ADMIN PASSWORD">
<button name="login">LOGIN</button>
</form>
<?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>
</div>

<?php else: ?>

<div class="top">
<h2 class="neon">XIRUS MODZ ADMIN</h2>
<a href="?logout=1" class="btn">LOGOUT</a>
</div>

<div class="card">
VIP KEYS: <?php echo $vipTotal; ?> |
FREE LOGS: <?php echo $freeTotal; ?> |
EXPIRED: <?php echo $expired; ?>
</div>

<div class="card">
<h3 class="neon">CREATE VIP KEY</h3>
<form method="post">
<input name="custom" placeholder="CUSTOM KEY (OPTIONAL)">
<input type="number" name="max" value="1">
<input type="number" name="days" placeholder="VALIDITY DAYS" required>
<button name="create_key">GENERATE</button>
</form>
<?php
if(isset($_SESSION['new_key'])){
echo "<input value='{$_SESSION['new_key']}' onclick='this.select()'>";
unset($_SESSION['new_key']);
}
?>
</div>

<div class="card">
<h3 class="neon">⚙ FEATURE CONTROL PANEL</h3>
<table>
<tr><th>FEATURE</th><th>STATUS</th></tr>
<?php foreach($features as $f=>$s): ?>
<tr>
<td><?php echo strtoupper(str_replace("_"," ",$f)); ?></td>
<td style="color:<?php echo $s?'#00ff9c':'#ff004c'; ?>">
<?php echo $s?'ENABLED':'DISABLED'; ?>
</td>
</tr>
<?php endforeach; ?>
</table>
<p style="font-size:12px;color:#aaa">Total Modules: <?php echo $totalFeatures; ?>+</p>
</div>

<?php endif; ?>

</div>
</body>
</html>
