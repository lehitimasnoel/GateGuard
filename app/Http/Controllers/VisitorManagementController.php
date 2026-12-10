<?php

namespace App\Http\Controllers;

use App\Models\Visitor;
use Illuminate\Http\Request;

class VisitorManagementController extends Controller
{
    public function index(Request $request)
    {
        $query = Visitor::query();

        // Search by visitor name or reference code.
        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('reference_code', 'like', "%{$search}%");
            });
        }

        // Filter by registration status.
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by visit date.
        if ($request->filled('visit_date')) {
            $query->whereDate('visit_date', $request->visit_date);
        }

        $visitors = $query
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.visitors.index', compact('visitors'));
    }
}
