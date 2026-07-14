<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Post;
use App\Models\Service;
use App\Models\Subscriber;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'stats' => [
                ['label' => 'Services', 'value' => Service::count(), 'icon' => 'fa-shirt', 'color' => '#0d6efd'],
                ['label' => 'Customers', 'value' => User::where('role', 'customer')->count(), 'icon' => 'fa-users', 'color' => '#20c997'],
                ['label' => 'Blog Posts', 'value' => Post::count(), 'icon' => 'fa-newspaper', 'color' => '#fd7e14'],
                ['label' => 'Testimonials', 'value' => Testimonial::count(), 'icon' => 'fa-quote-right', 'color' => '#6f42c1'],
                ['label' => 'Team Members', 'value' => TeamMember::count(), 'icon' => 'fa-user-tie', 'color' => '#d63384'],
                ['label' => 'Subscribers', 'value' => Subscriber::count(), 'icon' => 'fa-paper-plane', 'color' => '#0dcaf0'],
                ['label' => 'Unread Messages', 'value' => ContactMessage::where('is_read', false)->count(), 'icon' => 'fa-envelope', 'color' => '#dc3545'],
                ['label' => 'Staff', 'value' => User::whereIn('role', User::STAFF_ROLES)->count(), 'icon' => 'fa-user-shield', 'color' => '#198754'],
            ],
            'recentMessages' => ContactMessage::latest()->limit(5)->get(),
        ]);
    }
}
