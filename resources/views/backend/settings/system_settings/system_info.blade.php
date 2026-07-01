<div class="col-md-12">
    <div class="ol-card mb-5">
        <div class="ol-card-body p-3">
            <h4 class="title text-14px mb-3">{{ get_phrase('System Info') }}</h4>

            <form action="{{ route('system.settings') }}" method="post" enctype="multipart/form-data">@csrf

                <input type="hidden" name="type" value="system_info">

                <div class="row">
                    <div class="col-sm-6 col-md-6 col-lg-6 col-xl-6 col-xxl-4">
                        <div class="mb-3">
                            <label class="form-label" for="system_author">{{ get_phrase('System author') }}</label>
                            <input type="author" name="system_author" value="{{ $settings['system_author'] }}" class="form-control" id="system_author">
                        </div>
                    </div>


                    <div class="col-sm-6 col-md-6 col-lg-6 col-xl-6 col-xxl-4">
                        <div class="mb-3">
                            <label class="form-label required" for="system_title">{{ get_phrase('System title') }}</label>
                            <input type="text" name="system_title" value="{{ $settings['system_title'] }}" class="form-control" id="system_title" required>
                        </div>
                    </div>


                    <div class="col-sm-6 col-md-6 col-lg-6 col-xl-6 col-xxl-4">
                        <div class="mb-3">
                            <label class="form-label required" for="system_email">{{ get_phrase('System email') }}</label>
                            <input type="email" name="system_email" value="{{ $settings['system_email'] }}" class="form-control" id="system_email" required>
                        </div>
                    </div>


                    <div class="col-sm-6 col-md-6 col-lg-6 col-xl-6 col-xxl-4">
                        <div class="mb-3">
                            <label class="form-label" for="system_phone">{{ get_phrase('System phone') }}</label>
                            <input type="phone" name="system_phone" value="{{ $settings['system_phone'] }}" class="form-control" id="system_phone">
                        </div>
                    </div>


                    <div class="col-sm-6 col-md-6 col-lg-6 col-xl-6 col-xxl-4">
                        <div class="mb-3">
                            <label class="form-label" for="address">{{ get_phrase('Address') }}</label>
                            <input type="text" name="address" value="{{ $settings['address'] }}" class="form-control" id="address">
                        </div>
                    </div>


                    <div class="col-sm-6 col-md-6 col-lg-6 col-xl-6 col-xxl-4">
                        <div class="mb-3">
                            <label class="form-label" for="slogan">{{ get_phrase('Slogan') }}</label>
                            <input type="text" name="slogan" value="{{ $settings['slogan'] }}" class="form-control" id="slogan">
                        </div>
                    </div>


                    <div class="col-sm-6 col-md-6 col-lg-6 col-xl-6 col-xxl-4">
                        <div class="mb-3">
                            <label for="timezone" class="form-label required">{{ get_phrase('Timezone') }}</label>
                            <select class="chosen-select" name="timezone" id="timezone">
                                <option value="">{{ get_phrase('Select a timezone') }}</option>

                                @foreach ($timezones as $timezone)
                                    <option value="{{ $timezone->id }}" @selected($settings['timezone'] == $timezone->id)>{{ $timezone->title }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>


                    <div class="col-sm-6 col-md-6 col-lg-6 col-xl-6 col-xxl-4">
                        <div class="mb-3">
                            <label for="currency" class="form-label required">{{ get_phrase('Currency') }}</label>

                            <div class="row">
                                <div class="col-md-7">
                                    <select class="chosen-select" name="currency" id="currency">
                                        <option value="">{{ get_phrase('Select a currency') }}</option>

                                        @foreach ($currencies as $currency)
                                            <option value="{{ $currency->id }}" @selected($settings['currency'] == $currency->id)>{{ $currency->code }} -- {{ $currency->symbol }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-5 ps-md-0">
                                    <select class="chosen-select" name="currency_position" id="currency_position">
                                        <option value="">{{ get_phrase('Currency position') }}</option>
                                        <option value="left"@selected($settings['currency_position'] == 'left')>{{ get_phrase('Left') }}</option>
                                        <option value="left_with_space"@selected($settings['currency_position'] == 'left_with_space')>{{ get_phrase('Left with space') }}</option>
                                        <option value="right"@selected($settings['currency_position'] == 'right')>{{ get_phrase('Right') }}</option>
                                        <option value="right_with_space"@selected($settings['currency_position'] == 'right_with_space')>{{ get_phrase('Right with space') }}</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-sm-6 col-md-6 col-lg-6 col-xl-6 col-xxl-4">
                        <div class="mb-3">
                            <label class="form-label" for="language_direction">{{ get_phrase('Language direction') }}</label>

                            <select class="chosen-select" name="language_direction" id="language_direction">
                                <option value="">{{ get_phrase('Select a position') }}</option>
                                <option value="ltr" @selected($settings['language_direction'] == 'ltr')>{{ get_phrase('Left to right (LTR)') }}</option>
                                <option value="rtl" @selected($settings['language_direction'] == 'rtl')>{{ get_phrase('Right to left (RTL)') }}</option>
                            </select>
                        </div>
                    </div>


                    <div class="col-sm-6 col-md-6 col-lg-6 col-xl-6 col-xxl-4">
                        <div class="mb-3">
                            <label class="form-label" for="tax">{{ get_phrase('Tax') }}</label>
                            <input type="text" name="tax" value="{{ $settings['tax'] }}" class="form-control" id="tax">
                        </div>
                    </div>


                    <div class="col-sm-6 col-md-6 col-lg-6 col-xl-6 col-xxl-4">
                        <div class="mb-3">
                            <label class="form-label" for="commission">{{ get_phrase('Commission') }}</label>
                            <input type="text" name="commission" value="{{ $settings['commission'] }}" class="form-control" id="commission">
                        </div>
                    </div>


                    <div class="col-sm-6 col-md-6 col-lg-6 col-xl-6 col-xxl-4">
                        <div class="mb-3">
                            <label class="form-label" for="theme">{{ get_phrase('Theme') }}</label>
                            <input type="link" name="theme" value="{{ $settings['theme'] }}" class="form-control" id="theme">
                        </div>
                    </div>


                    <div class="col-sm-6 col-md-6 col-lg-6 col-xl-6 col-xxl-4">
                        <div class="mb-3">
                            <label class="form-label" for="device_limitation">{{ get_phrase('Device limitation') }}</label>
                            <input type="text" name="device_limitation" value="{{ $settings['device_limitation'] }}" class="form-control" id="device_limitation">
                        </div>
                    </div>


                    <div class="col-sm-6 col-md-6 col-lg-6 col-xl-6 col-xxl-4">
                        <div class="mb-3">
                            <label class="form-label" for="footer_text">{{ get_phrase('Footer text') }}</label>
                            <input type="text" name="footer_text" value="{{ $settings['footer_text'] }}" class="form-control" id="footer_text">
                        </div>
                    </div>


                    <div class="col-sm-6 col-md-6 col-lg-6 col-xl-6 col-xxl-4">
                        <div class="mb-3">
                            <label class="form-label" for="footer_link">{{ get_phrase('Footer link') }}</label>
                            <input type="link" name="footer_link" value="{{ $settings['footer_link'] }}" class="form-control" id="footer_link">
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
