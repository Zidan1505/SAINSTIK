<div class=" flex">
    <div class="absolute bottom-0 right-0 m-2 flex items-center space-x-2">
        <button wire:click="toggleLike" onclick="event.stopPropagation()"
            class="px-3 py-1 rounded {{ $liked ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-600' }}">
            <svg class="h-4 w-4 text-yellow-500" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                viewBox="0 0 576 512"><!--!Font Awesome Free v7.0.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.-->
                <path
                    d="M309.5-18.9c-4.1-8-12.4-13.1-21.4-13.1s-17.3 5.1-21.4 13.1L193.1 125.3 33.2 150.7c-8.9 1.4-16.3 7.7-19.1 16.3s-.5 18 5.8 24.4l114.4 114.5-25.2 159.9c-1.4 8.9 2.3 17.9 9.6 23.2s16.9 6.1 25 2L288.1 417.6 432.4 491c8 4.1 17.7 3.3 25-2s11-14.2 9.6-23.2L441.7 305.9 556.1 191.4c6.4-6.4 8.6-15.8 5.8-24.4s-10.1-14.9-19.1-16.3L383 125.3 309.5-18.9z" />
            </svg>
        </button>
        <span>{{ $likeCount }}</span>
    </div>
    <div class="absolute bottom-0 left-0 m-2 flex items-center space-x-2">
        <div class="px-3 py-1 rounded">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                viewBox="0 0 640 640"><!--!Font Awesome Free v7.0.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.-->
                <path
                    d="M416 208C416 305.2 330 384 224 384C197.3 384 171.9 379 148.8 370L67.2 413.2C57.9 418.1 46.5 416.4 39 409C31.5 401.6 29.8 390.1 34.8 380.8L70.4 313.6C46.3 284.2 32 247.6 32 208C32 110.8 118 32 224 32C330 32 416 110.8 416 208zM416 576C321.9 576 243.6 513.9 227.2 432C347.2 430.5 451.5 345.1 463 229.3C546.3 248.5 608 317.6 608 400C608 439.6 593.7 476.2 569.6 505.6L605.2 572.8C610.1 582.1 608.4 593.5 601 601C593.6 608.5 582.1 610.2 572.8 605.2L491.2 562C468.1 571 442.7 576 416 576z" />
            </svg>
        </div>
        <span>{{ $commentCount }}</span>
    </div>

</div>
