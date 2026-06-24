@extends('admin.maindesign')

<base href="/public">

@section('update_food')

<div style="background:#000; min-height:100vh; padding:40px;">

    <div style="max-width:600px; margin:0 auto; background:#111; padding:25px; border-radius:10px;">

        <!-- SUCCESS MESSAGE -->
        @if(session('success'))
            <div style="background:#28a745;color:white;padding:10px;border-radius:5px;margin-bottom:15px;">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('admin.postupdatefood', $food->id) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- FOOD NAME -->
            <div style="margin-bottom:15px;">
                <label style="color:white;">Food Name</label>
                <input type="text" name="food_name"
                    value="{{ $food->food_name }}"
                    style="width:100%; padding:10px; background:#fff; border:none; border-radius:5px;">
            </div>

            <!-- DESCRIPTION -->
            <div style="margin-bottom:15px;">
                <label style="color:white;">Description</label>
                <textarea name="food_details"
                    style="width:100%; padding:10px; background:#fff; border:none; border-radius:5px; min-height:100px;">{{ $food->food_details }}</textarea>
            </div>

            <!-- PRICE -->
            <div style="margin-bottom:15px;">
                <label style="color:white;">Price</label>
                <input type="number" name="food_price"
                    value="{{ $food->food_price }}"
                    style="width:100%; padding:10px; background:#fff; border:none; border-radius:5px;">
            </div>

            <!-- CURRENT IMAGE -->
            <div style="margin-bottom:15px;">
                <label style="color:white;">Current Image</label><br>
                <img src="{{ asset('food_img/'.$food->food_image) }}"
                     width="120" height="120"
                     style="object-fit:cover;border:2px solid white;border-radius:5px;">
            </div>

            <!-- NEW IMAGE -->
            <div style="margin-bottom:15px;">
                <label style="color:white;">Change Image</label>
                <input type="file" name="food_image"
                    style="width:100%; padding:10px; background:#fff; border:none; border-radius:5px;">
            </div>

            <!-- BUTTON -->
            <button type="submit"
                style="width:100%; padding:12px; background:#fff; color:#000; font-weight:bold; border:none; border-radius:5px;">
                Update Food
            </button>

        </form>

    </div>
</div>

@endsection
