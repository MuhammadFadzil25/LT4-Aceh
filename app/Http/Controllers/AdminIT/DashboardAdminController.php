<?php

namespace App\Http\Controllers\AdminIT;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Competition;
use App\Models\Event;
use App\Models\Kwarcab;
use App\Models\NewsPost;
use App\Models\Participant;
use App\Models\RegistrationAppeal;
use App\Models\RegistrationTemplate;
use App\Models\Score;
use App\Models\Team;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardAdminController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $activeEvent = Event::where('is_active', true)->first() ?? Event::firstOrFail();
        $switchedRole = session('role_admin_it');
        $effectiveRole = $user->effectiveRole();

        $teams = Team::where('event_id', $activeEvent->id)->get();

        $trashedCount = User::onlyTrashed()->count()
            + Participant::onlyTrashed()->count()
            + Competition::onlyTrashed()->count()
            + NewsPost::onlyTrashed()->count()
            + RegistrationTemplate::onlyTrashed()->count()
            + Event::onlyTrashed()->count();

        $stats = [
            'users_count' => User::where('is_active', true)->count(),
            'kwarcabs_count' => Kwarcab::count(),
            'verified_teams' => $teams->whereIn('registration_status', ['tahap_1_sah', 'tahap_2_sah'])->count(),
            'participants_count' => Participant::whereHas('team', fn ($q) => $q->where('event_id', $activeEvent->id))
                ->where('stage1_status', '!=', 'diganti_cadangan')
                ->count(),
            'competitions_count' => Competition::where('event_id', $activeEvent->id)->count(),
            'pending_appeals' => RegistrationAppeal::where('event_id', $activeEvent->id)->where('status', 'menunggu')->count(),
            'locked_late_count' => Score::whereHas('competition', fn ($q) => $q->where('event_id', $activeEvent->id))
                ->where('status', 'locked_late')
                ->count(),
            'logs_error_count' => ActivityLog::where('status', 'error')->count(),
            'trashed_count' => $trashedCount,
            'events_count' => Event::count(),
        ];

        return view('admin-it.dashboard', [
            'user' => $user,
            'activeEvent' => $activeEvent,
            'switchedRole' => $switchedRole,
            'effectiveRole' => $effectiveRole,
            'stats' => $stats,
        ]);
    }
}
