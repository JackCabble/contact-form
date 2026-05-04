<?php

namespace App\Http\Controllers;
use App\Http\Requests\EnquiryRequest;
use App\Models\Enquiry;

class EnquiryController extends Controller
{
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('contact');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EnquiryRequest $request)
    {
        Enquiry::create($request->validated());

        return redirect('/contact')->with('success', 'Your enquiry has been submitted successfully!');
    }
}
