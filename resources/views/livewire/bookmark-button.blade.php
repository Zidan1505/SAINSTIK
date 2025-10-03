<button wire:click="toggle" onclick="event.stopPropagation()"
    class="m-2 absolute top-0 left-0 z-30 p-2 rounded-full transition-colors duration-300 
           {{ $bookmarked ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-600' }}">
    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
        <path d="M6 4v17l6-5 6 5V4z"/>
    </svg>
</button>
