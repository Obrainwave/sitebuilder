<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreWebsiteRequest;
use App\Http\Requests\Admin\UpdateWebsiteRequest;
use App\Models\Theme;
use App\Models\User;
use App\Models\Website;
use App\Models\WebsiteSetting;
use App\Notifications\WebsiteCreated;
use Illuminate\Http\Request;

class WebsiteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $websites = Website::with(['user', 'theme'])
            ->latest()
            ->paginate(15);

        return view('admin.websites.index', compact('websites'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::where('is_active', true)
            ->whereHas('role', function ($query) {
                $query->where('slug', 'user');
            })
            ->get();

        $themes = Theme::where('is_active', true)->get();

        return view('admin.websites.create', compact('users', 'themes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreWebsiteRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = true;
        $data['is_expired'] = false;

        $website = Website::create($data);

        // Create default website settings
        WebsiteSetting::create([
            'website_id' => $website->id,
            'language' => 'en',
            'timezone' => 'UTC',
            'maintenance_mode' => false,
        ]);

        // Send notification to website owner
        $website->load('user');
        // if ($website->user) {
        //     try{
        //     $website->user->notify(new WebsiteCreated($website));
        //     }catch(Exception $e){
        //         \Log::error($e);
        //     }
        // }

        return redirect()->route('admin.websites.index')
            ->with('success', 'Website created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Website $website)
    {
        $website->load(['user', 'theme', 'settings']);
        return view('admin.websites.show', compact('website'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Website $website)
    {
        $users = User::where('is_active', true)
            ->whereHas('role', function ($query) {
                $query->where('slug', 'user');
            })
            ->get();

        $themes = Theme::where('is_active', true)->get();

        $website->load('settings');

        return view('admin.websites.edit', compact('website', 'users', 'themes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateWebsiteRequest $request, Website $website)
    {
        $data = $request->validated();
        $data['is_active'] = $request->has('is_active') ? true : false;

        // Check expiry
        if ($website->expiry_date && $website->expiry_date->isPast()) {
            $data['is_expired'] = true;
        } else {
            $data['is_expired'] = false;
        }

        $website->update($data);

        return redirect()->route('admin.websites.index')
            ->with('success', 'Website updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Website $website)
    {
        $website->delete();

        return redirect()->route('admin.websites.index')
            ->with('success', 'Website deleted successfully.');
    }

    /**
     * Toggle website active status.
     */
    public function toggleActive(Website $website)
    {
        $website->update(['is_active' => !$website->is_active]);

        return redirect()->back()
            ->with('success', 'Website status updated successfully.');
    }

    /**
     * Extend website expiry date.
     */
    public function extendExpiry(Request $request, Website $website)
    {
        $request->validate([
            'expiry_date' => ['required', 'date', 'after:today'],
        ]);

        $website->update([
            'expiry_date' => $request->expiry_date,
            'is_expired' => false,
        ]);

        return redirect()->back()
            ->with('success', 'Website expiry date extended successfully.');
    }
}
