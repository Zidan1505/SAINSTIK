<div class="w-full p-4">
    <div class="mb-6">
        @auth
            <div class="flex flex-col sm:flex-row gap-2">
                <textarea wire:model.defer="newComment" rows="2"
                    class="flex-1 p-3 border rounded-lg shadow-sm focus:ring-2 focus:ring-blue-400 focus:border-transparent transition-all resize-none"
                    placeholder="Tulis komentar..."></textarea>
                <button wire:click="addComment"
                    class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-md transition-colors">
                    Kirim
                </button>
            </div>
        @else
            <p class="text-gray-500 italic">Login untuk berkomentar</p>
        @endauth
    </div>

    <div class="space-y-2">
        @foreach ($comments as $comment)
            <div class="bg-white rounded-xl shadow hover:shadow-lg transition-shadow p-4 flex gap-2">
                <div class="flex-1">
                    <div class="flex justify-between items-start mb-1">
                        <p class="font-semibold text-gray-800">{{ $comment->user->name }}</p>
                        <span class="text-xs text-gray-400">{{ $comment->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="text-gray-700">{{ $comment->comment }}</p>
                </div>
            </div>
        @endforeach
    </div>
</div>
