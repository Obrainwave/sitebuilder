@extends(auth()->user()->isAdmin() ? 'layouts.admin' : 'layouts.user')

@section('title', 'Forms - ' . $website->name)

@section('content')
<div>
        <div class="mb-6">
            <a href="{{ auth()->user()->isAdmin() ? route('admin.websites.show', $website) : route('user.dashboard') }}" class="text-indigo-600 hover:text-indigo-800 mb-4 inline-block">← Back {{ auth()->user()->isAdmin() ? 'to Website' : 'to Dashboard' }}</a>
            <h1 class="text-3xl font-bold text-gray-900">Forms for {{ $website->name }}</h1>
            <p class="text-gray-600 mt-1">Manage your website forms</p>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h2 class="text-xl font-semibold text-gray-900">All Forms</h2>
                <a href="{{ auth()->user()->isAdmin() ? route('admin.websites.forms.create', $website) : route('website.forms.create', $website) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded">
                    + Create New Form
                </a>
            </div>

            @if($forms->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Slug</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fields</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Submissions</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($forms as $form)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-base font-medium text-gray-900">{{ $form->name }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-500">{{ $form->slug }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ count($form->fields) }} fields</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $form->submissions()->count() }} submissions</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $form->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ $form->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $form->created_at->format('M d, Y') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <a href="{{ auth()->user()->isAdmin() ? route('admin.websites.forms.show', [$website, $form]) : route('website.forms.show', [$website, $form]) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">View</a>
                                        <a href="{{ auth()->user()->isAdmin() ? route('admin.websites.forms.edit', [$website, $form]) : route('website.forms.edit', [$website, $form]) }}" class="text-yellow-600 hover:text-yellow-900 mr-3">Edit</a>
                                        <form action="{{ auth()->user()->isAdmin() ? route('admin.websites.forms.destroy', [$website, $form]) : route('website.forms.destroy', [$website, $form]) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this form?');">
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
            @else
                <div class="px-6 py-12 text-center">
                    <p class="text-gray-500 text-base mb-4">No forms created yet.</p>
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.websites.forms.create', $website) : route('website.forms.create', $website) }}" class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded">
                        Create Your First Form
                    </a>
                </div>
            @endif
        </div>
</div>
@endsection
