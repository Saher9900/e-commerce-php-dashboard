<?php
  session_start();
  require './functions/connection.php';
?>
<?php include './style/navbar.php' ?>
<?php include './style/sidebar.php' ?>
<?php
  if(!isset($_GET['product'])) {
    include './views/products/view.php';
  }elseif($_GET['product'] == 'add') {
    include './views/products/add.php';
  }elseif($_GET['product'] == 'edit') {
    include './views/products/edit.php';
  }
?>
<?php include './style/footer.php' ?>