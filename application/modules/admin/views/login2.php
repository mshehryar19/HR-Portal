<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="//maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
    <script src="//maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
    <script src="//code.jquery.com/jquery-1.11.1.min.js"></script>


    <style>
    @import url("//netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.css");

    .login-block {
        background: #DE6262;

        background: -webkit-linear-gradient(to bottom, #FFB88C, #DE6262);
        background-color: cadetblue;
        float: left;
        width: 100%;
        padding: 50px 0;
        height: 953px;
    }

    .banner-sec {

        background-size: cover;
        min-height: 500px;
        border-radius: 0 10px 10px 0;
        padding: 0;
    }

    .container {
        background: #fff;
        border-radius: 10px;
        box-shadow: 15px 20px 0px rgba(0, 0, 0, 0.1);
        margin-top: 130px;
    }

    .carousel-inner {
        border-radius: 0 10px 10px 0;
    }

    .carousel-caption {
        text-align: left;
        left: 5%;
    }

    .login-sec {
        padding: 50px 30px;
        position: relative;
    }

    .login-sec .copy-text {
        position: absolute;
        width: 80%;
        bottom: 20px;
        font-size: 13px;
        text-align: center;
    }

    .login-sec .copy-text i {
        color: #FEB58A;
    }

    .login-sec .copy-text a {
        color: #E36262;
    }

    .login-sec h2 {
        margin-bottom: 30px;
        font-weight: 800;
        font-size: 30px;
        color: #DE6262;
    }

    .login-sec h2:after {
        content: " ";
        width: 100px;
        height: 5px;
        background: #FEB58A;
        display: block;
        margin-top: 20px;
        border-radius: 3px;
        margin-left: auto;
        margin-right: auto
    }

    .btn-login {
        background: #DE6262;
        color: #fff;
        font-weight: 600;
    }

    .banner-text {
        width: 70%;
        position: absolute;
        bottom: 40px;
        padding-left: 20px;
    }

    .banner-text h2 {
        color: #fff;
        font-weight: 600;
    }

    .banner-text h2:after {
        content: " ";
        width: 100px;
        height: 5px;
        background: #FFF;
        display: block;
        margin-top: 20px;
        border-radius: 3px;
    }

    .banner-text p {
        color: #fff;
    }
    </style>
</head>

<body>








    <section class="login-block">

        <div class="container">

            <div class="row">
                <div class="col-md-4 login-sec">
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
                    <h2 class="text-center">Login Now</h2>
                    <form class="login-form" method="POST" action="<?php echo base_url()?>admin/check_auth">
                        <div class="form-group">
                            <label for="exampleInputEmail1" class="text-uppercase">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="">

                        </div>
                        <div class="form-group">
                            <label for="exampleInputPassword1" class="text-uppercase">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="">
                        </div>


                        <div class="form-check">

                            <button type="submit" name="submit" value="LogIn"
                                class="btn btn-login float-right">Submit</button>
                        </div>

                    </form>

                </div>
                <div class="col-md-8 banner-sec">
                    <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">

                        <div class="carousel-inner" role="listbox">
                            <div class="carousel-item active">
                                <img class="d-block img-fluid"
                                    src="<?php echo base_url()?>adminfiles/assets/images/login3.jpeg">
                                <div class="carousel-caption d-none d-md-block">

                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
    </section>


</body>

</html>