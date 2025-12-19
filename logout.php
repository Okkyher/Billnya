<?php
session_start();
session_unset();
session_destroy();
require_once 'included/function.php';
safe_redirect('index.php');
exit;
