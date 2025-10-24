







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

       <div class="post d-flex flex-column-fluid mb-5" id="kt_post">
                <div id="kt_content_container" class="container-fluid form-card">
                    <div class="content-wrapper">

    <div class="card mb-6 mt-5">
                <div class="card-body pt-9 pb-5">
                    <div class="d-flex flex-wrap flex-sm-nowrap mb-3">
                        <div class="me-7 mb-4">
                            <div class="symbol symbol-100px symbol-lg-160px symbol-fixed position-relative">
                                <img src="<?php echo base_url('adminfiles/assets/');?>images/favicon.png" alt="image" alt="image" />                
                            </div>
                        </div>
                                         
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-start flex-wrap mb-2">
                                <div class="d-flex flex-column">
                                    <div class="d-flex align-items-center mb-2">
                                        <a href="#" class="text-gray-800 text-hover-primary fs-2 fw-bolder me-1">Leave List All</a>         
                                    </div>
                                                       
                                    <div class="d-flex flex-wrap fw-bold fs-6 mb-4 pe-2">
                                        <a href="#" class="d-flex align-items-center text-gray-400 text-hover-primary me-5 mb-2">CSR Leaves</a>
                                    </div>
                                </div>
                            </div>
                            
                         

          
                    <div class="d-flex overflow-auto h-55px">
                        <ul class="nav nav-tabs nav-stretch nav-line-tabs-2x border-transparent fs-5 fw-bolder flex-nowrap pe-8" role="tablist">
                            <li class="nav-item" role="presentation">
                                <a id="kt_activity_today_tab" class="p-4 border text-active-primary me-6 active" data-bs-toggle="tab" role="tab" href="#pinfo">Agent Leaves</a>
                            </li>
                                  
                                       
                        </ul>
                    </div>
                </div>
                    </div>
                </div> 
            </div>  

        </div>
        </div>
        </div>





            <div class="row justify-content-center">
                <div class="col-sm-11">
                    <div class="tab-content">
                        <div class="row">
                                        <div class="col-sm-12 grid-margin stretch-card">
                                            <div class="card">
                                                <div class="card-body">
                                                    <?php echo form_open("admin/leave_list_all_csr", array('id' => 'list_all_filter', 'novalidate' => 'novalidate', 'enctype' => 'multipart/form-data' ));?>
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
                                                            <label for="To" class="form-label">Employee Name:</label>
                                                            <select class="form-control"  name="e_name">
                                                            <option value="all">All</option>
                                                            <?php foreach ($emp as $key => $value) {

                                                                ?>
                                                                <option value="<?php echo $value->ein; ?>"><?php echo $value->fst_name.' '.$value->lst_name; ?></option>
                                                                <?php
                                                                # code...
                                                            } ?>
                                                            
                                                        </select>
                                                        </div>

                                                     
                                                           
                         
                                                        
                                                       

                                                       <div class="col-md-3">

                                                            <button type="submit" name="apply" value="Search" class="btn btn-lg btn-primary"
                                                                data-kt-menu-dismiss="true">Search</button>
                                                        </div> 
                                                        
                                                    </div>
                                                    <?php echo form_close();?>

                                                     
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                        <div id="pinfo" class="card-body p-0 tab-pane fade show active" role="tabpanel" aria-labelledby="kt_activity_today_tab">
                            <div class="tab-content">
                                <div id="kt_project_users_table_pane_1" class="tab-pane fade show active">
                                    
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <div class="card mb-5 mb-xl-8">
                                                <div class="card-header border-0 pt-5">
                                                    <h3 class="card-title align-items-start flex-column">
                                                    <span class="card-label fw-bolder fs-3 mb-1">Agent Leaves</span>
                                                    </h3>
                                                </div>
                                                
                                                <div class="card-body py-3">
                                                    <div class="table-responsive">
                                                        <table class="table table-striped table-hover align-middle gs-0 gy-4">
                                                           <thead>
                                                                <tr class="fw-bolder text-dark">
                                                                    <th class="">Sr#</th>
                                                                    <th class="" style="">Agent Name</th>
                                                                    <th class="">EIN</th>
                                                                    <th class="">Leave Type</th>
                                                                    <th class="" style="">Leave From</th>
                                                                    <th class="" style="">Leave To</th>
                                                                    <th class="">Leaves</th>
                                                                    <!-- <th class="">Reason</th> -->
                                                                    <th class="" style="width:">TL</th>
                                                                    <th class="" style="width:">TL Approval</th>
                                                                    <!-- <th class="" style="width: 75px;">Team Lead Comment</th> -->
                                                                    <th class="" style="width:">Manager</th>
                                                                    <th class="" style="width:">Manager Approval</th>

                                                                    <!-- <th class="" style="width:">HR</th> -->
                                                                    <th class="" style="width:">HR Approval</th>
                                                                    <!-- <th class="" style="width: 50px;">Manager Comment</th> -->
                                                                    <th class="" style="width:">Date Applied</th>
                                                                    <th class="">Status</th>
                                                                </tr>
                                                            </thead>
                                                        <tbody>
                                                            <?php 
                                                            $count = 1;
                                                            // print_r($requeste_data_csr);
                                                            // exit();
                                                           
                                                            foreach ($requeste_data_csr as $data):
                                                            // $count ++;
                                                            ?>
                                                            <tr>
                                                                <td style="text-align: center;"> 
                                                                    <?php echo $count++;?>
                                                                </td>
                                                               
                                                                <td style="text-align: center;">
                                                                    <div class="d-flex align-items-center">
                                                                        <div class="d-flex justify-content-start fw-bolder flex-column text-hover-primary">
                                                                           <?php echo $data->name;?>
                                                                        </div>
                                                                    </div>
                                                                </td>

                                                                <td style="text-align: center;">
                                                                    <span href="#" class="text-dark fw-bolder  d-block mb-1 fs-6"><?php echo $data->ein;?></span>
                                                                </td>

                                                                <td style="text-align: center;">
                                                                    <span href="#" class="text-dark fw-bolder  d-block mb-1 fs-6"><?php echo $data->leave_type;?></span>
                                                                </td>

                                                                <td style="text-align: center;">
                                                                    <span href="#" class="text-dark fw-bolder  d-block mb-1 fs-6"><?php echo $data->from_date;?></span>
                                                                </td>

                                                                <td style="text-align: center;">
                                                                    <span href="#" class="text-dark fw-bolder  d-block mb-1 fs-6"><?php echo $data->to_date;?></span>
                                                                </td>

                                                                <td style="text-align: center;">
                                                                    <span href="#" class="text-dark fw-bolder  d-block mb-1 fs-6"><?php echo $data->leaves;?></span>
                                                                </td>

                                                               <!--  <td style="text-align: center;">
                                                                    <a href="#" class="text-dark fw-bolder  d-block mb-1 fs-6"><?php //echo $data->application;?></a>
                                                                </td> -->

                                                                <td style="text-align: center;">
                                                                    <span href="#" class="text-dark fw-bolder  d-block mb-1 fs-6"><?php echo $data->teamlead_name;?></span>
                                                                </td>

                                                                <td style="text-align: center;">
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
                                                                </td>

                                                               <!--  <td style="text-align: center;">
                                                                    <a href="#" class="text-dark fw-bolder  d-block mb-1 fs-6"><?php //echo $data->comment_teamlead;?></a>
                                                                </td> -->

                                                                <td style="text-align: center;">
                                                                    <span href="#" class="text-dark fw-bolder  d-block mb-1 fs-6"><?php echo $data->manager_name;?></span>
                                                                </td>

                                                                <td style="text-align: center;">
                                                                    <?php 
                                                                    $status_manager = $data->manager_approval;
                                                                        if($status_manager == "Pending")
                                                                        {
                                                                        ?>
                                                                        <span class="badge bg-warning text-dark ms-auto fw-bold fs-5">Pending</span><?php
                                                                        }
                                                                        elseif($status_manager == "approved")
                                                                        {
                                                                        ?>
                                                                        <span class="badge bg-success text-dark ms-auto fw-bold fs-5">Approved</span>
                                                                        <?php
                                                                        }
                                                                        elseif($status_manager == "unapproved")
                                                                        {
                                                                        ?>
                                                                        <span class="badge bg-danger text-dark ms-auto fw-bold fs-5">Rejected</span>
                                                                        <?php
                                                                        }
                                                                        ?>
                                                                </td>

                                                                <!--  <td style="text-align: center;">
                                                                    <span href="#" class="text-dark fw-bolder  d-block mb-1 fs-6"><?php //echo $data->hr_name;?></span>
                                                                </td> -->

                                                                <td style="text-align: center;">
                                                                    <?php 
                                                                    $status_hr = $data->hr_approval;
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
                                                                </td>

                                                                <!-- <td style="text-align: center;">
                                                                    <a href="#" class="text-dark fw-bolder  d-block mb-1 fs-6"><?php //echo $data->comment_manager;?></a>
                                                                </td> -->

                                                                <td style="text-align: center;">
                                                                    <span href="#" class="text-dark fw-bolder  d-block mb-1 fs-6"><?php echo $data->created_at;?></span>
                                                                </td>

                                                                <td style="text-align: center;">
                                                                   <?php 
                                                                    $status_tl =  $data->teamlead_approval;
                                                                    $status_man = $data->manager_approval;
                                                                    $status_hr =  $data->hr_approval;

                                                                    // if($status_man =="approved" && $status_hr =="approved")
                                                                    if($status_hr =="approved")
                                                                    {
                                                                    ?>
                                                                    <span class="badge bg-success text-dark ms-auto fw-bold fs-5">Approved</span>
                                                                    <?php
                                                                    }
                                                                    // elseif($status_hr == "unapproved" || $status_man =="unapproved" || $status_tl =="unapproved")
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
                                                                </td>

                                                            </tr>
                                                        <?php endforeach; 
                                                        ?>
                                                        </tbody>
                                                        </table>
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
            </div>  



</div>

