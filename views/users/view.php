<?php
  require './functions/connection.php';
  $query = "select * from users";
  $run = mysqli_query($connection, $query);
  $users = mysqli_fetch_all($run, MYSQLI_ASSOC);
  // echo "<pre/>";
  // print_r($users);
?>

<a href="?user=add" class="btn btn-primary">Go to add users</a>

              <div class="col-lg-12 grid-margin stretch-card my-4">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Striped Table</h4>
                    <p class="card-description"> Add class <code>.table-striped</code>
                    </p>
                    <table class="table table-striped">
                      <thead>
                        
                        <tr>
                          <th> User Name </th>
                          <th> Email </th>
                          <th> Phone Number </th>
                          <th> Gender </th>
                          <th> Role </th>
                          <th> Edit </th>
                          <th> Delete </th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php foreach($users as $user){ ?>
                        <?php extract($user) ?>
                          <tr>
                            <td class="py-1">
                              <?= $username ?>
                            </td>
                            <td> <?= $email ?> </td>
                            <td>
                              <?= $mobilenumber ?>
                            </td>
                            <td> <?= $gender ?> </td>
                            <td> <?= $role ?> </td>
                            <td> <a href="?user=edit&id=<?= $id ?>" class="btn btn-primary">Edit</a> </td>
                            <td> <a href="./functions/users/delete.php?id=<?= $id ?>" class="btn btn-danger">Delete</a> </td>
                          </tr>
                        <?php } ?>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>