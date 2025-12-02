@extends("_layouts.main")
@section("content")

    @if(!sizeof($care_serv) && !sizeof($staffSol))
    <section class="our-care-services-section comman-padding">
        <div class="container">
          <div class="row">
            <div class="col-md-12">
                <p class="text-danger text-center">No Result Found.</p>

            </div>
          </div>
        </div>
    </section>
    @endif
    @if(!empty($care_serv))
    <!--Our Services Section Services Section-->
    <section class="our-care-services-section comman-padding">
        <div class="container">
            <div class="row g-0">
                <div class="col-md-12">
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
                                <p>
                                    {!! $list->description !!}
                                </p>
                                <?php /* <p>
                                    We understand how important familiar environments are for
                                    people living with dementia as it can give them peace of mind
                                    and soften their symptoms, especially in the late stages of
                                    the disease. We will ensure that you feel safe, keep your mind
                                    active, stay healthy, and still live as independently as
                                    possible.
                                </p> */ ?>
                                <div class="readmore-button-box">
                                    <a href="{{ url($list->url) }}" class="comman-readmore-btn">read more</a>
                                </div>
                            </div>
                        </div>
		            </div>
					<!------------------------>
                    @else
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
			    </div>
			</div>
		</div>
    </section>
    @endif

    @if(!empty($staffSol))
    <section class="our-care-services-section comman-padding">
        <div class="container">
          <div class="row">
            <div class="col-md-12">
              
              @foreach($staffSol as $k=>$list)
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
                    <p>
                      {!! $list->description !!}
                    </p>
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

            </div>
          </div>
        </div>
    </section>
    @endif

    @include('amenities')

@endsection()