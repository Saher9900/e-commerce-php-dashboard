
<div class="col-md-6 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Horizontal Form</h4>
                    <p class="card-description"> Horizontal form layout </p>


                    <form class="forms-sample" method="post" action="./functions/users/insert.php">


                      <div class="form-group row">
                        <?php if(isset($_SESSION['errors']['username'])): ?>
                          <p class="text-danger"><?= $_SESSION['errors']['username'] ?></p>
                        <?php endif; ?>
                        <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Username</label>
                        <div class="col-sm-9">
                          <input name="username" type="text" class="form-control" id="exampleInputUsername2" placeholder="Username">
                        </div>
                      </div>


                      <div class="form-group row">
                        <?php if(isset($_SESSION['errors']['email'])): ?>
                          <p class="text-danger"><?= $_SESSION['errors']['email'] ?></p>
                        <?php endif; ?>
                        <label for="exampleInputEmail2" class="col-sm-3 col-form-label">Email</label>
                        <div class="col-sm-9">
                          <input name="email" type="email" class="form-control" id="exampleInputEmail2" placeholder="Email">
                        </div>
                      </div>


                      <div class="form-group row">
                        <?php if(isset($_SESSION['errors']['mobilenumber'])): ?>
                          <p class="text-danger"><?= $_SESSION['errors']['mobilenumber'] ?></p>
                        <?php endif; ?>
                        <label for="exampleInputMobile" class="col-sm-3 col-form-label">Mobile</label>
                        <div class="col-sm-9">
                          <input name="mobilenumber" type="text" class="form-control" id="exampleInputMobile" placeholder="Mobile number">
                        </div>
                      </div>


                      <div class="form-group row">
                        <?php if(isset($_SESSION['errors']['password'])): ?>
                          <p class="text-danger"><?= $_SESSION['errors']['password'] ?></p>
                        <?php endif; ?>
                        <label for="exampleInputPassword2" class="col-sm-3 col-form-label">Password</label>
                        <div class="col-sm-9">
                          <input name="password" type="password" class="form-control" id="exampleInputPassword2" placeholder="Password">
                        </div>
                      </div>


                      <div class="form-group row">
                        <?php if(isset($_SESSION['errors']['confirm'])): ?>
                          <p class="text-danger"><?= $_SESSION['errors']['confirm'] ?></p>
                        <?php endif; ?>
                        <label for="exampleInputConfirmPassword2" class="col-sm-3 col-form-label">Re Password</label>
                        <div class="col-sm-9">
                          <input name="confirm" type="password" class="form-control" id="exampleInputConfirmPassword2" placeholder="Password">
                        </div>
                      </div>


                      <div class="form-group row">
                        <?php if(isset($_SESSION['errors']['gender'])): ?>
                          <p class="text-danger"><?= $_SESSION['errors']['gender'] ?></p>
                        <?php endif; ?>
                        <label for="exampleInputConfirmPassword2" class="col-sm-3 col-form-label">Gender</label>
                        <div class="col-sm-9">
                          <select name="gender" type="password" class="form-select" id="exampleInputConfirmPassword2">
                            <option value="male">Male</option>
                            <option value="female">Female</option>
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
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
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