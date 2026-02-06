@php
    $form = $form ?? null;
    if (!$form || !$form->is_active) {
        return;
    }
@endphp

<form action="{{ route('forms.submit', ['website' => $form->website_id, 'form' => $form->id]) }}" method="POST" enctype="multipart/form-data" class="form-builder-form">
    @csrf
    
    @if($form->spam_protection)
        <!-- Honeypot field (hidden from users) -->
        <input type="text" name="website_url" style="position: absolute; left: -9999px;" tabindex="-1" autocomplete="off">
    @endif

    @foreach($form->fields as $field)
        <div class="mb-4">
            <label for="field_{{ $field['name'] }}" class="block text-sm font-medium text-gray-700 mb-1">
                {{ $field['label'] }}
                @if($field['required'] ?? false)
                    <span class="text-red-500">*</span>
                @endif
            </label>

            @if($field['type'] === 'textarea')
                <textarea 
                    name="{{ $field['name'] }}" 
                    id="field_{{ $field['name'] }}" 
                    rows="4"
                    class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                    @if($field['required'] ?? false) required @endif
                >{{ old($field['name']) }}</textarea>

            @elseif($field['type'] === 'select')
                <select 
                    name="{{ $field['name'] }}" 
                    id="field_{{ $field['name'] }}"
                    class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                    @if($field['required'] ?? false) required @endif
                >
                    <option value="">Select...</option>
                    @foreach(($field['options'] ?? []) as $option)
                        <option value="{{ $option }}" {{ old($field['name']) == $option ? 'selected' : '' }}>{{ $option }}</option>
                    @endforeach
                </select>

            @elseif($field['type'] === 'radio')
                <div class="space-y-2">
                    @foreach(($field['options'] ?? []) as $option)
                        <label class="flex items-center">
                            <input 
                                type="radio" 
                                name="{{ $field['name'] }}" 
                                value="{{ $option }}"
                                class="mr-2"
                                {{ old($field['name']) == $option ? 'checked' : '' }}
                                @if($field['required'] ?? false) required @endif
                            >
                            <span>{{ $option }}</span>
                        </label>
                    @endforeach
                </div>

            @elseif($field['type'] === 'checkbox')
                <div class="space-y-2">
                    @foreach(($field['options'] ?? []) as $option)
                        <label class="flex items-center">
                            <input 
                                type="checkbox" 
                                name="{{ $field['name'] }}[]" 
                                value="{{ $option }}"
                                class="mr-2"
                                {{ in_array($option, (array)old($field['name'], [])) ? 'checked' : '' }}
                            >
                            <span>{{ $option }}</span>
                        </label>
                    @endforeach
                </div>

            @elseif($field['type'] === 'file')
                <input 
                    type="file" 
                    name="{{ $field['name'] }}" 
                    id="field_{{ $field['name'] }}"
                    class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100"
                    @if($field['required'] ?? false) required @endif
                >

            @else
                <input 
                    type="{{ $field['type'] }}" 
                    name="{{ $field['name'] }}" 
                    id="field_{{ $field['name'] }}"
                    value="{{ old($field['name']) }}"
                    class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                    @if($field['required'] ?? false) required @endif
                >
            @endif

            @error($field['name'])
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    @endforeach

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="mt-6">
        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded">
            Submit
        </button>
    </div>
</form>
