<x-layouts.app title="Notifikasi">
    <x-slot:actions><form method="POST" action="{{ route('notifications.readAll') }}">@csrf<button class="btn-secondary">Tandai semua dibaca</button></form></x-slot:actions>
    <x-card :pad="false" class="max-w-3xl">
        <ul class="divide-y divide-sand-200">
            @forelse ($items as $n)
                <li>
                    <a href="{{ route('notifications.open', $n) }}" class="flex gap-4 px-6 py-4 hover:bg-sand-50">
                        <span class="mt-1.5 w-2 h-2 rounded-full shrink-0 {{ $n->read_at ? 'bg-transparent' : 'bg-caramel-600' }}"></span>
                        <span class="flex-1">
                            <span class="block font-semibold {{ $n->read_at ? 'text-espresso-600' : '' }}">{{ $n->title }}</span>
                            <span class="block text-sm text-espresso-600">{{ $n->message }}</span>
                            <span class="block text-xs text-espresso-400 mt-1">{{ $n->created_at->diffForHumans() }}</span>
                        </span>
                    </a>
                </li>
            @empty
                <li class="px-6 py-8 text-center text-espresso-500">Belum ada notifikasi.</li>
            @endforelse
        </ul>
    </x-card>
    <div class="mt-4">{{ $items->links() }}</div>
</x-layouts.app>
