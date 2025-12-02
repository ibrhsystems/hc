@extends("admin._layouts.master")
@section("content")

    <main id="main" class="main">

        <div class="pagetitle">
            <h1>Home Content</h1>
            <nav>
                <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url(ADMIN.'-dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">home-content</li>
                </ol>
            </nav>
        </div><!-- End Page Title -->

        <section class="section dashboard">
        <div class="row">

            <!-- Left side columns -->
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">
                        <?php if(Session::has('message')){ 
                            echo alertBS(session('message')['msg'], session('message')['type']);
                        } ?>
                        </h5>

                        <!-- Vertical Form -->
                        <form class="row g-3" autocomplete="off" action="{{ url()->current() }}" method="post" enctype="multipart/form-data">
                        @csrf
                            <div class="col-8">
                                <label for="home_banner_title" class="form-label">Home Banner Title</label>
                                <input type="text" class="form-control" id="home_banner_title" name="home_banner_title" value="<?=$settings->home_banner_title ?>">
                            </div>
                            <div class="col-8">
                                <label for="section2_title" class="form-label">Section2 Title</label>
                                <input type="text" class="form-control" id="section2_title" name="section2_title" value="<?=$settings->section2_title ?>">
                            </div>
                            <div class="col-8">
                                <label for="section2_desc" class="form-label">Section2 Description</label>
                                <input type="text" class="form-control" id="section2_desc" name="section2_desc" value="<?=$settings->section2_desc ?>">
                            </div>
                            <div class="col-8">
                                <label for="home_get_in_touch_desc" class="form-label">Get in touch description</label>
                                <textarea class="form-control" id="home_get_in_touch_desc" name="home_get_in_touch_desc"><?=$settings->home_get_in_touch_desc ?></textarea>
                            </div>
                            <?php /*<div class="col-6">
                                <label for="website" class="form-label">Website</label>
                                <input class="form-control" type="text" id="website" name="website" value="<?=$settings->website ?>" >
                            </div>
                            <div class="col-6">
                                <label for="facebook_link" class="form-label">facebook_link</label>
                                <input class="form-control" type="text" id="facebook_link" name="facebook_link" value="<?=$settings->facebook_link ?>" > 
                            </div>
                            <div class="col-6">
                                <label for="twitter_link" class="form-label">twitter_link</label>
                                <input class="form-control" type="text" id="twitter_link" name="twitter_link" value="<?=$settings->twitter_link ?>" >
                            </div>
                            <div class="col-6">
                                <label for="linkedin_link" class="form-label">linkedin_link</label>
                                <input class="form-control" type="text" id="linkedin_link" name="linkedin_link" value="<?=$settings->linkedin_link ?>" >
                            </div>
                            <div class="col-6">
                                <label for="youtube_link" class="form-label">youtube_link</label>
                                <input class="form-control" type="text" id="youtube_link" name="youtube_link" value="<?=$settings->youtube_link ?>" >
                            </div>
                            <div class="col-6">
                                <label for="instagram_link" class="form-label">instagram_link</label>
                                <input class="form-control" type="text" id="instagram_link" name="instagram_link" value="<?=$settings->instagram_link ?>" >
                            </div> */ ?>
                            
                            <div class="text-center">
                                <button type="submit" class="btn btn-primary">Submit</button>
                                <a href="{{ url(ADMIN) }}" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form><!-- Vertical Form -->

                    </div>
                </div>

            </div><!-- End Left side columns -->

            <!-- Right side columns -->
        </div>
        </section>

    </main><!-- End #main -->

    @endsection()