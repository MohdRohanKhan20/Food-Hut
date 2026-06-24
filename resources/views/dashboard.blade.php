<x-app-layout>
    <x-slot name="header">

        <div class="flex justify-between items-center">

            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Dashboard') }}
            </h2>

            <!-- SIDE BUTTON -->
            <a href="{{ route('customer.orders') }}"
               style="padding:8px 16px;
                      background:#000;
                      color:#fff;
                      border-radius:6px;
                      text-decoration:none;
                      font-size:14px;">
                My Orders
            </a>

        </div>

    </x-slot>

</x-app-layout>
