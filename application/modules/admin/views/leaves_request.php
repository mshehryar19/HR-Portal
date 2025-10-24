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

                    <div class="row mb-5">
                                        <div class="col-sm-12 grid-margin stretch-card">
                                          
                                                
                                                    <?php echo form_open("admin/leaves_request", array('id' => 'list_all_filter', 'novalidate' => 'novalidate', 'enctype' => 'multipart/form-data' ));?>
                                                    <div class="row g-3 justify-content-center align-items-end">
                                                
                                                        <div class="col-md-3">
                                                            <label for="From" class="form-label">From</label>
                                                            <input type="date" class="form-control" name="from_date" id="from_date">
                                                        </div>

                                                        <div class="col-md-3">
                                                            <label for="To" class="form-label">To</label>
                                                            <input type="date" class="form-control" name="to_date" id="to_date">
                                                        </div>

                                                     
                                                           
                         
                                                        
                                                       

                                                       <div class="col-md-3">

                                                            <button type="submit" name="apply" value="Search" class="btn btn-lg btn-primary"
                                                                data-kt-menu-dismiss="true">Search</button>
                                                        </div> 
                                                        
                                                    </div>
                                                    <?php echo form_close();?>

                                                     
                                                
                                            
                                        </div>
                                    </div>
                    <div class="row">
                        <div class="card mb-5 mb-xl-8 ">
                            <h2 class="mb-7">Leave Request</h2>
                            <?php foreach ($requeste_data as $requeste_data):
                             ?>
                             
                            <div class="card-body pb-0 mb-10 overflow-hidden position-relative card-rounded">
                                <?php 

                                $status_hr  =  $requeste_data->hr_approval;
                                $status_man = $requeste_data->manager_approval;

                                if($status_hr == "unapproved")
                                {
                                ?>
                                    <div class="ribbon ribbon-triangle ribbon-top-start border-danger">
                                        <div class="ribbon-icon mt-n5 ms-n6">
                                            <i class="bi bi-x fs-2 text-white"></i>
                                        </div>
                                    </div>
                                <?php
                                }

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


                                <div class="d-flex align-items-center mb-9">
                                    <div class="d-flex align-items-center flex-grow-1">
                                        <div class="symbol symbol-45px me-5">
                                             <img src="<?php echo base_url('adminfiles/assets/');?>images/favicon.png" alt="image" alt="image" />
                                        </div>
                                                        
                                        <div class="d-flex flex-column">
                                            <span class="text-gray-800 fs-6 fw-bolder"><?php echo $requeste_data->name;?></span>
                                            <!-- <span class="text-gray-400 fw-bold"><?php //echo $requeste_data->created_at;?></span> -->
                                            <span class="text-gray-400 fw-bold">
                                                <?php

                                                      date_default_timezone_set('America/Los_Angeles');

                                                      $datetime        = $requeste_data->created_at;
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
                                            <span class="badge bg-primary text-white fw-bold fs-5"><?php echo $requeste_data->leave_type.' '.$requeste_data->leaves;?> Day(s)</span>

                                        </div>  
                                        <?php 
                                            $status_man = $requeste_data->manager_approval;
                                            $status_hr  = $requeste_data->hr_approval;

                                                if($status_hr == "approved")
                                                {
                                                ?>
                                                <span class="badge bg-success text-dark ms-auto fw-bold fs-5">Approved</span><?php
                                                }
                                                elseif($status_hr == "unapproved")
                                                {
                                                ?>
                                                <span class="badge bg-danger text-dark ms-auto fw-bold fs-5">Rejected</span>
                                                <?php
                                                }
                                                else
                                                {
                                                ?>
                                                <span class="badge bg-warning text-dark ms-auto fw-bold fs-5">Pending</span>
                                                <?php
                                                }
                                                ?>
                                    </div>
                                </div>
                                <?php
                                $agent_ein = $requeste_data->leave_id;
                                $edit_button = base_url('admin/support_leave_approval/'.$agent_ein.'');
                                ?>
                                <a href="<?php echo $edit_button; ?>">      
                                    <div class="mb-7">
                                        <div class="text-dark fs-4 mb-5 text-hover-primary text-decoration-underline"><?php echo $requeste_data->application;?></div>
                                    </div>
                                </a>
                                    
                                <div class="mb-7 ps-10">
                                    <?php
                                    $teamlead  = $requeste_data->teamlead_name;
                                    $manager  = $requeste_data->manager_name;
                                    $hr       = $requeste_data->hr_name;
                                    ?>
                                    <?php
                                    if(!empty($teamlead))
                                    {
                                    ?>
                                                    
                                    <div class="d-flex mb-5">
                                        <div class="symbol symbol-45px me-5">
                                             <img src="<?php echo base_url('adminfiles/assets/');?>images/favicon.png" alt="image" alt="image" />
                                        </div>
                                                    
                                        <div class="d-flex flex-column flex-row-fluid">
                                            <div class="d-flex align-items-center flex-wrap mb-1">
                                                <a href="#" class="text-gray-800 text-hover-primary fw-bolder me-2"><?php echo $requeste_data->teamlead_name;  ?></a>
                                                <?php 
                                                $status_teamlead = $requeste_data->teamlead_approval;
                                                $status_hr = $requeste_data->hr_approval;
                                                if($status_teamlead == "Pending")
                                                {
                                                ?>
                                                <span class="badge bg-warning text-dark ms-auto fw-bold fs-5">Pending</span><?php
                                                }
                                                elseif($status_teamlead == "approved")
                                                {
                                                ?>
                                                <span class="badge bg-success text-dark ms-auto fw-bold fs-5">Approved</span>
                                                <?php
                                                }
                                                elseif($status_teamlead == "unapproved")
                                                {
                                                ?>
                                                <span class="badge bg-danger text-dark ms-auto fw-bold fs-5">Rejected</span>
                                                <?php
                                                }
                                                ?>
                                            </div>
                                                            
                                            <span class="text-gray-800 fs-7 fw-normal pt-1"><?php echo $requeste_data->comment_teamlead;?></span>
                                        </div>
                                    </div>
                                    <?php
                                    }
                                    if(!empty($manager))
                                    {
                                    ?>
                                                    
                                    <div class="d-flex mb-5">
                                        <div class="symbol symbol-45px me-5">
                                             <img src="<?php echo base_url('adminfiles/assets/');?>images/favicon.png" alt="image" alt="image" />
                                        </div>
                                                    
                                        <div class="d-flex flex-column flex-row-fluid">
                                            <div class="d-flex align-items-center flex-wrap mb-1">
                                                <a href="#" class="text-gray-800 text-hover-primary fw-bolder me-2"><?php echo $requeste_data->manager_name;  ?></a>
                                                <?php 
                                                $status_man = $requeste_data->manager_approval;
                                                $status_hr = $requeste_data->hr_approval;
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
                                                            
                                            <span class="text-gray-800 fs-7 fw-normal pt-1"><?php echo $requeste_data->comment_manager;?></span>
                                        </div>
                                    </div>
                                    <?php
                                    }
                                    if(!empty($hr))
                                    {
                                    ?>
                                    <div class="d-flex">
                                        <div class="symbol symbol-45px me-5">
                                             <img src="<?php echo base_url('adminfiles/assets/');?>images/favicon.png" alt="image" alt="image" />
                                        </div>
                                                    
                                        <div class="d-flex flex-column flex-row-fluid">
                                            <div class="d-flex align-items-center flex-wrap mb-1">
                                                <a href="#" class="text-gray-800 text-hover-primary fw-bolder me-2"><?php echo $requeste_data->hr_name;  ?></a>
                                                <?php 
                                                $status_hr = $requeste_data->hr_approval;
                                                if($status_hr == "Pending")
                                                {
                                                ?>
                                                <span class="badge bg-warning text-dark ms-auto fw-bold fs-5">Pending</span><?php
                                                }
                                                elseif($status_hr == "approved")
                                                {
                                                ?>
                                                <span class="badge bg-success text-dark ms-auto fw-bold fs-5">Approved</span>
                                                <?php
                                                }
                                                elseif($status_hr == "unapproved")
                                                {
                                                ?>
                                                <span class="badge bg-danger text-dark ms-auto fw-bold fs-5">Rejected</span>
                                                <?php
                                                }
                                                ?>
                                            </div>
                                                            
                                            <span class="text-gray-800 fs-7 fw-normal pt-1"><?php echo $requeste_data->comment_hr;?></span>
                                        </div>
                                    </div>
                                    <?php
                                    }
                                    ?>  

                                </div>
                                    <div class="separator mb-4"></div>
                                    <a href="<?php echo $edit_button; ?>" type="button" class="btn btn-primary float-right mb-5">      
                                    Accept / Reject
                                </a>
                            </div>
                             <?php endforeach; 
                             ?>

                             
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
</script>  

