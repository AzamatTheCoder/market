@include('admin.layouts.sidebar')
<main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
@include('admin.layouts.nav')

<div class="container-fluid py-4">

    {{-- Success message --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Error message --}}
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="row">
        <div class="col-12">
            <div class="card mb-4">

                <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                    <h6>Mahsulotlar ro'yxati</h6>
                    <a href="{{ route('admin.product.create') }}" class="btn btn-primary px-3 py-1">
                        + Mahsulot qo'shish
                    </a>
                </div>

                <div class="card-body px-0 pt-0 pb-2">
                    <div class="table-responsive p-0">

                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th>Rasm</th>
                                    <th>Nomi</th>
                                    <th>Narxi</th>
                                    <th>Chegirma</th>
                                    <th>Status</th>
                                    <th class="text-end">Amallar</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($products as $product)
                                <tr>
                                    {{-- RASM --}}
                                    <td>
                                        @if($product->image && file_exists(storage_path('app/public/' . $product->image)))
                                            <img src="{{ asset('storage/' . $product->image) }}" class="avatar avatar-sm me-3" alt="{{ $product->name }}">
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>

                                    {{-- NOMI --}}
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span class="text-sm font-weight-bold">{{ $product->name }}</span>
                                            @if($product->short_text)
                                                <small class="text-secondary">{{ $product->short_text }}</small>
                                            @endif
                                        </div>
                                    </td>

                                    {{-- NARXI --}}
                                    <td>
                                        @if($product->price)
                                            <span class="text-secondary text-xs font-weight-bold">
                                                @if($product->discount_percent)
                                                    <span class="text-decoration-line-through text-muted">
                                                        {{ number_format($product->price,0,'',' ') }} so‘m
                                                    </span>
                                                    <br>
                                                    {{ number_format($product->price - ($product->price * $product->discount_percent / 100),0,'',' ') }} so‘m
                                                @else
                                                    {{ number_format($product->price,0,'',' ') }} so‘m
                                                @endif
                                            </span>
                                        @else
                                            <span class="badge bg-warning">Buyurtma asosida</span>
                                        @endif
                                    </td>

                                    {{-- CHEGIRMA --}}
                                    <td class="text-center">
                                        @if($product->discount_percent)
                                            <span class="badge bg-danger">{{ $product->discount_percent }}%</span>
                                        @else
                                            —
                                        @endif
                                    </td>

                                    {{-- STATUS --}}
                                    <td class="text-center">
                                        @if($product->in_stock)
                                            <span class="badge bg-success">Mavjud</span>
                                        @else
                                            <span class="badge bg-secondary">Buyurtma asosida</span>
                                        @endif
                                    </td>

                                    {{-- ACTIONS --}}
                                    <td class="text-end">
                                        {{-- EDIT --}}
                                        <a href="{{ route('admin.product.edit', $product->id) }}"
                                           class="text-secondary font-weight-bold text-xs me-3" title="Tahrirlash">
                                           ✏️
                                        </a>

                                        {{-- DELETE --}}
                                        <form action="{{ route('admin.product.delete', $product->id) }}"
                                              method="POST" style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button class="text-danger border-0 bg-transparent" title="O‘chirish"
                                                    onclick="return confirm('Haqiqatan ham o‘chirmoqchimisiz?')">
                                                🗑️
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">Mahsulot topilmadi</td>
                                </tr>
                                @endforelse
                            </tbody>

                        </table>

                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
</main>
