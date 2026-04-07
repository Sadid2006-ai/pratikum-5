<?php
require_once 'sk1.php';

session_unset();    
session_destroy();

echo 'Session telah dihapus';
?>