<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\PostCollection;
use App\Models\Comment;
use App\Models\Genre;
use App\Models\Log;
use App\Models\Post;
use App\Models\People;
use App\Models\PostEpisode;
use App\Models\Report;
use App\Models\User;
use App\Traits\PostTrait;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Spatie\Analytics\Facades\Analytics;
use Spatie\Analytics\Period;
use Spatie\Analytics\OrderBy;
use DateTime;
class IndexController extends Controller
{
    use PostTrait;

    public function index()
    {
        $config = [
            'title' => __('Dashboard'),
            'heading' => __('Dashboard'),
            'nav' => 'dashboard',
        ];

        if (env('GOOGLE_P12') AND env('ANALYTICS_PROPERTY_ID')) {

            // Live Visitors (real-time active users)
            $data['liveVisitors'] = Cache::remember('analytic-liveVisitors', now()->addMinutes(5), function () {
                try {
                    $realtime = Analytics::get(
                        period: Period::create(now()->subMinutes(30), now()),
                        metrics: ['activeUsers'],
                    );
                    $total = 0;
                    foreach ($realtime as $visitor) {
                        $total += $visitor['activeUsers'];
                    }
                    return $total;
                } catch (\Exception $e) {
                    return 0;
                }
            });

            // Today's Visitors
            $data['todayVisitors'] = Cache::remember('analytic-todayVisitors', now()->addHours(1), function () {
                try {
                    $today = Analytics::get(
                        period: Period::create(now()->startOfDay(), now()),
                        metrics: ['activeUsers'],
                    );
                    $total = 0;
                    foreach ($today as $visitor) {
                        $total += $visitor['activeUsers'];
                    }
                    return $total;
                } catch (\Exception $e) {
                    return 0;
                }
            });

            // Last 7 Days Visitors
            $data['last7Days'] = Cache::remember('analytic-last7Days', now()->addHours(6), function () {
                try {
                    $week = Analytics::get(
                        period: Period::days(7),
                        metrics: ['activeUsers'],
                    );
                    $total = 0;
                    foreach ($week as $visitor) {
                        $total += $visitor['activeUsers'];
                    }
                    return $total;
                } catch (\Exception $e) {
                    return 0;
                }
            });

            // Year to Date Visitors
            $data['yearToDate'] = Cache::remember('analytic-yearToDate', now()->addHours(24), function () {
                try {
                    $ytd = Analytics::get(
                        period: Period::create(now()->startOfYear(), now()),
                        metrics: ['activeUsers'],
                    );
                    $total = 0;
                    foreach ($ytd as $visitor) {
                        $total += $visitor['activeUsers'];
                    }
                    return $total;
                } catch (\Exception $e) {
                    return 0;
                }
            });

            // Last Year Visitors
            $data['lastYear'] = Cache::remember('analytic-lastYear', now()->addDays(7), function () {
                try {
                    $lastYear = Analytics::get(
                        period: Period::create(now()->subYear()->startOfYear(), now()->subYear()->endOfYear()),
                        metrics: ['activeUsers'],
                    );
                    $total = 0;
                    foreach ($lastYear as $visitor) {
                        $total += $visitor['activeUsers'];
                    }
                    return $total;
                } catch (\Exception $e) {
                    return 0;
                }
            });

            // Lifetime Visitors (last 5 years)
            $data['lifetimeVisitors'] = Cache::remember('analytic-lifetimeVisitors', now()->addDays(7), function () {
                try {
                    $lifetime = Analytics::get(
                        period: Period::create(now()->subYears(5), now()),
                        metrics: ['totalUsers'],
                    );
                    $total = 0;
                    foreach ($lifetime as $visitor) {
                        $total += $visitor['totalUsers'];
                    }
                    return $total;
                } catch (\Exception $e) {
                    return 0;
                }
            });

            // Last 30 Days Visitors
            $data['last30Days'] = Cache::remember('analytic-last30Days', now()->addHours(12), function () {
                try {
                    $month = Analytics::get(
                        period: Period::days(30),
                        metrics: ['activeUsers'],
                    );
                    $total = 0;
                    foreach ($month as $visitor) {
                        $total += $visitor['activeUsers'];
                    }
                    return $total;
                } catch (\Exception $e) {
                    return 0;
                }
            });

            $data['sessions'] = Cache::remember('analytic-sessions', now()->addHours(12), function () {
                $sessions = Analytics::get(
                    period: Period::months(1),
                    metrics: ['activeUsers'],
                );
                $total = null;
                foreach ($sessions as $session) {
                    $total = $total+$session['activeUsers'];
                }
                return $total;
            });
            $data['pageViews'] = Cache::remember('analytic-pageViews', now()->addHours(12), function () {
                $sessions = Analytics::get(
                    period: Period::months(1),
                    metrics: ['screenPageViews'],
                );
                $total = null;
                foreach ($sessions as $session) {
                    $total = $total+$session['screenPageViews'];
                }
                return $total;
            });
            $data['bounceRate'] = Cache::remember('analytic-bounceRate', now()->addHours(12), function () {
                $sessions = Analytics::get(
                    period: Period::months(1),
                    metrics: ['bounceRate'],
                );
                $total = null;
                foreach ($sessions as $session) {
                    $total = $total+$session['bounceRate'];
                }
                return $total;
            });
            $data['newSessions'] = Cache::remember('analytic-newSessions', now()->addHours(12), function () {
                $newsessions = Analytics::get(
                    period: Period::months(1),
                    metrics: ['newUsers'],
                );
                $total = null;
                foreach ($newsessions as $session) {
                    $total = $total+$session['newUsers'];
                }
                return $total;
            });
            $data['popular'] = Cache::remember('analytic-popular', now()->addHours(12), function () {
                return Analytics::fetchMostVisitedPages(Period::months(1), 10);
            });
            $data['visitor'] = Cache::remember('analytic-visitors', 60 * 24, function () {
                $orderBy = [
                    OrderBy::dimension('date', false),
                    OrderBy::metric('activeUsers', false),
                ];
                return Analytics::get(
                    Period::days(15),
                    ['activeUsers'],
                    ['date'],
                    30,
                    $orderBy
                );

            });
        } else {
            $data['liveVisitors'] = 0;
            $data['todayVisitors'] = 0;
            $data['last7Days'] = 0;
            $data['yearToDate'] = 0;
            $data['lastYear'] = 0;
            $data['lifetimeVisitors'] = 0;
            $data['last30Days'] = 0;
            $data['sessions'] = 0;
            $data['pageViews'] = 0;
            $data['bounceRate'] = 0;
            $data['newSessions'] = 0;
            $data['popular'] = [];
            $data['visitor'] = [];
            $data['visitors'] = [];
            $data['date'] = [];
        }


        foreach ($data['visitor'] as $visitor) {
            $data['date'][] = date('d M',strtotime($visitor['date']));
        }
        foreach ($data['visitor'] as $visitor) {
            $data['visitors'][] = $visitor['activeUsers'];
        }

        $data['user'] = User::count();

        return view('admin.home.index', compact('config', 'data'));
    }

    public function search(Request $request)
    {
        // Filter
        $search = $request->q;

        return PostCollection::collection(Post::when($search, function ($query) use ($search) {
            return $query->searchUrl($search);
        })->limit(10)->get());
    }

    public function first(Request $request)
    {
        return $this->postjson(Post::where('id', $request->id)->first());
    }
}
