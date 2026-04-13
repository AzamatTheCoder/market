@include('admin.layouts.sidebar')
<main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
@include('admin.layouts.nav')

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">

                <div class="card-header pb-0">
                    <h6>Buyurtmalar ro'yxati</h6>
                </div>

                <div class="card-body px-0 pt-0 pb-2">
                    <div class="table-responsive p-0">

                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Ism</th>
                                    <th>Familiya</th>
                                    <th>Telefon</th>
                                    <th>Mahsulotlar</th>
                                    <th>Jami narx</th>
                                    <th></th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($orders as $order)
                                <tr>
                                    <td>{{ $order->id }}</td>
                                    <td>{{ $order->name }}</td>
                                    <td>{{ $order->surname }}</td>
                                    <td>{{ $order->phone }}</td>
                                    <td>
                                        @php 
                                            $products = json_decode($order->products, true); 
                                        @endphp
                                        @if($products)
                                            <ul class="mb-0">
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
                                                    <li style="display:flex; align-items:center; gap:5px; margin-bottom:3px;">
                                                        @if($imgSrc)
                                                            <img src="{{ $imgSrc }}" alt="{{ $product['name'] }}" width="30" style="border-radius:3px;">
                                                        @endif
                                                        <span>{{ $product['name'] }}</span>
                                                        <span>x {{ $quantity }}</span>
                                                        <span>({{ number_format($price * $quantity) }} so'm)</span>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </td>
                                    <td>{{ number_format($order->total_price) }} so'm</td>
                                    <td class="text-end">
                                    {{-- View / Tafsilotlar --}}
                                      <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-info btn-sm">Ko‘rish</a>

                                           {{-- DELETE --}}
                                         <form action="{{ route('admin.orders.delete', $order->id) }}" method="POST" style="display:inline-block;">
                                          @csrf
                                           @method('DELETE')
                                            <button class="text-danger border-0 bg-transparent" onclick="return confirm('Haqiqatan ham o‘chirmoqchimisiz?')">🗑️</button>
                                               </form>
                                              </td>

                                </tr>
                                @endforeach
                            </tbody>

                        </table>

                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
</main>
