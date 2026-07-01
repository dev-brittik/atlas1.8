@extends('layouts::backend')
@push('title', get_phrase('Web Pages'))

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="section-container">
                <h4 class="section-title">{{ get_phrase('Web Pages') }}</h4>

                <button type="button" class="btn ol-btn-outline-secondary" data-modal="modal" data-url="{{ route('pages.create') }}" data-title="{{ get_phrase('Add Page') }}">
                    <span class="fi-rr-plus"></span>
                    <span>{{ get_phrase('Add Page') }}</span>
                </button>
            </div>
        </div>
    </div>


    <div class="ol-card">
        <div class="ol-card-body mb-5">

            <x-table-action :reference="$pages" :search="route('pages')" :table="'pages'" :filter="'backend::pages.filter'" />

            <div class="row">
                <div class="col-md-12">
                    @if ($pages->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table" id="pages">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">{{ get_phrase('Title') }}</th>
                                        <th scope="col">{{ get_phrase('Route') }}</th>
                                        <th scope="col" class="text-center">{{ get_phrase('Page Type') }}</th>
                                        <th scope="col" class="text-center">{{ get_phrase('Page Content') }}</th>
                                        <th scope="col" class="print-d-none">{{ get_phrase('Options') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($pages as $page)
                                        <tr>
                                            <th scope="row">
                                                <p class="row-number">{{ $loop->iteration }}</p>
                                            </th>

                                            <td>
                                                <a href="{{ route('pages.builder', $page->slug) }}">{{ $page->title }}</a>
                                            </td>

                                            <td>
                                                <a href="{{ config('app.url') }}/{{ $page->route }}" class="text-primary" target="_blank"><u>{{ $page->route }}</u></a>
                                            </td>

                                            <td>
                                                <p class="text-center">
                                                    <span class="badge bg-primary">{{ $page->reference_type() }}</span>
                                                </p>
                                            </td>

                                            <td>
                                                <p class="text-center">
                                                    @if ($page->is_html_block)
                                                        <span class="badge bg-warning">{{ get_phrase('HTML Block') }}</span>
                                                    @else
                                                        <span class="badge bg-secondary">{{ get_phrase('General') }}</span>
                                                    @endif
                                                </p>
                                            </td>

                                            <td class="print-d-none">
                                                <div class="dropdown ol-icon-dropdown ol-icon-dropdown-transparent">
                                                    <button class="btn ol-btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <span class="fi-rr-menu-dots-vertical"></span>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li>
                                                            <button type="button" class="dropdown-item" data-modal="modal" data-url="{{ route('pages.edit', $page->id) }}" data-title="{{ get_phrase('Edit Page') }}">
                                                                {{ get_phrase('Edit') }}
                                                            </button>
                                                        </li>

                                                        <li>
                                                            <button type="button" class="dropdown-item" data-modal="alert" data-url="{{ route('pages.delete', $page->id) }}">
                                                                {{ get_phrase('Delete') }}
                                                            </button>
                                                        </li>

                                                        <li>
                                                            <a class="dropdown-item" href="{{ route('pages.seo', $page->slug) }}">
                                                                {{ get_phrase('Manage Seo') }}
                                                            </a>
                                                        </li>

                                                        @if ($page->is_html_block)
                                                            <li>
                                                                <a class="dropdown-item" href="{{ route('pages.builder', $page->slug) }}">
                                                                    {{ get_phrase('Page Builder') }}
                                                                </a>
                                                            </li>
                                                        @endif
                                                    </ul>
                                                </div>
                                            </td>

                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>


                        <x-pagination :reference="$pages" />
                    @else
                        @include('core.no_data')
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
