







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
                <div class="card-body pt-9 pb-0">
                    <!--begin::Details-->
                    <div class="d-flex flex-wrap flex-sm-nowrap mb-6">
                        <!--begin::Image-->
                        <div
                            class="d-flex flex-center flex-shrink-0 bg-light rounded w-100px h-100px w-lg-150px h-lg-150px me-7 mb-4">
                            <img class="mw-50px mw-lg-75px" src="<?php echo base_url('adminfiles/assets/'); ?>images/favicon.png" alt="image" />
                        </div>
                        <!--end::Image-->
                        <!--begin::Wrapper-->
                        <div class="flex-grow-1">
                            <!--begin::Head-->
                            <div class="d-flex justify-content-between align-items-start flex-wrap mb-2">
                                <!--begin::Details-->
                                <div class="d-flex flex-column">
                                    <!--begin::Status-->
                                    <div class="d-flex align-items-center mb-1">
                                        <a href="#"
                                            class="text-gray-800 text-hover-primary fs-2 fw-bolder me-3">Employee List
                                        </a>
                                        <span class="badge badge-light-success me-auto">In
                                            All Emoployees</span>
                                    </div>
                                    <!--end::Status-->
                                    <!--begin::Description-->
                                    <div class="d-flex flex-wrap fw-bold mb-4 fs-5 text-gray-400">
                                        HR employee list</div>
                                    <!--end::Description-->
                                </div>
                                <!--end::Details-->
                                <!--begin::Actions-->
                                <div class="d-flex mb-4">

                                    <a href="#" class="btn btn-sm btn-primary me-3" data-bs-toggle="modal"
                                        data-bs-target="#kt_modal_create_project">Add Employee</a>

                                </div>
                            </div>

                            <div class="d-flex flex-wrap justify-content-start">

                                <div class="d-flex flex-wrap">

                                    <div
                                        class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 me-6 mb-3">

                                        <div class="d-flex align-items-center">
                                            <div class="fs-4 fw-bolder"><?php echo $active_csr; ?>
                                            </div>
                                        </div>

                                        <div class="fw-bold fs-6 text-gray-400">Total CSR</div>

                                    </div>

                                    <div
                                        class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 me-6 mb-3">
                                        <div class="d-flex align-items-center">
                                            <div class="fs-4 fw-bolder"><?php echo $active_support; ?>
                                            </div>
                                        </div>

                                        <div class="fw-bold fs-6 text-gray-400">Support Staff</div>

                                        <!--end::Label-->
                                    </div>
                                    <!--end::Stat-->
                                    <!--begin::Stat-->
                                   
                                    <!--end::Stat-->
                                </div>
                                <!--end::Stats-->
                                <!--begin::Users-->

                                <!--end::Users-->
                            </div>
                            <!--end::Info-->
                        </div>
                        <!--end::Wrapper-->
                    </div>

                </div>
            </div>


            <div class="card mt-5 mt-xxl-8">
                <!--begin::Card head-->
                <div class="card-header card-header-stretch">
                    <!--begin::Title-->
                    <div class="card-title d-flex align-items-center">
                        <!--begin::Svg Icon | path: icons/duotone/Interface/Calendar.svg-->
                        <span class="svg-icon svg-icon-1 svg-icon-primary me-3 lh-0">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none">
                                <path opacity="0.25" fill-rule="evenodd" clip-rule="evenodd"
                                    d="M6 3C6 2.44772 6.44772 2 7 2C7.55228 2 8 2.44772 8 3V4H16V3C16 2.44772 16.4477 2 17 2C17.5523 2 18 2.44772 18 3V4H19C20.6569 4 22 5.34315 22 7V19C22 20.6569 20.6569 22 19 22H5C3.34315 22 2 20.6569 2 19V7C2 5.34315 3.34315 4 5 4H6V3Z"
                                    fill="#191213" />
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M10 12C9.44772 12 9 12.4477 9 13C9 13.5523 9.44772 14 10 14H17C17.5523 14 18 13.5523 18 13C18 12.4477 17.5523 12 17 12H10ZM7 16C6.44772 16 6 16.4477 6 17C6 17.5523 6.44772 18 7 18H13C13.5523 18 14 17.5523 14 17C14 16.4477 13.5523 16 13 16H7Z"
                                    fill="#121319" />
                            </svg>
                        </span>
                        <!--end::Svg Icon-->
                        <h3 class="fw-bolder m-0 text-gray-800">Employee List</h3>
                    </div>
                    <!--end::Title-->
                    <!--begin::Toolbar-->
                    <div class="card-toolbar m-0">
                        <!--begin::Tab nav-->
                        <ul class="nav nav-tabs nav-line-tabs nav-stretch fs-6 border-0 fw-bolder" role="tablist">
                            <li class="nav-item p-4" role="presentation">
                                <a id="kt_activity_today_tab"
                                    class="nav-link justify-content-center text-active-gray-800 active"
                                    data-bs-toggle="tab" role="tab" href="#HR">CSR <span>
                                        (<?php echo $active_csr; ?>)</span></a>
                            </li>
                            <li class="nav-item p-4" role="presentation">
                                <a id="kt_activity_week_tab"
                                    class="nav-link justify-content-center text-active-gray-800" data-bs-toggle="tab"
                                    role="tab" href="#Finance">Active Support Staff (<?php echo $active_support; ?>)</a>
                            </li>
                            <li class="nav-item p-4" role="presentation">
                                <a id="kt_activity_year_tab"
                                    class="nav-link justify-content-center text-active-gray-800" data-bs-toggle="tab"
                                    role="tab" href="#inactive">In Active Staff (<?php echo $inactive_staff; ?>)</a>
                            </li>


                        </ul>
                        <!--end::Tab nav-->
                    </div>
                    <!--end::Toolbar-->
                </div>
                <!--end::Card head-->
                <!--begin::Card body-->
                <div class="card-body">
                    <!--begin::Tab Content-->
                    <div class="tab-content">
                        <!-----------------------------------------------------------------------Active CSR----------------------------------------------------------->






                        <div id="HR" class="card-body p-0 tab-pane fade show active" role="tabpanel"
                            aria-labelledby="kt_activity_today_tab">
                            <div class="d-flex flex-wrap flex-stack pb-7">
                                
                                <!--begin::Controls-->

                                <div class="d-flex flex-wrap my-1">
                                    <!--begin::Tab nav-->
                                    <ul class="nav nav-pills me-6 mb-2 mb-sm-0">
                                        
                                        <li class="nav-item m-0">
                                            <a class="btn btn-sm btn-icon btn-white btn-color-muted btn-active-primary active"
                                                data-bs-toggle="tab" href="#kt_project_users_table_pane">
                                                <!--begin::Svg Icon | path: icons/duotone/Layout/Layout-horizontal.svg-->
                                                <span class="svg-icon svg-icon-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                        xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
                                                        height="24px" viewBox="0 0 24 24" version="1.1">
                                                        <g stroke="none" stroke-width="1" fill="none"
                                                            fill-rule="evenodd">
                                                            <rect x="0" y="0" width="24" height="24" />
                                                            <rect fill="#000000" opacity="0.3" x="4" y="5" width="16"
                                                                height="6" rx="1.5" />
                                                            <rect fill="#000000" x="4" y="13" width="16" height="6"
                                                                rx="1.5" />
                                                        </g>
                                                    </svg>
                                                </span>
                                                <!--end::Svg Icon-->
                                            </a>
                                        </li>
                                    </ul>
                                    <!--end::Tab nav-->
                                  
                                </div>


                                <!--end::Controls-->
                            </div>

                            <div class="tab-content">
                               
                                <!--begin::Tab pane-->

                                <!--end::Tab pane-->
                                <div id="kt_project_users_table_pane" class="tab-pane fade show active">
                                    <!--begin::Card-->
                                    
                                        <!--begin::Card body-->
                                        
                                            <!--begin::Table container-->
                                            <div class="table-responsive">
                                                <!--begin::Table-->
                                                <table id="kt_project_users_table1"
                                                    class="table table-row-bordered table-row-dashed gy-4 align-middle fw-bolder">
                                                    <!--begin::Head-->
                                                    <thead class="fs-7 text-gray-400 text-uppercase">
                                                        <tr>
                                                            <th class="">EIN</th>
                                                            <th class=" px-20">Name</th>
                                                            <th class="">Date Of Appointment</th>
                                                            <th class="">Current Status</th>
                                                            <th class="">Created At</th>
                                                            <th class="">Details</th>
                                                        </tr>
                                                    </thead>
                                                    <!--end::Head-->
                                                    <!--begin::Body-->
                                                    <tbody class="fs-6">


                                                        <?php foreach ($csr_active as $emp):
                                                                            $img = $emp->employee_image;
                                                                
                                                                                if ($img != '') {
                                                                                    $e_image = 'employee_images/'.$img;
                                                                                } else {
                                                                                    $e_image = 'adminfiles/assets/images/favicon.png';
                                                                                }
                                                                            ?>
                                                        <tr>
                                                            <td><?php echo $emp->ein; ?>
                                                            </td>
                                                            <td>
                                                                <!--begin::User-->
                                                                <div class="d-flex align-items-center">
                                                                    <!--begin::Wrapper-->
                                                                    <div class="me-5 position-relative">
                                                                        <!--begin::Avatar-->
                                                                        <div class="symbol symbol-35px symbol-circle">
                                                                            <img alt="Pic"
                                                                                src="<?php echo base_url($e_image); ?>" />
                                                                        </div>
                                                                        <!--end::Avatar-->
                                                                    </div>
                                                                    <!--end::Wrapper-->
                                                                    <!--begin::Info-->
                                                                    <div
                                                                        class="d-flex flex-column justify-content-center">
                                                                        <a href=""
                                                                            class="mb-1 text-gray-800 text-hover-primary">
                                                                            <?php echo $emp->fst_name.' '.$emp->lst_name; ?></a>
                                                                        <div class="fw-bold fs-6 text-gray-400">
                                                                            <?php echo $emp->designation; ?>
                                                                        </div>
                                                                    </div>
                                                                    <!--end::Info-->
                                                                </div>
                                                                <!--end::User-->
                                                            </td>
                                                            <td class="text-center"><?php echo $emp->doa; ?></td>
                                                            
                                                            <td class="text-center">
                                                                <span
                                                                    class="badge badge-light-success fw-bolder px-4 py-3"><?php echo $emp->current_status; ?></span>
                                                            </td>
                                                            <td class="text-center"><?php echo $emp->created_at; ?></td>
                                                            <td class="text-center">
                                                                <a href="<?php echo base_url('admin/edit_employee/'.$emp->ein.''); ?>" class="btn btn-primary btn-sm">View</a>
                                                            </td>
                                                        </tr>
                                                        <?php endforeach; ?>







                                                    </tbody>
                                                </table>

                                                <!--end::Tab pane-->
                                            </div>

                                        

                                    
                                </div>
                            </div>

                        </div>











                        <!-----------------------------------------------------------------------END Active CSR----------------------------------------------------------->

                        <!-----------------------------------------------------------------------Active Support----------------------------------------------------------->

                        <div id="Finance" class="card-body p-0 tab-pane fade show" role="tabpanel"
                            aria-labelledby="kt_activity_today_tab">
                          




                            <div class="tab-content">


                                <!--end::Tab pane-->
                                <div id="kt_project_users_table_pane_1" class="tab-pane fade  show active">
                                    <!--begin::Card-->
                                    
                                        <!--begin::Card body-->
                                        
                                            <!--begin::Table container-->
                                            <div class="table-responsive">
                                                <!--begin::Table-->
                                                <table id="kt_project_users_table2"
                                                    class="table table-row-bordered table-row-dashed gy-4 align-middle fw-bolder">
                                                    <!--begin::Head-->
                                                    <thead class="fs-7 text-gray-400 text-uppercase">
                                                        <tr>
                                                            <th class="text-start">EIN</th>
                                                            <th class="text-start px-20">Name</th>
                                                            <th class="text-start">Date of Appointment</th>
                                                            <th class="text-start">Current Status</th>
                                                            <th class="text-start">Created At</th>
                                                            <th class="text-start">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <!--end::Head-->
                                                    <!--begin::Body-->
                                                    <tbody class="fs-6">
                                                        

                                                        <?php foreach ($support_active as $emp):
                                                                                 $img = $emp->employee_image;
                                                                
                                                                                if ($img != '') {
                                                                                    $e_image = 'employee_images/'.$img;
                                                                                } else {
                                                                                    $e_image = 'adminfiles/assets/images/favicon.png';
                                                                                }

                                                                            ?>
                                                        <tr>
                                                            <td><?php echo $emp->ein; ?>
                                                            </td>
                                                            <td>
                                                                <!--begin::User-->
                                                                <div class="d-flex align-items-center">
                                                                    <!--begin::Wrapper-->
                                                                    <div class="me-5 position-relative">
                                                                        <!--begin::Avatar-->
                                                                        <div class="symbol symbol-35px symbol-circle">
                                                                            <img alt="Pic"
                                                                                src="<?php echo base_url($e_image); ?>" />
                                                                        </div>
                                                                        <!--end::Avatar-->
                                                                    </div>
                                                                    <!--end::Wrapper-->
                                                                    <!--begin::Info-->
                                                                    <div
                                                                        class="d-flex flex-column justify-content-center">
                                                                        <a href=""
                                                                            class="mb-1 text-gray-800 text-hover-primary">
                                                                            <?php echo $emp->fst_name.' '.$emp->lst_name; ?></a>
                                                                        <div class="fw-bold fs-6 text-gray-400">
                                                                            <?php echo $emp->designation; ?>
                                                                        </div>
                                                                    </div>
                                                                    <!--end::Info-->
                                                                </div>
                                                                <!--end::User-->
                                                            </td>

                                                            <td class="text-center"><?php echo $emp->doa; ?>
                                                            </td>


                                                            <td class="text-center">
                                                                <span
                                                                    class="badge badge-light-success fw-bolder px-4 py-3"><?php echo $emp->current_status; ?></span>
                                                            </td>
                                                            <td class="text-center"><?php echo $emp->created_at; ?>
                                                            </td>
                                                            <td class="text-center">
                                                                <a href="<?php echo base_url('admin/edit_employee/'.$emp->ein.''); ?>" class="btn btn-primary btn-sm">View</a>
                                                            </td>
                                                        </tr>
                                                        <?php endforeach; ?>







                                                    </tbody>
                                                </table>

                                                <!--end::Tab pane-->
                                            </div>

                                        

                                    
                                </div>
                            </div>

                        </div>

                        <!-----------------------------------------------------------------------END Active Support  ----------------------------------------------------------->



                        <!--------------------------------------------------- InActive Staff----------------------------------------------------->

                        <div id="inactive" class="card-body p-0 tab-pane fade show" role="tabpanel"
                            aria-labelledby="kt_activity_year_tab">
                          




                            <div class="tab-content">


                                <!--end::Tab pane-->
                                <div id="kt_project_users_table_pane_1" class="tab-pane fade  show active">
                                    <!--begin::Card-->
                                    
                                        <!--begin::Card body-->
                                        
                                            <!--begin::Table container-->
                                            <div class="table-responsive">
                                                <!--begin::Table-->
                                                <table id="kt_project_users_table3"
                                                    class="table table-row-bordered table-row-dashed gy-4 align-middle fw-bolder">
                                                    <!--begin::Head-->
                                                    <thead class="fs-7 text-gray-400 text-uppercase">
                                                        <tr>
                                                            <th class="text-start">EIN</th>
                                                            <th class="text-start px-20">Name</th>
                                                            <th class="text-start">Date of Appointment</th>
                                                            <th class="text-start">Current Status</th>
                                                            <th class="text-start">Created At</th>
                                                            <th class="text-start">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <!--end::Head-->
                                                    <!--begin::Body-->
                                                    <tbody class="fs-6">
                                                        

                                                        <?php foreach ($inactive_emp as $emp):
                                                                                 $img = $emp->employee_image;
                                                                
                                                                                if ($img != '') {
                                                                                    $e_image = 'employee_images/'.$img;
                                                                                } else {
                                                                                    $e_image = 'adminfiles/assets/images/favicon.png';
                                                                                }

                                                                            ?>
                                                        <tr>
                                                            <td><?php echo $emp->ein; ?>
                                                            </td>
                                                            <td>
                                                                <!--begin::User-->
                                                                <div class="d-flex align-items-center">
                                                                    <!--begin::Wrapper-->
                                                                    <div class="me-5 position-relative">
                                                                        <!--begin::Avatar-->
                                                                        <div class="symbol symbol-35px symbol-circle">
                                                                            <img alt="Pic"
                                                                                src="<?php echo base_url($e_image); ?>" />
                                                                        </div>
                                                                        <!--end::Avatar-->
                                                                    </div>
                                                                    <!--end::Wrapper-->
                                                                    <!--begin::Info-->
                                                                    <div
                                                                        class="d-flex flex-column justify-content-center">
                                                                        <a href=""
                                                                            class="mb-1 text-gray-800 text-hover-primary">
                                                                            <?php echo $emp->fst_name.' '.$emp->lst_name; ?></a>
                                                                        <div class="fw-bold fs-6 text-gray-400">
                                                                            <?php echo $emp->designation; ?>
                                                                        </div>
                                                                    </div>
                                                                    <!--end::Info-->
                                                                </div>
                                                                <!--end::User-->
                                                            </td>

                                                            <td class="text-center"><?php echo $emp->doa; ?>
                                                            </td>


                                                            <td class="text-center">
                                                                <span
                                                                    class="badge badge-light-success fw-bolder px-4 py-3"><?php echo $emp->current_status; ?></span>
                                                            </td>
                                                            <td class="text-center"><?php echo $emp->created_at; ?>
                                                            </td>
                                                            <td class="text-center">
                                                                <a href="<?php echo base_url('admin/edit_employee/'.$emp->ein.''); ?>" class="btn btn-primary btn-sm">View</a>
                                                            </td>
                                                        </tr>
                                                        <?php endforeach; ?>







                                                    </tbody>
                                                </table>

                                                <!--end::Tab pane-->
                                            </div>

                                        

                                    
                                </div>
                            </div>

                        </div>

                        <!-----------------------------------------------------------------------END InActive Staff  ----------------------------------------------------------->










                    </div>
                </div>
            </div>



</div>

<div class="modal fade" id="kt_modal_create_project"  aria-hidden="true">
    <!--begin::Modal dialog-->
    <div class="modal-dialog modal-dialog-centered modal-xl p-9">
        <!--begin::Modal content-->
        <div class="modal-content rounded border border-dark border-2">
            <!--begin::Modal header-->
            <div class="modal-header border-bottom-2 border-dark">
                <!--begin::Modal title-->
                <div class="text-center"></div>
                <h2 class="fs-1 fw-bolder text-primary">ADD EMPLOYEE</h2>
                <!--end::Modal title-->
                <!--begin::Close-->
                <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                    <!--begin::Svg Icon | path: icons/duotone/Navigation/Close.svg-->
                    <span class="svg-icon svg-icon-1">
                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
                            height="24px" viewBox="0 0 24 24" version="1.1">
                            <g transform="translate(12.000000, 12.000000) rotate(-45.000000) translate(-12.000000, -12.000000) translate(4.000000, 4.000000)"
                                fill="#000000">
                                <rect fill="#000000" x="0" y="7" width="16" height="2" rx="1" />
                                <rect fill="#000000" opacity="0.5"
                                    transform="translate(8.000000, 8.000000) rotate(-270.000000) translate(-8.000000, -8.000000)"
                                    x="0" y="7" width="16" height="2" rx="1" />
                            </g>
                        </svg>
                    </span>
                    <!--end::Svg Icon-->
                </div>
                <!--end::Close-->
            </div>
            <!--end::Modal header-->
            <!--begin::Modal body-->
            <div class="modal-body scroll-y m-5">
                <!--begin::Stepper-->
                <div class="stepper stepper-links d-flex flex-column" id="kt_modal_create_project_stepper">
                    <!--begin::Container-->
                    <div class="container">
                        <!--begin::Nav-->
                        
                        <!--begin::Form-->

                        <!--begin::Type-->
                        <?php echo form_open("admin/employee_list", array('class'=>'', 'id' => 'add_employee', 'novalidate' => 'novalidate', 'enctype' => 'multipart/form-data' ));?>
                        <div class="current" data-kt-stepper-element="content">
                            <!--begin::Wrapper-->
                            <div class="w-100">
                                <!--begin::Heading-->
                                <div class="row">

                                    <div class="col-sm-6">

                                        <div class="tab-content" id="myTabContent">
                                            <div class="tab-pane fade show active" id="home" role="tabpanel"
                                                aria-labelledby="home-tab">

                                                <div class="row register-form">
                                                    <div class="col-sm">

                                                        <div class="mb-3 row align-items-center ss-item-required">
                                                            <label class="col-sm-5 col-form-label fw-bolder">First
                                                                Name</label>
                                                            <div class="col-sm-7">

                                                                <input type="text" class="form-control clschk" id="first_name"
                                                                    name="first_name" placeholder="First Name">
                                                            </div>
                                                        </div>


                                                        <div class="mb-3 row align-items-center ss-item-required">
                                                            <label class="col-sm-5 col-form-label fw-bolder">Last
                                                                Name</label>
                                                            <div class="col-sm-7">
                                                                <input type="text" class="form-control clschk" id="last_name"
                                                                    name="last_name" placeholder="Last Name">
                                                            </div>
                                                        </div>

                                                       


                                                        <div class="mb-3 row align-items-center ss-item-required">
                                                            <label class="col-sm-5 col-form-label fw-bolder">CNIC</label>
                                                            <div class="col-sm-7">
                                                                <input type="text" class="form-control clschk"
                                                                    data-inputmask="'mask': '99999-9999999-9'" id="cnic"
                                                                    name="cnic" placeholder="CNIC">
                                                            </div>
                                                        </div>

                                                        <div class="mb-3 row align-items-center ss-item-required">
                                                            <label class="col-sm-5 col-form-label fw-bolder">Date of Appointment</label>
                                                            <div class="col-sm-7">
                                                                <input type="date" class="form-control check_dop clschk" id="" name="date_of_appointment" placeholder="Date of Appointment">
                                                            </div>
                                                        </div>
                                                        <span class="show_dop"></span>

                                                        

                                                        <div class="mb-3 row align-items-center ss-item-required">
                                                            <label class="col-sm-5 col-form-label fw-bolder">Cell Phone</label>
                                                            <div class="col-sm-7">
                                                                <input type="tel" class="form-control clschk" id=""
                                                                    name="cell_phone" placeholder="Cell Phone">

                                                            </div>
                                                        </div>

                                                        <div class="mb-3 row align-items-center ss-item-required">
                                                            <label class="col-sm-5 col-form-label fw-bolder">Email</label>
                                                            <div class="col-sm-7">
                                                                <input type="email" class="form-control clschk" id=""
                                                                    name="email" placeholder="Email">

                                                            </div>
                                                        </div>

                                                         

                                                         <div class="mb-3 row align-items-center ss-item-required">
                                                            <label for="inputPassword"
                                                                class="col-sm-5 col-form-label fw-bolder">Probation Period</label>
                                                            <div class="col-sm-7">
                                                                <input type="text" class="form-control clschk" id="probation_period"
                                                                    name="probation_period"
                                                                    placeholder="Probation Period Days">
                                                            </div>


                                                        </div>

                                                        








                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>




                                    







                                    <div class="col-sm-6">



                                        <div class="mb-3 row align-items-center ss-item-required">
                                            <label class="col-sm-4 col-form-label fw-bolder">Company Email</label>
                                            <div class="col-sm-7">
                                                <input type="email" class="form-control clschk" id="" name="company_email"
                                                    placeholder="Company Email">
                                            </div>
                                        </div>


                                        <div class="mb-3 row align-items-center ss-item-required">



                                            <label class="col-sm-4 col-form-label fw-bolder">Designation</label>
                                            <div class="col-sm-7">
                                                <select class="form-select form-select-solid" id="designation" data-kt-select2="true"
                                                    data-placeholder="Select Designation" name="designation">
                                                        <option></option>
                                                        <option value="Admin Manager">Admin Manager</option>
                                                        <option value="Assistant Manager Dialer">Assistant Manager Dialer</option>
                                                        <option value="Assistant Operations Manager">Assistant Operations Manager</option>
                                                        <option value="Associate Executive">Associate Executive</option>
                                                        <option value="Business Development Executive">Business Development Executive</option>
                                                        <option value="Closer">Closer</option>
                                                        <option value="Company Physician">Company Physician</option>
                                                        <option value="CSR">CSR</option>
                                                        <option value="Dialer Administrator">Dialer Administrator</option>
                                                        <option value="Director">Director</option>
                                                        <option value="Director Talent Acquisition and Development">Director Talent Acquisition and Development</option>
                                                        <option value="Director HR & Training">Director HR & Training</option>
                                                        <option value="Director Operations">Director Operations</option>
                                                        <option value="Director Business Strategy and Success">Director Business Strategy and Success</option>
                                                        <option value="Director IT and Development">Director IT and Development</option>
                                                        <option value="Finance Executive">Finance Executive</option>
                                                        <option value="Finance Manager">Finance Manager</option>
                                                        <option value="Graphic Designer">Graphic Designer</option>
                                                        <option value="HR Executive">HR Executive</option>
                                                        <option value="HR Manager">HR Manager</option>
                                                        <option value="In House Legal Counsel">In House Legal Counsel</option>
                                                        <option value="Industrial Psychologist">Industrial Psychologist</option>
                                                        <option value="Intern">Intern</option>
                                                        <option value="IT & Development Manager">IT & Development Manager</option>
                                                        <option value="IT Manager">IT Manager</option>
                                                        <option value="Janitor">Janitor</option>
                                                        <option value="Junior Software Engineer">Junior Software Engineer</option>
                                                        <option value="Manager Client Relation">Manager Client Relation</option>
                                                        <option value="Manager Software Development">Manager Software Development</option>
                                                        <option value="Managing Director">Managing Director</option>
                                                        <option value="Network Administrator">Network Administrator</option>
                                                        <option value="Office Assistant">Office Assistant</option>
                                                        <option value="Operations Manager">Operations Manager</option>
                                                        <option value="Operations TeamLead">Operations TeamLead</option>
                                                        <option value="Project Manager">Project Manager</option>
                                                        <option value="QA Executive">QA Executive</option>
                                                        <option value="Security Supervisor">Security Supervisor</option>
                                                        <option value="Senior Operations Manager">Senior Operations Manager</option>
                                                        <option value="SEO">SEO</option>
                                                        <option value="Social Media coordinator">Social Media coordinator</option>
                                                        <option value="Software Engineer">Software Engineer</option>
                                                        <option value="Solar-QAExecutive">Solar QA Executive</option>
                                                        <option value="Support Executive">Support Executive</option>
                                                        <option value="System & Support Executive">System &amp; Support Executive</option>
                                                        <option value="Team Lead">Team Lead</option>
                                                        <option value="Trainee">Trainee</option>
                                                        <option value="Trainer">Trainer</option>
                                                        <option value="Training Manager">Training Manager</option>
                                                        <option value="Other">Other</option>

                                                </select>

                                                

                                            </div>
                                        </div>

                                        <div class="mb-3 row align-items-center ss-item-required">
                                            <label class="col-sm-4 col-form-label fw-bolder">Access Level</label>
                                            <div class="col-sm-7">
                                                <select class="form-select form-select-solid acl" data-kt-select2="true"
                                                    data-placeholder="Select Access Level" aria-label="Default select example"
                                                    name="access_level">
                                                    <option></option>
                                                    <option>Administrator</option>
                                                    <option>CSR</option>
                                                    <option>Director</option>
                                                    <option>Finance</option>
                                                    <option>HR</option>
                                                    <option>LMS-Manager</option>
                                                    <option>LMS-TeamLead</option>
                                                    <option>Support</option>
                                                    <option>Support-Manager</option>

                                                </select>

                                            </div>
                                        </div>

                                        <div class="mb-3 row align-items-center ss-item-required">
                                            <label class="col-sm-4 col-form-label fw-bolder">Current Status</label>
                                            <div class="col-sm-7">
                                                <select class="form-select"
                                                    data-placeholder="Current Status" name="current_status">

                                                    <option>Active</option>
                                                    <option>Not Active</option>
                                                    <option>Probation</option>

                                                </select>

                                                
                                            </div>
                                        </div>

                                      

                                        <div class="mb-3 row align-items-center ss-item-required">
                                            <!--begin::Label-->
                                            <label class="col-sm-4 col-form-label fw-bolder">Reporting Line:</label>
                                            <!--end::Label-->
                                            <!--begin::Input-->
                                            <div class="col-sm-7">
                                                <select class="form-select form-select-solid" data-kt-select2="true"
                                                    data-placeholder="Select Team" name="select_team">
                                                    <option></option>
                                                    <?php foreach ($operations_team_lead as $TeamLead):?>
                                                    <option value="<?php echo $TeamLead->ein; ?>">
                                                        <?php echo $TeamLead->fst_name.' '.$TeamLead->lst_name; ?>
                                                    </option>
                                                    <?php endforeach; ?>

                                                </select>
                                            </div>
                                            <!--end::Input-->
                                        </div>
                                       




                                        <div class="mb-3 row align-items-center ss-item-required">
                                            <label class="col-sm-4 col-form-label fw-bolder">Comment</label>
                                            <div class="col-sm-7">
                                                <textarea class="form-control" name="comment"
                                                    id="exampleFormControlTextarea1" rows="3"></textarea>
                                            </div>
                                        </div>

                                        <hr>

                                       




                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end">
                    <input type="submit" name="add_employee" id="add_employee" value="Add Employee"
                        class="btn btn-lg btn-primary" data-kt-element="type-next">

                </div>
                <!--end::Actions-->
            </div>
            <!--end::Wrapper-->
        </div>




        <script type="text/javascript">
            $(document).ready(function () {
        $.validator.addClassRules({
    
        clschk:{
            cRequired: true,
            //cmaxlength: 2
        },
        submitHandler: function (form) { // for demo
            alert('valid form submitted'); // for demo
            return false; // for demo
        }
           
                 
            });
            
          $('#add_employee').validate();
            
        $.validator.addMethod("cRequired", $.validator.methods.required,
           "<span style='color: red;''>This Feild is Required</span>");
           
        // $.validator.addMethod("cmaxlength", $.validator.methods.maxlength,
        //    "You must check at least 1 box");

        });




        </script>