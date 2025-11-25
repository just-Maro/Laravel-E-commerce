@section('title', 'Checkout')
@include('customer.layouts.head')
@include('customer.layouts.topnavbar')
<!-- Checkout Page Start -->
<div class="container-fluid bg-light overflow-hidden py-5">
    <div class="container py-5">
        <div class="row g-5">
            <!-- Billing Details -->
            {{-- <div class="col-md-12 col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                <h1 class="mb-4">Billing details</h1>
                <form action="#" method="POST" id="checkout-form">
                    @csrf
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label for="first_name" class="form-label">First Name *</label>
                            <input type="text" class="form-control" id="first_name" name="first_name" required>
                        </div>
                        <div class="col-md-6">
                            <label for="last_name" class="form-label">Last Name *</label>
                            <input type="text" class="form-control" id="last_name" name="last_name" required>
                        </div>
                        <div class="col-md-12">
                            <label for="company_name" class="form-label">Company Name (optional)</label>
                            <input type="text" class="form-control" id="company_name" name="company_name">
                        </div>
                        <div class="col-md-12">
                            <label for="address" class="form-label">Address *</label>
                            <textarea class="form-control" id="address" name="address" rows="3" required></textarea>
                        </div>
                        <div class="col-md-6">
                            <label for="town_city" class="form-label">Town/City *</label>
                            <input type="text" class="form-control" id="town_city" name="town_city" required>
                        </div>
                        <div class="col-md-6">
                            <label for="country" class="form-label">Country *</label>
                            <input type="text" class="form-control" id="country" name="country" required>
                        </div>
                        <div class="col-md-6">
                            <label for="postcode_zip" class="form-label">Postcode/ZIP *</label>
                            <input type="text" class="form-control" id="postcode_zip" name="postcode_zip" required>
                        </div>
                        <div class="col-md-6">
                            <label for="mobile" class="form-label">Mobile *</label>
                            <input type="tel" class="form-control" id="mobile" name="mobile" required>
                        </div>
                        <div class="col-md-12">
                            <label for="email" class="form-label">Email Address *</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="col-md-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="create_account" name="create_account">
                                <label class="form-check-label" for="create_account">
                                    Create an account?
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="ship_to_different_address" name="ship_to_different_address">
                                <label class="form-check-label" for="ship_to_different_address">
                                    Ship to a different address?
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label for="order_notes" class="form-label">Order Notes (optional)</label>
                            <textarea class="form-control" id="order_notes" name="order_notes" rows="3" placeholder="Notes about your order, e.g. special notes for delivery."></textarea>
                        </div>
                    </div>
                </form>
            </div> --}}

            <!-- Order Summary -->
            <div class="col-md-12 col-lg-12 wow fadeInUp" data-wow-delay="0.5s">
                <div class="bg-white p-4">
                    <h4 class="mb-4">Order Summary</h4>
                    <!-- Cart Items -->
                    <div class="mb-4">
                        @foreach ($cart->items as $item)
                            <div class="d-flex justify-content-between mb-2">
                                <span>{{ $item->product->name }} x {{ $item->quantity }}</span>
                                <span>${{ number_format($item->price, 2) }}</span>
                            </div>
                        @endforeach
                    </div>

                    <hr>

                    <!-- Total -->
                    <div class="d-flex justify-content-between mb-4">
                        <strong>Total</strong>
                        <strong id="total">${{ number_format($total, 2) }}</strong>
                    </div>

                    <!-- Payment Methods -->
                    <div class="mb-4">
                        <h6>Payment Method</h6>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="payment_method"
                                id="direct_bank_transfer" value="direct_bank_transfer" checked>
                            <label class="form-check-label" for="direct_bank_transfer">
                                Direct Bank Transfer
                            </label>
                            <div class="mt-2 small text-muted">
                                Make your payment directly into our bank account. Please use your Order ID as the
                                payment reference.
                            </div>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="payment_method" id="check_payments"
                                value="check_payments">
                            <label class="form-check-label" for="check_payments">
                                Check Payments
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="payment_method" id="cash_on_delivery"
                                value="cash_on_delivery">
                            <label class="form-check-label" for="cash_on_delivery">
                                Cash on Delivery
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="payment_method" id="paypal"
                                value="paypal">
                            <label class="form-check-label" for="paypal">
                                PayPal
                            </label>
                        </div>
                    </div>
                    <!-- Place Order Button -->
                    <form action="{{ route('createOrders') }}" method="post">
                        @csrf
                        <button type="submit" class="btn btn-primary w-100 py-3">
                            Place Order
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Checkout Page End -->

<!-- JavaScript Libraries -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js">
    < /> <
    script src = "{{ asset('customer/') }}/lib/wow/wow.min.js" >
</script>
<script src="{{ asset('customer/') }}/lib/owlcarousel/owl.carousel.min.js"></script>

<!-- Template Javascript -->
<script src="{{ asset('customer/') }}/js/main.js"></script>
