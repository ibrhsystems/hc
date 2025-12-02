@extends("admin._layouts.master")
@section("content")

    <main id="main" class="main">
        <div class="pagetitle ">
          <div class="d-flex justify-content-between">
            <h1>List of Enquiry from popup</h1>
            <?php /* <a href="{{ url(ADMIN.'-add-banner') }}" class="btn btn-primary">Add banner</a> */ ?>
          </div>
          <nav>
              <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="{{ url(ADMIN) }}">Dashboard</a></li>
              <li class="breadcrumb-item active">popup-enquiry</li>
              </ol>
          </nav>
          
        </div><!-- End Page Title -->

        <section class="section ">
        <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <?php if(Session::has('message')){ 
                echo '<h5 class="card-title">'.
                  alertBS(session('message')['msg'], session('message')['type']).
                '</h5>';
                } ?>

              <!-- Table with stripped rows -->
              <div class="table-responsive">
              <table class="table datatable">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>PostCode</th>
                    <th>Option-1</th>
                    <th>Option-2</th>
                    <th>Option-3</th>
                    <th>Option-4</th>
                    <th>Option-5</th>
                    <th>Option-6</th>
                    <th>Additional Details</th>
                    <th>Status</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                @if(!empty($enqList))
                @php $sn=1; @endphp
                @foreach($enqList as $list)
                @php 
                  $colorArr = ['primary','secondary','success','warning','info','dark'];
                  $opt1Arr = json_decode($list->option1);
                  $opt1Badge = '<span class="badge bg-danger">N/A</span>';
                  if(!empty($opt1Arr)){
                    $opt1Badge = '';
                    foreach($opt1Arr as $k=>$ct){
                      $opt1Badge .= '<span class="badge bg-'. $colorArr[$k].'">'.$ct.'</span>';
                    }
                  }
                  $opt2Arr = json_decode($list->option2);
                  $opt2Badge = '<span class="badge bg-danger">N/A</span>';
                  if(!empty($opt2Arr)){
                    $opt2Badge = '';
                    foreach($opt2Arr as $k=>$cr){
                      $opt2Badge .= '<span class="badge bg-'. $colorArr[$k].'">'.$cr.'</span>';
                    }
                  }
                  $opt3Arr = json_decode($list->option3);
                  $opt3Badge = '<span class="badge bg-danger">N/A</span>';
                  if(!empty($opt3Arr)){
                    $opt3Badge = '';
                    foreach($opt3Arr as $k=>$hs){
                      $opt3Badge .= '<span class="badge bg-'. $colorArr[$k].'">'.$hs.'</span>';
                    }
                  }
                  $opt4Arr = json_decode($list->option4);
                  $opt4Badge = '<span class="badge bg-danger">N/A</span>';
                  if(!empty($opt4Arr)){
                    $opt4Badge = '';
                    foreach($opt4Arr as $k=>$ft){
                      $opt4Badge .= '<span class="badge bg-'. $colorArr[$k].'">'.$ft.'</span>';
                    }
                  }
                  $opt5Arr = json_decode($list->option5);
                  $opt5Badge = '<span class="badge bg-danger">N/A</span>';
                  if(!empty($opt5Arr)){
                    $opt5Badge = '';
                    foreach($opt5Arr as $k=>$ft){
                      $opt5Badge .= '<span class="badge bg-'. $colorArr[$k].'">'.$ft.'</span>';
                    }
                  }
                  $opt6Arr = json_decode($list->option6);
                  $opt6Badge = '<span class="badge bg-danger">N/A</span>';
                  if(!empty($opt6Arr)){
                    $opt6Badge = '';
                    foreach($opt6Arr as $k=>$ft){
                      $opt6Badge .= '<span class="badge bg-'. $colorArr[$k].'">'.$ft.'</span>';
                    }
                  }
                @endphp
                <tr>
                    <td>{{ $sn++; }}</td>
                    <td>{{ $list->fullname }}</td>
                    <td>{{ $list->email }}</td>
                    <td>{{ $list->phonenumber }}</td>
                    <td>{{ $list->address }}</td>
                    <td>{{ $list->postcode }}</td>
                    <td>{!! $opt1Badge !!}</td>
                    <td>{!! $opt2Badge !!}</td>
                    <td>{!! $opt3Badge !!}</td>
                    <td>{!! $opt4Badge !!}</td>
                    <td>{!! $opt5Badge !!}</td>
                    <td>{!! $opt6Badge !!}</td>
                    <td>{!! $list->additional !!}</td>
                    
                    <td>
                        {!! ($list->status == 'N')?'<span class="badge bg-success">New</span>':'<span class="badge bg-warning">Old</span>' !!}
                    </td>
                    <td><button type="button" class="btn btn-outline-info" onclick="change_status(<?=$list->id.',\''.$list->status.'\''?>);">Change Status</button></td>
                    <?php /* <td width="200">
                        <a href="{{  url(ADMIN.'-edit-banner/'.$list->id) }}" class="btn btn-outline-info"><i class="bi bi-pencil-square"></i></a>
                        <!--<a href="{{  url('/admin/users/view_one/'.$list->id) ?>"><i class="far fa-eye"></i></a>-->
                        <?php $delConfig = array(
                          'table' => 'tbl_banner',
                          'field' => 'id',
                          'val' => $list->id,
                          'url' => ADMIN.'-banner',
                          'old_image' => $list->image,
                        );
                        $delConfig = base64_encode(json_encode($delConfig)); ?>
                        <a href="{{ url(ADMIN.'-deleteRecord/'.$delConfig) }}" onclick="return confirm('Are you sure?')"  class="btn btn-outline-info" style="color:red"><i class="bi bi-trash"></i></a>
                        
                    </td> */ ?>
                </tr>
                @endforeach
                @else
                    <tr><td colspan="5">No Data Available</td></tr>
                @endif
                </tbody>
              </table>
              <!-- End Table with stripped rows -->
              </div>

            </div>
          </div>

        </div>
      </div>
        </section>

    </main><!-- End #main -->
    <!-- Modal -->
    <div class="modal fade" id="change-status-modal" tabindex="-1" data-bs-backdrop="false" style="" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header bg-success text-light">
            <h5 class="modal-title">Change Status</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form action="{{ url()->current() }}" method="post">
            @csrf
          <input type="hidden" name="id" id="c_id" value="">
          <div class="modal-body">
            <fieldset class="row mb-3">
                <legend class="col-form-label col-sm-2 pt-0">Status</legend>
                <div class="col-sm-10">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="status" id="statusN" value="N" >
                        <label class="form-check-label" for="status1">
                        New
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="status" id="statusO" value="O" >
                        <label class="form-check-label" for="status2">
                        Old
                        </label>
                    </div>
                    <span class="text-danger"></span>
                    
                </div>
            </fieldset>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary">Save changes</button>
          </div>
          </form>
        </div>
      </div>
    </div>

    <script>
      function change_status(id, status){
        $("#c_id").val(id);
        $("#status"+status).prop("checked", true);
        $("#change-status-modal").modal('show');
      }
    </script>
    @endsection()