@extends('base')

@section('title', 'Отзывы - MDG Tech Store')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-star me-2"></i>Отзывы</h1>
        <a href="{{ route('products.index') }}" class="btn btn-neon">
            <i class="fas fa-shopping-bag me-1"></i> К товарам
        </a>
    </div>

    <div class="glass-card p-4">
        @if($reviews->count() > 0)
            @foreach($reviews as $review)
                <div class="mb-4 pb-4 {{ !$loop->last ? 'border-bottom border-dark' : '' }}">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h5 class="mb-0">{{ $review->product->name ?? 'Товар' }}</h5>
                        <div class="text-warning">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $review->rating)
                                    ★
                                @else
                                    ☆
                                @endif
                            @endfor
                        </div>
                    </div>

                    <p class="mb-3">{{ $review->comment }}</p>

                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">{{ $review->created_at->format('d.m.Y H:i') }}</small>
                        <div>
                            @if($review->advantages)
                                <span class="badge bg-success me-2">👍 {{ $review->advantages }}</span>
                            @endif
                            @if($review->disadvantages)
                                <span class="badge bg-danger">👎 {{ $review->disadvantages }}</span>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach

            <div class="mt-4">
                {{ $reviews->links() }}
            </div>

        @else
            <div class="text-center py-5">
                <div style="font-size: 4rem;">📝</div>
                <h4 class="mt-3">Пока нет отзывов</h4>
                <p class="text-muted">Будьте первым, кто оставит отзыв!</p>
                <a href="{{ route('products.index') }}" class="btn btn-neon mt-3">
                    <i class="fas fa-shopping-bag me-1"></i> Перейти к товарам
                </a>
            </div>
        @endif
    </div>
@endsection
