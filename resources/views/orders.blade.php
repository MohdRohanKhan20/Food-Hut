<x-app-layout>

<div class="p-8">

    <div class="flex items-center justify-between mb-8">
        <h2 class="text-3xl font-extrabold text-gray-800 tracking-tight">📦 My Orders</h2>
        <span class="bg-blue-600 text-white text-sm font-bold px-4 py-2 rounded-full shadow-lg">
            Total: {{ $orders->count() }} Orders
        </span>
    </div>

    <div class="overflow-x-auto rounded-xl shadow-2xl border-2 border-gray-300">
        <table class="w-full">
            <thead>
                <tr style="background-color: #000000 !important;">
                    <th style="background-color: #000000 !important; color: #ffffff !important; padding: 16px; text-align: left; font-size: 18px; font-weight: 900; text-transform: uppercase; letter-spacing: 1px; border-right: 2px solid #4a4a4a;">
                        🍽️ Food
                    </th>
                    <th style="background-color: #000000 !important; color: #ffffff !important; padding: 16px; text-align: center; font-size: 18px; font-weight: 900; text-transform: uppercase; letter-spacing: 1px; border-right: 2px solid #4a4a4a;">
                        🔢 Qty
                    </th>
                    <th style="background-color: #000000 !important; color: #ffffff !important; padding: 16px; text-align: center; font-size: 18px; font-weight: 900; text-transform: uppercase; letter-spacing: 1px; border-right: 2px solid #4a4a4a;">
                        💰 Price
                    </th>
                    <th style="background-color: #000000 !important; color: #ffffff !important; padding: 16px; text-align: center; font-size: 18px; font-weight: 900; text-transform: uppercase; letter-spacing: 1px;">
                        📊 Status
                    </th>
                </tr>
            </thead>

            <tbody>
                @foreach($orders as $order)
                <tr class="border-b-2 border-gray-200 hover:bg-gray-50 transition-all duration-200">
                    <td class="p-4 text-base font-bold text-gray-800 border-r border-gray-200">
                        {{ $order->food_name }}
                    </td>
                    <td class="p-4 text-center text-base font-bold border-r border-gray-200">
                        <span style="background-color: #1a56db; color: #ffffff; padding: 8px 16px; border-radius: 9999px; font-weight: 900; display: inline-block; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">
                            {{ $order->food_quantity }}
                        </span>
                    </td>
                    <td class="p-4 text-center text-base font-bold text-green-600 border-r border-gray-200">
                        ${{ number_format($order->food_price, 2) }}
                    </td>
                    <td class="p-4 text-center">
                        @php
                            $status = $order->order_status ?? 'Pending';
                            $statusColors = [
                                'Pending' => '#eab308',
                                'Processing' => '#3b82f6',
                                'Completed' => '#22c55e',
                                'Cancelled' => '#ef4444',
                            ];
                            $color = $statusColors[$status] ?? '#6b7280';
                        @endphp
                        <span style="background-color: {{ $color }}; color: #ffffff; padding: 8px 20px; border-radius: 9999px; font-weight: 900; font-size: 14px; text-transform: uppercase; letter-spacing: 1px; display: inline-block; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">
                            {{ $status }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($orders->isEmpty())
    <div class="text-center py-12">
        <p class="text-2xl font-bold text-gray-400">🛒 No orders yet</p>
        <p class="text-gray-500 mt-2">Start ordering your favorite food now!</p>
    </div>
    @endif

</div>

</x-app-layout>
