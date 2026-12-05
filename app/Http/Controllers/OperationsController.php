<?php

namespace App\Http\Controllers;

use App\Support\DemoCatalog;
use Illuminate\View\View;

class OperationsController extends Controller
{
    public function dashboard(): View
    {
        return view('operations.dashboard', [
            'page' => 'dashboard',
            'sites' => DemoCatalog::sites(),
            'guards' => DemoCatalog::guards(),
            'weapons' => DemoCatalog::featuredWeapons(),
            'deployment' => DemoCatalog::deployment(),
            'inventory' => DemoCatalog::inventory(),
            'feed' => DemoCatalog::feed(),
            'map' => DemoCatalog::mapSummary(),
        ]);
    }

    public function personnel(): View
    {
        return view('operations.personnel', [
            'page' => 'personnel',
            'guards' => DemoCatalog::guards(),
        ]);
    }

    public function sites(): View
    {
        return view('operations.sites', [
            'page' => 'sites',
            'sites' => DemoCatalog::sites(),
        ]);
    }

    public function assets(): View
    {
        return view('operations.assets', [
            'page' => 'assets',
            'weapons' => DemoCatalog::weapons(),
            'inventory' => DemoCatalog::inventory(),
        ]);
    }

    public function incidents(): View
    {
        return view('operations.incidents', [
            'page' => 'incidents',
            'incidents' => DemoCatalog::incidents(),
            'guards' => DemoCatalog::guards(),
        ]);
    }

    public function reports(): View
    {
        return view('operations.reports', [
            'page' => 'reports',
            'audit' => DemoCatalog::audit(),
            'inventory' => DemoCatalog::inventory(),
        ]);
    }

    public function settings(): View
    {
        return view('operations.settings', [
            'page' => 'settings',
        ]);
    }
}
