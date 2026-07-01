<div class="col-md-6">
    <div class="ol-card mb-3">
        <div class="ol-card-body p-3">

            <form action="{{ route('website.settings') }}" method="post" enctype="multipart/form-data">@csrf

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="title text-14px">{{ get_phrase('Terms Of Use') }}</h4>

                    <div class="d-flex justify-content-end align-items-end">
                        <button type="submit" class="btn ol-btn-outline-secondary">
                            <span>{{ get_phrase('Save') }}</span>
                        </button>
                    </div>
                </div>

                <input type="hidden" name="type" value="policy">
                <input type="hidden" name="policy" value="terms_of_use">
                <textarea name="content" class="form-control tinymce-textarea" data-height="450">{!! get_settings('terms_of_use') !!}</textarea>
            </form>
        </div>
    </div>
</div>


<div class="col-md-6">
    <div class="ol-card mb-3">
        <div class="ol-card-body p-3">

            <form action="{{ route('website.settings') }}" method="post" enctype="multipart/form-data">@csrf

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="title text-14px">{{ get_phrase('Privacy Policy') }}</h4>

                    <div class="d-flex justify-content-end align-items-end">
                        <button type="submit" class="btn ol-btn-outline-secondary">
                            <span>{{ get_phrase('Save') }}</span>
                        </button>
                    </div>
                </div>

                <input type="hidden" name="type" value="policy">
                <input type="hidden" name="policy" value="privacy_policy">
                <textarea name="content" class="form-control tinymce-textarea" data-height="450">{!! get_settings('privacy_policy') !!}</textarea>
            </form>
        </div>
    </div>
</div>


<div class="col-md-6">
    <div class="ol-card mb-3">
        <div class="ol-card-body p-3">

            <form action="{{ route('website.settings') }}" method="post" enctype="multipart/form-data">@csrf

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="title text-14px">{{ get_phrase('Refund Policy') }}</h4>

                    <div class="d-flex justify-content-end align-items-end">
                        <button type="submit" class="btn ol-btn-outline-secondary">
                            <span>{{ get_phrase('Save') }}</span>
                        </button>
                    </div>
                </div>

                <input type="hidden" name="type" value="policy">
                <input type="hidden" name="policy" value="refund_policy">
                <textarea name="content" class="form-control tinymce-textarea" data-height="450">{!! get_settings('refund_policy') !!}</textarea>
            </form>
        </div>
    </div>
</div>


<div class="col-md-6">
    <div class="ol-card mb-3">
        <div class="ol-card-body p-3">

            <form action="{{ route('website.settings') }}" method="post" enctype="multipart/form-data">@csrf

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="title text-14px">{{ get_phrase('Support Policy') }}</h4>

                    <div class="d-flex justify-content-end align-items-end">
                        <button type="submit" class="btn ol-btn-outline-secondary">
                            <span>{{ get_phrase('Save') }}</span>
                        </button>
                    </div>
                </div>

                <input type="hidden" name="type" value="policy">
                <input type="hidden" name="policy" value="support_policy">
                <textarea name="content" class="form-control tinymce-textarea" data-height="450">{!! get_settings('support_policy') !!}</textarea>
            </form>
        </div>
    </div>
</div>