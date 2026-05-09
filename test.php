<?php
  require "data/config.php";
  //require "data/common.php";

//$components = parse_url($url, PHP_URL_QUERY);
//$component parameter is PHP_URL_QUERY
//parse_str($components, $results);
//print_r($results); 
	$NAME = $_GET['cust'];

	$tbl = $_GET['tb'];

  function removeday() {
	print_r($NAME); 
	print_r('<br>'); 
	print_r($tbl); 

	  echo 'Day removed'; 
	  }
function my_funciton(){
	echo "my_funciton";
}
  function removeday1() { echo 'Day removed'; }

  if (isset($_GET['remove'])) { return removeday(); }
  echo "<html>";
  
if (isset($_POST['submit']))
  require "data/config.php";
  require "data/common.php";

  try {
    $connection = new PDO($dsn, $username, $password, $options);
	$Calltype = "1";
    $new_call = array(
      "customerId" => $NAME,
      "tblnum"  => $tbl,
      "calltype" => $Calltype
    );
	
echo "-------";
print_r( $new_call);
echo "-------";
    $sql = sprintf(
"INSERT INTO %s (%s) values (%s)",
"calldata",
implode(", ", array_keys($new_call)),
":" . implode(", :", array_keys($new_call))
    );
print_r( $sql);

    $statement = $connection->prepare($sql);
    $statement->execute($new_call);
  } 
  catch(PDOException $error) {
    echo $sql . "<br>" . $error->getMessage();
  }  
echo "<meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\" /> ";

//echo "<body background='http://www.pdsmart.com/images/bg_content.png' >";  border=\"2\"
echo "<body >";
echo '<button onclick="my_funciton()">Click Me</button>';
echo "<form action='confirmfcard.php' method='post' enctype='multipart/form-data' name='form1' id='form1' accept-charset=\"UTF-8\">";
echo "<table bgcolor='white'>";
echo "<tr>";
echo "<td>";
echo "<h3>FCard</h3>";
echo "<h3>$NAME</h3>";
echo "<h3>$tbl</h3>";

echo "</td>";
echo "</tr>";
echo "<tr ><table  border=\"7\" style=\"border-color:blue\"> ";
//echo "<colgroup><col span=\"1\" style=\"width: 15%;\"><col span=\"1\" style=\"width: 70%;\"></colgroup>";
echo "<tr>";
echo "<td><table border=\"0\">";
echo "<tr><td>";
 // echo "<img src=\"$fotoperfilfburl\" width=\"150\" height=\"150\" border=\"6\" style=\"border-color:blue\"> ";
echo "</td>";
echo "<td border=\"0\">";
echo "<FONT COLOR=FFFFFF>FC</FONT>";
echo "</td>";
echo "<td border=\"2\"><table>";
 // echo  $user_profile['name']."<br><br>";
 // $name=$user_profile['name'];
 // echo $user."<br><br>";
// echo "<input name='usrName' type='text' id='usrName' size='25' value=$name onclick=\" this.value='';\" /><br>";
echo "<input name='cardAddress' type='text' id='cardAddress' size='25' value='address optional'  onclick=\" this.value='';\" /><br><br>";
 echo "<input name='cardPhone' type='text' id='cardPhone' size='25' value='phone optional'  onclick=\" this.value='';\" />";
 echo "<br><input name='dum' type='text' id='dum' size='35' value='' style=\"line-height:1px;visibility:hidden\" onclick=\" this.value='';\" />";
echo "</tr>";
 
echo "</table></td>";
echo "</tr>";
echo "</tr>";
echo "</table>";
//echo "<tr>";
//echo "<td>";
//echo "<h3>Change Picture</h3>";
//echo "</td>";
//echo "<td>";
//echo "<input name='ufile' type='file' id='ufile' size='50' />";
//echo "</td>";
//echo "</tr>";
/*
echo "<tr>";
echo "<td><h3>First Name:</h3>";
echo "</td>";
echo "<td>";
echo "<input name='FirstName' type='text' id='FirstName' size='50' />";
echo "</td>";
echo "</tr>";

echo "<tr>";
echo "<td><h3>Middle:</h3>";
echo "</td>";
echo "<td>";
echo "<input name='Middle' type='text' id='Middle' size='10' />";
echo "</td>";
echo "</tr>";

echo "<tr>";
echo "<td><h3>Last Name:</h3>";
echo "</td>";
echo "<td>";
echo "<input name='LastName' type='text' id='LastName' size='50' />";
echo "</td>";
echo "</tr>";


echo "<tr>";
echo "<td><h3>Street Address:</h3>";
echo "</td>";
echo "<td>";
echo "<input name='StreetAddress' type='text' id='StreetAddress' size='50' />";
echo "</td>";
echo "</tr>";

echo "<tr>";
echo "<td><h3>Bld or Apt:</h3>";
echo "</td>";
echo "<td>";
echo "<input name='BldApt' type='text' id='BldApt' size='50' />";
echo "</td>";
echo "</tr>";

echo "<tr>";
echo "<td><h3>City:</h3>";
echo "</td>";
echo "<td>";
echo "<input name='City' type='text' id='City' size='50' />";
echo "</td>";
echo "</tr>";
$select_box_name = "roger";
echo "<tr>";
echo "<td><h3>State:</h3>";
echo "</td>";
echo "<td>";

if (isset($_POST['submit']))
    $key_selected=$_POST[$select_box_name];
echo listUSStates($state_values,$select_box_name,$key_selected);
echo "</td>";
echo "</tr>";

echo "<tr>";
echo "<td><h3>State:</h3>";
echo "</td>";
echo "<td>";
echo "<input name='State' type='text' id='State' size='50' />";
echo "</td>";
echo "</tr>";

echo "<tr>";
echo "<td><h3>ZIP:</h3>";
echo "</td>";
echo "<td>";
echo "<input name='ZIP' type='text' id='ZIP' size='50' />";
echo "</td>";
echo "</tr>";

$select_box_namec = "rogerc";
echo "<tr>";
echo "<td><h3>Country:</h3>";
echo "</td>";
echo "<td>";

if (isset($_POST['submit']))
  require "data/config.php";
  require "data/common.php";

  try {
    $connection = new PDO($dsn, $username, $password, $options);
	$Calltype = "1"
    $new_call = array(
      "customerId" => $NAME,
      "tblnum"  => $tbl,
      "calltype" => $Calltype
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
  }echo listCountries($countries_values,$select_box_namec,$key_selectedc);
echo "</td>";
echo "</tr>";

echo "<tr>";
echo "<td><h3>Telephone:</h3>";
echo "</td>";
echo "<td>";
echo "<input name='Telephone' type='text' id='Telephone' size='50' />";
echo "</td>";
echo "</tr>";
*/

echo "<tr>";
echo "<td>";
echo "</td>";
echo "</tr>";
echo "</table><br>";
echo "<INPUT TYPE = \"Submit\" Name = \"Submit1\" VALUE = \"Next\">";

echo "</form>";
echo "</body>";
echo "</html>";

  
?>

<!--
// <!DOCTYPE html><html><title>Days</title><body>

  // <a href="" onclick="removeday(event)" class="deletebtn">Delete</a>

  // <script>
  // async function removeday(e) {
    // e.preventDefault(); 
    // document.body.innerHTML+= '<br>'+ await(await fetch('?remove=1')).text();
  // }
  // </script>

// </body></html>
-->