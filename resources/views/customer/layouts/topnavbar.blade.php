    <div class="container-fluid px-5 py-4 d-none d-lg-block bg-amber-800">
        <div class="row gx-0 align-items-center text-center">
            <div class="col-md-4 col-lg-3 text-center text-lg-start">
                <div class="d-inline-flex align-items-center">
                    <a href="{{ route('userHome') }}" class="navbar-brand p-0">
                        <h1 class="display-5 text-primary m-0"><i
                                class="fas fa-shopping-bag text-secondary me-2"></i>Electro</h1>
                        <!-- <img src="img/logo.png" alt="Logo"> -->
                    </a>
                </div>
            </div>
            <div class="col-md-4 col-lg-6 text-center">
                <form action="{{ route('userHome') }}" method="get">
                    @csrf
                    <div class="position-relative ps-4">
                        <div class="d-flex border rounded-pill">
                            <input class="form-control border-0 rounded-pill w-100 py-3" name="search" type="text"
                                data-bs-target="#dropdownToggle123" placeholder="Search by product or category name">
                            <select name="category_id" class="form-select text-dark border-0 border-start rounded-0 p-3"
                                style="width: 200px;">
                                <option value="{{ $categories }}">All Categories</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn btn-primary rounded-pill py-3 px-5" style="border: 0;"><i
                                    class="fas fa-search"></i></button>
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-md-4 col-lg-3 text-center text-lg-end">
                <div class="d-inline-flex align-items-center">
                        <a href="{{ route('wishlist') }}"
                            class="d-flex align-items-center justify-content-center me-2"><span
                            class="rounded-circle btn-md-square fs-4 border"><i class="fas fa-heart m-5 text-danger"></i></span></a>

                    <a href="{{ route('cart') }}"
                        class="text-muted d-flex align-items-center justify-content-center"><span
                            class="rounded-circle btn-md-square border"><i class="fas fa-shopping-cart"></i></span>
                        <span class="text-dark ms-2">${{ $total }}</span></a>
                </div>
            </div>
        </div>
    </div>
