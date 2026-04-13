@include('admin.layouts.sidebar')
<main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
@include('admin.layouts.nav')

<div class="container-fluid py-4">

    <div class="row">
        <div class="col-12">
            <div class="card mb-4">

                <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                    <h6>Carousel ro‘yxati</h6>

                    <a href="{{ route('admin.carousel.create') }}" class="btn btn-primary px-3 py-1">
                        + Slayder qo‘shish
                    </a>
                </div>

                <div class="card-body px-0 pt-0 pb-2">
                    <div class="table-responsive p-0">

                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Rasm</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Sarlavha</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Holati</th>
                                    <th class="text-secondary opacity-7"></th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($carousels as $item)
                                <tr>

                                    {{-- RASM --}}
                                    <td>
                                        <div class="d-flex px-2 py-1">
                                            <img src="/{{ $item->image }}" 
                                                 class="avatar avatar-lg me-3 border-radius-lg" 
                                                 alt="slide">
                                        </div>
                                    </td>

                                    {{-- TITLE --}}
                                    <td>
                                        <h6 class="mb-0 text-sm">{{ $item->title ?? '---' }}</h6>
                                        <p class="text-xs text-secondary mb-0">{{ $item->description }}</p>
                                    </td>

                                    {{-- STATUS --}}
                                    <td class="align-middle text-center">
                                        @if($item->status)
                                            <span class="badge bg-success">Faol</span>
                                        @else
                                            <span class="badge bg-secondary">O‘chirilgan</span>
                                        @endif
                                    </td>

                                    {{-- ACTION --}}
                                    <td class="align-middle text-end">

                                        <a href="{{ route('admin.carousel.edit', $item->id) }}"
                                           class="text-secondary font-weight-bold text-xs mx-3">
                                            ✏️
                                        </a>

                                        <form action="{{ route('admin.carousel.delete', $item->id) }}"
                                              method="POST" style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button class="text-danger border-0 bg-transparent"
                                                    onclick="return confirm('O‘chirishga ishonchingiz komilmi?')">
                                                🗑️
                                            </button>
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
