@extends('base')

@section('title', $product->name . ' - MDG Tech Store')

@section('content')
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="glass-card p-4 text-center">
                <div style="font-size: 5rem; color: #64748b; margin-bottom: 20px;">
                    <i class="fas fa-laptop"></i>
                </div>

                @if($product->discount_percent)
                    <div class="badge bg-danger mb-3" style="font-size: 1rem;">
                        Скидка {{ $product->discount_percent }}%
                    </div>
                @endif
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="glass-card p-4">
                <h1 class="mb-3">{{ $product->name }}</h1>

                @if($product->rating > 0)
                    <div class="mb-3">
                <span class="text-warning">
                    @for($i = 1; $i <= 5; $i++)
                        @if($i <= $product->rating)
                            <i class="fas fa-star"></i>
                        @else
                            <i class="far fa-star"></i>
                        @endif
                    @endfor
                </span>
                        <span class="text-muted ms-2">{{ $product->rating }}/5</span>
                    </div>
                @endif

                <div class="mb-4">
                    @if($product->old_price)
                        <div class="text-muted text-decoration-line-through">
                            {{ number_format($product->old_price, 0, '', ' ') }} ₽
                        </div>
                    @endif
                    <div class="display-5 text-accent">
                        {{ number_format($product->price, 0, '', ' ') }} ₽
                    </div>
                </div>

                <p class="mb-4">{{ $product->description }}</p>

                <div class="mb-4">
                    <h5>Характеристики:</h5>
                    <ul class="list-unstyled">
                        @if($product->specifications)
                            @foreach($product->specifications as $key => $value)
                                <li class="mb-2">
                                    <strong>{{ $key }}:</strong> {{ $value }}
                                </li>
                            @endforeach
                        @else
                            <li class="text-muted">Характеристики не указаны</li>
                        @endif
                    </ul>
                </div>

                <div class="d-grid gap-2">
                    <button class="btn btn-neon btn-lg">
                        <i class="fas fa-shopping-cart me-2"></i> В корзину
                    </button>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-light">
                        <i class="fas fa-arrow-left me-2"></i> Назад к товарам
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <div class="glass-card p-4">
                <h3 class="mb-4">
                    <i class="fas fa-star me-2"></i>Отзывы
                    <span class="badge bg-secondary ms-2">{{ $product->reviews_count }}</span>
                </h3>

                <div class="mb-4">
                    <form action="{{ route('reviews.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                        <div class="mb-3">
                            <label class="form-label">Оценка</label>
                            <select name="rating" class="form-select" required>
                                <option value="5">5 - Отлично</option>
                                <option value="4">4 - Хорошо</option>
                                <option value="3">3 - Удовлетворительно</option>
                                <option value="2">2 - Плохо</option>
                                <option value="1">1 - Очень плохо</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Ваш отзыв</label>
                            <textarea name="comment" class="form-control" rows="3"
                                      placeholder="Напишите ваш отзыв..." required></textarea>
                        </div>

                        <button type="submit" class="btn btn-neon">
                            <i class="fas fa-paper-plane me-1"></i> Отправить отзыв
                        </button>
                    </form>
                </div>

                @if($product->reviews->count() > 0)
                    @foreach($product->reviews as $review)
                        <div class="border-top border-dark pt-3 mt-3">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div class="text-warning">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $review->rating)
                                            ★
                                        @else
                                            ☆
                                        @endif
                                    @endfor
                                </div>
                                <small class="text-muted">{{ $review->created_at->format('d.m.Y H:i') }}</small>
                            </div>
                            <p class="mb-0">{{ $review->comment }}</p>
                        </div>
                    @endforeach
                @else
                    <div class="text-center py-3">
                        <p class="text-muted mb-0">Пока нет отзывов. Будьте первым!</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
