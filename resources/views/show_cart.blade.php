@extends('main')

@section('home')

<div class="container mt-5">

    <h2 class="text-white mb-4">My Cart</h2>
 @if(session('order'))
    <div id="success-message"
         class="alert alert-success text-center mb-4">
        {{ session('order') }}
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
    <table class="table table-bordered table-dark">

        <thead>
            <tr>
                <th>Image</th>
                <th>Food Name</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>

            @php
                $total = 0;
            @endphp

            @foreach($carts as $cart)

            @php
                $total += $cart->food_price * $cart->food_quantity;
            @endphp

            <tr>
                <td>
                    <img src="{{ asset('food_img/'.$cart->food_image) }}"
                         class="img-thumbnail"
                         style="width:80px; height:80px; object-fit:cover;">
                </td>

                <td>{{ $cart->food_name }}</td>

                <td>{{ $cart->food_quantity }}</td>

                <td>Rs. {{ $cart->food_price }}</td>

                <td>
                    <a href="{{ route('delete.cart',$cart->id) }}"
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Are you sure you want to remove this item?')">
                        Remove
                    </a>
                </td>
            </tr>

            @endforeach

            <tr>
                <td colspan="3" class="text-end">
                    <strong>Total Price:</strong>
                </td>

                <td colspan="2">
                    <strong>Rs. {{ $total }}</strong>
                </td>
            </tr>

        </tbody>

    </table>
<div class="text-end mt-3">
    <form action="{{ route('cart.confirm') }}" method="POST">
        @csrf

        <input type="submit" value="Checkout" class="btn btn-success">
    </form>
</div>
</div>

@endsection
