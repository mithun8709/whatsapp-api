<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function create($campaign_id)
    {
        return view('contacts.create', compact('campaign_id'));
    }

    public function store(Request $request)
    {
        Contact::create($request->only('campaign_id','name','phone'));
        return redirect()->back()->with('success','Contact added.');
    }
}
