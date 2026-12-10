<?php

namespace App\Http\Requests;

use App\Models\Schedule;
use App\Models\TourPackage;
use Closure;
use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        /** @var TourPackage $package */
        $package = $this->route('package');

        return [
            'schedule_id' => ['required', 'integer', function (string $attribute, mixed $value, Closure $fail) use ($package): void {
                $schedule = Schedule::find($value);
                if (! $schedule || $schedule->tour_package_id !== $package->id || $schedule->departure_date->isPast()) {
                    $fail(__('Jadwal yang dipilih tidak tersedia.'));
                }
            }],
            'participants' => ['required', 'integer', 'min:1', 'max:'.$package->max_participants],
            'customer_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['required', 'string', 'max:30'],
        ];
    }
}
