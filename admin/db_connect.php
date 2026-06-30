<?php
date_default_timezone_set('Asia/Manila');
date_default_timezone_get();
// Pharmacy branding (change here to rebrand the whole system)
if (!defined('PHARMACY_NAME')) { define('PHARMACY_NAME', 'MediCare Pharmacy'); }
if (!defined('PHARMACY_TAGLINE')) { define('PHARMACY_TAGLINE', 'Pharmacy Point of Sale'); }
// Database name
$database_name = "../data/data.db";

// Database Connection
$db = new SQLite3($database_name);
// Create Table "students" into Database if not exists 

?>