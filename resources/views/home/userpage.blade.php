
             <x-app-layout>
<!DOCTYPE html>
<html>
   <head>
      <!-- Basic -->
      <meta charset="utf-8" />
      <meta http-equiv="X-UA-Compatible" content="IE=edge" />
      <!-- Mobile Metas -->
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
      <!-- Site Metas -->
      <meta name="keywords" content="" />
      <meta name="description" content="" />
      <meta name="author" content="" />
      <link rel="shortcut icon" href="images/favicon.png" type="">
      <title>Famms - Fashion HTML Template</title>
      <!-- bootstrap core css -->
      <link rel="stylesheet" type="text/css" href="home/css/bootstrap.css" />
      <!-- font awesome style -->
      <link href="home/css/font-awesome.min.css" rel="stylesheet" />
      <!-- Custom styles for this template -->
      <link href="home/css/style.css" rel="stylesheet" />
      <!-- responsive style -->
      <link href="home/css/responsive.css" rel="stylesheet" />
   </head>
   <body>

     
     
      
      <!-- product section -->
      <section class="product_section layout_padding">
         <div class="container">
            <div class="heading_container heading_center">
               <h2>
                  Our <span>events</span>
               </h2>
            </div>
            <div class="row">
                           @forelse($events as $event)
    <div class="col-sm-6 col-md-4 col-lg-4">
        <div class="box">
            <div class="option_container">
                <div class="options">
                    @if(Auth::check() && Auth::user()->role !== 'admin')
                        <form action="{{ url('book_now', $event->id) }}" method="post">
                            @csrf
                            <div class="row">
                                <div class="col-md-4">
                                    <input type="number" name="number_of_tickets" min="1" max="{{ $event->available_seats }}" required>
                                </div>
                                <div class="col-md-4">
                                    <input type="submit" value="Book Now">
                                </div>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
            
            <div class="detail-box">
                <h5>Name : {{ $event->name }}</h5>
                <p>Venue : {{ $event->venue }}</p>
                <p>Total Seat : {{ $event->total_seats }}</p>
                <p>Available Seat : {{ $event->available_seats }}</p>
                <p>Event date : {{ $event->event_date->format('Y-m-d') }}</p>
                <p>Ticket Price : {{ $event->ticket_price }}</p>
            </div>
        </div>
    </div>
@empty
    <div>
        <h1 colspan="6" class="text-center text-red-500">No events found</h1>
    </div>
@endforelse

               
               
               
            </div>
            
         </div>
      </section>
      
     
      
      <!-- footer end -->
      <div class="cpy_">
         <p class="mx-auto">© 2021 All Rights Reserved By <a href="https://html.design/">Free Html Templates</a><br>
         
            Distributed By <a href="https://themewagon.com/" target="_blank">ThemeWagon</a>
         
         </p>

      </div>

      <!-- jQery -->
      <script src="home/js/jquery-3.4.1.min.js"></script>
      <!-- popper js -->
      <script src="home/js/popper.min.js"></script>
      <!-- bootstrap js -->
      <script src="home/js/bootstrap.js"></script>
      <!-- custom js -->
      <script src="home/js/custom.js"></script>
   </body>

</html>
                        </x-app-layout>
