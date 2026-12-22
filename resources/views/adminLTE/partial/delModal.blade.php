<div class="modal fade hope-modal" id="delModal" tabindex="-1" role="dialog" aria-labelledby="delModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            @include('adminLTE.partial.hopeModalHeader', ['icon' => 'fa fa-exclamation-triangle', 'danger' => true, 'titleId' => 'delModalLabel', 'title' => 'Confirmation', 'subtitle' => 'This action cannot be undone.'])
            <div class="modal-body">
                <p class="hope-modal-message">Are you sure you want to delete this item?</p>
            </div>
            <div class="modal-footer">
                <form id="deleteForm" action="" method="GET">
                    <button id="confirmDel" role="submit" class="btn btn-danger"><i class="fa fa-trash" style="margin-right: 5px;"></i>Confirm</button>
                    <button class="btn btn-default" data-dismiss="modal" aria-label="Close">Cancel</button>
                </form>
            </div>
        </div>
    </div>
</div>
