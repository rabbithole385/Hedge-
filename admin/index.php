<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

redirect(current_admin() ? '/admin/dashboard.php' : '/admin/login.php');
