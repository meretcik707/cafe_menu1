<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $item->name }} - Cafe Menu</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css.map') }}">
    <link rel="stylesheet" href="{{ asset('css/aos.css') }}">
    <link rel="stylesheet" href="{{ asset('css/fancybox.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body class="bg-light">
    <div class="container py-5">

        {{-- Baş sahypa gaýtmak --}}
        <div class="mb-4">
            <a href="{{ route('menu.index') }}" class="btn btn-outline-secondary">← Back to Menu</a>
        </div>

        {{-- Esasy maglumat --}}
        <div class="row mb-5">
            <div class="col-md-5 text-center">
               <img src="{{ asset($item->image) }}" width="400" class="img-fluid rounded shadow" alt="{{ $item->name }}">
            </div>
            <div class="col-md-7">
                <h2 class="fw-bold text-primary">{{ $item->name }}</h2>
                <p class="fs-5">{{ $item->description ?? 'Beýany ýok.' }}</p>
                <h4 class="fw-bold text-success">{{ $item->price }} TMT</h4>

                {{-- Like & View --}}
                <div class="mt-3">
                    <form action="{{ route('menu.like', $item->id) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm">
                            ❤️ {{ $item->likes }}
                        </button>
                    </form>
                    <span class="ms-3 text-muted">👁 {{ $item->views }}</span>
                </div>
            </div>
        </div>

        {{-- Meňzeş elementler --}}
        <h4 class="fw-bold mb-3">Meňzeş önümler ({{ $item->category->name ?? 'Kategoriýa' }})</h4>
        <div class="row">
            @foreach($relatedItems as $rel)
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="card shadow-sm h-100">
                        <img src="{{ asset($rel->image) }}" class="card-img-top" alt="{{ $rel->name }}">
                        <div class="card-body text-center">
                            <h6 class="card-title">{{ $rel->name }}</h6>
                            <p class="text-muted mb-2">{{ $rel->price }} TMT</p>
                            <a href="{{ route('menu.detail', $rel->id) }}" class="btn btn-sm btn-outline-primary">Görkez</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
</body>

</html>