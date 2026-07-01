<div class="col-md-12">
    <div class="ol-card mb-5">
        <div class="ol-card-body p-3">
            <h4 class="title text-14px mb-3">{{ get_phrase('Social Media') }}</h4>

            <form action="{{ route('system.settings') }}" method="post" enctype="multipart/form-data">@csrf

                <input type="hidden" name="type" value="social_media">

                <div class="row">

                    <div class="col-sm-6 col-md-6 col-lg-6 col-xl-6 col-xxl-4">
                        <div class="mb-3">
                            <label class="form-label" for="facebook">{{ get_phrase('Facebook') }}</label>
                            <input type="text" name="facebook" value="{{ $settings['facebook'] }}" class="form-control" id="facebook">
                        </div>
                    </div>


                    <div class="col-sm-6 col-md-6 col-lg-6 col-xl-6 col-xxl-4">
                        <div class="mb-3">
                            <label class="form-label" for="twitter">{{ get_phrase('Twitter') }}</label>
                            <input type="text" name="twitter" value="{{ $settings['twitter'] }}" class="form-control" id="twitter">
                        </div>
                    </div>


                    <div class="col-sm-6 col-md-6 col-lg-6 col-xl-6 col-xxl-4">
                        <div class="mb-3">
                            <label class="form-label" for="linkedin">{{ get_phrase('Linkedin') }}</label>
                            <input type="text" name="linkedin" value="{{ $settings['linkedin'] }}" class="form-control" id="linkedin">
                        </div>
                    </div>


                    <div class="col-sm-6 col-md-6 col-lg-6 col-xl-6 col-xxl-4">
                        <div class="mb-3">
                            <label class="form-label" for="instagram">{{ get_phrase('Instagram') }}</label>
                            <input type="text" name="instagram" value="{{ $settings['instagram'] }}" class="form-control" id="instagram">
                        </div>
                    </div>


                    <div class="col-sm-6 col-md-6 col-lg-6 col-xl-6 col-xxl-4">
                        <div class="mb-3">
                            <label class="form-label" for="dribbble">{{ get_phrase('Dribbble') }}</label>
                            <input type="text" name="dribbble" value="{{ $settings['dribbble'] }}" class="form-control" id="dribbble">
                        </div>
                    </div>


                    <div class="col-sm-6 col-md-6 col-lg-6 col-xl-6 col-xxl-4">
                        <div class="mb-3">
                            <label class="form-label" for="discord">{{ get_phrase('Discord') }}</label>
                            <input type="text" name="discord" value="{{ $settings['discord'] }}" class="form-control" id="discord">
                        </div>
                    </div>


                    <div class="col-sm-6 col-md-6 col-lg-6 col-xl-6 col-xxl-4">
                        <div class="mb-3">
                            <label class="form-label" for="youtube">{{ get_phrase('Youtube') }}</label>
                            <input type="text" name="youtube" value="{{ $settings['youtube'] }}" class="form-control" id="youtube">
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
