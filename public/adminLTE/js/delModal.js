$(document).ready(function() {

    $('table').on('click','.del-modal',function (e){
        $('#delModal').modal('show');
        $('#deleteForm').attr('action',$(this).val());
        //$('#delId').attr("href","/deleteGrade/"+$(this).val());
    });

});