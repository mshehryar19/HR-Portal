







<div class="col-lg-12" style="margin-top: 20px;">

    <h4 class="mb-0">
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

    </h4>

    <div class="post d-flex flex-column-fluid" id="kt_post">
        <div id="kt_content_container" class="container">
            
            
            <div class="card mb-6 mt-5">
                <div class="card-body pt-9 pb-5">
                        <div class="row">
                            <?php 
                            if($this->session->flashdata("error_msg") != ''){?>
                                <div class="alert alert-danger">

                                    <?php echo $this->session->flashdata("error_msg");?>
                                </div>
                                <?php
                            }
                            ?>
                            <?php 
                            if($this->session->flashdata("success") != ''){?>
                                <div class="alert alert-success">

                                    <?php echo $this->session->flashdata("success");?>
                                </div>
                                <?php
                            }
                            ?>
                            <div class="col-sm-8">
                                <div class="mb-0">
                                    <!-- <?php //echo form_open("solar/leaves/",  array('class'=>'', 'id' => 'leave_app_form', 'novalidate' => 'novalidate', 'enctype' => 'multipart/form-data' ));?> -->
                                    <div class="row gx-10 mb-5">
                                        <div class="col-lg-4">
                                            <label class="form-label fs-6 fw-bolder text-gray-700 mb-3">Leave Type</label>
                                                <div class="mb-5">
                                                    <input class="form-control form-control-solid" value="<?php echo $requeste_data[0]->leave_type;?>" name="leave_type" id="leave_type" disabled>
                                                </div>
                                        </div>
                                        
                                        <div class="col-lg-4">
                                            <label class="form-label fs-6 fw-bolder text-gray-700 mb-3">Leave Date</label>
                                                <div class="mb-5">
                                                     <input type="text" id="" name="" class="form-control form-control-lg form-control-solid mb-3" value="<?php echo $requeste_data[0]->from_date.' to '.$requeste_data[0]->to_date;?>" disabled>
                                                </div>
                                        </div>

                                        <div class="col-lg-4">
                                            <label class="form-label fs-6 fw-bolder text-gray-700 mb-3">Number of Leaves</label>
                                                <div class="mb-5">
                                                    <input class="form-control form-control-solid" value="<?php echo $requeste_data[0]->leaves;?>" name="leaves" id="leaves" disabled>
                                                </div>
                                        </div>


                                        <div id="leavee" class="col-lg-4">
                                        
                                        </div>

                                        <div class="col-lg-12">
                                            <label class="form-label fs-6 fw-bolder text-gray-700 mb-3">Reason</label>
                                                <div class="mb-5">
                                                    <!-- <textarea name="" id="" class="form-control form-control-solid" value="<?php //echo $requeste_data[0]->application;?>" disabled><?php //echo $requeste_data[0]->application;?></textarea>

                                                    <input type="text" name="" value="<?php //echo $requeste_data[0]->application;?>"> -->

                                                    <div class="bg-light"><?php echo $requeste_data[0]->application;?></div>
                                                </div>
                                        </div>
                                    </div>
                                    <!-- <input type="submit" name="submit" id="submit" value="Submit" class="btn btn-sm btn-primary float-end "> -->
                                    <!-- <?php //echo form_close();?> -->   
                                </div>              
                            </div>
                        

                            
                                <div class="col-sm-4 mt-10">
                                    <div class="flex-lg-auto min-w-lg-300px">
                                        <div class="card">
                                            <div class="card-body p-10">
                                                <?php echo form_open("admin/support_leave_approval/",  array('class'=>'', 'id' => 'kt_invoice_form', 'novalidate' => 'novalidate', 'enctype' => 'multipart/form-data' ));?>
                                                <div class="mb-10">
                                                    <label class="form-label fw-bolder fs-6 text-gray-700">Approval Section</label>
                                                        <select name="approval" id="approval" class="form-select form-select-solid" required>
                                                                <option disabled selected>Select Approval Decision</option>
                                                                <option value="approved">Approved</option>
                                                                <option value="unapproved">Rejected</option>
                                                        </select>
                                                </div>
                                                <div class="mb-8">
                                                    <label class="form-label fw-bolder fs-6 text-gray-700">Comment</label>
                                                    
                                                    <textarea name="authority_comment" id="authority_comment" class="form-control form-control-solid" required></textarea>
                                                    <div class="invalid-feedback">
                                                        Please enter a message.
                                                    </div>

                                                    <input type="hidden" name="leave_id" id="leave_id" value="<?php echo $this->uri->segment(3);?>">
                                                    <input type="hidden" name="r_leave" id="leave" value="<?php echo $requeste_data[0]->leaves;?>">
                                                    <input type="hidden" name="leave_type" id="leave_type" value="<?php echo $requeste_data[0]->leave_type;?>">
                                                </div>
                                                <input type="submit" name="submit_approval" id="submit_approval" value="Submit" class="btn btn-sm btn-primary float-end ">
                                                <?php echo form_close();?>      
                                            </div>
                                        </div>
                                    </div>
                                </div>
                        </div>  
                </div>                                  
            </div>
        </div>
    </div>

   

</div>


<script>  
    CKEDITOR.replace('leave_application');  
    CKEDITOR.replace('approval_comment');  
  
    // function getData() {  
    //     //Get data written in first Editor   
    //     var editor_data = CKEDITOR.instances['editor1'].getData();  
    //     //Set data in Second Editor which is written in first Editor  
    //     CKEDITOR.instances['editor2'].setData(editor_data);  
    // }



    function yesnoCheck(that) {
    if (that.value == "annual") 
    {
        document.getElementById("aal").style.display = "block";
        document.getElementById("acl").style.display = "none";
        document.getElementById("aml").style.display = "none";
        document.getElementById("apl").style.display = "none";
    }
     if (that.value == "casual") 
    {
        document.getElementById("acl").style.display = "block";
        document.getElementById("aal").style.display = "none";
        document.getElementById("aml").style.display = "none";
        document.getElementById("apl").style.display = "none";
    }
     if (that.value == "medical") 
    {
        document.getElementById("aml").style.display = "block";
        document.getElementById("acl").style.display = "none";
        document.getElementById("aal").style.display = "none";
        document.getElementById("apl").style.display = "none";
    }
     if (that.value == "paid") 
    {
        document.getElementById("apl").style.display = "block";
        document.getElementById("aml").style.display = "none";
        document.getElementById("acl").style.display = "none";
        document.getElementById("aal").style.display = "none";
    }

    else 
    {
        document.getElementById("ifYes").style.display = "none";
    }
}  
</script>  


<script type="text/javascript">
    // JavaScript for form validation
    (function() {
        'use strict';
        
        window.addEventListener('load', function() {
            // Get form element by ID
            var form = document.getElementById('kt_invoice_form');
            
            // Attach the submit event listener
            form.addEventListener('submit', function(event) {
                // Check if the form is valid
                if (form.checkValidity() === false) {
                    event.preventDefault(); // Prevent form submission if invalid
                    event.stopPropagation(); // Stop event propagation
                }

                // Add Bootstrap class to trigger visual feedback
                form.classList.add('was-validated');
            }, false);
        }, false);
    })();
</script>