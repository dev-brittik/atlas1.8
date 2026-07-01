<form action="{{ route('pages.store') }}" method="post" enctype="multipart/form-data">@csrf
    <div class="mb-3">
        <label for="title" class="form-label required">{{ get_phrase('Title') }}</label>
        <input type="text" class="form-control" name="title" id="title" required />
    </div>


    <div class="mb-3">
        <label for="route" class="form-label required">{{ get_phrase('Page Url') }}</label>
        <input type="text" class="form-control" name="route" id="route" required />
        <small>{{ config('app.url') }}/</small><small class="url"></small>
    </div>


    <div class="mb-3">
        <label for="reference_type" class="form-label required">{{ get_phrase('Reference Type') }}</label>
        <select class="chosen-select" name="reference_type" id="reference_type">
            <option value="">{{ get_phrase('Select page reference') }}</option>
            <option value="website">{{ get_phrase('Website') }}</option>
            <option value="product">{{ get_phrase('Product') }}</option>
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
            <option value="general">{{ get_phrase('General') }}</option>
            <option value="html">{{ get_phrase('Html block') }}</option>
        </select>
    </div>


    <div class="d-flex justify-content-end">
        <button type="submit" class="btn ol-btn-outline-secondary">
            <span>{{ get_phrase('Save') }}</span>
        </button>
    </div>
</form>

@include('core.scripts')
@include('core.init-js')

<script>
    $(document).ready(function() {
        $('#reference_type').on('change', handleReferenceTypeChange);

        $('input[name="route"]').on('input', function() {
            let url = $(this).val();
            $('.url').text(url);
        });
    });

    function handleReferenceTypeChange() {
        let data = {
            reference_type: $('#reference_type').val()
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
            referenceId.attr('name');
        }
    }

    function refreshReferences() {
        $('#reference_id').trigger("chosen:updated");
    }
</script>
