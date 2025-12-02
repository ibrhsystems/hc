@extends("admin._layouts.master")
@section("content")

    <main id="main" class="main">
        <div class="pagetitle ">
          <div class="d-flex justify-content-between">
            <h1>Careers</h1>
            <a href="{{ url(ADMIN.'-add-career') }}" class="btn btn-primary">Add Career</a>
          </div>
          <nav>
              <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="{{ url(ADMIN) }}">Dashboard</a></li>
              <li class="breadcrumb-item active">careers</li>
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
              <table class="table datatable">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Job Title</th>
                    <th>Url</th>
                    <th>Job Type1</th>
                    <th>Job Type2</th>
                    <th>Description</th>
                    <!-- <th>Image</th> -->
                    <th>Status</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                @if(!empty($careers))
                @php $sn=1; @endphp
                @foreach($careers as $list)
                <tr>
                    <td>{{ $sn++ }}</td>
                    <td>{{ $list->job_title }}</td>
                    <td>{{ $list->url }}</td>
                    <td>{{ $list->job_type_1 }}</td>
                    <td>{{ $list->job_type_2 }}</td>
                    <td> {{ substr($list->description,0,50).'...' }}</td>
                    <?php /* <td>
                        <img alt="image" src="{{ ($list->logo != '')?url(IMAGE_PATH.$list->logo):url(IMAGE_PATH.'dummy.png') }}" width="70px" height="50px"/>
                    </td> */ ?>
                    <?php /* <td><?=$list->post?></td> */ ?>
                    <td>
                        {!! ($list->status=='Y')?'<span class="badge bg-success">Active</span>':'<span class="badge bg-warning">InActive</span>' !!}
                    </td>
                    <td width="200">
                      
                        <a href="{{ url(ADMIN.'-edit-career/'.$list->id) }}" class="btn btn-outline-info"><i class="bi bi-pencil-square"></i></a>
                        <?php /* <a href="<?= base_url('/admin/users/view_one/'.$list->id) ?>"><i class="far fa-eye"></i></a> */ ?>
                        <?php $delConfig = array(
                          'table' => 'tbl_careers',
                          'field' => 'id',
                          'val' => $list->id,
                          'url' => ADMIN.'-careers',
                          'old_image' => null,
                        );
                        $delConfig = base64_encode(json_encode($delConfig)); ?>
                        <a href="{{ url(ADMIN.'-deleteRecord/'.$delConfig) }}" onclick="return confirm('Are you sure?')"  class="btn btn-outline-info" style="color:red"><i class="bi bi-trash"></i></a>
                     
                        
                    </td>
                </tr>
                @endforeach
                @else
                    <tr><td colspan="5" class="text-danger text-center">No Data Available</td></tr>
                @endif
                </tbody>
              </table>
              <!-- End Table with stripped rows -->
            </div>
          </div>
        </div>
      </div>
        </section>
    </main><!-- End #main -->
    @endsection()