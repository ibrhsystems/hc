@extends("_layouts.main")
@section("content")
    <!--Banner-->
    @php $url = $title = '';  @endphp
    @if(isset($solo))
        @php 
        $url = url(IMAGE_PATH.$solo->cms_banner); 
        $titleArr = explode(' ', $solo->banner_title);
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
            {!! $solo->description1 !!}
        </div>
    </section>
@endsection()