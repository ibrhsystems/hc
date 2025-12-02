@extends("_layouts.main")
@section("content")
    <!--Banner-->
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
    <section class="hero-banner">
		<div class="banner-slide" style="background-image:url( {{ $url }} );">
			<div class="container">
				<div class="row">
					<div class="col-md-12">
						<div class="content">
							<h1>{!! $title !!}</h1>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

    <!--Resources Section-->
    <section class="resources-section comman-padding">
        <div class="container-fluid">
            <div class="row">

                @if(!empty($resources))
                @foreach($resources as $list)
                
                <div class="col-lg-6">
                    <div class="inner-container">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="inner-title-box">
                                    <h2>{{ $list->title }}</h2>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="inner-content-boxs">
                                    <img src="{{ url('public/fassets/images/pdf-icon.png') }}" alt="pdf file icon"/>
                                    <h5>{{ $list->pdf_name }}</h5>
                                    <div class="download-btn-box">
                                        @php $url = '#'; @endphp
                                        @if($list->pdf_file != '')
                                            @php $url = url('/download-resource-file/'.$list->id.'/'.'pdf'); @endphp
                                        @endif
                                        <a href="{{ $url }}" title="pdf-download" class="comman-btn">download</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="inner-content-boxs">
                                    <img src="{{ url('public/fassets/images/youtube-icon.png') }}" alt="youtube icon"/>
                                    <h5>{{ $list->video_name }}</h5>
                                    <div class="download-btn-box">
                                        @php $url = '#'; @endphp
                                        @if($list->pdf_file != '')
                                            @php $url = url('/download-resource-file/'.$list->id.'/'.'video'); @endphp
                                        @endif
                                        <a href="{{ $url }}" title="youtube video download" class="comman-btn">download</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
                @endif

                <?php /*
                <div class="col-lg-6">
                    <div class="inner-container">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="inner-title-box">
                                    <h2>timesheet/other documents as and when needed</h2>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="inner-content-boxs">
                                    <img src="{{ url('public/fassets/images/pdf-icon.png') }}" alt="pdf file icon"/>
                                    <h5>tiimesheet</h5>
                                    <div class="download-btn-box">
                                        <a href="#" download="" title="pdf-download" class="comman-btn">download</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="inner-content-boxs">
                                    <img src="{{ url('public/fassets/images/youtube-icon.png') }}" alt="youtube icon"/>
                                    <h5>care certificate stand</h5>
                                    <div class="download-btn-box">
                                        <a href="#" download="" title="youtube video download" class="comman-btn">download</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                */ ?>
                
            </div>
        </div>
    </section>
@endsection()