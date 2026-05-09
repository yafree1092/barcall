<?php
	// $NAME = $_GET['cust'];

	// $tbl = $_GET['tb'];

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
foreach ($_GET as $key => $value) {
    if ($key != "my_key") {
        echo("<input type='hidden' name='$key' value='$value'/>");
    }
echo '<p><input type="submit"/></p>';	
}

?>
<html>
<body>

    <form action="" method="post">
  <!--  <p>1-st number: <input type="text" name="number1" /></p>
    <p>2-nd number: <input type="text" name="number2" /></p>
   
	<p><input type="submit"/></p>
	 -->

</body>
</html>