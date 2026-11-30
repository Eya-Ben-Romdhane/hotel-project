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
      }

      .div_deg {
        width: 85%;
        margin: 20px auto 50px auto;
        background-color: #2d3035;
        padding: 30px;
        border-radius: 10px;
        border: 1px solid #3c4047;
        color: #e4e6eb;
      }

      .form-title {
        font-size: 24px;
        font-weight: bold;
        color: #ffffff;
        margin-bottom: 25px;
      }

      label {
        display: inline-block;
        width: 200px;
        color: #e4e6eb;
        font-weight: 500;
      }

      input[type="text"],
      input[type="number"],
      select,
      textarea {
        width: 320px;
        max-width: 100%;
        padding: 8px 12px;
        border-radius: 6px;
        border: 1px solid #4a4f58;
        background-color: #1c1f23;
        color: #ffffff;
      }

      .div_pad {
        padding-bottom: 18px;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
      }

      .current-img {
        width: 120px;
        height: 80px;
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
          <div class="div_deg">
            <h1 class="form-title">Update Room</h1>

            <form action="{{ url('edit_room', $data->id) }}" method="POST" enctype="multipart/form-data">
              @csrf

              <div class="div_pad">
                <label>Room Title</label>
                <input type="text" name="title" value="{{ $data->room_title }}" required>
              </div>

              <div class="div_pad">
                <label>Description</label>
                <textarea name="description" rows="4" required>{{ $data->description }}</textarea>
              </div>

              <div class="div_pad">
                <label>Price</label>
                <input type="number" name="price" value="{{ $data->price }}" required>
              </div>

              <div class="div_pad">
                <label>Room Type</label>
                <select name="type">
                  <option selected value="{{ $data->room_type }}">{{ $data->room_type }}</option>
                  <option value="regular">regular</option>
                  <option value="premium">premium</option>
                  <option value="deluxe">deluxe</option>
                </select>
              </div>

              <div class="div_pad">
                <label>Free Wifi</label>
                <select name="wifi">
                  <option selected value="{{ $data->wifi }}">{{ $data->wifi }}</option>
                  <option value="yes">Yes</option>
                  <option value="no">No</option>
                </select>
              </div>

              <div class="div_pad">
                <label>Current Image</label>
                <img class="current-img" src="{{ asset('room/' . $data->image) }}" alt="Current Room Image">
              </div>

              <div class="div_pad">
                <label>Upload Image</label>
                <input type="file" name="image">
              </div>

              <div class="div_pad">
                <label></label>
                <input class="btn btn-primary" type="submit" value="Update Room">
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>

    @include('admin.footer')
  </body>
</html>