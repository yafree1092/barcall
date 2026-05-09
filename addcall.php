<?php

/**
  * Use an HTML form to create a new entry in the
  * users table.
  *
  */


if (isset($_POST['submit'])) {
  require "data/config.php";
  require "data/common.php";

  try {
    $connection = new PDO($dsn, $username, $password, $options);

    $new_call = array(
      "customerId" => $_POST['customerId'],
      "tblnum"  => $_POST['tblnum'],
      "calltype" => $_POST['calltype'],
      "done" => $_POST['done']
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

}
?>

<?php require "templates/header.php"; ?>

<?php if (isset($_POST['submit']) && $statement) { ?>
  > <?php echo $_POST['tblnum']; ?> successfully added.
<?php } ?>

<h2>Add a Call</h2>

<form method="post">
  <label for="customerId">customerId</label>
  <input type="text" name="customerId" id="customerId">
  <label for="tblnum">tblnum</label>
  <input type="text" name="tblnum" id="tblnum">
  <label for="calltype">calltype</label>
  <input type="text" name="calltype" id="calltype">
  <label for="calltype">done</label>
  <input type="text" name="done" id="done">
  <input type="submit" name="submit" value="Submit">
</form>

<a href="index.php">Back to home</a>

<?php require "templates/footer.php"; ?>