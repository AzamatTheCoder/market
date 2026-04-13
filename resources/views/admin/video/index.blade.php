@include('admin.layouts.sidebar')
<main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
@include('admin.layouts.nav')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <h5 class="font-weight-bolder">Videolar ro‘yxati</h5>
            <a href="{{ route('admin.video.create') }}" class="btn btn-primary px-4 py-2">+ Video qo‘shish</a>
        </div>
    </div>

    <div class="row">
        @foreach($videos as $video)
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card shadow-lg border-radius-xl">

                <div class="card-header p-0 mx-3 mt-3 border-radius-xl overflow-hidden">
                    <iframe width="100%" height="200"
                            src="{{ $video->youtube_url }}"
                            allowfullscreen class="border-radius-xl">
                    </iframe>
                </div>

                <div class="card-body text-center">
                    <h6 class="font-weight-bolder mb-2">{{ $video->title }}</h6>
                </div>

                <div class="card-footer d-flex justify-content-between px-3 pb-3">
                    <a href="{{ route('admin.video.edit', $video->id) }}" class="btn btn-warning btn-sm px-3">✏️ Tahrirlash</a>

                    <form action="{{ route('admin.video.delete', $video->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm px-3"
                                onclick="return confirm('Haqiqatan ham o‘chirmoqchimisiz?')">
                            🗑️ O‘chirish
                        </button>
                    </form>
                </div>

            </div>
        </div>
        @endforeach
    </div>
</div>
</main>
