$(document).ready(function() {

    $(document).on("click","#upload:enabled",function(){
        // var fileInput = document.getElementById('imej');
        // var imej = fileInput.files[0];
        // var formData = new FormData();
        // formData.append('_token', $('input[name="_token"]').val());
        // formData.append('imej', imej);
        // formData.append('id',$("#id").val());

        $(this).html('Upload <i class="fa fa-refresh fa-spin"></i>');
        $(this).attr('disabled',true);
        $('.upload-success').addClass('hidden');
        $('.upload-error').addClass('hidden');

        $.ajax({
            url: "/uploadAppFile", // Url to which the request is send
            type: "POST",
            data: new FormData($("#uploadDoc")[0]), // Data sent to server, a set of key/value pairs (i.e. form fields and values)
            contentType: false,       // The content type used when sending data to the server.
            cache: false,             // To unable request pages to be cached
            processData:false,        // To send DOMDocument or non processed data file it is set to false
            success: function(data)   // A function to be called if request succeeds
            {
                $('.no-upload').addClass('hidden');

                var newData = '<tr id="file'+data.upload_id+'">'+'<td>'+data.doc_type+'</td>' + '<td><a href="/getApplicantFile/'+data.upload_id+'" target="_blank">'+data.upload_original_name+'</a></td>'
                                + '<td><button type="button" class="btn btn-danger btn-xs del-file-app" value="'+ data.upload_id + '">Delete <i class="fa fa-trash"></i></button></td></tr>';
                $('#fileList').append(newData);

                $('.upload-success-list').html('<li>Successfully Uploaded File</li>');
                $('.upload-success').removeClass('hidden');
                setTimeout(location.reload.bind(location), 1000);
            },
            error: function (data) {

               var errors = '';

                $.each( data.responseJSON, function( key, value ) {
                    errors +=  '<li>' + value + '</li>';
                });

               $('.upload-error-list').html(errors);
               $('.upload-error').removeClass('hidden');
            },
            complete:function()
            {
                $('#upload').html('Upload <i class="fa fa-upload"></i>');
                $('#upload').attr('disabled',false);
            },
        });

    });

    $(document).on('click','.del-file-app',function (e){
        var r = confirm('Delete?');

        if(!r){
            return ;
        }

        $('.upload-error').addClass('hidden');
        $('.upload-success').addClass('hidden');
        var current = $(this) ;
        var id = $(this).val();
        $.get('/deleteApplicantFile/'+id, function (data){
            $('.upload-success-list').html('<li>Successfully Deleted File</li>');
            $('.upload-success').removeClass('hidden');
            current.parents('tr').remove();

            var x = $("#uploadTable tr[id^='file']").length;
            console.log(x);
            if(!x){
                $('.no-upload').removeClass('hidden');
            }
            setTimeout(location.reload.bind(location), 1000);
        });
    });

    $('#docType').change(function(){
        var current = $(this).val();
        var getSupported = $('#dataTypes'+current).val();
        var getMaxSize = $('#maxSize'+current).val();

        if(getMaxSize && getSupported){
            $('#infoUp').children('small').html('Maximum file size: '+ getMaxSize +' kB. File type allowed: '+ getSupported +'.');
            $('#upload').attr('disabled',false);
            $('#upload').removeClass('disabled');
        }
        else{
            $('#infoUp').children('small').html('Please select a document category.');
            $('#upload').attr('disabled',true);
            $('#upload').addClass('disabled');
        }

    });



});