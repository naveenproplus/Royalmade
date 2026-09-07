<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    /**
     * Display the settings page.
     */
    public function index()
    {
        $this->authorize('View Settings');
        
        $settings = Setting::pluck('value', 'key')->toArray();
        
        return view('settings.index', compact('settings'));
    }

    /**
     * Update the settings.
     */
    public function update(Request $request)
    {
        $this->authorize('Edit Settings');
        
        $request->validate([
            'app_date_format' => 'required|string',
            'app_time_format' => 'required|string',
            'app_date_time_format' => 'required|string',
            'app_address' => 'nullable|string|max:500',
            'app_email' => 'nullable|email',
            'app_mobile' => 'nullable|string|max:20',
            'app_whatsapp' => 'nullable|string|max:20',
            'app_facebook' => 'nullable|url',
            'app_instagram' => 'nullable|url',
            'app_twitter' => 'nullable|url',
            'app_linkedin' => 'nullable|url',
            'app_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_backup' => 'nullable|in:0,1',
            'app_index_layout' => 'required|in:list,grid',
            'attendance_allow_away_from_site' => 'nullable|in:0,1',
            'attendance_geofence_meters' => 'required|integer|min:50|max:50000',
        ]);

        try {
            // Handle logo upload
            if ($request->hasFile('app_logo')) {
                $oldLogo = Setting::getValue('app_logo');
                if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
                    Storage::disk('public')->delete($oldLogo);
                }
                
                $logoPath = $request->file('app_logo')->store('settings', 'public');
                Setting::setValue('app_logo', $logoPath);
            }

            // Update all other settings
            $settingsToUpdate = [
                'app_date_format',
                'app_time_format',
                'app_date_time_format',
                'app_address',
                'app_email',
                'app_mobile',
                'app_whatsapp',
                'app_facebook',
                'app_instagram',
                'app_twitter',
                'app_linkedin',
                'is_backup',
                'app_index_layout',
                'attendance_allow_away_from_site',
                'attendance_geofence_meters',
            ];

            foreach ($settingsToUpdate as $key) {
                if ($request->has($key)) {
                    Setting::setValue($key, $request->input($key));
                }
            }

            return redirect()->route('settings.index')
                ->with('success', 'Settings updated successfully.');
                
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to update settings: ' . $e->getMessage());
        }
    }
}
