<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactInquiryMail;

class ContactController extends Controller
{
    // Contact Page
    public function index()
    {
        return view('contact');
    }

    // Contact Form Submit
    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required',
            'phone' => 'required',
        ]);

        // Form Data
        $data = [

            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'city' => $request->city,

            'jewellery_type' => $request->jewellery_type,
            'budget' => $request->budget,

            'message' => $request->message,
        ];

        // Database Save
        Contact::create($data);

        // Mail Send
        Mail::to('glowiajewels@gmail.com')
            ->send(new ContactInquiryMail($data));

        return back()->with('success', 'Inquiry Submitted Successfully');
    }

   // Admin Enquiry Page
public function enquiry(Request $request)
{
    $query = Contact::query();

    // Search
    if ($request->filled('search')) {
        $s = $request->search;
        $query->where(function ($q) use ($s) {
            $q->where('name', 'like', "%{$s}%")
              ->orWhere('phone', 'like', "%{$s}%")
              ->orWhere('email', 'like', "%{$s}%")
              ->orWhere('city', 'like', "%{$s}%")
              ->orWhere('message', 'like', "%{$s}%");
        });
    }

    // Jewellery type
    if ($request->filled('jewellery_type')) {
        $query->where('jewellery_type', $request->jewellery_type);
    }

    // City
    if ($request->filled('city')) {
        $query->where('city', $request->city);
    }

    // Budget
    if ($request->filled('budget')) {
        $query->where('budget', $request->budget);
    }

    // Date range
    if ($request->filled('date_from')) {
        $query->whereDate('created_at', '>=', $request->date_from);
    }
    if ($request->filled('date_to')) {
        $query->whereDate('created_at', '<=', $request->date_to);
    }

    // Sorting
    switch ($request->get('sort')) {
        case 'oldest':
            $query->oldest();
            break;
        case 'name_asc':
            $query->orderBy('name');
            break;
        case 'name_desc':
            $query->orderByDesc('name');
            break;
        case 'city_asc':
            $query->orderBy('city');
            break;
        default:
            $query->latest();
    }

    // Per page
    $perPage = in_array((int) $request->per_page, [10, 25, 50, 100]) ? (int) $request->per_page : 10;

    $contacts = $query->paginate($perPage)->withQueryString();

    // Dropdown options (DB se dynamic)
    $types = Contact::whereNotNull('jewellery_type')->where('jewellery_type', '!=', '')
                ->distinct()->orderBy('jewellery_type')->pluck('jewellery_type');
    $cities = Contact::whereNotNull('city')->where('city', '!=', '')
                ->distinct()->orderBy('city')->pluck('city');
    $budgets = Contact::whereNotNull('budget')->where('budget', '!=', '')
                ->distinct()->orderBy('budget')->pluck('budget');

    // Stats
    $stats = [
        'total'   => Contact::count(),
        'gold'    => Contact::where('jewellery_type', 'like', 'Gold%')->count(),
        'diamond' => Contact::where('jewellery_type', 'like', 'Diamond%')->count(),
        'bridal'  => Contact::where('jewellery_type', 'like', 'Bridal%')->count(),
    ];

    return view('admin.enquiry', compact('contacts', 'types', 'cities', 'budgets', 'stats'));
}
}