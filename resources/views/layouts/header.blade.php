<header class="main-header container">

    <div id="carouselExampleIndicators"
         class="carousel slide"
         data-bs-ride="carousel"
         data-bs-interval="5000">

        {{-- INDICATORLAR --}}
        <div class="carousel-indicators">
            @foreach($carousels as $index => $carousel)
                <button type="button"
                        data-bs-target="#carouselExampleIndicators"
                        data-bs-slide-to="{{ $index }}"
                        class="{{ $index === 0 ? 'active' : '' }}"
                        @if($index === 0) aria-current="true" @endif
                        aria-label="Slide {{ $index + 1 }}">
                </button>
            @endforeach
        </div>

        {{-- SLIDELAR --}}
        <div class="carousel-inner">
            @foreach($carousels as $index => $carousel)
                <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                    <img
                        src="{{ asset($carousel->image) }}"
                        class="d-block w-100"
                        alt="{{ $carousel->title ?? 'Carousel image' }}"
                        loading="{{ $index === 0 ? 'eager' : 'lazy' }}"
                    >

                    @if($carousel->title || $carousel->description)
                        <div class="carousel-caption d-md-block">
                            @if($carousel->title)
                                <h5>{{ $carousel->title }}</h5>
                            @endif
                            @if($carousel->description)
                                <p>{{ $carousel->description }}</p>
                            @endif
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        {{-- PREV (MUHIM QATOR) --}}
        <button class="carousel-control-prev"
                type="button"
                data-bs-target="#carouselExampleIndicators"
                data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>

        {{-- NEXT (MUHIM QATOR) --}}
        <button class="carousel-control-next"
                type="button"
                data-bs-target="#carouselExampleIndicators"
                data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>

    </div>

</header>
