<?php
require_once __DIR__ . '/includes/bootstrap.php';
logoutUser();
redirect(APP_URL . '/index.php');
