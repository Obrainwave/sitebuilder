@extends(auth()->user()->isAdmin() ? 'layouts.admin' : 'layouts.user')

@section('title', 'Theme Settings - ' . $website->name)

@section('content')
<div>
        <div class="mb-6">
            <a href="{{ auth()->user()->isAdmin() ? route('admin.websites.show', $website) : route('user.dashboard') }}" class="text-indigo-600 hover:text-indigo-800 mb-4 inline-block">← Back</a>
            <h1 class="text-3xl font-bold text-gray-900">Theme Settings</h1>
            <p class="text-gray-600 mt-1">Configure header and footer for all pages of {{ $website->name }}</p>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ auth()->user()->isAdmin() ? route('admin.websites.theme-settings.update', $website) : route('websites.theme-settings.update', $website) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            @php
                $generalSettings = $website->settings->general_settings ?? [];
                $header = $themeSettings['header'] ?? [];
                $footer = $themeSettings['footer'] ?? [];
            @endphp

            <!-- Header Section -->
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Header / Navigation</h2>
                <p class="text-sm text-gray-600 mb-6">Configure the top navigation bar (applies to all pages)</p>

                <div class="space-y-4">
                    <div>
                        <label for="header_login_button_text" class="block text-base font-medium text-gray-700 mb-2">Login Button Text</label>
                        <input type="text" name="header[login_button_text]" id="header_login_button_text" 
                            value="{{ old('header.login_button_text', $header['login_button_text'] ?? 'Log in') }}" 
                            class="block w-full px-4 py-3 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label for="header_get_started_button_text" class="block text-base font-medium text-gray-700 mb-2">Get Started Button Text</label>
                        <input type="text" name="header[get_started_button_text]" id="header_get_started_button_text" 
                            value="{{ old('header.get_started_button_text', $header['get_started_button_text'] ?? 'Get started') }}" 
                            class="block w-full px-4 py-3 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label for="header_header_center_label" class="block text-base font-medium text-gray-700 mb-2">Center Label Text</label>
                        <input type="text" name="header[header_center_label]" id="header_header_center_label" 
                            value="{{ old('header.header_center_label', $header['header_center_label'] ?? '') }}" 
                            class="block w-full px-4 py-3 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            placeholder="Enter center label text (optional)">
                        <p class="mt-1 text-xs text-gray-500">Bold text displayed in the center of the header</p>
                    </div>

                    <div>
                        <label for="header_header_center_label_color" class="block text-base font-medium text-gray-700 mb-2">Center Label Color</label>
                        <div class="flex items-center space-x-3">
                            <input type="color" name="header[header_center_label_color]" id="header_header_center_label_color" 
                                value="{{ old('header.header_center_label_color', $header['header_center_label_color'] ?? '#1f2937') }}" 
                                class="h-10 w-20 rounded border border-gray-300 cursor-pointer">
                            <input type="text" name="header[header_center_label_color]" 
                                value="{{ old('header.header_center_label_color', $header['header_center_label_color'] ?? '#1f2937') }}" 
                                class="flex-1 px-4 py-2 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                pattern="^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$">
                        </div>
                    </div>

                    <div>
                        <label for="header_header_background_color" class="block text-base font-medium text-gray-700 mb-2">Header Background Color</label>
                        <div class="flex items-center space-x-3">
                            <input type="color" name="header[header_background_color]" id="header_header_background_color" 
                                value="{{ old('header.header_background_color', $header['header_background_color'] ?? '#ffffff') }}" 
                                class="h-10 w-20 rounded border border-gray-300 cursor-pointer">
                            <input type="text" name="header[header_background_color]" 
                                value="{{ old('header.header_background_color', $header['header_background_color'] ?? '#ffffff') }}" 
                                class="flex-1 px-4 py-2 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                pattern="^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$">
                        </div>
                    </div>

                    <div>
                        <label for="header_header_text_color" class="block text-base font-medium text-gray-700 mb-2">Header Text Color</label>
                        <div class="flex items-center space-x-3">
                            <input type="color" name="header[header_text_color]" id="header_header_text_color" 
                                value="{{ old('header.header_text_color', $header['header_text_color'] ?? '#1f2937') }}" 
                                class="h-10 w-20 rounded border border-gray-300 cursor-pointer">
                            <input type="text" name="header[header_text_color]" 
                                value="{{ old('header.header_text_color', $header['header_text_color'] ?? '#1f2937') }}" 
                                class="flex-1 px-4 py-2 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                pattern="^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$">
                        </div>
                    </div>

                    <div>
                        <label for="header_header_primary_color" class="block text-base font-medium text-gray-700 mb-2">Primary Color (Logo & Button)</label>
                        <div class="flex items-center space-x-3">
                            <input type="color" name="header[header_primary_color]" id="header_header_primary_color" 
                                value="{{ old('header.header_primary_color', $header['header_primary_color'] ?? '#00D9FF') }}" 
                                class="h-10 w-20 rounded border border-gray-300 cursor-pointer">
                            <input type="text" name="header[header_primary_color]" 
                                value="{{ old('header.header_primary_color', $header['header_primary_color'] ?? '#00D9FF') }}" 
                                class="flex-1 px-4 py-2 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                pattern="^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer Section -->
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Footer</h2>
                <p class="text-sm text-gray-600 mb-6">Configure the footer (applies to all pages)</p>

                <div class="space-y-4">
                    <div>
                        <label for="footer_footer_background_color" class="block text-base font-medium text-gray-700 mb-2">Footer Background Color</label>
                        <div class="flex items-center space-x-3">
                            <input type="color" name="footer[footer_background_color]" id="footer_footer_background_color" 
                                value="{{ old('footer.footer_background_color', $footer['footer_background_color'] ?? '#1f2937') }}" 
                                class="h-10 w-20 rounded border border-gray-300 cursor-pointer">
                            <input type="text" name="footer[footer_background_color]" 
                                value="{{ old('footer.footer_background_color', $footer['footer_background_color'] ?? '#1f2937') }}" 
                                class="flex-1 px-4 py-2 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                pattern="^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$">
                        </div>
                    </div>

                    <div>
                        <label for="footer_footer_text_color" class="block text-base font-medium text-gray-700 mb-2">Footer Text Color</label>
                        <div class="flex items-center space-x-3">
                            <input type="color" name="footer[footer_text_color]" id="footer_footer_text_color" 
                                value="{{ old('footer.footer_text_color', $footer['footer_text_color'] ?? '#ffffff') }}" 
                                class="h-10 w-20 rounded border border-gray-300 cursor-pointer">
                            <input type="text" name="footer[footer_text_color]" 
                                value="{{ old('footer.footer_text_color', $footer['footer_text_color'] ?? '#ffffff') }}" 
                                class="flex-1 px-4 py-2 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                pattern="^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$">
                        </div>
                    </div>

                    <div>
                        <label for="footer_footer_copyright" class="block text-base font-medium text-gray-700 mb-2">Copyright Text</label>
                        <input type="text" name="footer[footer_copyright]" id="footer_footer_copyright" 
                            value="{{ old('footer.footer_copyright', $footer['footer_copyright'] ?? '© 2024 Chime. All rights reserved.') }}" 
                            class="block w-full px-4 py-3 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label for="footer_footer_link_1_text" class="block text-base font-medium text-gray-700 mb-2">Footer Link 1 Text</label>
                            <input type="text" name="footer[footer_link_1_text]" id="footer_footer_link_1_text" 
                                value="{{ old('footer.footer_link_1_text', $footer['footer_link_1_text'] ?? 'About') }}" 
                                class="block w-full px-4 py-3 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label for="footer_footer_link_1_url" class="block text-base font-medium text-gray-700 mb-2">Footer Link 1 URL</label>
                            <input type="text" name="footer[footer_link_1_url]" id="footer_footer_link_1_url" 
                                value="{{ old('footer.footer_link_1_url', $footer['footer_link_1_url'] ?? '#') }}" 
                                class="block w-full px-4 py-3 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label for="footer_footer_link_2_text" class="block text-base font-medium text-gray-700 mb-2">Footer Link 2 Text</label>
                            <input type="text" name="footer[footer_link_2_text]" id="footer_footer_link_2_text" 
                                value="{{ old('footer.footer_link_2_text', $footer['footer_link_2_text'] ?? 'Privacy') }}" 
                                class="block w-full px-4 py-3 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label for="footer_footer_link_2_url" class="block text-base font-medium text-gray-700 mb-2">Footer Link 2 URL</label>
                            <input type="text" name="footer[footer_link_2_url]" id="footer_footer_link_2_url" 
                                value="{{ old('footer.footer_link_2_url', $footer['footer_link_2_url'] ?? '#') }}" 
                                class="block w-full px-4 py-3 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label for="footer_footer_link_3_text" class="block text-base font-medium text-gray-700 mb-2">Footer Link 3 Text</label>
                            <input type="text" name="footer[footer_link_3_text]" id="footer_footer_link_3_text" 
                                value="{{ old('footer.footer_link_3_text', $footer['footer_link_3_text'] ?? 'Terms') }}" 
                                class="block w-full px-4 py-3 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label for="footer_footer_link_3_url" class="block text-base font-medium text-gray-700 mb-2">Footer Link 3 URL</label>
                            <input type="text" name="footer[footer_link_3_url]" id="footer_footer_link_3_url" 
                                value="{{ old('footer.footer_link_3_url', $footer['footer_link_3_url'] ?? '#') }}" 
                                class="block w-full px-4 py-3 text-base rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="flex items-center justify-end space-x-4 pt-4">
                <a href="{{ auth()->user()->isAdmin() ? route('admin.websites.show', $website) : route('user.dashboard') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-3 px-6 rounded">
                    Cancel
                </a>
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded">
                    Save Theme Settings
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Sync color pickers with text inputs
    document.querySelectorAll('input[type="color"]').forEach(function(colorInput) {
        const textInput = colorInput.nextElementSibling;
        if (textInput && textInput.tagName === 'INPUT') {
            colorInput.addEventListener('input', function() {
                textInput.value = this.value;
            });
            textInput.addEventListener('input', function() {
                if (/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/.test(this.value)) {
                    colorInput.value = this.value;
                }
            });
        }
    });
});
</script>
@endsection
