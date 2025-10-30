<?php

namespace App\Services;

use App\Models\Hold;
use App\Models\Slot;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SlotService
{
    public static function availabilitySlots(): Collection
    {
        $cacheKey = Slot::CACHE_KEY_NAME;

        return Cache::remember($cacheKey, config('constants.availability_cache_ttl'), function () use ($cacheKey) {
            return Cache::lock("lock:{$cacheKey}", 2)->block(2, function () {
                return Slot::all();
            });
        });
    }

    public static function createHold(array $data): ?Hold
    {
        if (!self::checkFreeSlot($data['slot_id'])) {
            return null;
        }

        $hold = Hold::query()
            ->where('slot_id', $data['slot_id'])
            ->where('idempotency_key', $data['idempotency_key'])
            ->where('status', Hold::HELD)
            ->where('created_at', '>=',
                Carbon::now()->subMinutes(config('constants.hold_expiration'))
            )
            ->first();

        if (!$hold) {
            $hold = Hold::query()->create([
                'slot_id' => $data['slot_id'],
                'idempotency_key' => $data['idempotency_key'],
                'status' => Hold::HELD,
            ]);
        }

        return $hold;
    }

    public static function confirmHold(array $data): ?Hold
    {
        $hold = Hold::query()
            ->where('id', $data['hold_id'])
            ->where('idempotency_key', $data['idempotency_key'])
            ->where(function ($query) {
                $query->where('status', Hold::HELD)
                    ->orWhere('status', Hold::CONFIRMED);
            })
            ->where('created_at', '>=',
                Carbon::now()->subMinutes(config('constants.hold_expiration'))
            )
            ->first();

        if ($hold) {

            if ($hold->status == Hold::CONFIRMED) {
                return $hold;
            }

            if (!self::checkFreeSlot($hold->slot_id)) {
                return null;
            }

            DB::beginTransaction();

            try {
                $hold->status = Hold::CONFIRMED;
                $hold->save();

                $hold->slot()->decrement('remaining', 1);

                DB::commit();

                self::forgetCache(Slot::CACHE_KEY_NAME);
            } catch (\Exception $e) {
                Log::error("Ошибка транзакции: " . $e->getMessage());
                return null;
            }

            return $hold;
        }

        return null;

    }

    public static function cancelledHold(array $data): ?Hold
    {
        $hold = Hold::query()
            ->where('id', $data['hold_id'])
            ->where('idempotency_key', $data['idempotency_key'])
            ->where('created_at', '>=',
                Carbon::now()->subMinutes(config('constants.hold_expiration'))
            )
            ->first();

        if ($hold) {
            DB::beginTransaction();

            try {
                if ($hold->status == Hold::CONFIRMED) {
                    $hold->slot()->increment('remaining', 1);
                }

                $hold->status = Hold::CANCELLED;
                $hold->save();

                DB::commit();

                self::forgetCache(Slot::CACHE_KEY_NAME);
            } catch (\Exception $e) {
                Log::error("Ошибка транзакции: " . $e->getMessage());
                return null;
            }

            return $hold;
        }

        return $hold;
    }

    private static function checkFreeSlot(int $id): bool
    {
        $countRemaining = Slot::query()
            ->where('slot_id', $id)
            ->first('remaining');

        if ($countRemaining->remaining > 0) {
            return true;
        }

        return false;
    }

    private static function forgetCache($cacheName)
    {
        Cache::forget($cacheName);
    }

}
