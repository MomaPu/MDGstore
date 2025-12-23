@extends('base')

@section('title', 'Главная - MDG Tech Store')

@section('content')
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold mb-3">
            <span class="tech-gradient">MDG</span> Tech Store
        </h1>
        <p class="lead text-muted">IT оборудование и гаджеты</p>
    </div>

    <div class="row justify-content-center mb-5">
        <div class="col-md-5 mb-4">
            <a href="{{ route('products.index') }}" class="card-tech text-decoration-none">
                <div class="card-body text-center p-5">
                    <div class="card-icon">
                        <i class="fas fa-laptop"></i>
                    </div>
                    <h3>Товары</h3>
                    <p class="text-muted">Смотреть каталог</p>
                </div>
            </a>
        </div>

        <div class="col-md-5 mb-4">
            <a href="{{ route('reviews.index') }}" class="card-tech text-decoration-none">
                <div class="card-body text-center p-5">
                    <div class="card-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <h3>Отзывы</h3>
                    <p class="text-muted">Читать отзывы</p>
                </div>
            </a>
        </div>
    </div>

    @if($products->count() > 0)
        <div class="mb-5">
            <h3 class="mb-4">Популярные товары</h3>
            <div class="row">
                @foreach($products as $product)
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('products.show', $product->id) }}" class="text-decoration-none">
                            <div class="product-card p-3 text-center h-100">
                                <div class="text-primary mb-2" style="font-size: 2rem;">
                                    <i class="fas fa-laptop"></i>
                                </div>
                                <h6 class="mb-2">{{ $product->name }}</h6>
                                <p class="text-accent mb-0">{{ number_format($product->price, 0, '', ' ') }} ₽</p>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    @if($reviews->count() > 0)
        <div>
            <h3 class="mb-4">Последние отзывы</h3>
            <div class="glass-card p-4">
                @foreach($reviews as $review)
                    <div class="mb-3 {{ !$loop->last ? 'pb-3 border-bottom border-dark' : '' }}">
                        <div class="d-flex justify-content-between">
                            <strong class="text-warning">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $review->rating)
                                        ★
                                    @else
                                        ☆
                                    @endif
                                @endfor
                            </strong>
                            <small class="text-muted">{{ $review->created_at->format('d.m.Y') }}</small>
                        </div>
                        <p class="mb-1 mt-2">{{ Str::limit($review->comment, 100) }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
@endsection
