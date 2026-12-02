<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

redirect(current_user() ? '/user/dashboard.php' : '/auth/login.php');
