<?php
$NAME = $_GET['customerId'];

$tbl = $_GET['tblnum'];
$type = $_GET['calltype'];
$done = $_GET['done'];

$filename = 'test.txt';
$somecontent = "Add this to the file\n";
// $somecontent =  strval($NAME) + "## " + strval($tbl) + "## " + strval($type) ;
//$somecontent =  (string)$NAME + "## " + (string)$tbl + "## " + (string)$type ;

  require "data/config.php";
  require "data/common.php";

  try {
    $connection = new PDO($dsn, $username, $password, $options);

    $new_call = array(
      "customerId" => $NAME,
      "tblnum"  => $tbl,
      "calltype" => $type,
      "done" => $done
    );

    $sql = sprintf(
"INSERT INTO %s (%s) values (%s)",
"calldata",
implode(", ", array_keys($new_call)),
":" . implode(", :", array_keys($new_call))
    );

    $statement = $connection->prepare($sql);
    $statement->execute($new_call);
  } catch(PDOException $error) {
    echo $sql . "<br>" . $error->getMessage();
  }





// Let's make sure the file exists and is writable first.
if (is_writable($filename)) {
    if (!$handle = fopen($filename, 'a+')) {
         echo "Cannot open file ($filename)";
         exit;
    }
    if (fwrite($handle, $somecontent) === FALSE) {
        echo "Cannot write to file ($filename)";
        exit;
    }


    fclose($handle);
	
}
 else {
    echo "The file $filename is not writable";
}
	header("Location: https://bcyaya.000webhostapp.com/brkol.html?customerId=575&tblnum=21");
die();
function addNumbers_z() {
	$NAME = $_GET['cust'];

	$tbl = $_GET['tb'];
    $res =$NAME + $tbl;
	echo $res;
}

function addNumbers($firstNumber, $secondNumber) {
    $res = $firstNumber + $secondNumber;
	echo $res;
}

// if (isset($_POST['number1']) && isset($_POST['number2'])) {
    // $result = addNumbers(intval($_POST['number1']), intval($_POST['number2']));
// }
if (isset($_POST['number1']) && isset($_POST['number2'])) {
    $result = addNumbers_z(intval($_POST['number1']), intval($_POST['number2']));
}
// foreach ($_GET as $key => $value) {
    // if ($key != "my_key") {
        // echo("<input type='hidden' name='$key' value='$value'/>");
    // }
// echo '<p><input type="submit"/></p>';	
// }

?>
<html>
<body>

    <form action="" method="post">
  <!--  <p>1-st number: <input type="text" name="number1" /></p>
    <p>2-nd number: <input type="text" name="number2" /></p>
   
	<p><input type="submit"/></p>
	https://bcyaya.000webhostapp.com/myfile.php?customerId=445575&tblnum=444&calltype=0&done=1
	 -->

</body>
</html>