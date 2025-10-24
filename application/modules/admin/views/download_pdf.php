<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css"
        integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">



    <title><?php echo $candidate_name[0]->name?></title>

    <style>
    body {
        position: relative;
    }

    .strap-left,
    .strap-right {
        position: absolute;
        top: 0;
        width: 05px;
        height: 45px;

    }
    .bold-text {
        font-weight: bold;
    }

    .strap-left {
        left: 0;
        background-color: red;
    }

    .strap-right {
        right: 0;
        background-color: #005B9D;
    }

    .strap-bottom {
        position: absolute;
        bottom: 0;
        width: 700px;
        height: 45px;
        background-color: #005B9D;
        color: white;
        text-align: center;
    }

    .container-fluid {

        margin: 3pc auto;
        max-width: 800px;
        background-color: #fff;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .text-center img {
        max-width: 150px;
        margin-bottom: 20px;
    }

    td,
    tr {
        padding: 3px !important;
    }

    b {
        font-weight: 600;
    }
    </style>
</head>

<body>
    <div class="strap-right"></div>
    <div class="strap-left"></div>

    <div class="img">
        <img src="<?php echo FCPATH . 'adminfiles/assets/images/logo-firststep.png'; ?>" alt=""
            style="width:300px; margin-top:-28px; margin-left:15px;">

    </div>

    <div class="container-fluid">



        <div class=" row">
            <div class="text-center w-100 bold-text">
                <b>Pay Slip of <?php echo $candidate_name[0]->name?> For The Month of
                    <?php echo $month[0]->month;?>-<?php echo $month[0]->year?></b>
            </div>
        </div>

        <hr style="border:1px solid black;">


        <table class="table table-bordered">
            <tbody>
                <tr>
                    <td>Name</td>
                    <td><?php echo $candidate_name[0]->name?></td>
                    <td>Payroll Start</td>
                    <td><?php echo $candidate_data[0]->payroll_start_date?></td>
                </tr>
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
                    <td>Other Deductions</td>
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
                    <td>Other Deduction</td>
                    <td></td>
                    <td><?php echo $candidate_data[0]->other_deductions?></td>
                    <td></td>
                </tr>
                <tr>
                    <td>Income Tax Deduction</td>
                    <td></td>
                    <td><?php echo $candidate_data[0]->income_tax_deduction?></td>
                    <td></td>
                </tr>
                <tr>
                    <td colspan="3" class="text-center"><b>Net Salary</b></td>
                    <td><?php echo $candidate_data[0]->net_salary?></td>
                </tr>
            </tbody>
        </table>

        <br><br><br>
    <span>Signature: ______________________ </span>
    </div>

    <div class="strap-bottom">
        <h5 class="mt-2">FirstStep Communication</h5>
    </div>




    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"
        integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.3/dist/umd/popper.min.js"
        integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/js/bootstrap.min.js"
        integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy" crossorigin="anonymous">
    </script>
</body>

</html>