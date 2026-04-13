@include('admin.layouts.sidebar')
<main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
@include('admin.layouts.nav')

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-4">

            <div class="card mb-4">
                <div class="card-header pb-0 d-flex justify-content-between">
                    <h6>Kategoriyani Tahrirlash</h6>
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary btn-sm">Orqaga</a>
                </div>

                <div class="card-body px-4 pt-4 pb-4">
                    <form action="{{ route('admin.categories.update', $categore->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Kategoriya nomi</label>
                            <input type="text" name="name" class="form-control border px-3"
                                   value="{{ $categore->name }}" required>
                        </div>

                        <button type="submit" class="btn btn-primary mt-3 px-4">Yangilash</button>
                    </form>
                </div>

            </div>

        </div>
    </div>
</div>

</main>



