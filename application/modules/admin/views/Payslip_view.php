<div class="container-fluid" style="margin-top: 20px;">
    <div class="row">
        <div class="col-lg-4">

        </div>
        <div class="col-lg-4 ">

        </div>

        <div class="col-lg-4">



        </div>

    </div>
</div>





<div class="col-lg-12" style="margin-top: 20px;">

    <div class="main-card  card">
        <div class="card-body text-center" style="font-size:medium;">
            <b> Pay Slip Of <?php echo $candidate_name[0]->name?> For The Month Of
                <?php echo $month[0]->month;?>-<?php echo $month[0]->year?></b>
            <div class="container-fluid">
                <div class="row">
                    <div class="text-center">

                    </div>

                </div>

                <hr style="border:1px solid black; ">
                <table class="table table-bordered">
                    <tbody class="">
                        <!-- <?php foreach($candidate_data as $value):?> -->
                        <tr>
                            <td>Name</td>
                            <td><?php echo $candidate_name[0]->name?></td>
                            <td>Payroll Start</td>
                            <td><?php echo $candidate_data[0]->payroll_start_date?></td>
                        </tr>
                        <!-- <?php endforeach?> -->
                        <tr>
                            <td>Title</td>
                            <td><?php echo $candidate_data[0]->title?></td>
                            <td>Payroll End</td>
                            <td><?php echo $candidate_data[0]->payroll_end_date?></td>
                        </tr>
                        <tr>
                            <td>Status</td>
                            <td></td>
                            <td>Total Working Days</td>
                            <td><?php echo $candidate_data[0]->total_working_days?></td>
                        </tr>
                        <tr>
                            <td>Basic Salary</td>
                            <td><?php echo $candidate_data[0]->basic_salary?></td>
                            <td>Appointment Date</td>
                            <td><?php echo $candidate_data[0]->doa?></td>
                        </tr>
                        <tr>
                            <td>Other Deductions</th>
                            <td><?php echo $candidate_data[0]->other_deductions?></td>
                            <td>Absents / NCNS</td>
                            <td><?php echo $candidate_data[0]->absents?></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td></td>
                            <td>Leaves</td>
                            <td><?php echo $candidate_data[0]->leaves?></td>
                        </tr>
                        <tr>
                            <td colspan="4"><b>Earnings</b></td>
                            <!-- <td></td> -->
                        </tr>

                        <tr>
                            <td><b>Description</b></td>
                            <td><b>Per Day Salary</b></td>
                            <td><b>Total Days</b></td>
                            <td><b>Amount</b></td>

                        </tr>
                        <tr>
                            <td>Present Days</td>
                            <td></td>
                            <td><?php echo $candidate_data[0]->regular?></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>Performance Bonus</td>
                            <td></td>
                            <td><?php echo $candidate_data[0]->performance_bonus?></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>Attendance Bonus</td>
                            <td></td>
                            <td><?php echo $candidate_data[0]->attendance_bonus?></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>Other Deductions</td>
                            <td></td>
                            <td><?php echo $candidate_data[0]->other_deductions?></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>Income Tax Deductions</td>
                            <td></td>
                            <td><?php echo $candidate_data[0]->income_tax_deduction?></td>
                            <td></td>
                        </tr>
                        <tr>

                            <td colspan="3"><b>Net Salary</b></td>

                            <td><?php echo $candidate_data[0]->net_salary?></td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>


    </div>