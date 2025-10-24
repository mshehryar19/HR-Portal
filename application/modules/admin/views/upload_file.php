<div class="container" style="margin: 30px 0;">




    <form class="form-horizontal form-bordered" action="<?php echo base_url();?>admin/upload_file" method="post"
        enctype="multipart/form-data" id="registrationForm">
        <div class="form-group">
            <div class="col-md-12">
                <h4 style="color: cadetblue;"> <i class="px-1 fa-solid fa fa-upload"></i> Upload File </h4>

            </div>
        </div>
        <div class="wizard-container">

            <input type="file" name="select_file" id="select_file" accept=".xlsx,.csv">

            <button class="btn btn-outline-secondary" type="submit" value="Submit" name="submit"
                style="margin-left: 4px;">Submit</button>


        </div>



    </form>

</div>



<div class="col-lg-12 ">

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
    <div class="card mb-12 card mb-3">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>EIN</th>
                    <th>Name</th>
                    <th>Title</th>
                    <th>Basic Salary</th>
                    <th>Other Deductions</th>
                    <th>Payroll Start Date</th>
                    <th>Payroll End Date</th>
                    <th>Total Working Days</th>
                    <th>Appointment Date</th>
                    <th>Absents</th>
                    <!-- <th>Leaves</th> -->
                    <th>Present Days</th>
                    <th>Performance Bonus</th>
                    <th>Attendance Bonus</th>
                    <th>Extra Deductions</th>
                    <th>Income Tax Deductions</th>
                    <th>Net Salary</th>
                </tr>
            </thead>
        </table>
    </div>

    <div class="main-card mb-12 card">
        <div class=" m-3 " id="scrollbar_upload_file_table">
            <div class="">
                <div class=" text-center">

                    <table class="table table-bordered table-hover">
                        <?php if($uploaded_table != ''){ ?>
                        <thead>
                            <tr>

                                <th class="w-1">No.</th>
                                <th data-hide="phone, tablet">File Name</th>
                                <th data-hide="phone, tablet">Total Records</th>
                                <th data-hide="phone, tablet">Total Accepted Records</th>
                                <th data-hide="phone, tablet">Uploaded By</th>
                                <th data-hide="phone, tablet">Uploaded At</th>
                                <!-- <th data-hide="phone, tablet">Created</th> -->
                                <th data-hide="phone, tablet">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                        $count = 1;
                        foreach ($uploaded_table as $uploaded_data):?>
                            <tr>
                                <td><span class="text-muted"><?php echo $count++; ?></span></td>
                                <td><a href="#" class="text-inherit"><?php echo $uploaded_data->filename; ?></a></td>
                                <td>
                                    <?php echo $uploaded_data->total_records; ?>
                                </td>
                                <td>
                                    <?php echo $uploaded_data->total_records_accepted; ?>
                                </td>
                                <td>
                                    <?php echo $uploaded_data->uploaded_by ?>
                                </td>
                                <td>
                                    <?php echo $uploaded_data->creation_timestamp; ?>
                                </td>


                                <td>


                                    <a href="<?php echo base_url('admin/delete/'.$uploaded_data->uploaded_file_id.""); ?>"
                                        class="btn btn-outline-danger" type="submit" value="Submit"
                                        name="submit">Delete</a>


                                </td>
                                <!--  -->
                            </tr>
                            <?php endforeach; ?>


                        </tbody>
                    </table>



                    <?php } else{ ?>
                    <center>
                        <h3>Please Search through Phone Number</h3>
                    </center>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>