@include('admin.layouts.sidebar')
<main class="main-content position-relative max-height-vh-80 h-100 border-radius-lg ">
@include('admin.layouts.nav')
<div class="container">
    <div class="card p-4 shadow-lg border-radius-xl">
        <h5 class="mb-4 font-weight-bolder">Yangi Video qo‘shish</h5>

        <form action="{{ route('admin.video.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Video nomi</label>
                <input type="text" name="title" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">YouTube embed url</label>
                <input type="text" name="youtube_url" class="form-control" placeholder="https://www.youtube.com/embed/xxxxxx" required>
            </div>

            <button type="submit" class="btn btn-primary">Saqlash</button>
        </form>
    </div>
</div>
</main>
