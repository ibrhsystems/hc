@extends("_layouts.main")
@section("content")
<?php /* <!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <title>review</title>
    <meta property="og:title" content="" />
    <meta property="og:type" content="" />
    <meta property="og:url" content="" />
    <meta property="og:image" content="" />
    <meta property="og:site_name" content="HotSpec Group" />
    <meta property="fb:app_id" content="153607476069216" />
    <meta property="og:description" content="" />
    <meta name="description" content="HotSpec Group" />
    <meta name="keywords" content="HotSpec Group" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1, shrink-to-fit=no"
    />
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="css/bootstrap.css" />
    <link rel="stylesheet" href="css/font-awesome.min.css" />
    <link rel="stylesheet" href="css/owl.carousel.css" />
    <link rel="stylesheet" href="fonts/MyriadPro-Light.otf" />
    <link rel="stylesheet" href="css/style.css" />
    <link rel="stylesheet" href="build/css/intlTelInput.css" />
    <link rel="stylesheet" href="build/css/demo.css" />
    <link rel="stylesheet" href="css/cutsome-style3.css" />
    <link
      rel="icon"
      href="images/favicon-16x16.png"
      type="images/png"
      sizes="16x16"
    />
    <link
      href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
      rel="stylesheet"
    />
    <script src="https://smtpjs.com/v3/smtp.js"></script>
    <script src="js/smtp.js"></script>

    <!--<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>-->
    <script>
      function seturl(action) {
        $("#gsearchform").attr("action", action);
      }
    </script>
    <!--<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>-->
  </head>
  <body>
    <!--Header Section-->
    <header>
      <div class="container p-0">
        <nav class="navbar navbar-expand-lg navbar-dark">
          <a class="navbar-brand" href="https://hotspecgroup.com/">
            <!-- <img src="images/logo-group.png" alt="logo"> -->
            <img
              src="images/hotspec-care-logo2.png"
              alt="logo"
              class="hotspec-care-logo"
            />
          </a>
          <button
            class="navbar-toggler"
            type="button"
            data-toggle="collapse"
            data-target="#sidenav"
            aria-controls="sidenav"
            aria-expanded="false"
            aria-label="Toggle navigation"
          >
            <span class="navbar-toggler-icon bar-1"></span>
            <span class="navbar-toggler-icon bar-2"></span>
            <span class="navbar-toggler-icon bar-3"></span>
          </button>

          <div class="collapse navbar-collapse sidenav" id="sidenav">
            <!--<a href="javascript:void(0)" class="closebtn" onclick="closeNav()"></a>-->
            <ul class="navbar-nav ml-auto">
              <li class="nav-item">
                <a class="nav-link" href="https://www.hotspecgroup.com/">
                  <i class="fa fa-home home-icon"></i>
                </a>
              </li>
              <li class="nav-item main_dropdown">
                <a class="nav-link" href="#">group</a>
                <img
                  class="drpo-dowon-img"
                  src="images/prev-down.png"
                  alt=""
                  data-toggle="dropdown"
                  aria-haspopup="true"
                  aria-expanded="false"
                />
                <div
                  class="dropdown-menu more_dropdown"
                  aria-labelledby="dropdown01"
                >
                  <ul>
                    <li class="nav-item">
                      <a class="nav-link" href="https://hotspecconsulting.com/"
                        >HotSpec Consulting</a
                      >
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" href="https://hotspecacademy.com/"
                        >HotSpec Academy</a
                      >
                    </li>
                    <li class="nav-item">
                      <a
                        class="nav-link"
                        href="https://hotspeccareservices.co.uk/"
                        >HotSpec Care Services</a
                      >
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" href="https://hotspeccleaning.co.uk/"
                        >HotSpec Cleaning</a
                      >
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" href="#">La Hot Restaurant</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" href="#">HotSpec Property</a>
                    </li>
                  </ul>
                </div>
              </li>
              <li class="nav-item main_dropdown">
                <a class="nav-link" href="about.html">Our Care Solutions</a>
                <!-- <img class="drpo-dowon-img" src="images/prev-down.png" alt="" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
										<div class="dropdown-menu more_dropdown" aria-labelledby="dropdown01">
											<ul>
												<li class="nav-item">
													<a class="nav-link " href="https://www.hotspecgroup.com/services/detail/business-service">Business services</a>
												</li>
												<li class="nav-item">
													<a class="nav-link " href="https://www.hotspecgroup.com/services/detail/technical-services">Technical SERVICES</a>
												</li>
												<li class="nav-item">
													<a class="nav-link " href="https://www.hotspecgroup.com/services/detail/tailored-services">Tailored services</a>
												</li>
												<li class="nav-item">
													<a class="nav-link " href="https://www.hotspecgroup.com/services/detail/market-research">Market Research</a>
												</li>
												<li class="nav-item">
													<a class="nav-link " href="https://www.hotspecgroup.com/services/detail/training">Training</a>
												</li>
			
											</ul>
										</div> -->
              </li>
              <li class="nav-item main_dropdown">
                <a class="nav-link" href="ourservices.html">Our Services</a>
                <img
                  class="drpo-dowon-img"
                  src="images/prev-down.png"
                  alt=""
                  data-toggle="dropdown"
                  aria-haspopup="true"
                  aria-expanded="false"
                />
                <div
                  class="dropdown-menu more_dropdown"
                  aria-labelledby="dropdown01"
                >
                  <ul>
                    <li class="nav-item">
                      <a class="nav-link" href="careservices.html"
                        >Our Care Services
                      </a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" href="staffingsolution.html"
                        >Staffing Solutions</a
                      >
                    </li>
                  </ul>
                </div>
              </li>
              <li class="nav-item main_dropdown">
                <a class="nav-link" href="review.html" target="_blank"
                  >Reviews</a
                >
              </li>
              <li class="nav-item main_dropdown more-after">
                <a class="nav-link" href="career.html" target="_blank"
                  >Careers</a
                >
                <img
                  class="drpo-dowon-img"
                  src="images/prev-down.png"
                  alt=""
                  data-toggle="dropdown"
                  aria-haspopup="true"
                  aria-expanded="false"
                />
                <div
                  class="dropdown-menu more_dropdown"
                  aria-labelledby="dropdown01"
                >
                  <ul>
                    <li class="nav-item">
                      <a class="nav-link" href="#">Open Roles</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" href="#">Resources </a>
                    </li>
                  </ul>
                </div>
              </li>
              <li class="nav-item get-tuch">
                <a class="nav-link" href="contact.html" target="_blank"
                  >Get In Touch</a
                >
              </li>
            </ul>
          </div>
          <div class="user-search">
            <form
              action="https://hotspecgroup.com/home/search"
              id="gsearchform"
            >
              <div class="user-searchbox">
                <div class="dashbod-headerselectbox">
                  <select onChange="seturl(this.value)">
                    <option value="https://hotspecgroup.com/home/search">
                      All
                    </option>
                    <option value="https://hotspecgroup.com/services">
                      Services
                    </option>
                    <option value="https://hotspecgroup.com/programme">
                      Programmes
                    </option>
                    <option value="https://hotspecgroup.com/news">News</option>
                    <option value="https://hotspecgroup.com/blog">Blog</option>
                    <option value="https://hotspecgroup.com/career">
                      Careers
                    </option>
                  </select>
                  <div class="form-righticonbox">
                    <img src="images/select-arrow.png" alt="" />
                  </div>
                </div>
                <input
                  type="text"
                  id="search"
                  name="search"
                  class="form-control"
                  placeholder="Search"
                />
              </div>
              <div class="search"></div>
            </form>
            <div class="user-icon">
              <img src="images/user.png" alt="" />
              <ul>
                <li><a href="https://hotspecgroup.com/login">Login</a></li>
                <li><a href="https://hotspecgroup.com/sign-up">sign up</a></li>
              </ul>
            </div>
          </div>
        </nav>
      </div>
    </header> */ ?>

    <!--Top banner-->
    <section class="hero-banner stories-hero-banner">
      <div class="item">
        @php $url = $title = '';  @endphp
        @if(isset($banners))
          @php 
            $url = url(IMAGE_PATH.$banners->image); 
            $titleArr = explode(' ', $banners->main_title);
            $lastWord = end($titleArr);
            array_pop($titleArr);
            $title = implode(' ',$titleArr).' <span class="tc-orange_red">'.$lastWord.'</span>';
          @endphp
        @endif
        <div class="banner-slider" style="background-image: url({{ $url }})"
        >
          <div class="banner_frame">
            
            <img src="{{ url('public/fassets/images/review-banner-image2.png') }}" alt="" class="img-fluid" />
          </div>
          <div class="container">
            <div class="row">
              <div class="banner-content">
                <h2 class="tc-sapphire">

                  <!-- WE <span class="tc-orange_red"> RECORD </span> HIGH SUCCESS
                  <span class="tc-orange_red"> RATES </span> -->
                  {!! $title !!}
                </h2>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!--our work-->
    <section class="stories-banner">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="stories-heading">
              <h2 class="tc-sapphire">
              TESTIMONIALS AND  <span class="tc-orange_red"> REVIEWS </span>
              </h2>
            </div>
            <?php /* <div class="row">
              <div class="col-6">
                <div class="success-link">
                  <!-- <a href="success-stories.html" class="cundition-right cundition-active">SUCCESS STORIES</a> -->
                  <a href="#" class="cundition-right cundition-active"
                    >SUCCESS STORIES</a
                  >
                </div>
              </div>
              <div class="col-6">
                <div class="success-link">
                  <!-- <a href="testimonials-and-reviews.html" class="cundition-right">TESTIMONIALS AND REVIEWS</a> -->
                  <a href="#" class="cundition-right"
                    >TESTIMONIALS AND REVIEWS</a
                  >
                </div>
              </div>
            </div> */ ?>
          </div>
          @if(sizeof($s_stories))
          @foreach($s_stories as $list)
          <div class="col-lg-4 col-md-6 d-flex">
            <div class="success-box">
              <!-- <a href="https://www.hotspecgroup.com/success-stories/detail/8"> -->
              <a href="#">
                <div class="success-img">
                  <img
                    src="{{ url(IMAGE_PATH.$list->image) }}"
                    alt=""
                    class="img-fluid"
                  />
                </div>
                <div class="success-text">
                  <h4>
                    <span class="tc-sapphire">
                      {{ $list->title }}
                      </span>
                  </h4>
                  <p>
                    {!! $list->description !!}
                  </p>
                </div>
                <div class="rating-box">
                  <ul>
                    @if($list->stars >= 1)
                    @for($i=0; $i<$list->stars; $i++)
                      <li><i class="fa fa-star" aria-hidden="true"></i></li>
                    @endfor
                    @endif
                    <?php /* <li><i class="fa fa-star" aria-hidden="true"></i></li>
                    <li><i class="fa fa-star" aria-hidden="true"></i></li>
                    <li><i class="fa fa-star" aria-hidden="true"></i></li>
                    <li><i class="fa fa-star" aria-hidden="true"></i></li> */ ?>
                  </ul>
                </div>
                <div class="success-icon-box">
                  <span class="tc-orange_red success-date">
                    <img
                      src="{{ url('public/fassets/images/user-icon.png') }}"
                      alt=""
                      class="img-fluid"
                    />{{ $list->review_by }}
                  </span>
                  <span class="tc-orange_red success-date">
                    <img
                      src="{{ url('public/fassets/images/clander-icon.png') }}"
                      alt=""
                      class="img-fluid"
                    />{{ date('F, d, Y', strtotime($list->review_date)) }}
                  </span>
                </div>
              </a>
            </div>
          </div>
          @endforeach
          @else
              <p class="text-danger text-center" >No Result Found.</p>
          @endif
          <?php /* 
          <div class="col-lg-4 col-md-6 d-flex">
            <div class="success-box">
              <!-- <a href="https://www.hotspecgroup.com/success-stories/detail/7"> -->
              <a href="#">
                <div class="success-img">
                  <img
                    src="{{ url('public/fassets/images/review-image1.png') }}"
                    alt=""
                    class="img-fluid"
                  />
                </div>
                <div class="success-text">
                  <h4>
                    <span class="tc-sapphire"
                      >Business Analyst Role Secured</span
                    >
                  </h4>
                  <p>
                    <span
                      style="
                        font-size: 14.6667px;
                        white-space: pre-wrap;
                        font-family: Arial;
                        color: rgb(35, 31, 32);
                      "
                    >
                      I secured my Business Analyst role after going through
                      hands-on training with HotSpec Group. Thank you for your
                      quality training standard and work experience on live
                      projects. That really helped me acquire needed skill sets
                      and built my confidence.
                    </span>
                  </p>
                </div>
                <div class="rating-box">
                  <ul>
                    <li><i class="fa fa-star" aria-hidden="true"></i></li>
                    <li><i class="fa fa-star" aria-hidden="true"></i></li>
                    <li><i class="fa fa-star" aria-hidden="true"></i></li>
                    <li><i class="fa fa-star" aria-hidden="true"></i></li>
                    <li><i class="fa fa-star" aria-hidden="true"></i></li>
                  </ul>
                </div>
                <div class="success-icon-box">
                  <span class="tc-orange_red success-date">
                    <img
                      src="{{ url('public/fassets/images/user-icon.png') }}"
                      alt=""
                      class="img-fluid"
                    />I.O
                  </span>
                  <span class="tc-orange_red success-date">
                    <img
                      src="{{ url('public/fassets/images/clander-icon.png') }}"
                      alt=""
                      class="img-fluid"
                    />September 25, 2020
                  </span>
                </div>
              </a>
            </div>
          </div>
          <div class="col-lg-4 col-md-6 d-flex">
            <div class="success-box">
              <a href="#">
                <div class="success-img">
                  <img
                    src="{{ url('public/fassets/images/review-image1.png') }}"
                    alt=""
                    class="img-fluid"
                  />
                </div>
                <div class="success-text">
                  <h4>
                    <span class="tc-sapphire"
                      >Business Analyst Role Secured</span
                    >
                  </h4>
                  <p>
                    <span
                      style="
                        font-size: 14.6667px;
                        white-space: pre-wrap;
                        font-family: Arial;
                        color: rgb(35, 31, 32);
                      "
                      >I was impacted by the wide range of expertise and
                      technical skills in providing excellent business solutions
                      Hotspec Group offers.</span
                    >
                  </p>
                </div>
                <div class="rating-box">
                  <ul>
                    <li><i class="fa fa-star" aria-hidden="true"></i></li>
                    <li><i class="fa fa-star" aria-hidden="true"></i></li>
                    <li><i class="fa fa-star" aria-hidden="true"></i></li>
                    <li><i class="fa fa-star" aria-hidden="true"></i></li>
                    <li><i class="fa fa-star" aria-hidden="true"></i></li>
                  </ul>
                </div>
                <div class="success-icon-box">
                  <span class="tc-orange_red success-date">
                    <img
                      src="{{ url('public/fassets/images/user-icon.png') }}"
                      alt=""
                      class="img-fluid"
                    />D. A.
                  </span>
                  <span class="tc-orange_red success-date">
                    <img
                      src="{{ url('public/fassets/images/clander-icon.png') }}"
                      alt=""
                      class="img-fluid"
                    />September 25, 2020
                  </span>
                </div>
              </a>
            </div>
          </div>
          <div class="col-lg-4 col-md-6 d-flex">
            <div class="success-box">
              <a href="#">
                <div class="success-img">
                  <img
                    src="{{ url('public/fassets/images/review-image1.png') }}"
                    alt=""
                    class="img-fluid"
                  />
                </div>
                <div class="success-text">
                  <h4>
                    <span class="tc-sapphire"
                      >Business Analyst Role Secured</span
                    >
                  </h4>
                  <p>
                    <span
                      style="
                        font-size: 14.6667px;
                        white-space: pre-wrap;
                        font-family: Arial;
                        color: rgb(35, 31, 32);
                      "
                    >
                      HotSpec Group helped me to identify my strong points and
                      pointed me towards my dream career path. I will strongly
                      recommend them for your career development.
                    </span>
                  </p>
                </div>
                <div class="rating-box">
                  <ul>
                    <li><i class="fa fa-star" aria-hidden="true"></i></li>
                    <li><i class="fa fa-star" aria-hidden="true"></i></li>
                    <li><i class="fa fa-star" aria-hidden="true"></i></li>
                    <li><i class="fa fa-star" aria-hidden="true"></i></li>
                    <li><i class="fa fa-star" aria-hidden="true"></i></li>
                  </ul>
                </div>
                <div class="success-icon-box">
                  <span class="tc-orange_red success-date">
                    <img
                      src="{{ url('public/fassets/images/user-icon.png') }}"
                      alt=""
                      class="img-fluid"
                    />Sharon K.
                  </span>
                  <span class="tc-orange_red success-date">
                    <img
                      src="{{ url('public/fassets/images/clander-icon.png') }}"
                      alt=""
                      class="img-fluid"
                    />September 25, 2020
                  </span>
                </div>
              </a>
            </div>
          </div>
          <div class="col-lg-4 col-md-6 d-flex">
            <div class="success-box">
              <a href="#">
                <div class="success-img">
                  <img
                    src="{{ url('public/fassets/images/review-image1.png') }}"
                    alt=""
                    class="img-fluid"
                  />
                </div>
                <div class="success-text">
                  <h4>
                    <span class="tc-sapphire"
                      >Business Analyst Role Secured</span
                    >
                  </h4>
                  <p>
                    <span
                      style="
                        font-size: 14.6667px;
                        white-space: pre-wrap;
                        font-family: Arial;
                        color: rgb(35, 31, 32);
                      "
                    >
                      I have started building a career in a&nbsp; field I really
                      enjoy while developing&nbsp; new skills and refining some
                      of the ones I came in with. This&nbsp; experience has
                      opened a plethora&nbsp; of opportunities for me.
                    </span>
                  </p>
                </div>
                <div class="rating-box">
                  <ul>
                    <li><i class="fa fa-star" aria-hidden="true"></i></li>
                    <li><i class="fa fa-star" aria-hidden="true"></i></li>
                    <li><i class="fa fa-star" aria-hidden="true"></i></li>
                    <li><i class="fa fa-star" aria-hidden="true"></i></li>
                    <li><i class="fa fa-star" aria-hidden="true"></i></li>
                  </ul>
                </div>
                <div class="success-icon-box">
                  <span class="tc-orange_red success-date">
                    <img
                      src="{{ url('public/fassets/images/user-icon.png') }}"
                      alt=""
                      class="img-fluid"
                    />Abi A.
                  </span>
                  <span class="tc-orange_red success-date">
                    <img
                      src="{{ url('public/fassets/images/clander-icon.png') }}"
                      alt=""
                      class="img-fluid"
                    />September 25, 2020
                  </span>
                </div>
              </a>
            </div>
          </div>
          */ ?>
        </div>
      </div>
    </section>

  <!--Amenities-->
  @include('amenities')

    <?php /* <!--Footer-->
    <footer class="bg-sapphire">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="footer-links bg-orange_red">
              <a href="#">GROUP</a>
              <a href="about.html">Our Care Solutions</a>
              <a href="ourservices.html">OUR SERVICES</a>
              <a href="review.html">Reviews</a>
              <a href="career.html">Careers</a>
              <a href="contact.html" target="_blank">GET IN TOUCH</a>
              <a href="#">SITEMAP</a>
            </div>
          </div>
          <div class="col-md-12">
            <div class="footer-list">
              <div class="footer-logo-icon">
                <a href="https://hotspecgroup.com/"
                  ><img
                    src="images/footer-logo-icon.png"
                    alt=""
                    class="img-fluid"
                /></a>
              </div>
              <div class="address-box">
                <img src="images/location.png" alt="" class="img-fluid" />
                <span>21 Lostock Boulevard, Leyland, United kingdom</span>
              </div>
              <div class="address-box">
                <img src="images/call.png" alt="" class="img-fluid" />
                <span> 01772224390, 07588660179</span>
              </div>
              <div class="address-box">
                <img src="images/massage.png" alt="" class="img-fluid" />
                <a href="mailto:info@hotspecgroup.com">info@hotspecgroup.com</a>
              </div>
              <div class="address-box">
                <img src="images/globe-o.png" alt="" class="img-fluid" />
                <!-- <a href="http://www.hotspecgroup.com/" target="_blank">  www.hotspecgroup.com</a> -->
                <a href="http://www.hotspecgroup.com/" target="_blank">
                  careservices@hotspecgroup.com</a
                >
              </div>

              <!--Language select code start here-->
              <!--Language select end code here-->
            </div>
          </div>
          <div class="col-md-12 text-center">
            <div class="subscribe-form">
              <form action="">
                <input
                  type="email"
                  id="emailID"
                  name="emailID"
                  placeholder="email address"
                  autofocus
                />
                <button class="submit-btn" type="submit">submit</button>
              </form>
            </div>
          </div>
        </div>
      </div>
      <div class="footer-coppyright">
        <div class="container">
          <div class="row">
            <div class="col-md-12">
              <ul class="copy-box">
                <li>
                  © HotSpec Group 2024 <span class="line"> | </span> All Rights
                  Reserved
                </li>

                <li class="coppyright-logo">
                  <a href="https://hotspecgroup.com/">
                    <img
                      src="images/footer-logo.png"
                      alt=""
                      class="img-fluid"
                    />
                  </a>
                </li>
                <li>
                  <a href="https://hotspecgroup.com/terms-and-conditions"
                    >Terms and Conditions</a
                  >
                  <span class="line"> | </span>
                  <a href="https://hotspecgroup.com/privacy-policy"
                    >Privacy Policy</a
                  >
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </footer>

    <!--accessibility setting-->
    <div id="accessPanel" class="accessibility-panel" accesskey="q">
      <button id="toggleAccessPanel">
        <i class="fa fa-universal-access"></i>
        <i class="fa fa-times" style="display: none"></i>
      </button>
      <div class="accessibility-innrbox">
        <div class="accessibility-group">
          <p>font resize</p>
          <button id="fontIncrease">
            <i class="fa fa-plus"></i>Increase font size
          </button>
          <button id="fontDecrease">
            <i class="fa fa-minus"></i>Decrease font size
          </button>
          <button id="resetfont">
            <i class="fa fa-repeat"></i>Reset font size
          </button>
          <button id="underlineLinks">
            <i class="fa fa-link"></i>Underline links
          </button>
          <button id="highlightLinks">
            <i class="fa fa-link"></i>Highlight links
          </button>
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
    <div class="social-icons">
      <a href="https://www.facebook.com/HotSpecGroup" target="_blank">
        <i class="fa fa-facebook"></i>
      </a>
      <a href="https://www.instagram.com/hotspecgroup/?hl=en" target="_blank">
        <i class="fa fa-instagram"></i>
      </a>
      <a href="https://g.page/HotSpecGroup?we" target="_blank">
        <i class="fa fa-google"></i>
      </a>
      <a
        href="https://www.youtube.com/channel/UCDhCSHPWe99Bri37we5Z3SA"
        target="_blank"
      >
        <i class="fa fa-youtube-play"></i>
      </a>
      <a
        href="https://www.linkedin.com/company/hotspec-group/?viewAsMember=true"
        target="_blank"
      >
        <i class="fa fa-linkedin"></i>
      </a>
      <a href="https://twitter.com/HotSpecGroup" target="_blank">
        <i class="fa fa-twitter"></i>
      </a>
    </div>
    <!--Scroll top button-->
    <a href="#" class="up-errow"><img src="images/up-errow.png" alt="" /></a>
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
  utilsScript: "build/js/utils.js",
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
<script src="build/js/intlTelInput.js"></script>
<script src="https://code.jquery.com/jquery-latest.min.js"></script>
<script src="build/js/intlTelInput-jquery.min.js"></script>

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
});*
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
<script src="js/bootstrap.min.js"></script>
<script src="js/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/lightbox-plus-jquery.min.js"></script>
<script src="js/owl.carousel.js"></script>
<script src="js/numscroller.js"></script>
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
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
  margin: 10,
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

<script type="text/javascript">
$(window).on('load', function() {
    $('#popup-form').modal('show');
});
</script>
<!-- <script src="js/custome-script3.js"></script> -->
<!---------------------------------------------------------------------------------------------->
  </body>
</html> */ ?>
@endsection()