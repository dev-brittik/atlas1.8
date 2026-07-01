<div class="table-responsive mt-3 project-side-gadget">
    <table class="table eTable eTable-2 print-table">
        <thead>
            <tr>
                <th scope="col" class="w-50px">#</th>
                <th scope="col">{{ get_phrase('Name') }}</th>
                <th scope="col" class="text-center print-d-none w-100px">{{ get_phrase('Options') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($files as $key => $file)
                <tr>
                    <th scope="row">
                        <p class="row-number">{{ $loop->iteration }}</p>
                    </th>

                    <td>
                        <p>{{ $key }}</p>
                    </td>

                    <td class="print-d-none">
                        <div class="dropdown ol-icon-dropdown ol-icon-dropdown-transparent d-flex justify-content-center">
                            <button class="btn ol-btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="fi-rr-menu-dots-vertical"></span>
                            </button>
                            <ul class="dropdown-menu">
                                @if (has_permission(['projects.resources.download']))
                                    <li>
                                        <a class="dropdown-item" href="{{ route('projects.resources.download', [$project->id, $key]) }}">
                                            {{ get_phrase('Download') }}
                                        </a>
                                    </li>
                                @endif

                                @if (has_permission(['projects.resources.delete']))
                                    <li>
                                        <button type="button" class="dropdown-item" data-modal="alert" data-url="{{ route('projects.resources.delete', [$project->id, $key]) }}">
                                            {{ get_phrase('Delete') }}
                                        </button>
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
