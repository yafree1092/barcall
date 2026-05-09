//<?php

//echo "zzz";
// The solution:
// $NAME = $_GET['cust'];
// $tbl = $_GET['tb'];
// $type = $_GET['type'];
// parse_str($NAME, $get_array);

// print_r($get_array);
// Bad:
// echo $NAME;
// echo $tbl;
// echo $type;
// that one is vulnerable to XSS
// Good:
//echo htmlspecialchars($NAME);
// $parts = parse_url($url);
// echo $parts
// parse_str($parts['query'], $query);
// echo $query['email'];

// ?>
<!DOCTYPE html>
<html>
	
<head>
	<title>
		How to call PHP function
		on the click of a Button ?
	</title>
</head>

<body style="text-align:center;">
	
	<h1 style="color:green;">
		RESTNAME
	</h1>
	
	<h4>
	zz
	</h4>
	
	<?php
		//$NAME = isset($_GET['cust']);
		//$tbl = isset($_GET['tbl']);

		 if(array_key_exists('button1', $_POST)) {
			 button1();
		 }
		// else if(array_key_exists('button2', $_POST)) {
			 // button3();
		 // }
		else if(array_key_exists('button2', $_POST)) {
			 button3();
		 }
		 
		function button3() {
			echo '';
			// $NAME = $_GET['cust'];
			// $tbl = $_GET['tb'];
			// echo $NAME;
			// echo '<br>';
			// echo '<br>';
			// echo $tbl;
		}
		function button1() {
			$NAME = $_GET['customerId'];
			$tbl = $_GET['tblnum'];
			echo $NAME;
			echo '<br>';
			echo $tbl;
//echo $type;

			echo "This is Button1 that is selected";
		}
		function button4() {
			$NAME = $_GET['customerId'];
			$tbl = $_GET['tblnum'];
			echo $NAME;
			echo '<br>';
			echo $tbl;
//echo $type;

			echo "This is Button4 that is selected";
		}
		
		function button2() {
			echo "This is Button2 that is selected";
			$NAME = $_GET['customerId'];
			$tbl = $_GET['tblnum'];
			echo $NAME;
			echo $tbl;
			echo "This is Button2 that is selected";
		}
	?>

	<form method="post">
		<input type="submit" name="button1"
				class="button" value="Button1" />
		<br>
		<input type="submit" name="button2"
				class="button" value="Button2" />
		<br>
		<input type="submit" name="button3"
				class="button" value="menu" />
		<br>
		<input type="submit" name="button4"
				class="button" value="but" />
	</form>
</head>

</html>
