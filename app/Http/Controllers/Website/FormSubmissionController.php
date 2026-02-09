<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Form;
use App\Models\FormSubmission;
use App\Models\Website;
use App\Notifications\FormSubmissionReceived;
use App\Services\FileSecurityService;
use App\Services\BrevoEmailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;

class FormSubmissionController extends Controller
{
    protected $brevoEmailService;

    public function __construct(BrevoEmailService $brevoEmailService)
    {
        $this->brevoEmailService = $brevoEmailService;
    }
    /**
     * Handle form submission from public-facing website.
     */
    public function store(Request $request, Website $website, Form $form)
    {
        // Check if form is active
        if (!$form->is_active) {
            abort(404);
        }

        // Ensure form belongs to website
        if ($form->website_id !== $website->id) {
            abort(404);
        }

        // Spam protection: Rate limiting
        if ($form->spam_protection) {
            $key = 'form_submission:' . $request->ip() . ':' . $form->id;
            if (RateLimiter::tooManyAttempts($key, 5)) {
                return back()->withErrors(['error' => 'Too many submissions. Please try again later.'])->withInput();
            }
            RateLimiter::hit($key, 60); // 5 attempts per minute
        }

        // Honeypot field (hidden field that should be empty)
        if ($request->filled('website_url')) {
            // Bot detected
            return back()->with('success', 'Thank you! Your form has been submitted successfully.');
        }

        // Build validation rules from form fields
        $rules = [];
        foreach ($form->fields as $field) {
            $fieldRules = [];
            
            if ($field['required'] ?? false) {
                $fieldRules[] = 'required';
            } else {
                $fieldRules[] = 'nullable';
            }

            // Type-specific validation
            switch ($field['type']) {
                case 'email':
                    $fieldRules[] = 'email';
                    break;
                case 'number':
                    $fieldRules[] = 'numeric';
                    break;
                case 'file':
                    $fieldRules[] = 'file';
                    $fieldRules[] = 'max:10240'; // 10MB max
                    break;
                case 'url':
                    $fieldRules[] = 'url';
                    break;
                case 'tel':
                    $fieldRules[] = 'regex:/^[+]?[(]?[0-9]{1,4}[)]?[-\s.]?[(]?[0-9]{1,4}[)]?[-\s.]?[0-9]{1,9}$/';
                    break;
            }

            $rules[$field['name']] = $fieldRules;
        }

        $validated = $request->validate($rules);

        // Prepare submission data
        $submissionData = [];
        foreach ($form->fields as $field) {
            $value = $validated[$field['name']] ?? null;
            
            // Handle file uploads
            if ($field['type'] === 'file' && $request->hasFile($field['name'])) {
                $file = $request->file($field['name']);
                $fileSecurity = new FileSecurityService();
                
                // Security scan (allow documents for form submissions)
                $scanResult = $fileSecurity->scanFile($file, 'any');
                if (!$scanResult['safe']) {
                    return back()->withErrors([$field['name'] => $scanResult['message']])->withInput();
                }
                
                // Sanitize filename
                $sanitizedFilename = $fileSecurity->sanitizeFileName($file->getClientOriginalName());
                $path = $file->storeAs('form-submissions/' . $website->id . '/' . $form->id, $sanitizedFilename, 'public');
                $value = $path;
            }

            $submissionData[$field['name']] = $value;
        }

        // Store submission if enabled
        $submission = null;
        if ($form->store_in_database) {
            $submission = FormSubmission::create([
                'form_id' => $form->id,
                'website_id' => $website->id,
                'data' => $submissionData,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'is_spam' => false,
            ]);

            // Log form submission
            \App\Models\AuditLog::logCustom('form_submission', "Form '{$form->name}' submitted", $website->id, [
                'form_id' => $form->id,
                'submission_id' => $submission->id,
            ]);

            // Send in-app notification to website owner
            $website->load('user');
            if ($website->user && $submission) {
                $website->user->notify(new FormSubmissionReceived($form, $submission, $website));
            }
        }

        // Send email notification if enabled
        if ($form->send_email_notification && $form->notification_email) {
            try {
                $this->brevoEmailService->send(
                    $form->notification_email,
                    'New Form Submission: ' . $form->name . ' - ' . $website->name,
                    'emails.form-submission',
                    [
                        'form' => $form,
                        'submission' => $submissionData,
                        'website' => $website,
                    ]
                );
            } catch (\Exception $e) {
                // Log error but don't fail the submission
                \Log::error('Failed to send form submission email: ' . $e->getMessage());
            }
        }

        return back()->with('success', $form->success_message ?? 'Thank you! Your form has been submitted successfully.');
    }

    /**
     * Display a specific submission.
     */
    public function show(Website $website, Form $form, FormSubmission $submission)
    {
        // Ensure user owns this website
        if ($website->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        // Ensure submission belongs to form and website
        if ($submission->form_id !== $form->id || $submission->website_id !== $website->id) {
            abort(404);
        }

        return view('website.forms.submission', compact('website', 'form', 'submission'));
    }

    /**
     * Delete a submission.
     */
    public function destroy(Website $website, Form $form, FormSubmission $submission)
    {
        // Ensure user owns this website
        if ($website->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        // Ensure submission belongs to form and website
        if ($submission->form_id !== $form->id || $submission->website_id !== $website->id) {
            abort(404);
        }

        $submission->delete();

        return redirect()->route('website.forms.show', [$website, $form])
            ->with('success', 'Submission deleted successfully.');
    }

    /**
     * Export submissions as CSV.
     */
    public function export(Website $website, Form $form)
    {
        // Ensure user owns this website
        if ($website->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        // Ensure form belongs to website
        if ($form->website_id !== $website->id) {
            abort(404);
        }

        $submissions = $form->submissions()->latest()->get();

        $filename = $form->slug . '_submissions_' . date('Y-m-d') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($submissions, $form) {
            $file = fopen('php://output', 'w');

            // Write header row
            $header = ['Submitted At', 'IP Address'];
            foreach ($form->fields as $field) {
                $header[] = $field['label'];
            }
            fputcsv($file, $header);

            // Write data rows
            foreach ($submissions as $submission) {
                $row = [
                    $submission->created_at->format('Y-m-d H:i:s'),
                    $submission->ip_address,
                ];
                foreach ($form->fields as $field) {
                    $value = $submission->data[$field['name']] ?? '';
                    if (is_array($value)) {
                        $value = implode(', ', $value);
                    }
                    $row[] = $value;
                }
                fputcsv($file, $row);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
