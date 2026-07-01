@if ($services->isNotEmpty())
    <form action="{{ route('packages.include.services', $package->id) }}" method="post">@csrf
        <div class="row">
            @php
                $included_services = $package->services ? $package->services->pluck('id')->toArray() : [];
            @endphp

            @foreach ($services as $service)
                <div class="col-md-4">
                    <div class="form-check">
                        <input class="form-check-input" name="services[]" @checked(in_array($service->id, $included_services)) value="{{ $service->id }}" type="checkbox" id="service-{{ $loop->iteration }}" />
                        <label class="form-check-label" for="service-{{ $loop->iteration }}">{{ $service->title }}</label>
                    </div>
                </div>
            @endforeach

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn ol-btn-outline-secondary">
                    <span>{{ get_phrase('Save') }}</span>
                </button>
            </div>
        </div>
    </form>
@else
    @include('core.no_data')
@endif
