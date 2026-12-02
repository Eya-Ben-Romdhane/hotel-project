<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Dashboard & Home
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        if (Auth::id()) {
            $usertype = Auth::user()->usertype;

            if ($usertype === 'user') {
                $room = Room::all();

                return view('home.index', compact('room'));
            }

            if ($usertype === 'admin') {
                return view('admin.index');
            }

            return redirect()->back();
        }

        return redirect()->route('login');
    }

    public function home()
    {
        $room = Room::all();

        return view('home.index', compact('room'));
    }

    /*
    |--------------------------------------------------------------------------
    | Rooms CRUD
    |--------------------------------------------------------------------------
    */

    public function create_room()
    {
        return view('admin.create_room');
    }

    public function add_room(Request $request)
    {
        $data = new Room();

        $this->fillRoomData($data, $request);
        $data->save();

        return redirect()->back();
    }

    public function view_room()
    {
        $data = Room::all();

        return view('admin.view_room', compact('data'));
    }

    public function room_update($id)
    {
        $data = Room::findOrFail($id);

        return view('admin.update_room', compact('data'));
    }

    public function edit_room(Request $request, $id)
    {
        $data = Room::findOrFail($id);

        $this->fillRoomData($data, $request);
        $data->save();

        return redirect()->back();
    }

    public function room_delete($id)
    {
        $data = Room::findOrFail($id);
        $data->delete();

        return redirect()->back();
    }

    /*
    |--------------------------------------------------------------------------
    | Bookings Management
    |--------------------------------------------------------------------------
    */

    public function bookings()
    {
        $data = Booking::all();

        return view('admin.booking', compact('data'));
    }

    public function delete_booking($id)
    {
        $data = Booking::findOrFail($id);
        $data->delete();

        return redirect()->back();
    }

    public function approve_book($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->status = 'approved';
        $booking->save();

        return redirect()->back();
    }

    public function reject_book($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->status = 'rejected';
        $booking->save();

        return redirect()->back();
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    private function fillRoomData(Room $room, Request $request): void
    {
        $room->room_title = $request->title;
        $room->description = $request->description;
        $room->price = $request->price;
        $room->wifi = $request->wifi;
        $room->room_type = $request->type;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move('room', $imageName);
            $room->image = $imageName;
        }
    }
}