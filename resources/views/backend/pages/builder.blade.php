@extends('layouts::backend')
@push('title', get_phrase('Page Builder'))

@section('content')
    <div class="row py-3">
        <div class="col-md-6">
            <h4 class="section-title d-flex align-items-center gap-3">
                <a class="btn ol-btn-outline-secondary" href="{{ route('pages') }}">
                    <i class="fi fi-rr-arrow-left"></i>
                    {{ get_phrase('Back') }}
                </a>
                {{ get_phrase('Page Builder') }} - {{ $page->title }}
            </h4>
        </div>

        <div class="col-md-6 d-flex gap-3 justify-content-end">

            <a class="btn ol-btn-outline-secondary" href="{{ config('app.url') }}/{{ $page->route }}" target="_blank">
                <i class="fi fi-rr-eye"></i>
                {{ get_phrase('Preview') }}
            </a>

            <button class="btn ol-btn-outline-secondary" type="button" data-bs-toggle="offcanvas" data-bs-target="#rightSidebar" aria-controls="rightSidebar">
                <i class="fi fi-rr-left-from-bracket"></i>
                {{ get_phrase('Html Blocks') }}
            </button>

            <div class="d-flex justify-content-end">
                <button type="button" id="save-content" class="btn ol-btn-outline-secondary">
                    <i class="fi fi-rr-disk"></i>
                    <span>{{ get_phrase('Save') }}</span>
                </button>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="ol-card p-3">
                <div class="ol-card-body">
                    <form action="{{ route('pages.builder.store', $page->slug) }}" method="post" id="builder-form">@csrf
                        <div class="mb-3">
                            <textarea name="description" class="form-control tinymce-textarea" data-height="740">{{ $page->description }}</textarea>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="offcanvas offcanvas-end p-0" tabindex="-1" id="rightSidebar" aria-labelledby="rightSidebarLabel">
            <div class="offcanvas-header pb-0">
                <h5 class="offcanvas-title fs-6" id="rightSidebarLabel">{{ get_phrase('Html Blocks') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close">
                    <i class="fi fi-br-cross-small"></i>
                </button>
            </div>
            <hr>
            <div class="offcanvas-body pt-0">
                @foreach ($blocks as $block)
                    <button type="button" class="border html-block position-relative mb-2" id="{{ $block->id }}">
                        <img class="img-fit" src="{{ get_image($block->thumbnail) }}" alt="html-block-{{ $block->title }}">
                        <span>{{ $block->title }}</span>
                    </button>
                @endforeach
            </div>
        </div>

    </div>
@endsection


@push('js')
    <script>
        $(document).ready(function() {

            // fetch the html block code
            $('button.html-block').on('click', function() {
                const htmlBlock = $(this);
                const loaderHtml = $('.placeholder-content').html();

                const loader = $(loaderHtml);
                loader.addClass('position-center').find('p').remove();
                $(this).append(loader);

                $.ajax({
                    type: "GET",
                    url: "{{ route('fetch.html.blocks') }}",
                    data: {
                        block_id: $(this).attr('id')
                    },
                    success: function(response) {
                        if (response.success) {
                            let section = $("<div class='block-content'></div>").html(response.data);
                            tinymce.activeEditor.setContent(tinymce.activeEditor.getContent() + response.data);
                            success('Block has been included.');
                        } else {
                            error('Unable to fetch data.');
                        }
                        htmlBlock.find('#loading-placeholder').remove();
                    },
                    error: function() {
                        error('An error occurred while fetching the data.');
                        htmlBlock.find('#loading-placeholder').remove();
                    }
                });
            });

            $('#save-content').on('click', function(){
                $('#builder-form').submit();
            });
        });
    </script>
@endpush
