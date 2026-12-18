/*
$(document).ready(function(){

    $("#preferred_programme1").on('change', function(e) {
        var valueId = e.target.value;
        console.log(valueId);

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
            }
        })

        e.preventDefault(); 
        
        var data = { id : $('#preferred_programme1').find(':selected').val() };
        var preferName =  e.target.value;
        console.log(data);
        
        var type = "PUT";
        var url = "/registrationLocalAjax";

        $.ajax({
            type: type,
            url: url,
            data: valueId,
            dataType: 'json',
            success: function (data){
                console.log(data);

                $('#viewMode').hide();
                $('#showMode').empty();
                $.each(data, function(index, value){
                    if (data != null) {
                        $('#viewMode').show();
                        $('#labelMode').text("Major");
                        $('#showMode').append('<option value="' + value.discipline_name + '">' + value.discipline_name + "</option>");
                    }
                    else if (data.isempty()) {
                        $('#viewMode').hide();
                        //$('#labelMode').hide();
                        //$('#showMode').hide();
                    }
                });
            }
        });
    });
});
*/

$("#preferred_programme1").on('change', function(e) {
    var tries = e.target.value;
    console.log(tries);

    $.get('/registrationLocalAjax?id=' + tries, function(data, tries){
        console.log(data);

        $('#viewMajor1').hide();
        $('#viewMode1').hide();
        $('#viewPackage1').hide();
        $('#mode_programme1').empty();
        $('#major_programme1').empty();
        $('#package_programme1').empty();
        
        $.each(data, function(index, value){
            if (value.mode != null){
                $('#viewMode1').show();
                $('#labelMode1').text("Mode of Study");
                $('#mode_programme1').append('<option value="' + value.mode + '">' + value.mode + "</option>");
            }
            else if (value.discipline_name != null) {
                $('#viewMajor1').show();
                $('#labelMajor1').text("Major");
                $('#major_programme1').append('<option value="' + value.discipline_name + '">' + value.discipline_name + "</option>");
            }
            else if (value.package != null) {
                $('#viewPackage1').show();
                $('#labelPackage1').text("Package");
                $('#package_programme1').append('<option value="' + value.package + '">' + value.package + "</option>");
            }
            else if (value.program_level == "Diploma") {
                $('#viewMajor1').hide();
                $('#viewMode1').hide();
                $('#viewPackage1').hide();
            }
        });
    });
});

$("#preferred_programme2").on('change', function(e) {

    var tries = e.target.value;
    console.log(tries);

    $.get('/registrationLocalAjax?id=' + tries, function(data){
        //console.log(data);

        $('#viewMajor2').hide();
        $('#viewMode2').hide();
        $('#viewPackage2').hide();
        $('#mode_programme2').empty();
        $('#major_programme2').empty();
        $('#package_programme2').empty();

        $.each(data, function(index, value){
            if (value.mode != null){
                $('#viewMode2').show();
                $('#labelMode2').text("Mode of Study");
                $('#mode_programme2').append('<option value="' + value.mode + '">' + value.mode + "</option>");
            }

            else if (value.discipline_name != null) {
                $('#viewMajor2').show();
                $('#labelMajor2').text("Major");
                $('#major_programme2').append('<option value="' + value.discipline_name + '">' + value.discipline_name + "</option>");
            }

            else if (value.package != null) {
                $('#viewPackage2').show();
                $('#labelPackage2').text("Package");
                $('#package_programme2').append('<option value="' + value.package + '">' + value.package + "</option>");
            }

            else if (value.program_level == "Diploma") {
                $('#viewMajor2').hide();
                $('#viewMode2').hide();
                $('#viewPackage2').hide();
            }
        });
    });
});

$("#preferred_programme3").on('change', function(e) {

    var tries = e.target.value;
    console.log(tries);

    $.get('/registrationLocalAjax?id=' + tries, function(data){
        //console.log(data);

        $('#viewMajor3').hide();
        $('#viewMode3').hide();
        $('#viewPackage3').hide();
        $('#mode_programme3').empty();
        $('#major_programme3').empty();
        $('#package_programme3').empty();

        $.each(data, function(index, value){
            if (value.mode != null){
                $('#viewMode3').show();
                $('#labelMode3').text("Mode of Study");
                $('#mode_programme3').append('<option value="' + value.mode + '">' + value.mode + "</option>");
            }

            else if (value.discipline_name != null) {
                $('#viewMajor3').show();
                $('#labelMajor3').text("Major");
                $('#major_programme3').append('<option value="' + value.discipline_name + '">' + value.discipline_name + "</option>");
            }

            else if (value.package != null) {
                $('#viewPackage3').show();
                $('#labelPackage3').text("Package");
                $('#package_programme3').append('<option value="' + value.package + '">' + value.package + "</option>");
            }

            else if (value.program_level == "Diploma") {
                $('#viewMajor3').hide();
                $('#viewMode3').hide();
                $('#viewPackage3').hide();
            }
        });
    });
});
