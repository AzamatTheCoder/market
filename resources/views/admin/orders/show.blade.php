
@include('admin.layouts.sidebar')
<main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
@include('admin.layouts.nav')

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">

                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6>Buyurtma tafsilotlari (#{{ $order->id }})</h6>
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary btn-sm">← Orqaga</a>
                </div>

                <div class="card-body">
                    <h5>Foydalanuvchi ma'lumotlari</h5>
                    <p><strong>Ism:</strong> {{ $order->name }}</p>
                    <p><strong>Familiya:</strong> {{ $order->surname }}</p>
                    <p><strong>Telefon:</strong> {{ $order->phone }}</p>

                    <hr>

                    <h5>Mahsulotlar</h5>
                    @php $products = json_decode($order->products, true); @endphp
                    @if($products)
                        <ul class="list-group">
                            @foreach($products as $product)
                                @php
                                    $imgSrc = $product['image'] ?? '';
                                    if($imgSrc && !preg_match('/^http/', $imgSrc)) {
                                        $imgSrc = asset('storage/' . $imgSrc);
                                    }
                                    $quantity = $product['quantity'] ?? 1;
                                    $price = $product['discount'] 
                                        ? $product['price'] - ($product['price'] * $product['discount']/100)
                                        : $product['price'];
                                @endphp
                                <li class="list-group-item d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center gap-3">
                                        @if($imgSrc)
                                            <img src="{{ $imgSrc }}" alt="{{ $product['name'] }}" width="50" style="border-radius:4px;">
                                        @endif
                                        <span>{{ $product['name'] }} x {{ $quantity }}</span>
                                    </div>
                                    <span>{{ number_format($price * $quantity) }} so'm</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    <hr>

                    <h5>Jami narx: <strong>{{ number_format($order->total_price) }} so'm</strong></h5>

                    <div class="mt-3">
                        <form action="{{ route('admin.orders.delete', $order->id) }}" method="POST" onsubmit="return confirm('Haqiqatan ham o‘chirmoqchimisiz?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger">Buyurtmani o‘chirish</button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

</main>
