$(document).ready(function() {

	$.ajaxSetup({
	   headers: { 'X-CSRF-Token' : $('meta[name=_token]').attr('content') }
	});

	var counter = 1;

	$('#addQual').click(function (e) {

		var qualId = $('#qualificationType').val();
		$('#qualificationType').children('[value='+ qualId +']').addClass('hidden');
		$('#qualificationType').val('none');


		$.get('/getQualDetail/'+ qualId, function (data) {
			if(data != null){
				createQual(data);
			}
		},'json');

		function createQual(data) {
			var addCode = '<div class="row" id="qualBox' + data.qualification_id + '"> '+
			'<div class="col-md-12">' +
				'<div class="bg-lightest border-1px p-25 mb-10" id="box'+ counter + '">' +
					'<div class="row">' +
						'<div class="col-md-12">'+
							'<h3>' + data.qualification_desc + '<button type="button" value="' + data.qualification_id + '" class="btn btn-theme-colored btn-sm pull-right top-right delete-qual-box">Delete</button></h3>'+
							'<div class="line-bottom"></div>' +
							'<input name="qualId[]" type="hidden" value="' + data.qualification_id +'">' +
							'<div class="row">' +
								'<div class="col-md-6">' +
									'<div class="form-group">'+
										'<label for="pos">Place of Study</label>' +
										'<select style="text-transform:uppercase" required id="pos" name="pos' + data.qualification_id + '" class="form-control pos"></select>' +
										// '<input required type="text" class="form-control pos" id="pos" name="pos' + data.qualification_id +'" placeholder="School/Institution/University">'+
									'</div>' +
								'</div>' ;

								if(data.require_cgpa){

									addCode = addCode +'<div class="col-md-6">' +
											'<div class="form-group">'+
												'<label for="cgpa">CGPA</label>'+
												'<input required type="text" class="form-control" id="cgpa" name="cgpa' + data.qualification_id +'"  placeholder="4.00, 3.4, etc..">'+
											'</div>'+
										'</div>' ;

								}

			addCode = addCode +'<div class="col-md-6">' +
									'<div class="form-group">'+
										'<label for="year">Year</label>' +
										'<select class="form-control" id="year" name="year' + data.qualification_id +'" required="yes">';

										for(var ind =2000;ind <= $('#currentYear').val();ind++){
											addCode = addCode + '<option value="' + ind +'">'+ ind +'</option>';

										}

										// '<input required type="text" class="form-control" id="year" name="year' + data.qualification_id +'"  placeholder="2009, 2010, etc..">';
										addCode = addCode +   '</select></div>'+
								'</div>' ;

								if(data.require_title){

									addCode = addCode +'<div class="col-md-12">' +
										'<div class="form-group">'+
										'<label for="title">Title</label>'+
										'<input required style="text-transform:uppercase" type="text" class="form-control" id="title" name="title' + data.qualification_id +'"  placeholder="Diploma In Science, etc..">'+
										'</div>'+
										'</div>' ;

								}

			addCode = addCode +'</div>' ;

							if(data.require_subject){
								addCode = addCode + '<div class="form-group">'+
								'<label>Result</label>'+
								'<p>Please enter subject taken and results</p>'+
								'<table class="table table-bordered table-responsive">'+
									'<thead>'+
										'<th>Subject Name</th>'+
										'<th class="col-sm-2">Result</th>'+
										'<th class="col-sm-2">Score(%)</th>'+
										'<th class="col-sm-1"></th>'+
									'</thead>'+
									'<tbody id="table' + data.qualification_id+'">'+
										'<tr class="hidden">'+
											'<input type="hidden" value="0">' +
											'<td>'+
												'<select id="subOpt'+ data.qualification_id+'" class="subj select form-control input-sm">'+
													'<option value="">Select Subject</option>' ;

			for(var i = 0 ; i < data.subjects.length; i++){
				addCode += '<option value="'+ data.subjects[i].subject_id +'">' + data.subjects[i].subject_name + '</option>';
			}
			addCode +=                          '</select>'+
											'</td>'+
											'<td>'+
												'<select id="graOpt'+ data.qualification_id+'" class="select form-control input-sm">'+
													'<option value="">Grade</option>' ;
			for(var i = 0 ; i < data.grades.length; i++){
				addCode += '<option value="'+ data.grades[i].grade_id +'">' + data.grades[i].grade_name + '</option>';
			}
			 addCode +=                         '</select>'+
											'</td>'+
											'<td><input required type="number" class="percentage form-control input-sm" style="height:auto" id="perOpt'+ data.qualification_id+'" placeholder="80, 50, etc.."></td>' +
											'<td>'+
												'<button type="button" class="btn btn-danger btn-sm delete-sub" value="' + 0 +'"><i class="fa fa-trash"></i>&nbsp;Delete  </button>'+
											'</td>'+
										'</tr>'+
									'</tbody>'+
								'</table>'+
							'</div>'+
							'<div class="inline-block">'+
								'<button type="button" value="' + data.qualification_id +'" class="btn btn-theme-colored btn-sm add-subject">Add Subject</button> '+
							'</div>';
							}

			addCode = addCode +'</div>'+
					'</div>'+
				'</div>'+
			'</div>'+
		'</div>';

		$('#appQualForm').append(addCode);
		$('#qualBox'+data.qualification_id).hide().fadeIn(900);

		$("html,body").animate({ scrollTop: $('#qualBox'+data.qualification_id).offset().top },1000);
		//("html,body").scrollTo($('#box'+counter));
		counter++;

			$(".pos").select2({
				placeholder: "School/Institution/University",
				minimumInputLength: 3,
				allowClear: true,
				ajax: {
					url: flagsUrl ,
					dataType: 'json',
					data: function (params) {
						return {
							q: $.trim(params.term)
						};
					},
					processResults: function (data) {
						return {
							results: data
						};
					},
					cache: true
				},
				escapeMarkup: function (markup) { return markup; },
				minimumInputLength: 4,
				tags: true
			});

		}

	});

	$('body').on('click','.delete-qual-box',function (e){
		$('#qualBox' + $(this).val()).fadeOut(600,function () {
			$(this).remove();
		});
		$('#qualificationType').children('[value='+ $(this).val() +']').removeClass('hidden');
	});

	$('body').on('click','.delete-sub',function (e){
		$(this).parents('tr').remove();
	});

	$('body').on('click','.add-subject',function (e){

		var id = $(this).val();
		var rowIndex = parseInt($('#table'+id).children('tr').last().find('input:hidden').val()) + 1 ;
		var copySub = $('#subOpt' + id + ' option').clone();
		var copyGra = $('#graOpt' + id + ' option').clone();

		var subId = 'sub'+id+'-'+rowIndex ;
		var graId = 'gra'+id+'-'+rowIndex ;
		var perId = 'per'+id+'-'+rowIndex ;

		var newRow = '<tr>'+
			'<td>'+
			'<input type="hidden" class="hidden" value="' + (rowIndex) + '">'  +
			'<select id="' + subId + '" name="sub'+ id +'[]" class="subj select form-control input-sm">' +
			'</select>' +
			'</td>'+
			'<td>'+
			'<select id="' + graId + '" name="gra'+ id +'[]" class="select form-control input-sm">'+
			'</select>'+
			'</td>'+
			'<td><input required type="number" class="percentage form-control input-sm" style="height:auto" id="' + perId + '" name="per'+ id +'[]" placeholder="80, 50, etc.."></td>' +
			'<td>'+
			'<button type="button" class="btn btn-danger btn-sm delete-sub"><i class="fa fa-trash"></i>&nbsp;Delete  </button>'+
			'</td>'+
			'</tr>';

		$('#table'+id).append(newRow);
		$('#'+subId).append(copySub);
		$('#'+graId).append(copyGra);

		$(".percentage").keypress(function(event){
			if(event.which != 8 && isNaN(String.fromCharCode(event.which))){
				event.preventDefault(); //stop character from entering input
			}
		});

		$(".percentage").keyup(function(event){
			if(this.value > 100){
				this.value = 100;
			}

			if(this.value < 0){
				this.value = 0;
			}

			if(this.value == ''){
				this.value = 0;
			}
		});

		$(".subj").change(function(event){
			var subjId = this.id;
			var percentId = subjId.replace("sub", "per");
			var subjectIdValue = this.value;

			$.ajax({
				url: '/checkPercentage',
				data: { subjectIdValue: subjectIdValue },
				type:'post',
				success: function(data){
					 if(data == 0)
					 {
						document.getElementById(percentId).readOnly = true;
						document.getElementById(percentId).value = "Not required";
						document.getElementById(percentId).placeholder = "Not required";
					 }

					 else
					 {
						document.getElementById(percentId).readOnly = false;
						document.getElementById(percentId).value = 0;
						document.getElementById(percentId).focus();
					 }
				},
			});
		});
	});

	$('.submit-form-l').click( function () {
		var afterSubmit = $(this).val();
		$('#afterSubmit').val(afterSubmit) ;
		$('#appQualForm').submit();
	});

	$(".percentage").keypress(function(event){
		if(event.which != 8 && isNaN(String.fromCharCode(event.which))){
			event.preventDefault(); //stop character from entering input
		}
	});

	$(".percentage").keyup(function(event){
		if(this.value > 100){
			this.value = 100;
		}

		if(this.value < 0){
			this.value = 0;
		}

		if(this.value == ''){
			this.value = 0;
		}
	});

	$(".subj").change(function(event){
		var subjId = this.id;
		var percentId = subjId.replace("sub", "per");
		var subjectIdValue = this.value;

		$.ajax({
			url: '/checkPercentage',
			data: { subjectIdValue: subjectIdValue },
			type:'post',
			success: function(data){

				 if(data == 0)
				 {
					document.getElementById(percentId).readOnly = true;
					document.getElementById(percentId).value = "Not required";
					document.getElementById(percentId).placeholder = "Not required";
				 }

				 else
				 {
					document.getElementById(percentId).readOnly = false;
					document.getElementById(percentId).value = 0;
					document.getElementById(percentId).focus();
				 }

			},
		});
	});
});