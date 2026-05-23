<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Carbon\Carbon;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function dashboard()
    {
        /** @var Member $member */
        $member = auth('member')->user();
        $borrowings = $member->borrowings()->with('book')->orderByDesc('borrowed_at')->get();
        $activeBorrowings = $borrowings->where('status', 'borrowed');
        $returnedBorrowings = $borrowings->where('status', 'returned');
        $overdueBorrowings = $activeBorrowings->filter(function ($borrowing) {
            return $borrowing->due_date && $borrowing->due_date->lt(Carbon::now());
        });
        $totalFine = $borrowings->sum(fn ($borrowing) => $borrowing->current_fine);

        return view('member.dashboard', compact(
            'member',
            'borrowings',
            'activeBorrowings',
            'returnedBorrowings',
            'overdueBorrowings',
            'totalFine'
        ));
    }
}
