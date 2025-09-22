@extends('users.layouts.main')

@section('content')
    <!-- start section -->
    <section class="top-space-margin half-section bg-gradient-very-light-gray">
        <div class="container">
            <div class="row align-items-center justify-content-center"
                data-anime='{ "el": "childs", "translateY": [-15, 0], "opacity": [0,1], "duration": 300, "delay": 0, "staggervalue": 100, "easing": "easeOutQuad" }'>
                <div class="col-12 col-xl-8 col-lg-10 text-center position-relative page-title-extra-large">
                    <h1 class="alt-font fw-600 text-dark-gray mb-10px">
                        @isset($category)
                            {{ $category->name }}
                        @else
                            Shop
                        @endisset
                    </h1>
                </div>
                <div class="col-12 breadcrumb breadcrumb-style-01 d-flex justify-content-center">
                    <ul>
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li>
                            @isset($category)
                                <a href="{{ route('products.index') }}">Shop</a>
                            @else
                                Shop
                            @endisset
                        </li>
                        @isset($category)
                            <li>{{ $category->name }}</li>
                        @endisset
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!-- end section -->

    <!-- start section -->
    <section class="pt-0 ps-6 pe-6 lg-ps-2 lg-pe-2 sm-ps-0 sm-pe-0">
        <div class="container-fluid">
            <div class="row flex-row-reverse">
                <!-- Produk -->
                <div class="col-xxl-10 col-lg-9 ps-5 md-ps-15px md-mb-60px">
                    <ul class="shop-modern shop-wrapper grid-loading grid grid-4col xl-grid-3col sm-grid-2col xs-grid-1col gutter-extra-large text-center"
                        data-anime='{ "el": "childs", "translateY": [-15, 0], "opacity": [0,1], "duration": 300, "delay": 0, "staggervalue": 150, "easing": "easeOutQuad" }'>

                        <li class="grid-sizer"></li>

                        @forelse ($products as $product)
                            <li class="grid-item">
                                <div class="shop-box mb-10px">
                                    <div class="shop-image mb-20px">
                                        <a href="{{ route('product.show', $product->slug) }}">
                                            <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/600x765' }}"
                                                alt="{{ $product->name }}">
                                            @if ($product->created_at->isToday())
                                                <span class="lable new">New</span>
                                            @endif
                                            <div class="shop-overlay bg-gradient-gray-light-dark-transparent"></div>
                                        </a>
                                        <div class="shop-buttons-wrap">
                                            <form action="{{ route('cart.store') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                <input type="hidden" name="quantity" value="1">
                                                {{-- <input type="hidden" name="user_id" value="{{ auth()->user()->id }}"> --}}
                                                <button type="submit"
                                                    class="alt-font btn btn-small btn-box-shadow btn-white btn-round-edge left-icon add-to-cart">
                                                    <i class="feather icon-feather-shopping-bag"></i><span
                                                        class="quick-view-text button-text">Add to cart</span>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="shop-footer text-center">
                                        <a href="{{ route('product.show', $product->slug) }}"
                                            class="alt-font text-dark-gray fs-19 fw-500">{{ $product->name }}</a>
                                        <div class="price lh-22 fs-16">
                                            @if ($product->price)
                                                <del>Rp.{{ number_format($product->price * 1.2, 0, ',', '.') }}</del>
                                            @endif
                                            Rp.{{ number_format($product->price, 0, ',', '.') }}
                                        </div>
                                    </div>
                                </div>
                            </li>
                        @empty
                            <p class="text-center w-100">Tidak ada produk pada kategori ini.</p>
                        @endforelse
                    </ul>

                    <!-- Pagination -->
                    <div class="w-100 d-flex mt-4 justify-content-center md-mt-30px">
                        {{ $products->links('pagination::bootstrap-5') }}
                    </div>
                </div>

                <!-- Sidebar kategori -->
                <div class="col-xxl-2 col-lg-3 shop-sidebar"
                    data-anime='{ "el": "childs", "translateY": [-15, 0], "opacity": [0,1], "duration": 300, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                    <div class="mb-30px">
                        <span class="alt-font fw-500 fs-19 text-dark-gray d-block mb-10px">Filter by categories</span>
                        <ul class="shop-filter category-filter fs-16">
                            @foreach ($categories as $cat)
                                <li @class(['fw-bold' => isset($category) && $category->id === $cat->id])>
                                    <a href="{{ route('products.category', $cat->slug) }}">
                                        <span class="product-cb product-category-cb"></span>
                                        {{ $cat->name }}
                                    </a>
                                    <span class="item-qty">{{ $cat->products_count }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- end section -->
@endsection
