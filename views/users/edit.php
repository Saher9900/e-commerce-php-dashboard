<?php
  if(isset($_GET['id'])) {
    $id = $_GET['id'];
    require './functions/connection.php';
    $query = "select * from users where `id` = '$id'";
    $run = mysqli_query($connection, $query);
    $user_data = mysqli_fetch_assoc($run);
    extract($user_data);
?>
<div class="col-md-6 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Horizontal Form</h4>
                    <p class="card-description"> Horizontal form layout </p>


                    <form class="forms-sample" method="post" action="./functions/users/update.php?id=<?= $id ?>">


                      <div class="form-group row">
                        <?php if(isset($_SESSION['errors']['username'])): ?>
                          <p class="text-danger"><?= $_SESSION['errors']['username'] ?></p>
                        <?php endif; ?>
                        <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Username</label>
                        <div class="col-sm-9">
                          <input value="<?= $username ?>" name="username" type="text" class="form-control" id="exampleInputUsername2" placeholder="Username">
                        </div>
                      </div>


                      <div class="form-group row">
                        <?php if(isset($_SESSION['errors']['email'])): ?>
                          <p class="text-danger"><?= $_SESSION['errors']['email'] ?></p>
                        <?php endif; ?>
                        <label for="exampleInputEmail2" class="col-sm-3 col-form-label">Email</label>
                        <div class="col-sm-9">
                          <input value="<?= $email ?>" name="email" type="email" class="form-control" id="exampleInputEmail2" placeholder="Email">
                        </div>
                      </div>


                      <div class="form-group row">
                        <?php if(isset($_SESSION['errors']['mobilenumber'])): ?>
                          <p class="text-danger"><?= $_SESSION['errors']['mobilenumber'] ?></p>
                        <?php endif; ?>
                        <label for="exampleInputMobile" class="col-sm-3 col-form-label">Mobile</label>
                        <div class="col-sm-9">
                          <input value="<?= $mobilenumber ?>" name="mobilenumber" type="text" class="form-control" id="exampleInputMobile" placeholder="Mobile number">
                        </div>
                      </div>


                      <div class="form-group row">
                        <?php if(isset($_SESSION['errors']['gender'])): ?>
                          <p class="text-danger"><?= $_SESSION['errors']['gender'] ?></p>
                        <?php endif; ?>
                        <label for="exampleInputConfirmPassword2" class="col-sm-3 col-form-label">Gender</label>
                        <div class="col-sm-9">
                          <select name="gender" type="password" class="form-select" id="exampleInputConfirmPassword2">
                            <option <?= $gender == "male" ? "selected" : "" ?> value="male">Male</option>
                            <option <?= $gender == "female" ? "selected" : "" ?> value="female">Female</option>
                          </select>
                        </div>
                      </div>


                      <div class="form-group row">
                        <?php if(isset($_SESSION['errors']['role'])): ?>
                          <p class="text-danger"><?= $_SESSION['errors']['role'] ?></p>
                        <?php endif; ?>
                        <label for="exampleInputConfirmPassword2" class="col-sm-3 col-form-label">Role</label>
                        <div class="col-sm-9">
                          <select name="role" type="password" class="form-select" id="exampleInputConfirmPassword2">
                            <option <?= $role == "user" ? "selected" : "" ?> value="user">User</option>
                            <option <?= $role == "admin" ? "selected" : "" ?> value="admin">Admin</option>
                          </select>
                        </div>
                      </div>

                      <?php unset($_SESSION['errors']) ?>

                      <div class="form-check form-check-flat form-check-primary">
                        <label class="form-check-label">
                          <input type="checkbox" class="form-check-input"> Remember me </label>
                      </div>


                      <button type="submit" class="btn btn-gradient-primary me-2">Submit</button>


                      <button class="btn btn-light">Cancel</button>
                    </form>
                  </div>
                </div>
              </div> 
              <?php }; unset($_SESSION['errors']); ?>