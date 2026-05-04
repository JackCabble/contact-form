<?php

namespace App\Http\Controllers;

use App\Models\Enquiry;
use Illuminate\Http\Request;

class CmsEnquiryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.index', ['enquiries' => Enquiry::all()]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Enquiry $enquiry)
    {
        return view('admin.edit', ['enquiry' => $enquiry]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Enquiry $enquiry)
    {
        $enquiry->update(['status' => $request->input('status')]);

        return redirect('/admin/contact/'.$enquiry->id)->with('success', 'Your enquiry has been submitted successfully!');
    }
}
