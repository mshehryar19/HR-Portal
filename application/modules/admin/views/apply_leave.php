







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

    <div class="card mb-6 mt-5">
                <div class="card-body pt-9 pb-5">
                    <div class="row">

                        <?php

                            $status = $employee_data[0]->current_status;
                            if ($status == "Probation") {
                                $AnnualLeaves = 0;
                                $CasualLeaves = 0;
                                $MedicalLeaves = 0;
                            } else {
                                $AnnualLeaves = $employee_data[0]->annual_leave;
                                $CasualLeaves = $employee_data[0]->casual_leave;
                                $MedicalLeaves = $employee_data[0]->medical_leave;
                            }
                            

                        ?>
                       
                        <div class="col">
                            <div class="card card-dashed flex-center min-w-175px my-3 p-6">
                                <span class="fs-4 fw-bold text-info pb-1 px-2">Annual leave</span>
                                <span class="fs-lg-2tx fw-bolder d-flex justify-content-center">
                                <span data-kt-countup="true"  id="totalAnnual"><?php echo !empty($AnnualLeaves) ? $AnnualLeaves : 0; ?></span></span>

                                <?php
                                $ann_rem = $data_anul_taken[0]->anul_taken;
                                $cas_rem = $data_cas_taken[0]->cas_taken;
                                $med_rem = $data_med_taken[0]->med_taken;
                                if(!empty($ann_rem))
                                {
                                ?>
                                 <span class="badge bg-warning float-end fs-6 text-dark "><?php echo $data_anul_taken[0]->anul_taken;?> Taken</span>
                                <?php
                                }
                                ?> 
                            </div>
                        </div>
                                                
                        <div class="col">
                            <div class="card card-dashed flex-center min-w-175px my-3 p-6">
                                <span class="fs-4 fw-bold text-success pb-1 px-2">Casual Leave</span>
                                <span class="fs-lg-2tx fw-bolder d-flex justify-content-center">
                                <span data-kt-countup="true" id="totalCasual"><?php echo !empty($CasualLeaves) ? $CasualLeaves : 0; ?></span></span>
                                <?php
                                if(!empty($cas_rem))
                                {
                                ?>
                                <span class="badge bg-warning float-end fs-6 text-dark "><?php echo $data_cas_taken[0]->cas_taken;?> Taken</span>
                                <?php
                                }
                                ?>
                            </div>
                        </div>
                                                
                        <div class="col">
                            <div class="card card-dashed flex-center min-w-175px my-3 p-6">
                                <span class="fs-4 fw-bold text-danger pb-1 px-2">Medical Leaves</span>
                                <span class="fs-lg-2tx fw-bolder d-flex justify-content-center">
                                <span data-kt-countup="true" id="totalMedical"><?php echo !empty($MedicalLeaves) ? $MedicalLeaves : 0; ?></span></span>
                                <?php
                                if(!empty($med_rem))
                                {
                                ?> 
                                <span class="badge bg-warning float-end fs-6 text-dark "><?php echo $data_med_taken[0]->med_taken;?> Taken</span>
                                <?php
                                }
                                ?>
                            </div> 
                        </div>
                                            
                        <div class="col">
                            <div class="card card-dashed flex-center min-w-175px my-3 p-6">
                                <span class="fs-4 fw-bold text-primary pb-1 px-2">Unpaid Leaves Taken</span>
                                <span class="fs-lg-2tx fw-bolder d-flex justify-content-center">
                                <span data-kt-countup="true" ><?php echo !empty($employee_data[0]->unpaid_leave) ? $employee_data[0]->unpaid_leave : 0; ?></span></span>
                                <span class="badge bg-warning float-end fs-6 text-dark invisible">12 Ramaining</span>
                            </div>
                        </div>
                    </div>
                </div>                                  
            </div>

            <div class="card mb-6 mt-5">
                <div class="card-body pt-9 pb-5">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="mb-0">
                                    <?php echo form_open("admin/apply_leave/",  array('class'=>'', 'id' => 'leave_app_form', 'novalidate' => 'novalidate', 'enctype' => 'multipart/form-data' ));?>
                                    <div class="row gx-10 mb-5">
                                        <div class="col-lg-4">
                                            <label class="form-label fs-6 fw-bolder text-gray-700 mb-3">Leave Type</label>
                                                <div class="mb-5">
                                                    <select class="form-control form-control-solid form-control-lg" data-can-ein="" aria-label="" name="leave_type" id="leave_type" required>
                                                    <?php

                                                        $doa = $employee_data[0]->doa;
                                                        $probation_days = $employee_data[0]->probation_period;

                                                        $current_date = date('Y-m-d'); // You can also use the current date from a DateTime object

                                                        // Create DateTime objects for both dates
                                                        $appointmentDate = new DateTime($doa);
                                                        $currentDate = new DateTime($current_date);

                                                        // Calculate the difference between the two dates
                                                        $interval = $currentDate->diff($appointmentDate);

                                                        // Display the number of days
                                                        $days_difference = $interval->days; // Use the 'days' property to show the total days

                                                        // Optionally, display the probation days as well
                                                        // echo "Probation Period: " . $probation_days . " days";
                                                        if ($probation_days > $days_difference) {
                                                            ?>
                                                            <option value="Leave Type" selected readonly>Select Leave Type</option>
                                                            <option value="Unpaid">Unpaid</option>
                                                            <?php
                                                        } else {
                                                            ?>
                                                            <option value="Leave Type" selected readonly>Select Leave Type</option>
                                                            <option value="Annual">Annual</option>
                                                            <option value="Casual">Casual</option>
                                                            <option value="Medical">Medical</option>
                                                            <option value="Unpaid">Unpaid</option>
                                                       <?php }
                                                        
                                                        

                                                     ?>
                                                    
                                                    </select>
                                                </div>
                                        </div>
                                        
                                        <div class="col-lg-4">
                                            <label class="form-label fs-6 fw-bolder text-gray-700 mb-3">Leave Date</label>
                                                <div class="mb-5">
                                                     <!-- <input type="datetime" class="form-control form-control-lg form-control-solid mb-3" name="leave_date" id="leave_date" my-date="" placeholder="Date" required> -->
                                                     <input id="datefilter" name="datefilter" type="text" class="form-control form-control-lg form-control-solid mb-3 r_leaves" required>
                                                     <div class="invalid-feedback"></div>

                                                      <input id="team_id" name="team_id" type="hidden" class="form-control form-control-lg form-control-solid mb-3" value="<?php echo $employee_data[0]->reporting;?>">
                                                </div>
                                        </div>

                                        <!-- <div id="leavee" class="col-lg-4">
                                        
                                        </div> -->

                                        <div class="col-lg-12">
                                            <label class="form-label fs-6 fw-bolder text-gray-700 mb-3">Reason</label>
                                                <div class="mb-5">
                                                    <textarea col="" name="leave_application" id="leave_application1" required></textarea>
                                                </div>
                                        </div>
                                    </div>
                                    <input type="submit" name="submit" id="submit_leave" value="Submit" class="btn btn-sm btn-primary float-end" disabled>
                                    <?php echo form_close();?>  
                                </div>              
                            </div>
                        </div>  
                </div>                                  
            </div>
            
            <div class="card mb-6 mt-5">
                <div class="card-body pt-9 pb-5">
                    <div class="row">
                        <div class="card mb-5 mb-xl-8 ">
                            <h2 class="mb-7">Leave Progress</h2>
                            <?php foreach ($requeste_data as $data):
                             ?>
                            <div class="card-body pb-0 mb-10 overflow-hidden position-relative card-rounded">
                                <?php 
        
                                $status_man = $data->manager_approval;
                                $status_hr  = $data->hr_approval;
                                
                                // if($status_man == "unapproved" || $status_hr == "unapproved" )
                                if($status_hr == "unapproved" )
                                {
                                ?>
                                    <div class="ribbon ribbon-triangle ribbon-top-start border-danger">
                                        <div class="ribbon-icon mt-n5 ms-n6">
                                            <i class="bi bi-x fs-2 text-white"></i>
                                        </div>
                                    </div>
                                <?php
                                }
                                
                                // elseif($status_man == "approved" && $status_hr == "approved")
                                elseif($status_hr == "approved")
                                {
                                ?>
                                    <div class="ribbon ribbon-triangle ribbon-top-start border-success">
                                        <div class="ribbon-icon mt-n5 ms-n6">
                                            <i class="bi bi-check2 fs-2 text-white"></i>
                                        </div>
                                    </div>
                                <?php
                                }
                                else
                                {
                                ?>
                                    <div class="ribbon ribbon-triangle ribbon-top-start border-warning">
                                        <div class="ribbon-icon mt-n5 ms-n6">
                                            <i class="fa fa-exclamation fs-2 text-white"></i>
                                        </div>
                                    </div>
                                <?php
                                }
                                ?>

                                <div class="d-flex align-items-center mb-3">
                                    <div class="d-flex align-items-center flex-grow-1">
                                        <div class="symbol symbol-45px me-5">
                                             <img src="<?php echo base_url('adminfiles/assets/');?>images/favicon.png" alt="image" alt="image" />
                                        </div>
                                                        
                                        <div class="d-flex flex-column">
                                            <a href="#" class="text-gray-800 text-hover-primary fs-6 fw-bolder"><?php echo $data->name;?></a>
                                            <!-- <span class="text-gray-400 fw-bold"><?php //echo $data->created_at;?></span> -->
                                            <span class="text-gray-400 fw-bold">
                                                <?php
                                                      
                                                      date_default_timezone_set('America/Los_Angeles'); 

                                                      $datetime        = $data->created_at;
                                                      $time_ago        = strtotime($datetime);
                                                      $current_time    = time();
                                                      $time_difference = $current_time - $time_ago;
                                                      $seconds         = $time_difference;
                                                      $minutes         = round($seconds / 60);           
                                                      $hours           = round($seconds / 3600);           
                                                      $days            = round($seconds / 86400);          
                                                      $weeks           = round($seconds / 604800);          
                                                      $months          = round($seconds / 2629440);    
                                                      $years           = round($seconds / 31553280);      
                                                    
                                                    if ($seconds <= 60) 
                                                    {
                                                        echo "Just Now";
                                                    
                                                    } 

                                                    elseif ($minutes <=60) 
                                                    {
                                                        if ($minutes==1) 
                                                        {
                                                            echo "one minute ago";
                                                        } 
                                                        else 
                                                        {
                                                            echo "$minutes minutes ago";
                                                        }
                                                    }

                                                     elseif ($hours <=24) 
                                                     {
                                                        if ($hours==1) 
                                                        {
                                                            echo "an hour ago";
                                                        } 
                                                        else 
                                                        {
                                                            echo "$hours hrs ago";
                                                        }
                                                    } 
                                                    elseif ($days <= 7) 
                                                    {
                                                        if ($days==1) 
                                                        {
                                                            echo "yesterday";
                                                        } 
                                                        else 
                                                        {
                                                            echo "$days days ago";
                                                        }
                                                    } 
                                                    
                                                    elseif ($weeks <= 4.3) 
                                                    { 
                                                        if ($weeks==1) 
                                                        {
                                                            echo "a week ago";
                                                        } 
                                                        
                                                        else 
                                                        {
                                                            echo "$weeks weeks ago";
                                                        }
                                                    } 

                                                    elseif ($months <=12) 
                                                    {
                                                        if ($months==1) 
                                                        {
                                                            echo "a month ago";
                                                        } 
                                                        else 
                                                        {
                                                            echo "$months months ago";
                                                        }
                                                    } 
                                                    
                                                    else 
                                                    {
                                                        if ($years==1) 
                                                        {
                                                            echo "one year ago";
                                                        } 
                                                        else 
                                                        {
                                                            echo "$years years ago";
                                                        }
                                                    }
                                                ?>  
                                            </span>
                                            <span class="badge bg-primary text-white fw-bold fs-5"><?php echo $data->leave_type.' '.$data->leaves;?> Day(s)</span>
                                        </div>
                                        <?php 
                                            $status_tl = $data->teamlead_approval;
                                            $status_man = $data->manager_approval;
                                            $status_hr  = $data->hr_approval;

                                                if($status_hr == "approved")
                                                {
                                                ?>
                                                <span class="badge bg-success text-dark ml-auto fw-bold fs-5">Approved</span><?php
                                                }
                                                elseif($status_hr == "unapproved")
                                                {
                                                ?>
                                                <span class="badge bg-danger text-dark ml-auto fw-bold fs-5">Rejected</span>
                                                <?php
                                                }
                                                else
                                                {
                                                ?>
                                                <span class="badge bg-warning text-dark ml-auto fw-bold fs-5">Pending</span>
                                                <?php
                                                }
                                                ?>
                                    </div>
                                </div>
                                            
                                <div class="mb-7">
                                    <div class="text-gray-800 mb-5"><?php echo $data->application;?></div>
                                </div>
                                            
                                
                                <div class="mb-7 ps-10">
                                    <?php
                                    $teamlead  = $data->teamlead_name;
                                    ?>

                                    <?php
                                    
                                    if(!empty($teamlead))
                                    {
                                    ?>
                                                    
                                    <div class="d-flex">
                                        <div class="symbol symbol-45px me-5">
                                             <img src="<?php echo base_url('adminfiles/assets/');?>images/favicon.png" alt="image" />
                                        </div>
                                                    
                                        <div class="d-flex flex-column flex-row-fluid">
                                            <div class="d-flex align-items-center flex-wrap mb-1">
                                                <a href="#" class="text-gray-800 text-hover-primary fw-bolder me-2"><?php echo $data->teamlead_name;  ?></a>
                                                <?php 
                                                $status_tl = $data->teamlead_approval;
                                                if($status_tl == "Pending")
                                                {
                                                ?>
                                                <span class="badge bg-warning text-dark ms-auto fw-bold fs-5">Pending</span><?php
                                                }
                                                elseif($status_tl == "approved")
                                                {
                                                ?>
                                                <span class="badge bg-success text-dark ms-auto fw-bold fs-5">Approved</span>
                                                <?php
                                                }
                                                elseif($status_tl == "unapproved")
                                                {
                                                ?>
                                                <span class="badge bg-danger text-dark ms-auto fw-bold fs-5">Rejected</span>
                                                <?php
                                                }
                                                ?>
                                            </div>
                                                            
                                            <span class="text-gray-800 fs-7 fw-normal pt-1"><?php echo $data->comment_teamlead;?></span>
                                        </div>
                                    </div>
                                    <?php
                                    }
                                    ?>
                                </div>
                                <div class="separator mb-4"></div>
                                <div class="mb-7 ps-10">
                                    <?php
                                    $manager  = $data->manager_name;
                                    ?>

                                    <?php
                                    
                                    if(!empty($manager))
                                    {
                                    ?>
                                                    
                                    <div class="d-flex">
                                        <div class="symbol symbol-45px me-5">
                                             <img src="<?php echo base_url('adminfiles/assets/');?>images/favicon.png" alt="image" />
                                        </div>
                                                    
                                        <div class="d-flex flex-column flex-row-fluid">
                                            <div class="d-flex align-items-center flex-wrap mb-1">
                                                <a href="#" class="text-gray-800 text-hover-primary fw-bolder me-2"><?php echo $data->manager_name;  ?></a>
                                                <?php 
                                                $status_man = $data->manager_approval;
                                                if($status_man == "Pending")
                                                {
                                                ?>
                                                <span class="badge bg-warning text-dark ms-auto fw-bold fs-5">Pending</span><?php
                                                }
                                                elseif($status_man == "approved")
                                                {
                                                ?>
                                                <span class="badge bg-success text-dark ms-auto fw-bold fs-5">Approved</span>
                                                <?php
                                                }
                                                elseif($status_man == "unapproved")
                                                {
                                                ?>
                                                <span class="badge bg-danger text-dark ms-auto fw-bold fs-5">Rejected</span>
                                                <?php
                                                }
                                                ?>
                                            </div>
                                                            
                                            <span class="text-gray-800 fs-7 fw-normal pt-1"><?php echo $data->comment_manager;?></span>
                                        </div>
                                    </div>
                                    <?php
                                    }
                                    ?>
                                </div>
                                <div class="separator mb-4"></div>
                                <div class="mb-7 ps-10">
                                    <?php
                                    $hr  = $data->hr_name;
                                    ?>

                                    <?php
                                    
                                    if(!empty($hr))
                                    {
                                    ?>
                                                    
                                    <div class="d-flex">
                                        <div class="symbol symbol-45px me-5">
                                             <img src="<?php echo base_url('adminfiles/assets/');?>images/favicon.png"  alt="image" />
                                        </div>
                                                    
                                        <div class="d-flex flex-column flex-row-fluid">
                                            <div class="d-flex align-items-center flex-wrap mb-1">
                                                <a href="#" class="text-gray-800 text-hover-primary fw-bolder me-2"><?php echo $data->hr_name;  ?></a>
                                                <?php 
                                                $status_man = $data->hr_approval;
                                                if($status_man == "Pending")
                                                {
                                                ?>
                                                <span class="badge bg-warning text-dark ms-auto fw-bold fs-5">Pending</span><?php
                                                }
                                                elseif($status_man == "approved")
                                                {
                                                ?>
                                                <span class="badge bg-success text-dark ms-auto fw-bold fs-5">Approved</span>
                                                <?php
                                                }
                                                elseif($status_man == "unapproved")
                                                {
                                                ?>
                                                <span class="badge bg-danger text-dark ms-auto fw-bold fs-5">Rejected</span>
                                                <?php
                                                }
                                                ?>
                                            </div>
                                                            
                                            <span class="text-gray-800 fs-7 fw-normal pt-1"><?php echo $data->comment_hr;?></span>
                                        </div>
                                    </div>
                                    <?php
                                    }
                                    ?>
                                </div>
                                
                            </div>
                             <?php endforeach; 
                             ?>
                        </div>
                    </div>
                </div>                                  
            </div>


</div>


<script>  

        //$('.r_leaves').on('blur', function() {
        //     var a_leave = $(this).data('a_leave');
        //     var r_leaves = $(this).attr('id');
        //     alert('r_leaves');
        //     if (r_leaves <= a_leave) {
        //         $('#message').html('Matching').css('color', 'green');
        //     } else
        //         $('#message').html('Not Matching').css('color', 'red');
        // });

    // CKEDITOR.replace('leave_application');  
    $(document).ready(function() {
      $('#leave_application').summernote();
    });

     $('#leave_app_form').submit( function(e) {
            var messageLength = CKEDITOR.instances['leave_application'].getData().replace(/<[^>]*>/gi, '').length;
            if( !messageLength ) {
                alert( 'Leave Reason Cannot Be Empty' );
                e.preventDefault();
            }
        });


    //-CKEDITOR.replace('approval_comment');  
  
    // function getData() {  
    //     //Get data written in first Editor   
    //     var editor_data = CKEDITOR.instances['editor1'].getData();  
    //     //Set data in Second Editor which is written in first Editor  
    //     CKEDITOR.instances['editor2'].setData(editor_data);  
    // }

//     function yesnoCheck(that) {
//     if (that.value == "annual") 
//     {
//         document.getElementById("aal").style.display = "block";
//         document.getElementById("acl").style.display = "none";
//      document.getElementById("aml").style.display = "none";
//         document.getElementById("apl").style.display = "none";
//     }
//      if (that.value == "casual") 
//     {
//         document.getElementById("acl").style.display = "block";
//         document.getElementById("aal").style.display = "none";
//         document.getElementById("aml").style.display = "none";
//         document.getElementById("apl").style.display = "none";
//     }
//      if (that.value == "medical") 
//     {
//         document.getElementById("aml").style.display = "block";
//         document.getElementById("acl").style.display = "none";
//         document.getElementById("aal").style.display = "none";
//          document.getElementById("apl").style.display = "none";
//     }
//      if (that.value == "paid") 
//     {
//         document.getElementById("apl").style.display = "block";
//         document.getElementById("aml").style.display = "none";
//         document.getElementById("acl").style.display = "none";
//         document.getElementById("aal").style.display = "none";
//     }

//     else 
//     {
//         document.getElementById("ifYes").style.display = "none";
//     }
// }  

      
   
</script>  

