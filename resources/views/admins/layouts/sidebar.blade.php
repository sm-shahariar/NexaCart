<div class="sidebar shadow-sm">
    <div class="logo d-flex align-items-center">
        <div class="d-flex align-items-center">
            <i class="bi bi-lightning-charge-fill text-success fs-4 me-2"></i>
            <h4 class="fw-bold">NexaCart</h4>
        </div>
    </div>
    <div class="mt-4">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="bi bi-speedometer2"></i>
                    Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a href="#productMenu" class="nav-link" data-bs-toggle="collapse">
                    <i class="bi bi-box"></i>
                        All Products
                    <i class="bi bi-chevron-down ms-3"></i>
                </a>
                <div class="collapse" id="productMenu">
                    <ul class="nav flex-column">
                        <li>
                            <a href="#" class="nav-link">Products</a>
                        </li>
                        <li>
                            <a href="{{ route('categories.index') }}" class="nav-link">Categories</a>
                        </li>
                        <li>
                            <a href="{{ route('sub-categories.index') }}" class="nav-link">Sub Categories</a>
                        </li>
                    </ul>
                </div>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="bi bi-cart"></i>
                    Orders
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="bi bi-credit-card-2-back"></i>
                    Payments
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="bi bi-chat-left-text"></i>
                    Review</a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="bi bi-gear"></i>
                    Settings
                </a>
            </li>
        </ul>
    </div>
</div>