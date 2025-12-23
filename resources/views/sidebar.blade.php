<nav class="sidebar py-4">
    <div class="px-3 mb-5">
        <h6 class="text-uppercase text-muted small mb-3">Навигация</h6>
        <div class="nav flex-column">
            <a href="{{ route('home') }}"
               class="nav-link-custom {{ request()->routeIs('home') ? 'active' : '' }}">
                <i class="fas fa-home"></i>
                <span>Главная</span>
            </a>

            <a href="{{ route('products.index') }}"
               class="nav-link-custom {{ request()->routeIs('products') ? 'active' : '' }}">
                <i class="fas fa-laptop"></i>
                <span>Товары</span>
            </a>

            <a href="{{ route('reviews.index') }}"
               class="nav-link-custom {{ request()->routeIs('reviews') ? 'active' : '' }}">
                <i class="fas fa-star"></i>
                <span>Отзывы</span>
            </a>
        </div>
    </div>

    <div class="px-3 mt-5">
        <div class="glass-card p-3">
            <h6 class="text-uppercase text-muted small mb-3">Контакты</h6>
            <div class="text-muted small">
                <p class="mb-2">
                    <i class="fas fa-phone me-2"></i>
                    +7 (999) 123-45-67
                </p>
                <p class="mb-2">
                    <i class="fas fa-envelope me-2"></i>
                    info@mdg-tech.ru
                </p>
                <p class="mb-0">
                    <i class="fas fa-clock me-2"></i>
                    24/7 Поддержка
                </p>
            </div>
        </div>
    </div>
</nav>
