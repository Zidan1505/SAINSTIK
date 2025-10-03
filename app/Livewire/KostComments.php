<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Kost;
use App\Models\Comment;
use Illuminate\Support\Facades\Auth;

class KostComments extends Component
{
    public $kost;
    public $newComment;

    protected $rules = [
        'newComment' => 'required|string|max:500'
    ];

    public function mount(Kost $kost)
    {
        $this->kost = $kost;
    }

    public function addComment()
    {
        if (!Auth::check()) return redirect('/login');
        $this->validate();

        Comment::create([
            'user_id' => Auth::id(),
            'kost_id' => $this->kost->id,
            'comment' => $this->newComment
        ]);

        $this->newComment = '';
        $this->dispatch('commentAdded');
    }

    public function render()
    {
        $comments = Comment::where('kost_id', $this->kost->id)
            ->latest()
            ->with('user')
            ->get();
        return view('livewire.kost-comments', ['comments' => $comments]);
    }
}
