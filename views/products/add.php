<?php
  $get_pros_query = "select * from cats";
  $run_pros_query = mysqli_query($connection, $get_pros_query);
  $cats = mysqli_fetch_all($run_pros_query, MYSQLI_ASSOC);

  // echo "<pre/>";
  // print_r($cats);
?>
<div class="col-md-6 grid-margin stretch-card">
  <div class="card">
    <div class="card-body">
      <h4 class="card-title">Add Product</h4>


      <form class="forms-sample" method="post" action="./functions/products/insert.php" enctype="mutipart/form-data">


        <div class="form-group row">
          <?php if(isset($_SESSION['errors']['productname'])): ?>
            <p class="text text-danger"><?= $_SESSION['errors']['productname'] ?></p>
          <?php endif ?>  
          <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Product Name</label>
          <div class="col-sm-9">
            <input name="productname" type="text" class="form-control" id="exampleInputUsername2" placeholder="Product Name">
          </div>
        </div>


        <div class="form-group row">
          <?php if(isset($_SESSION['errors']['price'])): ?>
            <p class="text text-danger"><?= $_SESSION['errors']['price'] ?></p>
          <?php endif ?> 
          <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Price</label>
          <div class="col-sm-9">
            <input name="price" type="text" class="form-control" id="exampleInputUsername2" placeholder="price">
          </div>
        </div>


        <div class="form-group row">
          <?php if(isset($_SESSION['errors']['sale'])): ?>
            <p class="text text-danger"><?= $_SESSION['errors']['sale'] ?></p>
          <?php endif ?> 
          <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Sale</label>
          <div class="col-sm-9">
            <input name="sale" type="text" class="form-control" id="exampleInputUsername2" placeholder="sale">
          </div>
        </div>


        <div class="form-group row">
          <?php if(isset($_SESSION['errors']['count'])): ?>
            <p class="text text-danger"><?= $_SESSION['errors']['count'] ?></p>
          <?php endif ?> 
          <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Count</label>
          <div class="col-sm-9">
            <input name="count" type="text" class="form-control" id="exampleInputUsername2" placeholder="count">
          </div>
        </div>


        <div class="form-group row">
          <?php if(isset($_SESSION['errors']['img'])): ?>
            <p class="text text-danger"><?= $_SESSION['errors']['img'] ?></p>
          <?php endif ?> 
          <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Image</label>
          <div class="col-sm-9">
            <input name="img" type="file" class="form-control" id="exampleInputUsername2" placeholder="img">
          </div>
        </div>


        <div class="form-group row">
          <?php if(isset($_SESSION['errors']['selectedcat'])): ?>
            <p class="text text-danger"><?= $_SESSION['errors']['selectedcat'] ?></p>
          <?php endif ?> 
          <label for="exampleInputConfirmPassword2" class="col-sm-3 col-form-label">Categories</label>
          <div class="col-sm-9">
            <select name="selectedcat" class="form-select" id="exampleInputConfirmPassword2">
              <option value="">--select category--</option>
              <?php foreach($cats as $cat): ?>
                <?php extract($cat) ?>
                <option value="<?= $id ?>"><?= $catname ?></option>
              <?php endforeach ?>
            </select>
          </div>
        </div>


        <button type="submit" class="btn btn-gradient-primary me-2">Add</button>


        <button class="btn btn-light">Cancel</button>
        <?php unset($_SESSION['errors']) ?>
      </form>
    </div>
  </div>
</div> 