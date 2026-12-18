<?php

namespace App\Http\Controllers;

use App\Models\UserSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ProfileController extends Controller
{
    /** Stream the signed-in user's picture, so it works without a storage symlink. */
    public function avatar(Request $request): BinaryFileResponse
    {
        $settings = UserSetting::where('user_id', $request->user()->id)->first()?->settings ?? [];
        $relative = $settings['avatar_path'] ?? null;
        $absolute = $relative ? storage_path('app/public/' . $relative) : null;

        abort_unless($absolute && is_file($absolute), 404);

        return response()->file($absolute, [
            'Cache-Control' => 'private, max-age=86400',
        ]);
    }

    /** Save the cropped picture the browser sends (already squared to 512x512). */
    public function updateAvatar(Request $request): JsonResponse|\Illuminate\Http\RedirectResponse
    {
        $request->validate([
            'avatar' => ['required', 'file', 'image', 'mimes:jpeg,jpg,png,webp', 'max:4096'],
        ], [
            'avatar.required' => 'اختر صورة أولًا.',
            'avatar.image' => 'الملف المختار ليس صورة.',
            'avatar.mimes' => 'الصيغ المسموحة: JPG أو PNG أو WEBP.',
            'avatar.max' => 'حجم الصورة يجب أن يكون أقل من 4 ميجابايت.',
        ]);

        $record = UserSetting::firstOrCreate(['user_id' => $request->user()->id], ['settings' => []]);
        $settings = $record->settings ?? [];

        if (!empty($settings['avatar_path'])) {
            $old = storage_path('app/public/' . $settings['avatar_path']);
            if (is_file($old)) @unlink($old);
        }

        $file = $request->file('avatar');
        $extension = strtolower($file->getClientOriginalExtension() ?: 'png');
        if (!in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true)) $extension = 'png';
        $name = 'avatars/user-' . $request->user()->id . '-' . Str::random(10) . '.' . $extension;
        $file->storeAs('avatars', basename($name), 'public');

        $settings['avatar_path'] = $name;
        $settings['avatar_version'] = time();
        $record->update(['settings' => $settings]);

        $url = route('profile.avatar', ['v' => $settings['avatar_version']]);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'avatar_url' => $url, 'message' => 'تم تحديث الصورة الشخصية.']);
        }

        return back()->with('status', 'تم تحديث الصورة الشخصية.');
    }

    /** Remove the signed-in user's picture, so the account falls back to its initials. */
    public function deleteAvatar(Request $request): JsonResponse
    {
        $record = UserSetting::where('user_id', $request->user()->id)->first();
        $settings = $record?->settings ?? [];

        if (!empty($settings['avatar_path'])) {
            $old = storage_path('app/public/' . $settings['avatar_path']);
            if (is_file($old)) @unlink($old);
        }

        // The System page used to store a full URL under avatar_url; remove that file too.
        if (!empty($settings['avatar_url']) && preg_match('~/storage/(.+)$~', (string) $settings['avatar_url'], $m)) {
            $legacy = storage_path('app/public/' . ltrim($m[1], '/'));
            if (is_file($legacy)) @unlink($legacy);
        }

        unset($settings['avatar_path'], $settings['avatar_version'], $settings['avatar_url']);
        if ($record) $record->update(['settings' => $settings]);

        $fallback = 'https://ui-avatars.com/api/?name=' . urlencode($request->user()->name)
            . '&background=1e2d4a&color=ffffff&bold=true';

        return response()->json([
            'ok' => true,
            'avatar_url' => $fallback,
            'has_avatar' => false,
            'message' => 'تم حذف الصورة الشخصية.',
        ]);
    }
}
