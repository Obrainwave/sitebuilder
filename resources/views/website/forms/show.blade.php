@extends(auth()->user()->isAdmin() ? 'layouts.admin' : 'layouts.user')

@section('title', 'Form: ' . $form->name)

@section('content')
<div>
        <div class="mb-6">
            <a href="{{ auth()->user()->isAdmin() ? route('admin.websites.forms.index', $website) : route('website.forms.index', $website) }}" class="text-indigo-600 hover:text-indigo-800 mb-4 inline-block">← Back to Forms</a>
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">{{ $form->name }}</h1>
                    <p class="text-gray-600 mt-1">Form Slug: <code class="bg-gray-100 px-2 py-1 rounded">{{ $form->slug }}</code></p>
                </div>
                <div class="flex space-x-2">
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.websites.forms.edit', [$website, $form]) : route('website.forms.edit', [$website, $form]) }}" class="bg-yellow-600 hover:bg-yellow-700 text-white font-bold py-3 px-6 rounded">
                        Edit Form
                    </a>
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.websites.forms.submissions.export', [$website, $form]) : route('website.forms.submissions.export', [$website, $form]) }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded">
                        Export CSV
                    </a>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <!-- Form Details -->
        <div class="bg-white shadow rounded-lg p-6 mb-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Form Details</h2>
            <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Status</dt>
                    <dd class="mt-1">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $form->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $form->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Fields</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ count($form->fields) }} fields</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Email Notifications</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $form->send_email_notification ? 'Enabled' : 'Disabled' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Store in Database</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $form->store_in_database ? 'Yes' : 'No' }}</dd>
                </div>
            </dl>

            <div class="mt-4 p-4 bg-gray-50 rounded">
                <p class="text-sm font-medium text-gray-700 mb-2">Embed Code:</p>
                <code class="text-xs bg-white p-2 rounded block">{{ '{!! render_form(' . $form->id . ') !!}' }}</code>
            </div>
        </div>

        <!-- Submissions -->
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-900">Submissions ({{ $submissions->total() }})</h2>
            </div>

            @if($submissions->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Submitted</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">IP Address</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Data Preview</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($submissions as $submission)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $submission->created_at->format('M d, Y H:i') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $submission->ip_address }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-900">
                                        @php
                                            $preview = [];
                                            foreach ($form->fields as $field) {
                                                if (isset($submission->data[$field['name']])) {
                                                    $value = $submission->data[$field['name']];
                                                    if (is_array($value)) {
                                                        $value = implode(', ', $value);
                                                    }
                                                    $preview[] = $field['label'] . ': ' . (strlen($value) > 50 ? substr($value, 0, 50) . '...' : $value);
                                                }
                                            }
                                        @endphp
                                        {{ implode(' | ', array_slice($preview, 0, 2)) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <a href="{{ auth()->user()->isAdmin() ? route('admin.websites.forms.submissions.show', [$website, $form, $submission]) : route('website.forms.submissions.show', [$website, $form, $submission]) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">View</a>
                                        <form action="{{ auth()->user()->isAdmin() ? route('admin.websites.forms.submissions.destroy', [$website, $form, $submission]) : route('website.forms.submissions.destroy', [$website, $form, $submission]) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this submission?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $submissions->links() }}
                </div>
            @else
                <div class="px-6 py-12 text-center">
                    <p class="text-gray-500 text-base">No submissions yet.</p>
                </div>
            @endif
        </div>
</div>
@endsection
