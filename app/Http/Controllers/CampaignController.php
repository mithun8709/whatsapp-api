<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Contact;
use App\Jobs\SendWhatsAppMessage;
use Illuminate\Http\Request;

class CampaignController extends Controller
{
    public function index()
    {
        $campaigns = Campaign::all();
        return view('campaigns.index', compact('campaigns'));
    }

    public function create()
    {
        return view('campaigns.create');
    }

    public function store(Request $request)
    {
        $campaign = Campaign::create($request->only('name','message_template'));
        return redirect()->route('campaigns.index');
    }

    public function show($id)
    {
        $campaign = Campaign::with('contacts')->findOrFail($id);
        return view('campaigns.show', compact('campaign'));
    }

    public function sendAll($id)
{
    $campaign = Campaign::with('contacts')->findOrFail($id);

    foreach($campaign->contacts()->where('status','pending')->get() as $contact){
        dispatch(new SendWhatsAppMessage($contact->id));
    }

    return back()->with('success','Messages dispatched to queue.');
}
}
