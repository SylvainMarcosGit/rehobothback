<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\RegistrationResource;
use App\Models\Formation;
use App\Models\Publication;
use App\Models\Registration;
use App\Models\Video;

class DashboardController extends Controller
{
    public function index()
    {
        $totalRegistrations = Registration::count();

        $byFormation = Formation::query()
            ->orderBy('sort_order')
            ->withCount('registrations')
            ->get()
            ->map(fn ($f) => [
                'id'    => $f->id,
                'day'   => $f->day,
                'color' => $f->color,
                'count' => $f->registrations_count,
            ]);

        $recent = Registration::query()->latest('id')->limit(5)->get();

        // Évolution des inscriptions par date (colonne `date` au format ISO YYYY-MM-DD).
        $overTime = Registration::query()
            ->selectRaw('date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->map(fn ($r) => ['date' => $r->date, 'count' => (int) $r->count]);

        $topVideos = Video::query()
            ->orderByDesc('views')
            ->limit(5)
            ->get(['id', 'title', 'views', 'formation_id'])
            ->map(fn ($v) => [
                'id'          => (string) $v->id,
                'title'       => $v->title,
                'views'       => (int) $v->views,
                'formationId' => $v->formation_id,
            ]);

        return response()->json([
            'totals' => [
                'registrations' => $totalRegistrations,
                'videos'        => Video::count(),
                'publications'  => Publication::count(),
                'badges'        => Registration::where('badge_downloaded', true)->count(),
            ],
            'registrationsByFormation' => $byFormation,
            'registrationsOverTime'    => $overTime,
            'topVideos'                => $topVideos,
            'recentRegistrations'      => RegistrationResource::collection($recent),
        ]);
    }
}
