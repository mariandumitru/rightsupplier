<x-app-layout>
    <h1 class="text-xl mb-4">Unread Notifications</h1>
    @forelse($unreadNotifications as $notification)
        <div class="p-4 mb-2 bg-white shadow-sm rounded">
            <strong>{{ $notification->title }}</strong>
            <p>{{ $notification->description }}</p>
            <a href="{{ $notification->url }}"
               onclick="event.preventDefault(); document.getElementById('markAsRead-{{$notification->id}}').submit();">
                View
            </a>

{{--            <form id="markAsRead-{{$notification->id}}"--}}
{{--                  action="{{ route('notifications.read', $notification->id) }}"--}}
{{--                  method="POST"--}}
{{--                  style="display: none;">--}}
{{--                @csrf--}}
{{--                @method('PATCH')--}}
{{--            </form>--}}
        </div>
    @empty
        <p>No unread notifications.</p>
    @endforelse

    {{ $unreadNotifications->links() }}
</x-app-layout>
