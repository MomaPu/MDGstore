@extends('base')

@section('title', 'Товары - MDG Tech Store')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-laptop me-2"></i>Товары</h1>
    </div>

    <!-- Простой фильтр -->
    <div class="glass-card p-3 mb-4">
        <form method="GET" action="{{ route('products.index') }}" class="row g-2">

            <div class="col-md-3">
                <input type="number" name="min_price" class="form-control form-control-sm"
                       placeholder="Мин цена" value="{{ request('min_price') }}">
            </div>

            <div class="col-md-3">
                <input type="number" name="max_price" class="form-control form-control-sm"
                       placeholder="Макс цена" value="{{ request('max_price') }}">
            </div>

            <div class="col-md-3">
                <button type="submit" class="btn btn-neon btn-sm w-100">
                    <i class="fas fa-filter me-1"></i> Фильтр
                </button>
            </div>
        </form>
    </div>

    <!-- Список товаров -->
    @if($products->count() > 0)
        <div class="row">
            @foreach($products as $product)
                <div class="col-md-4 col-lg-3 mb-4">
                    <div class="product-card p-3 h-100">
                        <div class="text-center mb-3" style="font-size: 2.5rem; color: #64748b;">
                            <i class="fas fa-laptop"></i>
                        </div>

                        <h6 class="mb-2">{{ $product->name }}</h6>
                        <p class="text-muted small mb-3">{{ Str::limit($product->description, 60) }}</p>

                        <div class="mt-auto">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="h5 text-accent">{{ number_format($product->price, 0, '', ' ') }} ₽</span>
                                @if($product->discount_percent)
                                    <span class="badge bg-danger">-{{ $product->discount_percent }}%</span>
                                @endif
                            </div>

                            <a href="{{ route('products.show', $product->id) }}" class="btn btn-neon w-100">
                                <i class="fas fa-eye me-1"></i> Подробнее
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Пагинация -->
        <div class="mt-4">
            {{ $products->links() }}
        </div>

    @else
        <div class="text-center py-5">
            <div style="font-size: 4rem;">😔</div>
            <h4 class="mt-3">Товары не найдены</h4>
            <p class="text-muted">Попробуйте изменить параметры фильтра</p>
        </div>
    @endif
@endsection

