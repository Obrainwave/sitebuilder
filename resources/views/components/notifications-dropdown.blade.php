<div class="relative" x-data="{ open: false, unreadCount: {{ auth()->user()->unreadNotifications->count() }}, notifications: [] }" 
     x-init="
        fetch('{{ route('notifications.recent') }}')
            .then(response => response.json())
            .then(data => {
                notifications = data.notifications;
                unreadCount = data.unread_count;
            });
        
        // Poll for new notifications every 30 seconds
        setInterval(() => {
            fetch('{{ route('notifications.recent') }}')
                .then(response => response.json())
                .then(data => {
                    notifications = data.notifications;
                    unreadCount = data.unread_count;
                });
        }, 30000);
     ">
    <button @click="open = !open" class="relative p-2 text-gray-600 hover:text-gray-900">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9">
            </path>
        </svg>
        <span x-show="unreadCount > 0"
            class="absolute top-0 right-0 block h-2 w-2 rounded-full bg-red-500 ring-2 ring-white"></span>
        <span x-show="unreadCount > 0"
            class="absolute -top-1 -right-1 flex items-center justify-center h-5 w-5 text-xs font-bold text-white bg-red-500 rounded-full"
            x-text="unreadCount > 9 ? '9+' : unreadCount"></span>
    </button>

    <!-- Dropdown -->
    <div x-show="open" @click.away="open = false" x-cloak
        class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-lg border border-gray-200 z-50 max-h-96 overflow-y-auto">
        <div class="p-4 border-b border-gray-200 flex justify-between items-center">
            <h3 class="text-sm font-semibold text-gray-900">Notifications</h3>
            <a href="{{ route('notifications.index') }}" class="text-xs text-indigo-600 hover:text-indigo-800">View All</a>
        </div>
        
        <div class="divide-y divide-gray-200">
            <template x-if="notifications.length === 0">
                <div class="p-4 text-center text-sm text-gray-500">
                    No notifications
                </div>
            </template>
            
            <template x-for="notification in notifications" :key="notification.id">
                <a :href="notification.data.url || '#'" 
                   @click="if (!notification.read_at) { 
                       fetch('/notifications/' + notification.id + '/read', { 
                           method: 'POST', 
                           headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' } 
                       });
                       notification.read_at = new Date().toISOString();
                       if (unreadCount > 0) unreadCount--;
                   }"
                   class="block p-4 hover:bg-gray-50 transition-colors"
                   :class="notification.read_at ? 'bg-white' : 'bg-blue-50'">
                    <div class="flex items-start space-x-3">
                        <div class="flex-shrink-0">
                            <template x-if="notification.type === 'App\\Notifications\\WebsiteCreated'">
                                <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path>
                                    </svg>
                                </div>
                            </template>
                            <template x-if="notification.type === 'App\\Notifications\\WebsiteExpiring' || notification.type === 'App\\Notifications\\WebsiteExpired'">
                                <div class="w-8 h-8 bg-yellow-100 rounded-full flex items-center justify-center">
                                    <svg class="w-4 h-4 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                    </svg>
                                </div>
                            </template>
                            <template x-if="notification.type === 'App\\Notifications\\FormSubmissionReceived'">
                                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                </div>
                            </template>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm text-gray-900" x-text="notification.data.message"></p>
                            <p class="text-xs text-gray-500 mt-1" x-text="notification.created_at"></p>
                        </div>
                        <template x-if="!notification.read_at">
                            <div class="flex-shrink-0">
                                <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                            </div>
                        </template>
                    </div>
                </a>
            </template>
        </div>
        
        <div class="p-3 border-t border-gray-200">
            <form action="{{ route('notifications.read-all') }}" method="POST">
                @csrf
                <button type="submit" class="w-full text-xs text-center text-gray-600 hover:text-gray-900">
                    Mark all as read
                </button>
            </form>
        </div>
    </div>
</div>
