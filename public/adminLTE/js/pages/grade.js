/**
 * Created by Syafiq on 3/14/2017.
 */
$(document).ready(function() {

	$('#result').on('click','.delete-button',function (e){
		$('#delModal').modal('show');
		$('#delId').val($(this).val());
		//$('#delId').attr("href","/deleteGrade/"+$(this).val());
	});

	$('#confirmDel').click(function (e){
		$.get('/deleteGrade/'+$('#delId').val(), function (data) {

			if(data == "integrity_constraint")
			{
				$('#delModal').modal('hide');
				$('#error-message').html('Deletion failed. Grade is currently used elsewhere.') ;
				$('.alert-danger').show().delay(6000).fadeOut(300);
			}

			else if(data == "general_error")
			{
				$('#delModal').modal('hide');
				$('#error-message').html('Deletion failed. Please contact system administrator') ;
				$('.alert-danger').show().delay(6000).fadeOut(300);
			}

			else
			{
				$('#gradeList').empty();
				for(var i = 0; i < data.length ; i++){

					var row = '<tr><td>'+ data[i].grade_name +'</td><td>'+ data[i].grade_description +'</td><td>'+ data[i].grade_level +'</td><td>' + data[i].merit + '</td><td>' +
						'<button class="edit-button btn btn-default" value="' + data[i].grade_id +'"><i class="fa fa-edit"></i>Edit</button>  ' +
						'<button class="btn btn-danger delete-button" value="' + data[i].grade_id +'"><span><i class="fa fa-trash"></i>&nbsp;&nbsp;Delete</span></button>' + '</td></tr>' ;
					$('#gradeList').append(row);
				}

				$('#delModal').modal('hide');
				$('#success-message').text('Successfully Deleted Grade') ;
				$('.alert-success').delay(6000).fadeOut(300);
			}

		},'json');
	});

	$('.close-success').click(function (e){
		$('.alert-success').hide();
	});

	$('#gradeList').on('click','.edit-button',function (e){
		var gId = $(this).val() ;
		$('#btn-save').val("update");
		$('#qualIdFrm').val($('#qualId').val());
		$('#frmGrade').trigger("reset");

		$.get('/getGrade/' + gId, function (data) {
			$('#gName').val(data.grade_name);
			$('#gDesc').val(data.grade_description);
			$('#gLevel').val(data.grade_level);
			$('#merit').val(data.merit);
			$('#gId').val(gId);

			$('#gradeModal').modal('show');
		},'json');
	});

	$('#addGrade').click(function(){
		$('#btn-save').val("save");
		$('#qualIdFrm').val($('#qualId').val());
		$('#frmGrade').trigger("reset");
		$('#gradeModal').modal('show');
	});

	$('#copyGrade').click(function(){
		$('#btn-save').val("save");
		$('#qualIdFrm').val($('#qualId').val());
		$('#frmGrade').trigger("reset");
		$('#copyGradeModal').modal('show');
	});

	$("#btn-save").click(function (e){

		$.ajaxSetup({
			headers: {
				'X-CSRF-TOKEN' : $('meta[name="_token"]').attr('content')
			}
		});

		e.preventDefault();

		var formData = {
			gName : $('#gName').val(),
			gDesc : $('#gDesc').val(),
			gLevel : $('#gLevel').val(),
			merit : $('#merit').val(),
			qId : $('#qualIdFrm').val()
		};

		var type = 'POST' ;
		var process = $('#btn-save').val() ;

		if( process != 'save'){
			type = 'PUT' ;
			//var id = $('#qualIdFrm').val();
			formData['gId'] = $('#gId').val();
		}

		$.ajax({
			type : type ,
			url : '/addGradeProcess',
			data : formData ,
			dataType : 'json',
			success : function (data) {
				$('#gradeList').empty();

				for(var i = 0; i < data.length ; i++){

					var grade_name = "";
					var grade_description = "";
					var grade_level = "";
					var merit = "";

					if(data[i].grade_name != null)
						grade_name = data[i].grade_name;
					if(data[i].grade_description != null)
						grade_description = data[i].grade_description;
					if(data[i].grade_level != null)
						grade_level = data[i].grade_level;
					if(data[i].merit != null)
						merit = data[i].merit;

					var row = '<tr><td>'+ grade_name +'</td><td>'+ grade_description +'</td><td>'+ grade_level +'</td><td>' + merit + '</td><td>' +
						 '<button class="edit-button btn btn-default" value="' + data[i].grade_id +'"><i class="fa fa-edit"></i>Edit</button>  ' +
						 '<button class="btn btn-danger delete-button" value="' + data[i].grade_id +'"><span><i class="fa fa-trash"></i>&nbsp;&nbsp;Delete</span></button>' + '</td></tr>' ;
					$('#gradeList').append(row);
				}

				$('#frmGrade').trigger("reset");
				$('#gradeModal').modal('hide');

				if(process == 'save')
					$('#success-message').text('Successfully Added Grade') ;
				else
					$('#success-message').text('Successfully Edited Grade') ;

				$('.alert-success').delay(6000).fadeOut(300);
			}

		});
	});

	//Copy Grade from other qualification
	$("#btn-copy").click(function (e){

		$.ajaxSetup({
			headers: {
				'X-CSRF-TOKEN' : $('meta[name="_token"]').attr('content')
			}
		});

		e.preventDefault();

		var formData = {
			copyqId : $('#copyqId').val(),
			qId : $('#qualIdFrm').val()
		};

		$.ajax({
			type : 'POST' ,
			url : '/copyGradeProcess',
			data : formData ,
			dataType : 'json',
			success : function (data) {
				$('#gradeList').empty();

				for(var i = 0; i < data.length ; i++){

					var grade_name = "";
					var grade_description = "";
					var grade_level = "";
					var merit = "";

					if(data[i].grade_name != null)
					    grade_name = data[i].grade_name;
					if(data[i].grade_description != null)
					    grade_description = data[i].grade_description;
					if(data[i].grade_level != null)
					    grade_level = data[i].grade_level;
					if(data[i].merit != null)
					    merit = data[i].merit;

					var row = '<tr><td>'+ grade_name +'</td><td>'+ grade_description +'</td><td>'+ grade_level +'</td><td>' + merit + '</td><td>' +
						 '<button class="edit-button btn btn-default" value="' + data[i].grade_id +'"><i class="fa fa-edit"></i>Edit</button>  ' +
						 '<button class="btn btn-danger delete-button" value="' + data[i].grade_id +'"><span><i class="fa fa-trash"></i>&nbsp;&nbsp;Delete</span></button>' + '</td></tr>' ;
					$('#gradeList').append(row);
				}

				$('#frmGradeCopy').trigger("reset");
				$('#copyGradeModal').modal('hide');

				$('#success-message').text('Successfully Copied Grade Information') ;
				$('.alert-success').delay(6000).fadeOut(300);
			}

		});
	});
});