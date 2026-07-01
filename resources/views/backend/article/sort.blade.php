<div class="sortable-contents">
    <div class="d-flex flex-wrap justify-content-center gap-2 mb-3 sortable" data-axis="xy">
        @foreach ($articles as $article)
            <span class="ol-btn-light cursor-pointer" id="{{ $article->id }}">{{ $article->title }}</span>
        @endforeach
    </div>
    
    <button class="btn ol-btn-primary float-end" id="save-data">{{ get_phrase('Save') }}</button>
</div>

@include('core.scripts')
@include('core.init-js')

<script>
    $('#save-data').on('click', function(){
        
        let sortedIds = [];
        
        $(this).closest('.sortable-contents').find('.sortable span').each(function () {
            sortedIds.push($(this).attr('id'));
        });
        
        let url = "{{ route('articles.sort.update') }}";
        let data = {
            ids:sortedIds
        };
        
        ajaxReq(url, 'post', data);
    });
</script>
