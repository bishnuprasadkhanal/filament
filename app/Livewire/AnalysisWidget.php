<?php

namespace App\Livewire;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Card;
use App\Models\Appointment;
use App\Models\ContactUs;
use App\Models\Project;
use App\Models\Service;
use App\Models\TeamMember;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class AnalysisWidget extends BaseWidget
{
    protected static ?int $sort = -2;
    protected static bool $isLazy = false;

    protected function getCards(): array
    {
        // Cache results for 5 minutes to improve performance
        $cacheDuration = now()->addMinutes(2);

        // Get all counts with a single optimized query for each group
        $appointmentCounts = Cache::remember('appointment_counts', $cacheDuration, function () {
            return $this->getAppointmentCounts();
        });

        $contactCounts = Cache::remember('contact_counts', $cacheDuration, function () {
            return $this->getContactCounts();
        });

        return [
            // Top Row - Overview Stats
            Card::make('Total Services', $this->safeCount(Service::class))
                ->description('Available services')
                ->descriptionIcon('heroicon-o-wrench')
                ->color('primary')
                ->chart([7, 2, 10, 3, 15, 4, 17])
                ->chartColor('primary'),

            Card::make('Total Team', $this->safeCount(TeamMember::class))
                ->description('Team members')
                ->descriptionIcon('heroicon-o-user-group')
                ->color('info')
                ->chart([3, 10, 5, 8, 12, 15])
                ->chartColor('info'),

            // Bottom Row - Contact Requests
            Card::make('Total Contact Requests', $contactCounts['total'])
                ->description('All inquiries')
                ->descriptionIcon('heroicon-o-envelope')
                ->color('primary')
                ->chart($this->getContactChartData('total'))
                ->chartColor('primary'),
        ];
    }

    /**
     * Get appointment counts in a single query
     */
    protected function getAppointmentCounts(): array
    {
        try {
            return Appointment::selectRaw('
                COUNT(*) as total,
                SUM(CASE WHEN status = "pending" THEN 1 ELSE 0 END) as pending,
                SUM(CASE WHEN status = "completed" THEN 1 ELSE 0 END) as completed
            ')->first()->toArray();
        } catch (\Exception $e) {
            return ['total' => 0, 'pending' => 0, 'completed' => 0];
        }
    }

    /**
     * Get contact counts in a single query
     */
    protected function getContactCounts(): array
    {
        try {
            return ContactUs::selectRaw('
                COUNT(*) as total,
                SUM(CASE WHEN status = 0 THEN 1 ELSE 0 END) as pending,
                SUM(CASE WHEN status = 1 THEN 1 ELSE 0 END) as resolved
            ')->first()->toArray();
        } catch (\Exception $e) {
            return ['total' => 0, 'pending' => 0, 'resolved' => 0];
        }
    }

    /**
     * Safely count records with fallback
     */
    protected function safeCount($model): int
    {
        try {
            return $model::count();
        } catch (\Exception $e) {
            return 0;
        }
    }

    /**
     * Get chart data for appointments
     */
    protected function getAppointmentChartData(string $type): array
    {
        try {
            $query = Appointment::selectRaw('DATE(created_at) as date, COUNT(*) as count')
                ->groupBy('date')
                ->orderBy('date', 'asc')
                ->limit(7);

            if ($type === 'pending') {
                $query->where('status', 'pending');
            } elseif ($type === 'completed') {
                $query->where('status', 'completed');
            }

            $data = Cache::remember("appointment_chart_{$type}", now()->addMinutes(2), function () use ($query) {
                $result = $query->get()->pluck('count')->toArray();
                return array_pad($result, -7, 0); // Ensure 7 data points
            });

            return $data;
        } catch (\Exception $e) {
            Log::error("Error fetching appointment chart data ($type): " . $e->getMessage());
            return [0, 0, 0, 0, 0, 0, 0];
        }
    }

    /**
     * Get chart data for contact requests
     */
    protected function getContactChartData(string $type): array
    {
        // Placeholder data: Replace with actual time-series data if available
        $data = [
            'total' => [8, 12, 15, 18, 20, 22, 25],
            'pending' => [4, 6, 8, 10, 12, 9, 7],
            'resolved' => [4, 6, 7, 8, 8, 13, 18], // Reusing existing chart data for resolved
        ];

        // Return data for the requested type or fallback to zeros
        return $data[$type] ?? [0, 0, 0, 0, 0, 0, 0];
    }
}
