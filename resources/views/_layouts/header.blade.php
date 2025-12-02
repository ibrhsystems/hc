    @php 
      $commonmodel = new App\Models\Common_model;
    @endphp
    <header>
      <div class="container p-0">
        <nav class="navbar navbar-expand-lg navbar-dark">
            <a class="navbar-brand" href="{{ url('/') }}">
              <!-- <img src="images/logo-group.png" alt="logo"> -->
              <img src="{{ url('public/fassets/images/hotspec-care-logo2.png') }}" alt="logo" class="hotspec-care-logo">
            </a>
          <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#sidenav"
            aria-controls="sidenav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon bar-1"></span>
            <span class="navbar-toggler-icon bar-2"></span>
            <span class="navbar-toggler-icon bar-3"></span>
          </button>

          <div class="collapse navbar-collapse sidenav" id="sidenav">
            <!--<a href="javascript:void(0)" class="closebtn" onclick="closeNav()"></a>-->
            <ul class="navbar-nav ml-auto">
              <li class="nav-item">
                <a class="nav-link" href="{{ url('/') }}">
                  <i class="fa fa-home home-icon"></i>
                </a>
              </li>
              <li class="nav-item main_dropdown">
                <a class="nav-link" href="https://hotspecgroup.com/" target="_blank">group</a>
                <img class="drpo-dowon-img" src="{{ url('public/fassets/images/prev-down.png') }}" alt="" data-toggle="dropdown"
                  aria-haspopup="true" aria-expanded="false">
                <div class="dropdown-menu more_dropdown" aria-labelledby="dropdown01">
                  <ul>
                    <li class="nav-item">
                      <a class="nav-link" href="https://hotspecconsulting.com/" target="_blank">HotSpec Consulting</a>
                      </li>
                      <li class="nav-item">
                      <a class="nav-link" href="https://hotspecacademy.com/" target="_blank">HotSpec Academy</a>
                      </li>
                      <li class="nav-item">
                      <a class="nav-link" href="https://hotspeccareservices.co.uk/" target="_blank">HotSpec Care Services</a>
                      </li>
                      <li class="nav-item">
                      <a class="nav-link" href="https://hotspeccleaning.co.uk/" target="_blank">HotSpec Cleaning</a>
                      </li>
                      <li class="nav-item">
                      <a class="nav-link" href="#"
                        >La Hot Restaurant</a
                      >
                      </li>
                      <li class="nav-item">
                      <a class="nav-link" href="#">HotSpec Property</a>
                      </li>

                  </ul>
                </div>
              </li>
              <li class="nav-item main_dropdown">
                <a class="nav-link" href="{{ url('/about') }}">Our Care Solutions</a>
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
              <!--<li class="nav-item main_dropdown">-->
              <!--  <a class="nav-link " href="{{ url('/ourservices') }}">Our Services</a>-->
              <!--  <img class="drpo-dowon-img" src="{{ url('public/fassets/images/prev-down.png') }}" alt="" data-toggle="dropdown"-->
              <!--    aria-haspopup="true" aria-expanded="false">-->
              <!--  <div class="dropdown-menu more_dropdown" aria-labelledby="dropdown01">-->
              <!--    <ul>-->
              <!--      <li class="nav-item">-->
              <!--                            <a class="nav-link" href="{{ url('/careservices') }}">Our Care Services -->
              <!--                          </a>-->
              <!--                          </li>-->
              <!--                          <li class="nav-item">-->
              <!--                            <a class="nav-link" href="{{ url('/staffingsolution') }}">Staffing Solutions</a>-->
              <!--                          </li>-->

              <!--    </ul>-->
              <!--  </div>-->

              <!--</li>-->
              <li class="nav-item main_dropdown">
                <a class="nav-link " href="{{ url('/careservices') }}">Care Services</a>
                <img class="drpo-dowon-img" src="{{ url('public/fassets/images/prev-down.png') }}" alt="" data-toggle="dropdown"
                  aria-haspopup="true" aria-expanded="false">
                <div class="dropdown-menu more_dropdown" aria-labelledby="dropdown01">
                  <ul>
                    @php $care_services = $commonmodel->getAllRecord('tbl_care_service',['status'=>'Y'],['id','DESC']); @endphp
                    @if(!empty($care_services))
                    @foreach($care_services as $list)
                      <li class="nav-item">
                        <a class="nav-link" href="{{ url($list->url) }}">{{ $list->title }}</a>
                      </li>
                    @endforeach
                    @endif
                     <?php /* <li class="nav-item">
                        <a class="nav-link" 
                        href="{{ url('/careservices') }}">Respite Care
                        </a>
                    </li>
                     <li class="nav-item">
                        <a class="nav-link" 
                        href="{{ url('/careservices') }}">Physical Disability
                        </a>
                    </li>
                     <li class="nav-item">
                        <a class="nav-link" 
                        href="{{ url('/careservices') }}">Live-in Care
                        </a>
                    </li>
                     <li class="nav-item">
                        <a class="nav-link" 
                        href="{{ url('/careservices') }}">Hourly Visiting
                        </a>
                    </li> */ ?>
                  </ul>
                </div>

              </li>
              <!--Staffing Start-->
               <li class="nav-item main_dropdown">
                <a class="nav-link " 
                href="{{ url('/staffingsolution') }}">Staffing Solutions
                </a>
                <img class="drpo-dowon-img" src="{{ url('public/fassets/images/prev-down.png') }}" alt="" data-toggle="dropdown"
                  aria-haspopup="true" aria-expanded="false">
                <div class="dropdown-menu more_dropdown" aria-labelledby="dropdown01">
                  <ul>
                    @php $stafsol_property = $commonmodel->getAllRecord('tbl_staffsol_property',['status'=>'Y'],['id','DESC']); @endphp
                    @if(!empty($stafsol_property))
                    @foreach($stafsol_property as $list)
                     <li class="nav-item">
                         <a class="nav-link" href="{{ url($list->url) }}">{{ $list->title }}</a>
                    </li>
                    @endforeach
                    @endif
                     <?php /* <li class="nav-item">
                         <a class="nav-link" href="{{ url('/staffingsolution') }}">Nurses
                         </a>
                    </li>
                     <li class="nav-item">
                         <a class="nav-link" href="{{ url('/staffingsolution') }}">Domestic Staff
                         </a>
                    </li> */ ?>
                  </ul>
                </div>

              </li>
              <!--Staffing End-->
              <li class="nav-item main_dropdown">
                <a class="nav-link" href="{{ url('/review') }}" >Reviews</a>
              </li>
              <li class="nav-item main_dropdown more-after">
                <a class="nav-link" href="{{ url('/career') }}" >Careers</a>
                  <img
                    class="drpo-dowon-img"
                    src="{{ url('public/fassets/images/prev-down.png') }}"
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
                        <a class="nav-link" href="{{ url('/open-roles') }}">Open Roles</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" href="{{ url('/resource') }}">Resources </a>
                      </li>
                    </ul>
                  </div>
              </li>
              <li class="nav-item get-tuch">
                <a class="nav-link " href="{{ url('/contact') }}" >Get In Touch</a>
              </li>
            </ul>
          </div>
          <div class="user-search">
            <form action="{{ url('/search') }}" id="gsearchform">
              <div class="user-searchbox">
                <div class="dashbod-headerselectbox">
                  <select onChange="seturl(this.value)">
                    <option value="{{ url('/search') }}">All</option>
                    <option value="{{ url('/careservices') }}">Care Services</option>
                    <option value="{{ url('/staffingsolution') }}">Staffing Solutions</option>
                    <option value="{{ url('/review') }}">Reviews</option>
                    <option value="{{ url('/career') }}">Careers</option>
                  </select>
                  <div class="form-righticonbox">
                    <img src="{{ url('public/fassets/images/select-arrow.png') }}" alt="">
                  </div>
                </div>
                <input type="text" id="search" name="search" class="form-control" placeholder="Search">

              </div>
              <div class="search"></div>

            </form>
            <div class="user-icon">
              <img src="{{ url('public/fassets/images/user.png') }}" alt="">
              <ul>
                            <li><a href="https://hotspecgroup.com/login">Login</a></li>
                <li><a href="https://hotspecgroup.com/sign-up">sign up</a></li>
                
              </ul>
            </div>
              
          </div>
        </nav>
      </div>
    </header>