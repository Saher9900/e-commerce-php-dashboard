<?php
  $id = $_GET['id'];
  require '../connection.php';
  $query = "delete from users where `id` = '$id'";
  $run = mysqli_query($connection, $query);
  header("location:../../user.php");
?>