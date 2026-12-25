<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Record;

class ContactController extends Controller
{
    use \App\Http\Controllers\Concerns\ManagesRecords;
    protected string $module = 'contact';
    public function index(Request $request): View
    {
        $contacts = $this->records('contact');
        $promotions = $this->records('promotions');
        $meetings = $this->records('meetings');

        $countries = ['مصر', 'السعودية', 'الإمارات'];
        $categories = ['عميل', 'محامي'];

        return view('contacts.index', [
            'contacts' => $contacts,
            'contactsTotal' => count($contacts),
            'contactsCurrentPage' => 1,
            'contactsLastPage' => 1,

            'promotions' => $promotions,
            'promotionsTotal' => count($promotions),
            'promotionsCurrentPage' => 1,
            'promotionsLastPage' => 1,

            'meetings' => $meetings,
            'meetingsTotal' => count($meetings),
            'meetingsCurrentPage' => 1,
            'meetingsLastPage' => 1,

            'countries' => $countries,
            'categories' => $categories,
            'siteSubscribers' => \App\Support\SiteRequests::byService(['الاشتراك في القائمة البريدية']),
        ]);
    }

    public function storeContact(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'country' => ['required', 'in:مصر,السعودية,الإمارات'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'category' => ['nullable', 'in:عميل,محامي'],
            'created_at' => ['nullable', 'string', 'max:50'],
            'opposing_lawyer_phone' => ['nullable', 'string', 'max:50'],
        ]);
        return $this->saveRecord($request, 'contact', $validated);
    }

    public function storePromotion(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'country' => ['required', 'in:مصر,السعودية,الإمارات'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'created_at' => ['nullable', 'string', 'max:50'],
        ]);
        return $this->saveRecord($request, 'promotions', $validated);
    }

    public function updateContact(Request $request, int $record): RedirectResponse|JsonResponse
    {
        $item = \App\Models\Record::where('module', 'contact')->findOrFail($record);
        $validated = $request->validate(['name'=>['required','string','max:255'],'country'=>['required','string','max:100'],'phone'=>['nullable','string','max:50'],'email'=>['nullable','email','max:255'],'category'=>['nullable','in:عميل,محامي'],'created_at'=>['nullable','string','max:50'],'opposing_lawyer_phone'=>['nullable','string','max:50']]);
        $item->update(['data' => $validated]);

        return $this->saved($request, $item, 'تم تحديث جهة الاتصال.');
    }

    public function destroyContact(Request $request, int $record): RedirectResponse|JsonResponse
    {
        \App\Models\Record::where('module', 'contact')->findOrFail($record)->delete();
        if ($request->expectsJson()) {
            return response()->json(['deleted' => true, 'message' => 'تم حذف جهة الاتصال.']);
        }
        return back()->with('status', 'تم حذف جهة الاتصال.');
    }


    public function updatePromotion(Request $request, int $record): RedirectResponse|JsonResponse
    {
        $item = Record::where('module', 'promotions')->findOrFail($record);
        $data = $request->validate(['name'=>['required','string','max:255'],'country'=>['required','string','max:100'],'phone'=>['nullable','string','max:50'],'email'=>['nullable','email','max:255'],'created_at'=>['nullable','string','max:50']]);
        $item->update(['data' => $data]);

        return $this->saved($request, $item, 'تم تحديث بيانات الترويج.');
    }

    public function destroyPromotion(Request $request, int $record): RedirectResponse|JsonResponse
    {
        Record::where('module', 'promotions')->findOrFail($record)->delete();
        if ($request->expectsJson()) {
            return response()->json(['deleted' => true, 'message' => 'تم حذف عنصر الترويج.']);
        }
        return back()->with('status', 'تم حذف عنصر الترويج.');
    }

    public function updateMeeting(Request $request, int $record): RedirectResponse|JsonResponse
    {
        $item = Record::where('module', 'meetings')->findOrFail($record);
        $data = $request->validate(['title'=>['required','string','max:255'],'country'=>['required','string','max:100'],'meeting_date'=>['required','string','max:50']]);
        $item->update(['data' => $data]);

        return $this->saved($request, $item, 'تم تحديث الاجتماع.');
    }

    public function destroyMeeting(Request $request, int $record): RedirectResponse|JsonResponse
    {
        Record::where('module', 'meetings')->findOrFail($record)->delete();
        if ($request->expectsJson()) {
            return response()->json(['deleted' => true, 'message' => 'تم حذف الاجتماع.']);
        }
        return back()->with('status', 'تم حذف الاجتماع.');
    }

    public function storeMeeting(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'country' => ['required', 'in:مصر,السعودية,الإمارات'],
            'meeting_date' => ['required', 'string', 'max:50'],
        ]);
        return $this->saveRecord($request, 'meetings', $validated);
    }
    public function updateSubscriberStatus(Request $request, int $subscriber): RedirectResponse
    {
        $validated = $request->validate(['status' => ['required','in:new,active,unsubscribed']]);
        \App\Support\SiteRequests::authorizeRow('request', 'public_consultations', $subscriber);
        \App\Support\SiteRequests::updateStatus($subscriber, $validated['status']);
        return back()->with('success', 'تم تحديث حالة المشترك بنجاح.');
    }
}
