<x-app-layout>
    <div class="mx-5 my-5">
        <div class="container mx-auto py-5">
            <h1 class="text-3xl font-bold text-gray-800 dark:text-gray-200 pb-5">Update Event</h1>

           @if(session()->has('message')) <div class="alert alert-success"> <button type="button" class="close" data-dismiss="alert" aria-hidden="true">X</button> {{session()->get('message')}} </div> @endif

            <form action="{{ route('admin.update_events', $events->id) }}" method="POST" class="bg-white dark:bg-gray-800 shadow-md rounded px-8 pt-6 pb-8 mb-4 ">
                @csrf

                <div class="mb-4 ms-5 me-5">
                    <label for="name" class="block text-gray-700 dark:text-gray-200 text-sm font-bold mb-2">Event Name</label>
                    <input type="text" name="name" value="{{ $events->name }}" required
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 dark:text-gray-200 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700">
                </div>

                <div class="mb-4 ms-5 me-5">
                    <label for="venue" class="block text-gray-700 dark:text-gray-200 text-sm font-bold mb-2">Venue</label>
                    <input type="text" name="venue" value="{{ $events->venue }}" required
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 dark:text-gray-200 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700">
                </div>

                <div class="mb-4 ms-5 me-5">
                    <label for="event_date" class="block text-gray-700 dark:text-gray-200 text-sm font-bold mb-2">Event Date</label>
                    <input type="date" name="event_date" value="{{ $events->event_date->format('Y-m-d') }}" required min="{{ date('Y-m-d') }}"
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 dark:text-gray-200 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700">
                </div>

                <div class="mb-4 ms-5 me-5">
                    <label for="total_seats" class="block text-gray-700 dark:text-gray-200 text-sm font-bold mb-2">Total Seats</label>
                    <input type="number" name="total_seats" value="{{ $events->total_seats }}" required
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 dark:text-gray-200 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700">
                </div>

                <div class="mb-4 ms-5 me-5">
                    <label for="available_seats" class="block text-gray-700 dark:text-gray-200 text-sm font-bold mb-2">Available Seats</label>
                    <input type="number" name="available_seats" value="{{ $events->available_seats }}" required
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 dark:text-gray-200 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700">
                </div>

                <div class="mb-6 ms-5 me-5">
                    <label for="ticket_price" class="block text-gray-700 dark:text-gray-200 text-sm font-bold mb-2">Ticket Price</label>
                    <input type="text" name="ticket_price" value="{{ $events->ticket_price }}" required
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 dark:text-gray-200 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700">
                </div>

                <div class="flex items-center justify-between ms-5 me-5">
                    <input type="submit" value="Update Event" class="btn btn-primary w-100 mb-5">
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
