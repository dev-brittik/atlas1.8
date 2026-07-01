@props(['reference', 'info'])

<div class="align-items-center @if (!isset($info)) d-flex justify-content-between col-md-12 p-3 @else d-md-flex col-md-4 mb-3 mb-md-0 @endif">
    <div class="admin-tInfo-pagi">
        <p class="admin-tInfo">
            {{ get_phrase('Showing') . ' ' . count($reference) . ' ' . get_phrase('of') . ' ' . $reference->total() . ' ' . get_phrase('data') }}
        </p>
    </div>

    @if (!isset($info))
        {{ $reference->links() }}
    @endif
</div>
