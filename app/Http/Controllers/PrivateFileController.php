<?php

namespace App\Http\Controllers;

use App\Support\SiteRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PrivateFileController extends Controller
{
    public function receipt(Request $request, int $booking): BinaryFileResponse
    {
        $path = DB::table('bookings')->where('id', $booking)->value('receipt');
        abort_if(empty($path), 404);

        return $this->serve($request, (string) $path, 'receipt-'.$booking);
    }

    public function cv(Request $request, int $application): BinaryFileResponse
    {
        $message = DB::table('public_consultations')->where('id', $application)->value('message');
        abort_if(empty($message), 404);

        $fields = SiteRequests::parse((string) $message);
        abort_if(empty($fields['cv_path']), 404);

        return $this->serve($request, (string) $fields['cv_path'], 'cv-'.$application);
    }

    private function serve(Request $request, string $path, string $downloadName): BinaryFileResponse
    {
        $path = ltrim(str_replace('\\', '/', $path), '/');
        abort_if(str_contains($path, '..'), 404);

        // New uploads live on the private "local" disk (storage/app/private).
        // Older files may still be on the public disk; serve them through this
        // authenticated route too so old links keep working.
        $fullPath = null;
        foreach (['local', 'public'] as $disk) {
            if (Storage::disk($disk)->exists($path)) {
                $fullPath = Storage::disk($disk)->path($path);
                break;
            }
        }
        abort_if($fullPath === null || ! is_file($fullPath), 404);

        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $mime = mime_content_type($fullPath) ?: 'application/octet-stream';
        $inlineTypes = ['pdf', 'png', 'jpg', 'jpeg', 'gif', 'webp'];
        $disposition = ($request->boolean('download') || ! in_array($extension, $inlineTypes, true))
            ? 'attachment'
            : 'inline';

        return response()->file($fullPath, [
            'Content-Type' => $mime,
            'Content-Disposition' => $disposition.'; filename="'.$downloadName.($extension ? '.'.$extension : '').'"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
