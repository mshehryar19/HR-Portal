


<div class="post d-flex flex-column-fluid" id="kt_post">
            <!--begin::Container-->
            <div id="kt_content_container" class="container">
                <?php
                            if ($this->session->flashdata("error_msg") != '') {?>
                <div class="alert alert-danger">

                    <?php echo $this->session->flashdata("error_msg");?>
                </div>
                <?php
                            }
                            ?>
                <?php
                            if ($this->session->flashdata("success") != '') {?>
                <div class="alert alert-success">

                    <?php echo $this->session->flashdata("success");?>
                </div>
                <?php
                            }
                            ?>

                <div class="card mt-5 mt-xxl-8">
                    <div class="card-body">
                        <!-- <form class="" novalidate="novalidate" id="kt_modal_create_project_form" method="post"> -->
                        <?php echo form_open("admin/employee_list/".$this->uri->segment(3)."", array('class'=>'', 'id' => 'add_employee', 'novalidate' => 'novalidate', 'enctype' => 'multipart/form-data' ));?>
                        <!--begin::Type-->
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

                                                        <div class="mb-3 row align-items-center">
                                                            <label class="col-sm-5 col-form-label fw-bolder">First
                                                                Name</label>
                                                            <div class="col-sm-7">
                                                                <input type="text" class="form-control" id=""
                                                                    value="<?php echo $employee_data[0]->fst_name; ?>"
                                                                    name="first_name" placeholder="First Name">
                                                            </div>
                                                        </div>


                                                        <div class="mb-3 row align-items-center">
                                                            <label class="col-sm-5 col-form-label fw-bolder">Last
                                                                Name</label>
                                                            <div class="col-sm-7">
                                                                <input type="text" class="form-control" id=""
                                                                    name="last_name" placeholder="Last Name"
                                                                    value="<?php echo $employee_data[0]->lst_name; ?>">
                                                            </div>
                                                        </div>

                                                     




                                                        <div class="mb-3 row align-items-center">
                                                            <label class="col-sm-5 col-form-label fw-bolder">CNIC</label>
                                                            <div class="col-sm-7">
                                                                <input type="text" class="form-control" id="" name="cnic"
                                                                    placeholder="CNIC"
                                                                    value="<?php echo $employee_data[0]->cnic; ?>">
                                                            </div>
                                                        </div>

                                                        <div class="mb-3 row align-items-center">
                                                            <label class="col-sm-5 col-form-label fw-bolder">Date of
                                                                Appointment</label>
                                                            <div class="col-sm-7">
                                                                <input type="date" class="form-control" id=""
                                                                    name="date_of_appointment" placeholder="Date of
                                                                                Appointment" value="<?php echo $employee_data[0]->doa; ?>">
                                                            </div>
                                                        </div>

                                                      

                                                       

                                                        <div class="mb-3 row align-items-center">
                                                            <label class="col-sm-5 col-form-label fw-bolder">Cell
                                                                Phone</label>
                                                            <div class="col-sm-7">
                                                                <input type="tel" class="form-control" id=""
                                                                    name="cell_phone" placeholder="Cell Phone"
                                                                    value="<?php echo $employee_data[0]->mobile_ph; ?>">

                                                            </div>
                                                        </div>

                                                           <div class="mb-3 row align-items-center">
                                                            <label for="inputPassword"
                                                                class="col-sm-5 col-form-label fw-bolder">Probation Period
                                                                </label>
                                                            <div class="col-sm-7">
                                                                <input type="text" class="form-control" id=""
                                                                    name="probation_period" placeholder="Probation Period"
                                                                    value="<?php echo $employee_data[0]->probation_period; ?>">
                                                            </div>


                                                        </div>

                                                        

                                                       







                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>




                                   


                                    <div class="col-sm-6">



                                        <div class="mb-3 row align-items-center ss-item-required">
                                            <label class="col-sm-4 col-form-label fw-bolder">Email</label>
                                            <div class="col-sm-7">
                                                <input type="email" class="form-control" id="" name="email"
                                                    placeholder="Email" value="<?php echo $employee_data[0]->email; ?>">
                                            </div>
                                        </div>


                                        <div class="mb-3 row align-items-center ss-item-required">



                                            <label class="col-sm-4 col-form-label fw-bolder">Designation</label>
                                            <div class="col-sm-7">

                                                <select class="form-select form-select-solid" id="designation"
                                                    data-kt-select2="true" data-placeholder="Select Designation"
                                                    name="designation">

                                                    <?php if (isset($employee_data)) {
                                                                         echo '<option value='.$employee_data[0]->designation.' selected>'.$employee_data[0]->designation.'</option>';
                                                                     } ?>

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
                                            <label class="col-sm-4 col-form-label fw-bolder">Current Status</label>
                                            <div class="col-sm-7">

                                                <select class="form-select" id="current_status"
                                                    data-placeholder="Current Status" name="current_status">

                                                    <option <?php if ($employee_data[0]->current_status == 'Active') {
                                                                         echo 'selected="selected"';
                                                                     } ?>>Active
                                                    </option>
                                                    <option <?php if ($employee_data[0]->current_status == 'In Active') {
                                                                         echo 'selected="selected"';
                                                                     } ?>>Not
                                                        Active
                                                    </option>
                                                    <option <?php if ($employee_data[0]->current_status == 'Probation') {
                                                                         echo 'selected="selected"';
                                                                     } ?>>Probation
                                                    </option>


                                                </select>


                                            </div>
                                        </div>

                                        <div class="mb-3 row align-items-center ss-item-required">
                                            <label class="col-sm-4 col-form-label fw-bolder">Reporting Line</label>
                                            <div class="col-sm-7">
                                                <select class="form-select form-select-solid" data-kt-select2="true"
                                                    data-placeholder="Select Team" name="select_team">
                                                    <!-- <option></option> -->
                                                    <?php foreach ($total_team_leads as $team):?>
                                                                <option value="<?php echo $team->ein; ?>" <?php if($team->ein == $employee_data[0]->reporting) { echo "selected='selected'";} ?>><?php echo $team->name; ?></option>
                                                            <?php endforeach; ?>
                                                 

                                                   
                                                   

                                                </select>


                                            </div>
                                        </div>


                                        <div class="mb-3 row align-items-center ss-item-required">
                                            <label class="col-sm-4 col-form-label fw-bolder">Comment</label>
                                            <div class="col-sm-7">
                                                <textarea class="form-control" name="comment"
                                                    id="exampleFormControlTextarea1"
                                                    rows="3"><?php echo $employee_data[0]->comments; ?></textarea>
                                            </div>
                                        </div>


                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="d-flex justify-content-end">
                            <input type="submit" name="add_employee" id="add_employee" value="Update Employee"
                                class="btn btn-lg btn-primary" data-kt-element="type-next">
                        </div>
                        <?php echo form_close();?>
                    </div>
                </div>
            </div>
        </div>