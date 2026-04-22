<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Twilio\Rest\Client;
use App\Models\Call;

class CallController extends Controller
{
    public function index()
    {
        return view('call');
    }

    public function store(Request $request)
    {
        $request->validate([
            'phone' => 'required',
            'script' => 'required'
        ]);

        Call::create([
            'phone' => $request->phone,
            'script' => $request->script
        ]);

        return back()->with('success', 'Script saved!');
    }

    public function makeCall($id)
    {
        $call = Call::findOrFail($id);

        $twilio = new Client(env('TWILIO_SID'), env('TWILIO_AUTH_TOKEN'));

        // Escape special XML characters
        $text = htmlspecialchars($call->script, ENT_QUOTES, 'UTF-8');

        $twiml = "
        <Response>
            <Say voice='alice' language='en-US'>
                {$text}
            </Say>
        </Response>
    ";

        $twilio->calls->create(
            $call->phone,
            env('TWILIO_FROM'),
            ["twiml" => $twiml]
        );

        return back()->with('success', 'Call triggered!');
    }

    public function destroy($id)
    {
        $call = Call::findOrFail($id);
        $call->delete();

        return back()->with('success', 'Call removed successfully!');
    }
}
