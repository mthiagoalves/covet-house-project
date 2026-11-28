<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FormController extends Controller
{
    public function generalDownload(Request $request)
    {
        $formType = $request->input('formType');

        if ($formType === 'Newsletter') {
            $request->validate([
                'formType' => 'required|in:Newsletter',
                'email' => 'required|email|max:255',
                'privacy_policy' => 'accepted',
            ]);
        } elseif ($formType === 'Catalogue') {
            $request->validate([
                'formType' => 'required|in:Catalogue',
                'email' => 'required|email|max:255',
                'catalogue_id' => 'required|string|max:255',
                'catalogue_title' => 'required|string|max:255',
                'privacy_policy' => 'accepted',
            ]);
        } else {
            $request->validate([
                'formType' => 'nullable|string|max:50',
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'phone' => 'nullable|string|max:50',
                'country' => 'required|string|max:100',
                'privacy_policy' => 'accepted',
            ]);
        }

        return back()->with('success', 'Thank you! Your download will start automatically.');
    }
}
