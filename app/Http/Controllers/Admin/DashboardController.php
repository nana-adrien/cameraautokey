<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\ContactMessage;
use App\Models\JobApplication;
use App\Models\JobOffer;
use App\Models\Order;
use App\Services\DemoFeatures;
use App\Services\MailboxSync;
use App\Services\VisitStatistics;
use App\Support\OrderStatusChart;
use App\Support\StatsPeriod;
use App\Support\TelegramConfig;
use Carbon\CarbonImmutable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Délai au-delà duquel une demande en attente est considérée en retard.
     */
    private const LATE_AFTER_HOURS = 24;

    /**
     * Nombre de jours avant la date limite à partir duquel une offre est signalée.
     */
    private const CLOSING_SOON_DAYS = 7;

    public function __invoke(MailboxSync $mailboxes): View
    {
        $mailboxes->refreshInBackground();

        $features = [
            'orders' => ! DemoFeatures::isLocked('orders_admin'),
            'appointments' => ! DemoFeatures::isLocked('appointments_admin'),
            'messages' => ! DemoFeatures::isLocked('messages_admin'),
            'recruitment' => ! DemoFeatures::isLocked('recruitment'),
            'analytics' => ! DemoFeatures::isLocked('analytics'),
        ];

        $statusCounts = Order::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $lateBefore = now()->subHours(self::LATE_AFTER_HOURS);

        // Du 1er au même jour du mois précédent, pour comparer des durées égales.
        $sameDaysLastMonth = [now()->subMonthNoOverflow()->startOfMonth(), now()->subMonthNoOverflow()];
        $last30Days = new StatsPeriod(CarbonImmutable::today()->subDays(29), CarbonImmutable::today()->endOfDay(), '30');

        return view('admin.dashboard', [
            'features' => $features,
            'todo' => [
                'orders_pending' => $statusCounts['pending'] ?? 0,
                'orders_late' => Order::where('status', 'pending')->where('created_at', '<', $lateBefore)->count(),
                'orders_emergency' => Order::where('status', 'pending')->where('emergency', true)->count(),
                'orders_in_progress' => ($statusCounts['assigned'] ?? 0) + ($statusCounts['in_progress'] ?? 0),
                'messages_unread' => ContactMessage::whereNull('read_at')->count(),
                'applications_new' => JobApplication::whereNull('read_at')->count(),
                'offers_open' => JobOffer::open()->count(),
            ],
            'inbox' => $this->inbox($features, $lateBefore),
            'recruitment' => $features['recruitment'] ? $this->recruitment() : null,
            'activity' => [
                'orders_before' => Order::whereBetween('created_at', $sameDaysLastMonth)->count(),
                'revenue_before' => Order::where('status', 'completed')->whereBetween('completed_at', $sameDaysLastMonth)->sum('estimated_price'),
                'visits' => (new VisitStatistics($last30Days))->visitsCount(),
                'visits_before' => (new VisitStatistics($last30Days->previous()))->visitsCount(),
                'orders_total' => Order::count(),
                'orders_month' => Order::where('created_at', '>=', Carbon::now()->startOfMonth())->count(),
                'revenue' => Order::where('status', 'completed')->sum('estimated_price'),
                'revenue_month' => Order::where('status', 'completed')->where('completed_at', '>=', Carbon::now()->startOfMonth())->sum('estimated_price'),
            ],
            'statuses' => OrderStatusChart::items($statusCounts),
            'chart' => $this->ordersChart(),
            'telegram' => [
                'configured' => TelegramConfig::configured(),
                'enabled' => TelegramConfig::enabled(),
                'locked' => DemoFeatures::isLocked('telegram'),
            ],
            'lockedFeatures' => collect(config('demo.locked'))->map(fn (string $feature): string => DemoFeatures::label($feature)),
        ]);
    }

    /**
     * Fil unique de tout ce qui attend une action : demandes et rendez-vous en attente,
     * messages non lus et candidatures non lues, les urgences en premier.
     *
     * @param  array<string, bool>  $features
     * @return Collection<int, array{kind: string, icon: string, title: string, subtitle: string, at: Carbon, url: string, flag: 'emergency'|'late'|null}>
     */
    private function inbox(array $features, Carbon $lateBefore): Collection
    {
        $items = collect();

        if ($features['orders']) {
            $items = $items->concat(Order::where('status', 'pending')->latest()->take(15)->get()
                ->map(fn (Order $order): array => [
                    'kind' => __('admin.dashboard.kind_order'),
                    'icon' => 'clipboard-list',
                    'title' => $order->customer_name.' · '.$order->label('need'),
                    'subtitle' => trim($order->brand_model.' · '.$order->city.' · '.$order->customer_phone, ' ·'),
                    'at' => $order->created_at,
                    'url' => route('admin.orders.show', $order),
                    'flag' => $order->emergency ? 'emergency' : ($order->created_at < $lateBefore ? 'late' : null),
                ]));
        }

        if ($features['appointments']) {
            $items = $items->concat(Appointment::where('status', 'pending')->latest()->take(15)->get()
                ->map(fn (Appointment $appointment): array => [
                    'kind' => __('admin.dashboard.kind_appointment'),
                    'icon' => 'calendar-check',
                    'title' => $appointment->name.' · '.$appointment->vehicleLabel(),
                    'subtitle' => implode(' · ', array_filter([$appointment->slotLabel(), $appointment->serviceLabel(), $appointment->phone])),
                    'at' => $appointment->created_at,
                    'url' => route('admin.appointments.show', $appointment),
                    'flag' => null,
                ]));
        }

        if ($features['messages']) {
            $items = $items->concat(ContactMessage::whereNull('read_at')->latest()->take(15)->get()
                ->map(fn (ContactMessage $message): array => [
                    'kind' => $message->typeLabel(),
                    'icon' => 'envelope',
                    'title' => $message->name.($message->subject ? ' · '.$message->subject : ''),
                    'subtitle' => str($message->message)->squish()->limit(90)->toString(),
                    'at' => $message->created_at,
                    'url' => route('admin.messages.show', $message),
                    'flag' => null,
                ]));
        }

        if ($features['recruitment']) {
            $items = $items->concat(JobApplication::with('jobOffer:id,title,title_en')->whereNull('read_at')->latest()->take(15)->get()
                ->map(fn (JobApplication $application): array => [
                    'kind' => __('admin.dashboard.kind_application'),
                    'icon' => 'file-alt',
                    'title' => $application->name.' · '.$application->jobOffer?->tr('title'),
                    'subtitle' => trim($application->email.' · '.$application->phone, ' ·'),
                    'at' => $application->created_at,
                    'url' => route('admin.applications.show', $application),
                    'flag' => null,
                ]));
        }

        return $items
            ->sortBy([fn (array $a, array $b): int => ($b['flag'] !== null) <=> ($a['flag'] !== null), fn (array $a, array $b): int => $b['at'] <=> $a['at']])
            ->take(12)
            ->values();
    }

    /**
     * Offres en ligne avec leur nombre de candidatures, et offres à surveiller.
     *
     * @return array{offers: Collection<int, JobOffer>, closing_soon: int, expired_published: int, drafts: int}
     */
    private function recruitment(): array
    {
        return [
            'offers' => JobOffer::open()
                ->withCount(['applications', 'applications as new_applications_count' => fn ($q) => $q->whereNull('read_at')])
                ->orderByRaw('closes_at is null, closes_at')
                ->take(6)
                ->get(),
            'closing_soon' => JobOffer::open()->whereNotNull('closes_at')->whereDate('closes_at', '<=', today()->addDays(self::CLOSING_SOON_DAYS))->count(),
            'expired_published' => JobOffer::where('is_published', true)->whereDate('closes_at', '<', today())->count(),
            'drafts' => JobOffer::where('is_published', false)->count(),
        ];
    }

    /**
     * Demandes reçues par jour sur les 14 derniers jours.
     *
     * @return Collection<int, array{label: string, full: string, value: int}>
     */
    private function ordersChart(): Collection
    {
        $period = new StatsPeriod(CarbonImmutable::today()->subDays(13), CarbonImmutable::today()->endOfDay(), '14');

        return $period->series(Order::where('created_at', '>=', $period->from)
            ->selectRaw('DATE(created_at) as day, COUNT(*) as total')->groupBy('day')->pluck('total', 'day')->map(fn ($total): int => (int) $total));
    }
}
