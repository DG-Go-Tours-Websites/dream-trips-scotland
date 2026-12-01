<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEnquiryRequest;
use App\Services\EnquiryService;
use Illuminate\Http\RedirectResponse;

class EnquiryController extends Controller
{
    public function store(StoreEnquiryRequest $request, EnquiryService $enquiries): RedirectResponse
    {
        // Honeypot: people never see this field. Bots are sent on without being told.
        if (filled($request->input('website'))) {
            return redirect('/thank-you');
        }

        $enquiry = $enquiries->create($request);

        // The thank-you page greets the visitor and records the conversion once.
        return redirect('/thank-you')->with('enquiry', [
            'id' => $enquiry->id,
            'first_name' => $enquiry->first_name,
            'form_name' => $enquiry->form_name,
            'package_name' => $enquiry->package_name,
        ]);
    }
}
