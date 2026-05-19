<?php
session_start();

// INIT ON FIRST LOAD ONLY
if (!isset($_SESSION['balance'])) {
    $_SESSION['balance'] = 1000;
    $_SESSION['logged'] = false;
}

$username = "admin";
$password = "1234";

$message = "";

// LOGIN
if (isset($_POST['login'])) {

    if ($_POST['username'] == $username && $_POST['password'] == $password) {
        $_SESSION['logged'] = true;
        $message = "Login successful";
    } else {
        $message = "Wrong credentials";
    }
}

// DEPOSIT
if (isset($_POST['deposit'])) {

    if (!$_SESSION['logged']) {
        $message = "You must login first";
    } else {

        $amount = $_POST['amount'];

        if ($amount > 0) {
            $_SESSION['balance'] += $amount;
            $message = "Deposited: $amount";
        } else {
            $message = "Invalid amount";
        }
    }
}

// WITHDRAW
if (isset($_POST['withdraw'])) {

    if (!$_SESSION['logged']) {
        $message = "You must login first";
    } else {

        $amount = $_POST['amount'];

        if ($amount <= 0) {
            $message = "Invalid amount";
        }
        elseif ($amount > $_SESSION['balance']) {
            $message = "Not enough balance";
        }
        else {
            $_SESSION['balance'] -= $amount;
            $message = "Withdrawn: $amount";
        }
    }
}

?>

<!DOCTYPE html>
<html>
<head>
<title>Bank App</title>

<style>

body{
    margin:0;
    font-family:Arial;
    background:linear-gradient(135deg,#4facfe,#00f2fe);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.card{
    width:380px;
    background:white;
    padding:25px;
    border-radius:16px;
    box-shadow:0 10px 30px rgba(0,0,0,0.2);
}

h2{
    text-align:center;
    margin-bottom:15px;
}

input{
    width:100%;
    padding:12px;
    margin:6px 0;
    border:1px solid #ddd;
    border-radius:10px;
}

button{
    width:100%;
    padding:12px;
    margin-top:8px;
    border:none;
    border-radius:10px;
    font-weight:bold;
    cursor:pointer;
}

.login{
    background:#007bff;
    color:white;
}

.deposit{
    background:#28a745;
    color:white;
}

.withdraw{
    background:#dc3545;
    color:white;
}

.balance{
    text-align:center;
    font-size:22px;
    margin:15px 0;
    font-weight:bold;
}

.msg{
    text-align:center;
    color:#333;
    margin-bottom:10px;
}

.lock{
    text-align:center;
    font-size:12px;
    color:gray;
}

</style>

</head>

<body>

<div class="card">

<h2>💳 Simple Bank</h2>

<div class="balance">
Balance: <?php echo $_SESSION['balance']; ?> $
</div>

<div class="msg">
<?php echo $message; ?>
</div>

<!-- LOGIN -->
<form method="POST">
    <input type="text" name="username" placeholder="Username">
    <input type="password" name="password" placeholder="Password">
    <button class="login" name="login">Login</button>
</form>

<hr>

<!-- OPERATIONS -->
<form method="POST">
    <input type="number" name="amount" placeholder="Enter amount" min="1">

    <button class="deposit" name="deposit">Deposit</button>
    <button class="withdraw" name="withdraw">Withdraw</button>
</form>

<?php if (!$_SESSION['logged']) { ?>
    <div class="lock">🔒 Login required for transactions</div>
<?php } ?>

</div>

</body>
</html>