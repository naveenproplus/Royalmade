<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        Setting::setValue('app_date_format', 'Y-m-d');
        Setting::setValue('app_time_format', 'H:i:s');
        Setting::setValue('app_date_time_format', 'Y-m-d H:i');
        Setting::setValue('app_logo', '');
        Setting::setValue('app_address', '');
        Setting::setValue('app_email', '');
        Setting::setValue('app_mobile', '');
        Setting::setValue('app_whatsapp', '');
        Setting::setValue('app_facebook', '');
        Setting::setValue('app_instagram', '');
        Setting::setValue('app_twitter', '');
        Setting::setValue('app_linkedin', '');
        Setting::setValue('is_backup', '1');
        Setting::setValue('app_index_layout', 'list');
        Setting::setValue('attendance_allow_away_from_site', '0');
        Setting::setValue('attendance_geofence_meters', '500');
        }
}
