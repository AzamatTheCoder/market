
@include('layouts.navbar')
<br>
{{-- HEADER / CAROUSEL --}}
@include('layouts.header')
<br>

<section class="products-section container my-5">
    <h3>Qidiruv natijalari: "{{ $query }}"</h3>

    <div class="cards-container">
        @forelse($products as $product)
            <div class="card"
                 data-id="{{ $product->id }}"
                 data-name="{{ $product->name }}"
                 data-image="{{ asset('storage/' . $product->image) }}"
                 data-short="{{ e($product->short_text ?? '') }}"
                 data-price="{{ $product->final_price ?? $product->price }}"
                 data-discount="{{ $product->discount_percent ?? 0 }}"
                 data-instock="{{ $product->in_stock ? 1 : 0 }}">

                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                <h3>{{ $product->short_text ?? '—' }}</h3>
                <div class="brand">{{ $product->name }}</div>
                <div class="status">
                    <span style="color: {{ $product->in_stock ? 'green' : 'red' }}">
                        {{ $product->in_stock ? 'Mavjud' : 'Mavjud emas' }}
                    </span>
                </div>

                <div class="prices">
                    @if ($product->discount_percent > 0)
                        <del class="old-price">{{ number_format($product->price,0,'',' ') }} so‘m</del>
                    @endif
                    <span class="new-price">{{ number_format($product->final_price ?? $product->price,0,'',' ') }} so‘m</span>
                    @if ($product->discount_percent > 0)
                        <span class="discount-percent">-{{ $product->discount_percent }}%</span>
                    @endif
                </div>

                <button class="add-to-cart">🛒 Savatga qo‘shish</button>
            </div>
        @empty
            <p>Hech qanday mahsulot topilmadi.</p>
        @endforelse
    </div>
</section>

@include('layouts.footer')

