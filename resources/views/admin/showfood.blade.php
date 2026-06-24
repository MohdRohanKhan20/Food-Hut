@extends('admin.maindesign')
 @if(session('danger'))
            <div class="mb-4 bg-light border border-secondary text-dark px-4 py-3 rounded" style="background-color: #f8f9fa !important; border-color: #6c757d !important; color: #212529 !important;">
                {{ session('success') }}
            </div>
        @endif

@section('show_food')
<table style="border-collapse: collapse; width: 100%; font-family: Arial, sans-serif; margin: 10px 0; border: 2px solid #000000;">
    <thead>
        <tr style="background-color: #000000;">
            <th style="border: 1px solid #000000; padding: 12px; color: #ffffff;">Food Name</th>
            <th style="border: 1px solid #000000; padding: 12px; color: #ffffff;">Food Description</th>
            <th style="border: 1px solid #000000; padding: 12px; color: #ffffff;">Food Image</th>
            <th style="border: 1px solid #000000; padding: 12px; color: #ffffff;">Food Price</th>
            <th style="border: 1px solid #000000; padding: 12px; color: #ffffff;">Actions</th>
        </tr>
    </thead>

    <tbody>
        @foreach($foods as $item)
        <tr style="border-bottom: 2px solid #000000; background-color: #ffffff;">
            <td style="border: 1px solid #000000; padding: 8px;">
                {{ $item->food_name }}
            </td>

            <td style="border: 1px solid #000000; padding: 8px;">
                {{ $item->food_details }}
            </td>

            <td style="border: 1px solid #000000; padding: 8px;">
                <img src="{{ asset('food_img/'.$item->food_image) }}"
                     width="80"
                     height="80"
                     style="object-fit:cover;">
            </td>

            <td style="border: 1px solid #000000; padding: 8px;">
                {{ $item->food_price }}
            </td>

            <td style="border: 1px solid #000000; padding: 8px; text-align: center; white-space: nowrap;">
                <a href="{{ route('admin.updatefood', $item->id) }}"
   style="background:green;color:white;padding:6px 12px;text-decoration:none;border-radius:4px;">
   Update
</a>

                <a href="{{ route('admin.deletefood', $item->id) }}"
   onclick="return confirm('Are you sure')"
   style="display: inline-block; padding: 6px 12px; background-color: #ff0000; color: white; text-decoration: none; border-radius: 4px; font-weight: bold; margin-right: 5px;">
   Delete
</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
