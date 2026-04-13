@include('admin.layouts.sidebar')
<main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
@include('admin.layouts.nav')

<div class="container-fluid py-4">

    <div class="row">
        <div class="col-12 col-lg-6 mx-auto">

            <div class="card">
                <div class="card-header pb-0">
                    <h6>Carouselni tahrirlash</h6>
                </div>

                <div class="card-body">

                    <form action="{{ route('admin.carousel.update', $carousel->id) }}" 
                          method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Hozirgi rasm</label><br>
                            <img src="/{{ $carousel->image }}" width="200" class="border-radius-lg">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Yangi rasm (ixtiyoriy)</label>
                            <input type="file" name="image" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Sarlavha</label>
                            <input type="text" name="title" class="form-control" 
                                   value="{{ $carousel->title }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Izoh</label>
                            <textarea name="description" class="form-control" rows="3">
                                {{ $carousel->description }}
                            </textarea>
                        </div>

                        <button class="btn btn-success">Yangilash</button>
                    </form>

                </div>
            </div>

        </div>
    </div>

</div>
</main>
