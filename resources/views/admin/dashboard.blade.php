@extends('admin.maindesign')

@section('show_orders')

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

<table style="border-collapse: collapse; width: 100%; font-family: Arial, sans-serif; margin: 10px 0; border: 2px solid #000000;">

    <thead>
        <tr style="background-color: #000000;">
            <th style="border: 1px solid #000000; padding: 12px; color: #ffffff;">ID</th>
            <th style="border: 1px solid #000000; padding: 12px; color: #ffffff;">Customer Name</th>
            <th style="border: 1px solid #000000; padding: 12px; color: #ffffff;">Food Name</th>
            <th style="border: 1px solid #000000; padding: 12px; color: #ffffff;">Qty</th>
            <th style="border: 1px solid #000000; padding: 12px; color: #ffffff;">Price</th>
            <th style="border: 1px solid #000000; padding: 12px; color: #ffffff;">Order Status</th>
            <th style="border: 1px solid #000000; padding: 12px; color: #ffffff;">Image</th>
            <th style="border: 1px solid #000000; padding: 12px; color: #ffffff;">Action</th>
        </tr>
    </thead>

    <tbody>
        @forelse($orders as $item)
        <tr style="border-bottom: 2px solid #000000; background-color: #ffffff;">

            <td style="border: 1px solid #000000; padding: 8px;">
                {{ $item->id }}
            </td>

            <td style="border: 1px solid #000000; padding: 8px;">
                {{ $item->customer_name }}
            </td>

            <td style="border: 1px solid #000000; padding: 8px;">
                {{ $item->food_name }}
            </td>

            <td style="border: 1px solid #000000; padding: 8px;">
                {{ $item->food_quantity }}
            </td>

            <td style="border: 1px solid #000000; padding: 8px;">
                {{ $item->food_price }}
            </td>

            <td style="border: 1px solid #000000; padding: 8px;">
                <span style="
                    padding:5px 10px;
                    border-radius:5px;
                    color:white;
                    background:
                        {{ $item->order_status == 'Delivered' ? 'green' :
                           ($item->order_status == 'Cancelled' ? 'red' : 'orange') }};
                ">
                    {{ $item->order_status }}
                </span>
            </td>

            <td style="border: 1px solid #000000; padding: 8px;">
                <img src="{{ asset('food_img/'.$item->food_image) }}"
                     width="80"
                     height="80"
                     style="object-fit:cover;">
            </td>

            <td style="border: 1px solid #000000; padding: 8px; text-align:center;">

                <!-- Deliver Button -->
<a href="{{ route('admin.order.deliver', $item->id) }}"
   style="background:green;color:white;padding:6px 10px;text-decoration:none;border-radius:4px;">
   Deliver
</a>

                <!-- Cancel Button -->
<a href="{{ route('admin.order.cancel', $item->id) }}"
   onclick="return confirm('Are you sure you want to cancel this order?')"
   style="background:red;color:white;padding:6px 10px;text-decoration:none;border-radius:4px;">
   Cancel
</a>

            </td>

        </tr>
        @empty
        <tr>
            <td colspan="8" style="text-align:center; padding: 10px;">
                No orders found
            </td>
        </tr>
        @endforelse
    </tbody>
</table>

@endsection
