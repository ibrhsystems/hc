    <input type="hidden" name="submit" value="tab4">
    <div class="iti-Sections">
        <div class="row mb-3">
            <label for="tab4_title" class="col-sm-2 col-form-label">Title</label>
            <div class="col-sm-10">
                <input type="text" class="form-control" id="tab4_title" name="tab4_title" value="{{ $solo->tab4_title }}">
                @error('tab4_title')<span class="text-danger">{{ $message }}</span>@enderror
            </div>
        </div>
        @if(isset($solo) && $solo->tab4_options != '')
        @php $optArr = json_decode($solo->tab4_options); $n=1; @endphp
        @foreach($optArr as $k=>$opt)
        <div class="iti-single {{ ($n > 1)?'mt-2':'' }}">
            <div class="row mb-3">
                <label for="option{{ $n }}" class="col-sm-2 col-form-label">Option{{ $n }}</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="option{{ $n }}" name="tab4_options[]" value="{{ $opt }}">
                    @error('tab4_options.0')<span class="text-danger">{{ $message }}</span>@enderror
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
                    <input type="text" class="form-control" id="Option1" name="tab4_options[]" value="{{ old('tab4_options.0') }}">
                    @error('tab4_options.0')<span class="text-danger">{{ $message }}</span>@enderror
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
                        '<input type="text" class="form-control" id="Option'+secno+'" name="tab4_options[]" value="">'+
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