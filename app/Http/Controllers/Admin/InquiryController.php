<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;

class InquiryController extends Controller
{
    public function index()
    {
        return view('admin.inquiries', ['inquiries' => Inquiry::latest()->paginate(30)]);
    }

    public function toggle(Inquiry $inquiry)
    {
        $inquiry->update(['handled' => ! $inquiry->handled]);

        return back();
    }

    public function destroy(Inquiry $inquiry)
    {
        $inquiry->delete();

        return back()->with('ok', 'Aanvraag verwijderd.');
    }
}
