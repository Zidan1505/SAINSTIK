<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bookmark;

class BookmarkController extends Controller
{
    public function toggle($kostId)
    {
        $user = auth()->user();

        $bookmark = Bookmark::where('user_id', $user->id)
            ->where('kost_id', $kostId)
            ->first();

        if ($bookmark) {
            $bookmark->delete();
            return response()->json(['status' => '0']);
        } else {
            Bookmark::create([
                'user_id' => $user->id,
                'kost_id' => $kostId
            ]);
            return response()->json(['status' => '1']);
        }
    }
}

