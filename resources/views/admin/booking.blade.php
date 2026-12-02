<!DOCTYPE html>
<html>
  <head>
    <base href="{{ asset('/') }}">
    @include('admin.css')

    <style type="text/css">
      .page-content {
        background-color: #22252a;
        min-height: 100vh;
        padding-top: 25px;
        padding-bottom: 50px;
      }

      .bookings_heading {
        font-size: 28px;
        font-weight: 700;
        color: #ffffff;
        margin-bottom: 22px;
      }

      .table_deg {
        border: 1px solid #3c4047;
        margin: 0 auto;
        width: 100%;
        text-align: center;
        background-color: #2d3035;
        color: #f1f5f9;
        border-collapse: collapse;
      }

      .th_deg {
        background-color: #db6574;
        color: #ffffff;
        padding: 12px 8px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        border: 1px solid #3c4047;
      }

      .table_deg tr {
        border-bottom: 1px solid #3c4047;
        transition: background-color 0.15s ease;
      }

      .table_deg tbody tr:hover {
        background-color: #34383e;
      }

      .table_deg td {
        padding: 10px 8px;
        vertical-align: middle;
        font-size: 13px;
        border: 1px solid #3c4047;
      }

      .room_thumb {
        width: 110px;
        height: 75px;
        object-fit: cover;
        border-radius: 6px;
        display: inline-block;
      }

      .status_badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-transform: capitalize;
      }

      .status_waiting {
        background-color: rgba(250, 204, 21, 0.18);
        color: #facc15;
        border: 1px solid rgba(250, 204, 21, 0.45);
      }

      .status_approved {
        background-color: rgba(56, 189, 248, 0.18);
        color: #38bdf8;
        border: 1px solid rgba(56, 189, 248, 0.45);
      }

      .status_rejected {
        background-color: rgba(239, 68, 68, 0.18);
        color: #f87171;
        border: 1px solid rgba(239, 68, 68, 0.45);
      }

      .action_btn_wrap {
        padding-bottom: 6px;
      }
    </style>
  </head>
  <body>
    @include('admin.header')

    <div class="d-flex align-items-stretch">
      <!-- Sidebar Navigation-->
      @include('admin.sidebar')
      <!-- Sidebar Navigation end-->

      <div class="page-content">
        <div class="page-header">
          <div class="container-fluid">
            <h1 class="bookings_heading">Bookings</h1>

            <div class="table-responsive">
              <table class="table_deg">
                <thead>
                  <tr>
                    <th class="th_deg">Room ID</th>
                    <th class="th_deg">Customer Name</th>
                    <th class="th_deg">Email</th>
                    <th class="th_deg">Phone</th>
                    <th class="th_deg">Arrival Date</th>
                    <th class="th_deg">Leaving Date</th>
                    <th class="th_deg">Status</th>
                    <th class="th_deg">Room Title</th>
                    <th class="th_deg">Price</th>
                    <th class="th_deg">Image</th>
                    <th class="th_deg">Delete</th>
                    <th class="th_deg">Status Update</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($data as $booking)
                    <tr>
                      <td>{{ $booking->room_id }}</td>
                      <td>{{ $booking->name }}</td>
                      <td>{{ $booking->email }}</td>
                      <td>{{ $booking->phone }}</td>
                      <td>{{ $booking->start_date }}</td>
                      <td>{{ $booking->end_date }}</td>
                      <td>
                        @if($booking->status === 'approved')
                          <span class="status_badge status_approved">{{ $booking->status }}</span>
                        @elseif($booking->status === 'rejected')
                          <span class="status_badge status_rejected">{{ $booking->status }}</span>
                        @else
                          <span class="status_badge status_waiting">{{ $booking->status ?? 'waiting' }}</span>
                        @endif
                      </td>
                      <td>{{ optional($booking->room)->room_title }}</td>
                      <td>{{ optional($booking->room)->price ? optional($booking->room)->price . '$' : '' }}</td>
                      <td>
                        @if(optional($booking->room)->image)
                          <img
                            class="room_thumb"
                            src="{{ asset('room/' . $booking->room->image) }}"
                            alt="{{ $booking->room->room_title }}"
                          />
                        @endif
                      </td>
                      <td>
                        <a
                          href="{{ url('delete_booking', $booking->id) }}"
                          class="btn btn-danger btn-sm"
                          onclick="return confirm('Are you sure to delete this booking?')"
                        >
                          Delete
                        </a>
                      </td>
                      <td>
                        <div class="action_btn_wrap">
                          <a href="{{ url('approve_book', $booking->id) }}" class="btn btn-secondary btn-sm">
                            Approve
                          </a>
                        </div>
                        <a href="{{ url('reject_book', $booking->id) }}" class="btn btn-warning btn-sm">
                          Rejected
                        </a>
                      </td>
                    </tr>
                  @empty
                    <tr>
                      <td colspan="12" style="padding: 25px; color: #94a3b8;">
                        No bookings found.
                      </td>
                    </tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>

    @include('admin.footer')
  </body>
</html>