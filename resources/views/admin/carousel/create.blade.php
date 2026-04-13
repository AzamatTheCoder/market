@include('admin.layouts.sidebar')
<main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
@include('admin.layouts.nav')

<div class="container-fluid py-4">

    <div class="row">
        <div class="col-12 col-lg-6 mx-auto">

            <div class="card">
                <div class="card-header pb-0">
                    <h6>Yangi Carousel qo‘shish</h6>
                </div>

                <div class="card-body">

                    <form action="{{ route('admin.carousel.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Rasm *</label>
                            <input type="file" name="image" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Sarlavha</label>
                            <input type="text" name="title" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Izoh</label>
                            <textarea name="description" class="form-control" rows="3"></textarea>
                        </div>

                        <button class="btn btn-primary">Saqlash</button>
                    </form>

                </div>
            </div>

        </div>
    </div>

</div>
</main>
