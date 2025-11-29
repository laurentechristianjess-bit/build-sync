<?php namespace App\Http\Controllers;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Message;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function index()
    {
        $messages = Message::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('message.index', compact('messages'));
    }

    public function show($id)
    {
        $message = Message::with('user')
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        $message->is_read = true;
        $message->save();

        return view('message.show', compact('message'));
    }

    public function delete($id)
    {
        $message = Message::find($id);
        if (!$message) {
            return response()->json(['error' => 'Message not found.']);
        }

        if ($message->link) {
            $path = public_path(parse_url($message->link, PHP_URL_PATH));
            if (file_exists($path)) {
                unlink($path);
            }
        }

        $message->delete();

        return response()->json(['success' => 'Message and attached PDF deleted successfully.']);
    }
}
