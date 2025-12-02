<!DOCTYPE html>
<html lang="en">
<head>
	<!-- Required meta tags -->
	<meta charset="utf-8">
	<title>HotSpec Care Services</title>
	<meta property="og:title" content="" />
	<meta property="og:type" content="" />
    <meta property="og:url" content="" />
    <meta property="og:image" content="" />
    <meta property="og:site_name" content="HotSpec Group" />
    <meta property="fb:app_id" content="153607476069216" />
    <meta property="og:description" content="" />
	<meta name="description" content="HotSpec Group" />
    <meta name="keywords" content="HotSpec Group" />
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<!-- Bootstrap CSS -->
	<link rel="stylesheet" href="{{ url('public/fassets/css/bootstrap.css') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
	<link rel="stylesheet" href="{{ url('public/fassets/css/font-awesome.min.css') }}">
	<link rel="stylesheet" href="{{ url('public/fassets/css/owl.carousel.css') }}">
	<link rel="stylesheet" href="{{ url('public/fassets/fonts/MyriadPro-Light.otf') }}">
	<link rel="stylesheet" href="{{ url('public/fassets/css/style.css') }}">
	<link rel="stylesheet" href="{{ url('public/fassets/build/css/intlTelInput.css') }}">
	<link rel="stylesheet" href="{{ url('public/fassets/build/css/demo.css') }}">
    <link rel="stylesheet" href="{{ url('public/fassets/css/cutsome-style3.css') }}">
	<link rel="icon" href="{{ url('public/fassets/images/favicon-16x16.png') }}" type="images/png" sizes="16x16">
	<link href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
	<script src="https://smtpjs.com/v3/smtp.js"></script>
	<script src="{{ url('public/fassets/js/smtp.js') }}"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.0.1/css/toastr.css" rel="stylesheet"/>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.0.1/js/toastr.js"></script>
  <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
  <script defer src="{{ url('public/fassets/js/sweetalert.min.js') }}"></script>
  <link href="{{ url('public/fassets/magicsugest_plugin/magicsuggest.css') }}" rel="stylesheet" type="text/css">
  
  <?php /*<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.0.1/css/toastr.css" rel="stylesheet"/>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.0.1/js/toastr.js"></script> */ ?>
		
		<!--<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>-->
    <!--Start of Tawk.to Script-->
  <script type="text/javascript">
    var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
    (function(){
    var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
    s1.async=true;
    s1.src='https://embed.tawk.to/5f68f0b54704467e89f0ff85/default';
    s1.charset='UTF-8';
    s1.setAttribute('crossorigin','*');
    s0.parentNode.insertBefore(s1,s0);
    })();
  </script>
<!--End of Tawk.to Script-->
		<script>
		function seturl(action)
		{
			$('#gsearchform').attr('action',action);
		}
		</script>
		<!--<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>-->
</head>
<body>
    <!--Header Section-->
    @include("_layouts.header")  

    @yield('content')

    @include("_layouts.footer")

    @php
      $seg1 = Request::segment(1);
    @endphp
   
    <!--accessibility setting-->
    <div id="accessPanel" class="accessibility-panel" accesskey="q">
          <button id="toggleAccessPanel">
              <i class="fa fa-universal-access"></i> 
              <i class="fa fa-times" style="display: none;"></i>
          </button>
          <div class="accessibility-innrbox">
              <div class="accessibility-group">
              <p>font resize</p>
              <button id="fontIncrease"><i class="fa fa-plus"></i>Increase font size</button>
              <button id="fontDecrease"><i class="fa fa-minus"></i>Decrease font size</button>
              <button id="resetfont"><i class="fa fa-repeat"></i>Reset font size</button>
              <button id="underlineLinks"><i class="fa fa-link"></i>Underline links</button>
              <button id="highlightLinks"><i class="fa fa-link"></i>Highlight links</button>
              </div>
              <div class="contrastBgChange accessibility-group">
              <p>Background contrast change</p>
              <div class="contrastBg-box">
                  <div class="color white" data-value="#fff">A</div>
                  <div class="color gray" data-value="#eaeaea">A</div>
                  <div class="color blue" data-value="#071949">A</div>
              </div>
              </div>
          </div>
    </div>
   
    <!--Right Social Icons-->
    @php 
      $commonmodel = new App\Models\Common_model;
      $settings = $commonmodel->get_setting();
      $enqFormData = $commonmodel->hybrid('R1','tbl_enquiry_form','', ['id'=>1]);
    @endphp
    <div class="social-icons">
      <a href="{{ $settings->facebook_link }}" target="_blank">
        <i class="fa fa-facebook"></i>
      </a>
      <a href="{{ $settings->instagram_link }}" target="_blank">
        <i class="fa fa-instagram"></i>
      </a>
      <a href="{{ $settings->tiktok_link }}" target="_blank">
        <!-- <i class="fa fa-google"></i> -->
        <i class="fa-brands fa-tiktok"></i>
      </a>
      <a href="{{ $settings->youtube_link }}" target="_blank">
        <i class="fa fa-youtube-play"></i>
      </a>
      <a href="{{ $settings->linkedin_link }}" target="_blank">
        <i class="fa fa-linkedin"></i>
      </a>
      <a href="{{ $settings->twitter_link }}" target="_blank">
        <!-- <i class="fa fa-twitter"></i> -->
        <i class="fa-brands fa-x-twitter"></i>
      </a>
    </div>
    <!--Scroll top button-->
    <a href="#" class="up-errow"><img src="{{ url('public/fassets/images/up-errow.png') }}" alt=""></a>

    <!--PopForm Modal-->
    <!-- <section class="popup-form">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="modal fade" id="popup-form">
              <div class="modal-dialog modal-dialog-scrollable">
                <div class="modal-content">
                  <div class="modal-header">
                  <h2 class="modal-title comman-heading">Enquiry <span> Form</span></h2>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                  </div>
                  <div class="modal-body">
                  <form action="" method="post" enctype="multipart/form-data" autocomplete="off">
                    <div class="row">
                    <div class="col-md-12">
                      <div class="input-box">
                        <input type="text" class="form-control" id="fullname" name="fullname" placeholder="FullName*"/>	
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="input-box">
                        <input type="email" class="form-control" id="emailID" name="emailID" placeholder="Email Address*"/>
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="input-box">
                        <input type="tel" class="form-control" id="phonenumber" name="phonenumber" placeholder="Phone Number"/>
                      </div>
                    </div>
                    <div class="col-md-12">		
                      <div class="input-box">
                        <input type="text" class="form-control" id="address" name="address" placeholder="Address Including Postcode"/>
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="input-box">
                      <select class="form-control">
                          <option value="which-services-requires" selected disabled>Which of our businesses do you require their service?</option>
                          <option value="HotSpec Consulting">HotSpec Consulting</option>
                          <option value="HotSpec Academy">HotSpec Academy</option>
                          <option value="HotSpec Care Services">HotSpec Care Services</option>
                          <option value="HotSpec Cleaning">HotSpec Cleaning</option>
                          <option value="La Hot Restaurant">La Hot Restaurant</option>
                          <option value="Hotspec Property">Hotspec Property</option>
                        </select>	
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="input-box">
                        <input class="form-control" type="text" name="yourbussiness" id="yourbussiness" placeholder="What industry is your business in?"/>
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="input-box">
                        <input type="text" class="form-control" name="servicesneed" id="servicesneed" placeholder="How soon do you need the service?"/>
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="input-box">
                        <textarea rows="4" class="form-control" name="additionaldeatils" id="additionaldeatils" placeholder="Any additional detail*"></textarea>
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="submit-btn-box ">
                        <button type="submit">submit</button>
                      </div>
                    </div>
                    </div>
                  </form>
                  </div>
                </div>
                </div>
            </div>
          </div>
        </div>
      </div>
    </section> -->

    <div class="modal fade popup-form" id="popup-form">
      <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
          <div class="modal-header">
            <h2 class="modal-title comman-heading">Enquiry <span> Form</span></h2>
            <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <form action="{{ url('/home/save_enquiry') }}" method="post" enctype="multipart/form-data" autocomplete="off" id="enquiry_form">
              @csrf
              <div class="row">
                <div class="col-md-12">
                  <div class="input-box">
                    <input type="text" class="form-control" id="fullname" name="fullname" placeholder="Full Name*"/>	
                    <p class="text-danger text-center" id="fullnameErr"></p>
                  </div>
                </div>

                <div class="col-md-12">
                  <div class="input-box">
                    <input type="email" class="form-control" id="email" name="email" placeholder="Email Address*"/>
                    <p class="text-danger text-center" id="emailErr"></p>
                  </div>
                </div>

                <div class="col-md-12">
                  <div class="input-box">
                    <input type="tel" class="form-control" id="phonenumber" name="phonenumber" placeholder="Phone Number*"/>
                    <p class="text-danger text-center" id="phoneErr"></p>
                  </div>
                </div>
                <div class="col-md-12">		
                  <div class="input-box">
                    <input type="text" class="form-control" id="address" name="address" placeholder="Address*"/>
                    <p class="text-danger text-center" id="addressErr"></p>
                  </div>
                </div>
                <div class="col-md-12">		
                  <div class="input-box">
                    <input type="text" class="form-control" id="postcode" name="postcode" placeholder="Postcode*"/>
                    <p class="text-danger text-center" id="postcodeErr"></p>
                  </div>
                </div>
                <?php /* <div class="col-md-12">
                  <div class="input-box">
                    <select class="form-control">
                      <option value="which-services-requires" selected disabled>Which of our businesses do you require their service?</option>
                      <option value="HotSpec Consulting">HotSpec Consulting</option>
                      <option value="HotSpec Academy">HotSpec Academy</option>
                      <option value="HotSpec Care Services">HotSpec Care Services</option>
                      <option value="HotSpec Cleaning">HotSpec Cleaning</option>
                      <option value="La Hot Restaurant">La Hot Restaurant</option>
                      <option value="Hotspec Property">Hotspec Property</option>
                    </select>	
                  </div>
                </div> */ ?>
                <div class="col-md-12 mb-4">
                  <div id="ms1" class="form-control"></div>
                  <p class="text-danger text-center" id="tab1Err"></p>
                </div>
                <div class="col-md-12 mb-4">
                  <div id="ms2" class="form-control"></div>
                  <p class="text-danger text-center" id="tab2Err"></p>
                </div>
                <div class="col-md-12 mb-4">
                  <div id="ms3" class="form-control"></div>
                  <p class="text-danger text-center" id="tab3Err"></p>
                </div>
                <div class="col-md-12 mb-4">
                  <div id="ms4" class="form-control"></div>
                  <p class="text-danger text-center" id="tab4Err"></p>
                </div>
                <div class="col-md-12 mb-4">
                  <div id="ms5" class="form-control"></div>
                  <p class="text-danger text-center" id="tab5Err"></p>
                </div>
                <div class="col-md-12 mb-4">
                  <div id="ms6" class="form-control"></div>
                  <p class="text-danger text-center" id="tab6Err"></p>
                </div>
                <!-- <div class="col-md-12">
                  <div class="input-box">
                    <input class="form-control" type="text" name="medicalcondition" id="medicalcondition" placeholder="What medical condition does the client have?*"/>
                    <p class="text-danger text-center" id="medicalconditionErr"></p>
                  </div>
                </div> -->
                <div class="col-md-12">
                  <div class="input-box">
                    <input type="text" class="form-control" name="additional" id="additional" placeholder="Any additional detail."/>
                  </div>
                </div>
              
                <div class="col-md-12">
                  <div class="submit-btn-box ">
                    <button type="button" id="enquiry_submit">submit</button>
                  </div>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>

	<!----------------------------------------------------------------------------------->
	<!-- <script>
    function showdetail(id)
    {
	$('#name').html($('#name'+id).html());
	$('#role').html($('#role'+id).html());
	$('#location').html('Location: '+$('#location'+id).val());
	$('#description').html($('#description'+id).html());
	$('#profileimg').attr('src',$('#profileimg'+id).attr('src'));
	$('#linkdin').attr('href',$('#linkdin'+id).val());
}
    </script> -->

<!--Start of Tawk.to Script-->
<!-- <div class="modal fade profile-modal" id="exampleModalCenter" tabindex="-2" role="dialog"
		aria-labelledby="exampleModalLongTitle" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<div class="profine-midil-box">
						<div class="expert-team-box">
							<img id="profileimg" src="images/Joe2.jpg" alt="" class="img-fluid">
						</div>
						<a href="" id="linkdin" class="profile-icon-in" target="_blank"><i
								class="fa fa-linkedin" aria-hidden="true"></i></a>

						<p class="adrian" id="name"></p>
						<p class="trainer" id="role"></p>
						<p class="trainer" id="location">Location: United Kingdom</p>
						<div id="description">
					
						</div>	
					</div>
				</div>

			</div>
		</div>
</div> -->
<!-- <script type="text/javascript">
	var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
	(function(){
		var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
		s1.async=true;
		s1.src='https://embed.tawk.to/5f68f0b54704467e89f0ff85/default';
		s1.charset='UTF-8';
		s1.setAttribute('crossorigin','*');
		s0.parentNode.insertBefore(s1,s0);
	})();
	</script> -->
<!--End of Tawk.to Script-->
<!-- <style>
.ui-timepicker-container{z-index:999999 !important}
</style> -->

<script>
  var input = document.querySelector("#phone");
  window.intlTelInput(input, {
  //allowDropdown: false,
  autoHideDialCode: false,
  //nationalMode: false,
  //autoPlaceholder: "polite",
  //dropdownContainer: document.body,
  //excludeCountries: ["us"],
  //formatOnDisplay: false,
  //geoIpLookup: function(callback) {
  //  $.get("http://ipinfo.io", function() {}, "jsonp").always(function(resp) {
  //    var countryCode = (resp && resp.country) ? resp.country : "";
  //     callback(countryCode);
  //  });
  //},
  //hiddenInput: "full_number",
  // initialCountry: "auto",
  //localizedCountries: { 'de': 'Deutschland' },
  // nationalMode: false,
  // onlyCountries: ['us', 'gb', 'ch', 'ca', 'do'],
  //placeholderNumberType: "MOBILE",
  preferredCountries: ["gb", "us"],
  separateDialCode: true,
  //dialCode: true,
  utilsScript: "{{ url('public/fassets/build/js/utils.js') }}",
  });
</script>

<div class="search-modal">
<div
class="modal fade"
id="exampleModal"
tabindex="-1"
role="dialog"
aria-labelledby="exampleModalLabel"
aria-hidden="true"
>
<div class="modal-dialog" role="document">
  <div class="modal-content">
    <div class="search-content">
      <button
        type="button"
        class="close"
        data-dismiss="modal"
        aria-label="Close"
      >
        <span aria-hidden="true"> &times; </span>
      </button>
      <div class="modal-body">
        <form>
          <div class="drop-search">
            <input
              type="search"
              class="form-control"
              id="recipient-name"
              placeholder="Search"
            />
            <button class="btn model-search">search</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
</div>
</div>

<script src="https://www.google.com/recaptcha/api.js?render=6LdZplYqAAAAAPXrvKfZp4VIR4drDknYsRJWvzEN"></script>
<script>
grecaptcha.ready(function () {
grecaptcha
  .execute("6LdZplYqAAAAAPXrvKfZp4VIR4drDknYsRJWvzEN", { action: "submit" })
  .then(function (token) {
    var response = document.getElementById("token3");
    response.value = token;
  });
});
</script>
<script>
function sendBookafreeconsultationForm() {
$.ajax({
  type: "post",
  url: "https://hotspecgroup.com/home/sendBookafreeconsultationEmail",
  data: $("#bookafreeconsultationFrm").serialize(),
}).done(function (msg) {
  $("#bookafreeconsultationFrm")[0].reset();
  //$("#bookafreeconsultationMsg").show();
  jQuery("#submitmodal").modal("show");
  jQuery("#business_consultation").modal("hide");
});
return false;
}
</script>
<script src="{{ url('public/fassets/build/js/intlTelInput.js') }}"></script>
<script src="https://code.jquery.com/jquery-latest.min.js"></script>
<script src="{{ url('public/fassets/build/js/intlTelInput-jquery.min.js') }}"></script>

<!-- <script>
/*var input = document.querySelector("#mobile_number2");
window.intlTelInput(input, {
  //allowDropdown: false,
    autoHideDialCode: false,
    //nationalMode: false,
      //autoPlaceholder: "polite",
  //dropdownContainer: document.body,
   //excludeCountries: ["us"],
  //formatOnDisplay: false,
  //geoIpLookup: function(callback) {
  //  $.get("http://ipinfo.io", function() {}, "jsonp").always(function(resp) {
  //    var countryCode = (resp && resp.country) ? resp.country : "";
  //     callback(countryCode);
  //  });
  //},
  //hiddenInput: "full_number",
  // initialCountry: "auto",
//localizedCountries: { 'de': 'Deutschland' },
  // nationalMode: false,
  // onlyCountries: ['us', 'gb', 'ch', 'ca', 'do'],
   //placeholderNumberType: "MOBILE",
  preferredCountries: ['gb', 'us'],
  separateDialCode: true,
  //dialCode: true,
  utilsScript: "build/js/utils.js",
});*/
$(function () {
    var code = "+44"; // Assigning value from model.
    $('#mobile_number2').val(code);
    $('#mobile_number2').intlTelInput({
        autoHideDialCode: true,
        autoPlaceholder: "ON",
        //dropdownContainer: document.body,
        formatOnDisplay: true,
        hiddenInput: "full_number",
        initialCountry: "auto",
        nationalMode: true,
        placeholderNumberType: "MOBILE",
        preferredCountries: ['gb','us'],
        separateDialCode: true
    });
    
});
</script> -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.13.0/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment-timezone/0.5.3/moment-timezone-with-data.min.js"></script>
<script>
function loadTimeZoneList() {
let select = document.getElementById("dropdownTimeZone");
select.innerHTML = "";
let browserTimeZone = moment.tz.guess();
let timeZones = moment.tz.names();
timeZones.forEach((timeZone) => {
  option = document.createElement("option");
  option.textContent = `${timeZone} (GMT${moment
    .tz(timeZone)
    .format("Z")})`;
  option.value = timeZone;
  if (timeZone == browserTimeZone) {
    option.selected = true;
  }
  select.appendChild(option);
});
}
function init() {
//loadDefaultDateTime();
loadTimeZoneList();
//submitDate();
}

init();
</script>
<link
rel="stylesheet"
href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css"
/>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.css"
/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.js"></script>
<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
<script src="{{ url('public/fassets/js/bootstrap.min.js') }}"></script>
<script src="{{ url('public/fassets/js/popper.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ url('public/fassets/js/lightbox-plus-jquery.min.js') }}"></script>
<script src="{{ url('public/fassets/js/owl.carousel.js') }}"></script>
<script src="{{ url('public/fassets/js/numscroller.js') }}"></script>
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
<script src="{{ url('public/fassets/magicsugest_plugin/magicsuggest.js') }}"></script>
<script src="{{ url('public/fassets/js/enquiry_form.js') }}"></script>
<script>
    $(function() {
        var ms1 = $('#ms1').magicSuggest({
            // data: ['New York','Los Angeles','Chicago','Houston','Philadelphia','Phoenix','San Antonio','San Diego','Dallas','San Jose','Jacksonville'],
            data: <?=$enqFormData->tab1_options?>,
            // value: ['1', '2']
        },'option1','<?=$enqFormData->tab1_title?>');
        var ms2 = $('#ms2').magicSuggest({
            data: <?=$enqFormData->tab2_options?>,
        },'option2','<?=$enqFormData->tab2_title?>');
        var ms3 = $('#ms3').magicSuggest({
            data: <?=$enqFormData->tab3_options?>,
        },'option3','<?=$enqFormData->tab3_title?>');
        var ms4 = $('#ms4').magicSuggest({
            data: <?=$enqFormData->tab4_options?>,
        },'option4','<?=$enqFormData->tab4_title?>');
        var ms5 = $('#ms5').magicSuggest({
            data: <?=$enqFormData->tab5_options?>,
        },'option5','<?=$enqFormData->tab5_title?>');
        var ms6 = $('#ms6').magicSuggest({
            data: <?=$enqFormData->tab6_options?>,
        },'option6','<?=$enqFormData->tab6_title?>');
    });
</script>

<script>
$(document).ready(function () {
if (!window.localStorage.getItem("notice-accepted")) {
  $("#show-cookies").fadeIn();
}
});

$(document).ready(function () {
$(".btn-success").on("click", function () {
  $("#show-cookies").fadeOut();
  window.localStorage.setItem("notice-accepted", "22");
});
});

$(window).scroll(function () {
if ($(window).scrollTop() >= 60) {
  $("header").addClass("header-fixed");
} else {
  $("header").removeClass("header-fixed");
}
});

function openCity(evt, cityName) {
var i, tabcontent, tablinks;
tabcontent = document.getElementsByClassName("tabcontent");
for (i = 0; i < tabcontent.length; i++) {
  tabcontent[i].style.display = "none";
}
tablinks = document.getElementsByClassName("tablinks");
for (i = 0; i < tablinks.length; i++) {
  tablinks[i].className = tablinks[i].className.replace(" active", "");
}
document.getElementById(cityName).style.display = "block";
evt.currentTarget.className += " active";
}
</script>

<!--Owl Carousel Slider Code Start Here-->
<script>
  $(".hotspec-banner-slider").owlCarousel({
  loop: true,
  margin:0,
  nav: false,
  dots: false,
  autoplay: true,
  autoplaySpeed: 2000,
  dotsSpeed: 3000,
  autoplayTimeout: 3000,
  autoplayHoverPause: true,
  responsive: {
    0: {
      items: 1,
      autoplay: true,
      autoplaySpeed: 2000,
    },
    580: {
      items: 1,
    },
    767: {
      items: 1,
    },
    992: {
      items: 1,
    },
    1000: {
      items: 1,
    },
  },
  });
  
  $(".aminities-slider").owlCarousel({
loop: true,
margin:2,
nav: false,
dots: false,
autoplay:true,
autoplaySpeed: 2000,
dotsSpeed: 3000,
autoplayTimeout: 3000,
autoplayHoverPause: true,
mouseDrag:true,
touchDrag:true,
responsive: {
  0: {
    items: 3,
    autoplay:false,
    autoplaySpeed: 2000,
  },
  580: {
    items: 3,
  },
  767: {
    items: 4,
  },
  992: {
    items: 6,
  },
  1000: {
    items: 6,
  },
},
});
  //		$( document ).ready(function() {
  //			$('.career-slider .owl-stage .active').addClass("opacity");
  //		});
  
  $(document).ready(function () {
    $(".search").click(function () {
      $(".user-searchbox").toggleClass("show");
    });
  });
  
  $(function () {
    $(window).scroll(function () {
      if ($(this).scrollTop() > 200) {
        $(".up-errow img").fadeIn();
      } else {
        $(".up-errow img").fadeOut();
      }
    });
  
    $(".back-top").click(function () {
      $("body,html").animate(
        {
          scrollTop: 0,
        },
        1600
      );
      return false;
    });
  });
  // $(".lenguage-select-box").click(function () {
  // 	$(".enguage-list").toggle();
  // });
  $(".drpo-dowon-img").click(function () {
  if ($(this).hasClass("icon-rotet")) {
    $(this).removeClass("icon-rotet");
  } else {
    $(".drpo-dowon-img.icon-rotet").removeClass("icon-rotet");
    $(this).addClass("icon-rotet");
  }
  });
  $(window).scroll(startCounter);
  function startCounter() {
  if ($(window).scrollTop() > 200) {
    $(window).off("scroll", startCounter);
    $(".numscroller").each(function () {
      var $this = $(this);
      jQuery({ Counter: 0 }).animate(
        { Counter: $this.text() },
        {
          duration: 8000,
          easing: "swing",
          step: function () {
            $this.text(Math.ceil(this.Counter));
          },
        }
      );
    });
  }
  }
  $("#myBtn").click(function () {
  $("#more").slideToggle("slow");
  var $this = $(this);
  $this.toggleClass("open");
  
  if ($this.hasClass("open")) {
    $this.html("Less");
  } else {
    $this.html("Read more..");
  }
  });
  
  $(".country_select").on("click", function () {
  if ($(".country_select ul").is(":visible")) {
    $(".country_select ul").slideUp("fast");
  } else {
    $(".country_select ul").slideDown("fast");
  }
  return false;
  });
  $(".country_select a").on("click", function () {
  var id = $(this).attr("href");
  var title = $(this).html();
  $(".country_select .select-btn").html(title);
  $(".country_select ul").slideUp("fast");
  return false;
  });
  
  $(".country_select1").on("click", function () {
  if ($(".country_select1 ul").is(":visible")) {
    $(".country_select1 ul").slideUp("fast");
  } else {
    $(".country_select1 ul").slideDown("fast");
  }
  return false;
  });
  
  $(".country_select1 a").on("click", function () {
  var id = $(this).attr("href");
  var title = $(this).html();
  $(".country_select1 .select-btn").html(title);
  $(".country_select1 ul").slideUp("fast");
  return false;
  });
  
  $(".lenguage-select").on("click", function () {
  if ($(".lenguage-select ul").is(":visible")) {
    $(".lenguage-select ul").slideUp("slow");
  } else {
    $(".lenguage-select ul").slideDown("slow");
  }
  return false;
  });
  $(".lenguage-select a").on("click", function () {
  var id = $(this).attr("href");
  var title = $(this).html();
  $(".lenguage-select .lenguage-select-box").html(title);
  $(".lenguage-select ul").slideUp("slow");
  return false;
  });
  $(".lenguage-select #other-lenguage").on("click", function () {
  $(".other-languagemodal").fadeIn().addClass("show");
  $(".close");
  });
  $(".other-languagemodal .close").on("click", function () {
  $(".other-languagemodal").fadeOut().removeClass("show");
  });
  
  $(".country_select1 a").on("click", function () {
  var id = $(this).attr("href");
  var title = $(this).html();
  $(".country_select1 .select-btn").html(title);
  $(".country_select1 ul").slideUp("fast");
  return false;
  });
  
  $("body").on("click", function () {
  $("#inputbox ul").slideUp("fast");
  });
  
  function saveexperience() {
  var country = jQuery("#countryname").val();
  var language = jQuery("#language").val();
  if (country != "" && language != "") {
    $.ajax({
      type: "POST",
      url: "https://hotspecgroup.com/home/saveexperience",
      data: { country: country, language: language },
      success: function (data) {
        jQuery(".experiencemsg").html(
          '<span class="alert alert-success">' + data + "</span>"
        );
  
        setTimeout(function () {
          jQuery(".experiencemsg").html("");
        }, 3000);
      },
    });
  }
  return false;
  }
</script>
<!--Owl Carousel Slider Code End Here-->

<!-- <script>
// 	$( function() {
//     $( "#date" ).datepicker({
// 		minDate : 0,
//           beforeShowDay: function(date){ return [date.getDay() == 6 || date.getDay() == 5 || date.getDay() == 4 || date.getDay() == 3 || date.getDay() == 2 || date.getDay() == 1,""]}
//           });
//   } );
//   $(document).ready(function(){     
//     $('#time').timepicker({
//         timeFormat: 'h:mm p',
//         interval: 60,
//         minTime: '10',
//         maxTime: '6:00pm',
//         startTime: '10:00',
// 		dynamic: true,
// 		dropdown: true,
//         //defaultTime: '10',
//         scrollbar: true
//     });
// });

// jQuery(document).ready(function($) {				
// 		jQuery(".allownumericwithdecimal").on("keypress keyup blur",function (event) {

// 			 jQuery(this).val(jQuery(this).val().replace(/[^0-9\.]/g,''));
// 				if ((event.which != 46 || $(this).val().indexOf('.') != -1) && (event.which < 48 || event.which > 57)) {
// 					event.preventDefault();
// 				}
// 		});
    
// 		jQuery(".allownumericwithoutdecimal").on("keypress keyup blur",function (event) {    
// 		   jQuery(this).val(jQuery(this).val().replace(/[^\d].+/, ""));
// 		   var phone=jQuery(this).val();
// 		     if(phone.length>9)
// 			 {
// 				event.preventDefault();
//                 return false;				
// 			 }
// 			if ((event.which < 48 || event.which > 57)) {
// 				event.preventDefault();
// 			}
// 		});
    
    
// 	});

///accessibility seeting

// function checkvalid()
//  {
// 	 flag=0;
//   if(!jQuery('#term_condition').is(":checked"))
//   {	
// 	flag=1;  
//   }	
//  if(!jQuery('#privacy_policy').is(":checked"))
//   {
// 	flag=1;  	
//   }	

//   if(flag==1)
// 	{		
// 	  jQuery('.gtstartbtn').prop('disabled', true);
// 	  jQuery('.gtstartbtn').css("opacity", "0.5");

// 	}else
// 	{
// 	  jQuery('.gtstartbtn').prop('disabled', false);
// 	  jQuery('.gtstartbtn').css("opacity", "1");
// 	} 
//  }

//  function checkvalid1()
//  {
// 	var code = $("#mobile_number5").intlTelInput("getSelectedCountryData").dialCode;
// 	$('#phone_code_consulting').val('+'+code);
// 	var code = $("#mobile_number2").intlTelInput("getSelectedCountryData").dialCode;
// 	$('#phone_code_home').val('+'+code);
// 	flag=0;
//   //if(!jQuery('#check1').is(":checked"))
//   //{	
// //	flag=1;  
//   //}	
//  if(!jQuery('#privacy_policy1').is(":checked"))
//   {
// 	flag=1;  	
//   }	

//   if(flag==1)
// 	{		
// 	  jQuery('.gtstartbtn').prop('disabled', true);
// 	  jQuery('.gtstartbtn').css("opacity", "0.5");

// 	}else
// 	{
// 	  jQuery('.gtstartbtn').prop('disabled', false);
// 	  jQuery('.gtstartbtn').css("opacity", "1");
// 	} 
//  }

//  function checkvalid2()
{
 flag=0;

if(!jQuery('#privacy_policy2').is(":checked"))
{
flag=1;  	
}	

if(flag==1)
{		
  jQuery('.gtstartbtn').prop('disabled', true);
  jQuery('.gtstartbtn').css("opacity", "0.5");

}else
{
  jQuery('.gtstartbtn').prop('disabled', false);
  jQuery('.gtstartbtn').css("opacity", "1");
} 
}
</script> -->

<!--Accessibility Setting Code Start Here-->
<script>
$(document).ready(function () {
$("#toggleAccessPanel").click(function () {
  $(this).parent().toggleClass("visible");
});
var $affectedElements = $("p, a, li, h1, h2, h3, h4, h5, h6"); // Can be extended, ex. $("div, p, span.someClass")

// Storing the original size in a data attribute so size can be reset
$affectedElements.each(function () {
  var $this = $(this);
  $this.data("orig-size", $this.css("font-size"));
});

$("#fontIncrease").click(function () {
  changeFontSize(1);
});

$("#fontDecrease").click(function () {
  changeFontSize(-1);
});

$("#resetfont").click(function () {
  $affectedElements.each(function () {
    var $this = $(this);
    $this.css("font-size", $this.data("orig-size"));
  });
});

function changeFontSize(direction) {
  $affectedElements.each(function () {
    var $this = $(this);
    $this.css("font-size", parseInt($this.css("font-size")) + direction);
  });
}

$("#underlineLinks").click(function () {
  $("body").toggleClass("ancor-decoration");
});
$("#highlightLinks").click(function () {
  $("body").toggleClass("ancor-highlight");
});
/// cange multipal body color
$(".color").click(function () {
  var color = $(this).attr("data-value");
  $("body").css("background-color", color).removeClass("textcolor-white");
});
$(".blue").click(function () {
  $("body").addClass("textcolor-white");
});

$(".share-btn").click(function () {
  $(".social").slideToggle();
  return false;
});
});

</script>
<!--Accessibility Setting Code End Here-->
@if($seg1 == '')
  <script type="text/javascript">
    $(window).on('load', function() {
      $('#popup-form').modal('show');
    });
  </script>
@endif
<!-- <script src="js/custome-script3.js"></script> -->
<!----------------------------------------------------------------------------------->
  <?php 
    $swal_session = array();
    $swalflag = 0;
    
    if(Session::has('swal_session')){
        $swal_session = session('swal_session');
        $swalflag = 1;
        Session::forget('swal_session');
    } 
  ?>
  <script>
    var swalflag = '<?=$swalflag?>';
    $(document).ready(function(){
        toastr.options = {
            "debug": false,
            //   "positionClass": "toast-bottom-full-width",
            "positionClass": "toast-bottom-right",
            "onclick": null,
            "fadeIn": 300,
            "fadeOut": 1000,
            "timeOut": 5000,
            "extendedTimeOut": 1000
        }
        if(swalflag == '1'){
            swal({
                title: "<?=(!empty($swal_session))?$swal_session['title']:''?>",
                text: "<?=(!empty($swal_session))?$swal_session['text']:''?>",
                icon: "<?=(!empty($swal_session) && isset($swal_session['icon']))?$swal_session['icon']:'success'?>",
                button: "Close",
            });
            $(".swal-text, .swal-footer").addClass('text-center');
            $(".swal-button--confirm").addClass('btn-success');
        }
    });
    $('.subscribeBtn').click(function(){
      // var formID = $(this).closest("form").attr("id");
      var frm = $('#subscribeForm');
      var formData = new FormData(frm[0]);
      $.ajax({
          type: "POST",
          url: "<?php echo url('home/save_subscriber') ?>",
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json',
          cache: 'false',
          success: function(res){
              console.log(res);
              if(res.error != undefined){
                  
                  if(res.error.email != undefined && res.error.email != ''){
                      // toastr.options.positionClass = 'toast-bottom-right';
                      toastr.error(res.error.email);
                  }
                  
              }else{
                  if(res.msg == 'success'){
                      //window.location.reload();
                      frm[0].reset();
                      toastr.success('You have successfully subscribed.');
                  }else if(res.err == 'fail'){
                      toastr.error('Something went wrong. Please try again!');
                  }
              }
          }
      });
    });
  </script>
</body>
</html>