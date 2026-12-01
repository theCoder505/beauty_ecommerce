<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SettingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdvertisementController extends Controller
{
    public function __construct(protected SettingService $settingService) {}

    public function index(): View
    {
        $settings = $this->settingService->all();
        return view('admin.advertisements.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'home_ad_1_image' => ['nullable', 'file', 'mimes:jpeg,png,jpg,gif,svg,webp,avif', 'max:5120'],
            'home_ad_1_url'   => ['nullable', 'string', 'max:500'],
            'home_ad_1_text'  => ['nullable', 'string', 'max:255'],
            'home_ad_2_image' => ['nullable', 'file', 'mimes:jpeg,png,jpg,gif,svg,webp,avif', 'max:5120'],
            'home_ad_2_url'   => ['nullable', 'string', 'max:500'],
            'home_ad_2_text'  => ['nullable', 'string', 'max:255'],
            'home_ad_3_image' => ['nullable', 'file', 'mimes:jpeg,png,jpg,gif,svg,webp,avif', 'max:5120'],
            'home_ad_3_url'   => ['nullable', 'string', 'max:500'],
            'home_ad_3_text'  => ['nullable', 'string', 'max:255'],
        ]);

        for ($i = 1; $i <= 3; $i++) {
            $imageKey = "home_ad_{$i}_image";
            $removeKey = "remove_home_ad_{$i}_image";
            $urlKey = "home_ad_{$i}_url";
            $textKey = "home_ad_{$i}_text";
            $activeKey = "home_ad_{$i}_active";

            // Handle image upload
            if ($request->hasFile($imageKey)) {
                $path = $request->file($imageKey)->store('advertisements', 'public');
                $this->settingService->set($imageKey, $path, false, 'advertisements');
            } elseif ($request->boolean($removeKey)) {
                $oldPath = $this->settingService->get($imageKey);
                if ($oldPath && Storage::disk('public')->exists($oldPath)) {
                    Storage::disk('public')->delete($oldPath);
                }
                $this->settingService->set($imageKey, '', false, 'advertisements');
            }

            // Handle URL
            if ($request->has($urlKey)) {
                $this->settingService->set($urlKey, (string) $request->input($urlKey, ''), false, 'advertisements');
            }

            // Handle Custom Overlay Text
            if ($request->has($textKey)) {
                $this->settingService->set($textKey, (string) $request->input($textKey, ''), false, 'advertisements');
            }

            // Handle Active state
            $isActive = $request->has($activeKey) ? '1' : '0';
            $this->settingService->set($activeKey, $isActive, false, 'advertisements');
        }

        return redirect()->route('admin.advertisements.index')->with('success', 'Homepage advertisements updated successfully.');
    }
}
