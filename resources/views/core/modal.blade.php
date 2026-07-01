<!-- Loading Placeholder -->
<div class="placeholder-content d-none">
    <div class="d-flex justify-content-center align-items-center flex-column" id="loading-placeholder">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">{{ get_phrase('Loading...') }}</span>
        </div>
        <p class="py-3 text-center">{{ get_phrase('Loading, please wait...') }}</p>
    </div>
</div>

<!-- Modal Structure -->
<div class="modal fade ad-modal" id="modal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-6" id="modalLabel"></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    <i class="fi fi-br-cross-small"></i>
                </button>
            </div>
            <div class="modal-body"></div>
        </div>
    </div>
</div>


<!-- alert modal start -->
<div class="modal fade ad-modal" id="confirm-modal" tabindex="-1" aria-labelledby="confirm-modal-label" aria-hidden="true">
    <div class="modal-dialog sm-modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body">
                <div class="ad-modal-form">
                    <div class="sm-modal-content border-0 text-center">
                        <p class="fs-5">{{ get_phrase('Are you sure?') }}</p>

                        <p class="fw-medium fs-12px mt-2 mb-4">
                            <span class="d-block">{{ get_phrase('If you choose "Confirm"') }}</span>
                            <span>{{ get_phrase('You will not be able to undo this action.') }}</span>
                        </p>
                    </div>
                    <div class="d-flex align-items-center justify-content-center mt-3 gap-2">
                        <button type="button" data-bs-dismiss="modal" class="btn btn-secondary">
                            {{ get_phrase('Cancel') }}
                        </button>
                        <a href="javascript:void(0);" class="btn btn-danger">
                            {{ get_phrase('Confirm') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



<script>
    $(document).ready(function() {
        $('button[data-modal="modal"]').on('click', function() {
            const button = $(this);
            const url = button.data('url');
            const title = button.data('title') || button.text().trim();
            const size = button.data('size') || '';

            const modal = $('#modal');
            const modalBody = modal.find('.modal-body');
            const modalDialog = modal.find('.modal-dialog');

            // loading placeholder
            modalBody.html($('.placeholder-content').html());

            // configure modal settings
            modal.find('.modal-title').text(title);
            modalDialog.attr('class', `modal-dialog modal-dialog-centered ${size}`);

            // display the modal
            modal.modal('show');

            // fetch content via AJAX
            $.get(url)
                .done(function(response) {
                    modalBody.html(response);
                })
                .fail(function(xhr, status, error) {
                    modalBody.html('<p class="text-center text-danger">Failed to load content.</p>');
                });
        });

        $('button[data-modal="alert"]').on('click', function() {
            const $this = $(this);
            const url = $this.data('url');

            const confirmModal = $('#confirm-modal');
            const confirmButton = confirmModal.find('a');

            confirmButton.attr('href', url);
            confirmModal.modal('show');
        });
    });
</script>
