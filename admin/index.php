<?php
require_once 'auth.php';

if (admin_is_authenticated()) {
    header('Location: dashboard.php');
    exit;
}

header('Location: ' . admin_get_login_url());
exit;

