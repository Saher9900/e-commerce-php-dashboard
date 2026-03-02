<?php
  session_start();
  require '../connection.php';
  echo "<pre/>";
  print_r($_POST);
  print_r($_FILES);
  if($_SERVER['REQUEST_METHOD'] == "POST") {
    extract($_POST);
    echo "<pre>";
    $img_name = $_FILES['img']['name'];
    $img_tmp_name = $_FILES['img']['tmp_name'];
    $img_errors = $_FILES['img']['error'];
    $img_extension = pathinfo($img_name, PATHINFO_EXTENSION);
    $allowed_img_extensions = ['jpg', 'jpeg', 'png'];

    $errors = [];

    if($img_errors != 0) {
      $errors['img'] = "this is invalid image";
    }elseif(!in_array($img_extension, $allowed_img_extensions)) {
      $errors['img'] = "this is invalid image";
    }

    if(empty($productname)) {
      $errors['productname'] = "productname is required";
    }elseif(strlen($productname) < 3) {
      $errors['productname'] = "productname should be at least 3 characters";
    }elseif(is_numeric($productname)) {
      $errors['productname'] = "name can't be only numbers";
    }

    if(empty($price)) {
      $errors['price'] = "price is required";
    }elseif(!is_numeric($price)) {
      $errors['price'] = "price should be only numbers";
    }

    if(empty($sale)) {
      $errors['sale'] = "sale is required";
    }elseif(!is_numeric($sale)) {
      $errors['sale'] = "sale should be only numbers";
    }

    if(empty($count)) {
      $errors['count'] = "count is required";
    }elseif(!is_numeric($count)) {
      $errors['count'] = "count should be only numbers";
      }
      
    if(empty($selectedcat)) {
      $errors['selectedcat'] = "selectedcat is required";
    }

    if(empty($errors)) {
      // store
      header("location:../../product.php");
    }else {
      $_SESSION['errors'] = $errors;
      header("location:../../product.php?product=add");
    }

  }else {
    header("location:../../product.php?product=add");
  }
?>