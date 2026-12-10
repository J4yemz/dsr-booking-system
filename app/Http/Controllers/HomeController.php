<?php

namespace App\Http\Controllers;

use App\Enums\CottageStatus;
use App\Models\Cottage;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the public beach resort landing page.
     */
    public function index(): View
    {
        $cottages = Cottage::query()
            ->where('status', CottageStatus::Available)
            ->orderBy('id')
            ->get();

        return view('welcome', [
            'cottages' => $cottages,
        ]);
    }
}
