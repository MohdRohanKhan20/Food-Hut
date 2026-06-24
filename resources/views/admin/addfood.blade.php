@extends('admin.maindesign')

@section('addfood')

<div style="background:#000; min-height:100vh; padding:40px;">

    <div style="max-width:600px; margin:0 auto; background:#111; padding:25px; border-radius:10px;">

        <!-- SUCCESS MESSAGE -->
        @if(session('success'))
            <div style="background:#28a745;color:white;padding:10px;border-radius:5px;margin-bottom:15px;">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('admin.postaddfood') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- FOOD NAME -->
            <div style="margin-bottom:15px;">
                <label style="color:white;">Food Title</label>
                <input type="text" name="food_name"
                    placeholder="Enter food title"
                    style="width:100%;padding:10px;background:#fff;border:none;border-radius:5px;">
            </div>

            <!-- DESCRIPTION -->
            <div style="margin-bottom:15px;">
                <label style="color:white;">Description</label>
                <textarea name="food_details"
                    placeholder="Enter description"
                    style="width:100%;padding:10px;background:#fff;border:none;border-radius:5px;min-height:120px;"></textarea>
            </div>

            <!-- PRICE -->
            <div style="margin-bottom:15px;">
                <label style="color:white;">Price ($)</label>
                <input type="number" name="food_price"
                    placeholder="Enter price"
                    style="width:100%;padding:10px;background:#fff;border:none;border-radius:5px;">
            </div>

            <!-- IMAGE -->
            <div style="margin-bottom:15px;">
                <label style="color:white;">Food Image</label>
                <input type="file" name="food_image"
                    style="width:100%;padding:10px;background:#fff;border:none;border-radius:5px;">
            </div>

            <!-- BUTTON -->
            <button type="submit"
                style="width:100%;padding:12px;background:#fff;color:#000;font-weight:bold;border:none;border-radius:5px;">
                Add Food
            </button>

        </form>

    </div>
</div>

@endsection
