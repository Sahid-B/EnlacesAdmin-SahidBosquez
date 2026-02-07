<?php
namespace App\Controllers;

class DashboardController
{
    public function index()
    {
      
        try {
            $links = db()->query('SELECT * FROM links ORDER BY id DESC')->get();
        } catch (\PDOException $e) {
           
            $links = [];
        }

        try {
            $users = db()->query('SELECT * FROM users ORDER BY id ASC')->get();
        } catch (\PDOException $e) {
           
            $users = [];
        }

        $stats = \calculate_dashboard_stats($links, $users);

        return view('dashboard.template', [
            'stats' => $stats
        ]);
    }
}
