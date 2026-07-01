@extends('layouts::backend')
@push('title', get_phrase('All Blogs'))

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="section-container">
                <h4 class="section-title">{{ get_phrase('Manage Blogs') }}</h4>

                <a class="btn ol-btn-outline-secondary" href="{{ route('manage.blogs.create') }}">
                    <span class="fi-rr-plus"></span>
                    <span>{{ get_phrase('Add Blog') }}</span>
                </a>
            </div>
        </div>
    </div>


    <div class="ol-card">
        <div class="ol-card-body mb-5">

            <x-table-action :reference="$blogs" :search="route('manage.blogs')" :table="'blogs'" />

            <div class="row">
                <div class="col-md-12">
                    @if ($blogs->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table" id="blogs">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">{{ get_phrase('Title') }}</th>
                                        <th scope="col" class="text-center">{{ get_phrase('Category') }}</th>
                                        <th scope="col" class="text-center">{{ get_phrase('Tags') }}</th>
                                        <th scope="col" class="text-center">{{ get_phrase('Read Time') }}</th>
                                        <th scope="col" class="text-center">{{ get_phrase('Publish') }}</th>
                                        <th scope="col" class="text-center print-d-none">{{ get_phrase('Options') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($blogs as $blog)
                                        <tr>
                                            <th scope="row">
                                                <p class="row-number">{{ $loop->iteration }}</p>
                                            </th>

                                            <td>
                                                <a href="{{ route('manage.blogs.edit', $blog->slug) }}">
                                                    <div class="dAdmin_profile d-flex align-items-center min-w-200px">
                                                        <div class="dAdmin_profile_img">
                                                            <img class="img-fluid rounded-circle image-45" width="40" height="40" src="{{ get_image($blog->icon) }}" />
                                                        </div>
                                                        <div class="ms-1 mt-1">
                                                            <h4 class="title fs-14px">{{ $blog->title }}</h4>
                                                            <p class="sub-title2 text-12px">{{ get_phrase('By') }} {{ $blog->author->name }}</p>
                                                        </div>
                                                    </div>
                                                </a>
                                            </td>


                                            <td>
                                                <div class="dAdmin_info_name min-w-150px">
                                                    <p class="text-center">{{ $blog->category?->title ?? 'N/A' }}</p>
                                                </div>
                                            </td>


                                            <td class="text-center">
                                                <p>{{ implode(',', $blog->tags) }}</p>
                                            </td>

                                            <td class="text-center">
                                                <p>{{ $blog->read_time }} {{ get_phrase('min') }}</p>
                                            </td>

                                            <td class="mw-100">
                                                <div class="form-check form-switch d-flex justify-content-center">
                                                    <input class="form-check-input" type="checkbox" id="{{ $blog->id }}" @checked($blog->status) />
                                                </div>
                                            </td>

                                            <td class="print-d-none">
                                                <div class="dropdown d-flex justify-content-center ol-icon-dropdown ol-icon-dropdown-transparent">
                                                    <button class="btn ol-btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <span class="fi-rr-menu-dots-vertical"></span>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li><a class="dropdown-item" href="{{ route('manage.blogs.edit', $blog->slug) }}">{{ get_phrase('Edit') }}</a></li>

                                                        <li>
                                                            <button type="button" class="dropdown-item" data-modal="alert" data-url="{{ route('manage.blogs.delete', $blog->id) }}">
                                                                {{ get_phrase('Delete') }}
                                                            </button>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </td>

                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>


                        <x-pagination :reference="$blogs" />
                    @else
                        @include('core.no_data')
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        $(document).ready(function() {
            $(".form-check-input").on("change", function() {
                let blogId = $(this).attr("id");
                ajaxReq("{{ route('manage.blogs.toggle') }}" + `/${blogId}`);
            });
        });
    </script>
@endpush
