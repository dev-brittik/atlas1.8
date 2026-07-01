<div class="col-md-12">
    <div class="ol-card mb-5">
        <div class="ol-card-body p-3">
            <h4 class="title text-14px mb-3">{{ get_phrase('SMTP Settings') }}</h4>

            <form action="{{ route('system.settings') }}" method="post" enctype="multipart/form-data">@csrf

                <input type="hidden" name="type" value="smtp">

                <div class="row">

                    <div class="col-sm-6 col-md-6 col-lg-6 col-xl-6 col-xxl-4">
                        <div class="mb-3">
                            <label class="form-label required" for="smtp_protocol">{{ get_phrase('SMTP Protocol') }}</label>
                            <input type="text" name="smtp_protocol" value="{{ $settings['smtp_protocol'] }}" class="form-control" id="smtp_protocol" required>
                        </div>
                    </div>


                    <div class="col-sm-6 col-md-6 col-lg-6 col-xl-6 col-xxl-4">
                        <div class="mb-3">
                            <label class="form-label required" for="smtp_encryption">{{ get_phrase('SMTP encryption') }}</label>
                            <input type="text" name="smtp_encryption" value="{{ $settings['smtp_encryption'] }}" class="form-control" id="smtp_encryption" required>
                        </div>
                    </div>


                    <div class="col-sm-6 col-md-6 col-lg-6 col-xl-6 col-xxl-4">
                        <div class="mb-3">
                            <label class="form-label required" for="smtp_host">{{ get_phrase('SMTP host') }}</label>
                            <input type="text" name="smtp_host" value="{{ $settings['smtp_host'] }}" class="form-control" id="smtp_host" required>
                        </div>
                    </div>


                    <div class="col-sm-6 col-md-6 col-lg-6 col-xl-6 col-xxl-4">
                        <div class="mb-3">
                            <label class="form-label required" for="smtp_port">{{ get_phrase('SMTP port') }}</label>
                            <input type="number" name="smtp_port" value="{{ $settings['smtp_port'] }}" class="form-control" id="smtp_port" required>
                        </div>
                    </div>


                    <div class="col-sm-6 col-md-6 col-lg-6 col-xl-6 col-xxl-4">
                        <div class="mb-3">
                            <label class="form-label required" for="smtp_user">{{ get_phrase('SMTP user') }}</label>
                            <input type="text" name="smtp_user" value="{{ $settings['smtp_user'] }}" class="form-control" id="smtp_user" required>
                        </div>
                    </div>


                    <div class="col-sm-6 col-md-6 col-lg-6 col-xl-6 col-xxl-4">
                        <div class="mb-3">
                            <label class="form-label required" for="smtp_email">{{ get_phrase('SMTP email') }}</label>
                            <input type="email" name="smtp_email" value="{{ $settings['smtp_email'] }}" class="form-control" id="smtp_email" required>
                        </div>
                    </div>


                    <div class="col-sm-6 col-md-6 col-lg-6 col-xl-6 col-xxl-4">
                        <div class="mb-3">
                            <label class="form-label required" for="smtp_pass">{{ get_phrase('SMTP pass') }}</label>
                            <input type="password" name="smtp_pass" value="{{ $settings['smtp_pass'] }}" class="form-control" id="smtp_pass" required>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end align-items-end">
                    <button type="submit" class="btn ol-btn-outline-secondary">
                        <span>{{ get_phrase('Save') }}</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


@push('js')
    <script>
        $(document).ready(function() {
            $('#smtp_pass').on('focus blur', function(e) {
                $(this).attr('type', e.type === 'focus' ? 'text' : 'password');
            });
        });
    </script>
@endpush
