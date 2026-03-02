<?php session_start() ?>
<?php
  require './functions/connection.php';
  $get_cats_query = "select * from cats";
  $run_cats_query = mysqli_query($connection, $get_cats_query);
  $cats = mysqli_fetch_all($run_cats_query, MYSQLI_ASSOC);
  // echo "<pre>";
  // print_r($cats);
?>
<?php include './style/navbar.php' ?>
<?php include './style/sidebar.php' ?>

<!-- add category -->
<div class="col-md-6 grid-margin stretch-card">
  <div class="card">
    <div class="card-body">
      <h4 class="card-title mb-4">Add a New Category</h4>


      <form class="forms-sample" method="post" action="./functions/cats/insert.php">

        <div class="form-group row">
          <?php if(isset($_SESSION['success'])): ?>
            <p class="alert alert-success">category added successfully</p>
          <?php endif ?>
          <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Category</label>
          <div class="col-sm-9">
            <input name="catname" type="text" class="form-control" id="exampleInputUsername2" placeholder="Enter Category Name">
          </div>
          <?php if(isset($_SESSION['error'])): ?>
            <p class='text-danger'><?= $_SESSION['error'] ?></p>
          <?php endif ?>
        </div>

        <button type="submit" class="btn btn-gradient-primary me-2">Add Category</button>

        <!-- <button class="btn btn-light">Cancel</button> -->
          <?php unset($_SESSION['error']) ?>
          <?php unset($_SESSION['success']) ?>
      </form>
    </div>
  </div>
</div>

<!-- display categories -->

<div class="col-lg-6 grid-margin stretch-card">
  <div class="card">
    <div class="card-body">
      <h4 class="card-title">All Categories</h4>
      </p>
      <table class="table table-hover">
        <thead>
          <tr>
            <th>#</th>
            <th>Category Name</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($cats as $key => $cat): ?>
          <?php extract($cat) ?>
          <tr>
            <td><?= ++$key ?></td>
            <td><?= $catname ?></td>
          </tr>
          <?php endforeach ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include './style/footer.php' ?>