                        <x-app-layout>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="mx-5 my-5">
        <div class="container py-6 ">
            <h1 class="text-black fw-bold pb-5">SHOW EVENT</h1>
            @if(session()->has('message'))
            <div class="alert alert-success">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">X</button>
                {{session()->get('message')}}
            </div>
            @endif
                    <table class="table-auto w-full border-collapse border border-gray-300">
              <thead>
                            <tr class="bg-gray-200">
                                  <th class="border px-4 py-2">Name</th>
                      <th class="border px-4 py-2">Venue</th>
                      <th class="border px-4 py-2">Date</th>
                      <th class="border px-4 py-2">Total seat</th>
                      <th class="border px-4 py-2">Available seat</th>
                      <th class="border px-4 py-2">Ticket Price</th>
                                      <th class="border px-4 py-2">Edit</th>
                                      <th class="border px-4 py-2">Delete</th>
    
                </tr>
              </thead>
               @forelse($events as $event)
                <tr>
                    <td class="border px-4 py-2">{{ $event->name }}</td>
                    <td class="border px-4 py-2">{{ $event->venue }}</td>
                    <td class="border px-4 py-2">{{ $event->event_date->format('Y-m-d') }}</td>
                    <td class="border px-4 py-2">{{ $event->total_seats }}</td>
                    <td class="border px-4 py-2">{{ $event->available_seats }}</td>
                    <td class="border px-4 py-2">{{ $event->ticket_price }}</td>
                    <td class="border px-4 py-2"><a href="{{route('admin.update_event',$event->id)}}" class="btn btn-primary">Edit</a></td>
    <td class="border px-4 py-2">
        <a href="{{ route('admin.delete_event', $event->id) }}" 
           class="btn btn-danger"
           onclick="return confirm('Are you sure you want to delete this event?')">
           Delete
        </a>
    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-red-500">No events found</td>
                </tr>
            @endforelse
    
            </table>
        </div>
    </div>
</body>
</html>
                        </x-app-layout>
