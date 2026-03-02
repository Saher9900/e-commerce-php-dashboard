<?php
  session_start();
  require '../connection.php';
  
  if($_SERVER['REQUEST_METHOD'] != "POST") {
    header("location:../../user.php?user=add");
  }else{

    extract($_POST);

    $errors = [];

    if(empty($username)) {
      $errors['username'] = "username is required";
    }elseif(strlen($username) < 3) {
      $errors['username'] = "username should be at least 3 characters";
    }elseif(is_numeric($username)) {
      $errors['username'] = "name can't be only numbers";
    }

    if(empty($email)) {
      $errors['email'] = "email is required";
    }elseif(strlen($email) < 3) {
      $errors['email'] = "email should be at least 3 characters";
    }elseif(is_numeric($email)) {
      $errors['email'] = "email can't be only numbers";
    }elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
      $errors['email'] = "this is not a valid email";
    }

    if(empty($password)) {
      $errors['password'] = "password is required";
    }elseif(strlen($password) < 6) {
      $errors['password'] = "password should be at least 6 characters";
    }

    if($password != $confirm) {
      $errors['confirm'] = "password didn't match";
    }

    $allowed_mobilenumbers = ["010", "011", "012", "015"];
    $mobilenumber_start = substr($mobilenumber, 0, 3);
    
    if(empty($mobilenumber)) {
      $errors['mobilenumber'] = "mobilenumber is required";
    }elseif(!in_array($mobilenumber_start, $allowed_mobilenumbers)) {
      $errors['mobilenumber'] = "mobile number should be Egyption";
    }elseif(strlen($mobilenumber) != 11) {
      $errors['mobilenumber'] = "mobilenumber should be 11 digits";
    }elseif(!is_numeric($mobilenumber)) {
      $errors['mobilenumber'] = "mobile number should only be digits";
    }

    $allowed_genders = ['male', 'female'];

    if(empty($gender)) {
      $errors['gender'] = "gender is required";
    }elseif(!in_array($gender, $allowed_genders)) {
      $errors['gender'] = "this is not a valid gender";
    }

    $allowed_roles = ['admin', 'user'];

    if(empty($role)) {
      $errors['role'] = "role is required";
    }elseif(!in_array($role, $allowed_roles)) {
      $errors['role'] = "this is not a valid role";
    }
  }

  if(empty($errors)) {

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $query = "insert into users
    (`username`, `email`, `password`, `mobilenumber`, `gender`, `role`)
    values
    ('$username', '$email', '$hashed_password', '$mobilenumber', '$gender', '$role')";

    $run = mysqli_query($connection, $query);

    if($run) {
      header("location:../../user.php");
    }

  }else {
    $_SESSION['errors'] = $errors;
    header("location:../../user.php?user=add");
  }
?>