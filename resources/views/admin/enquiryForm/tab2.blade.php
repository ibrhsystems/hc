    <input type="hidden" name="submit" value="tab2">
    <div class="iti-Sections">
        <div class="row mb-3">
            <label for="tab2_title" class="col-sm-2 col-form-label">Title</label>
            <div class="col-sm-10">
                <input type="text" class="form-control" id="tab2_title" name="tab2_title" value="{{ $solo->tab2_title }}">
                @error('tab2_title')<span class="text-danger">{{ $message }}</span>@enderror
            </div>
        </div>
        @if(isset($solo) && $solo->tab2_options != '')
        @php $optArr = json_decode($solo->tab2_options); $n=1; @endphp
        @foreach($optArr as $k=>$opt)
        <div class="iti-single {{ ($n > 1)?'mt-2':'' }}">
            <div class="row mb-3">
                <label for="option{{ $n }}" class="col-sm-2 col-form-label">Option{{ $n }}</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="option{{ $n }}" name="tab2_options[]" value="{{ $opt }}">
                    @error('tab2_options.0')<span class="text-danger">{{ $message }}</span>@enderror
                </div>
            </div>
            
            <div class="d-flex justify-content-end">
                <button type="button" class="btn btn-success me-2" onclick="add_section()">Add</button>
                @if($n > 1)
                <button type="button" class="btn btn-danger me-2 removesection">Remove</button>
                @endif
            </div>
        </div>
        @php $n++; @endphp
        @endforeach
        @else
        <div class="iti-single">
            <div class="row mb-3">
                <label for="Option1" class="col-sm-2 col-form-label">Option1</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="Option1" name="tab2_options[]" value="{{ old('tab2_options.0') }}">
                    @error('tab2_options.0')<span class="text-danger">{{ $message }}</span>@enderror
                </div>
            </div>
            
            <div class="d-flex justify-content-end">
                <button type="button" class="btn btn-success me-2" onclick="add_section()">Add</button>
            </div>
        </div>
        @endif
    </div>

    
    <script>
        var secno = <?=isset($n)?$n:2?>;
        
        function add_section(){
            var sectionHtml = '<div class="iti-single mt-2">'+
                '<div class="row mb-3">'+
                    '<label for="Option'+secno+'" class="col-sm-2 col-form-label">Option'+secno+'</label>'+
                    '<div class="col-sm-10">'+
                        '<input type="text" class="form-control" id="Option'+secno+'" name="tab2_options[]" value="">'+
                    '</div>'+
                '</div>'+
                
                '<div class="d-flex justify-content-end">'+
                    '<button type="button" class="btn btn-success me-2" onclick="add_section()">Add</button>'+
                    '<button type="button" class="btn btn-danger me-2 removesection">Remove</button>'+
                '</div>'+
            '</div>';
            $(".iti-Sections").append(sectionHtml);
            
            secno++;
        }
        $(".iti-Sections").on("click", ".removesection", function() {
            var isConfirmed = confirm("Are you sure?");
            if (isConfirmed) {
                $(this).closest(".iti-single").remove();
            }
        });
        
    </script>