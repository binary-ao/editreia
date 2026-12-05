<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PublishStatus;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ContactMessage;
use App\Models\GalleryImage;
use App\Models\Media;
use App\Models\NewsPost;
use App\Models\Organization;
use App\Models\Page;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $canMessages = $request->user()->can('manage-messages');

        // Conteúdos actualizados recentemente (projectos, serviços, páginas).
        $recent = collect()
            ->merge(Project::latest('updated_at')->take(5)->get()->map(fn ($p) => [
                'type' => 'Projecto', 'title' => $p->title, 'status' => $p->status->label(), 'updated_at' => $p->updated_at,
                'url' => route('admin.projects.edit', $p),
            ]))
            ->merge(Service::latest('updated_at')->take(5)->get()->map(fn ($s) => [
                'type' => 'Serviço', 'title' => $s->title, 'status' => $s->status->label(), 'updated_at' => $s->updated_at,
                'url' => route('admin.services.edit', $s),
            ]))
            ->merge(Page::latest('updated_at')->take(5)->get()->map(fn ($p) => [
                'type' => 'Página', 'title' => $p->title, 'status' => $p->is_published ? 'Publicada' : 'Oculta', 'updated_at' => $p->updated_at,
                'url' => route('admin.pages.edit', $p),
            ]))
            ->sortByDesc('updated_at')
            ->take(8)
            ->values();

        return view('admin.dashboard', [
            'stats' => [
                'projects' => Project::count(),
                'projects_published' => Project::where('status', PublishStatus::Published)->count(),
                'projects_draft' => Project::where('status', PublishStatus::Draft)->count(),
                'services' => Service::count(),
                'services_published' => Service::where('status', PublishStatus::Published)->count(),
                'messages' => ContactMessage::count(),
                'messages_unread' => ContactMessage::unread()->count(),
                'gallery' => GalleryImage::count(),
                'news' => NewsPost::count(),
                'news_published' => NewsPost::published()->count(),
                'organizations' => Organization::count(),
                'placeholders' => Media::where('is_placeholder', true)->count(),
            ],
            'canMessages' => $canMessages,
            'recentMessages' => $canMessages ? ContactMessage::inbox()->latest()->take(5)->get() : collect(),
            'recent' => $recent,
            'activity' => ActivityLog::with('user')->latest('created_at')->take(10)->get(),
        ]);
    }
}
