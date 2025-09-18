<x-app-layout>
    <div class="mx-5 my-5">
        <div class="container mx-auto py-5">
            <h1 class="text-black fw-bold pb-5">ADD EVENT</h1>

           @if(session()->has('message')) <div class="alert alert-success"> <button type="button" class="close" data-dismiss="alert" aria-hidden="true">X</button> {{session()->get('message')}} </div> @endif

            <form action="{{ route('admin.add_event') }}" method="POST" class="bg-white dark:bg-gray-800 shadow-md rounded px-8 pt-6 pb-8 mb-4">
                @csrf

                <div class="mb-4 ms-5 me-5">
                    <label class="block text-gray-700 dark:text-gray-200 text-sm font-bold mb-2">Event Name</label>
                    <input type="text" name="name" placeholder="Event name" required
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 dark:text-gray-200 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700">
                </div>

                <div class="mb-4 ms-5 me-5">
                    <label class="block text-gray-700 dark:text-gray-200 text-sm font-bold mb-2">Venue</label>
                    <input type="text" name="venue" placeholder="Venue" required
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 dark:text-gray-200 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700">
                </div>

                <div class="mb-4 me-5 ms-5">
                    <label class="block text-gray-700 dark:text-gray-200 text-sm font-bold mb-2">Event Date</label>
                    <input type="date" name="event_date" required min="{{ date('Y-m-d') }}"
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 dark:text-gray-200 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700">
                </div>

                <div class="mb-4 ms-5 me-5">
                    <label class="block text-gray-700 dark:text-gray-200 text-sm font-bold mb-2">Total Seats</label>
                    <input type="number" name="total_seats" placeholder="Total Seats" required
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 dark:text-gray-200 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700">
                </div>

                <div class="mb-4 ms-5 me-5">
                    <label class="block text-gray-700 dark:text-gray-200 text-sm font-bold mb-2">Available Seats</label>
                    <input type="number" name="available_seats" placeholder="Available Seats" required
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 dark:text-gray-200 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700">
                </div>

                <div class="mb-6 ms-5 me-5">
                    <label class="block text-gray-700 dark:text-gray-200 text-sm font-bold mb-2">Ticket Price</label>
                    <input type="number" step="1.00" name="ticket_price" placeholder="Ticket Price" required
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 dark:text-gray-200 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700">
                </div>

                <div class="flex items-center justify-between ms-5 me-5">
                   <input type="submit" value="Add Event" class="btn btn-primary w-100 mb-5">
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
