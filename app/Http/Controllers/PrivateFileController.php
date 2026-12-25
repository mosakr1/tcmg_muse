<?php

namespace App\Http\Controllers;

use App\Support\BranchContext;
use App\Support\SiteRequests;
use Illuminate\Support\Facades\Schema;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PrivateFileController extends Controller
{
    public function receipt(Request $request, int $booking): BinaryFileResponse
    {
        $row = DB::table('bookings')->where('id', $booking)->first();
        abort_if(empty($row?->receipt), 404);
        // Bookings belong to the Egypt branch unless a branch/country column says otherwise.
        $branch = 'مصر';
        foreach (['branch_country', 'country'] as $column) {
            if (Schema::hasColumn('bookings', $column) && in_array($row->{$column} ?? null, BranchContext::COUNTRIES, true)) {
                $branch = $row->{$column};
                break;
            }
        }
        abort_unless(BranchContext::canAccessBranch($branch), 403);
        $path = $row->receipt;

        return $this->serve($request, (string) $path, 'receipt-'.$booking);
    }

    public function cv(Request $request, int $application): BinaryFileResponse
    {
        $message = DB::table('public_consultations')->where('id', $application)->value('message');
        abort_if(empty($message), 404);

        $fields = SiteRequests::parse((string) $message);
        abort_if(empty($fields['cv_path']), 404);
        // Offices outside the three dashboard branches (بغداد/تشنغدو/عمّان/جنين)
        // have no branch owner, so any user with hr permission may open the CV;
        // branch offices (القاهرة/الرياض/دبى) stay restricted to their branch.
        $officeBranch = self::officeBranch($fields['المكتب'] ?? null);
        abort_unless($officeBranch === null || BranchContext::canAccessBranch($officeBranch), 403);

        return $this->serve($request, (string) $fields['cv_path'], 'cv-'.$application);
    }

    /** Map the careers/internship office stored in the application to its dashboard branch. */
    private static function officeBranch(?string $office): ?string
    {
        return match (trim((string) $office)) {
            'القاهرة', 'Cairo', '' => 'مصر',
            'الرياض', 'Riyadh' => 'السعودية',
            'دبى', 'دبي', 'Dubai' => 'الإمارات',
            default => null, // offices outside the three branches: no branch owner (see cv())
        };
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
