@extends("_layouts.main")
@section("content")

  <!--Top banner-->
  <section class="hero-banner stories-hero-banner">
    <div class="career-main">
      @php $url = '';  @endphp
      @if(isset($banners))
        @php 
          $url = url(IMAGE_PATH.$banners->image); 
          
        @endphp
      @endif
      <div class="banner-slider" style="background-image: url({{ $url }});">
        <div class="banner_frame">
          <img src="{{ url('public/fassets/images/career-banner-image2.png') }}" alt="" class="img-fluid">
        </div>
				<!-- <div class="container">
					<div class="row">
					
					</div>
				</div> -->
			</div>
		</div>    	
  </section>
  <!--Vacancie Banner-->
  <section class="vacancie-banner">
    <div class="container">
      <div class="row">
        <div class="stories-heading programme-heading">
          <?php /* @if($site_content->career_sec1_title != '')
            @php 
            $titleArr = explode(' ', $site_content->career_sec1_title);
            $lastWord = end($titleArr);
            array_pop($titleArr);
            $ctitle = implode(' ',$titleArr).' <span class="tc-orange_red">'.$lastWord.'</span>';
            @endphp
          @endif */ ?>
          <h2 class="tc-sapphire">OPEN <span class="tc-orange_red"> ROLE </span></h2>
          <!-- <h2 class="tc-sapphire">{!! (isset($ctitle))?$ctitle:'' !!}</h2> -->
          <!-- <p>We are always looking for creative, talented self starters to join our group. Check out our open positions and fill out an application. You can also send your CV to 
            <a href="#">careers@hotspecgroup.com</a> We will contact you if there is any related position.
          </p> -->
          <!-- <p>{!! (isset($site_content->career_sec1_desc))?$site_content->career_sec1_desc:'' !!}</p> -->
        </div>
				<div class="col-md-12">
          <div class="dashbox-inputgorm programme-input">
            <form action="{{ url()->current() }}" method="get">
              <input type="text" name="search" placeholder="search vacancies" value="{{ (isset($_GET['search']) && $_GET['search'] != '')?$_GET['search']:'' }}" required>
              <button type="submit"><img class="search-btn" src="{{ url('public/fassets/images/search-btn.png') }}" alt=""></button>
					  </form>
					</div>
				</div>

        @if(sizeof($careers))
        @foreach($careers as $list)
        <div class="col-lg-4 col-md-6 col-sm-6 d-flex">
            <div class="vacancie-box">
                <div class="vacancie-title">
                    <h4 class="tc-sapphire">{{ $list->job_title }}</h4>
                    <div class="vacancie-icon-box">
                        <span><img src="{{ url('public/fassets/images/location.png') }}" alt="" class="img-fluid">{{ $list->job_type_1 }}</span>
                        <span><img src="{{ url('public/fassets/images/user-o.png') }}" alt="" class="img-fluid"> {{ $list->job_type_2 }}</span>
                    </div>
                </div>
                <p>{!! $list->description !!}</p>
                <div class="vacancie-btn">
                    <a href="#" class="bg-orange_red" data-toggle="modal" data-target="#aplly-now-modal">APPLY NOW</a>
                    <a href="{{ url('/'.$list->url) }}" class="bg-orange_red">SEE DETAILS</a>
			    </div>
		    </div>
		</div>
        @endforeach
        @else
            <div class="col-md-12">
                <p class="text-danger text-center">No Data Available</p>
            </div>
        @endif
			</div>
		</div>
	</section>

  <!--Amenities-->
  @include('amenities')
	
  @endsection()