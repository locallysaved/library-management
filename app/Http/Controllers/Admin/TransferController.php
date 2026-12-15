<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TransferHistory;

class TransferController extends Controller
{
    public function index()
    {
        return view('admin.transfers.index', [
            'transfers' => TransferHistory::with(['book', 'fromBranch', 'toBranch'])
                ->orderByDesc('moved_at')
                ->orderByDesc('id')
                ->paginate(25),
        ]);
    }
}
