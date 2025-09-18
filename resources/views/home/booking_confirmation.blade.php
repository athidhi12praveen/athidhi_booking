                        <x-app-layout>
<div class="mx-5 my-5">
        <div class="container py-6 ">
            <h1 class="text-black fw-bold pb-5">MY BOOKINGS</h1>

@if($bookings->isEmpty())
    <p>No bookings yet.</p>
@else
    <table class="table-auto w-full border-collapse border border-gray-300">
        <thead>
            <tr class="bg-gray-200">
                <th class="border px-4 py-2">Booking Ref</th>
                <th class="border px-4 py-2">Event Name</th>
                <th class="border px-4 py-2">Tickets</th>
                <th class="border px-4 py-2">Total Price</th>
                <th class="border px-4 py-2">Booked At</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bookings as $booking)
                <tr>
                    <td class="border px-4 py-2">{{ $booking->booking_reference }}</td>
                    <td class="border px-4 py-2">{{ $booking->event->name }}</td>
                    <td class="border px-4 py-2">{{ $booking->number_of_tickets }}</td>
                    <td class="border px-4 py-2">${{ $booking->total_price }}</td>
                    <td class="border px-4 py-2">{{ $booking->created_at->format('d-m-Y H:i') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif
        </div>
</div>
                        </x-app-layout>
