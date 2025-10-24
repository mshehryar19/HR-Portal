
    
    $(function() {

       $("#fname_error_message").hide();
       $("#lname_error_message").hide();
       $("#email_error_message").hide();
       $("#phone_error_message").hide();
       $("#phone2_error_message").hide();
       $("#city_error_message").hide();

       var error_fname = false;
       var error_lname = false;
       var error_email = false;
       var error_phone = false;
       var error_phone2 = false;
       var error_city = false;

       $("#form_fname").focusout(function(){
          check_fname();
       });
       $("#form_lname").focusout(function() {
          check_lname();
       });
       $("#form_email").focusout(function() {
          check_email();
       });
       $("#form_phone").focusout(function() {
        check_phone();
     });
     $("#form_phone2").focusout(function() {
        check_phone2();
     });
     
     $("#form_city").focusout(function() {
        check_city();
     });
      

       function check_fname() {
          var pattern = /^[a-zA-Z]*$/;
          var fname = $("#form_fname").val();
          if (pattern.test(fname) && fname !== '') {
             $("#fname_error_message").hide();
             $("#form_fname").css("border-bottom","2px solid #34F458");
          } else {
             $("#fname_error_message").html("Should contain only Characters");
             $("#fname_error_message").show();
             $("#form_fname").css("border-bottom","2px solid #F90A0A");
             error_fname = true;
          }
       }

       function check_lname() {
          var pattern = /^[a-zA-Z]*$/;
          var lname = $("#form_lname").val()
          if (pattern.test(lname) && lname !== '') {
             $("#lname_error_message").hide();
             $("#form_lname").css("border-bottom","2px solid #34F458");
          } else {
             $("#lname_error_message").html("Should contain only Characters");
             $("#lname_error_message").show();
             $("#form_lname").css("border-bottom","2px solid #F90A0A");
             error_fname = true;
          }
       }

      

       

       function check_email() {
          var pattern = /^([\w-\.]+@([\w-]+\.)+[\w-]{2,4})?$/;
          var email = $("#form_email").val();
          if (pattern.test(email) && email !== '') {
             $("#email_error_message").hide();
             $("#form_email").css("border-bottom","2px solid #34F458");
          } else {
             $("#email_error_message").html("Invalid Email");
             $("#email_error_message").show();
             $("#form_email").css("border-bottom","2px solid #F90A0A");
             error_email = true;
          }
       }

       function check_phone() {
        var pattern = /^\d{10}$/;
        var phone = $("#form_phone").val()
        if (pattern.test(phone) && phone !== '') {
           $("#phone_error_message").hide();
           $("#form_phone").css("border-bottom","2px solid #34F458");
        } else {
           $("#phone_error_message").html("Only Numbers.Limit 10");
           $("#phone_error_message").show();
           $("#form_phone").css("border-bottom","2px solid #F90A0A");
           error_fname = true;
        }
     }
     function check_phone2() {
        var pattern = /^\d{10}$/;
        var phone2 = $("#form_phone2").val()
        if (pattern.test(phone2) && phone2 !== '') {
           $("#phone2_error_message").hide();
           $("#form_phone2").css("border-bottom","2px solid #34F458");
        } else {
           $("#phone2_error_message").html("Only Numbers.Limit 10");
           $("#phone2_error_message").show();
           $("#form_phone2").css("border-bottom","2px solid #F90A0A");
           error_phone2 = true;
        }
     }

    

     function check_city() {
        var pattern = /^[a-zA-Z]*$/;
        var city = $("#form_city").val()
        if (pattern.test(city) && city !== '') {
           $("#sname_error_message").hide();
           $("#form_city").css("border-bottom","2px solid #34F458");
        } else {
           $("#city_error_message").html("Should contain only Characters");
           $("#city_error_message").show();
           $("#form_city").css("border-bottom","2px solid #F90A0A");
           error_fname = true;
        }
     }

       $("#registration_form").submit(function() {
          error_fname = false;
          error_lname = false;
          error_email = false;
          error_phone = false;
          error_phone2 = false;
          error_city = false;

          check_fname();
          check_lname();
          check_email();
          check_phone();
          check_phone2();
          check_city();

          if (error_city === false && error_fname === false && error_lname === false && error_email === false && error_phone === false && error_phone2 === false ) {
             alert("Registration Successfull");
             return true;
          } else {
             alert("Please Fill the form Correctly");
             return false;
          }


       });
    });
