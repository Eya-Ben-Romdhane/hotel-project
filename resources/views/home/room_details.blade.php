<!DOCTYPE html>
<html lang="en">
  <head>
    <base href="{{ asset('/') }}">
    @includeIf('home.css')

    <style type="text/css">
      .room_details_section {
        padding: 60px 0 80px 0;
        background-color: #f8f9fa;
      }

      .room_detail_card,
      .booking_side_card {
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        border: 1px solid #eceef2;
      }

      .room_detail_card {
        overflow: hidden;
        margin-bottom: 25px;
      }

      .room_detail_img_wrap {
        width: 100%;
        padding: 18px 18px 0 18px;
      }

      .room_detail_img {
        width: 100%;
        height: 360px;
        object-fit: cover;
        border-radius: 10px;
        display: block;
      }

      .room_detail_body {
        padding: 25px 28px 30px 28px;
      }

      .room_detail_header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 16px;
        padding-bottom: 14px;
        border-bottom: 1px solid #eef0f4;
      }

      .room_detail_title {
        font-size: 28px;
        font-weight: 700;
        color: #1f2937;
        margin: 0;
      }

      .room_price_tag {
        font-size: 24px;
        font-weight: 800;
        color: #e63946;
        background: #fff1f2;
        padding: 6px 16px;
        border-radius: 30px;
      }

      .room_price_tag span {
        font-size: 13px;
        font-weight: 500;
        color: #6b7280;
      }

      .room_meta_badges {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 20px;
      }

      .meta_pill {
        background: #f3f4f6;
        color: #374151;
        padding: 8px 14px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
      }

      .room_detail_desc {
        font-size: 15px;
        line-height: 1.75;
        color: #4b5563;
        margin-bottom: 24px;
      }

      .booking_side_card {
        padding: 26px;
      }

      .booking_title {
        font-size: 28px;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 18px;
      }

      .booking_field {
        padding-top: 14px;
      }

      .booking_field label {
        display: inline-block;
        width: 100%;
        font-weight: 600;
        color: #374151;
        margin-bottom: 6px;
      }

      .booking_field input {
        width: 100%;
        padding: 9px 12px;
        border-radius: 8px;
        border: 1px solid #d1d5db;
      }

      .booking_submit {
        padding-top: 22px;
      }

      .btn_book_room {
        background-color: #0ea5e9;
        border: none;
        color: #ffffff;
        font-weight: 600;
        padding: 10px 20px;
        border-radius: 8px;
        cursor: pointer;
      }

      .btn_book_room:hover {
        background-color: #0284c7;
      }

      .error_list {
        color: #dc2626;
        padding-left: 18px;
        margin-bottom: 14px;
        font-size: 14px;
      }
    </style>
  </head>
  <body class="main-layout">
    <!-- loader -->
    <div class="loader_bg">
      <div class="loader"><img src="images/loading.gif" alt="#"/></div>
    </div>

    <!-- header -->
    <header>
      @includeIf('home.header')
    </header>

    <section class="room_details_section">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="titlepage">
              <h2>Room Details</h2>
              <p>Complete information about the selected room</p>
            </div>
          </div>
        </div>

        <div class="row">
          <!-- Détails chambre -->
          <div class="col-lg-8 col-md-7">
            <div class="room_detail_card">
              <div class="room_detail_img_wrap">
                <img
                  class="room_detail_img"
                  src="{{ asset('room/' . $room->image) }}"
                  alt="{{ $room->room_title }}"
                />
              </div>

              <div class="room_detail_body">
                <div class="room_detail_header">
                  <h2 class="room_detail_title">{{ $room->room_title }}</h2>
                  <div class="room_price_tag">
                    {{ $room->price }}$ <span>/ night</span>
                  </div>
                </div>

                <div class="room_meta_badges">
                  <div class="meta_pill">Room Type : {{ ucfirst($room->room_type) }}</div>
                  <div class="meta_pill">Free Wifi : {{ ucfirst($room->wifi) }}</div>
                </div>

                <p class="room_detail_desc">{{ $room->description }}</p>

                <a href="{{ url('/') }}" class="btn btn-secondary">Back to Rooms</a>
              </div>
            </div>
          </div>

          <!-- Formulaire réservation -->
          <div class="col-lg-4 col-md-5">
            <div class="booking_side_card">
              <h1 class="booking_title">Book Room</h1>

              @if(session()->has('message'))
                <div
                  class="alert {{ str_contains(session('message'), 'already booked') ? 'alert-danger' : 'alert-success' }} alert-dismissible fade show"
                  role="alert"
                >
                  {{ session()->get('message') }}
                  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
              @endif

              @if($errors->any())
                <ul class="error_list">
                  @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
              @endif

              <form action="{{ url('add_booking', $room->id) }}" method="POST">
                @csrf

                <div class="booking_field">
                  <label>Name</label>
                  <input
                    type="text"
                    name="name"
                    @if(Auth::id()) value="{{ Auth::user()->name }}" @endif
                    required
                  >
                </div>

                <div class="booking_field">
                  <label>Email</label>
                  <input
                    type="email"
                    name="email"
                    @if(Auth::id()) value="{{ Auth::user()->email }}" @endif
                    required
                  >
                </div>

                <div class="booking_field">
                  <label>Phone</label>
                  <input
                    type="number"
                    name="phone"
                    @if(Auth::id()) value="{{ Auth::user()->phone }}" @endif
                    required
                  >
                </div>

                <div class="booking_field">
                  <label>Start Date</label>
                  <input type="date" name="start_date" id="startDate" required>
                </div>

                <div class="booking_field">
                  <label>End Date</label>
                  <input type="date" name="end_date" id="endDate" required>
                </div>

                <div class="booking_submit">
                  <input type="submit" class="btn_book_room" value="Book Room">
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- footer -->
    @includeIf('home.footer')

    @includeIf('home.js')

    <script type="text/javascript">
      $(function () {
        const dtToday = new Date();
        const yyyy = dtToday.getFullYear();
        const mm = String(dtToday.getMonth() + 1).padStart(2, '0');
        const dd = String(dtToday.getDate()).padStart(2, '0');
        const todayStr = `${yyyy}-${mm}-${dd}`;

        const $start = $('#startDate');
        const $end = $('#endDate');

        $start.attr('min', todayStr);
        $end.attr('min', todayStr);

        function addDays(dateStr, days) {
          const [y, m, d] = dateStr.split('-').map(Number);
          const dt = new Date(y, m - 1, d + days);
          const ny = dt.getFullYear();
          const nm = String(dt.getMonth() + 1).padStart(2, '0');
          const nd = String(dt.getDate()).padStart(2, '0');
          return `${ny}-${nm}-${nd}`;
        }

        $start.on('change', function () {
          const startVal = $(this).val();
          if (!startVal) {
            $end.attr('min', todayStr);
            return;
          }
          const minEndVal = addDays(startVal, 1);
          $end.attr('min', minEndVal);
          if ($end.val() && $end.val() < minEndVal) {
            $end.val('');
          }
        });

        $(document).on('click', '.alert .close', function () {
          $(this).closest('.alert').fadeOut(200, function () {
            $(this).remove();
          });
        });
      });
    </script>
  </body>
</html>