    @php 
        $segment1 = Request::segment(1);
        $segment2 = Request::segment(2);
        
    @endphp
    <!-- ======= Sidebar ======= -->
    <aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

    <li class="nav-item">
        <a class="nav-link {{ ($segment1 == ADMIN.'-dashboard')?'':'collapsed' }}" href="{{ url(ADMIN.'-dashboard') }}">
        <i class="bi bi-grid"></i>
            <span>Dashboard</span>
        </a>
    </li><!-- End Dashboard Nav -->

    <!-- <li class="nav-heading">Home</li> -->
    <li class="nav-item">
    <?php $config['tab'] = 1; $config['id'] = 1;
    $config = base64_encode(json_encode($config)); ?>
        <a class="nav-link {{ ($segment1 == ADMIN.'-enquiry-form')?'':'collapsed' }}" href="{{ url(ADMIN.'-enquiry-form/'.$config) }}">
        <i class="bi bi-card-list"></i>
        <span>Enquiry Form</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ ($segment1 == ADMIN.'-cms')?'':'collapsed' }}" href="{{ url(ADMIN.'-cms') }}">
        <i class="bi bi-card-list"></i>
        <span>CMS</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ ($segment1 == ADMIN.'-banner')?'':'collapsed' }}" href="{{ url(ADMIN.'-banner') }}">
        <i class="bi bi-card-list"></i>
        <span>Mannage Banner</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ ($segment1 == ADMIN.'-contact_us')?'':'collapsed' }}" href="{{ url(ADMIN.'-contact_us') }}">
        <i class="bi bi-card-list"></i>
        <span>Contact Us</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ ($segment1 == ADMIN.'-popup-enquiry')?'':'collapsed' }}" href="{{ url(ADMIN.'-popup-enquiry') }}">
        <i class="bi bi-card-list"></i>
        <span>Enquiry From Popup</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ ($segment1 == ADMIN.'-subscriber')?'':'collapsed' }}" href="{{ url(ADMIN.'-subscriber') }}">
        <i class="bi bi-card-list"></i>
        <span>Subscriber</span>
        </a>
    </li>
    <?php /* <li class="nav-item">
        <a class="nav-link {{ ($segment1 == ADMIN.'-blogs')?'':'collapsed' }}" href="{{ url(ADMIN.'-blogs') }}">
        <i class="bi bi-card-list"></i>
        <span>Blog</span>
        </a>
    </li> */ ?>
    <li class="nav-heading">Care Services</li>
    <?php $collapsed = 'collapsed'; $show = '';
    if($segment1 == ADMIN.'-care-solution' || $segment1 == ADMIN.'-care-service' || $segment1 == ADMIN.'-add-service' || $segment1 == ADMIN.'-edit-service' || $segment1 == ADMIN.'-staff-solution' || $segment1 == ADMIN.'-our-professional' || $segment1 == ADMIN.'-staffsol-property' || $segment1 == ADMIN.'-add-staffsol-property' || $segment1 == ADMIN.'-edit-staffsol-property'){
        $collapsed = '';
        $show = 'show';
    } ?>
    <li class="nav-item">
        <a class="nav-link {{ $collapsed }} " data-bs-target="#components-nav" data-bs-toggle="collapse" href="#">
            <i class="bi bi-menu-button-wide"></i><span>Services</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="components-nav" class="nav-content collapse {{ $show }}" data-bs-parent="#sidebar-nav">
        <li>
            <a href="{{ url(ADMIN.'-care-solution') }}" class="{{ ($segment1 == ADMIN.'-care-solution')?'active':'' }} ">
                <i class="bi bi-circle"></i><span>Care Solutions</span>
            </a>
        </li>
        <li>
            <a href="{{ url(ADMIN.'-care-service') }}" class="{{ ($segment1 == ADMIN.'-care-service' || $segment1 == ADMIN.'-add-service' || $segment1 == ADMIN.'-edit-service')?'active':'' }} ">
            <i class="bi bi-circle"></i><span>Care Services</span>
            </a>
        </li>
        <li>
            <a href="{{ url(ADMIN.'-staff-solution') }}" class="{{ ($segment1 == ADMIN.'-staff-solution')?'active':'' }} ">
            <i class="bi bi-circle"></i><span>Staff Solutions</span>
            </a>
        </li>
        <li>
            <a href="{{ url(ADMIN.'-our-professional') }}" class="{{ ($segment1 == ADMIN.'-our-professional')?'active':'' }} ">
            <i class="bi bi-circle"></i><span>Our Professional</span>
            </a>
        </li>
        <li>
            <a href="{{ url(ADMIN.'-staffsol-property') }}" class="{{ ($segment1 == ADMIN.'-staffsol-property' || $segment1 == ADMIN.'-add-staffsol-property' || $segment1 == ADMIN.'-edit-staffsol-property')?'active':'' }} ">
            <i class="bi bi-circle"></i><span>Staff Solutions Property</span>
            </a>
        </li>
        
        </ul>
    </li><!-- End Components Nav -->
    <li class="nav-item">
        <a class="nav-link {{ ($segment1 == ADMIN.'-other-service' || $segment1 == ADMIN.'-add-other-serv' || $segment1 == ADMIN.'-edit-other-serv')?'':'collapsed' }}" href="{{ url(ADMIN.'-other-service') }}">
        <i class="bi bi-card-list"></i>
        <span>Other Service</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ ($segment1 == ADMIN.'-success-stories' || $segment1 == ADMIN.'-add-success-stories' || $segment1 == ADMIN.'-edit-success-stories')?'':'collapsed' }}" href="{{ url(ADMIN.'-success-stories') }}">
        <i class="bi bi-card-list"></i>
        <span>Testimonials and Reviews</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ ($segment1 == ADMIN.'-careers' || $segment1 == ADMIN.'-add-career' || $segment1 == ADMIN.'-edit-career')?'':'collapsed' }}" href="{{ url(ADMIN.'-careers') }}">
        <i class="bi bi-person"></i>
        <span>Careers</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ ($segment1 == ADMIN.'-resource' || $segment1 == ADMIN.'-add-resource' || $segment1 == ADMIN.'-edit-resource')?'':'collapsed' }}" href="{{ url(ADMIN.'-resource') }}">
        <i class="bi bi-person"></i>
        <span>Resource</span>
        </a>
    </li>

    <li class="nav-heading">Settings</li>
    <li class="nav-item">
        <a class="nav-link {{ ($segment1 == ADMIN.'-settings')?'':'collapsed' }}" href="{{ url(ADMIN.'-settings') }}">
        <!-- <i class="bi bi-person"></i> -->
        <i class="bi bi-gear"></i>
        <span>Settings</span>
        </a>
    </li><!-- End Settings -->
    <li class="nav-item">
        <a class="nav-link {{ ($segment1 == ADMIN.'-home-content')?'':'collapsed' }}" href="{{ url(ADMIN.'-home-content') }}">
        <!-- <i class="bi bi-person"></i> -->
        <i class="bi bi-gear"></i>
        <span>Home Content</span>
        </a>
    </li><!-- End Home Content -->
    <li class="nav-item">
        <a class="nav-link {{ ($segment1 == ADMIN.'-site-content')?'':'collapsed' }}" href="{{ url(ADMIN.'-site-content') }}">
        <!-- <i class="bi bi-person"></i> -->
        <i class="bi bi-gear"></i>
        <span>Site Content</span>
        </a>
    </li><!-- End Home Content -->

    <?php /* 
    <li class="nav-item">
        <a class="nav-link collapsed" href="pages-faq.html">
        <i class="bi bi-question-circle"></i>
        <span>F.A.Q</span>
        </a>
    </li><!-- End F.A.Q Page Nav -->

    <li class="nav-item">
        <a class="nav-link collapsed" href="pages-contact.html">
        <i class="bi bi-envelope"></i>
        <span>Contact</span>
        </a>
    </li><!-- End Contact Page Nav -->

    <li class="nav-item">
        <a class="nav-link collapsed" href="pages-register.html">
        <i class="bi bi-card-list"></i>
        <span>Register</span>
        </a>
    </li><!-- End Register Page Nav -->

    <li class="nav-item">
        <a class="nav-link collapsed" href="pages-login.html">
        <i class="bi bi-box-arrow-in-right"></i>
        <span>Login</span>
        </a>
    </li><!-- End Login Page Nav -->

    <li class="nav-item">
        <a class="nav-link collapsed" href="pages-error-404.html">
        <i class="bi bi-dash-circle"></i>
        <span>Error 404</span>
        </a>
    </li><!-- End Error 404 Page Nav -->

    <li class="nav-item">
        <a class="nav-link collapsed" href="pages-blank.html">
        <i class="bi bi-file-earmark"></i>
        <span>Blank</span>
        </a>
    </li><!-- End Blank Page Nav --> */ ?>

    </ul>

    </aside><!-- End Sidebar-->