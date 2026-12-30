<?php
require_once __DIR__ . '/session_guard.php';
endSession();
header('Location: login.php');
exit;
