<!DOCTYPE html>
<html>
  <head>
    @include('admin.css')

    <style type="text/css">
      .page-content {
        background-color: #22252a;
        min-height: 100vh;
        padding-top: 25px;
      }

      .rooms-wrapper {
        width: 92%;
        margin: 20px auto 50px auto;
      }

      .rooms-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
      }

      .rooms-title {
        color: #ffffff;
        font-size: 22px;
        font-weight: 600;
        margin: 0;
      }

      .btn-add-room {
        background-color: #db6574;
        color: #ffffff;
        padding: 8px 16px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
      }

      .table-responsive-dark {
        width: 100%;
        overflow-x: auto;
        background-color: #2d3035;
        border-radius: 10px;
        border: 1px solid #3c4047;
      }

      .table_deg {
        width: 100%;
        border-collapse: collapse;
        text-align: center;
        color: #e4e6eb;
        font-size: 14px;
      }

      .th_deg {
        background-color: #1c1f23;
        color: #ffffff;
        padding: 15px 12px;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 12px;
        border-bottom: 2px solid #db6574;
      }

      .table_deg tr {
        border-bottom: 1px solid #3c4047;
      }

      .table_deg td {
        padding: 14px 12px;
        vertical-align: middle;
      }

      .desc-col {
        max-width: 320px;
        text-align: left !important;
        color: #b8bcc4;
      }

      .price-badge {
        font-weight: 700;
        color: #4cd98b;
      }

      .badge-soft {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 12px;
        background-color: rgba(255, 255, 255, 0.08);
        color: #f1f3f5;
      }

      .room-img {
        width: 110px;
        height: 75px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid #4a4f58;
      }
    </style>
  </head>
  <body>
    @include('admin.header')

    <div class="d-flex align-items-stretch">
      @include('admin.sidebar')

      <div class="page-content">
        <div class="container-fluid">
          <div class="rooms-wrapper">
            <div class="rooms-header">
              <h1 class="rooms-title">All Rooms</h1>
              <a href="{{ url('create_room') }}" class="btn-add-room">+ Add Room</a>
            </div>

            <div class="table-responsive-dark">
              <table class="table_deg">
                <thead>
                  <tr>
                    <th class="th_deg">Room Title</th>
                    <th class="th_deg">Description</th>
                    <th class="th_deg">Price</th>
                    <th class="th_deg">Wifi</th>
                    <th class="th_deg">Room Type</th>
                    <th class="th_deg">Image</th>
                    <th class="th_deg">Delete</th>
                    <th class="th_deg">Update</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($data as $room)
                  <tr>
                    <td><strong>{{ $room->room_title }}</strong></td>
                    <td class="desc-col">{!! Str::limit($room->description, 150) !!}</td>
                    <td><span class="price-badge">{{ $room->price }}$</span></td>
                    <td><span class="badge-soft">{{ $room->wifi }}</span></td>
                    <td><span class="badge-soft">{{ $room->room_type }}</span></td>
                    <td>
                      <img class="room-img" src="{{ asset('room/' . $room->image) }}" alt="{{ $room->room_title }}">
                    </td>
                    <td>
                      <a
                        class="btn btn-danger"
                        onclick="return confirm('Are you sure to delete this')"
                        href="{{ url('room_delete', $room->id) }}"
                      >Delete</a>
                    </td>
                    <td>
                      <a class="btn btn-warning" href="{{ url('room_update', $room->id) }}">Update</a>
                    </td>
                  </tr>
                  @endforeach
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