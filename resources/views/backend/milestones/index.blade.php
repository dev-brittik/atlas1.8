<div class="table-responsive course_list mt-3 project-side-gadget" id="course_list">
    <table class="table eTable eTable-2 print-table">
        <thead>
            <tr>
                <th scope="col" class="w-50px">#</th>
                <th scope="col">{{ get_phrase('Title') }}</th>
                <th scope="col" class="text-center">{{ get_phrase('Amount') }}</th>
                <th scope="col" class="text-center">{{ get_phrase('Status') }}</th>
                <th scope="col" class="text-center print-d-none w-100px">{{ get_phrase('Options') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($milestones as $milestone)
                <tr>
                    <th scope="row">
                        <p class="row-number">{{ $loop->iteration }}</p>
                    </th>

                    <td>
                        <p>{{ $milestone->title }}</p>
                    </td>

                    <td>
                        <p class="text-center">{{ currency($milestone->amount) }}</p>
                    </td>

                    <td>
                        <p class="text-center">
                            <span class="badge {{ $milestone->isPaid() ? 'bg-success' : 'bg-danger' }}">{{ get_phrase($milestone->isPaid() ? 'Paid' : 'Due') }}</span>
                        </p>
                    </td>

                    <td class="print-d-none">
                        <div class="dropdown ol-icon-dropdown ol-icon-dropdown-transparent d-flex justify-content-center">
                            <button class="btn ol-btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="fi-rr-menu-dots-vertical"></span>
                            </button>
                            <ul class="dropdown-menu">
                                @if (is_customer() && has_permission(['milestone.payment']) && !$milestone->isPaid())
                                    <li>
                                        <form action="{{ route('milestone.payment') }}" method="post">@csrf
                                            <input type="hidden" name="id[]" value="{{ $milestone->id }}">
                                            <button type="submit" class="dropdown-item">{{ get_phrase('Pay') }}</button>
                                        </form>
                                    </li>
                                @endif

                                @if (has_permission(['milestone.payment']) && $milestone->isPaid())
                                    <li>
                                        <a class="dropdown-item" href="{{ route('milestones.invoice', $milestone->id) }}">
                                            {{ get_phrase('Invoice') }}
                                        </a>
                                    </li>
                                @endif

                                @if (has_permission(['milestones.edit']))
                                    <li>
                                        <button type="button" class="dropdown-item" data-modal="modal" data-url="{{ route('milestones.edit', $milestone->id) }}" data-title="{{ get_phrase('Edit Milestone') }}">
                                            {{ get_phrase('Edit') }}
                                        </button>
                                    </li>
                                @endif

                                @if (has_permission(['milestones.delete']))
                                    <li>
                                        <button type="button" class="dropdown-item" data-modal="alert" data-url="{{ route('milestones.delete', $milestone->id) }}">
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
