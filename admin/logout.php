<?php
require_once __DIR__ . '/../includes/bootstrap.php';
unset($_SESSION['admin_id']);
redirect(APP_URL . '/admin/login.php');
