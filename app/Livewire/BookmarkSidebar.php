<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\Kost;

class BookmarkSidebar extends Component
{
    public $bookmarks = [];

    protected $listeners = ['bookmarkUpdated' => 'loadBookmarks'];

    public function mount()
    {
        $this->loadBookmarks();
    }

    public function loadBookmarks()
    {
        if (Auth::check()) {
            $this->bookmarks = Auth::user()->bookmarks()->latest()->get();
        } else {
            $this->bookmarks = [];
        }
    }

    public function render()
    {
        return view('livewire.bookmark-sidebar');
    }
}
