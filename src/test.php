<?php
require 'config/database.php';
$db = Database::conectar();
print_r($db->query("SHOW TABLES")->fetchAll());