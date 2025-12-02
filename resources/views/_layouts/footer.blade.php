  <!--Footer-->

  @php 
    $commonmodel = new App\Models\Common_model;
    $settings = $commonmodel->get_setting();
  @endphp

  <footer class="bg-sapphire">
      <div class="container">
          <div class="row">
            <div class="col-md-12">
              <div class="footer-links bg-orange_red">
                <a href="https://www.hotspecgroup.com/" target="_blank">GROUP</a>
                <a href="{{ url('/about') }}">Our Care Solutions</a>
                <a href="{{ url('/ourservices') }}">OUR SERVICES</a>
                <a href="{{ url('/staffingsolution') }}">Staffing Solutions</a>
                <a href="{{ url('/review') }}">Reviews</a>
                <a href="{{ url('/career') }}">Careers</a>
                <a href="{{ url('/contact') }}">GET IN TOUCH</a>
                <a href="#">SITEMAP</a>
              </div>
            </div>
            <div class="col-md-12">
              <div class="footer-list">
                <div class="footer-logo-icon">
                  <a href="{{ url('/') }}"><img src="{{ url('public/fassets/images/footer-logo-icon.png') }}" alt="" class="img-fluid"></a>
                </div>
                <div class="address-box">
                  <img src="{{ url('public/fassets/images/location.png') }} " alt="" class="img-fluid">
                  <span>{{ $settings->address }}</span>
                </div>
                <div class="address-box">
                  <img src="{{ url('public/fassets/images/call.png') }}" alt="" class="img-fluid">
                  <span> {{ $settings->phone.', '.$settings->phone2 }}</span>
                </div>
                <div class="address-box main-mail-box">
                  <img src="{{ url('public/fassets/images/massage.png') }}" alt="" class="img-fluid">
                  <div class=inner-mail-box>
                      <a href="mailto:{{ $settings->email }}">{{ $settings->email }}</a>
                  <a href="mailto:{{ $settings->email2 }}">{{ $settings->email2 }}</a>
                  </div>
                </div>
                <div class="address-box">
                  <img src="{{ url('public/fassets/images/globe-o.png') }}" alt="" class="img-fluid">
                  <!-- <a href="http://www.hotspecgroup.com/" target="_blank">  www.hotspecgroup.com</a> -->
                  <a href="{{ $settings->website }}" target="_blank"> {{ $settings->website }}</a>
                </div>

                <!--Language select code start here-->
                <!--Language select end code here-->
              </div>
            </div>
            <div class="col-md-12 text-center">
              <div class="subscribe-form">
                <form action="" method="post" name="subscribeForm" id="subscribeForm">
                  @csrf
                  <input
                    type="email"
                    id="emailID"
                    name="email"
                    placeholder="email address"
                    value=""
                  />
                  <button class="submit-btn subscribeBtn" type="button">submit</button>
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
                  <li>© HotSpec Group {{ date('Y') }} <span class="line"> | </span> All Rights Reserved </li>

                  <li class="coppyright-logo">
                    <a href="https://hotspecgroup.com/">
                      <img src="{{ url('public/fassets/images/footer-logo.png') }}" alt="" class="img-fluid">
                    </a>
                  </li>
                  <li>
                    <a href="{{ url('/terms-conditions') }}">Terms and Conditions</a>
                    <span class="line"> | </span>
                    <a href="{{ url('/privacy-policy') }}">Privacy Policy</a>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </div>
    </footer>

    