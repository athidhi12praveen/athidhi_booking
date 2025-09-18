<x-app-layout>
    <div class="mx-5 my-5">
        <div class="container py-6 ">
            <h1 class="text-black fw-bold pb-5">ALL BOOKINGS</h1>
    
                <table class="table-auto w-full border-collapse border border-gray-300">
                    <thead>
                        <tr class="bg-gray-200">
                            <th class="border px-4 py-2">Booking ID</th>
                            <th class="border px-4 py-2">User Name</th>
                                                        <th class="border px-4 py-2">Email</th>

                            <th class="border px-4 py-2">Event Name</th>
                            <th class="border px-4 py-2">Tickets</th>
                            <th class="border px-4 py-2">Total Price</th>
                            <th class="border px-4 py-2">Booking Reference</th>
                            <th class="border px-4 py-2">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $booking)
                            <tr>
                                <td class="border px-4 py-2">{{ $booking->id }}</td>
                                <td class="border px-4 py-2">{{ $booking->user->name }}</td>
                                                                <td class="border px-4 py-2">{{ $booking->user->email }}</td>

                                <td class="border px-4 py-2">{{ $booking->event->name }}</td>
                                <td class="border px-4 py-2">{{ $booking->number_of_tickets }}</td>
                                <td class="border px-4 py-2">{{ $booking->total_price }}</td>
                                <td class="border px-4 py-2">{{ $booking->booking_reference }}</td>
                                <td class="border px-4 py-2">{{ $booking->created_at->format('Y-m-d') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="border px-4 py-2 text-center text-red-500">No bookings found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
        </div>
    </div>
</x-app-layout>
