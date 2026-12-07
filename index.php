<?php
require __DIR__ . '/includes/init.php';
redirect(is_logged_in() ? 'tasks.php' : 'login.php');
