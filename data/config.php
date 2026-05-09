<?php

/**
  * Configuration for database connection
  *
  */

$host       = "localhost";
$username   = "id17493191_bcyaya";
$password   = "|2ydFnd%_9f44)8V";
$dbname     = "id17493191_test"; // will use later
$dsn        = "mysql:host=$host;port=3306;dbname=$dbname"; // will use later
$options    = array(
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
              );