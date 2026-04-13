@include('layouts.navbar')
   <br> 

{{-- HEADER / CAROUSEL --}}
@include('layouts.header')
{{-- PRODUCTS SECTION --}}
<main class="main-content">
    <section class="products-section container">
        <h2>Mahsulotlar</h2>
        <div class="cards-container">
            @foreach ($products as $product)
            <div class="card"
                 data-id="{{ $product->id }}"
                 data-name="{{ $product->name }}"
                 data-image="{{ asset('storage/' . $product->image) }}"
                 data-short="{{ e($product->short_text ?? '') }}"
                 data-price="{{ $product->final_price }}"
                 data-discount="{{ $product->discount_percent ?? 0 }}"
                 data-instock="{{ $product->in_stock ? 1 : 0 }}">

                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">

                {{-- SHORT TEXT --}}
                <h3>
                    @if(!$product->in_stock)
                        
                    @endif
                </h3>

                {{-- PRODUCT NAME --}}
                <div class="brand">{{ $product->name }}</div>

                {{-- STATUS --}}
                <div class="status">
                    <span style="color: {{ $product->in_stock ? 'green' : 'red' }}">
                        {{ $product->in_stock ? 'Mavjud' : 'Buyurtma asosida' }}
                    </span>
                </div>

                {{-- PRICES --}}
                <div class="prices">
                    @if ($product->in_stock && $product->discount_percent > 0)
                        <del class="old-price">{{ number_format($product->price,0,'',' ') }} so‘m</del>
                    @endif
                    @if($product->in_stock)
                        <span class="new-price">{{ number_format($product->final_price,0,'',' ') }} so‘m</span>
                    @endif

                    @if ($product->in_stock && $product->discount_percent > 0)
                        <span class="discount-percent">-{{ $product->discount_percent }}%</span>
                    @endif
                </div>

                {{-- ADD TO CART --}}
                <button class="add-to-cart">Savatga qoshish</button>
            </div>
            @endforeach
        </div>
    </section>


 {{-- VIDEO SECTION --}}
 <section class="container">
    <h3>Videolar</h3>
    <div class="video-cards-container">
        @foreach($videos as $video)
            <div class="video-card">
                <iframe src="{{ $video->youtube_url }}" allowfullscreen></iframe>
                <h3>{{ $video->title }}</h3>
            </div>
        @endforeach
    </div>
 </section>
</main>


@include('layouts.footer')


