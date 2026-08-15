<?php
require 'includes/config.php';
$result = send_mail_message('balochiwear09@gmail.com', 'PHP Test', 'Hello from PHP', 'balochiwear09@gmail.com', 'Balochi Wear', 'balochiwear09@gmail.com');
var_dump($result);
