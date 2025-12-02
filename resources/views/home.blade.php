@extends("_layouts.main")
@section("content")
  <!--Banner Panel-->
  <section class="care-service-hero-banner">
    <div class="hotspec-banner-slider owl-carousel owl-theme">
      @if(!empty($banners))
        @foreach($banners as $list)
        <div class="item">
          <div class="image-box" style="background-image: url({{ url(IMAGE_PATH.$list->image) }})" alt="{{ $list->image_alt }}" title="{{ $list->image_title }}"></div>
        </div>
        @endforeach
      @endif
      <?php /* <div class="item">
        <div
          class="image-box"
          style="background-image: url({{ url('public/fassets/images/banner-image1.2.webp') }})"
        ></div>
      </div>
      <div class="item">
        <div
          class="image-box"
          style="background-image: url({{ url('public/fassets/images/banner-image1.1.webp') }})"
        ></div>
      </div> */ ?>
    </div>
    <div class="banner-content">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="content-box">
              <h1>
              @if($home_content->home_banner_title != '')
                @php 
                $htitleArr = explode(' ', trim($home_content->home_banner_title));
                $lastWord = end($htitleArr);
                array_pop($htitleArr);
                $htitle = implode(' ',$htitleArr).' <span>'.$lastWord.'</span>';
                @endphp
              @endif
                {!! (isset($htitle))?$htitle:'' !!}
                <!-- HotSpec Care <span>Services</span> -->
              </h1>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

    @if(isset($care_sol) && !empty($care_sol))
    <!--About Section-->
    <section class="about-section similar-look comman-padding">
      <div class="container">
        <div class="row">
          <div class="col-md-5">
            <div class="about-image-box">
              <img src="{{ url(IMAGE_PATH.$care_sol->image) }}" alt="" />
            </div>
          </div>
          <div class="col-md-7">
            <div class="about-content">
              <!-- <h2 class="comman-heading">our care <span>solutions</span></h2> -->
              @if($care_sol->title != '')
                @php 
                $titleArr = explode(' ', $care_sol->title);
                $lastWord = end($titleArr);
                array_pop($titleArr);
                $title = implode(' ',$titleArr).' <span>'.$lastWord.'</span>';
                @endphp
              @endif
              <h2 class="comman-heading">{!! (isset($title))?$title:'' !!}</h2>
              <h6>{{ $care_sol->sub_title }}</h6>
              <p>
                {{ $care_sol->description }}
              </p>
              <div class="readmore-button-box">
                <a href="{{ url('/about') }}" class="comman-readmore-btn">read more</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    @endif
	
    <!--Our Services Section Services Section-->
    <section class="our-care-services-section comman-padding">
          <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="top-head">
              @if($home_content->section2_title != '')
                @php 
                $htitleArr = explode(' ', trim($home_content->section2_title));
                $lastWord = end($htitleArr);
                array_pop($htitleArr);
                $stitle = implode(' ',$htitleArr).' <span>'.$lastWord.'</span>';
                @endphp
              @endif
                
              <h2 class="comman-heading">{!! (isset($htitle))?$stitle:'' !!}</h2>
              <p>{!! (isset($home_content->section2_desc))?$home_content->section2_desc:'' !!}</p>
            </div>
          </div>
          <div class="col-md-12">
            @if(!empty($care_serv))
            @foreach($care_serv as $k=>$list)
            @if($k%2 == 0)
            <div class="row g-0 gx-md-15">
              <div class="col-md-6">
                <div class="services-image-box">
                  <img src="{{ url(IMAGE_PATH.$list->image) }}" alt="" />
                </div>
              </div>
              <div class="col-md-6">
                <div class="services-content">
                  <h4>{{ $list->title }}</h4>
                  <p>{!! $list->description !!}</p>
                  <!-- <p>
                    At HotSpec Care Services, we provide in-house care for
                    individuals living with dementia, tailored to enhance their
                    well-being and cater specially to their needs within the
                    comfort of their home.
                  </p>
                  <p>
                    We understand how important familiar environments are for
                    people living with dementia as it can give them peace of mind
                    and soften their symptoms, especially in the late stages of
                    the disease. We will ensure that you feel safe, keep your mind
                    active, stay healthy, and still live as independently as
                    possible.
                  </p> -->
                  <div class="readmore-button-box">
                    <a href="{{ url($list->url) }}" class="comman-readmore-btn">read more</a>
                  </div>
                </div>
              </div>
            </div>
            @else
            <!------------------------>
            <div class="row flex-md-row flex-column-reverse g-0 gx-md-15">
              <div class="col-md-6">
                <div class="services-content">
                  <h4>{{ $list->title }}</h4>
                  <p>
                    {!! $list->description !!}
                  </p>
                  <div class="readmore-button-box">
                    <a href="{{ url($list->url) }}" class="comman-readmore-btn">read more</a>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="services-image-box">
                  <img src="{{ url(IMAGE_PATH.$list->image) }}" alt="" />
                </div>
              </div>
            </div>
            @endif
            @endforeach
            @endif
            <!------------------------>
            <?php /* <div class="row g-0 gx-md-15">
            <div class="col-md-6">
              <div class="services-image-box">
              <img src="{{ url('public/fassets/images/respitecare.webp') }}" alt="" />
              </div>
            </div>
            <div class="col-md-6">
              <div class="services-content">
              <h4>Respite Care</h4>
              <p>
                Get a much-needed time off to rest and unwind while ensuring
                your loved one receives good-quality care. With HotSpec's
                respite care services, you can rest easy knowing your loved
                ones will receive top-notch care while you take your rest or
                attend to other important commitments.
              </p>
              <div class="readmore-button-box">
                <a href="#" class="comman-readmore-btn">read more</a>
              </div>
              </div>
            </div>
            </div> */ ?>
            <!------------------------>
            <?php /* <div class="row flex-md-row flex-column-reverse g-0 gx-md-15">
            <div class="col-md-6">
              <div class="services-content">
              <h4>Physical Disability</h4>
              <p>
                At Hotspec Care Services, we offer compassionate care and
                support to individuals with physical disabilities.We take
                pride in providing emotional, psychological and personal
                support live as independently as possible
              </p>
              <div class="readmore-button-box">
                <a href="#" class="comman-readmore-btn">read more</a>
              </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="services-image-box">
              <img src="{{ url('public/fassets/images/physicaldisability.webp') }}" alt="" />
              </div>
            </div>
            </div> */ ?>
            <!------------------------>
            <?php /* <div class="row g-0 gx-md-15">
            <div class="col-md-6">
              <div class="services-image-box">
              <img src="{{ url('public/fassets/images/respitecare.webp') }}" alt="" />
              </div>
            </div>
            <div class="col-md-6">
              <div class="services-content">
              <h4>Live-in Care</h4>
              <p>
                Our Medication Distribution services enable us to respond
                quickly to any emergency or problem that requires immediate
                attention. At HotSpec Care and Cleaning Services, we offer
                around the clock medical home care services to ensure that our
                clients get the attention they deserve. Contact us today and
                learn how you can benefit from our Medication Distribution
                services.
              </p>
              <div class="readmore-button-box">
                <a href="#" class="comman-readmore-btn">read more</a>
              </div>
              </div>
            </div>
            </div> */ ?>
            <!------------------------>
            <?php /* <div class="row flex-md-row flex-column-reverse g-0 gx-md-15">
            <div class="col-md-6">
              <div class="services-content">
              <h4>Hourly Visiting</h4>
              <p>
                At HotSpec Care Services, we offer Hourly Visiting Care
                Services to provide flexible, personalized support tailored to
                your unique needs and routines. Whether you need assistance
                for a few hours a week or several hours each day, our
                dedicated team of professional caregivers are here to help.
                Our goal is to help you maintain your independence and enhance
                your quality of life in the comfort of your own home.
              </p>
              <div class="readmore-button-box">
                <a href="#" class="comman-readmore-btn">read more</a>
              </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="services-image-box">
              <img src="{{ url('public/fassets/images/hourlyvisiting.webp') }}" alt="" />
              </div>
            </div>
            </div>
          </div> */ ?>
              </div>
          </div>
    </section>

    <!--Get In Touch Section-->
    <section class="get-touch-box comman-padding">
          <div class="container">
            <div class="row">
              <div class="col-md-12">
                <div class="inner-box">
                  <p>
                  {!! (isset($home_content->home_get_in_touch_desc))?$home_content->home_get_in_touch_desc:'' !!}
                  </p>
                  <div class="readmore-button-box">
                    <a href="{{ url('/contact') }}" class="comman-readmore-btn">get in touch</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
    </section>

    <!--contact us-->
    @if(!empty($other_serv)) 
    <section class="contact-us-section comman-padding">
      <div class="container">
        <div class="row">
          <div class="col-md-6">
            <div class="image-box">
              <img src="{{ url(IMAGE_PATH.$other_serv->image) }}" alt="" />
            </div>
          </div>
          <div class="col-md-6">
            <div class="content">
              <h2>{{ $other_serv->title }}</h2>
              <h6>{{ $other_serv->sub_title }}</h6>
              <p>
                {!! $other_serv->description !!}
              </p>
              <div class="get-in-touch comman-button-box">
                <a href="{{ url('/contact') }}" class="comman-btn">get in touch</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    @endif

  <!--Amenities-->
   
  @include('amenities')
  
  @endsection()