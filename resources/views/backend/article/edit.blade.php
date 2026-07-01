<form action="{{ route('articles.update', $article->id) }}" method="post" enctype="multipart/form-data">@csrf

    <input type="hidden" name="product_id" value="{{ request()->query('product') }}" />

    <div class="mb-3">
        <label for="title" class="form-label required">{{ get_phrase('Title') }}</label>
        <input type="text" class="form-control" name="title" value="{{ $article->title }}" id="title" required />
    </div>


    <div class="mb-3">
        <label for="topic" class="form-label">{{ get_phrase('Select topic') }}</label>
        <select class="chosen-select" name="topic_id" id="topic">
            <option value="">{{ get_phrase('Select a topic') }}</option>

            @foreach ($topics as $topic)
                <option value="{{ $topic->id }}" @selected($article->topic_id == $topic->id)>{{ $topic->title }}</option>
            @endforeach
        </select>
    </div>


    <div class="mb-3">
        <label class="form-label">{{ get_phrase('Visibility') }}</label>
        <div class="d-flex align-items-center gap-3">
            <div class="form-check">
                <input class="form-check-input" type="radio" name="status" value="1" id="public" @checked($article->status) />
                <label class="form-check-label" for="public">{{ get_phrase('Public') }}</label>
            </div>

            <div class="form-check">
                <input class="form-check-input" type="radio" name="status" value="0" id="private" @checked(!$article->status) />
                <label class="form-check-label" for="private">{{ get_phrase('Private') }}</label>
            </div>
        </div>
    </div>


    <div class="d-flex justify-content-end">
        <button type="submit" class="btn ol-btn-outline-secondary">
            <span>{{ get_phrase('Update') }}</span>
        </button>
    </div>
</form>

@include('core.scripts')
@include('core.init-js')
