@extends("admin._layouts.master")
@section("content")

    <main id="main" class="main">

        <div class="pagetitle">
            <h1>Site Content</h1>
            <nav>
                <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url(ADMIN.'-dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">site-content</li>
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
                        <div class="card">
                            <div class="card-header">
                                <h4>Our Services Page</h4>
                            </div>
                            <div class="card-body">
                                <div class="col-8 my-2">
                                    <label for="our_service_title" class="form-label">Title</label>
                                    <input type="text" class="form-control" id="our_service_title" name="our_service_title" value="<?=$settings->our_service_title ?>">
                                </div>
                                <div class="col-8 my-2">
                                    <label for="our_service_desc" class="form-label">Description</label>
                                    <input type="text" class="form-control" id="our_service_desc" name="our_service_desc" value="<?=$settings->our_service_desc ?>">
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <h4>Our Care Services Page</h4>
                            </div>
                            <div class="card-body">
                                <div class="col-8 my-2">
                                    <label for="our_care_serv_ban_title" class="form-label">Banner Title</label>
                                    <input type="text" class="form-control" id="our_care_serv_ban_title" name="our_care_serv_ban_title" value="<?=$settings->our_care_serv_ban_title ?>">
                                </div>
                                <div class="col-8 my-2">
                                    <label for="our_care_serv_sec2_title" class="form-label">Section2 Title</label>
                                    <input type="text" class="form-control" id="our_care_serv_sec2_title" name="our_care_serv_sec2_title" value="<?=$settings->our_care_serv_sec2_title ?>">
                                </div>
                                <div class="col-8 my-2">
                                    <label for="our_care_serv_sec2_desc" class="form-label">Section2 Description</label>
                                    <input type="text" class="form-control" id="our_care_serv_sec2_desc" name="our_care_serv_sec2_desc" value="<?=$settings->our_care_serv_sec2_desc ?>">
                                </div>
                                <div class="col-8 my-2">
                                    <label for="ourcare_get_in_touch_desc" class="form-label">Get in touch description</label>
                                    <textarea class="form-control" id="ourcare_get_in_touch_desc" name="ourcare_get_in_touch_desc"><?=$settings->ourcare_get_in_touch_desc ?></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header">
                                <h4>Staffing Solutions Page</h4>
                            </div>
                            <div class="card-body">
                                <div class="col-8 my-2">
                                    <label for="staf_ban_title" class="form-label">Banner Title</label>
                                    <input type="text" class="form-control" id="staf_ban_title" name="staf_ban_title" value="<?=$settings->staf_ban_title ?>">
                                </div>
                                
                                <div class="col-8 my-2">
                                    <label for="staf_desc" class="form-label">Get in touch description</label>
                                    <textarea class="form-control" id="staf_desc" name="staf_desc"><?=$settings->staf_desc ?></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <h4>Careers Page</h4>
                            </div>
                            <div class="card-body">
                                <div class="col-8 my-2">
                                    <label for="career_sec1_title" class="form-label">Sec1 Title</label>
                                    <input type="text" class="form-control" id="career_sec1_title" name="career_sec1_title" value="<?=$settings->career_sec1_title ?>">
                                </div>
                                <div class="col-8 my-2">
                                    <label for="career_sec1_desc" class="form-label">Section1 description</label>
                                    <textarea class="form-control" id="career_sec1_desc" name="career_sec1_desc"><?=$settings->career_sec1_desc ?></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <h4>Contact Page</h4>
                            </div>
                            <div class="card-body">
                                <div class="col-8 my-2">
                                    <label for="contact_map_source" class="form-label">Map Source</label>
                                    <textarea class="form-control" id="contact_map_source" name="contact_map_source" rows="4"><?=$settings->contact_map_source ?></textarea>
                                </div>
                                <div class="col-8 my-2">
                                    <label for="contact_sec2_title" class="form-label">Section2 Title</label>
                                    <input type="text" class="form-control" id="contact_sec2_title" name="contact_sec2_title" value="<?=$settings->contact_sec2_title ?>">
                                </div>
                                <div class="col-8 my-2">
                                    <label for="contact_sec2_desc" class="form-label">Section2 description</label>
                                    <textarea class="form-control" id="contact_sec2_desc" name="contact_sec2_desc"><?=$settings->contact_sec2_desc ?></textarea>
                                </div>
                                
                            </div>
                        </div>
                            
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