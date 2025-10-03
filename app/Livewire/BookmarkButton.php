<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\Kost;

class BookmarkButton extends Component
{
    protected $listeners = ['bookmarkUpdated' => 'handleBookmarkToggled'];
    public $kost;
    public $bookmarked;

    public function mount(Kost $kost)
    {
        $this->kost = $kost;
        $this->bookmarked = Auth::check() ? Auth::user()->bookmarks()->where('kost_id', $kost->id)->exists() : false;
    }
    public function handleBookmarkToggled($kostId)
    {
        if ($this->kost->id === $kostId) {
            // Sync state dengan database
            $this->bookmarked = Auth::user()->bookmarks()->where('kost_id', $kostId)->exists();
        }
    }

    public function toggle()
    {
        if (!Auth::check())
            return redirect('/login');

        $user = Auth::user();

        if ($this->bookmarked) {
            $user->bookmarks()->detach($this->kost->id);
            $this->bookmarked = false;
        } else {
            $user->bookmarks()->attach($this->kost->id);
            $this->bookmarked = true;
        }


        // Emit event ke parent / sidebar jika ingin update
        $this->dispatch('bookmarkUpdated', $this->kost->id); // <-- pastikan Component extend Livewire\Component
    }

    public function render()
    {
        return view('livewire.bookmark-button');
    }
}
