<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\ContactMessage;
use App\Models\Download;
use App\Models\NewsArticle;
use App\Models\NewsletterSubscriber;
use App\Models\Product;
use App\Support\SiteData;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'brands' => Brand::query()->count(),
                'products' => Product::query()->count(),
                'news' => NewsArticle::query()->count(),
                'downloads' => Download::query()->count(),
                'unread_messages' => SiteData::unreadMessagesCount(),
                'subscribers' => NewsletterSubscriber::query()->count(),
            ],
            'recentMessages' => ContactMessage::query()
                ->latest()
                ->limit(5)
                ->get(),
        ]);
    }
}
