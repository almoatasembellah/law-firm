<?php
declare(strict_types=1);

final class DashboardController
{
    public function index(): void
    {
        View::render('admin/dashboard', [
            'title'   => 'Dashboard',
            'active'  => 'dashboard',
            'counts'  => ContactRequest::counts(),
            'latest'  => ContactRequest::latest(6),
            'clients' => Client::all(),
            'stats'   => Stat::all(),
        ]);
    }
}
