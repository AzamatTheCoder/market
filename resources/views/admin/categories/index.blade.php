@include('admin.layouts.sidebar')
<main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
@include('admin.layouts.nav')

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-8">
            <div class="card mb-4">

                <div class="card-header pb-0 d-flex justify-content-between">
                    <h6>Kategoriyalar ro'yxati</h6>

                    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary px-3 py-1">
                        Kategoriya qo'shish
                    </a>
                </div>

                <div class="card-body px-0 pt-0 pb-2">
                    <div class="table-responsive p-0">

                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        Kategoriya nomi
                                    </th>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                        Qo'shilgan sana
                                    </th>
                                    <th class="text-secondary opacity-7"></th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($categories as $categore)
                                <tr>

                                    <td>
                                        <div class="d-flex px-2 py-1">
                                            <div class="d-flex flex-column justify-content-center">
                                                <h6 class="mb-0 text-sm">
                                                    {{ $categore->name }}
                                                </h6>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="align-middle text-center">
                                        <span class="text-secondary text-xs font-weight-bold">
                                            {{ $categore->created_at->format('Y-m-d') }}
                                        </span>
                                    </td>

                                    <td class="align-middle">

                                        {{-- EDIT --}}
                                        <a href="{{ route('admin.categories.edit', $categore->id) }}"
                                           class="text-secondary font-weight-bold text-xs me-3">
                                            ✏️
                                        </a>

                                        {{-- DELETE --}}
                                        <form action="{{ route('admin.categories.delete', $categore->id) }}"
                                              method="POST" style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')

                                            <button class="text-danger border-0 bg-transparent"
                                                    onclick="return confirm('Haqiqatan ham o‘chirmoqchimisiz?')">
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
