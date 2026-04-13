@include('admin.layouts.sidebar')
<main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
@include('admin.layouts.nav')

<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header pb-0">
                    <h6 class="mb-0">Mahsulotni tahrirlash</h6>
                </div>
                <div class="card-body">

                    <!-- Validation xatolarini ko'rsatish -->
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.product.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        {{-- NAME --}}
                        <div class="mb-3">
                            <label class="form-label">Nomi <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control"
                                   value="{{ old('name', $product->name) }}" required>
                        </div>

                        {{-- PRICE --}}
                        <div class="mb-3">
                            <label class="form-label">Narxi</label>
                            <input type="number" name="price" class="form-control" min="0"
                                   value="{{ old('price', $product->price) }}">
                            <small class="text-muted">Agar "Buyurtma asosida" tanlansa, narx bo‘sh bo‘lishi mumkin</small>
                        </div>

                        {{-- IMAGE --}}
                        <div class="mb-3">
                            <label class="form-label">Joriy rasm</label><br>
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" width="120" class="mb-2 rounded">
                            @endif
                            <input type="file" name="image" class="form-control">
                        </div>

                        {{-- SHORT TEXT --}}
                        <div class="mb-3">
                            <label class="form-label">Qisqa matn</label>
                            <input type="text" name="short_text" class="form-control"
                                   value="{{ old('short_text', $product->short_text ?? '') }}">
                        </div>

                        {{-- DISCOUNT --}}
                        <div class="mb-3">
                            <label class="form-label">Chegirma (%)</label>
                            <input type="number" name="discount_percent" class="form-control"
                                   min="0" max="100"
                                   value="{{ old('discount_percent', $product->discount_percent ?? '') }}">
                        </div>

                        {{-- STATUS --}}
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="in_stock" class="form-control">
                                <option value="1" {{ old('in_stock', $product->in_stock) == 1 ? 'selected' : '' }}>Mavjud</option>
                                <option value="0" {{ old('in_stock', $product->in_stock) == 0 ? 'selected' : '' }}>Buyurtma asosida</option>
                            </select>
                        </div>

                        {{-- CATEGORY --}}
                        <div class="mb-3">
                            <label class="form-label">Kategoriya <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-control" required>
                                <option value="">Tanlang</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}"
                                        {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit" class="btn btn-warning">Yangilash</button>
                        <a href="{{ route('admin.product.index') }}" class="btn btn-secondary">Orqaga</a>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
</main>
