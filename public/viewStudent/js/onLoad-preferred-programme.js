$("#preferred_programme1").load('load', function(e) {
    //var tries = e.target.value;
    var tries = document.getElementById('preferred_programme1').value;
    console.log("tries value : " + tries);

    //show selected from DB
    $selected_1st1 = null;
    $selected_2nd1 = null;
    $.get('/preferProgrammeAjax1?id=' + tries, function(data, tries){
        console.log("data first : " + data);

        $('#viewMajor1').hide();
        $('#viewMode1').hide();
        $('#viewPackage1').hide();
        $.each(data, function(index, value){
            if (value.mode_of_study_1 != null){
                $('#viewMode1').show();
                $('#labelMode1').text("Mode of Study");
                if ($selected_2nd1 != value.mode_of_study_1) {
                    $('#mode_programme1').append('<option value="' + value.mode_of_study_1 + '" selected>' + value.mode_of_study_1 + "</option>");
                }
                $selected_1st1 = value.mode_of_study_1;
            }
            else if (value.application_major_1 != null) {
                $('#viewMajor1').show();
                $('#labelMajor1').text("Major");
                if ($selected_2nd1 != value.application_major_1) {
                    $('#major_programme1').append('<option value="' + value.application_major_1 + '" selected>' + value.application_major_1 + "</option>");
                }
                $selected_1st1 = value.application_major_1;
            }
            else if (value.application_package_1 != null) {
                $('#viewPackage1').show();
                $('#labelPackage1').text("Package");
                if ($selected_2nd1 != value.application_package_1) {
                    $('#package_programme1').append('<option value="' + value.application_package_1 + '" selected>' + value.application_package_1 + "</option>");
                }
                $selected_1st1 = value.application_package_1;
            }
        });
    });

    console.log("selected value : " + $selected_1st1);

    //show all dropdown
    $.get('/preferProgrammeAjax2?id=' + tries, function(data, tries){
        console.log("data 2nd : " + data);

        $('#viewMajor1').hide();
        $('#viewMode1').hide();
        $('#viewPackage1').hide();
        $.each(data, function(index, value){
            if (value.mode != null){
                $('#viewMode1').show();
                $('#labelMode1').text("Mode of Study");
                if ($selected_1st1 != value.mode) {
                    $('#mode_programme1').append('<option value="' + value.mode + '">' + value.mode + "</option>");
                }
                $selected_2nd1 = value.mode;
            }
            else if (value.discipline_name != null) {
                $('#viewMajor1').show();
                $('#labelMajor1').text("Major");
                if ($selected_1st1 != value.discipline_name) {
                    $('#major_programme1').append('<option value="' + value.discipline_name + '">' + value.discipline_name + "</option>");
                }
                $selected_2nd1 = value.discipline_name;
            }
            else if (value.package != null) {
                $('#viewPackage1').show();
                $('#labelPackage1').text("Package");
                if ($selected_1st1 != value.package) {
                    $('#package_programme1').append('<option value="' + value.package + '">' + value.package + "</option>");
                }
                $selected_2nd1 = value.package;
            }
            else {
                $('#viewMajor1').hide();
                $('#viewMode1').hide();
                $('#viewPackage1').hide();
            }
        });
    });
});

$("#preferred_programme2").load('load', function(e) {
    //var tries = e.target.value;
    var tries = document.getElementById('preferred_programme2').value;
    console.log("tries value : " + tries);

    //show selected from DB
    $selected_1st1 = null;
    $selected_2nd1 = null;
    $.get('/preferProgrammeAjax1?id=' + tries, function(data, tries){
        console.log("data first : " + data);

        $('#viewMajor2').hide();
        $('#viewMode2').hide();
        $('#viewPackage2').hide();
        $.each(data, function(index, value){
            if (value.mode_of_study_1 != null){
                $('#viewMode2').show();
                $('#labelMode2').text("Mode of Study");
                if ($selected_2nd1 != value.mode_of_study_2) {
                    $('#mode_programme2').append('<option value="' + value.mode_of_study_2 + '" selected>' + value.mode_of_study_2 + "</option>");
                }
                $selected_1st1 = value.mode_of_study_2;
            }
            else if (value.application_major_2 != null) {
                $('#viewMajor2').show();
                $('#labelMajor2').text("Major");
                if ($selected_2nd1 != value.application_major_2) {
                    $('#major_programme1').append('<option value="' + value.application_major_2 + '" selected>' + value.application_major_2 + "</option>");
                }
                $selected_1st1 = value.application_major_2;
            }
            else if (value.application_package_2 != null) {
                $('#viewPackage2').show();
                $('#labelPackage2').text("Package");
                if ($selected_2nd1 != value.application_package_2) {
                    $('#package_programme2').append('<option value="' + value.application_package_2 + '" selected>' + value.application_package_2 + "</option>");
                }
                $selected_1st1 = value.application_package_2;
            }
        });
    });

    console.log("selected value : " + $selected_1st1);

    //show all dropdown
    $.get('/preferProgrammeAjax2?id=' + tries, function(data, tries){
        console.log("data 2nd : " + data);

        $('#viewMajor2').hide();
        $('#viewMode2').hide();
        $('#viewPackage2').hide();
        $.each(data, function(index, value){
            if (value.mode != null){
                $('#viewMode2').show();
                $('#labelMode2').text("Mode of Study");
                if ($selected_1st1 != value.mode) {
                    $('#mode_programme2').append('<option value="' + value.mode + '">' + value.mode + "</option>");
                }
                $selected_2nd1 = value.mode;
            }
            else if (value.discipline_name != null) {
                $('#viewMajor2').show();
                $('#labelMajor2').text("Major");
                if ($selected_1st1 != value.discipline_name) {
                    $('#major_programme2').append('<option value="' + value.discipline_name + '">' + value.discipline_name + "</option>");
                }
                $selected_2nd1 = value.discipline_name;
            }
            else if (value.package != null) {
                $('#viewPackage2').show();
                $('#labelPackage2').text("Package");
                if ($selected_1st1 != value.package) {
                    $('#package_programme2').append('<option value="' + value.package + '">' + value.package + "</option>");
                }
                $selected_2nd1 = value.package;
            }
            else {
                $('#viewMajor2').hide();
                $('#viewMode2').hide();
                $('#viewPackage2').hide();
            }
        });
    });
});

$("#preferred_programme3").load('load', function(e) {
    //var tries = e.target.value;
    var tries = document.getElementById('preferred_programme3').value;
    console.log("tries value : " + tries);

    //show selected from DB
    $selected_1st1 = null;
    $selected_2nd1 = null;
    $.get('/preferProgrammeAjax1?id=' + tries, function(data, tries){
        console.log("data first : " + data);

        $('#viewMajor3').hide();
        $('#viewMode3').hide();
        $('#viewPackage3').hide();
        $.each(data, function(index, value){
            if (value.mode_of_study_3 != null){
                $('#viewMode3').show();
                $('#labelMode3').text("Mode of Study");
                if ($selected_2nd1 != value.mode_of_study_3) {
                    $('#mode_programme3').append('<option value="' + value.mode_of_study_3 + '" selected>' + value.mode_of_study_3 + "</option>");
                }
                $selected_1st1 = value.mode_of_study_3;
            }
            else if (value.application_major_3 != null) {
                $('#viewMajor3').show();
                $('#labelMajor3').text("Major");
                if ($selected_2nd1 != value.application_major_3) {
                    $('#major_programme1').append('<option value="' + value.application_major_3 + '" selected>' + value.application_major_3 + "</option>");
                }
                $selected_1st1 = value.application_major_3;
            }
            else if (value.application_package_3 != null) {
                $('#viewPackage3').show();
                $('#labelPackage3').text("Package");
                if ($selected_2nd1 != value.application_package_3) {
                    $('#package_programme3').append('<option value="' + value.application_package_3 + '" selected>' + value.application_package_3 + "</option>");
                }
                $selected_1st1 = value.application_package_3;
            }
        });
    });

    console.log("selected value : " + $selected_1st1);

    //show all dropdown
    $.get('/preferProgrammeAjax2?id=' + tries, function(data, tries){
        console.log("data 2nd : " + data);

        $('#viewMajor3').hide();
        $('#viewMode3').hide();
        $('#viewPackage3').hide();
        $.each(data, function(index, value){
            if (value.mode != null){
                $('#viewMode3').show();
                $('#labelMode3').text("Mode of Study");
                if ($selected_1st1 != value.mode) {
                    $('#mode_programme3').append('<option value="' + value.mode + '">' + value.mode + "</option>");
                }
                $selected_2nd1 = value.mode;
            }
            else if (value.discipline_name != null) {
                $('#viewMajor3').show();
                $('#labelMajor3').text("Major");
                if ($selected_1st1 != value.discipline_name) {
                    $('#major_programme3').append('<option value="' + value.discipline_name + '">' + value.discipline_name + "</option>");
                }
                $selected_2nd1 = value.discipline_name;
            }
            else if (value.package != null) {
                $('#viewPackage3').show();
                $('#labelPackage3').text("Package");
                if ($selected_1st1 != value.package) {
                    $('#package_programme3').append('<option value="' + value.package + '">' + value.package + "</option>");
                }
                $selected_2nd1 = value.package;
            }
            else {
                $('#viewMajor3').hide();
                $('#viewMode3').hide();
                $('#viewPackage3').hide();
            }
        });
    });
});