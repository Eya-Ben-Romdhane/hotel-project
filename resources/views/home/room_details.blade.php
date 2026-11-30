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

      .room_detail_card {
        background: #ffffff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        border: 1px solid #eceef2;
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
        background: #ffffff;
        border-radius: 12px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        border: 1px solid #eceef2;
      }

      .booking_side_title {
        font-size: 20px;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 10px;
      }

      .booking_side_sub {
        font-size: 14px;
        color: #6b7280;
        margin-bottom: 18px;
        line-height: 1.6;
      }

      .summary_row {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        border-bottom: 1px dashed #e5e7eb;
        font-size: 14px;
        color: #374151;
      }

      .summary_row:last-of-type {
        border-bottom: none;
        margin-bottom: 16px;
      }
    </style>
  </head>
  <body class="main-layout">
    <!-- loader  -->
    <div class="loader_bg">
      <div class="loader"><img src="images/loading.gif" alt="#"/></div>
    </div>
    <!-- end loader -->

    <!-- header -->
    <header>
      @includeIf('home.header')
    </header>
    <!-- end header inner -->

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

          <div class="col-lg-4 col-md-5">
            <div class="booking_side_card">
              <h3 class="booking_side_title">Room Summary</h3>
              <p class="booking_side_sub">
                Booking options will appear in this section.
              </p>

              <div class="summary_row">
                <span>Selected Room</span>
                <strong>{{ $room->room_title }}</strong>
              </div>
              <div class="summary_row">
                <span>Room Type</span>
                <strong>{{ ucfirst($room->room_type) }}</strong>
              </div>
              <div class="summary_row">
                <span>Free Wifi</span>
                <strong>{{ ucfirst($room->wifi) }}</strong>
              </div>
              <div class="summary_row">
                <span>Price</span>
                <strong>{{ $room->price }}$</strong>
              </div>

              <!-- Section réservée au formulaire de réservation -->
            </div>
          </div>
        </div>
      </div>
    </section>

    <!--  footer -->
    @includeIf('home.footer')
    <!-- end footer -->

    @includeIf('home.js')
  </body>
</html>