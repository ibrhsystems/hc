@extends("admin._layouts.master")
@section("content")
<main id="main" class="main">

    <div class="pagetitle ">
        <div class="d-flex justify-content-between">
            <h1>{{ (isset($solo) && $solo->id)?'Edit':'Add' }} CMS</h1>
            <a href="{{ url(ADMIN.'-cms') }}" class="btn btn-primary">Back</a>
        </div>
        <nav>
            <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url(ADMIN) }}">Dashboard</a></li>
            <li class="breadcrumb-item active">{{ (isset($solo) && $solo->id)?'Edit':'Add' }}-cms</li>
            </ol>
        </nav>
        <?php if(Session::has('message')){ 
            echo '<h5 class="card-title">'.
                alertBS(session('message')['msg'], session('message')['type']).
            '</h5>';
        } ?>
    </div><!-- End Page Title -->

    <section class="section ">
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body py-2">
                        <?php /*<h5 class="card-title"><?=(isset($cms) && $cms->id)?'Edit':'Add'?> CMS</h5> */ ?>

                        <!-- Horizontal Form -->
                        <form class="" autocomplete="off" id="editContentForm"  action="{{ url()->current() }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="row mb-3">
                            <label for="page_url" class="col-sm-2 col-form-label">Select Page</label>
                            <div class="col-sm-10">
                                <select name="page_url" id="page_url" class="form-control">
                                    <option value="">Select Page</option>
                                    @if(!empty($pages))
                                        @foreach($pages as $list)
                                            <option value="{{ $list->cms_url }}" {{ (isset($solo) && $solo->page_url == $list->cms_url) || (old('page_url') == $list->cms_url)?'selected':'' }}>{{ $list->page_name }}</option>
                                        @endforeach
                                    @endif
                                </select>
                                @error('page_url')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="banner_title" class="col-sm-2 col-form-label">Banner Title</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="banner_title" name="banner_title" value="{{ old('banner_title', isset($solo)?$solo->banner_title:'') }}">
                                @error('banner_title')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <!-- <label for="description1" class="col-sm-2 col-form-label">Description</label> -->
                            <div class="col-sm-12">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description1" name="description1" rows="7" cols="50">{{ old('description1', isset($solo)?$solo->description1:'') }}</textarea>
                                
                                @error('description1')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="cms_banner" class="col-sm-2 col-form-label">Image</label>
                            <div class="col-sm-10">
                                <input type="file" class="form-control" name="cms_banner" id="cms_banner" >
                                <input type="hidden" class="form-control" name="old_image" value="{{ isset($solo)?$solo->cms_banner:'' }}" >
                                @error('cms_banner')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        <?php /* <div class="row mb-3">
                            <label for="post" class="col-sm-2 col-form-label">Position</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="post" name="post" value="<?=(isset($cms->post))?$cms->post:set_value('post'); ?>">
                                <span class="text-danger"><?= isset($validation) ? display_error($validation, 'post') : '' ?></span>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="video_url" class="col-sm-2 col-form-label">Video Url</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="video_url" name="video_url" value="<?=(isset($cms->video_url))?$cms->video_url:set_value('video_url'); ?>">
                                <span class="text-danger"><?= isset($validation) ? display_error($validation, 'video_url') : '' ?></span>
                            </div>
                        </div> */ ?>
                        <fieldset class="row mb-3">
                            <legend class="col-form-label col-sm-2 pt-0">Status</legend>
                            <div class="col-sm-10">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="status" id="status" value="Y" checked>
                                    <label class="form-check-label" for="status">
                                    Active
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="status" id="status2" value="N" {{ ((isset($solo) && $solo->status == 'N') || old('status') == 'N')?'checked':'' }}>
                                    <label class="form-check-label" for="status2">
                                    Inactive
                                    </label>
                                </div>
                                @error('cms_banner')<span class="text-danger">{{ $message }}</span>@enderror
                                
                            </div>
                        </fieldset>
                        
                        <div class="text-center">
                            <button type="submit" class="btn btn-primary">Submit</button>
                            <button type="reset" class="btn btn-secondary">Reset</button>
                            <a href="{{ url(ADMIN.'-cms') }}" class="btn btn-warning">Cancel</a>
                        </div>
                        </form><!-- End Horizontal Form -->

                    </div>
                </div>
            </div>

            <div class="col-lg-4">
            @if(isset($solo) && $solo->id)
                <div class="card ">
                    <div class="card-body">
                        <h5 class="card-title">Uploaded Image</h5>
                        @php $is_image = 0; @endphp
                       
                        <div class="d-flex align-content-start flex-wrap my-2">
                            @if($solo->cms_banner != '') 
                            @php $is_image = 1; @endphp
                            <div class="img-box my-2">
                            <?php 
                                $delConfig = array(
                                    'table' => 'tbl_cms',
                                    'u_field' => 'cms_banner',
                                    'w_field' => 'id',
                                    'val' => $solo->id,
                                    'url' => url()->current(),
                                    'old_image' => $solo->cms_banner,
                                );
                                $delConfig = base64_encode(json_encode($delConfig)); 
                            ?>
                                <span class="cancel-icon"><a href="{{ url('admin/remove_image/'.$delConfig) }}" onclick="return confirm('Are you sure?')"><i class="bi bi-x-lg" title="Cancel Image"></i></a></span>
                                <img src="{{ url(IMAGE_PATH.$solo->cms_banner) }} " class="" alt="cms_banner" >
                                <small class="image-title">Cms Banner</small>
                            </div>
                            @endif
                        </div>
                        @if(! $is_image)
                            <p class="text-danger text-center">No Image upload</p>
                        @endif

                    </div>
                </div>
            @endif
            
            </div>

        </div>
    </section>

</main><!-- End #main -->

<script src="{{ url('public/assets/ckeditor/ckeditor.js') }}"></script>
<script src="{{ url('public/assets/ckeditor/config.js') }}"></script>

<script>
    // Initialize CKEditor
    var areas = Array('description1');
    $.each(areas, function(i, area){
        CKEDITOR.replace(area, {
            // Optional configurations
            height: 300,
            customConfig: '{{ url("public/assets/ckeditor/config.js") }}', // Custom config file path
            // filebrowserUploadUrl: '{{ url("public/assets/ckeditor/upload.php") }}',
            // filebrowserUploadMethod: 'form'
        });
    });
    /*$("body").on("keyup","#title", function(event){	
        var urlval = $(this).val();
        var newurl = urlval.replace(/[_\s]/g, '-').replace(/[^a-z0-9-\s]/gi, '');
        $('#url').val(newurl.toLowerCase());
    });*/
</script>
@endsection()