<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\District;
use App\Models\Pincode;
use App\Models\State;

trait ResolvesAddress
{
    protected function addressFor(string $stateName, string $districtName): array
    {
        $state = State::query()->where('name', $stateName)->first();
        $district = $state
            ? District::query()->where('state_id', $state->id)->where('name', $districtName)->first()
            : null;
        $city = $district
            ? City::query()->where('district_id', $district->id)->orderBy('id')->first()
            : null;
        $pincode = $district
            ? Pincode::query()->where('district_id', $district->id)->orderBy('id')->first()
            : null;

        return [
            'state_id' => $state?->id,
            'district_id' => $district?->id,
            'city_id' => $city?->id,
            'pincode_id' => $pincode?->id,
        ];
    }
}
