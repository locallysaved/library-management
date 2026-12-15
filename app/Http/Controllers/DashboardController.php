<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Branch;
use App\Models\LoanHistory;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        if ($user->isStaff()) {
            return view('dashboard', [
                'stats' => [
                    'Eksemplāri' => Book::count(),
                    'Filiāles' => Branch::count(),
                    'Lasītāji' => User::where('role_id', User::ROLES['user'])->count(),
                    'Izsniegti' => Book::whereNotNull('user_id')->count(),
                    'Nokavēti' => Book::whereNotNull('user_id')->whereDate('due_date', '<', today())->count(),
                ],
                'current' => null,
                'history' => null,
            ]);
        }

        return view('dashboard', [
            'stats' => null,
            'current' => Book::with('branch')->where('user_id', $user->id)->orderBy('due_date')->get(),
            'history' => LoanHistory::with(['book', 'returnedBranch'])
                ->where('user_id', $user->id)
                ->orderByDesc('returned_at')
                ->paginate(10),
        ]);
    }
}
