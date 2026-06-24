@extends('admin.maindesign')

@section('show_bookings')

@if(session('success'))
    <div class="mb-4 bg-light border border-secondary text-dark px-4 py-3 rounded"
         style="background-color: #f8f9fa !important; border-color: #6c757d !important; color: #212529 !important;">
        {{ session('success') }}
    </div>
@endif

@if(session('danger'))
    <div class="mb-4 bg-light border border-danger text-dark px-4 py-3 rounded">
        {{ session('danger') }}
    </div>
@endif

<table style="border-collapse: collapse; width: 100%; font-family: Arial, sans-serif; margin: 10px 0; border: 2px solid #000000;">

    <thead>
        <tr style="background-color: #000000;">
            <th style="border: 1px solid #000000; padding: 12px; color: #ffffff;">ID</th>
            <th style="border: 1px solid #000000; padding: 12px; color: #ffffff;">Email</th>
            <th style="border: 1px solid #000000; padding: 12px; color: #ffffff;">Guests</th>
            <th style="border: 1px solid #000000; padding: 12px; color: #ffffff;">Time</th>
            <th style="border: 1px solid #000000; padding: 12px; color: #ffffff;">Date</th>
            <th style="border: 1px solid #000000; padding: 12px; color: #ffffff;">Action</th>
        </tr>
    </thead>

    <tbody>
        @forelse($bookings as $item)
        <tr style="border-bottom: 2px solid #000000; background-color: #ffffff;">

            <td style="border: 1px solid #000000; padding: 8px;">
                {{ $item->id }}
            </td>

            <td style="border: 1px solid #000000; padding: 8px;">
                {{ $item->email }}
            </td>

            <td style="border: 1px solid #000000; padding: 8px;">
                {{ $item->number_of_guests }}
            </td>

            <td style="border: 1px solid #000000; padding: 8px;">
                {{ $item->time }}
            </td>

            <td style="border: 1px solid #000000; padding: 8px;">
                {{ $item->date }}
            </td>

            <td style="border: 1px solid #000000; padding: 8px; text-align:center;">

                <a href="{{ route('admin.cancelbooking', $item->id) }}"
                   onclick="return confirm('Are you sure you want to cancel this booking?')"
                   style="background:red;color:white;padding:6px 10px;text-decoration:none;border-radius:4px;">
                    Cancel
                </a>

            </td>

        </tr>
        @empty
        <tr>
            <td colspan="6" style="text-align:center; padding:10px;">
                No bookings found
            </td>
        </tr>
        @endforelse
    </tbody>
</table>

@endsection
