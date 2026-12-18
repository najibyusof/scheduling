<div class="row">
    <form id="sessionForm">
    	<input type="hidden" name="id" value="{{ encrypt($lecturerconfigs->lecturer_configs_id) }}">
    	<div class="col-sm-6 form-group">
            <label>Campus Name</label><span class="text-red">*</span>
            <select class="form-control" id="campus" name="campus" required="required">
                <option selected>Select Campus</option>
                @foreach ($campus as $campuses)
                <option value="{{ $campuses->id }}">{{ $campuses->code }} - {{ $campuses->name }}</option>
                @endforeach
            </select>
        </div>
        @include('building.partial.buildinglist')
        <div class="col-sm-6 form-group">
            <label for="">Level</label><span class="text-red">*</span>
            <select class="form-control" id="level" name="level">
                <option>Select Level</option>
            </select>
        </div>
        <div class="col-sm-6 form-group">
            <label for="">Room</label><span class="text-red">*</span>
            <select class="form-control" id="room" name="room">
                <option>Select Room</option>
            </select>
        </div>
        <div class="col-sm-12 form-group">
            <label for="">Reason</label><span class="text-red">*</span>
            <textarea id="reason" name="reason" class="form-control"></textarea>
        </div>
    </form>
</div>


<script type="text/javascript">
    $(document).on('change','#campus', function(){
        var campusID = $(this).val();
        var div = $(this).parent();
        var op = '';

        $.ajax({
            type : 'GET',
            url : '{{ route('building.campusbuilding') }}',
            data : {'id':campusID},
            success : function(data){
                op += '<option value="0">Select Building</option>';
                for (var i=0; i<data.length; i++){
                    op += '<option value="' + data[i].id + '">' + data[i].code + ' - ' + data[i].name + '</option>';
                }

                $('#building').html('');
                $('#building').append(op);
            },
            error : function(){
                alert('Failed');
            }
        });
    });

    $(document).on('change','#building', function(){
        var buildingID = $(this).val();
        var div = $(this).parent();
        var op = '';

        $.ajax({
            type : 'GET',
            url : '{{ route('level.buildinglevel') }}',
            data : {'id':buildingID},
            success : function(response){
                console.log(response);
                data = response.data;
                op += '<option value="0">Select Level</option>';
                for (var i=0; i<data.length; i++){
                    op += '<option value="' + data[i].id + '">' + data[i].name + '</option>';
                }
                
                $('#level').html('');
                $('#level').append(op);
            },
            error : function(){
                alert('Failed');
            }
        });
    });

    $(document).on('change','#level', function(){
        var levelID = $(this).val();
        var div = $(this).parent();
        var op = '';

        $.ajax({
            type : 'GET',
            url : '{{ route('room.levelroom') }}',
            data : {'id':levelID},
            success : function(data){
                console.log(data);
                op += '<option value="0">Select Room</option>';
                for (var i=0; i<data.length; i++){
                    op += '<option value="' + data[i].id + '">' + data[i].code + ' - ' + data[i].name + '</option>';
                }

                $('#room').html('');
                $('#room').append(op);
            },
            error : function(){
                alert('Failed');
            }
        });
    });
</script>
