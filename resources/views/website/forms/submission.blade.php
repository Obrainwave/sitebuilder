@extends(auth()->user()->isAdmin() ? 'layouts.admin' : 'layouts.user')

@section('title', 'Submission Details')

@section('content')
<div>
        <div class="mb-6">
            <a href="{{ auth()->user()->isAdmin() ? route('admin.websites.forms.show', [$website, $form]) : route('website.forms.show', [$website, $form]) }}" class="text-indigo-600 hover:text-indigo-800 mb-4 inline-block">← Back to Form</a>
            <h1 class="text-3xl font-bold text-gray-900">Submission Details</h1>
            <p class="text-gray-600 mt-1">Submitted on {{ $submission->created_at->format('F d, Y \a\t H:i') }}</p>
        </div>

        <div class="bg-white shadow rounded-lg p-6 mb-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Submission Information</h2>
            <dl class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Submitted At</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $submission->created_at->format('M d, Y H:i:s') }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">IP Address</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $submission->ip_address }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">User Agent</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $submission->user_agent }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Spam Status</dt>
                    <dd class="mt-1">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $submission->is_spam ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                            {{ $submission->is_spam ? 'Marked as Spam' : 'Not Spam' }}
                        </span>
                    </dd>
                </div>
            </dl>
        </div>

        <div class="bg-white shadow rounded-lg p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Form Data</h2>
            <dl class="space-y-4">
                @foreach($form->fields as $field)
                    <div class="border-b border-gray-200 pb-4">
                        <dt class="text-sm font-medium text-gray-500 mb-1">{{ $field['label'] }}</dt>
                        <dd class="text-base text-gray-900">
                            @if(isset($submission->data[$field['name']]))
                                @php
                                    $value = $submission->data[$field['name']];
                                @endphp
                                @if(is_array($value))
                                    {{ implode(', ', $value) }}
                                @elseif($field['type'] === 'file' && $value)
                                    <a href="{{ asset('storage/' . $value) }}" target="_blank" class="text-indigo-600 hover:text-indigo-800">Download File</a>
                                @else
                                    {{ $value ?: '(empty)' }}
                                @endif
                            @else
                                <em class="text-gray-400">Not provided</em>
                            @endif
                        </dd>
                    </div>
                @endforeach
            </dl>
        </div>

        <div class="mt-6 flex justify-end">
            <form action="{{ auth()->user()->isAdmin() ? route('admin.websites.forms.submissions.destroy', [$website, $form, $submission]) : route('website.forms.submissions.destroy', [$website, $form, $submission]) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this submission?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-6 rounded">
                    Delete Submission
                </button>
            </form>
        </div>
</div>
@endsection
