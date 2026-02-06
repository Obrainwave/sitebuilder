<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Form;
use App\Models\Website;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class FormController extends Controller
{
    /**
     * Display a listing of forms for a website.
     */
    public function index(Website $website)
    {
        // Ensure user owns this website
        if ($website->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $forms = $website->forms()->latest()->get();

        return view('website.forms.index', compact('website', 'forms'));
    }

    /**
     * Show the form for creating a new form.
     */
    public function create(Website $website)
    {
        // Ensure user owns this website
        if ($website->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        return view('website.forms.create', compact('website'));
    }

    /**
     * Store a newly created form.
     */
    public function store(Request $request, Website $website)
    {
        // Ensure user owns this website
        if ($website->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'fields' => 'required|array|min:1',
            'fields.*.label' => 'required|string|max:255',
            'fields.*.name' => 'required|string|max:255',
            'fields.*.type' => 'required|in:text,email,textarea,select,checkbox,radio,file,number,tel,url',
            'fields.*.required' => 'boolean',
            'fields.*.options' => 'nullable|array',
            'success_message' => 'nullable|string|max:500',
            'send_email_notification' => 'boolean',
            'notification_email' => 'nullable|email|required_if:send_email_notification,1',
            'store_in_database' => 'boolean',
            'spam_protection' => 'boolean',
        ]);

        $slug = Form::generateSlug($validated['name'], $website->id);

        $form = $website->forms()->create([
            'name' => $validated['name'],
            'slug' => $slug,
            'fields' => $validated['fields'],
            'success_message' => $validated['success_message'] ?? 'Thank you! Your form has been submitted successfully.',
            'send_email_notification' => $validated['send_email_notification'] ?? false,
            'notification_email' => $validated['notification_email'] ?? null,
            'store_in_database' => $validated['store_in_database'] ?? true,
            'spam_protection' => $validated['spam_protection'] ?? true,
            'is_active' => true,
        ]);

        return redirect()->route('website.forms.index', $website)
            ->with('success', 'Form created successfully.');
    }

    /**
     * Display the specified form.
     */
    public function show(Website $website, Form $form)
    {
        // Ensure user owns this website
        if ($website->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        // Ensure form belongs to website
        if ($form->website_id !== $website->id) {
            abort(404);
        }

        $submissions = $form->submissions()->latest()->paginate(20);

        return view('website.forms.show', compact('website', 'form', 'submissions'));
    }

    /**
     * Show the form for editing the specified form.
     */
    public function edit(Website $website, Form $form)
    {
        // Ensure user owns this website
        if ($website->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        // Ensure form belongs to website
        if ($form->website_id !== $website->id) {
            abort(404);
        }

        return view('website.forms.edit', compact('website', 'form'));
    }

    /**
     * Update the specified form.
     */
    public function update(Request $request, Website $website, Form $form)
    {
        // Ensure user owns this website
        if ($website->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        // Ensure form belongs to website
        if ($form->website_id !== $website->id) {
            abort(404);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'fields' => 'required|array|min:1',
            'fields.*.label' => 'required|string|max:255',
            'fields.*.name' => 'required|string|max:255',
            'fields.*.type' => 'required|in:text,email,textarea,select,checkbox,radio,file,number,tel,url',
            'fields.*.required' => 'boolean',
            'fields.*.options' => 'nullable|array',
            'success_message' => 'nullable|string|max:500',
            'send_email_notification' => 'boolean',
            'notification_email' => 'nullable|email|required_if:send_email_notification,1',
            'store_in_database' => 'boolean',
            'spam_protection' => 'boolean',
            'is_active' => 'boolean',
        ]);

        // Update slug if name changed
        if ($form->name !== $validated['name']) {
            $validated['slug'] = Form::generateSlug($validated['name'], $website->id);
        }

        $form->update($validated);

        return redirect()->route('website.forms.index', $website)
            ->with('success', 'Form updated successfully.');
    }

    /**
     * Remove the specified form.
     */
    public function destroy(Website $website, Form $form)
    {
        // Ensure user owns this website
        if ($website->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        // Ensure form belongs to website
        if ($form->website_id !== $website->id) {
            abort(404);
        }

        $form->delete();

        return redirect()->route('website.forms.index', $website)
            ->with('success', 'Form deleted successfully.');
    }
}
