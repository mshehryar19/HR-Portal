<div class="container" style="margin: 30px 0;">
    <button type="button" style="float: right;" class="btn btn-info btn-lg" data-toggle="modal"
        data-target="#myModal_user">Add User</button>
    <div class="modal fade" id="myModal_user" role="dialog">
        <div class="modal-dialog" style="top: 70px;">


            <div class="modal-content" id="users_model">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <form class="" action="<?php echo base_url('admin/add_user'); ?>" method="post">
                       

                        <div class="position-relative row form-group">
                            <label for="exampleEmail" class="col-sm-2 col-form-label">User EIN</label>
                            <div class="col-sm-10">
                               <select class="form-select form-select-solid" data-kt-select2="true"data-placeholder="Select Employee" data-allow-clear="true" id="ein" name="ein">
                                    <?php  foreach ($inactive_employee as $employee):?>
                                               <option value="<?php echo $employee->ein; ?>"><?php echo $employee->fst_name.' '.$employee->lst_name; ?> (<?php echo $employee->ein; ?>)</option>
                                                    <?php endforeach; ?>
                                                            
                               </select>
                            </div>
                        </div>
                        <div class="position-relative row form-group">
                            <label for="exampleEmail" class="col-sm-2 col-form-label">Username</label>
                            <div class="col-sm-10">
                                <input name="username" placeholder="Full Name" type="text" id="username"
                                    class="form-control" required>
                            </div>
                        </div>

                        <div class="position-relative row form-group">
                            <label for="exampleEmail" class="col-sm-2 col-form-label">Email</label>
                            <div class="col-sm-10"><input name="email" placeholder="Email" type="email" id="email"
                                    class="form-control" required></div>
                        </div>
                        <div class="position-relative row form-group"><label for="examplePassword"
                                class="col-sm-2 col-form-label">Password</label>
                            <div class="col-sm-10"><input name="password" id="examplePassword" placeholder="Password"
                                    type="password" class="form-control" required></div>
                        </div>
                        <div class="position-relative row form-group">
                            <label for="examplePassword" class="col-sm-2 col-form-label">Confirm Password</label>
                            <div class="col-sm-10">
                                <input name="confirm_password" id="examplePassword" placeholder="Confirm password"
                                    type="password" class="form-control" required>
                            </div>
                        </div>

                        <div class="position-relative row form-group">
                            <label for="examplePassword" class="col-sm-2 col-form-label">Access Level</label>
                            <div class="col-sm-10">
                                <select id="access_level" name="access_level" class="form-select form-select-solid" required>
                                    <option>Access Level</option>
                                    <option>Support</option>
                                    <option>Support-Manager</option>
                                    <!-- <option>Director</option> -->
                                    <option>LMS-Manager</option>
                                    <option>LMS-TeamLead</option>
                                    <option>CSR</option>
                                    <option>Administrator</option>
                                    <option>HR</option>
                                    <option>Finance</option>
                                </select>
                            </div>
                        </div>
                        <input type="hidden" name="user_id" id="user_id">
                        <input type="hidden" name="update_ein" id="update_ein">



                        <div class="position-relative row form-check" style="padding: 0;">
                            <div class="col-sm-12">
                                <button type="submit" name="submit" id="submit" value="Submit"
                                    class="btn btn-block btn-secondary">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>

            </div>

        </div>
    </div>


    <div class="modal fade" id="update_modal" role="dialog">
        <div class="modal-dialog" style="top: 70px;">


            <div class="modal-content" id="users_model">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <form class="" action="<?php echo base_url('admin/add_user'); ?>" method="post">
                       

                        <div class="position-relative row form-group">
                            <label for="exampleEmail" class="col-sm-2 col-form-label">Username</label>
                            <div class="col-sm-10">
                                <input name="username" placeholder="Full Name" type="text" id="update_username"
                                    class="form-control" required>
                            </div>
                        </div>

                        <div class="position-relative row form-group">
                            <label for="exampleEmail" class="col-sm-2 col-form-label">Email</label>
                            <div class="col-sm-10"><input name="email" placeholder="Email" type="email" id="update_email"
                                    class="form-control" required></div>
                        </div>
                        <div class="position-relative row form-group"><label for="examplePassword"
                                class="col-sm-2 col-form-label">Password</label>
                            <div class="col-sm-10"><input name="password" id="examplePassword" placeholder="Password"
                                    type="password" class="form-control" required></div>
                        </div>
                        <div class="position-relative row form-group">
                            <label for="examplePassword" class="col-sm-2 col-form-label">Confirm Password</label>
                            <div class="col-sm-10">
                                <input name="confirm_password" id="examplePassword" placeholder="Confirm password"
                                    type="password" class="form-control" required>
                            </div>
                        </div>

                        <div class="position-relative row form-group">
                            <label for="examplePassword" class="col-sm-2 col-form-label">Access Level</label>
                            <div class="col-sm-10">
                                <select id="update_access_level" name="access_level" class="form-select form-select-solid" required>
                                    <option>Access Level</option>
                                    <option>Administrator</option>
                                    <option>CSR</option>
                                    <!-- <option>Director</option> -->
                                    <option>Finance</option>
                                    <option>HR</option>
                                    <option>LMS-Manager</option>
                                    <option>LMS-TeamLead</option>
                                    <option>Support</option>
                                    <option>Support-Manager</option>

                                </select>
                            </div>
                        </div>
                        <input type="hidden" name="update_user_id" id="user_id">
                        <input type="hidden" name="update_ein" id="update_update_ein">



                        <div class="position-relative row form-check" style="padding: 0;">
                            <div class="col-sm-12">
                                <button type="submit" name="submit" id="" value="Update"
                                    class="btn btn-block btn-secondary">Update</button>
                            </div>
                        </div>
                    </form>
                </div>

            </div>

        </div>
    </div>

</div>









<?php 
             if($this->session->flashdata("error_msg") != ''){?>
<div class="alert alert-danger">
    <button class="close" data-dismiss="alert"></button>
    <?php echo $this->session->flashdata("error_msg");?>
</div>
<?php
            }
          ?>
<?php 
             if($this->session->flashdata("success") != ''){?>
<div class="alert alert-success">
    <button class="close" data-dismiss="alert"></button>
    <?php echo $this->session->flashdata("success");?>
</div>
<?php
            }
          ?>

<div class="col-lg-12">
    <div class="main-card mb-3 card">
        <div class="card-body">
            <h2 class="card-title">Users</h2>
            <table class="mb-0 table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Ein</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>User Type</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                        $count = 1;
                    foreach ($user_data as $value):
                            $status = $value->status;
                                            if($status == 'Active'){
                                                $label = '<label class="label label-success">Active</label>';
                                                $btn = '<button class="btn btn-danger fa-solid fa-lock block_user" data-status="Block" data- id="'.$value->id.'"></button>';
                                            }
                                            elseif ($status == 'Block') {
                                              $label = '<label class="label label-danger">Block</label>';
                                              $btn = '<button class="btn btn-success fa-solid fa-lock-open block_user" data-status="Active"  id="'.$value->id.'"></button>';
                                            }
                        ?>
                    <tr>
                        <th scope="row"><?php echo $count++; ?></th>
                        <td><?php echo $value->ein; ?></td>
                        <td><?php echo $value->username; ?></td>
                        <td><?php echo $value->email; ?></td>
                        <td><?php echo $value->user_type; ?></td>
                        <td><?php echo $value->status; ?></td>
                        <td><?php echo $btn; ?> <button class="btn btn-info fa fa-edit edit_user"
                                id="<?php echo $value->id;?>"></button><button class="btn btn-danger delete_user"
                                id="<?php echo $value->ein;?>">Delete</button></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>