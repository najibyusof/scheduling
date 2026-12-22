<script type="text/javascript">
    function hopeParseDateValue(pDate) {
        if (pDate === null || pDate === undefined || pDate === '') {
            return null;
        }
        var value = String(pDate);
        var dmy = value.match(/^(\d{2})\/(\d{2})\/(\d{4})$/);
        if (dmy) {
            return new Date(parseInt(dmy[3], 10), parseInt(dmy[2], 10) - 1, parseInt(dmy[1], 10));
        }
        var ymd = value.match(/^(\d{4})-(\d{2})-(\d{2})$/);
        if (ymd) {
            return new Date(parseInt(ymd[1], 10), parseInt(ymd[2], 10) - 1, parseInt(ymd[3], 10));
        }
        var parsed = new Date(value);
        return isNaN(parsed.getTime()) ? null : new Date(parsed.getFullYear(), parsed.getMonth(), parsed.getDate());
    }

    function hopeIsEndBeforeStart(startValue, endValue) {
        var start = hopeParseDateValue(startValue);
        var end = hopeParseDateValue(endValue);
        return !!(start && end && end.getTime() < start.getTime());
    }

    var hopeDateRangeDialogOpen = false;

    function hopeWarnEndBeforeStart($endInput, showPicker) {
        if (hopeDateRangeDialogOpen) {
            return;
        }
        hopeDateRangeDialogOpen = true;
        $endInput.val('');
        swal({
            title: 'Invalid date range',
            text: 'End date cannot be less than start date. Please choose a new end date.',
            type: 'error',
            confirmButtonText: 'OK'
        }).then(function () {
            hopeDateRangeDialogOpen = false;
            if (showPicker) {
                $endInput.datepicker('show');
            }
        }).catch(function () {
            hopeDateRangeDialogOpen = false;
            if (showPicker) {
                $endInput.datepicker('show');
            }
        });
    }
</script>
