@extends("admin._layouts.master")
@section("content")
<main id="main" class="main">

    <div class="pagetitle ">
        <div class="d-flex justify-content-between">
            <h1>{{ (isset($solo) && $solo->id)?'Edit':'Add' }} Testimonials and Reviews</h1>
            <a href="{{ url(ADMIN.'-success-stories') }}" class="btn btn-primary">Back</a>
        </div>
        <nav>
            <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url(ADMIN) }}">Dashboard</a></li>
            <li class="breadcrumb-item active">{{ (isset($solo) && $solo->id)?'Edit':'Add' }}-Testimonials</li>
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
                        <?php /* <div class="row mb-3">
                            <label for="page" class="col-sm-2 col-form-label">Select Page</label>
                            <div class="col-sm-10">
                                <select name="page" id="page" class="form-control">
                                    <option value="">Select Page</option>
                                    @if(!empty($pages))
                                        @foreach($pages as $list)
                                            <option value="{{ $list->id }}" {{ (isset($solo) && $solo->page == $list->id) || (old('page') == $list->id)?'selected':'' }}>{{ $list->page_name }}</option>
                                        @endforeach
                                    @endif
                                </select>
                                @error('page')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                        </div> */ ?>
                        <div class="row mb-3">
                            <label for="title" class="col-sm-2 col-form-label">Title</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="title" name="title" value="{{ old('title', isset($solo)?$solo->title:'') }}">
                                @error('title')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        <?php /* <div class="row mb-3">
                            <label for="url" class="col-sm-2 col-form-label">URL</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="url" name="url" value="{{ old('url', isset($solo)?$solo->url:'') }}">
                                @error('url')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                        </div> 
                        <div class="row mb-3">
                            <label for="sub_title" class="col-sm-2 col-form-label">Sub-Title</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="sub_title" name="sub_title" value="{{ old('sub_title', isset($solo)?$solo->sub_title:'') }}">
                                @error('sub_title')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                        </div>*/ ?>
                        <?php /* <div class="row mb-3">
                            <label for="sub_title2" class="col-sm-2 col-form-label">Sub-Title2</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="sub_title2" name="sub_title2" value="{{ old('sub_title2', isset($solo)?$solo->sub_title2:'') }}">
                                @error('sub_title2')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                        </div>*/ ?>
                        
                        <div class="row mb-3">
                            <!-- <label for="description1" class="col-sm-2 col-form-label">Description</label> -->
                            <div class="col-sm-12">
                                <label for="description" class="form-label">Short Description</label>
                                <textarea class="form-control" id="description1" name="description" rows="7" cols="50">{{ old('description', isset($solo)?$solo->description:'') }}</textarea>
                                
                                @error('description')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        <?php /* <div class="row mb-3">
                            <!-- <label for="description1" class="col-sm-2 col-form-label">Description</label> -->
                            <div class="col-sm-12">
                                <label for="full_description" class="form-label">Full Description</label>
                                <textarea class="form-control" id="description2" name="full_description" rows="7" cols="50">{{ old('full_description', isset($solo)?$solo->full_description:'') }}</textarea>
                                
                                @error('full_description')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                        </div> */ ?>
                        <div class="row mb-3">
                            <label for="image" class="col-sm-2 col-form-label">Image</label>
                            <div class="col-sm-10">
                                <input type="file" class="form-control" name="image" id="image" >
                                <input type="hidden" class="form-control" name="old_image" value="{{ isset($solo)?$solo->image:'' }}" >
                                @error('image')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="stars" class="col-sm-2 col-form-label">Stars</label>
                            <div class="col-sm-10">
                                <input type="number" class="form-control" id="stars" name="stars" value="{{ old('stars', isset($solo)?$solo->stars:'') }}">
                                @error('stars')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="review_by" class="col-sm-2 col-form-label">Review By</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="review_by" name="review_by" value="{{ old('review_by', isset($solo)?$solo->review_by:'') }}">
                                @error('review_by')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="review_date" class="col-sm-2 col-form-label">Review Date</label>
                            <div class="col-sm-10">
                                <input type="date" class="form-control" id="review_date" name="review_date" value="{{ old('review_date', isset($solo)?date('Y-m-d',strtotime($solo->review_date)):'') }}">
                                @error('review_date')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        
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
                            <a href="{{ url(ADMIN.'-success-stories') }}" class="btn btn-warning">Cancel</a>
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
                            @if($solo->image != '') 
                            @php $is_image = 1; @endphp
                            <div class="img-box my-2">
                            <?php 
                                $delConfig = array(
                                    'table' => 'tbl_success_stories',
                                    'u_field' => 'image',
                                    'w_field' => 'id',
                                    'val' => $solo->id,
                                    'url' => url()->current(),
                                    'old_image' => $solo->image,
                                );
                                $delConfig = base64_encode(json_encode($delConfig)); 
                            ?>
                                <span class="cancel-icon"><a href="{{ url('admin/remove_image/'.$delConfig) }}" onclick="return confirm('Are you sure?')"><i class="bi bi-x-lg" title="Cancel Image"></i></a></span>
                                <img src="{{ url(IMAGE_PATH.$solo->image) }} " class="" alt="image" >
                                <small class="image-title">Image</small>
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


<!-- Modal -->
<div class="modal fade" id="linkModal" tabindex="-1" aria-labelledby="linkModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="linkModalLabel">Generate Hyperlink</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="linkForm">
                    <!-- Input for Link Text -->
                    <div class="mb-3">
                        <label for="linkText" class="form-label">Link Text</label>
                        <input type="text" class="form-control" id="linkText" placeholder="Enter link text" required>
                    </div>
                    <!-- Input for URL -->
                    <div class="mb-3">
                        <label for="linkUrl" class="form-label">Link URL</label>
                        <input type="url" class="form-control" id="linkUrl" placeholder="Enter URL (e.g. https://example.com)" required>
                    </div>
                    <!-- Generate Button -->
                    <button type="button" id="generateLinkBtn" class="btn btn-primary">Generate Link</button>
                </form>
            </div>
        </div>
    </div>
</div>
 
<script src="{{ url('public/assets/ckeditor/ckeditor.js') }}"></script>
<script src="{{ url('public/assets/ckeditor/config.js') }}"></script>

<script>
    // Initialize CKEditor
    var areas = Array('description1','description2');
    $.each(areas, function(i, area){
        CKEDITOR.replace(area, {
            // Optional configurations
            height: 300,
            customConfig: '{{ url("public/assets/ckeditor/config.js") }}', // Custom config file path
            // filebrowserUploadUrl: '{{ url("public/assets/ckeditor/upload.php") }}',
            // filebrowserUploadMethod: 'form'
        });
    });
    $("body").on("keyup","#title", function(event){	
        var urlval = $(this).val();
        var newurl = urlval.replace(/[_\s]/g, '-').replace(/[^a-z0-9-\s]/gi, '');
        $('#url').val(newurl.toLowerCase());
    });
</script>

@endsection()