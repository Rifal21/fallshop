@extends('users.layouts.main')

@section('content')
    <!-- start section -->
    <section class="top-space-margin half-section bg-gradient-very-light-gray">
        <div class="container">
            <div class="row align-items-center justify-content-center"
                data-anime='{ "el": "childs", "translateY": [-15, 0], "opacity": [0,1], "duration": 300, "delay": 0, "staggervalue": 200, "easing": "easeOutQuad" }'>
                <div class="col-12 col-xl-8 col-lg-10 text-center position-relative page-title-extra-large">
                    <h1 class="alt-font fw-600 text-dark-gray mb-10px">Shopping cart</h1>
                </div>
                <div class="col-12 breadcrumb breadcrumb-style-01 d-flex justify-content-center">
                    <ul>
                        <li><a href="demo-fashion-store.html">Home</a></li>
                        <li>Shopping cart</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!-- end section -->
    <!-- start section -->
    <section class="pt-0">
        <div class="container">
            <div class="row align-items-start">
                <div class="col-lg-8 pe-50px md-pe-15px md-mb-50px xs-mb-35px">
                    <div class="row align-items-center">
                        <div class="col-12">
                            <table class="table cart-products">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col"></th>
                                        <th scope="col" class="alt-font fw-600">Produk</th>
                                        <th scope="col" class="alt-font fw-600">Harga</th>
                                        <th scope="col" class="alt-font fw-600">Quantity</th>
                                        <th scope="col" class="alt-font fw-600">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($cart as $item)
                                        <tr>
                                            <td class="product-remove">
                                                <a href="#" class="fs-20 fw-500 remove-cart-item"
                                                    data-cart-id="{{ $item->id }}">×</a>
                                            </td>
                                            <td class="product-thumbnail"><a
                                                    href="demo-jewellery-store-single-product.html"><img
                                                        class="cart-product-image"
                                                        src="{{ asset('storage/' . $item->product->image) }}"
                                                        alt=""></a>
                                            </td>
                                            <td class="product-name">
                                                <a href="demo-jewellery-store-single-product.html"
                                                    class="text-dark-gray fw-500 d-block lh-initial">{{ $item->product->name }}</a>
                                                {{-- <span class="fs-14">Color: Pink</span> --}}
                                            </td>
                                            <td class="product-price" data-title="Price">
                                                Rp.{{ number_format($item->product->price, 0, ',', '.') }}</td>
                                            <td class="product-quantity" data-title="Quantity">
                                                <div class="quantity" data-cart-id="{{ $item->id }}"
                                                    data-price="{{ $item->product->price }}">
                                                    <button type="button" class="qty-minus">-</button>
                                                    <input class="qty-text" type="text" value="{{ $item->quantity }}"
                                                        aria-label="qty-text">
                                                    <button type="button" class="qty-plus">+</button>
                                                </div>
                                            </td>
                                            <td class="product-subtotal" data-title="Total">
                                                Rp.<span
                                                    class="subtotal">{{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    {{-- <div class="row mt-20px">
                        <div class="col-xl-6 col-xxl-7 col-md-6">
                            <div class="coupon-code-panel">
                                <input type="text" class="bg-white border-radius-4px" placeholder="Coupon code">
                                <a href="#" class="btn apply-coupon-btn fs-13 fw-600 text-uppercase">Apply</a>
                            </div>
                        </div>
                        <div class="col-xl-6 col-xxl-5 col-md-6 text-center text-md-end sm-mt-15px">
                            <a href="#"
                                class="btn btn-small border-1 btn-round-edge btn-transparent-light-gray text-transform-none me-15px lg-me-5px">Empty
                                cart</a>
                            <a href="#"
                                class="btn btn-small border-1 btn-round-edge btn-transparent-light-gray text-transform-none">Update
                                cart</a>
                        </div>
                    </div> --}}
                </div>
                <div class="col-lg-4">
                    <div class="bg-very-light-gray border-radius-6px p-50px xl-p-30px lg-p-25px">
                        <span class="fs-26 alt-font fw-600 text-dark-gray mb-5px d-block">Order Summary</span>
                        <table class="w-100 total-price-table">
                            <tbody>
                                <tr>
                                    <th class="w-45 fw-600 text-dark-gray alt-font">Subtotal</th>
                                    <td class="text-dark-gray fw-600 subtotal-amount">Rp.0</td>
                                </tr>
                                <tr class="total-amount">
                                    <th class="fw-600 text-dark-gray alt-font pb-0">Total</th>
                                    <td class="pb-0" data-title="Total">
                                        <h6 class="d-block fw-700 mb-0 text-dark-gray alt-font total-amount-value">
                                            Rp.0
                                        </h6>
                                        <span class="fs-14">(Belum termasuk Pajak)</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <form action="{{ route('checkout.store') }}" method="POST">
                            @csrf
                            @foreach ($cart as $index => $item)
                                <input type="hidden" name="cart_items[{{ $index }}][cart_id]"
                                    value="{{ $item->id }}">
                                <input type="hidden" name="cart_items[{{ $index }}][product_id]"
                                    value="{{ $item->product_id }}">
                                <input type="hidden" name="cart_items[{{ $index }}][user_id]"
                                    value="{{ $item->user_id }}">
                                <input type="hidden" name="cart_items[{{ $index }}][quantity]"
                                    value="{{ $item->quantity }}">
                            @endforeach

                            <button type="submit"
                                class="btn btn-dark-gray btn-large btn-switch-text btn-round-edge btn-box-shadow w-100 mt-25px">
                                <span>
                                    <span class="btn-double-text" data-text="Proceed to checkout">Proceed to checkout</span>
                                </span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- end section -->
    @push('scripts')
        <script>
            function recalcSummary() {
                let sum = 0;

                document.querySelectorAll(".product-subtotal .subtotal").forEach(el => {
                    const val = parseInt(el.textContent.replace(/[^\d]/g, "")) || 0;
                    sum += val;
                });

                const subtotalCell = document.querySelector(".subtotal-amount");
                const totalAmountHeading = document.querySelector(".total-amount-value");

                if (subtotalCell) {
                    subtotalCell.textContent = "Rp." + new Intl.NumberFormat("id-ID").format(sum);
                }
                if (totalAmountHeading) {
                    totalAmountHeading.textContent = "Rp." + new Intl.NumberFormat("id-ID").format(sum);
                }
            }

            document.addEventListener("DOMContentLoaded", () => {
                recalcSummary();
                document.querySelectorAll(".quantity").forEach(qtyBox => {
                    const minus = qtyBox.querySelector(".qty-minus");
                    const plus = qtyBox.querySelector(".qty-plus");
                    const input = qtyBox.querySelector(".qty-text");
                    const cartId = qtyBox.dataset.cartId;
                    const price = parseInt(qtyBox.dataset.price) || 0;
                    let inProgress = false;

                    function setControlsDisabled(disabled) {
                        if (minus) minus.disabled = disabled;
                        if (plus) plus.disabled = disabled;
                        if (input) input.disabled = disabled;
                    }

                    function formatCurrency(amount) {
                        return 'Rp.' + new Intl.NumberFormat('id-ID').format(amount);
                    }

                    function updateQuantity(newQty) {
                        if (inProgress) return; // prevent duplicate requests
                        newQty = parseInt(newQty) || 0;
                        if (newQty < 1) return;

                        const previous = parseInt(input.value) || 1;
                        input.value = newQty;
                        inProgress = true;
                        setControlsDisabled(true);

                        fetch("{{ route('cart.updateQuantity') }}", {
                                method: "POST",
                                headers: {
                                    "Content-Type": "application/json",
                                    "Accept": "application/json",
                                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                                    "X-Requested-With": "XMLHttpRequest"
                                },
                                body: JSON.stringify({
                                    cart_id: cartId,
                                    quantity: newQty
                                })
                            })
                            .then(res => {
                                if (!res.ok) throw new Error('Network response was not ok');
                                return res.json();
                            })
                            .then(data => {
                                if (data.success) {
                                    // Server may return a formatted subtotal; fallback to calculation
                                    const subtotalEl = qtyBox.closest("tr").querySelector(".subtotal");
                                    const subtotalText = data.subtotal ?? formatCurrency(price * newQty);
                                    if (subtotalEl) subtotalEl.innerText = subtotalText;
                                    recalcSummary();

                                    // Show toast but DON'T reload the page
                                    Swal.fire({
                                        toast: true,
                                        position: 'top-end',
                                        icon: 'success',
                                        title: 'Quantity diperbaharui',
                                        // text: 'Jumlah produk berhasil diperbarui.',
                                        timer: 500,
                                        showConfirmButton: false
                                    }).then(() => {
                                        window.location.reload();
                                    });
                                } else {
                                    // revert input on failure
                                    input.value = previous;
                                    Swal.fire({
                                        toast: true,
                                        position: 'top-end',
                                        icon: 'error',
                                        title: 'Gagal',
                                        text: data.message || 'Gagal memperbarui quantity.',
                                        timer: 2000,
                                        showConfirmButton: false
                                    });
                                }
                            })
                            .catch(err => {
                                console.error(err);
                                input.value = previous;
                                Swal.fire({
                                    toast: true,
                                    position: 'top-end',
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Gagal menghubungi server. Coba lagi.',
                                    timer: 2000,
                                    showConfirmButton: false
                                });
                            })
                            .finally(() => {
                                inProgress = false;
                                setControlsDisabled(false);
                            });
                    }

                    // decrement
                    if (minus) minus.addEventListener('click', (e) => {
                        e.preventDefault();
                        const cur = parseInt(input.value);
                        updateQuantity(cur);
                    });

                    // increment
                    if (plus) plus.addEventListener('click', (e) => {
                        e.preventDefault();
                        const cur = parseInt(input.value);
                        updateQuantity(cur);
                    });

                    // manual input change
                    if (input) input.addEventListener('change', (e) => {
                        const val = parseInt(e.target.value);
                        updateQuantity(val);
                    });
                });
            });

            document.addEventListener("DOMContentLoaded", () => {
                const deleteUrl = "{{ url('/cart') }}"; // base URL untuk route cart.destroy

                document.addEventListener("click", async (e) => {
                    const btn = e.target.closest(".remove-cart-item");
                    if (!btn) return;

                    e.preventDefault();
                    const cartId = btn.dataset.cartId;
                    if (!cartId) return;

                    Swal.fire({
                        title: "Yakin?",
                        text: "Item ini akan dihapus dari cart!",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#3085d6",
                        cancelButtonColor: "#d33",
                        confirmButtonText: "Ya, hapus",
                        cancelButtonText: "Batal"
                    }).then(async (result) => {
                        if (!result.isConfirmed) return;

                        try {
                            const res = await fetch(`${deleteUrl}/${cartId}`, {
                                method: "POST", // pakai POST + spoof _method
                                headers: {
                                    "Content-Type": "application/json",
                                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                                    "X-Requested-With": "XMLHttpRequest"
                                },
                                body: JSON.stringify({
                                    _method: "DELETE"
                                })
                            });

                            const data = await res.json();
                            if (data.success) {
                                // Hapus row dari tabel
                                const row = btn.closest("tr");
                                if (row) row.remove();

                                // Hitung ulang total
                                let sum = 0;
                                document.querySelectorAll(".product-subtotal .subtotal")
                                    .forEach(el => {
                                        const val = parseInt(el.textContent.replace(
                                            /[^\d]/g, "")) || 0;
                                        sum += val;
                                    });

                                // Update subtotal & total
                                const subtotalCell = document.querySelector(
                                    ".total-price-table tbody tr:first-child td");
                                const totalAmountHeading = document.querySelector(
                                    ".total-amount h6");

                                if (subtotalCell) {
                                    subtotalCell.textContent = "Rp." + new Intl.NumberFormat(
                                        "id-ID").format(sum);
                                }
                                if (totalAmountHeading) {
                                    totalAmountHeading.textContent = "Rp." + new Intl
                                        .NumberFormat("id-ID").format(sum);
                                }
                                recalcSummary();
                                Swal.fire("Terhapus!", "Item berhasil dihapus dari cart.",
                                    "success");
                            } else {
                                Swal.fire("Error!", data.message || "Gagal menghapus item.",
                                    "error");
                            }
                        } catch (err) {
                            console.error(err);
                            Swal.fire("Error!", "Gagal menghapus item. Coba lagi.", "error");
                        }
                    });
                });
            });
        </script>
    @endpush
@endsection
