<div class="container">
    <!-- add_user -->

    <div class="modal fade add_user" id="kt_modal_create_project"  aria-hidden="true">
                <!--begin::Modal dialog-->
        <div class="modal-dialog modal-dialog-centered modal-xl p-9">
                    <!--begin::Modal content-->
             <div class="modal-content rounded border border-dark border-2">

                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Salary Month :
                        <?php echo $month[0]->month; ?></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="container" id="container_mdl">
                    <div class="modal-body">


                        <form class="row g-3 mdl_form" action="<?php echo base_url('admin/add_field'); ?>"
                            method="post">

                            <div class="col-md-4">

                                <label for="username" class="form-label" id="label2">Name</label>
                                <input name="username" type="text" id="username" class="form-control input_field2"
                                    required>

                            </div>
                            <div class="col-md-4">
                                <label for="" class="form-label" id="label2">EIN</label>
                                <input name="ein" type="text" id="ein" class="form-control input_field2" required>
                            </div>

                            <div class="col-md-4">
                                <label for="" class="form-label" id="label2">Title</label>
                                <input name="title" type="text" id="title" class="form-control input_field2">
                            </div>
                            <div class="col-md-6">
                                <label for="" class="form-label" id="label2">Total Working Days</label>
                                <input name="total_working_days" type="text" id="total_working_days"
                                    class="form-control input_field2">
                            </div>
                            <div class="col-md-6">
                                <label for="" class="form-label" id="label2">Basic Salary</label>
                                <input name="basic_salary" type="text" id="basic_salary" onkeyup="calculateSalary()"
                                    class="form-control input_field2" required>
                            </div>


                            <div class="col-md-6 d-flex">

                                <label for="" class="form-label" id="label2">Performance Bonus</label>
                                <input name="performance_bonus" type="text" id="performance_bonus"
                                    class="form-control input_field2" onkeyup="calculateSalary()">
                                <a href="#"> <img src="<?=base_url()?>adminfiles/assets/images/icons/plus.svg" alt=""
                                        class="icon_plus"> </a>
                            </div>
                            <div class="col-md-6 d-flex">
                                <label for="" class="form-label" id="label2">Attendance Bonus</label>
                                <input name="attendance_bonus" type="text" id="attendance_bonus"
                                    class="form-control input_field2" onkeyup="calculateSalary()">
                                <a href="#"> <img src="<?=base_url()?>adminfiles/assets/images/icons/plus.svg" alt=""
                                        class="icon_plus"></a>
                            </div>
                            <div class="col-md-4">
                                <label for="" class="form-label" id="label2">Appointment Date</label>
                                <input name="doa" type="date" id="doa" class="form-control input_field2">
                            </div>
                            <div class="col-md-4">
                                <label for="" class="form-label" id="label2">Payroll Start Date</label>
                                <input name="payroll_start_date" type="date" id="payroll_start_date"
                                    class="form-control input_field2" required>
                            </div>
                            <div class="col-md-4">
                                <label for="" class="form-label" id="label2">Payroll End Date</label>
                                <input name="payroll_end_date" type="date" id="payroll_end_date"
                                    class="form-control input_field2" required>
                            </div>


                            <div class="col-md-6">
                                <label for="" class="form-label" id="label2">Present Days</label>
                                <input name="regular" type="text" id="regular" class="form-control input_field2">
                            </div>
                            <!-- <div class="col-md-4">
                                <label for="" class="form-label" id="label2">Leaves</label>
                                <input name="leaves" type="text" id="leaves" class="form-control input_field2">
                            </div> -->
                            <div class="col-md-6">
                                <label for="" class="form-label" id="label2">Absents</label>
                                <input name="absents" type="text" id="absents" class="form-control input_field2">
                            </div>


                            <div class="col-md-4 d-flex">
                                <label for="" class="form-label" id="label2">Income Tax Deductions</label>
                                <input name="income_tax_deduction" type="text" id="income_tax_deductions"
                                    class="form-control input_field2" onkeyup="calculateSalary()">
                                <a href="#"> <img src="<?=base_url()?>adminfiles/assets/images/icons/minus.png" alt=""
                                        class="icon_minus"> </a>
                            </div>
                            <div class="col-md-4 d-flex">
                                <label for="" class="form-label" id="label2">Other Deductions</label>
                                <input name="other_deductions" type="text" id="deductions"
                                    class="form-control input_field2 " onkeyup="calculateSalary()">
                                <a href="#"> <img src="<?=base_url()?>adminfiles/assets/images/icons/minus.png" alt=""
                                        class="icon_minus"> </a>
                            </div>
                            <div class="col-md-4 d-flex">
                                <label for="" class="form-label" id="label2">Extra Deductions</label>
                                <input name="extra_deductions" type="text" id="extra_deductions"
                                    class="form-control input_field2" onkeyup="calculateSalary()">
                                <a href="#"> <img src="<?=base_url()?>adminfiles/assets/images/icons/minus.png" alt=""
                                        class="icon_minus"> </a>
                            </div>


                            <div class="col-md-12 d-flex dynamic_field">

                            </div>
                            <div class="col-md-8">
                                <h3 class="float-right mt-3" id="">Net Salary : </h3>

                            </div>
                            <div class="col-md-4">

                                <input name="net_salary" type="text" id="net_salary" class="form-control input_field2 "
                                    readonly>
                            </div>


                            <input type="hidden" name="user_id" id="user_id">


                    </div>
                </div>
                <div class="modal-footer justify-content-between">

                    <div class="">
                        <button type="button" class="btn btn-primary" name="add" id="add">Add Extra input Field</button>
                    </div>
                    <div class="float-right">
                        <button type="submit" name="submit" id="submit" value="Submit"
                            class="btn btn-success">Add</button>




                    </div>

                </div>
                </form>
            </div>

        </div>
    </div>




    <div class="modal fade edit_modal" id="kt_modal_create_project"  aria-hidden="true">
                <!--begin::Modal dialog-->
        <div class="modal-dialog modal-dialog-centered modal-xl p-9">
                    <!--begin::Modal content-->
             <div class="modal-content rounded border border-dark border-2">

                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Salary Month :
                        <?php echo $month[0]->month; ?></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="container" id="container_mdl">
                    <div class="modal-body">


                        <form class="row g-3 mdl_form" action="<?php echo base_url('admin/add_field'); ?>"
                            method="post">

                            <div class="col-md-6">

                                <label for="username" class="form-label" id="label2">Name</label>
                                <input name="username" type="text" id="name" class="form-control input_field2">

                            </div>


                            <div class="col-md-6">
                                <label for="" class="form-label" id="label2">Title</label>
                                <input name="title" type="text" id="tittle" class="form-control input_field2">
                            </div>
                            <div class="col-md-6">
                                <label for="" class="form-label" id="label2">Total Working Days</label>
                                <input name="total_working_days" type="text" id="total_working_day"
                                    class="form-control input_field2">
                            </div>
                            <div class="col-md-6">
                                <label for="" class="form-label" id="label2">Basic Salary</label>
                                <input name="basic_salary" type="text" id="basic_salar"
                                    class="form-control input_field2">
                            </div>



                            <div class="col-md-6 d-flex">

                                <label for="" class="form-label" id="label2">Performance Bonus</label>
                                <input name="performance_bonus" type="text" id="performance_bonu"
                                    class="form-control input_field2">
                                <a href="#"> <img src="<?=base_url()?>adminfiles/assets/images/icons/plus.svg" alt=""
                                        class="icon_plus"> </a>
                            </div>
                            <div class="col-md-6 d-flex">
                                <label for="" class="form-label" id="label2">Attendance Bonus</label>
                                <input name="attendance_bonus" type="text" id="attendance_bonu"
                                    class="form-control input_field2">
                                <a href="#"> <img src="<?=base_url()?>adminfiles/assets/images/icons/plus.svg" alt=""
                                        class="icon_plus"></a>
                            </div>

                            <div class="col-md-4">
                                <label for="" class="form-label" id="label2">Present Days</label>
                                <input name="regular" type="text" id="regularr" class="form-control input_field2">
                            </div>
                            <div class="col-md-4">
                                <label for="" class="form-label" id="label2">Leaves</label>
                                <input name="leaves" type="text" id="leave" class="form-control input_field2">
                            </div>
                            <div class="col-md-4">
                                <label for="" class="form-label" id="label2">Absents</label>
                                <input name="absents" type="text" id="absent" class="form-control input_field2">
                            </div>


                            <div class="col-md-4 d-flex">
                                <label for="" class="form-label" id="label2">Income Tax Deductions</label>
                                <input name="income_tax_deduction" type="text" id="income_tax_deduc"
                                    class="form-control input_field2">
                                <a href="#"> <img src="<?=base_url()?>adminfiles/assets/images/icons/minus.png" alt=""
                                        class="icon_minus"> </a>
                            </div>
                            <div class="col-md-4 d-flex">
                                <label for="" class="form-label" id="label2">Other Deductions</label>
                                <input name="other_deductions" type="text" id="other_deduct"
                                    class="form-control input_field2">
                                <a href="#"> <img src="<?=base_url()?>adminfiles/assets/images/icons/minus.png" alt=""
                                        class="icon_minus"> </a>
                            </div>
                            <div class="col-md-4 d-flex">
                                <label for="" class="form-label" id="label2">Extra Deductions</label>
                                <input name="extra_deductions" type="text" id="extra_deduct"
                                    class="form-control input_field2">
                                <a href="#"> <img src="<?=base_url()?>adminfiles/assets/images/icons/minus.png" alt=""
                                        class="icon_minus"> </a>
                            </div>
                            <div class="col-md-4 d-flex">
                                <label for="" class="form-label" id="label2">Extra Field</label>
                                <input name="extrafield1" type="text" id="extrfield1" class="form-control input_field2">

                            </div>
                            <div class="col-md-4 d-flex">
                                <label for="" class="form-label" id="label2">Extra Field</label>
                                <input name="extrafield2" type="text" id="extrfield2" class="form-control input_field2">

                            </div>
                            <div class="col-md-4 d-flex">
                                <label for="" class="form-label" id="label2">Extra Field</label>
                                <input name="extrafield3" type="text" id="extrfield3" class="form-control input_field2">

                            </div>

                            <div class="col-md-8">

                                <h4 class="float-right mt-3" id="net_salary_label">Net Salary : </h4>
                            </div>
                            <div class="col-md-4">

                                <input name="net_salary" type="text" id="net_salar" class="form-control input_field2 "
                                    readonly>
                            </div>



                            <input type="hidden" name="user_id" id="userid">


                    </div>
                </div>
                <div class="modal-footer justify-content-between">

                    <div class="float-right">
                        <button type="submit" name="submit" id="submit" value="Update"
                            class="btn btn-success">Update</button>




                    </div>

                </div>
                </form>
            </div>
        </div>
    </div>




</div>





<div class="container-fluid" style="margin-top: 20px;">
    <div class="row">
        <div class="col-lg-4">

        </div>
        <div class="col-lg-4 ">
            <form class="" action="<?php echo base_url('admin/pay_slip'); ?>" method="post">
                <ul id="date_picker">
                    <ul id="date_picker">
                        <li>

                            <!-- <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">From</span>
                                </div>
                                <input type="month" class="form-control" name="month">
                            </div> -->
                            <div data-mdb-input-init class="form-outline datepicker">
                                <input type="month" class="form-control" name="month" />
                            </div>
                        </li>

                        <li style="padding-left: 15px;">
                            <button type="submit" class="btn btn-info btn-lg" name="search"
                                value="Search">Search</button>
                        </li>



                    </ul>
            </form>
        </div>

        <div class="col-lg-4">
            <?php $user_type = $this->session->userdata('user_type');
                                            if($user_type == 'Administrator' || $user_type == 'Finance'){?>


            <button type="button" style="float: right;" class="btn btn-info btn-lg" data-toggle="modal"
                data-target=".add_user">Add</button>


            <?php }
                                         ?>
        </div>




    </div>
</div>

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



    <div class="main-card mb-12 card">
        <div class="card-body text-center" id="scrollbar_payslip_table">
            <h5 class="card-title"> Salaries for the month of <?php echo $month[0]->month; ?></h5>

            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>Ein</th>
                        <th>Name</th>
                        <th>Title</th>
                        <th>Net Salary</th>
                        <th id="table_id">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                  
                    foreach ($pay_slips as $value):?>
                    <tr>

                        <td><?php echo $value->ein; ?></td>
                        <td><?php echo $value->name; ?></td>
                        <td><?php echo $value->title; ?></td>
                        <td><?php echo $value->net_salary; ?></td>
                        <td>

                            <?php $user_type = $this->session->userdata('user_type');
                                            if( $user_type == 'Administrator'){?>


                            <a class="btn btn-outline-success edit_payslip_data " id="<?php echo $value->id;?>">Edit</a>


                            <a href="<?php echo base_url('admin/payslip_view/'.$value->id.""); ?>"
                                class="btn btn-outline-info" type="submit" name="submit">View</a>

                            <a href="<?php echo base_url('admin/delete_slip_data/'.$value->id.""); ?>"
                                class="btn btn-outline-danger" type="submit" value="Submit" name="submit">Delete</a>



                            <a href="<?php echo base_url('admin/download_pdf/'.$value->id.""); ?>"
                                class="btn btn-outline-primary" type="submit" target="_blank" value="Generate_pdf"
                                name="submit">Generate</a>
                            <?php }
                                         ?>



                            <?php $user_type = $this->session->userdata('user_type');
                                            if( $user_type == 'HR'){?>

                            <a href="<?php echo base_url('admin/payslip_view/'.$value->id.""); ?>"
                                class="btn btn-outline-info" type="submit" name="submit">View</a>

                            <a href="<?php echo base_url('admin/download_pdf/'.$value->id.""); ?>"
                                class="btn btn-outline-primary" type="submit" target="_blank" value="Generate_pdf"
                                name="submit">Generate</a>

                            <?php }
                                         ?>




                            <?php $user_type = $this->session->userdata('user_type');
                                            if( $user_type == 'Finance'){?>

                            <a class="btn btn-outline-success edit_payslip_data " id="<?php echo $value->id;?>">Edit</a>


                            <a href="<?php echo base_url('admin/payslip_view/'.$value->id.""); ?>"
                                class="btn btn-outline-info" type="submit" name="submit">View</a>

                            <a href="<?php echo base_url('admin/download_pdf/'.$value->id.""); ?>"
                                class="btn btn-outline-primary" type="submit" target="_blank" value="Generate_pdf"
                                name="submit">Generate</a>

                            <?php }
                                         ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    </div>


</div>