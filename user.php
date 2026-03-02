<?php session_start() ?>
<?php include './style/navbar.php' ?>
<?php include './style/sidebar.php' ?>
<?php
  if(!isset($_GET['user'])) {
    include './views/users/view.php';
  }elseif($_GET['user'] == 'add') {
    include './views/users/add.php';
  }elseif($_GET['user'] == 'edit') {
    include './views/users/edit.php';
  }
?>
<?php include './style/footer.php' ?>