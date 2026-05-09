<?php

/**
  * Function to query information based on
  * a parameter: in this case, location.
  *
  */

if (isset($_GET["customerId"])) {

  try {
    require "data/config.php";
    require "data/common.php";

    $connection = new PDO($dsn, $username, $password, $options);
	
	$customerId = $_GET["customerId"];
	//echo $customerId;
    $sql = "SELECT *
    FROM calldata
	WHERE customerId = $customerId
    order by callId
    LIMIT 3";
	//echo $sql;
	//echo "--";

    // $location = $_POST['location'];

    $statement = $connection->prepare($sql);
    // $statement->bindParam(':location', $location, PDO::PARAM_STR);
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
