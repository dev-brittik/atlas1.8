@foreach ($packages as $package)
    <div class="col-md-6 col-lg-4 pb-15">
        <div class="pricing card">
            <div class="card-body pb-7">
                <div class="d-flex justify-content-between prices text-dark">
                    <h4 class="card-title mb-0">{{ $package->title }}</h4>
                    <div class="price price-show d-flex flex-column align-items-end">
                        @if ($package->discount)
                            {{ currency($package->price - $package->discount) }}
                            <del>{{ currency($package->price) }}</del>
                        @else
                            {{ currency($package->price) }}
                        @endif
                    </div>
                </div>

                <p>{{ $package->sub_title }}</p>

                <ul class="icon-list bullet-bg bullet-soft-primary mt-5 mb-8">
                    @foreach ($package->services as $service)
                        <li><i class="uil uil-check"></i>{{ $service->title }}</li>
                    @endforeach
                </ul>

                <form action="{{ route('purchase.package') }}" method="post">@csrf
                    <input type="hidden" name="id[]" value="{{ $package->id }}">
                    <button type="submit" class="btn btn-primary rounded-pill">{{ get_phrase('Buy Now') }}</button>
                </form>

            </div>
        </div>
    </div>
@endforeach
