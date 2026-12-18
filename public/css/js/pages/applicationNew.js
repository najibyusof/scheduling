/**
 * Created by Syafiq on 4/27/2017.
 */

$(document).ready(function() {

    //DELETE THIS COMMENT LATER - Add Ajax Call for program(whether it has mode of study,discipline(major) and package
    $(document).on('change','[id^=prefProg]',function (e) {

        e.preventDefault();

        var num = $(this).attr('id')[$(this).attr('id').length-1] ;
        var current = $(this);
	    var backups = {};
	    var v = $(this).val();
	    var f = false;

	     $("select[id^=prefProg]").not(this).each(function() {
            if($(this).val() == v && $(this).val() != "") {
                f = true;
                return;
            }
        });

        //check duplicate selected program
     	/*if(f){
            $(this).val(backups[$(this).attr("id")]);
            alert("You have selected this program!");
        }
        else {
            backups[$(this).attr("id")] = v;
        }*/

        $('#additional'+num).children('.row').empty();

        if($(this).val() == '') return ;

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN' : $('meta[name="_token"]').attr('content')
            }
        });

        current.attr('disabled',true);

        $.ajax({
            type : 'GET' ,
            url : '/getAdditionalProgramData/'+$(this).val(),
            dataType : 'json',
            success : function (data) {

                var dt = 0 ;
                var ht = '' ;
                if(data.disciplines.length > 0) dt++;
                if(data.modes.length > 0) dt++;
                if(data.packages.length > 0) dt++;

                //console.log(dt);

                var colSize = dt!=0?12/dt:12;

                if(data.disciplines.length > 0){
                    ht += '<div class="col-md-' + colSize +'">'
                        + '<div class="form-group"><label>Discipline</label> '
                        + '<select required name="dis'+ num +'" class="form-control">';
                        ht +=  '<option value="">--Select Discipline--</option>';
                    $.each( data.disciplines, function( key, value ) {
                        ht +=  '<option value="'+value.discipline_id+'">' + value.discipline_name + '</option>';
                    });
                    ht += '</select></div></div>' ;
                }

                if(data.modes.length > 0){
                    ht += '<div class="col-md-' + colSize +'">'
                        + '<div class="form-group"><label>Mode of Study</label> '
                        + '<select required name="mode'+ num +'" class="form-control">';
                        ht +=  '<option value="">--Select Mode--</option>';
                    $.each( data.modes, function( key, value ) {
                        ht +=  '<option value="'+value.mode_id+'">' + value.mode + '</option>';
                    });
                    ht += '</select></div></div>' ;
                }

                if(data.packages.length > 0){
                    ht += '<div class="col-md-' + colSize +'">'
                        + '<div class="form-group"><label>Package</label> '
                        + '<select required name="pack'+ num +'" class="form-control">';
                        ht +=  '<option value="">--Select Package--</option>'
                    $.each( data.packages, function( key, value ) {
                        ht +=  '<option value="'+value.package_id+'">' + value.package + '</option>';
                    });
                    ht += '</select></div></div>' ;
                }

                $('#additional'+num).children('.row').html(ht);

            },
            complete : function () {
                current.attr('disabled',false);
            },

        });
    });

    $('.submit-form-l').click( function () {
        var afterSubmit = $(this).val();
        $('#afterSubmit').val(afterSubmit) ;
        $('#appQualForm').submit();
    });

});