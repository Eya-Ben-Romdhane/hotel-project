<style type="text/css">
  .our_room_section {
    padding: 60px 0 75px 0;
    background-color: #f8f9fa;
  }

  .room_card_modern {
    background: #ffffff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.07);
    border: 1px solid #eceef2;
    margin-bottom: 28px;
    height: calc(100% - 28px);
    display: flex;
    flex-direction: column;
    transition: transform 0.25s ease, box-shadow 0.25s ease;
  }

  .room_card_modern:hover {
    transform: translateY(-5px);
    box-shadow: 0 14px 30px rgba(0, 0, 0, 0.12);
  }

  .room_img_box {
    position: relative;
    width: 100%;
    height: 210px;
    overflow: hidden;
  }

  .room_img_box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
  }

  .room_price_badge {
    position: absolute;
    top: 12px;
    right: 12px;
    background: rgba(17, 24, 39, 0.88);
    color: #ffffff;
    font-weight: 700;
    font-size: 14px;
    padding: 6px 12px;
    border-radius: 20px;
  }

  .room_card_body {
    padding: 20px;
    display: flex;
    flex-direction: column;
    flex: 1;
    justify-content: space-between;
  }

  .room_type_label {
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #e63946;
    margin-bottom: 6px;
  }

  .room_card_title {
    font-size: 20px;
    font-weight: 700;
    color: #1f2937;
    margin-bottom: 10px;
  }

  .room_card_desc {
    font-size: 14px;
    line-height: 1.6;
    color: #4b5563;
    padding: 0;
    margin-bottom: 18px;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }

  .room_details_btn {
    align-self: flex-start;
    border-radius: 8px;
    padding: 8px 16px;
    font-weight: 600;
  }
</style>

<div id="room" class="our_room our_room_section">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <div class="titlepage">
          <h2>Our Room</h2>
          <p>Explore our available rooms and check full details before booking.</p>
        </div>
      </div>
    </div>

    <div class="row">
      @foreach($room as $rooms)
      <div class="col-lg-4 col-md-6 col-sm-12 d-flex">
        <div id="serv_hover" class="room_card_modern w-100">
          <div class="room_img_box">
            <img src="{{ asset('room/' . $rooms->image) }}" alt="{{ $rooms->room_title }}" />
            <span class="room_price_badge">{{ $rooms->price }}$ / night</span>
          </div>

          <div class="room_card_body">
            <div>
              <div class="room_type_label">{{ $rooms->room_type }}</div>
              <h3 class="room_card_title">{{ $rooms->room_title }}</h3>
              <p class="room_card_desc">{!! Str::limit($rooms->description, 100) !!}</p>
            </div>

            <a class="btn btn-primary room_details_btn" href="{{ url('room_details', $rooms->id) }}">
              Room Details
            </a>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</div>