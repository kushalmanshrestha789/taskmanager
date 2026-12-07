<?php
require __DIR__ . '/includes/init.php';

$_SESSION = [];
session_destroy();

session_start();
set_flash('You have been logged out.');
redirect('login.php');
