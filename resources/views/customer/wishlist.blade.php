@section('title', 'My Wishlist')
@include('customer.layouts.head')
@include('customer.layouts.topnavbar')

<div class="container py-5">
    <h2 class="mb-4 text-center fw-bold text-uppercase">❤️ My Wishlist</h2>
    @if($wishlistItems->isEmpty())
    <div class="text-center mt-5">
        <h5 class="text-muted">Your wishlist is empty.</h5>
        <a href="{{ route('userHome') }}" class="btn btn-primary mt-3">Browse Products</a>
    </div>
    @else
    <div class="row row-cols-1 row-cols-md-3 g-4">
        @foreach ($wishlistItems as $wishlistItem)
            @php $product = $wishlistItem->product; @endphp
            <div class="col">
                <div class="card h-100 shadow-sm border-0">
                    <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}"
                        style="height: 230px; object-fit: cover;">

                    <div class="card-body">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="card-text text-muted mb-1">{{ Str::limit($product->description, 60) }}</p>
                        <span class="fw-bold text-success d-block mb-2">{{ $product->price }} EGP</span>
                    </div>

                    <div class="card-footer bg-white border-0 d-flex justify-content-between align-items-center">
                        <form action="{{ route('deleteWishlist', $product->id) }}" method="POST" class="m-0">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                <i class="fa-solid fa-trash"></i> Remove
                            </button>
                        </form>

                        <form action="{{ route('addCart', $product->id) }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-outline-primary btn-sm">
                                <i class="fa-solid fa-cart-plus"></i> Add to Cart
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    @endif

</div>



<!-- Copyright Start -->
<div class="container-fluid copyright py-4 fixed-bottom">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-md-6 text-center text-md-start mb-md-0">
                <span class="text-white"><a href="#" class="border-bottom text-white"><i
                            class="fas fa-copyright text-light me-2"></i>Your Site Name</a>, All right
                    reserved.</span>
            </div>
            <div class="col-md-6 text-center text-md-end text-white">

                <!--/*** This template is free as long as you keep the below author’s credit link/attribution link/backlink. ***/-->
                <!--/*** If you'd like to use the template without the below author’s credit link/attribution link/backlink, ***/-->
                <!--/*** you can purchase the Credit Removal License from "https://htmlcodex.com/credit-removal". ***/-->
                Designed By <a class="border-bottom text-white" href="https://htmlcodex.com">HTML Codex</a>.
                Distributed By <a class="border-bottom text-white" href="https://themewagon.com">ThemeWagon</a>
            </div>
        </div>
    </div>
</div>
<!-- Copyright End -->


<!-- Back to Top -->
<a href="#" class="btn btn-primary btn-lg-square back-to-top-wishlist"><i class="fa fa-arrow-up"></i></a>


<!-- JavaScript Libraries -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('customer/') }}/lib/wow/wow.min.js"></script>
<script src="{{ asset('customer/') }}/lib/owlcarousel/owl.carousel.min.js"></script>


<!-- Template Javascript -->
<script src="{{ asset('customer/') }}/js/main.js"></script>
</body>

</html>
