@extends('main')

@section('home')

<div class="container">
        @if(session('success'))
    <div id="success-message"
         class="alert alert-success text-center mb-4">
        {{ session('success') }}
    </div>

    <script>
        setTimeout(function() {
            let message = document.getElementById('success-message');

            if (message) {
                message.style.transition = "opacity 0.5s";
                message.style.opacity = "0";

                setTimeout(function() {
                    message.remove();
                }, 500);
            }
        }, 7000); // 3 seconds
    </script>
@endif

    <div class="row">

        @foreach($foods as $food)

        <div class="col-md-4 d-flex">

            <div class="card bg-transparent border my-3 w-100 d-flex flex-column"
                 style="min-height: 420px;">

                <!-- FIXED IMAGE HEIGHT -->
                <img src="{{ asset('food_img/'.$food->food_image) }}"
                     alt="{{ $food->food_name }}"
                     style="height:200px; object-fit:cover;"
                     class="card-img-top">

                <div class="card-body text-center d-flex flex-column">

                    <h4 class="text-warning">
                        Rs. {{ $food->food_price }}
                    </h4>

                    <h5 class="pt-2 pb-2 text-white">
                        {{ $food->food_name }}
                    </h5>

                    <p class="text-white" style="flex-grow:1;">
                        {{ $food->food_details }}
                    </p>
<form action="{{ route('addtocart') }}" method="POST">
    @csrf

    <input type="hidden" name="food_id" value="{{ $food->id }}">

    <div class="form-group mb-2">
        <label class="text-white">Quantity:</label>

        <input type="number"
               name="quantity"
               value="1"
               min="1"
               class="form-control"
               style="background-color: rgba(255,255,255,0.1); color: white;">
    </div>

    <button type="submit" class="btn btn-success w-100">
        <i class="fas fa-shopping-cart"></i>
        Add to Cart
    </button>
</form>

                </div>

            </div>

        </div>

        @endforeach

    </div>
</div>

@endsection
