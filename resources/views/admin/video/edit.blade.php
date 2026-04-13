@include ('admin.layouts.sidebar')
<div class="container">
    <div class="card p-4 shadow-lg border-radius-xl">
        <h5 class="mb-4 font-weight-bolder">Video tahrirlash</h5>

        <form action="{{ route('admin.video.update', $video->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Video nomi</label>
                <input type="text" name="title" class="form-control" value="{{ $video->title }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">YouTube embed url</label>
                <input type="text" name="youtube_url" class="form-control" value="{{ $video->youtube_url }}" required>
            </div>

            <button type="submit" class="btn btn-success">Yangilash</button>
        </form>
    </div>
</div>

