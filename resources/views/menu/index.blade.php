<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cafe Menu</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css.map') }}">
    <link rel="stylesheet" href="{{ asset('css/aos.css') }}">
    <link rel="stylesheet" href="{{ asset('css/fancybox.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <div class="overlay"></div>
    <div class="container py-5 content">
        <div class="content">
            <div class="content">
                <div class="d-flex justify-content-center mb-4">
                    <form action="{{ route('menu.search') }}" method="GET" class="d-flex w-50">
                        <input type="text" name="query" class="form-control me-2" placeholder="Gözleg..."
                            value="{{ $searchQuery ?? '' }}">
                        <button type="submit" class="btn btn-outline-light">🔍</button>
                    </form>
                </div>
                {{-- Home düwmesi (çep ýokarda) --}}
                <div style=" position: absolute; top: 5px; left: 5px; z-index: 2;">
                    <a href="{{ route('home') }}" class="text-white text-decoration-none btn-sm h2"
                        style="font-weight: 600; border-radius: 8px; padding: 5px 12px;">
                        🏠 Home
                    </a>
                </div>
                <h1 class="text-centre" style=" padding-top:10px; padding-bottom:40px;">
                    <a href="{{ route('menu.index') }}"
                        style="text-decoration:none; color:white; font-weight:bold; transition:0.3s;">
                        ☕ Cafe Menu ☕
                    </a>
                </h1>


                {{-- Category düwmeleri --}}
                <div class="d-flex justify-content-center flex-wrap gap-3 category-buttons mb-4">
                    @foreach ($categories as $cat)
                        <a href="{{ route('category.show', $cat->id) }}" class="btn btn-warning px-4 py-2">
                            {{ $cat->name }}
                        </a>
                    @endforeach
                </div>

                {{-- Menu itemler --}}

                <div class="row justify-content-center">
                    @if($menuItems->isEmpty())
                        <div class="text-center py-5">
                            <h4 class="text-muted">Bu menu tapylmady </h4>
                        </div>
                    @else
                        @foreach($menuItems as $item)
                            <div class="col-md-3 col-sm-6 mb-4">
                                <div class="card shadow-sm h-100">
                                    <img src="{{ asset($item->image) }}" alt="{{ $item->name }}" width="200"
                                        class="card-img-top" alt="{{ $item->name }}">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">
                                            <a href="{{ route('menu.detail', $item->id) }}"
                                                class="text-dark text-decoration-none">
                                                {{ $item->name }}
                                            </a>
                                        </h5>
                                        <p class="text-muted">{{ $item->price }} TMT</p>
                                    </div>
                                    <div class="card-footer bg-white border-0 text-center">
                                        <form action="{{ route('menu.like', $item->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                ❤️ {{ $item->likes }}
                                            </button>
                                        </form>
                                        <span class="ms-3 text-muted">👁 {{ $item->views }}</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>



                <div class="d-flex justify-content-center mt-4">
                    <ul class="pagination pagination-sm shadow-sm">
                        {{-- Öňki sahypa --}}
                        @if ($menuItems->onFirstPage())
                            <li class="page-item disabled">
                                <span class="page-link bg-light text-muted border-0">⟨</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a href="{{ $menuItems->previousPageUrl() }}"
                                    class="page-link border-0 text-dark bg-light">⟨</a>
                            </li>
                        @endif

                        {{-- Sahypa belgileri --}}
                        @foreach ($menuItems->links()->elements[0] ?? [] as $page => $url)
                            @if ($page == $menuItems->currentPage())
                                <li class="page-item active">
                                    <span class="page-link bg-primary border-0 text-white">{{ $page }}</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a href="{{ $url }}" class="page-link border-0 text-dark bg-light">{{ $page }}</a>
                                </li>
                            @endif
                        @endforeach

                        {{-- Indiki sahypa --}}
                        @if ($menuItems->hasMorePages())
                            <li class="page-item">
                                <a href="{{ $menuItems->nextPageUrl() }}"
                                    class="page-link border-0 text-dark bg-light">⟩</a>
                            </li>
                        @else
                            <li class="page-item disabled">
                                <span class="page-link bg-light text-muted border-0">⟩</span>
                            </li>
                        @endif
                    </ul>
                </div>


            </div>

</body>

</html>