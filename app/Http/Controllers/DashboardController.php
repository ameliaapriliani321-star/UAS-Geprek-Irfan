<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;

class DashboardController extends Controller
{
    public function index(): RedirectResponse
    {
        return match (auth()->user()->role) {
            User::ROLE_PEMILIK => redirect()->route('reports.rekap'),
            User::ROLE_KASIR => redirect()->route('orders.index'),
            User::ROLE_DAPUR => redirect()->route('kitchen.index'),
            default => abort(403),
        };
    }
}
