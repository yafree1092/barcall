<?php

/**
  * Function to query information based on
  * a parameter: in this case, location.
  *
  */

if (isset($_POST['submit'])) {
  try {
    require "data/config.php";
    require "data/common.php";

    $connection = new PDO($dsn, $username, $password, $options);

    $sql = "SELECT *
    FROM calldata
    order by callId";

    // $location = $_POST['location'];

    $statement = $connection->prepare($sql);
    // $statement->bindParam(':location', $location, PDO::PARAM_STR);
    $statement->execute();

    $result = $statement->fetchAll();
	$json = json_encode($result);
	echo $json; 
	$arr =[];
	$i=0;
	// foreach($result as $row) {
	   
	   // $_callId = $row['callId'];
	   // $_customerId = $row['customerId'];
	   // $_tblnum = $row['tblnum'];
	   // $_calltype = $row['calltype'];
	   // $item=[];
	   // $item[0]=$_callId ;
	   // $item[1]=$_customerId ;
	   // $item[2]=$_tblnum ;
	   // $item[3]=$_calltype ;
	   // $arr[$i] = $item;
	   // $i +=1;
	  // // $n = $row['n'];
	  // // $k = $row['k'];
	  // } 
  }	  catch(PDOException $error) {
    echo $sql . "<br>" . $error->getMessage();
  }
}
?>
<?php require "templates/header.php"; ?>

<?php
if (isset($_POST['submit'])) {
  if ($result && $statement->rowCount() > 0) { ?>
    <h2>Results</h2>
	<?php echo json_encode($arr); ?>
 <!--   <table>
      <thead>
<tr>
  <th>id</th>
  <th>custnum</th>
  <th>tblnum</th>
  <th>type</th>
</tr>
      </thead>
      <tbody>
  <?php foreach ($result as $row) { ?>
      <tr>
<td><?php echo escape($row["callId"]); ?></td>
<td><?php echo escape($row["customerId"]); ?></td>
<td><?php echo escape($row["tblnum"]); ?></td>
<td><?php echo escape($row["calltype"]); ?></td>
      </tr>
    <?php } ?>
      </tbody>
  </table> -->
  <?php } else { ?>
    > No results found for <?php echo escape($_POST['location']); ?>.
  <?php }
} ?>

<h2></h2>

<form method="post">
  <input type="submit" name="submit" value="View Results">
</form>

<a href="index.php">Back to home</a>

<?php require "templates/footer.php"; ?>