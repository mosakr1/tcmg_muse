<?php

namespace App\Http\Controllers;

use App\Support\BookingCatalog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BusinessRegistrationController extends Controller
{
    /** English sector labels (same order as BookingCatalog::BUSINESS_SECTORS); accepted on /en and stored as the Arabic value. */
    public const BUSINESS_SECTORS_EN = [
        'Capital Markets', 'Mergers & Acquisitions', 'Commercial Arbitration',
        'Real Estate Development & Construction', 'Banking & Finance', 'Healthcare',
        'Retail & Consumer', 'Litigation',
    ];

    public function index(): View
    {
        $view = app()->getLocale() === 'en' && view()->exists('public.en.business-registration')
            ? 'public.en.business-registration'
            : 'public.business-registration';

        return view($view, [
            'sectors' => BookingCatalog::BUSINESS_SECTORS,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        // English sector label (from /en) -> canonical Arabic value before validation.
        $sectorIndex = array_search($request->input('sector'), self::BUSINESS_SECTORS_EN, true);
        if ($sectorIndex !== false) {
            $request->merge(['sector' => BookingCatalog::BUSINESS_SECTORS[$sectorIndex]]);
        }
        $data = $request->validate([
            'company_name' => ['required', 'string', 'max:190'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['required', 'string', 'max:40'],
            'industry' => ['required', 'string', 'max:190'],
            'country' => ['required', 'string', 'max:120'],
            'sector' => ['required', Rule::in(BookingCatalog::BUSINESS_SECTORS)],
            'attendees' => ['required', 'string', 'max:40'],
            'specialty' => ['required', 'string', 'max:190'],
            'how_did_you_hear' => ['required', 'string', 'max:1000'],
            'topic' => ['required', 'string', 'max:5000'],
            'newsletter' => ['nullable', 'boolean'],
        ], [
            'company_name.required' => __('booking.msg_required'),
            'email.required' => __('booking.msg_required'),
            'email.email' => __('booking.msg_email_valid'),
            'phone.required' => __('booking.msg_required'),
            'industry.required' => __('booking.msg_required'),
            'country.required' => __('booking.msg_required'),
            'sector.required' => __('booking.msg_required'),
            'sector.in' => __('booking.msg_required'),
            'attendees.required' => __('booking.msg_required'),
            'specialty.required' => __('booking.msg_required'),
            'how_did_you_hear.required' => __('booking.msg_required'),
            'topic.required' => __('booking.msg_required'),
        ]);

        $record = [
            'company_name' => trim($data['company_name']),
            'email' => mb_strtolower(trim($data['email'])),
            'phone' => trim($data['phone']),
            'industry' => trim($data['industry']),
            'country' => trim($data['country']),
            'num_of_attendance' => trim($data['attendees']),
            'major' => trim($data['specialty']),
            'message' => trim($data['topic']),
            'how_did_you_hear_about_us' => trim($data['how_did_you_hear']),
            'agree_to_privacy' => $request->boolean('newsletter'),
            'status' => 'new',
            'created_at' => now(),
            'updated_at' => now(),
        ];

        $columns = DB::getSchemaBuilder()->getColumnListing('business_registrations');
        foreach ([
            'name' => trim($data['company_name']),
            'sector' => $data['sector'],
            'website' => null,
            'employees' => trim($data['attendees']),
            'details' => trim($data['topic']),
            'service_key' => 'corporate-work',
            'price' => null,
            'duration' => null,
        ] as $column => $value) {
            if (in_array($column, $columns, true)) {
                $record[$column] = $value;
            }
        }

        $id = DB::table('business_registrations')->insertGetId($record);

        return response()->json([
            'ok' => true,
            'id' => $id,
            'message' => __('booking.msg_business_success'),
        ]);
    }
}
