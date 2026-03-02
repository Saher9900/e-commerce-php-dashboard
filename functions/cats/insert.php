<?php
  session_start();
  if($_SERVER['REQUEST_METHOD'] == "POST") {

    $error = "";

    $catname = $_POST['catname'];

    if(empty($catname)) {
      $error = "please enter the category name";
      $_SESSION['error'] = $error;
      header("location:../../cat.php");
    }else {
      include '../connection.php';
      $cats_request = "select * from cats where `catname` = '$catname'";
      $run_cats_query = mysqli_query($connection, $cats_request);
      $number_of_cats = mysqli_num_rows($run_cats_query);
      if($number_of_cats == 1) {
        $_SESSION['error'] = "this category already exists";
        header("location:../../cat.php");
      }else {
          $query = "insert into cats(`catname`) values('$catname')";
          $run = mysqli_query($connection, $query);
          $_SESSION['success'] = "added successfully";
          header("location:../../cat.php");
      }
      // if($run) {
      //   header("location:../../cat.php");
      // }else {
      //   $_SESSION['error'] = "this category already exists";
      //   header("location:../../cat.php");
      // }
    }

  }else {
    header("location:../../cat.php");
  }
?>