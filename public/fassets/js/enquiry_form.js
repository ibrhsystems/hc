    $('#enquiry_submit').click(function(){
    // alert('Hi'); return false;
      $('#fullnameErr').html('');
      $('#emailErr').html('');
      $('#phoneErr').html('');
      $('#addressErr').html('');
      $('#postcodeErr').html('');
      $('#tab1Err').html('');
      $('#tab2Err').html('');
      $('#tab3Err').html('');
      $('#tab4Err').html('');
      $('#tab5Err').html('');
      $('#tab6Err').html('');
    //   $('#medicalconditionErr').html('');
      var frm = $('#enquiry_form');
      var formData = new FormData(frm[0]);
      $.ajax({
          type: "POST",
          url: "http://localhost/laravel/hc/home/save_enquiry",
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json',
          cache: 'false',
          success: function(res){
              console.log(res);
              if(res.error != undefined){
                  if(res.error.fullname != undefined && res.error.fullname != ''){
                      $('#fullnameErr').html(res.error.fullname);
                  }
                
                  if(res.error.email != undefined && res.error.email != ''){
                      $('#emailErr').html(res.error.email);
                  }
                  if(res.error.phonenumber != undefined && res.error.phonenumber != ''){
                      $('#phoneErr').html(res.error.phonenumber);
                  }
                  if(res.error.address != undefined && res.error.address != ''){
                      $('#addressErr').html(res.error.address);
                  }
                  if(res.error.postcode != undefined && res.error.postcode != ''){
                      $('#postcodeErr').html(res.error.postcode);
                  }
                  if(res.error.tab1 != undefined && res.error.tab1 != ''){
                      $('#tab1Err').html(res.error.tab1);
                  }
                  if(res.error.tab2 != undefined && res.error.tab2 != ''){
                      $('#tab2Err').html(res.error.tab2);
                  }
                  if(res.error.tab3 != undefined && res.error.tab3 != ''){
                      $('#tab3Err').html(res.error.tab3);
                  }
                  if(res.error.tab4 != undefined && res.error.tab4 != ''){
                      $('#tab4Err').html(res.error.tab4);
                  }
                  if(res.error.tab5 != undefined && res.error.tab5 != ''){
                      $('#tab5Err').html(res.error.tab5);
                  }
                  if(res.error.tab6 != undefined && res.error.tab6 != ''){
                      $('#tab6Err').html(res.error.tab6);
                  }
                  // if(res.error.captcha != undefined && res.error.captcha != ''){
                  //     $('#captchaErr').html(res.error.captcha);
                  // }
              }else{
                  if(res.msg == 'success'){
                      window.location.reload();
                  }else if(res.err == 'fail'){
                      alert('Something went wrong. Please try again!');
                  }
              }
          }
      });
    });