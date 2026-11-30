<!DOCTYPE html>
<html>
  <head>
    <base href="{{ asset('/') }}">
    @include('admin.css')

    <style type="text/css">
      .page-content {
        background-color: #22252a;
        min-height: 100vh;
        padding-top: 30px;
        padding-bottom: 50px;
      }

      .form_card_box {
        max-width: 680px;
        margin: 25px auto 0 auto;
        background-color: #2d3035;
        border: 1px solid #3c4047;
        border-radius: 12px;
        padding: 35px 40px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.25);
      }

      .form_heading {
        font-size: 26px;
        font-weight: 700;
        color: #ffffff;
        text-align: center;
        margin-bottom: 28px;
        padding-bottom: 14px;
        border-bottom: 1px solid #3c4047;
      }

      .div_deg {
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
      }

      label {
        display: inline-block;
        width: 170px;
        color: #e4e6eb;
        font-weight: 600;
        font-size: 14px;
        margin-bottom: 0;
      }

      .form_control_dark {
        flex: 1;
        min-width: 240px;
        background-color: #1c1f23;
        border: 1px solid #454a54;
        border-radius: 8px;
        color: #ffffff;
        padding: 10px 14px;
        font-size: 14px;
        outline: none;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
      }

      .form_control_dark:focus {
        border-color: #db6574;
        box-shadow: 0 0 0 3px rgba(219, 101, 116, 0.2);
      }

      textarea.form_control_dark {
        min-height: 110px;
        resize: vertical;
      }

      .file_input_dark {
        flex: 1;
        min-width: 240px;
        color: #cbd5e1;
        font-size: 13px;
      }

      .submit_row {
        margin-top: 28px;
        display: flex;
        justify-content: flex-end;
      }

      .btn_submit_room {
        background-color: #db6574;
        border: none;
        color: #ffffff;
        font-weight: 600;
        padding: 10px 26px;
        border-radius: 8px;
        font-size: 15px;
        cursor: pointer;
        transition: background-color 0.2s ease, transform 0.15s ease;
      }

      .btn_submit_room:hover {
        background-color: #c85261;
        transform: translateY(-1px);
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
        <div class="container-fluid">
          <div class="form_card_box">
            <h1 class="form_heading">Add Rooms</h1>

            <form action="{{ url('add_room') }}" method="POST" enctype="multipart/form-data">
              @csrf

              <div class="div_deg">
                <label for="room_title">Room Title</label>
                <input id="room_title" type="text" name="title" class="form_control_dark" placeholder="Enter room title" required>
              </div>

              <div class="div_deg">
                <label for="room_description">Description</label>
                <textarea id="room_description" name="description" class="form_control_dark" placeholder="Write room description..." required></textarea>
              </div>

              <div class="div_deg">
                <label for="room_price">Price</label>
                <input id="room_price" type="number" name="price" class="form_control_dark" placeholder="Price per night ($)" required>
              </div>

              <div class="div_deg">
                <label for="room_type">Room Type</label>
                <select id="room_type" name="type" class="form_control_dark">
                  <option selected value="regular">Regular</option>
                  <option value="premium">Premium</option>
                  <option value="deluxe">Deluxe</option>
                </select>
              </div>

              <div class="div_deg">
                <label for="room_wifi">Free Wifi</label>
                <select id="room_wifi" name="wifi" class="form_control_dark">
                  <option selected value="yes">Yes</option>
                  <option value="no">No</option>
                </select>
              </div>

              <div class="div_deg">
                <label for="room_image">Upload Image</label>
                <input id="room_image" type="file" name="image" class="file_input_dark" required>
              </div>

              <div class="submit_row">
                <input class="btn_submit_room" type="submit" value="Add Room">
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>

    @include('admin.footer')
  </body>
</html>