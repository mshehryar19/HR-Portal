<?php
class Admin extends MX_Controller 
{

function __construct() {
parent::__construct();


$this->load->model('mdl_admin');
}

public function index()
{
    $user_type = $this->session->userdata('user_type');
    if($user_type == 'Administrator')
    {



    $data['title'] = "Dashboard";
    $data['view_module'] = "admin";
    $data['view_files'] = "login2";
    $this->load->module("templates");
    $this->templates->admin($data);

    }
    elseif ($user_type == '') {
        redirect('admin/login');
    }
    elseif ($user_type != 'Administrator') {
        redirect('admin/page_not_found');
    }
}


public function employee_list($ein='')
{
    $user_type = $this->session->userdata('user_type');
    if($user_type == 'Administrator' || $user_type == 'HR')
    {

        $submit = $this->input->post('add_employee');

        $this->form_validation->set_rules("first_name", "first name", "required");
        $this->form_validation->set_rules('last_name', 'Last Name', 'trim|required');
        $this->form_validation->set_rules('probation_period', 'probation_period', 'trim|required');
        $this->form_validation->set_rules('date_of_appointment', 'Date of Appointment', 'trim|required');
        $this->form_validation->set_rules('cell_phone', 'Cell Phone', 'trim|required');
        $this->form_validation->set_rules('email', 'email', 'trim|required|valid_email');
        $this->form_validation->set_rules('designation', 'designation', 'trim|required');
        $this->form_validation->set_rules('current_status', 'current_status', 'trim|required');
        if ($submit == 'Add Employee') {
            $this->form_validation->set_rules('cnic', 'CNIC', 'trim|required|is_unique[employee_data.cnic]');
            $this->form_validation->set_rules('company_email', 'Company Email', 'trim|required|is_unique[users.email]');

            if ($this->form_validation->run() === true) {
               

                $cnic1 = $this->input->post('cnic');
                $cnic = $this->getEIN($cnic1);
                $first_name = $this->input->post('first_name');
                $last_name = $this->input->post('last_name');
                $designation = $this->input->post('designation');
                $current_status = $this->input->post('current_status');
                $csr_name = $this->input->post('first_name').' '.$this->input->post('last_name');
                

                 $select_team = $this->input->post('select_team');
                if ($select_team == "") {
                    # code...
                    $team_id = $cnic;
                } else {
                    # code...
                    $team_id = $this->input->post('select_team');
                }
                
                // echo $team_id;
                // exit();

               

                
                $employee_data = array(
                'fst_name'    => $first_name,
                'lst_name'     => $last_name,
                'probation_period'   => $this->input->post('probation_period'),
                'cnic'          => $cnic1,
                'ein'           => $cnic,
                'doa'    => $this->input->post('date_of_appointment'),
                'mobile_ph'   => $this->input->post('cell_phone'),
                'home_ph' => $this->input->post('home_phone'),
                'email'         => $this->input->post('email'),
                'email'         => $this->input->post('company_email'),
                'designation'   => $designation,
                'current_status'   => $current_status,
                'reporting'       => $team_id,
                'comments'       => $this->input->post('comment'),
            );

                     
                   
                    


                $identity = $this->input->post('company_email');
                $company_email = $this->input->post('company_email');
                $group_id = $this->input->post('group_id');

                $get_firstletter = mb_substr($first_name, 0, 1);
                $get_lastname = strtolower($last_name);
                $password = $get_firstletter.$get_lastname.$cnic;

                $additional_data = array(
                'username'  => $this->input->post('first_name').' '.$this->input->post('last_name'),
                'ein'       => $cnic,
                'user_type' => $this->input->post('access_level'),
                'email' => $company_email,
                'password' => md5($password),
                'status' => 'Active',
                );

                $data_ein = get_query_data("SELECT ein FROM users WHERE ein = '" . $additional_data['ein'] . "'");

           
                if(!empty($data_ein) && count($data_ein) > 0){
         
                 $this->session->set_flashdata('error_msg', 'User Already Exist With This Ein');
                         redirect('admin/users');
                }else{
         
                    if($additional_data) {
                        $result = save_data('users', $additional_data);
                                if($result)
                                {
                                    $this->session->set_flashdata('success', 'User Added Successfully');
                                    // redirect('admin/employee_list');
                                }
                                else{
                                    $this->session->set_flashdata('error_msg', 'User Not Added Successfully');
                                    redirect('admin/employee_list');
                                }
                    }
                }

                

                
                // $insert_data = save_data('employee_data', $employee_data);
                $insert_data = save_data('employee_data', $employee_data);
                if ($insert_data) {
                    $this->session->set_flashdata('error_msg', 'Sorry Employee profile is not created due to error.');
                    // $this->logs_lib->activity_logs($name, ''.$name.' Added New Employee', 'Employee');
                    redirect('admin/employee_list');
                } else {
                    $this->session->set_flashdata('success', 'Employee Profile has been Created!');
                    // $this->logs_lib->activity_logs($name, ''.$name.' Tried to add new employee but failed', 'Employee');
                    redirect('admin/employee_list');
                }
            } else {
                $this->session->set_flashdata('error_msg', validation_errors());
                redirect('admin/employee_list');
            }
        }


         if ($submit == 'Update Employee') {
            $this->form_validation->set_rules('cnic', 'CNIC', 'trim|required');
            if ($this->form_validation->run() === true) {
                

                // echo $ein;
                // exit();



                $cnic1 = $this->input->post('cnic');
                // echo $cnic1;
                // exit();
                $cnic = $this->getEIN($cnic1);
                $first_name = $this->input->post('first_name');
                $last_name = $this->input->post('last_name');
                $office = $this->input->post('office');



                $employee_data = array(
                'fst_name'    => $first_name,
                'lst_name'    => $last_name,
                'ein'    => $cnic,
                'probation_period'    => $this->input->post('probation_period'),
                'cnic'    => $cnic1,
                'doa'    => $this->input->post('date_of_appointment'),
                'mobile_ph'    => $this->input->post('cell_phone'),
                'email'    => $this->input->post('email'),
                'designation'    => $this->input->post('designation'),
                'current_status'    => $this->input->post('current_status'),
                'reporting'    => $this->input->post('select_team'),
                'comments'    => $this->input->post('comment'),
            );

                $user_data = array(
                'username'    => $first_name.' '.$last_name,
                'ein'    => $cnic,
                );


               

                if ($new_name == '') {
                    $update_data = update_data_by_where('employee_data', $employee_data, 'ein = '.$ein.'');
                    $update_user = update_data_by_where('users', $user_data, 'ein = '.$ein.'');
                } 


                if ($update_data) {
                    $this->session->set_flashdata('error_msg', 'Sorry Employee profile is not Updated due to error.');
                    redirect('admin/edit_employee/'.$ein.'');
                } else {
                    $this->session->set_flashdata('success', 'Employee Profile has been Updated!');
                    redirect('admin/edit_employee/'.$cnic.'');
                }
            } else {
                $this->session->set_flashdata('error_msg', validation_errors());
                redirect('admin/edit_employee/'.$ein.'');
            }
        }







    $data = [
                    
                    'csr_active'           => $this->home_lib->employee_list_lib(),
                    'support_active'       => get_query_data('SELECT *  FROM employee_data where (current_status = "Active" || current_status = "Probation") and designation != "CSR" and designation != "Drop Out" order by created_at DESC'),
                    'inactive_emp'       => get_query_data('SELECT *  FROM employee_data where (current_status = "In Active" || current_status = "Not Active")  order by created_at DESC'),
                    'all_employee'         => get_query_data('SELECT *  FROM employee_data where current_status != "Active" order by created_at DESC'),
                    'active_support'       =>  get_total('ein', 'employee_data', '(current_status = "Active" || current_status = "Probation") and designation != "CSR" and designation != "Drop Out"'),
                    'active_csr'           =>  get_total('ein', 'employee_data', '(current_status = "Active" || current_status = "Probation") and designation = "CSR"'),
                    'inactive_staff'           =>  get_total('ein', 'employee_data', 'current_status = "In Active" || current_status = "Not Active"'),
                    // 'all_employee_count'   =>  get_total('ein', 'employee_data', 'current_status = "Active"'),

                     'operations_team_lead' =>  get_query_data('SELECT `fst_name`,`lst_name`,`ein` from `employee_data` WHERE (`designation` != "SCSR" AND designation != "CSR" and designation != "Drop Out") and current_status = "Active" order by fst_name ASC'),

                    // 'operations_team_lead' =>  get_query_data('SELECT `first_name`,`last_name`,`team_id` from `tbl_employee_data` WHERE (`designation` = "Director" AND designation = "HR Manager" AND designation = "") order by id DESC'),

                    
                ];

    $data['title'] = "Employee Details";
    $data['view_module'] = "admin";
    $data['view_files'] = "employee_list";
    $this->load->module("templates");
    $this->templates->admin($data);

    }
    elseif ($user_type == '') {
        redirect('admin/login');
    }
    elseif ($user_type != 'Administrator') {
        redirect('admin/page_not_found');
    }
}

public function getEIN($cnic)
    {
        // remove dashes and slice out last 6 characters.
        $ein = substr(str_replace('-', '', $cnic), 7);
        return $ein;
    }





public function page_not_found()
{

    $data['title'] = "404";
    $data['view_module'] = "admin";
    $data['view_files'] = "page_not_found";
    $this->load->module("templates");
    $this->templates->admin($data);

}


//////////////////////  Login start here /////////////////////



public function login()
{


    $this->load->view('admin/login2');

}

public function check_auth()
{
    if($this->session->userdata('user_type') !='')
    {
        $user_type = $this->session->userdata('user_type');

            if ($user_type == 'Finance') {
               $this->session->set_flashdata('error_msg', 'You Are already Logged In.');
               redirect('admin/pay_slip','refresh'); 
            }
            elseif ($user_type == 'Administrator'){
               $this->session->set_flashdata('error_msg', 'You Are already Logged In.');
               redirect('admin/pay_slip','refresh'); 
            }
            elseif ($user_type == 'HR') {
               redirect('admin','pay_slip'); 
            }
            elseif ($user_type == 'LMS-Manager') {
               redirect('admin','leaves_request'); 
            }
            elseif ($user_type == 'LMS-TeamLead') {
               redirect('admin','leaves_request'); 
            }
            elseif ($user_type == 'Support') {
               redirect('admin','apply_leave'); 
            }
            elseif ($user_type == 'Support-Manager') {
               redirect('admin','leaves_request'); 
            }
            elseif ($user_type == 'CSR') {
               redirect('admin','apply_leave'); 
            }

    }
    $submit = $this->input->post('submit');
    if($submit == 'LogIn')
    {
    
        $email = $this->input->post('email');
        $password = $this->input->post('password');
        if($email=="" || $password=="" ){   
            $this->session->set_flashdata('error_msg', 'Username or Password is empty. Please try again!');
            redirect(base_url().'admin/login');    
        }
        
        $user_login = array(
            'email' => $this->input->post('email'),
            'password' => $this->input->post('password')
        );

        
        $this->load->model('mdl_admin');
        $data = $this->mdl_admin->validate_credentials($user_login['email'],$user_login['password']);
        if($data)
        {
            $this->session->set_userdata('id',$data['id']);
            $this->session->set_userdata('ein',$data['ein']);
            $this->session->set_userdata('email',$data['email']);
            $this->session->set_userdata('username',$data['username']);
            $this->session->set_userdata('user_type',$data['user_type']);
            $user_type = $this->session->userdata('user_type');

            if ($user_type == 'Finance') {
               redirect('admin/pay_slip','refresh'); 
            }

            elseif ($user_type == 'Administrator'){
               redirect('admin/pay_slip','refresh'); 
            }
            elseif ($user_type == 'HR'){
               redirect('admin/pay_slip','refresh'); 
            }
            elseif ($user_type == 'LMS-Manager') {
                redirect('admin/leaves_request','refresh'); 
            }
            elseif ($user_type == 'LMS-TeamLead') {
                redirect('admin/leaves_request','refresh'); 
            }
            elseif ($user_type == 'Support') {
                redirect('admin/apply_leave','refresh'); 
            }
            elseif ($user_type == 'Support-Manager') {
                redirect('admin/leaves_request','refresh'); 
            }
            elseif ($user_type == 'CSR') {
                redirect('admin/apply_leave','refresh'); 
            }

            

        }
        else
        {
            $this->session->set_flashdata('error_msg', 'Your login or password is incorrect. Please contact administrator');
            redirect('admin/login');
        }   
    }
    else{
        redirect('admin/login');
    }
}

public function logout()
{
    $this->session->sess_destroy();
      redirect('admin/login', 'refresh');
}




//////////////////////  Login start here /////////////////////




////////////// Administrator Dashboard ////////////////////////

public function add_user()
{
    $user_type = $this->session->userdata('user_type');
    if( $user_type == 'Administrator' || $user_type == 'HR' || $user_type == 'Finance')
    {

        $submit = $this->input->post('submit');
        // echo $submit;
        // exit();

        if($submit == 'Submit'){
            $password = $this->input->post('password');
            $confirm_password = $this->input->post('confirm_password');
            if($password != $confirm_password)
            {
                $this->session->set_flashdata('error_msg', 'Sorry! Password Not Matched. Please Try Again.');
                        redirect('admin/users');
            }
            $this->form_validation->set_rules('email', 'Company Email', 'trim|required|is_unique[users.email]');
       
        $data = array(
            'ein' => $this->input->post('ein'),
            'username' => $this->input->post('username'),
            'email' => $this->input->post('email'),
            'password' => md5($password),
            'user_type' => $this->input->post('access_level'),
            'status' => 'Active',
           
            );

            $data_ein = get_query_data("SELECT ein FROM users WHERE ein = '" . $data['ein'] . "'");

           
            if(!empty($data_ein) && count($data_ein) > 0){
     
             $this->session->set_flashdata('error_msg', 'User Already Exist With This Ein');
                     redirect('admin/users');
            }else{
     
                if($data) {
                    $result = save_data('users', $data);
                            if($result)
                            {
                                $this->session->set_flashdata('success', 'User Added Successfully');
                                redirect('admin/users');
                            }
                            else{
                                $this->session->set_flashdata('error_msg', 'User Not Added Successfully');
                                redirect('admin/users');
                            }
                }
            }
        

        }
        elseif ($submit == 'Update') {
            
                $user_id = $this->input->post('update_ein');
                
                $password = $this->input->post('password');
                $confirm_password = $this->input->post('confirm_password');
            if($password != $confirm_password)
            {
                $this->session->set_flashdata('error_msg', 'Sorry! Password Not Matched. Please Try Again.');
                        redirect('admin/users');
            }

             $where = 'ein = '.$user_id.'';
       
        $data = array(
            'ein' => $this->input->post('update_ein'),
            'username' => $this->input->post('username'),
            'email' => $this->input->post('email'),
            'password' => md5($password),
            'user_type' => $this->input->post('access_level')
            
            );

        // print_r($data);
        // exit();

             if($data){
                    $result = update_data_by_where('users', $data,$where);
                        if($result)
                        {
                             $this->session->set_flashdata('error_msg', 'User Not updated Successfully');
                            redirect('admin/users');
                            
                        }
                        else{
                           $this->session->set_flashdata('success', 'User updated Successfully');
                            redirect('admin/users');
                        }
                    }
               
        }
    


    
    }
    elseif ($user_type == '') {
        redirect('admin/login');
    }
    elseif ($user_type != 'Administrator') {
        redirect('admin/page_not_found');
    }

}



public function users()
{
    $user_type = $this->session->userdata('user_type');
    if( $user_type == 'Administrator' || $user_type == 'HR')
    {
       

  
    $data['user_data'] = get_query_data('SELECT * FROM users order by created_at DESC');
    $data['inactive_employee'] = get_query_data('SELECT * FROM employee_data as ed WHERE NOT EXISTS ( SELECT 1 FROM users as u WHERE ed.EIN = u.EIN ) order by fst_name ASC');
    $data['title'] = 'Users';
    $data['view_module'] = "admin";
    $data['view_files'] = "users";
    $this->load->module("templates");
    $this->templates->admin($data); 
    }

    elseif ($user_type == '') 
    {
        redirect('admin/login');
    }
    elseif ($user_type != 'Administrator') {
        redirect('admin/page_not_found');
    } 
}


public function edit_employee($ein='')
{
    $user_type = $this->session->userdata('user_type');
    if( $user_type == 'Administrator' || $user_type == 'HR')
    {

       

       $data = [

            // 'operations_team_lead' =>  get_query_data('SELECT CONCAT(first_name," ",last_name) as name,`ein` from `tbl_employee_data` WHERE `designation` != "CSR" and ein = "'.$team_id.'" order by id DESC'),
            'employee_data'              => get_query_data('SELECT * FROM employee_data where ein = '.$ein.''),

            'total_team_leads' => get_query_data('SELECT CONCAT(fst_name," ",lst_name) as name,`ein` FROM `employee_data` WHERE `designation` != "CSR" order by fst_name ASC'),


        ];
       

  
    
    $data['title'] = 'Edit Employee';
    $data['view_module'] = "admin";
    $data['view_files'] = "edit_employee";
    $this->load->module("templates");
    $this->templates->admin($data); 
    }

    elseif ($user_type == '') 
    {
        redirect('admin/login');
    }
    elseif ($user_type != 'Administrator') {
        redirect('admin/page_not_found');
    } 
}









////////// Change Passsowrd  Page ///////////////

public function change_password()
{
    $user_type = $this->session->userdata('user_type');
    if($user_type == 'Administrator' || $user_type == 'HR' || $user_type == 'Finance')
    {

        $submit = $this->input->post('submit');
        if($submit == 'Change Password')
        {
            $id = $this->session->userdata('id');
            $old_password = md5($this->input->post('old_password'));
            $new_password = md5($this->input->post('new_password'));
            $confirm_password = md5($this->input->post('confirm_password'));
            $where = 'id = '.$id.'';
            $get_password = select_columns('password','users',$where);
            $user_password = $get_password[0]->password;
            if($user_password == $old_password)
            {
                    if($new_password == $confirm_password){
                        $data = array(
                                'password' => $new_password
                        );
                        update_data_by_where('users',$data,$where);
                        $this->session->set_flashdata('success', 'Password Changed Successfully.');
                        redirect('admin/change_password');
                    }
                    else{
                        $this->session->set_flashdata('error_msg', 'Your New Password is not Matched with Confirm Password. Try Again');
                        redirect('admin/change_password');
                    }
            }
            else{
                $this->session->set_flashdata('error_msg', 'Your Old Password is not Matched. Try Again');
                redirect('admin/change_password');
            }

            // exit();




        }



    $data['title'] = 'Reset Password';
    $data['view_module'] = "admin";
    $data['view_files'] = "change_password";
    $this->load->module("templates");
    $this->templates->admin($data); 
    } 

        elseif ($user_type == '') 
    {
        redirect('admin/login');
    }
    elseif ($user_type != 'Administrator') 
    {
        redirect('admin/page_not_found');
    }
}

////////// END change Password ////////////

/////////  Users ///////////

public function fetch_user()
{
    if($this->session->userdata('user_type') == 'Administrator' || $this->session->userdata('user_type') == 'HR'){
        $id = $this->input->post('id');
     

        $result = get_query_data('SELECT * FROM users WHERE id = '.$id.'');

         echo json_encode($result);
       
    
    }
    elseif ($this->session->userdata('user_type') == '') 
    {
        redirect('admin/login');
    }
    elseif ($this->session->userdata('user_type') == 'Administrator' || $this->session->userdata('user_type') == 'HR' || $this->session->userdata('user_type') == 'Finance') 
    {
        redirect('admin/page_not_found');
    } 
}

public function block_unblock_user()
{
    if($this->session->userdata('user_type') == 'Administrator' || $this->session->userdata('user_type') == 'HR'){
        $id = $this->input->post('id');
        $status = $this->input->post('status');
     
        $data = array(
                    'status' => $status
        );
        $result = update_data('users', $data, $id);

        if($status == 'Block'){
            echo 'User Blocked';
        }
        else{
            echo 'User Active Successfully';
        }
         
    
         //print_r($result);
        //echo $result;
       
    
    }
    elseif ($this->session->userdata('user_type') == '') 
    {
        redirect('admin/login');
    }
    elseif ($this->session->userdata('user_type') == 'Administrator' || $this->session->userdata('user_type') == 'HR' || $this->session->userdata('user_type') == 'Finance') 
    {
        redirect('admin/page_not_found');
    } 
}




public function delete_user()
{

    $ein = $this->input->post('id');
   $status = "In Active";
    
   $delete_data = delete_data_by_where('users', 'ein = ' .$ein.'');
     
        $data = array(
                    'current_status' => $status
        );
        $result = update_data_by_where('employee_data', $data, 'ein = '.$ein.'');


   redirect('admin/users');

    
}






//////////////////////////////// PaySlip Page Start ////////////////////////////////////////////////



    public function pay_slip()
    {
        // echo "i m here";
        // exit();
        if($this->session->userdata('user_type') == 'Administrator' || $this->session->userdata('user_type') == 'HR'){
     
        $search = $this->input->post('search');
        $from_date = $this->input->post('from_date');
        $to_date1 = $this->input->post('to_date');
        $month = $this->input->post('month');
        $monthName = date("F", strtotime($month . "-01"));
        
       
        

        if($to_date1 == '')
        {
        $to_date = date('Y-m-d');
        }
        else{
        $to_date = $to_date1;
        }



        if($search == 'Search'){

            $data = array(
                    'pay_slips' => get_query_data('SELECT * FROM `pay_slips` WHERE MONTHNAME(created_at) ="'.$monthName.'"'),
                    'query_for_download_data_by_date' => 'SELECT * FROM pay_slips WHERE date(created_at) BETWEEN "'.$from_date.'" AND
                    "'.$to_date.'"',
                    'month' => get_query_data('SELECT MONTHNAME(CONCAT("'.$month.'", "-01")) AS month')
                    );


        }
        else{

        $data = array(
                    'pay_slips' => get_query_data('SELECT * FROM `pay_slips` WHERE MONTH(date(created_at)) = MONTH(CURRENT_DATE())'),
                    'query_for_download_data_by_date' => 'SELECT * FROM `pay_slips` WHERE MONTH(date(created_at)) =
                        MONTH(CURRENT_DATE())',
                    'month' => get_query_data('SELECT MONTHNAME(CURDATE()) as month')
                    );


        }




        $data['title'] = "Pay Slip";
        $data['view_module'] = "admin";
        $data['view_files'] = "payslip";
        $this->load->module("templates");
        $this->templates->admin($data);


            }else
            {
                redirect('admin/login');
            }

    }




public function upload_file()
{
   
    $user_type = $this->session->userdata('user_type');
    $username = $this->session->userdata('username');
  

    if($user_type == 'Administrator' || $user_type == 'HR')
    {
        $this->load->library('excel');
        if(isset($_FILES['select_file']['name']))
        {
            $total_record = 0;
            $total_accepted_record = 0;

            $uploaded_file_data = array(
                'filename' => $_FILES['select_file']['name'],
                'uploaded_by' => $username,
                'total_records' => $total_record,
                'total_records_accepted' => $total_accepted_record
            );

            $file_data = get_query_data("SELECT filename FROM payslips_uploaded_file WHERE filename = '" . $uploaded_file_data['filename'] . "'");

           
            if(!empty($file_data) && count($file_data) > 0){
     
             $this->session->set_flashdata('error_msg', 'File Already Exist With This Name');
                     redirect('admin/upload_file');
            }else{
     
             $save_file_data = save_data('payslips_uploaded_file',$uploaded_file_data);
             
            }

            $path = $_FILES['select_file']['tmp_name'];
            $total_rows_failed = 0;
            $total_rows_inserted = 0;

            $object = PHPExcel_IOFactory::load($path);

            foreach($object->getWorksheetIterator() as $worksheet)
            {
                $highestRow = $worksheet->getHighestRow();
                $highestColumn = $worksheet->getHighestColumn();

                for($row=2; $row<=$highestRow; $row++)
                {
                    $ein = $worksheet->getCellByColumnAndRow(0,$row)->getValue();
                    $name = $worksheet->getCellByColumnAndRow(1,$row)->getValue();
                    $title = $worksheet->getCellByColumnAndRow(2,$row)->getValue();
                    $basic_salary = $worksheet->getCellByColumnAndRow(3,$row)->getValue();
                    $other_deductions = $worksheet->getCellByColumnAndRow(4,$row)->getValue();
                    
                    $payroll_start_value = $worksheet->getCellByColumnAndRow(5,$row)->getValue();
                    $payroll_start = date('Y-m-d', strtotime($payroll_start_value)); /// converting time format

                    $payroll_end_value = $worksheet->getCellByColumnAndRow(6,$row)->getValue();
                    $payroll_end = date('Y-m-d', strtotime($payroll_end_value));  /// converting time format

                    $total_working_days = $worksheet->getCellByColumnAndRow(7,$row)->getValue();

                    $doa_value = $worksheet->getCellByColumnAndRow(8,$row)->getValue();
                    $doa = date('Y-m-d', strtotime($doa_value));  ///// converting time format
                   

                    $absents = $worksheet->getCellByColumnAndRow(9,$row)->getValue();
                    // $leaves = $worksheet->getCellByColumnAndRow(10,$row)->getValue();
                    $regular = $worksheet->getCellByColumnAndRow(10,$row)->getValue();
                    $performance_bonus = $worksheet->getCellByColumnAndRow(11,$row)->getValue();
                    $attendance = $worksheet->getCellByColumnAndRow(12,$row)->getValue();
                    $extra_deduction = $worksheet->getCellByColumnAndRow(13,$row)->getValue();
                    $income_tax_deduction = $worksheet->getCellByColumnAndRow(14,$row)->getValue();
                    $net_salary = $worksheet->getCellByColumnAndRow(15,$row)->getValue();

                   

                    $data[] = array(
                        'file_source_id' => $save_file_data,
                        'name' => $name,
                        'ein' => $ein,
                        'title' => $title,
                        'basic_salary' =>  $basic_salary,
                        'other_deductions' =>  $other_deductions,
                        'payroll_start_date' => $payroll_start,
                        'payroll_end_date' => $payroll_end,
                        'total_working_days' => $total_working_days,
                        'doa' => $doa,
                        'absents' => $absents,
                        // 'leaves' => $leaves,
                        'regular' => $regular,
                        'performance_bonus' => $performance_bonus,
                        'attendance_bonus' => $attendance,
                        'extra_deductions' => $extra_deduction,
                        'income_tax_deduction' => $income_tax_deduction,
                        'net_salary' => $net_salary
                    );


                   

                    if ($ein == "")
                    {
                        $total_rows_failed++ ;

                    }else{
                        $total_rows_inserted++ ;
                    }
                }
            }


            $ymd_format = '/^\d{4}-\d{2}-\d{2}$/';

            if (preg_match($ymd_format, $payroll_start) && preg_match($ymd_format, $payroll_end) && preg_match($ymd_format, $doa)) {

                $save_bulk_data = save_bulk_data('pay_slips',$data);
                
                $totalRecordsUploaded = $total_rows_failed + $total_rows_inserted;

                

            } else {
                $this->session->set_flashdata('error_msg', 'One or more Date are not in the format');
                redirect('admin/upload_file');
            }

           
            

        
            $uploaded_file_info = array(
                'file_source_id' => $save_file_data,
                'filename'     => $_FILES['select_file']["name"],
                'uploaded_by' => $username,
                'total_records'  => $totalRecordsUploaded,
                'total_records_accepted'     => $total_rows_inserted
            );
            $save_uploaded_file_info = update_data_by_where('payslips_uploaded_file', $uploaded_file_info, 'uploaded_file_id = '.$save_file_data.'');
           



            if($save_uploaded_file_info){
                $this->session->set_flashdata('error_msg', 'File Upload Failed.');
                
                redirect('admin/upload_file');

            }else{
                $this->session->set_flashdata('success', 'File Uploaded Successfully.');
                redirect('admin/upload_file');
            }

            redirect('admin/pay_slip');
            
        }
    }



    $data['uploaded_table'] = get_query_data('SELECT * FROM `payslips_uploaded_file` ');   
   
    
    $data['title'] = 'Upload File';
    $data['view_module'] = "admin";
    $data['view_files'] = "upload_file";
    $this->load->module("templates");
    $this->templates->admin($data); 
}


public function add_field()
{
$user_type = $this->session->userdata('user_type');
if( $user_type == 'Administrator' || $user_type == 'Finance')
{

$submit = $this->input->post('submit');

if($submit == 'Submit'){

$user_id = $this->input->post('user_id');
$performance_bonus = $this->input->post('performance_bonus');
$basic_salary = $this->input->post('basic_salary');
$attendance_bonus = $this->input->post('attendance_bonus');

$other_deductions = $this->input->post('other_deductions');
$extra_deduction = $this->input->post('extra_deductions');
$income_tax_deduction = $this->input->post('income_tax_deduction');
$extrafield1 = $this->input->post('extrafield1');
$extrafield2 = $this->input->post('extrafield2');
$extrafield3 = $this->input->post('extrafield3');

$total_deductions = ($other_deductions + $extra_deduction + $income_tax_deduction + $extrafield1 + $extrafield2 +
$extrafield3);
$net_salary = ( ($basic_salary + $performance_bonus + $attendance_bonus) - $total_deductions );



$data = array(
    

'name' => $this->input->post('username'),
'ein' => $this->input->post('ein'),
'title' => $this->input->post('title'),
'basic_salary' => $basic_salary,
'other_deductions' => $other_deductions,
'payroll_start_date' => $this->input->post('payroll_start_date'),
'payroll_end_date' => $this->input->post('payroll_end_date'),
'total_working_days' => $this->input->post('total_working_days'),
'doa' => $this->input->post('doa'),
'absents' => $this->input->post('absents'),
// 'leaves' => $this->input->post('leaves'),
'regular' => $this->input->post('regular'),
'performance_bonus' => $performance_bonus,
'attendance_bonus' => $attendance_bonus,
'extra_deductions' => $extra_deduction,
'income_tax_deduction' => $income_tax_deduction,
'net_salary' => $net_salary,
'extrafield1' => $this->input->post('extrafield1'),
'extrafield2' => $this->input->post('extrafield2'),
'extrafield3' => $this->input->post('extrafield3'),


);

$result = save_data('pay_slips', $data);
if($result)
{
$this->session->set_flashdata('success', 'Field Added Successfully');
redirect('admin/pay_slip');
}
else{
$this->session->set_flashdata('error_msg', 'Failed to Added Field');
redirect('admin/pay_slip');
}

}
elseif ($submit == 'Update') {

$user_id = $this->input->post('user_id');




$data = array(
'name' => $this->input->post('username'),
'title' => $this->input->post('title'),
'basic_salary' => $this->input->post('basic_salary'),
'other_deductions' => $this->input->post('other_deductions'),
'total_working_days' => $this->input->post('total_working_days'),
'absents' => $this->input->post('absents'),
// 'leaves' => $this->input->post('leaves'),
'regular' => $this->input->post('regular'),
'performance_bonus' => $this->input->post('performance_bonus'),
'attendance_bonus' => $this->input->post('attendance_bonus'),
'extra_deductions' => $this->input->post('extra_deductions'),
'income_tax_deduction' => $this->input->post('income_tax_deduction'),
'net_salary' => $this->input->post('net_salary'),
'extrafield1' => $this->input->post('extrafield1'),
'extrafield2' => $this->input->post('extrafield2'),
'extrafield3' => $this->input->post('extrafield3')
);



$result = update_data('pay_slips', $data,$user_id);
if($result)
{
$this->session->set_flashdata('success', 'Field Updated Successfully');
redirect('admin/pay_slip');
}
else{
$this->session->set_flashdata('error_msg', 'Field to Update Data');
redirect('admin/pay_slip');
}



}




elseif ($user_type == '') {
redirect('admin/login');
}
elseif ($user_type != 'Administrator') {
redirect('admin/page_not_found');
}

}
}




public function delete($id)
{

    
   $delete_data = delete_data_by_where('uploaded_file', 'uploaded_file_id = ' .$id.'');
   delete_data_by_where('pay_slips', 'file_source_id = ' .$id.'');

   redirect('admin/upload_file');

    
}


public function delete_slip_data($id)
{


$delete_data = delete_data_by_where('pay_slips', 'id = ' .$id.'');


redirect('admin/pay_slip');


}


public function download_pdf($get_id)
{

$where = 'id = "'.$get_id.'"';
$real_id = select_columns('id','pay_slips',$where);
if($get_id == $real_id[0]->id)
{



$this->load->library('Pdf');
$pdfname = date('dmY');
$data = array(
'candidate_name' => get_query_data('SELECT name, created_at FROM pay_slips WHERE id = '.$get_id.''),
'candidate_data' => get_query_data('SELECT * FROM pay_slips WHERE id = '.$get_id.''),
'month' => get_query_data('SELECT MONTHNAME(date(created_at)) as month ,YEAR(date(created_at))as year FROM pay_slips
WHERE id = '.$get_id.'')
);


$html = $this->load->view('download_pdf', $data, true);

$name = $data['candidate_name'][0]->name;
$this->pdf->loadHtml($html);
$this->pdf->setPaper('A4', '');
$this->pdf->render();
$this->pdf->stream("".$name.'_'.$pdfname.".pdf", array("Attachment"=>0));
redirect('admin/pay_slip');
}else{
redirect('admin/pay_slip');
}




}

public function fetch_slip_data()
{
if($this->session->userdata('user_type') == 'Administrator' || $this->session->userdata('user_type') == 'HR' || $this->session->userdata('user_type') == 'Finance'){
$id = $this->input->post('id');


$result = get_query_data('SELECT * FROM pay_slips WHERE id = '.$id.'');


echo json_encode($result);




}
elseif ($this->session->userdata('user_type') == '') 
    {
        redirect('admin/login');
    }
    elseif ($this->session->userdata('user_type') == 'Administrator' || $this->session->userdata('user_type') == 'HR' || $this->session->userdata('user_type') == 'Finance') 
    {
        redirect('admin/page_not_found');
    } 
}

/////////////////////////////////// Pay slip Page Ends //////////////////////


    public function payslip_view($get_id)
    {


        
        $where = 'id = "'.$get_id.'"';
        $real_id = select_columns('id','pay_slips',$where);
        if($get_id == $real_id[0]->id)
        {



        $data = array(
        'candidate_name' => get_query_data('SELECT name, created_at FROM pay_slips WHERE id = '.$get_id.''),
        'candidate_data' => get_query_data('SELECT * FROM pay_slips WHERE id = '.$get_id.''),
        'month' => get_query_data('SELECT MONTHNAME(date(created_at)) as month ,YEAR(date(created_at))as year FROM pay_slips
        WHERE id = '.$get_id.'')
        );


        }




        $data['title'] = 'Payslip View';
        $data['view_module'] = "admin";
        $data['view_files'] = "Payslip_view";
        $this->load->module("templates");
        $this->templates->admin($data); 
        
    }

//////////////////////////////////////////////// Leave Section ///////////////////////////////////////////////////////////////////////


public function leave_list_all()
{
    $user_type = $this->session->userdata('user_type');
    if($user_type == 'Administrator' || $user_type == 'HR')
    {

        $apply = $this->input->post('apply');
        if ($apply == 'Search') {
            $from_date = $this->input->post('from_date');
            $to_date = $this->input->post('to_date');
            $emp = $this->input->post('e_name');
        }


        // Get all users from the employee_data table
        $all_users = get_query_data('SELECT * FROM employee_data');
        
        $update_count = 0; // Initialize a counter to track employees whose quotas need to be updated

        foreach ($all_users as $user) {
            // Get the leave data for the user from the 'employee_data' table (assuming it holds the quotas)
            $this->db->where('ein', $user->ein);
            $leave_data = $this->db->get('employee_data')->row(); // Assuming 'employee_data' table holds the quotas

            if ($leave_data) {
                // Get the current date
                $current_date = new DateTime(); // Current date

                // Get the last renewed date (from the leave_data)
                $last_renewed = new DateTime($leave_data->last_renewed); // Assuming last_renewed is a valid date field

                // Calculate if a year has passed since the last renewal
                $one_year_after_last_renewed = $last_renewed->modify('+1 year'); // Add 1 year to last_renewed date

                // Check if the user has completed their 1-year cycle from the last renewal
                if ($one_year_after_last_renewed <= $current_date) {
                    // Increment the counter if the quota needs to be updated
                    $update_count++;
                }
            }
        }

        // Output the count of employees whose quotas need to be updated
        // echo "Number of employees whose quotas need to be updated: " . $update_count . "<br>";

        // exit();




        // $data['requeste_data_csr']   = get_query_data('SELECT * FROM tbl_leave_applications where  access_level = "CSR" order by id DESC');

        // $data['requeste_data_sprt']   = get_query_data('SELECT * FROM tbl_leave_applications where access_level != "CSR" order by id DESC');

        // $data['requeste_count_sprt']   = get_query_data('SELECT count(manager_approval) as manager_approval FROM tbl_leave_applications where manager_approval = "approved" ');

        // $data['requeste_count_sprt_rej']   = get_query_data('SELECT count(manager_approval) as manager_approval FROM tbl_leave_applications where manager_approval = "unapproved" ');

        // $data['requeste_count_sprt_pen']   = get_query_data('SELECT count(manager_approval) as manager_approval FROM tbl_leave_applications where manager_approval = "Pending" ');




    $data = $this->home_lib->leave_list_lib($from_date, $to_date,$update_count,$emp);
    $data['title'] = "Leaves";
    $data['view_module'] = "admin";
    $data['view_files'] = "leave_list_all";
    $this->load->module("templates");
    $this->templates->admin($data);

    }
    elseif ($user_type == '') {
        redirect('admin/login');
    }
    elseif ($user_type != 'Administrator') {
        redirect('admin/page_not_found');
    }
}


public function leave_list_all_csr()
{
    $ein = $this->session->userdata('ein');
    $user_type = $this->session->userdata('user_type');
    if($user_type == 'LMS-Manager' && $ein == '550603' || $ein == '124305' || $user_type == 'Administrator')
    {

        $apply = $this->input->post('apply');
        if ($apply == 'Search') {
            $from_date = $this->input->post('from_date');
            $to_date = $this->input->post('to_date');
            $emp = $this->input->post('e_name');
        }


        


    $data = $this->home_lib->leave_list_lib($from_date, $to_date,$update_count,$emp);
    $data['title'] = "Leaves";
    $data['view_module'] = "admin";
    $data['view_files'] = "leave_list_all_csr";
    $this->load->module("templates");
    $this->templates->admin($data);

    }
    elseif ($user_type == '') {
        redirect('admin/login');
    }
    elseif ($user_type != 'Administrator') {
        redirect('admin/page_not_found');
    }
}


function generate_unique_digit_number() {
    // Check if you want the number to be random or based on some logic.
    // Here, I am generating a random 10-digit number
    // $unique_number = mt_rand(1000000000, 9999999999);

    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $random_string = '';
        for ($i = 0; $i < 8; $i++) {
            $random_string .= $characters[rand(0, strlen($characters) - 1)];
        }
        
        // Output or use the random string
        // echo $random_string;
        // exit();

    // Optionally, you can check the database to ensure the number is unique
    $this->db->where('leave_id', $random_string);
    $query = $this->db->get('tbl_leave_applications');
    
    if ($query->num_rows() > 0) {
        // If the number exists, regenerate
        return $this->generate_unique_digit_number();
    }

    return $random_string;
}

public function apply_leave()
{
    $user_type = $this->session->userdata('user_type');
    $user_ein = $this->session->userdata('ein');
    if($user_type == 'Administrator' || $user_type == 'HR' || $user_type == "LMS-Manager" || $user_type == "LMS-TeamLead" || $user_type == "CSR" || $user_type == "Director" || $user_type == "Support" || $user_type == "Support-Manager")
    {

        $ein = $this->session->userdata('ein');


        $get_employee_status = select_columns('current_status,doa,probation_period', 'employee_data', 'ein = '.$ein.'');

        $employee_status = $get_employee_status[0]->current_status;
        

        if ($employee_status == "Probation") {

            
             $doa = $get_employee_status[0]->doa;
             $probation_days = $get_employee_status[0]->probation_period;

            $current_date = date('Y-m-d'); // You can also use the current date from a DateTime object

                // Create DateTime objects for both dates
              $appointmentDate = new DateTime($doa);
              $currentDate = new DateTime($current_date);

                                 // Calculate the difference between the two dates
                $interval = $currentDate->diff($appointmentDate);

                     // Display the number of days
                $days_difference = $interval->days; // Use the 'days' property to show the total days
                $status_data = array(
                  
                     'current_status'            => "Active",
                     
                );

                // Optionally, display the probation days as well

                    if ($probation_days < $days_difference)
                    { 
                        $employee_status_update = update_data_by_where('employee_data', $status_data, 'ein = '.$ein.'');
                    }
            
        }


        

        $data = ['employee_data'  => get_query_data('SELECT * FROM employee_data where ein = '.$ein.''),

            'data_anul_taken'  => get_query_data('SELECT sum(leaves) as anul_taken FROM tbl_leave_applications where ein = '.$ein.' and leave_type = "Annual" and hr_approval = "approved"'),

            'data_cas_taken'  => get_query_data('SELECT  sum(leaves) as cas_taken FROM tbl_leave_applications where ein = '.$ein.' and leave_type = "Casual" and hr_approval = "approved"'),

            'data_med_taken'  => get_query_data('SELECT  sum(leaves) as med_taken FROM tbl_leave_applications where ein = '.$ein.' and leave_type = "Medical" and hr_approval = "approved"'),
            ];

    $data['requeste_data']    = get_query_data('SELECT * FROM tbl_leave_applications where ein = '.$ein.' ORDER BY id DESC');

    $check_leave = get_query_data('SELECT manager_approval, hr_approval FROM tbl_leave_applications where ein = '.$ein.' AND manager_approval = "Pending" AND hr_approval = "Pending"');
    
    $mgr_approval = $check_leave[0]->manager_approval;
    $hr_approval  = $check_leave[0]->hr_approval;

    $submit           = $this->input->post('submit');
       
    if($submit == 'Submit')
    {

    // if($mgr_approval != "Pending" && $hr_approval != "Pending")
    // if($hr_approval != "Pending")
    // {  

            $date = $this->input->post('datefilter');
            $result_explode = explode(' to ', $date);

            $team_id = $this->input->post('team_id');
            
            $from_date1 = trim($result_explode[0]);
            $to_date1   = trim($result_explode[1]);

            $random_string = $this->generate_unique_digit_number();

            $random_id       = $random_string;
            $leave_id        = $random_id; 
            $ein             = $this->session->userdata('ein');
            $name            = $this->session->userdata('username');
            $leave_type      = $this->input->post('leave_type');
            $from_date       = $from_date1;
            $to_date         = $to_date1;
            // $leaves          = $this->input->post('leavee');
            $application     = $this->input->post('leave_application');
            $access_level    = $this->session->userdata('user_type');
            $get_designation    = select_columns('designation', 'employee_data', 'ein = '.$user_ein.'');
                $designation =  $get_designation[0]->designation;

            // Calculating number of days from to date and from date     
            $now          = strtotime($to_date); 
            $your_date    = strtotime($from_date);
            $datediff     = $now - $your_date;
            $no_of_leaves = floor($datediff /(60*60*24)) + 1;

            // echo $no_of_leaves;
            // exit();

            if ($access_level == "CSR" || $designation == "QA Executive") {

                $reporting_manager = select_columns('reporting', 'employee_data', 'ein = '.$team_id.'');
                $reporting_manager_access = select_columns('user_type', 'users', 'ein = '.$team_id.'');
                $access_level2 =  $reporting_manager_access[0]->user_type;
                if($access_level2 != "LMS-Manager")
                {
                    $reporting_manager_ein = $reporting_manager[0]->reporting;
                }

                
            }

////////////////////////////////////////////////////////////////////////
              $working_days = $this->count_working_days($from_date, $to_date);

        // Use $working_days as needed in your existing logic
           
        // echo "Number of working days: " . $working_days;

        //     // echo $working_days;
        //     exit();


            ///////////////////////////////////////////////////////////


            if($working_days == "0")
            {
                $working_days = 1;
            }

                 $leave_data = array(
                  
                     'leave_id'            => $leave_id,
                     'team_id'             => $team_id,
                     'ein'                 => $ein,
                     'name'                => $name,
                     'leave_type'          => $leave_type,
                     'from_date'           => $from_date,
                     'to_date'             => $to_date,
                     'leaves'              => $working_days,
                     'application'         => $application,
                     'access_level'        => $access_level,
                     'reporting_manager'        => $reporting_manager_ein,
                        
                );

                 // print_r($leave_data);
                 // exit();

                 $leave_info_insert =  save_data('tbl_leave_applications', $leave_data);

                 
                if ($leave_info_insert) 
                {
                    if ($ein == "66111" || $ein == "550603" || $ein == "550603" || $ein == "124305" || $ein == "91815") {
                        $email_request = send_leave_email();
                    }
                    
                    $this->session->set_flashdata('success', 'Leave Request Has Been Posted Successfully.');
                    redirect('admin/apply_leave');
                } 

                else 
                {
                    $this->session->set_flashdata('error_msg', 'Leave Request Not Posted Due To Error.');
                    redirect('admin/apply_leave');
                }
        // }

        // else 
        // {
        //     $this->session->set_flashdata('error_msg', 'You cannot apply for further leave until you have pending leave.');
        //     redirect('admin/apply_leave');
        // }
    }





    $data['title'] = "Leaves";
    $data['view_module'] = "admin";
    $data['view_files'] = "apply_leave";
    $this->load->module("templates");
    $this->templates->admin($data);

    }
    elseif ($user_type == '') {
        redirect('admin/login');
    }
    elseif ($user_type != 'Administrator') {
        redirect('admin/page_not_found');
    }
}


    private function count_working_days($from_date, $to_date) {
        $working_days = 0;

        // Convert the start and end dates into DateTime objects
        $start_date_obj = new DateTime($from_date);
        $end_date_obj = new DateTime($to_date);

        // Create a DatePeriod object that iterates from start date to end date with a 1-day interval
        $period = new DatePeriod(
            $start_date_obj,
            new DateInterval('P1D'),
            $end_date_obj->modify('+1 day') // Add 1 day to include the end date
        );

        // Iterate through the period
        foreach ($period as $date) {
            // Check if the day is a weekday (Monday to Friday)
            if ($date->format('N') < 6) {
                $working_days++;
            }
        }

        return $working_days;
    }


    public function send_leave_email($to_email='')
    {

         $to_email = 'ouj@1ststepcommunications.com';
         // $to_email = 'shehryarhussain19@gmail.com';
         // exit();
                
               
                
              
                
                // $subject = 'FSC Leave: '.$full_name.' '.$phone.'';
                $subject = 'FSC Leave Application Request ';
                $message = $this->load->view('email_templates/template1',$data,TRUE);
               // $message = "You got an leave application request";
                send_email($to_email, $subject, $message, $type='', $attachment='',$cc_to='');
        
        
        // send_email($to_email, $subject, $message, $type='', $attachment='',$cc_to='');
    }


public function download_leaves()
    {
        // $name = $this->common->get_session_data('username');
       


        $button = $this->input->post('download_leaves_sheet');
        if ($button == 'Download Leaves') {
            $get_query = $this->input->post('download_sheet');
            $search_query = decode_id($get_query);

            // echo $search_query;
            // exit();

            $retrive_data = get_query_data($search_query);

            //  print_r($retrive_data);
            // exit();

            
            $file_name = 'FSC_Leave_Sheet_'.date('Ymd').'.csv';
            header("Content-Description: File Transfer");
            header("Content-Disposition: attachment; filename=".$file_name."");
            header("Content-Type: application/csv;");
           
            
            // file creation
            $file = fopen('php://output', 'w');
         
            $header = array("No","EIN","Name","Leave Type", "Leaves", "Manager Approval","Manager Name","Apply Date", "Remaining Annual", "Remaining Casual", "Remaining Medical","Unpaid Leaves", "Total Leave Taken");
            fputcsv($file, $header);
            $count = 1;
            foreach ($retrive_data as $key => $value) {
                $count1 = $count++;
                $ein = $value->ein;
                $name = $value->name;
                $leave_type = $value->leave_type;
                $leaves = $value->leaves;
                $manager_name = $value->manager_name;
                $manager_approval = $value->manager_approval;
                $apply_date = $value->created_at;
                $remaining_annual = $value->annual_leave;
                $remaining_casual = $value->casual_leave;
                $remaining_medical = $value->medical_leave;
                $unpaid_leave = $value->unpaid_leave;
                $total_leaves_taken = $value->total_leave_taken;
               
                
                // echo $leave;
                // exit();
                fputcsv($file, array($count1,$ein,$name,$leave_type,$leaves,$manager_approval,$manager_name,$apply_date,$remaining_annual,$remaining_casual,$remaining_medical,$unpaid_leave,$total_leaves_taken));
            }
            fclose($file);
            exit;
        }
    }


public function leaves_request()
{
    $user_type = $this->session->userdata('user_type');
    
    if($user_type == 'Administrator' || $user_type == 'HR' || $user_type == "LMS-Manager" || $user_type == "Support-Manager" || $user_type == "LMS-TeamLead" || $user_type == "Director")
    {
        $team_id = $this->session->userdata('ein');

        $mon = date('Y-m-d',time()+( 1 - date('w'))*24*3600);
        $sat = date('Y-m-d',time()+( 6 - date('w'))*24*3600);
        // echo $mon;
        // echo $sat;
        // exit();

        $apply = $this->input->post('apply');
        if ($apply == 'Search') {
            $from_date = $this->input->post('from_date');
            $to_date = $this->input->post('to_date');
        }

        if ($from_date != '' && $to_date != '') {
            $date_filter = 'date(created_at) between "'.$from_date.'" and "'.$to_date.'"';
        // echo $date_filter;
        // exit();
        } elseif ($from_date != '' && $to_date == '') {
            $today_date = date('Y-m-d');
            $date_filter = 'date(created_at) between "'.$from_date.'" and "'.$today_date.'"';
        } else {
            // $date_filter = 'date(created_at) = CURDATE()';
            $date_filter = 'date(created_at) between "'.$mon.'" and "'.$sat.'"';
        }



        
       
  
        $access_level = $this->session->userdata('user_type');
        $view_leaves = 'WHERE team_id = "'.$team_id.'" and ein != "'.$team_id.'"';

        // if ($user_type == "LMS-Manager") {
           

        //     $data['CSR_leaves']   = get_query_data('SELECT * FROM tbl_leave_applications where reporting_manager = '.$team_id.' and access_level = "CSR" and '.$date_filter.' and hr_approval = "Pending"  order by id DESC');
        // }



        $data['requeste_data'] = get_query_data(
                                                    'SELECT * FROM tbl_leave_applications 
                                                     WHERE (team_id = "'.$team_id.'" and ein != "'.$team_id.'" 
                                                            OR reporting_manager = "'.$team_id.'")
                                                     AND '.$date_filter.' 
                                                     AND hr_approval = "Pending"  
                                                     ORDER BY id DESC'
                                                );

    $data['title'] = "Leaves Request";
    $data['view_module'] = "admin";
    $data['view_files'] = "leaves_request";
    $this->load->module("templates");
    $this->templates->admin($data);

    }
    elseif ($user_type == '') {
        redirect('admin/login');
    }
    elseif ($user_type != 'Administrator') {
        redirect('admin/page_not_found');
    }
}

public function renew_quota() {
    $user_type = $this->session->userdata('user_type');
    
    // Only proceed if the user is Administrator or HR
    if ($user_type == 'Administrator' || $user_type == 'HR') {
        $team_id = $this->session->userdata('ein');
        
        // Get all users from the employee_data table
        $all_users = get_query_data('SELECT * FROM employee_data');
        
        foreach ($all_users as $user) {
            // Get the leave data for the user from the 'leaves' table (this stores leave quotas)
            $this->db->where('ein', $user->ein);
            $leave_data = $this->db->get('employee_data')->row(); // Assuming 'leaves' table holds the quotas

            if ($leave_data) {
                // Get the current date
                $current_date = new DateTime(); // Current date

                // Get the last renewed date (from the leave_data)
                $last_renewed = new DateTime($leave_data->last_renewed); // Assuming last_renewed is a valid date field

                // Calculate if a year has passed since the last renewal
                $one_year_after_last_renewed = $last_renewed->modify('+1 year'); // Add 1 year to last_renewed date

                // Debugging output (optional)
                // echo "Last Renewed: " . $last_renewed->format('Y-m-d') . "<br>";
                // echo "One Year After Last Renewed: " . $one_year_after_last_renewed->format('Y-m-d') . "<br>";
                // echo "Current Date: " . $current_date->format('Y-m-d') . "<br>";

                // Check if the user has completed their 1-year cycle from the last renewal
                if ($one_year_after_last_renewed <= $current_date) {
                    // Reset the quotas if the cycle is completed
                    $this->db->where('ein', $user->ein);
                    $this->db->update('employee_data', [
                        'annual_leave' => 10,    // Reset annual leave
                        'casual_leave' => 5,     // Reset casual leave
                        'medical_leave' => 5,    // Reset medical leave
                        'unpaid_leave' => 0,     // Reset unpaid leave
                        'last_renewed' => $current_date->format('Y-m-d') // Update last renewed date
                    ]);

                    // Debugging output (optional)
                    echo "Leave quotas updated for EIN: " . $user->ein . "<br>";
                }
            }
        }

        // After processing all users, redirect to the leave list page
        redirect('admin/leave_list_all');
    }
    elseif ($user_type == '') {
        redirect('admin/login');
    }
    elseif ($user_type != 'Administrator') {
        redirect('admin/page_not_found');
    }
}




public function support_leave_approval()
{
    $user_type = $this->session->userdata('user_type');
    if($user_type == 'Administrator' || $user_type == 'HR' || $user_type == 'LMS-TeamLead' || $user_type == 'LMS-Manager' || $user_type == 'Support-Manager' || $user_type == 'Director')   
    {
        $leave_id = $this->uri->segment(3);
        $group2 = array('LMS-TeamLead');
        $group3 = array('admin','HR','QAManager','LMS-Manager');
        $submit_approval  = $this->input->post('submit_approval');

    if($submit_approval == 'Submit')
    {
        // echo "i m here";
        // exit();



         $leave_id              = $this->input->post('leave_id');
         $approval              = $this->input->post('approval');
         $authority_comment     = $this->input->post('authority_comment');
         $r_leave               = $this->input->post('r_leave');
         $name                  = $this->session->userdata('username');

        //   echo $name ;
        // exit();
         if ($approval == "unapproved") {
             $status == "Rejected";
         }


          if ($user_type == "LMS-TeamLead") 
            {
                $approval_data = array(
                  
                     'teamlead_approval'            => $approval,
                     'comment_teamlead'             => $authority_comment,
                     'teamlead_name'                => $name,
                     'status'                       => $status,
                     
                );
            }
             elseif($user_type == 'Administrator' || $user_type == 'HR' || $user_type == 'LMS-TeamLead' || $user_type == 'LMS-Manager' || $user_type == 'Support-Manager' || $user_type == 'Director')
            {

                 $approval_data = array(
                  
                     'manager_approval'            => $approval,
                     'comment_manager'             => $authority_comment,
                     'manager_name'                => $name,
                     'status'                       => $status,
                     
                );
            }

            // print_r($approval_data);
            // exit();

         
        

             
        



        $approval_info_insert = update_data_by_where('tbl_leave_applications', $approval_data, 'leave_id = "'.$leave_id.'"');

        $total_leaves = get_query_data('SELECT E.ein,annual_leave,medical_leave,casual_leave,unpaid_leave ,total_leave_taken FROM employee_data as E JOIN tbl_leave_applications as L ON E.ein = L.ein where L.leave_id = "'.$leave_id.'"');

        
        $get_leave_status = select_columns('manager_approval, hr_approval, leave_type', 'tbl_leave_applications', 'leave_id = "'.$leave_id.'"');



              
                
                $manager_approval  = $get_leave_status[0]->manager_approval;
                $hr_approval       = $get_leave_status[0]->hr_approval;

             
                $l_type = $get_leave_status[0]->leave_type;

                

                
                // if ($manager_approval == "approved") 
                // {

                //     $ein= $total_leaves[0]->ein;
                //     $total_taken_leaves = $total_leaves[0]->total_leave_taken + $r_leave;

                //        if ($l_type == "Annual") 
                //         {
                //             $sub_from  = 'annual_leave';
                //             $leave_sub =  $total_leaves[0]->annual_leave - $r_leave;
                //         } 

                //         elseif($l_type == "Medical") 
                //         {
                //             $sub_from  = 'medical_leave';
                //             $leave_sub =  $total_leaves[0]->medical_leave - $r_leave;
                //         }

                //         elseif($l_type == "Casual") 
                //         {
                //             $sub_from  = 'casual_leave';
                //             $leave_sub =  $total_leaves[0]->casual_leave - $r_leave;
                //         }

                //         elseif($l_type == "Unpaid") 
                //         {
                //             $sub_from  = 'unpaid_leave';
                //             $leave_sub =  $total_leaves[0]->unpaid_leave + $r_leave;
                //         }
                

                //         $data = array(
                  
                //              'total_leave_taken'            => $total_taken_leaves,   
                //               $sub_from                     => $leave_sub,   
                //         );

                //         update_data_by_where('employee_data', $data, 'ein = '.$ein.'');
                // } 


           if($approval_info_insert) 
            {
                
                $this->session->set_flashdata('error_msg', 'Approval Remarks Not Posted Due To Error.');
                redirect('admin/leaves_request');
            } 

            else 
            {
                $this->session->set_flashdata('success', 'Your Approval Remarks Has Been Posted Successfully.');
                redirect('admin/leaves_request');
            }

  
    }

$data = ['requeste_data'   => get_query_data('SELECT * FROM tbl_leave_applications where leave_id ="'.$leave_id.'"'),];    

    $data['title'] = "Leaves Request";
    $data['view_module'] = "admin";
    $data['view_files'] = "support_leave_approval";
    $this->load->module("templates");
    $this->templates->admin($data);

    }
    elseif ($user_type == '') {
        redirect('admin/login');
    }
    elseif ($user_type != 'Administrator') {
        redirect('admin/page_not_found');
    }
}

public function view_leave_details($agent_ein)
{
    $user_type = $this->session->userdata('user_type');
    if($user_type == 'Administrator' || $user_type == 'HR')
    {
    $submit        = $this->input->post('submit');
     $hr_leave_type = $this->input->post('hr_leave_type');

      
     
     if($submit == 'Submit' && $hr_leave_type != "Paid")
     {
        $hr_approval     = $this->input->post('approval_hr');
        $hr_comment      = $this->input->post('comment_hr');
        $hr_name         = $this->session->userdata('username');

         $hr_approval_data = array(
              
                 'hr_approval'            => $hr_approval,
                 'comment_hr'             => $hr_comment,
                 'hr_name'                => $hr_name,
                 
                    
            );

         
            $hr_approval_data = update_data_by_where('tbl_leave_applications', $hr_approval_data, 'leave_id = "'.$agent_ein.'"');

            $total_leaves = get_query_data('SELECT E.ein,annual_leave,medical_leave,casual_leave,unpaid_leave ,total_leave_taken FROM employee_data as E JOIN tbl_leave_applications as L ON E.ein = L.ein where L.leave_id = "'.$agent_ein.'"');

            $get_leave_status = select_columns('manager_approval, hr_approval, leave_type, leaves', 'tbl_leave_applications', 'leave_id = "'.$agent_ein.'"');



              
                
                $manager_approval  = $get_leave_status[0]->manager_approval;
                $hr_approval       = $get_leave_status[0]->hr_approval;
                $r_leave       = $get_leave_status[0]->leaves;



             
                $l_type = $get_leave_status[0]->leave_type;

                

                
                if ($hr_approval == "approved") 
                {
                    

                    $ein= $total_leaves[0]->ein;
                    $total_taken_leaves = $total_leaves[0]->total_leave_taken + $r_leave;

                    // echo $ein;
                    // exit();

                       if ($l_type == "Annual") 
                        {
                            $sub_from  = 'annual_leave';
                            $leave_sub =  $total_leaves[0]->annual_leave - $r_leave;
                        } 

                        elseif($l_type == "Medical") 
                        {
                            $sub_from  = 'medical_leave';
                            $leave_sub =  $total_leaves[0]->medical_leave - $r_leave;
                        }

                        elseif($l_type == "Casual") 
                        {
                            $sub_from  = 'casual_leave';
                            $leave_sub =  $total_leaves[0]->casual_leave - $r_leave;
                        }

                        elseif($l_type == "Unpaid") 
                        {
                            $sub_from  = 'unpaid_leave';
                            $leave_sub =  $total_leaves[0]->unpaid_leave + $r_leave;
                        }
                

                        $data = array(
                  
                             'total_leave_taken'            => $total_taken_leaves,   
                              $sub_from                     => $leave_sub,   
                        );

                        update_data_by_where('employee_data', $data, 'ein = '.$ein.'');
                } 

            


            if($hr_approval_data) 
            {
                $this->session->set_flashdata('error_msg', 'Approval Remarks Not Posted Due To Error.');
                redirect('admin/leave_list_all');
            } 

            else 
            {
                $this->session->set_flashdata('success', 'Your Approval Remarks Has Been Posted Successfully.');
                redirect('admin/leave_list_all');   
            }

     }


    if($submit == 'Submit' && $hr_leave_type == "Paid")
    {
        $hr_approval     = $this->input->post('approval_hr');
        $hr_comment      = $this->input->post('comment_hr');
        $hr_leave_type   = $this->input->post('hr_leave_type');
        $hr_name         = $this->session->userdata('username');

         $hr_approval_data = array(
              
                 'hr_approval'            => $hr_approval,
                 'comment_hr'             => $hr_comment,
                 'hr_name'                => $hr_name,
                 'leave_type'             => $hr_leave_type,
                
                    
            );



            $hr_approval_data = update_data_by_where('tbl_leave_applications', $hr_approval_data, 'leave_id = "'.$agent_ein.'"');

            if($hr_approval_data) 
            {
                $this->session->set_flashdata('error_msg', 'Approval Remarks Not Posted Due To Error.');
                redirect('admin/leave_list_all');
            } 

            else 
            {
                $this->session->set_flashdata('success', 'Your Approval Remarks Has Been Posted Successfully.');
                redirect('admin/leave_list_all');   
            }

     }
       
    

        $data = ['requeste_data'   => get_query_data('SELECT * FROM tbl_leave_applications where leave_id ="'.$agent_ein.'"'),]; 

    $data['title'] = "Leaves Request";
    $data['view_module'] = "admin";
    $data['view_files'] = "view_leave_details";
    $this->load->module("templates");
    $this->templates->admin($data);

    }
    elseif ($user_type == '') {
        redirect('admin/login');
    }
    elseif ($user_type != 'Administrator') {
        redirect('admin/page_not_found');
    }
}



//////////////////////////////////////////////// Leave Section ///////////////////////////////////////////////////////////////////////


/////////////  FEEDBACK FORM FUNCTION ///////////////////////////
public function feedback(){

    $user_type = $this->session->userdata('user_type');

    if ($user_type === 'Administrator' || $user_type === 'HR') {

        // Checking whether employee has completed two weeks after employeent
        $ein                 = $this->session->userdata('ein');
        $get_employee_status = select_columns('current_status,doa', 'employee_data', 'ein = '.$ein.'');
        $employee_status     = $get_employee_status[0]->current_status;
        $doa                 = $get_employee_status[0]->doa;

        //Checking if on probation
        if ($employee_status == "Probation") {
            $this->session->set_flashdata('error_msg', 'You are not eligible to submit feedback.');
            redirect('admin/feedback');
        }else{

            $current_date    = date('Y-m-d');
            $appointmentDate = new DateTime($doa); 
            $currentDate     = new DateTime($current_date);

            // Calculate the difference between the two dates
            $interval        = $currentDate->diff($appointmentDate);
            $days_difference = $interval->days;
            
            //Checking whether 2 weeks are up or not
            if ($days_difference <= 14) {
                $this->session->set_flashdata('error_msg', 'You are not eligible to submit feedback.');
            }

            $this->load->model('Mdl_admin');
            $this->load->database();

            // Get employee names for dropdown
            $emp_names = get_query_data('SELECT * FROM employee_data');

            $from_date = $this->input->post('from_date');
            $to_date   = $this->input->post('to_date');
            $emp       = $this->input->post('e_name');
            $apply     = $this->input->post('apply');
            
            //Storing it in session
            $this->session->set_userdata([
                'start_date' => $this->input->post('start_date'),
                'end_date'   => $this->input->post('end_date')
            ]);

            $this->db->select('*');
            $this->db->from('feedback');
            $this->db->group_by('date(created_at)');  //Grouping the results based on date they were created at
            $this->db->order_by('created_at','DESC');  //Grouping the results based on date they were created at

            if ($apply === 'Search') {
                if (!empty($from_date)) {
                    $this->db->where('DATE(created_at) >=', $from_date);
                }

                if (!empty($to_date)) {
                    $this->db->where('DATE(created_at) <=', $to_date);
                }

                if (!empty($emp) && $emp !== 'all') {
                    $this->db->where('username', $emp);
                }
            }

            $query      = $this->db->get();
            $feedbacks  = $query->result();

            $data = [
                'feedbacks'    => $feedbacks,
                'title'        => 'Feedback',
                'view_module'  => 'admin',
                'view_files'   => 'feedback',
                'emp_names'    => $emp_names
            ];

            $this->load->module("templates");
            $this->templates->admin($data);
        }
    }else{
        redirect('admin/feedback_form');
    }
}
/////////////  FEEDBACK FORM FUNCTION ///////////////////////////

///////////// FEEDBACK FORM FUNCTION ///////////////////////////
public function feedback_form() {
    $this->load->model('Mdl_admin');
    $ein    = $this->session->userdata('ein');
    $review = $this->Mdl_admin->get_review_info_by_id($ein); //var_dump($ein);exit;

    //Checks whether employee has already attemtpted review or not
    if($review->review_conducted == 1){
        $this->session->set_flashdata('error_msg', 'You already submitted feedback.');
        redirect('admin/apply_leave');
    }else{ 
        $data['title']       = 'Feedback Form';
        $data['view_module'] = "admin";
        $data['view_files']  = "feedback_form";
        $this->load->module("templates");
        $this->templates->admin($data);
    }
}
///////////// FEEDBACK FORM FUNCTION ///////////////////////////

///////////// SUBMIT FEEDBACK FORM FUNCTION ///////////////////////////
public function submit_feedback(){
    if ($this->input->method() === 'post') {
        
        $this->load->model('Mdl_admin');
        $updated_review = 1;
        $data = [
            'ein'                 => $this->session->userdata('ein'),
            'name'                => $this->input->post('name', true),
            'Q1_rating'                  => $this->input->post('rating_enjoyment', true),
            'Q1_reason'       => $this->input->post('rating_reason', true),
            'Q2_rating'                  => $this->input->post('rating_appreciation', true),
            'Q2_appreciation_type'   => $this->input->post('appreciation_type', true),
            'Q3_rating'                  => $this->input->post('rating_learning', true),
            'Q3_training_needs'      => $this->input->post('training_needs', true),
            'Q4_rating'                  => $this->input->post('rating_support', true),
            'Q5'                  => $this->input->post('support_suggestions', true),
            'Q6'                  => $this->input->post('job_improvement', true),
            'Q7'                  => $this->input->post('stay_motivation', true),
            'review_conducted'    => $updated_review,
            'created_at'          => date('Y-m-d H:i:s'),
        ];
    }

    $ein    = $this->session->userdata('ein');
    //Saving data
    $this->Mdl_admin->update_feedback($ein);
    $this->Mdl_admin->save_feedback($data);
    redirect('admin/apply_leave');
}
///////////// SUBMIT FEEDBACK FORM FUNCTION ///////////////////////////
///////////// DOWNLOAD FEEDBACK FORM FUNCTION ///////////////////////////
public function download_feedback($created_at='')
{
    $this->load->model('Mdl_admin');
    
    //Saving values from the form
    $submit = $this->input->post('submit'); 
    // echo $submit;
    // exit();

    if ($submit == "Download") {
        $from_date = $this->input->post('from_date'); 
        $to_date   = $this->input->post('to_date');
        $query = 'date(created_at) between "'.$from_date.'" and "'.$to_date.'"';
    }else{
         $date           = str_replace("%20"," ",$created_at); //var_dump($date);exit();
        $formatted_date = date('Y-m-d', strtotime($date)); //var_dump($formatted_date);exit();
        $query = 'date(created_at) = "'.$formatted_date.'" ';
    }

   
    
    //Query for feedback
    $feedback = get_query_data('Select * from feedback where '.$query.'');
    // print_r($feedback);
    // exit();
    $feedback_array = (array) $feedback;
// print_r($feedback_array);
    // exit();
    //Creating headers and labels
    $headers = [
        'EIN',
        'Name',
        'Job satisfaction and daily engagement',        //Q1 Rating
        'Share why?',                                   //Q1 Rresponse
        'Feeling valued',                               //Q2 Rating
        'Preferred forms of recognition',               //Q2 Response
        'Growth and learning',                          //Q3 Rating
        'Expanding skills',                             //Q3 Response
        'Perceived support',                            //Q4
        'Improving team and managerial support',        //Q5
        'Actionable feedback',                          //Q6
        'Long-term motivation',                         //Q7
    ];

    $all_values = []; //To store all the values of the query
    foreach($feedback_array as $feed_array){
        //Storing values
        $user_ein             = $feed_array->ein;
        $uName                = $feed_array->name;
        $Q1_rating            = $feed_array->Q1_rating;
        $Q1_reason            = $feed_array->Q1_reason;
        $Q2_rating            = $feed_array->Q2_rating;
        $Q2_appreciation_type = $feed_array->Q2_appreciation_type;
        $Q3_rating            = $feed_array->Q3_rating;
        $Q3_training_needs    = $feed_array->Q3_training_needs;
        $Q4_rating            = $feed_array->Q4_rating;
        $Q5                   = $feed_array->Q5;
        $Q6                   = $feed_array->Q6;
        $Q7                   = $feed_array->Q7;
        

        $values= [
            $user_ein,
            $uName,
            $Q1_rating,
            $Q1_reason,
            $Q2_rating,
            $Q2_appreciation_type,
            $Q3_rating,
            $Q3_training_needs,
            $Q4_rating,
            $Q5,
            $Q6,
            $Q7,
        ];
        $all_values[] = $values;
    }

    //For downloading Excel File
    $objPHPExcel = new PHPExcel();
    $sheet       = $objPHPExcel->getActiveSheet();

    foreach ($headers as $i => $header) {
        $col = PHPExcel_Cell::stringFromColumnIndex($i);
        $sheet->setCellValue($col . '1', $header);
    }

    $rowNum = 2; // Start at row 2 since headers are in row 1
    foreach ($all_values as $row) {
        foreach ($row as $colIndex => $cellValue) {
            $col = PHPExcel_Cell::stringFromColumnIndex($colIndex);
            $sheet->setCellValue($col . $rowNum, $cellValue);
        }
        $rowNum++;
    }

    // Style header row
    $headerStyle = [
        'font' => [
            'bold'  => true,
            'color' => ['rgb' => 'FFFFFF']
        ],
        'fill' => [
            'type'  => PHPExcel_Style_Fill::FILL_SOLID,
            'color' => ['rgb' => '4F81BD']
        ]
    ];
    
    // Apply style to all columns
    $lastColumn = PHPExcel_Cell::stringFromColumnIndex(count($headers) - 1);

    $sheet->getStyle("A1:{$lastColumn}1")->applyFromArray($headerStyle);

    // Auto-size columns
    for ($i = 0; $i < count($headers); $i++) {
        $col = PHPExcel_Cell::stringFromColumnIndex($i);
        $sheet->getColumnDimension($col)->setAutoSize(true);
    }

    $filename = $feedback_array['name'] . "_feedback.xlsx";

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header("Content-Disposition: attachment; filename=\"$filename\"");
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');

    $writer = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
    $writer->save('php://output');

    exit;    
}
///////////// DOWNLOAD FEEDBACK FORM FUNCTION ///////////////////////////























































































}