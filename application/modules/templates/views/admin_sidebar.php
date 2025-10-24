<div class="app-sidebar sidebar-shadow">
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
            <button type="button" class="btn-icon btn-icon-only btn btn-primary btn-sm mobile-toggle-header-nav">
                <span class="btn-icon-wrapper">
                    <i class="fa fa-ellipsis-v fa-w-6"></i>
                </span>
            </button>
        </span>
    </div>
    <div class="scrollbar-sidebar">
        <div class="app-sidebar__inner">
            <ul class="vertical-nav-menu mt-5">
                <!-- <li class="app-sidebar__heading">Dashboards</li> -->
                <?php 
                        $user_type = $this->session->userdata('user_type');
                        if($user_type == 'Administrator' || $user_type == 'HR'){ ?>
                <li>
                    <a href="<?php echo base_url(); ?>admin/users">
                        <i class="metismenu-icon fa-regular fa fa-user">
                        </i>Users
                    </a>
                </li>
                <li>
                    <a href="<?php echo base_url(); ?>admin/employee_list">
                        <i class="metismenu-icon fa-regular fa fa-user">
                        </i>Employee List
                    </a>
                </li>
                <li>
                    <a href="<?php echo base_url(); ?>admin/upload_file">
                        <i class="metismenu-icon fa-regular fa fa-upload">
                        </i>Upload File
                    </a>
                </li>
                <li>
                    <a href="<?php echo base_url(); ?>admin/pay_slip">
                        <i class="metismenu-icon fa-solid fa fa-receipt">
                        </i>Pay Slip
                    </a>
                </li>
                <li>
                    <a href="<?php echo base_url(); ?>admin/leave_list_all">
                        <i class="metismenu-icon fa-solid fa fa-list">
                        </i>Leave List All
                    </a>
                </li>
                
                <?php } ?>
                <?php 
                        $user_type = $this->session->userdata('user_type');
                        if($user_type == 'Administrator' || $user_type == 'HR' || $user_type == 'LMS-TeamLead' || $user_type == 'LMS-Manager' || $user_type == 'QAManager'){ ?>

                        <li>
                            <a href="<?php echo base_url(); ?>admin/leaves_request">
                                <i class="metismenu-icon fa-solid fa fa-receipt">
                                </i>Leaves Request
                            </a>
                        </li>
                <?php } ?>

                <!-- <li>
                    <a href="<?php //echo base_url(); ?>admin/change_password">
                        <i class="metismenu-icon fa-solid fa fa-key">
                        </i>Change Password
                    </a>
                </li> -->
            </ul>
        </div>
    </div>
</div>