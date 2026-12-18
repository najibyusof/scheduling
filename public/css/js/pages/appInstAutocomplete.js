

$(document).ready(function() {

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

});