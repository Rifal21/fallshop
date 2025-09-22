    <!-- start header -->
    <header class="header-with-topbar">
        <!-- start header top bar -->
        <div
            class="header-top-bar top-bar-light bg-base-color disable-fixed md-border-bottom border-color-transparent-dark-very-light">
            <div class="container-fluid">
                <div class="row h-40px align-items-center m-0">
                    <div class="col-12 justify-content-center alt-font fs-13 fw-500 text-uppercase">
                        <div class="text-dark-gray">Enjoy FREE standard delivery on orders over $100.</div>
                        <a href="#" class="text-dark-gray fw-600 ms-5px text-dark-gray-hover"><span
                                class="text-decoration-line-bottom">Shop now</span></a>
                    </div>
                </div>
            </div>
        </div>
        <!-- end header top bar -->
        <!-- start navigation -->
        <nav class="navbar navbar-expand-lg header-light bg-white disable-fixed center-logo">
            <div class="container-fluid">
                <div class="col-auto col-xxl-3 col-lg-2 menu-logo">
                    <div class="header-icon d-none d-lg-flex">
                        <div class="widget-text icon alt-font">
                            <a href="javascript:void(alert('comming soon'));"><i
                                    class="fa-brands fa-tiktok d-inline-block me-5px"></i><span
                                    class="d-none d-xxl-inline-block">@fallshop_</span></a>
                        </div>
                        <div class="widget-text icon alt-font">
                            <a href="javascript:void(alert('comming soon'));"><i
                                    class="fa-brands fa-instagram d-inline-block me-5px"></i><span
                                    class="d-none d-xxl-inline-block">@fallshop.id</span></a>
                        </div>
                    </div>
                    <a class="navbar-brand" href="/">
                        <img src="{{ asset('images/fallshopcn.png') }}" data-at2x="{{ asset('images/fallshopcn.png') }}"
                            alt="" class="default-logo">
                        <img src="{{ asset('images/fallshopcn.png') }}" data-at2x="{{ asset('images/fallshopcn.png') }}"
                            alt="" class="alt-logo">
                        <img src="{{ asset('images/fallshopcn.png') }}" data-at2x="{{ asset('images/fallshopcn.png') }}"
                            alt="" class="mobile-logo">
                    </a>
                </div>
                <div class="col-auto col-xxl-6 col-lg-8 menu-order">
                    <button class="navbar-toggler float-end" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarNav" aria-controls="navbarNav" aria-label="Toggle navigation">
                        <span class="navbar-toggler-line"></span>
                        <span class="navbar-toggler-line"></span>
                        <span class="navbar-toggler-line"></span>
                        <span class="navbar-toggler-line"></span>
                    </button>
                    <div class="collapse navbar-collapse justify-content-between" id="navbarNav">
                        <ul class="navbar-nav alt-font navbar-left justify-content-end">
                            <li class="nav-item">
                                <a href="/" class="nav-link">Home</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('product.index') }}" class="nav-link">Shop</a>
                            </li>
                        </ul>
                        <ul class="navbar-nav alt-font navbar-right justify-content-start">
                            <li class="nav-item">
                                <a href="javascript:void(alert('coming soon'));" class="nav-link">Magazine</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('contact.index') }}" class="nav-link">Contact</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-auto col-xxl-3 col-lg-2 text-end">
                    <div class="header-icon">
                        <div class="header-search-icon icon alt-font">
                            <a href="javascript:void(0)" class="search-form-icon header-search-form"><i
                                    class="fas fa-search me-5px ms-5px"></i><span
                                    class="d-none d-xxl-inline-block">Search</span></a>
                            <div class="search-form-wrapper">
                                <button title="Close" type="button" class="search-close alt-font">×</button>
                                <form id="search-form" role="search" method="get" class="search-form text-left"
                                    action="search-result.html">
                                    <div class="search-form-box">
                                        <h2 class="text-dark-gray text-center mb-4 fw-600 alt-font ls-minus-1px">What
                                            are you looking for?</h2>
                                        <input class="search-input alt-font" id="search-form-input5e219ef164995"
                                            placeholder="Enter your keywords..." name="s" value=""
                                            type="text" autocomplete="off">
                                        <button type="submit" class="search-button">
                                            <i class="fas fa-search" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="widget-text icon alt-font">
                            @auth
                                <a href="#" class="dropdown-toggle d-flex align-items-center" id="userDropdown"
                                    role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-user me-2"></i>
                                    <span class="d-none d-xxl-inline-block">{{ Auth::user()->name }}</span>
                                </a>

                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('profile.index') }}">
                                            <i class="fas fa-user-circle me-2"></i> My Profile
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('profile.order') }}">
                                            <i class="fas fa-box me-2"></i> My Orders
                                        </a>
                                    </li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li>
                                        <form action="{{ route('logout') }}" method="POST">
                                            @csrf
                                            <button type="submit" class="dropdown-item">
                                                <i class="fas fa-sign-out-alt me-2"></i> Logout
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            @else
                                <a href="{{ route('login') }}"><i class="fas fa-user d-inline-block me-5px"></i><span
                                        class="d-none d-xxl-inline-block">Account</span></a>
                            @endauth
                        </div>
                        <div class="header-cart-icon icon">
                            <div class="header-cart dropdown">
                                <a href="javascript:void(0);">
                                    <i class="feather icon-feather-shopping-bag"></i>
                                    <span
                                        class="cart-count alt-font text-white bg-dark-gray">{{ $cart->count() }}</span>
                                </a>

                                <ul class="cart-item-list">
                                    @forelse ($cart as $item)
                                        <li class="cart-item align-items-center">
                                            {{-- <a href="javascript:void(0);" class="alt-font close">×</a> --}}
                                            <div class="product-image">
                                                <a href="{{ route('products.show', $item->product->id) }}">
                                                    <img src="{{ 'storage/' . $item->product->image }}"
                                                        class="cart-thumb" alt="{{ $item->product->name }}">
                                                </a>
                                            </div>
                                            <div class="product-detail fw-600">
                                                <a
                                                    href="{{ route('products.show', $item->product->id) }}">{{ $item->product->name }}</a>
                                                <span class="item-ammount fw-400">{{ $item->quantity }} x
                                                    ${{ number_format($item->product->price, 2) }}</span>
                                            </div>
                                        </li>
                                    @empty
                                        <li class="cart-item align-items-center text-center">
                                            <span class="fw-500">Keranjang kosong</span>
                                        </li>
                                    @endforelse

                                    @if ($cart->count())
                                        <li class="cart-total">
                                            @php
                                                $subtotal = $cart->sum(function ($item) {
                                                    return $item->quantity * $item->product->price;
                                                });
                                            @endphp
                                            <div class="fs-18 alt-font mb-15px">
                                                <span class="w-100 fw-500 text-start">Subtotal:</span>
                                                <span
                                                    class="w-100 text-start fw-700">Rp.{{ number_format($subtotal) }}</span>
                                            </div>
                                            <a href="{{ route('cart.index') }}"
                                                class="btn btn-large btn-transparent-light-gray border-color-extra-medium-gray">View
                                                cart</a>
                                            <a href="{{ route('cart.index') }}"
                                                class="btn btn-large btn-dark-gray btn-box-shadow">Checkout</a>
                                        </li>
                                    @endif
                                </ul>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </nav>
    </header>
    <!-- end header -->
