@extends(auth()->user()->isAdmin() ? 'layouts.admin' : 'layouts.user')

@section('title', 'Edit Form - ' . $website->name)

@section('content')
<div>
        <div class="mb-6">
            <a href="{{ auth()->user()->isAdmin() ? route('admin.websites.forms.index', $website) : route('website.forms.index', $website) }}" class="text-indigo-600 hover:text-indigo-800 mb-4 inline-block">← Back to Forms</a>
            <h1 class="text-3xl font-bold text-gray-900">Edit Form: {{ $form->name }}</h1>
        </div>

        <form action="{{ auth()->user()->isAdmin() ? route('admin.websites.forms.update', [$website, $form]) : route('website.forms.update', [$website, $form]) }}" method="POST" class="bg-white shadow rounded-lg p-6 space-y-6">
            @csrf
            @method('PUT')

            <!-- Form Name -->
            <div>
                <label for="name" class="block text-base font-medium text-gray-700 mb-2">Form Name</label>
                <input type="text" name="name" id="name" value="{{ old('name', $form->name) }}" required class="block w-full px-4 py-3 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                @error('name')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Form Fields -->
            <div>
                <div class="flex justify-between items-center mb-4">
                    <label class="block text-base font-medium text-gray-700">Form Fields</label>
                    <button type="button" id="add-field" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">
                        + Add Field
                    </button>
                </div>
                <div id="fields-container" class="space-y-4">
                    <!-- Fields will be populated from existing form -->
                </div>
            </div>

            <!-- Success Message -->
            <div>
                <label for="success_message" class="block text-base font-medium text-gray-700 mb-2">Success Message</label>
                <textarea name="success_message" id="success_message" rows="2" class="block w-full px-4 py-3 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('success_message', $form->success_message) }}</textarea>
            </div>

            <!-- Email Notification -->
            <div>
                <label class="flex items-center">
                    <input type="checkbox" name="send_email_notification" value="1" {{ old('send_email_notification', $form->send_email_notification) ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                    <span class="ml-2 text-base text-gray-700">Send email notification on submission</span>
                </label>
            </div>

            <div id="email-field" style="display: {{ old('send_email_notification', $form->send_email_notification) ? 'block' : 'none' }};">
                <label for="notification_email" class="block text-base font-medium text-gray-700 mb-2">Notification Email</label>
                <input type="email" name="notification_email" id="notification_email" value="{{ old('notification_email', $form->notification_email) }}" class="block w-full px-4 py-3 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                @error('notification_email')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Storage Options -->
            <div>
                <label class="flex items-center">
                    <input type="checkbox" name="store_in_database" value="1" {{ old('store_in_database', $form->store_in_database) ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                    <span class="ml-2 text-base text-gray-700">Store submissions in database</span>
                </label>
            </div>

            <!-- Spam Protection -->
            <div>
                <label class="flex items-center">
                    <input type="checkbox" name="spam_protection" value="1" {{ old('spam_protection', $form->spam_protection) ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                    <span class="ml-2 text-base text-gray-700">Enable spam protection (rate limiting & honeypot)</span>
                </label>
            </div>

            <!-- Active Status -->
            <div>
                <label class="flex items-center">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $form->is_active) ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                    <span class="ml-2 text-base text-gray-700">Form is active</span>
                </label>
            </div>

            <!-- Submit Buttons -->
            <div class="flex items-center justify-end space-x-4 pt-4 border-t">
                <a href="{{ auth()->user()->isAdmin() ? route('admin.websites.forms.index', $website) : route('website.forms.index', $website) }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-3 px-6 rounded">
                    Cancel
                </a>
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded">
                    Update Form
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let fieldIndex = 0;
    const container = document.getElementById('fields-container');
    const addFieldBtn = document.getElementById('add-field');
    const emailCheckbox = document.querySelector('input[name="send_email_notification"]');
    const emailField = document.getElementById('email-field');

    // Existing form fields
    const existingFields = @json($form->fields);

    // Toggle email field visibility
    emailCheckbox.addEventListener('change', function() {
        emailField.style.display = this.checked ? 'block' : 'none';
        if (this.checked) {
            document.getElementById('notification_email').setAttribute('required', 'required');
        } else {
            document.getElementById('notification_email').removeAttribute('required');
        }
    });

    // Add new field
    addFieldBtn.addEventListener('click', function() {
        addField();
    });

    function addField(fieldData = null) {
        const index = fieldIndex++;
        const field = fieldData || {
            label: '',
            name: '',
            type: 'text',
            required: false,
            options: []
        };

        const optionsText = Array.isArray(field.options) ? field.options.join('\n') : '';

        const fieldHtml = `
            <div class="border border-gray-300 rounded-lg p-4 field-item" data-index="${index}">
                <div class="flex justify-between items-center mb-3">
                    <span class="text-sm font-medium text-gray-700">Field ${index + 1}</span>
                    <button type="button" class="remove-field text-red-600 hover:text-red-800 text-sm">Remove</button>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Field Label</label>
                        <input type="text" name="fields[${index}][label]" value="${field.label || ''}" required class="field-label block w-full px-3 py-2 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Field Name</label>
                        <input type="text" name="fields[${index}][name]" value="${field.name || ''}" required class="field-name block w-full px-3 py-2 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Field Type</label>
                        <select name="fields[${index}][type]" class="field-type block w-full px-3 py-2 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="text" ${field.type === 'text' ? 'selected' : ''}>Text</option>
                            <option value="email" ${field.type === 'email' ? 'selected' : ''}>Email</option>
                            <option value="textarea" ${field.type === 'textarea' ? 'selected' : ''}>Textarea</option>
                            <option value="number" ${field.type === 'number' ? 'selected' : ''}>Number</option>
                            <option value="tel" ${field.type === 'tel' ? 'selected' : ''}>Phone</option>
                            <option value="url" ${field.type === 'url' ? 'selected' : ''}>URL</option>
                            <option value="select" ${field.type === 'select' ? 'selected' : ''}>Select Dropdown</option>
                            <option value="radio" ${field.type === 'radio' ? 'selected' : ''}>Radio Buttons</option>
                            <option value="checkbox" ${field.type === 'checkbox' ? 'selected' : ''}>Checkbox</option>
                            <option value="file" ${field.type === 'file' ? 'selected' : ''}>File Upload</option>
                        </select>
                    </div>
                    <div>
                        <label class="flex items-center mt-6">
                            <input type="checkbox" name="fields[${index}][required]" value="1" ${field.required ? 'checked' : ''} class="rounded border-gray-300 text-indigo-600">
                            <span class="ml-2 text-sm text-gray-700">Required field</span>
                        </label>
                    </div>
                </div>

                <div class="options-field" style="display: ${['select', 'radio', 'checkbox'].includes(field.type) ? 'block' : 'none'};">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Options (one per line)</label>
                    <textarea name="fields[${index}][options]" rows="3" class="field-options block w-full px-3 py-2 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">${optionsText}</textarea>
                    <p class="mt-1 text-xs text-gray-500">Enter one option per line</p>
                </div>
            </div>
        `;

        container.insertAdjacentHTML('beforeend', fieldHtml);

        // Auto-generate field name from label
        const fieldItem = container.querySelector(`[data-index="${index}"]`);
        const labelInput = fieldItem.querySelector('.field-label');
        const nameInput = fieldItem.querySelector('.field-name');
        
        labelInput.addEventListener('blur', function() {
            if (!nameInput.value) {
                nameInput.value = this.value.toLowerCase().replace(/[^a-z0-9]+/g, '_').replace(/^_+|_+$/g, '');
            }
        });

        // Show/hide options field based on type
        const typeSelect = fieldItem.querySelector('.field-type');
        const optionsField = fieldItem.querySelector('.options-field');
        
        typeSelect.addEventListener('change', function() {
            if (['select', 'radio', 'checkbox'].includes(this.value)) {
                optionsField.style.display = 'block';
            } else {
                optionsField.style.display = 'none';
            }
        });
    }

    // Remove field
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-field')) {
            e.target.closest('.field-item').remove();
        }
    });

    // Load existing fields
    existingFields.forEach(field => {
        addField(field);
    });
});
</script>
@endsection
