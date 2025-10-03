<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\Kost;

class KostLike extends Component
{
    public $kost;
    public $liked;
    public $comments;

    public function mount(Kost $kost)
    {
        $this->kost = $kost;
        $this->liked = Auth::check() && Auth::user()->likes()->where('kost_id', $kost->id)->exists();
        $this->comments = Auth::check() && Auth::user()->comments()->where('kost_id', $kost->id)->exists();
    }

    public function toggleLike()
    {
        if (!Auth::check()) return redirect('/login');

        $user = Auth::user();
        if ($this->liked) {
            $user->likes()->detach($this->kost->id);
            $this->liked = false;
        } else {
            $user->likes()->attach($this->kost->id);
            $this->liked = true;
        }
    }

    public function render()
    {
        $likeCount = $this->kost->likedBy()->count();
        $commentCount = $this->kost->commentBy()->count();
        return view('livewire.kost-like', ['likeCount' => $likeCount, 'commentCount' => $commentCount]);
    }
}
