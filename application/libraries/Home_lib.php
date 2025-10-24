<?php 





/**

 * 

 */

class Home_lib

{

	private $CI;

	private $data;

	public function __construct()

	{

		$this->CI = & get_instance();

		$this->CI->load->helper('cruds_helper');

	}

	public function employee_list_lib()
    {
        $data =
              get_query_data('SELECT * FROM employee_data where (current_status = "Active" || current_status = "Probation") and designation = "CSR"  order by created_at DESC')

    ;

        return $data ;
    }


     public function leave_list_lib($from_date='', $to_date='', $update_count='', $emp='')
    {
        // echo $client;
        // exit();
         $mon = date('Y-m-d',time()+( 1 - date('w'))*24*3600);
        $sat = date('Y-m-d',time()+( 6 - date('w'))*24*3600);

        if ($from_date != '' && $to_date != '') {
            $date_filter = 'date(L.created_at) between "'.$from_date.'" and "'.$to_date.'"';
        // echo $date_filter;
        // exit();
        } elseif ($from_date != '' && $to_date == '') {
            $today_date = date('Y-m-d');
            $date_filter = 'date(L.created_at) between "'.$from_date.'" and "'.$today_date.'"';
        } else {
            // $date_filter = 'date(created_at) = CURDATE()';
            $date_filter = 'date(L.created_at) between "'.$mon.'" and "'.$sat.'"';
        }

        if ($emp=='all') {
               $emp_where = '';
            }else{
               $emp_where = "AND L.ein='".$emp."'"; 
            }

       





        $array_1 = array(
                  'requeste_data_csr' => get_query_data('SELECT * FROM tbl_leave_applications as L where  access_level = "CSR" and '.$date_filter.' '.$emp_where.' order by id DESC'),

                  'requeste_data_sprt' => get_query_data('SELECT * FROM tbl_leave_applications as L where access_level != "CSR" and '.$date_filter.' '.$emp_where.' order by id DESC'),
                  'emp' => get_query_data('SELECT * FROM employee_data ORDER BY fst_name'),



                  // 'requeste_count_sprt' => get_query_data('SELECT count(manager_approval) as manager_approval FROM tbl_leave_applications as L where manager_approval = "approved" and '.$date_filter.' '),




                  // 'requeste_count_sprt_rej' => get_query_data('SELECT count(manager_approval) as manager_approval FROM tbl_leave_applications as L where manager_approval = "unapproved" and '.$date_filter.''),



                  // 'requeste_count_sprt_pen' => get_query_data('SELECT count(manager_approval) as manager_approval FROM tbl_leave_applications as L where manager_approval = "Pending" '),
				'requeste_count_sprt' => get_query_data('SELECT count(hr_approval) as hr_approval FROM tbl_leave_applications as L where hr_approval = "approved" and '.$date_filter.' '.$emp_where.' '),




                  'requeste_count_sprt_rej' => get_query_data('SELECT count(hr_approval) as hr_approval FROM tbl_leave_applications as L where hr_approval = "unapproved" and '.$date_filter.' '.$emp_where.''),



                  'requeste_count_sprt_pen' => get_query_data('SELECT count(hr_approval) as hr_approval FROM tbl_leave_applications as L where hr_approval = "Pending" '),


                  

                  'download_sheet'  => 'SELECT L.*,employee_data.annual_leave,employee_data.casual_leave,employee_data.medical_leave,employee_data.unpaid_leave,employee_data.total_leave_taken FROM `tbl_leave_applications` as L join employee_data on employee_data.ein = L.ein where '.$date_filter.' '.$emp_where.'  ORDER BY L.created_at DESC',

                  'update_count'  => $update_count,

                    
                      );
              
            
        ;

        return $array_1 ;
    }


 






	
	





}












 ?>