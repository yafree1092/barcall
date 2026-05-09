<?php

/**
  * Function to query information based on
  * a parameter: in this case, location.
  *
  */

if (isset($_GET["username"])) {

  try {
    require "data/config.php";
    require "data/common.php";

    $connection = new PDO($dsn, $username, $password, $options);
	
	$username = $_GET["username"];
	$password = $_GET["password"];
	echo $username;
//	$sql = "SELECT id, username, password FROM users WHERE username = $username";	//echo $sql;
	$sql = "SELECT id FROM users WHERE username = '$username' ";	//echo $sql;
	echo "--";

    // $location = $_POST['location'];

    $statement = $connection->prepare($sql);
    // $statement->bindParam(':location', $location, PDO::PARAM_STR);  SELECT id FROM users WHERE username = 'pds' and password = '109238'
    $statement->execute();

    $result = $statement->fetchAll();
	$json = json_encode($result);
	echo $json; 
	$arr =[];
	$i=0;
  }	  catch(PDOException $error) {
    echo $sql . "<br>" . $error->getMessage();
  }
}
?>
