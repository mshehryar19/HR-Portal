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






<div class="col-lg-6 offset-lg-3" style="margin-top: 20px;">
    <div class="main-card mb-3 card">
        <div class="card-body">


            <form role="form" action="<?php echo base_url(); ?>admin/change_password" method="post">
                <div class="form-group">
                    <label for="inputUsernameEmail">Old Password</label>
                    <input type="password" name="old_password" id="old_password" class="form-control"
                        id="inputUsernameEmail" placeholder="Enter Your Old Password">
                </div>
                <div class="form-group">
                    <label for="inputPassword">New Password</label>
                    <input type="password" name="new_password" id="new_password" class="form-control" id="inputPassword"
                        placeholder="Enter your New Password">
                </div>

                <div class="form-group">
                    <label for="inputPassword">Confirm New Password</label>
                    <input type="password" name="confirm_password" id="confirm_password" class="form-control"
                        id="inputPassword" placeholder="Confirm Your New Password">
                </div>
                <div class="pull-left pad-btm">

                </div>
                <button type="submit" name="submit" value="Change Password" class="btn btn btn-info pull-right">
                    Submit
                </button>
            </form>

        </div>
    </div>
</div>