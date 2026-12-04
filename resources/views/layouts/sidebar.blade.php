<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
        <a href="/dashboard" class="brand-link">
            <span class="brand-text fw-light"><b>Stock</b>Hub</span>
        </a>
    </div>
    <div class="sidebar-wrapper">
        <nav class="mt-2">
            <ul class="nav sidebar-menu flex-column" role="menu">
                <li class="nav-item">
                    <a href="/dashboard" class="nav-link">
                        <i class="nav-icon bi bi-speedometer2"></i><p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/products" class="nav-link">
                        <i class="nav-icon bi bi-box-seam"></i><p>Products</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/categories" class="nav-link">
                        <i class="nav-icon bi bi-tags"></i><p>Categories</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/stock-movements" class="nav-link">
                        <i class="nav-icon bi bi-arrow-left-right"></i><p>Stock Movements</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/logout" class="nav-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="nav-icon bi bi-box-arrow-right"></i><p>Logout</p>
                    </a>
                    <form id="logout-form" action="/logout" method="POST" class="d-none">@csrf</form>
                </li>
            </ul>
        </nav>
    </div>
</aside>