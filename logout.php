<?php
require 'config/database.php';
session_destroy();
session_start();
set_flash('info', 'You have been logged out.');
header('Location: index.php');
exit;