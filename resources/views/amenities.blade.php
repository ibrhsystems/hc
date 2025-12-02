    <section class="amenities-section comman-padding">
        <div class="container">
        <div class="row">
            <div class="col-md-12">
            @php 
                $commonmodel = new App\Models\Common_model;
                $settings = $commonmodel->get_setting();
            @endphp
            @if($settings->amenity_link1 != '')
                <script type="text/javascript" src="{{ $settings->amenity_link1 }}"></script>
            @endif
            @if($settings->amenity_link2 != '')
                <script type="text/javascript" src="{{ $settings->amenity_link2 }}"></script>
            @endif
            @if($settings->amenity_link3 != '')
                <script type="text/javascript" src="{{ $settings->amenity_link3 }}"></script>
            @endif
            <?php /*<div class="aminities-slider owl-carousel owl-theme ">
                <div class="item">
                <div class="amenities-card">
                    <a href="#"> <img src="{{ url('public/fassets/images/aminities-card-img1.png') }}"></a>
                </div>
                </div>
                <div class="item">
                <div class="amenities-card">
                    <a href="#"> <img src="{{ url('public/fassets/images/aminities-card-img1.png') }}"></a>
                </div>
                </div>
                <div class="item">
                <div class="amenities-card">
                    <a href="#"> <img src="{{ url('public/fassets/images/aminities-card-img1.png') }}"></a>
                </div>
                </div>
                <div class="item">
                <div class="amenities-card">
                    <a href="#"> <img src="{{ url('public/fassets/images/aminities-card-img1.png') }}"></a>
                </div>
                </div>
                <div class="item">
                <div class="amenities-card">
                    <a href="#"> <img src="{{ url('public/fassets/images/aminities-card-img1.png') }}"></a>
                </div>
                </div>
                <div class="item">
                <div class="amenities-card">
                    <a href="#"> <img src="{{ url('public/fassets/images/aminities-card-img1.png') }}"></a>
                </div>
                </div>
            </div>*/ ?>
            </div>
        </div>
        </div>
    </section> 