<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Record;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

trait ManagesRecords
{
    protected function saveRecord(Request $request, string $module, array $validated): RedirectResponse|JsonResponse
    {
        $record = Record::create(['module' => $module, 'data' => $validated, 'created_by' => $request->user()?->id]);

        return $this->saved($request, $record, 'تم حفظ البيانات بنجاح.');
    }

    /**
     * Answer with JSON when the page saves through fetch (no reload), otherwise redirect back.
     */
    protected function saved(Request $request, Record $record, string $message): RedirectResponse|JsonResponse
    {
        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'id' => $record->id, 'message' => $message]);
        }

        return back()->with('status', $message);
    }

    public function update(Request $request, int $record): RedirectResponse|JsonResponse
    {
        $item = Record::where('module', $this->module)->findOrFail($record);
        $payload = $request->except(['_token', '_method']);
        $rules = [];
        foreach ($payload as $key => $value) {
            $rules[$key] = ['nullable', 'string', 'max:10000'];
        }
        $validated = $request->validate($rules);
        $item->update(['data' => $validated]);

        return $this->saved($request, $item, 'تم تحديث البيانات بنجاح.');
    }

    public function destroy(Request $request, int $record): RedirectResponse|JsonResponse
    {
        Record::where('module', $this->module)->findOrFail($record)->delete();
        if ($request->expectsJson()) {
            return response()->json(['deleted' => true, 'message' => 'تم الحذف بنجاح']);
        }
        return back()->with('status', 'تم حذف السجل بنجاح.');
    }

    protected function records(string $module): array
    {
        return Record::where('module', $module)->latest()->get()->map(function (Record $record) {
            return ['id' => $record->id] + ($record->data ?? []);
        })->all();
    }
}
