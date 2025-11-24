<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AllowedEmail;

class AllowedEmailController extends Controller
{
    public function index()
    {
        $emails = AllowedEmail::all();
        return view('admin.allowed_emails', compact('emails'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:allowed_emails,email',
            'name' => 'nullable|string|max:255',
        ]);

        AllowedEmail::create($request->only('email', 'name'));

        return redirect()->back()->with('success', 'Email berjaya ditambah!');
    }

    public function destroy($id)
    {
        AllowedEmail::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Email berjaya dipadam!');
    }
}
