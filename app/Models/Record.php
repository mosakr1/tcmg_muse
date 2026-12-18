<?php

namespace App\Models;

use App\Support\BranchContext;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Record extends Model
{
    protected $fillable = ['module', 'data', 'created_by', 'branch_country'];

    protected function casts(): array
    {
        return ['data' => 'array'];
    }

    protected static function booted(): void
    {
        static::addGlobalScope('active_branch', function (Builder $query) {
            $user = auth()->user();
            if (!$user) return;

            $country = BranchContext::current();
            if ($user->role === 'admin' && $country === BranchContext::ALL) return;

            $query->where(function (Builder $branchQuery) use ($country) {
                $branchQuery->where('branch_country', $country)
                    ->orWhere('data->country', $country)
                    ->orWhere(function (Builder $legacyQuery) use ($country) {
                        $legacyQuery->whereNull('branch_country')
                            ->whereIn('created_by', User::query()->select('id')->where(function (Builder $userBranchQuery) use ($country) {
                                $userBranchQuery->where('country', $country);
                                if ($country === 'مصر') $userBranchQuery->orWhereNull('country');
                            }));
                    });
            });
        });

        // A record belongs to the branch of its own country field, otherwise to the current branch.
        static::saving(function (Record $record) {
            $data = $record->data;
            if (!is_array($data)) {
                return;
            }

            $user = auth()->user();
            if (!array_key_exists('country', $data) && !($user && $user->role !== 'admin')) {
                return;
            }

            if ($user && $user->role !== 'admin') {
                // Users outside the admin account always write into their own branch.
                $data['country'] = BranchContext::current();
                $record->data = $data;
            }

            $country = $data['country'] ?? null;
            $record->branch_country = in_array($country, BranchContext::COUNTRIES, true)
                ? $country
                : ($record->getOriginal('branch_country') ?: BranchContext::forNewRecord());
        });
    }
}
