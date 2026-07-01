<form action="{{ route('pages.update', $page->id) }}" method="post" enctype="multipart/form-data">@csrf
    <div class="mb-3">
        <label for="title" class="form-label required">{{ get_phrase('Title') }}</label>
        <input type="text" class="form-control" name="title" value="{{ $page->title }}" id="title" required />
    </div>


    <div class="mb-3">
        <label for="route" class="form-label required">{{ get_phrase('Page Url') }}</label>
        <input type="text" class="form-control" name="route" value="{{ $page->route }}" id="route" required />
        <small>{{ config('app.url') }}/</small><small class="url">{{ $page->route }}</small>
    </div>


    <div class="mb-3">
        <label for="reference_type" class="form-label required">{{ get_phrase('Reference Type') }}</label>
        <select class="chosen-select" name="reference_type" id="reference_type" data-reference="{{ $page->reference_type() }}">
            <option value="">{{ get_phrase('Select page reference') }}</option>
            <option value="website" @selected($page->reference_type() == 'website')>{{ get_phrase('Website') }}</option>
            <option value="product" @selected($page->reference_type() == 'product')>{{ get_phrase('Product') }}</option>
        </select>
    </div>


    <div class="mb-3 d-none" id="reference_section">
        <label for="reference_id" class="form-label required">{{ get_phrase('Reference') }}</label>
        <select class="chosen-select" id="reference_id">
            <option value="">{{ get_phrase('First select reference type') }}</option>
        </select>
    </div>

    <div class="mb-3">
        <label for="is_html_block" class="form-label required">{{ get_phrase('Page Type') }}</label>
        <select class="chosen-select" name="is_html_block" id="is_html_block">
            <option value="">{{ get_phrase('Select page type') }}</option>
            <option value="general" @selected(!$page->is_html_block)>{{ get_phrase('General') }}</option>
            <option value="html" @selected($page->is_html_block)>{{ get_phrase('Html block') }}</option>
        </select>
    </div>


    <div class="d-flex justify-content-end">
        <button type="submit" class="btn ol-btn-outline-secondary">
            <span>{{ get_phrase('Update') }}</span>
        </button>
    </div>
</form>

@include('core.scripts')
@include('core.init-js')

<script>
    $(document).ready(function() {
        refreshReferences();

        handleReferenceTypeChange($('#reference_type').data('reference'));

        $('#reference_type').on('change', function() {
            handleReferenceTypeChange($(this).val());
        });

        $('input[name="route"]').on('input', function() {
            let url = $(this).val();
            $('.url').text(url);
        });
    });

    function handleReferenceTypeChange(reference_type) {
        let data = {
            reference_type: reference_type
        };

        let route = "{{ route('pages.fetch.reference') }}";
        let referenceSection = $('#reference_section');
        let referenceId = $('#reference_id');

        if (data.reference_type !== 'website') {
            referenceSection.removeClass('d-none');
            referenceId.attr('name', 'reference_id');

            ajaxReq(route, 'post', data);
        } else {
            referenceSection.addClass('d-none');
            referenceId.removeAttr('name');
        }
    }

    function refreshReferences() {
        $('#reference_id').trigger("chosen:updated");
    }
</script>

<script type="text/javascript">
    {{-- $(document).ready(function() {
    refreshReferences();

    const initialReference = $('#reference_type').data('reference');
    if (initialReference) {
        handleReferenceTypeChange(initialReference);
    }

    $('#reference_type').on('change', function() {
        handleReferenceTypeChange($(this).val());
    });

    $('input[name="route"]').on('input', function() {
        $('.url').text($(this).val());
    });
});

function handleReferenceTypeChange(reference_type) {
    const route = "{{ route('pages.fetch.reference') }}";
    const referenceSection = $('#reference_section');
    const referenceId = $('#reference_id');

    if (reference_type && reference_type !== 'website') {
        referenceSection.removeClass('d-none');
        referenceId.attr('name', 'reference_id');

        // Example AJAX request (you should implement this in backend to return options)
        ajaxReq(route, 'post', { reference_type: reference_type }, function(response) {
            // Example: populate the dropdown
            referenceId.empty().append(`<option value="">Select</option>`);
            response.data.forEach(item => {
                referenceId.append(`<option value="${item.id}">${item.name}</option>`);
            });
            refreshReferences();
        });

    } else {
        referenceSection.addClass('d-none');
        referenceId.removeAttr('name');
    }
}

function refreshReferences() {
    $('#reference_id').trigger("chosen:updated");
} --}}

</script>
