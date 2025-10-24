<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta http-equiv="Content-Language" content="en">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <!-- <title>FSC || Clients Dashboard</title> -->
    <title><?php echo $title?></title>
    <meta name="viewport"
        content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, shrink-to-fit=no" />
    <meta name="msapplication-tap-highlight" content="no">

 

    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.css">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.13.0/css/all.min.css">
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/pixeden-stroke-7-icon@1.2.3/pe-icon-7-stroke/dist/pe-icon-7-stroke.min.css">

    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-9aIt2nRpC12Uk9gS9baDl411NQApFmC26EwAOH8WgZl5MYYxFfc+NcPb1dKGj7Sk" crossorigin="anonymous">
    <link href="<?php echo base_url(); ?>adminfiles/assets/css/main.css" rel="stylesheet">
    <link href="<?php echo base_url(); ?>adminfiles/assets/css/style.bundle.css" rel="stylesheet">
    <link href="<?php echo base_url(); ?>adminfiles/assets/css/style.bundle.rtl.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
    


    <script src="https://cdn.ckeditor.com/4.9.2/standard/ckeditor.js"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" /> 

    
    

     

    

   

    <style type="text/css">
    #date_picker {
        display: inline-flex;
        padding-left: 15px;
    }

    #date_picker li {
        display: inline;
    }
    </style>
</head>



<body>
    <div class="app-container  body-tabs-shadow fixed-sidebar fixed-header closed-sidebar" id="main_bg">
        <div class="app-header header-shadow">
            <div class="app-header__logo">
                <div class="logo-src"></div>
                <div class="header__pane ml-auto">
                    <div>
                        <button type="button" class="hamburger close-sidebar-btn hamburger--elastic"
                            data-class="closed-sidebar">
                            <span class="hamburger-box">
                                <span class="hamburger-inner"></span>
                            </span>
                        </button>
                    </div>
                </div>
            </div>
            <div class="app-header__mobile-menu">
                <div>
                    <button type="button" class="hamburger hamburger--elastic mobile-toggle-nav">
                        <span class="hamburger-box">
                            <span class="hamburger-inner"></span>
                        </span>
                    </button>
                </div>
            </div>
            <div class="app-header__menu">
                <span>
                    <button type="button"
                        class="btn-icon btn-icon-only btn btn-primary btn-sm mobile-toggle-header-nav">
                        <span class="btn-icon-wrapper">
                            <i class="fa fa-ellipsis-v fa-w-6"></i>
                        </span>
                    </button>
                </span>
            </div>
            <div class="app-header__content">
                <div class="app-header-left">

                    <ul class="header-menu nav">

                        <?php 
                        $user_type = $this->session->userdata('user_type');
                        if($user_type == 'Administrator' || $user_type == 'HR'){ ?>
                        <li class="btn-group nav-item">
                            <a href="<?php echo base_url(); ?>admin/pay_slip" class="nav-link">
                                <i class="px-1 fa-solid fa fa-receipt"></i>
                                Pay Slip
                            </a>
                        </li>
                        <?php } ?>

                        <?php 
                        $user_type = $this->session->userdata('user_type');
                        if($user_type == 'Administrator' || $user_type == 'HR'){ ?>
                        <li class="nav-item">
                            <a href="<?php echo base_url(); ?>admin/users" class="nav-link">
                                <i class="px-1 fa-regular fa fa-user"></i>
                                Users
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?php echo base_url(); ?>admin/employee_list" class="nav-link">
                                <i class="px-1 fa-regular fa fa-user"></i>
                                Employee List
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?php echo base_url(); ?>admin/upload_file" class="nav-link">
                                <i class="px-1 fa-solid fa fa-upload"></i>
                                Upload File
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?php echo base_url(); ?>admin/leave_list_all" class="nav-link">
                                <i class="px-1 fa-solid fa fa-list"></i>
                                Leave List All
                            </a>
                        </li>
                        
                        <?php } ?>


                        
                        <?php 
                        $ein = $this->session->userdata('ein');
                        $user_type = $this->session->userdata('user_type');
                        if($user_type == 'Administrator' || $user_type == 'HR' || $ein == '795402'){ ?>
                        
                        <li class="nav-item">
                            <a href="<?php echo base_url(); ?>admin/feedback" class="nav-link">
                                <i class="px-1 fa-solid fa fa-list"></i>
                                Feedback
                            </a>
                        </li>
                        <?php } ?>


                        <?php 
                        $user_type = $this->session->userdata('user_type');
                        if($user_type == 'Administrator' || $user_type == 'HR' || $user_type == 'LMS-TeamLead' || $user_type == 'LMS-Manager' || $user_type == 'Support-Manager' || $user_type == 'QAManager'){ ?>
                        <li class="nav-item">
                            <a href="<?php echo base_url(); ?>admin/leaves_request" class="nav-link">
                                <i class="px-1 fa-solid fa fa-hand"></i>
                                Leaves Request
                            </a>
                        </li>
                        <?php } ?>
                        <?php 
                         $ein = $this->session->userdata('ein');
                        $user_type = $this->session->userdata('user_type');
                        if($user_type == 'LMS-Manager' && $ein == '550603' || $ein == '124305')
                            { ?>
                        <li class="nav-item">
                            <a href="<?php echo base_url(); ?>admin/leave_list_all_csr" class="nav-link">
                                <i class="px-1 fa-solid fa fa-hand"></i>
                                All CSR's Leaves
                            </a>
                        </li>
                        <?php } ?>
                        <li class="nav-item">
                            <a href="<?php echo base_url(); ?>admin/apply_leave" class="nav-link">
                                <i class="px-1 fa-solid fa fa-book"></i>
                                Apply Leave
                            </a>
                        </li>


                    </ul>
                </div>
                <div class="app-header-right">
                    <div class="header-btn-lg pr-0">
                        <div class="widget-content p-0">
                            <div class="widget-content-wrapper">
                                <div class="widget-content-left">
                                    <div class="btn-group">
                                        <a data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                                            class="p-0 btn">
                                            <img width="42" class="rounded-circle"
                                                src="<?php echo base_url(); ?>adminfiles/assets/images/3d-logo.png"
                                                alt="">
                                            <i class="fa fa-angle-down ml-2 opacity-8"></i>
                                        </a>

                                        <div tabindex="-1" role="menu" aria-hidden="true"
                                            class="dropdown-menu dropdown-menu-right">
                                            <button type="button" tabindex="0" class="dropdown-item text-danger"><a
                                                    href="<?php echo base_url(); ?>admin/logout">
                                                    Logout
                                                </a></button>
                                        </div>
                                    </div>
                                </div>
                                <div class="widget-content-left  ml-3 header-user-info">
                                    <div class="widget-heading">
                                        <?php echo $this->session->userdata('username'); ?>
                                    </div>
                                    <div class="widget-subheading">
                                        <?php echo $this->session->userdata('user_type'); ?>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="app-main">


            <?php include('admin_sidebar.php') ?>

            <div class="app-main__outer">


                <?php if(isset($view_files))

            $this->load->view($view_module.'/'.$view_files);

            ?>

            </div>
            <!-- <script src="https://maps.google.com/maps/api/js?sensor=true"></script> -->
        </div>
    </div>



    <!-- ///// new portal /// -->
    
     
    <!-- ///// new portal /// -->

    <script type="text/javascript" src="https://cdn.jsdelivr.net/jquery/latest/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
    
    <script src="https://code.jquery.com/jquery-3.5.1.js"
        integrity="sha256-QWo7LDvxbWT2tbbQ97B53yJnYU3WhH/C8ycbRAkjPDc=" crossorigin="anonymous"></script>
    <script src="https://s3-us-west-2.amazonaws.com/s.cdpn.io/3/jquery.inputmask.bundle.js"></script>
        <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.js">
    </script>

    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"
        integrity="sha384-OgVRvuATP1z7JjHLkuOU7Xw704+h835Lr+6QL9UvYjZE3Ipu6Tp75j7Bh/kR0JKI" crossorigin="anonymous">
    </script>

     <script type="text/javascript"
        src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.1/jquery.validate.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

    
    <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

    <script type="text/javascript" src="<?php echo base_url(); ?>adminfiles/assets/scripts/main.js"></script>


    <!-- <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery-ajaxy/1.6.1/scripts/jquery.ajaxy.min.js"></script> -->



    <script type="text/javascript">
    //////////// Add user DropDown //////////////////
    $(document).on('change', '#select_client', function() {

        var select_client = $('#select_client').val();
        // alert(select_client);
        if (select_client != '') {
            $.ajax({
                url: '<?php echo base_url();?>admin/fetch_select_client',
                method: 'post',
                data: {
                    select_client: select_client
                },
                success: function(data) {
                    // alert(data);
                    $('#lo').html(data);

                }

            })

        }


    });

    ///////////// END add User DropDown ////////////
    // edit user
    $(document).on('click', '.edit_user', function() {

        var id = $(this).attr('id');
        // alert (id);
        $.ajax({
            url: "<?php echo base_url(). 'admin/fetch_user'?>",
            method: 'post',
            data: {
                id: id
            },
            dataType: 'json',
            success: function(data) {
                $.each(data, function(key, value) {
                    id = value.id;
                    ein = value.ein
                    username = value.username;
                    email = value.email;
                    access_level = value.user_type

                })
                $('#update_user_id').val(id);
                // $('#ein').val(ein).prop('readonly', 'true');
                $('#update_update_ein').val(ein);
                $('#update_username').val(username);
                $('#update_email').val(email);
                $('#update_access_level').val(access_level);


                // $('#submit').val('Update');
                $('#update_modal').modal('show');



            }

        })



    });

    // $(document).on('click', '.edit_user', function() {

    //     var id = $(this).attr('id');
    //     $.ajax({
    //         url: "<?php echo base_url(). 'admin/fetch_user'?>",
    //         method: 'post',
    //         data: {
    //             id: id
    //         },
    //         dataType: 'json',
    //         success: function(data) {
    //             $.each(data, function(key, value) {
    //                 id = value.id;
    //                 ein = value.ein
    //                 username = value.username;
    //                 email = value.email;
    //                 access_level = value.user_type

    //             })
    //             $('#user_id').val(id);
    //             $('#ein').val(ein).prop('readonly', 'true');
    //             $('#update_ein').val(ein);
    //             $('#username').val(username);
    //             $('#email').val(email);
    //             $('#access_level').val(access_level);


    //             $('#submit').val('Update');
    //             $('#myModal_user').modal('show');



    //         }

    //     })



    // });

    //////////// Block user //////////////////
    $(document).on('click', '.block_user', function() {

        var id = $(this).attr('id');
        // alert(id);
        var status = $(this).data('status');

        if (confirm('Are you sure you want to ' + status + '?')) {
            $.ajax({
                url: '<?php echo base_url('admin/block_unblock_user');?>',
                method: 'post',
                data: {
                    id: id,
                    status: status
                },
                success: function(data) {
                    alert(data)
                    location.reload();

                }

            })

        } else {
            return false;
        }



    });
    //////////// END Block user //////////////////

    //////////// Delete user //////////////////
    $(document).on('click', '.delete_user', function() {

        var id = $(this).attr('id');
        // alert(id);
        var status = $(this).data('status');

        if (confirm('Are you sure you want to Delete this user?')) {
            $.ajax({
                url: '<?php echo base_url('admin/delete_user');?>',
                method: 'post',
                data: {
                    id: id,
                    
                },
                success: function(data) {
                    // alert(data)
                    location.reload();

                }

            })

        } else {
            return false;
        }



    });
    //////////// END Delete user //////////////////


    //////////// EDIT SLIP DATA //////////////////


    $(document).on('click', '.edit_payslip_data', function() {
        var id = $(this).attr('id');
        $.ajax({
            url: "<?php echo base_url(). 'admin/fetch_slip_data'?>",
            method: 'post',
            data: {
                id: id
            },
            dataType: 'json',
            success: function(data) {
                $.each(data, function(key, value) {

                    $('#userid').val(value.id);
                    $('#name').val(value.name);
                    $('#tittle').val(value.title);
                    $('#basic_salar').val(value.basic_salary);
                    $('#other_deduct').val(value.other_deductions);
                    $('#total_working_day').val(value.total_working_days);
                    $('#absent').val(value.absents);
                    $('#leave').val(value.leaves);
                    $('#regularr').val(value.regular);
                    $('#performance_bonu').val(value.performance_bonus);
                    $('#attendance_bonu').val(value.attendance_bonus);
                    $('#extra_deduct').val(value.extra_deductions);
                    $('#income_tax_deduc').val(value.income_tax_deduction);
                    $('#extrfield1').val(value.extrafield1);
                    $('#extrfield2').val(value.extrafield2);
                    $('#extrfield3').val(value.extrafield3);
                    $('#net_salar').val(value.net_salary);



                    $('#submit').val('Update');
                    $('#edit_modal').modal('show');
                });


                calculateNetSalary();
                $('#basic_salar, #performance_bonu, #attendance_bonu, #other_deduct, #extra_deduct, #income_tax_deduc, #extrfield1, #extrfield2, #extrfield3')
                    .on('input', calculateNetSalary);
            }
        });
    });




    function calculateNetSalary() {
        let basic_salary = parseFloat($('#basic_salar').val()) || 0;
        let performance_bonus = parseFloat($('#performance_bonu').val()) || 0;
        let attendance_bonus = parseFloat($('#attendance_bonu').val()) || 0;


        let other_deductions = parseFloat($('#other_deduct').val()) || 0;
        let extra_deductions = parseFloat($('#extra_deduct').val()) || 0;
        let income_tax_deduction = parseFloat($('#income_tax_deduc').val()) || 0;


        let extrafield1 = parseFloat($('#extrfield1').val()) || 0;
        let extrafield2 = parseFloat($('#extrfield2').val()) || 0;
        let extrafield3 = parseFloat($('#extrfield3').val()) || 0;

        let total_deductions = other_deductions + extra_deductions + income_tax_deduction;


        if (extrafield1 < 0) {
            total_deductions += Math.abs(extrafield1);
        } else {
            total_deductions -= extrafield1;
        }

        if (extrafield2 < 0) {
            total_deductions += Math.abs(extrafield2);
        } else {
            total_deductions -= extrafield2;
        }

        if (extrafield3 < 0) {
            total_deductions += Math.abs(extrafield3);
        } else {
            total_deductions -= extrafield3;
        }


        let net_salary = (basic_salary + performance_bonus + attendance_bonus) - total_deductions;


        $('#net_salar').val(net_salary.toFixed());


    }




    function calculateSalary() {



        let basic_salary = parseFloat($('#basic_salary').val()) || 0;
        let performance_bonus = parseFloat($('#performance_bonus').val()) || 0;
        let attendance_bonus = parseFloat($('#attendance_bonus').val()) || 0;


        let other_deductions = parseFloat($('#deductions').val()) || 0;

        let extra_deductions = parseFloat($('#extra_deductions').val()) || 0;
        let income_tax_deduction = parseFloat($('#income_tax_deductions').val()) || 0;


        let extrafield1 = parseFloat($('#dynamic_input1').val()) || 0;
        let extrafield2 = parseFloat($('#dynamic_input2').val()) || 0;
        let extrafield3 = parseFloat($('#dynamic_input3').val()) || 0;


        let total_deductions = other_deductions + extra_deductions + income_tax_deduction;


        if (extrafield1 < 0) {
            total_deductions += Math.abs(extrafield1);
        } else {
            total_deductions -= extrafield1;
        }

        if (extrafield2 < 0) {
            total_deductions += Math.abs(extrafield2);
        } else {
            total_deductions -= extrafield2;
        }

        if (extrafield3 < 0) {
            total_deductions += Math.abs(extrafield3);
        } else {
            total_deductions -= extrafield3;
        }


        let net_salary = (basic_salary + performance_bonus + attendance_bonus) - total_deductions;


        $('#add_user').modal('show');
        $('#net_salary').val(net_salary.toFixed());
    }




    $(document).ready(function() {
        var i = 0;

        $('#add').click(function() {
            if (i < 3) {
                i++;

                $('.dynamic_field').append(
                    '<div class="col-md-4" id="dynamic_field' + i + '">' +
                    '<label id="label2" for="ExtraField' + i +
                    '" class="form-label dynamic_fields">ExtraField_' + i +
                    '</label><input type="text" name="extrafield' + i +
                    '" class="form-control input_field2 d-flex" id="dynamic_input' + i +
                    '" onkeyup="calculateSalary()">' +
                    '<a type="button" class="btn_remove" name="remove" id="' + i + '"> X </a></div>'
                );


            }
        });

        $(document).on('click', '.btn_remove', function() {
            var button_id = $(this).attr("id");
            $('#dynamic_field' + button_id).remove();
            i--;


        });


    });





    //////////Data TAble query in Employee List////////////


        $('#kt_project_users_table1').dataTable({
            "pageLength": 50
        });

        $('#kt_project_users_table2').dataTable({
            "pageLength": 50
        });
        $('#kt_project_users_table3').dataTable({
            "pageLength": 50
        });

        //   $(document).ready(function() {
        //     tbl_employee = $('.employee_table').DataTable({
        //         "pageLength": 50,
        //         "processing": true,
        //         "serverSide": true,
        //         "order": [],
        //         "ajax": {
        //             url: "<?php echo base_url() . 'admin/all_employee_list'; ?>",
        //             type: "POST"
        //         },
        //         "columnDefs": [{
        //             "targets": [0, 3, 4],
        //             "orderable": false,
        //         }, ],
        //     });
        // });

        $(function() {

            var start = moment().subtract(29, 'days');
            var end   = moment();

            function cb(start, end) {
                $('input[name="datefilter"]').html(start.format('YYYY-MM-DD') + ' - ' + end.format('YYYY-MM-DD'));
            }

            $('input[name="datefilter"]').daterangepicker({

                // autoUpdateInput: false,

                 locale: {
                        format: 'YYYY-MM-DD',
                        separator: " to ",



                    },

                startDate: start,
                endDate: end,
                ranges: {
                   'Today': [moment(), moment()],
                   'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                   'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                   'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                   'This Month': [moment().startOf('month'), moment().endOf('month')],
                   'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
                }
            }, cb);



            

            cb(start, end);

        });


        ///////////////////////////////////////////////////////////////////////////////

 $(document).ready(function() {
      $('#leave_application1').summernote();
    });


function getWorkingDays(startDate, endDate) {
    var currentDate = new Date(startDate);
    var end = new Date(endDate);
    var workingDays = 0;

    // Loop from start date to end date
    while (currentDate <= end) {
        // Get the day of the week (0 = Sunday, 1 = Monday, ..., 6 = Saturday)
        var dayOfWeek = currentDate.getDay();
        
        // Count only weekdays (Monday to Friday)
        if (dayOfWeek >= 1 && dayOfWeek <= 5) {
            workingDays++;
        }

        // Move to the next day
        currentDate.setDate(currentDate.getDate() + 1);
    }

    return workingDays;
}

$(document).ready(function(){
    $('#datefilter').change(function(){
        // Get the available leave balances (Annual, Casual, Medical)
        var totalAnnualAvailable = parseInt($('#totalAnnual').text());
        var totalCasualAvailable = parseInt($('#totalCasual').text());
        var totalMedicalAvailable = parseInt($('#totalMedical').text());
        
        // Get leave type selected by the user
        var leaveType = $('#leave_type').val();

        var dateRange = $(this).val();
        
        // Split the date range by 'to'
        var dates = dateRange.split(' to ');

        // Initialize validation flag and error message
        var disableSubmit = false;
        var errorMessage = '';

        // If there are exactly two dates
        if (dates.length === 2) {
            var startDate = dates[0].trim();
            var endDate = dates[1].trim();

            // Get the number of working days between the selected dates
            var workingDays = getWorkingDays(startDate, endDate);
            // alert(workingDays); // Debugging line to check working days
            // alert(leaveType); // Debugging line to check leave type

            // Log the number of working days
            // console.log("Total Working Days: " + workingDays);

            // Check the leave type and apply the corresponding validation
            if (leaveType === 'Annual') {
                // For Annual Leave: Check if user is allowed to take more than 5 days (maximum allowed)
                if (workingDays > 5) {
                    errorMessage = 'You are not allowed to select more than 5 working days for annual leave.';
                    disableSubmit = true;
                } else if (workingDays > totalAnnualAvailable) {
                    errorMessage = 'You do not have enough annual leave available.';
                    disableSubmit = true;
                }
            } else if (leaveType === 'Casual' || leaveType === 'Medical') {
                // For Casual or Medical Leave: Check if user can take a maximum of 2 days per month
                if (workingDays > 2) {
                    errorMessage = 'You are not allowed to apply for more than 2 days of casual or medical leave in a month.';
                    disableSubmit = true;
                } else if (workingDays > totalCasualAvailable && leaveType === 'Casual') {
                    errorMessage = 'You do not have enough casual leave available.';
                    disableSubmit = true;
                } else if (workingDays > totalMedicalAvailable && leaveType === 'Medical') {
                    errorMessage = 'You do not have enough medical leave available.';
                    disableSubmit = true;
                }
            } else if (leaveType === "Leave Type") {
               
                    errorMessage = 'Please Select Leave Type First.';
                    disableSubmit = true;
               
            }

            // If there's an error message, show it and disable the submit button
            if (disableSubmit) {
                $('#datefilter').addClass('is-invalid');
                $('#datefilter').next('.invalid-feedback').text(errorMessage);
                $('#submit_leave').prop('disabled', true);  // Disable the submit button
            } else {
                // If no errors, remove invalid class and enable submit button
                $('#datefilter').removeClass('is-invalid').addClass('is-valid');
                $('#datefilter').next('.invalid-feedback').text('');
                $('#submit_leave').prop('disabled', false);  // Enable the submit button
            }
        }
    });
});















        ///////////////////////////////////////////////////////////////////////////////



           $('#leave_app_form').validate({ // initialize the plugin
                rules: {
                    leave_type: {
                        required: true
                        
                    },

                    datefilter: {
                        required: true
                        
                        
                    },

                },
                messages: {
                    leave_type: {
                        required: "<span style='color: red;''>Leave Type Cannot Be Empty!</span>",

                    },

                     datefilter: {
                        required: "<span style='color: red;''>Leave Date Cannot Be Empty!</span>",

                    },

                     


                }
            });

            $('#kt_invoice_form').validate({ // initialize the plugin
                rules: {
                    approval: {
                        required: true
                        
                    },

                    authority_comment: {
                        required: true
                        
                        
                    },

                },
                messages: {
                    approval: {
                        required: "<span style='color: red;''>Leave Approval Cannot Be Empty!</span>",

                    },

                     authority_comment: {
                        required: "<span style='color: red;''>Comments Cannot Be Empty!</span>",

                    },

                     


                }
            });



        //////////End Data TAble query in Employee List////////////



    </script>


</body>

</html>