<x-app-layout>
   <div class="container my-4">
    <div class="row g-4">
        <!-- Total Events -->
        <div class="col-md-6">
            <div class="card text-white bg-success h-100">
                <div class="card-body text-center">
                    <h5 class="card-title">Total Events</h5>
                    <h2 class="card-text">{{ $totalEvents }}</h2>
                </div>
            </div>
        </div>

        <!-- Total Bookings -->
        <div class="col-md-6">
            <div class="card text-white bg-warning h-100">
                <div class="card-body text-center">
                    <h5 class="card-title">Your Bookings</h5>
                    <h2 class="card-text">{{ $totalBookings }}</h2>
                </div>
            </div>
        </div>
    </div>
</div>

</x-app-layout>
