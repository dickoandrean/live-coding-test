<?php

namespace App\Filament\Purchasing\Resources\PermintaanBarangNasionalResource\Pages;

use App\Enums\PbnStatus;
use App\Filament\Purchasing\Resources\PermintaanBarangNasionalResource;
use App\Models\Outlet;
use App\Models\PermintaanBarangNasionalItem;
use App\Models\User;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Filament\Facades\Filament;
use Filament\Resources\Pages\Page;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\WithPagination;

class LaporanPbnPage extends Page
{
    use HasPageShield;
    use WithPagination;

    protected static string $resource =
        PermintaanBarangNasionalResource::class;

    protected static ?string $title = 'Laporan PBN';

    protected static string $view =
        'filament.purchasing.resources.permintaan-barang-nasional-resource.pages.laporan-pbn-page';

    public string $period = 'weekly';

    public string $startDate = '';

    public string $endDate = '';

    public ?string $outletId = null;

    #[Locked]
    public array $appliedFilters = [];

    /**
     * Initialize page and default filters.
     */
    public function mount(): void
    {
        abort_unless(static::canAccess(), 403);

        $this->setPeriodDates();
        $this->applyFilters();
    }

    /**
     * Resolve the authenticated Filament user.
     */
    protected static function getAuthenticatedUser(): ?User
    {
        $user = Filament::auth()->user();

        return $user instanceof User ? $user : null;
    }

    /**
     * Determine page access.
     */
    public static function canAccess(array $parameters = []): bool
    {
        $user = static::getAuthenticatedUser();

        if (!$user) {
            return false;
        }

        return $user->hasRole('super_admin')
            || $user->can('page_LaporanPbnPage');
    }

    /**
     * Determine whether the user can select outlets.
     */
    #[Computed]
    public function canSelectOutlet(): bool
    {
        $user = static::getAuthenticatedUser();

        if (!$user) {
            return false;
        }

        if ($user->hasRole('super_admin')) {
            return true;
        }

        if ($user->hasRole('kepala_toko')) {
            return false;
        }

        return $user->isManagerial();
    }

    /**
     * Resolve the authorized outlet for a restricted user.
     */
    protected function getRestrictedOutletId(): string
    {
        $user = static::getAuthenticatedUser();

        abort_unless(
            $user && $user->hasRole('kepala_toko'),
            403,
            'Unauthorized outlet access.'
        );

        $assignedOutletId = $user->outlet_id;

        $currentOutletId = session('current_outlet_id')
            ?? $assignedOutletId;

        abort_unless(
            filled($assignedOutletId)
            && filled($currentOutletId)
            && (string) $currentOutletId === (string) $assignedOutletId,
            403,
            'Invalid outlet assignment.'
        );

        return (string) $currentOutletId;
    }

    /**
     * Get authorized outlet options.
     */
    #[Computed]
    public function outlets(): array
    {
        abort_unless(static::canAccess(), 403);

        $query = Outlet::query();

        if (!$this->canSelectOutlet) {
            $query->whereKey(
                $this->getRestrictedOutletId()
            );
        }

        return $query
            ->orderBy('name')
            ->pluck('name', 'id')
            ->toArray();
    }

    /**
     * Handle period changes.
     */
    public function updatedPeriod(): void
    {
        $this->setPeriodDates();
    }

    /**
     * Set default dates based on the selected period.
     */
    protected function setPeriodDates(): void
    {
        $now = now();

        switch ($this->period) {
            case 'weekly':
                $start = $now->copy()
                    ->startOfWeek(Carbon::MONDAY);

                $end = $start->copy()->addDays(6);

                break;

            case 'monthly':
                $start = $now->copy()->startOfMonth();
                $end = $now->copy()->endOfMonth();

                break;

            default:
                return;
        }

        $this->startDate = $start->toDateString();
        $this->endDate = $end->toDateString();
    }

    /**
     * Validate and apply report filters.
     */
    public function applyFilters(): void
    {
        abort_unless(static::canAccess(), 403);

        $this->outletId = $this->canSelectOutlet
            ? (filled($this->outletId) ? $this->outletId : null)
            : $this->getRestrictedOutletId();

        $validated = $this->validate([
            'period' => [
                'required',
                Rule::in(['weekly', 'monthly']),
            ],

            'startDate' => [
                'required',
                'date_format:Y-m-d',
            ],

            'endDate' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:startDate',
            ],

            'outletId' => [
                'nullable',
                Rule::exists(Outlet::class, 'id'),
            ],
        ]);

        $this->appliedFilters = $validated;

        $this->resetPage();

        unset(
            $this->records,
            $this->totalPbn,
            $this->statusCounts,
            $this->totalApprovedPbn,
            $this->totalRejectedPbn,
            $this->totalDraftPbn,
            $this->totalApprovedQty,
            $this->totalOutlets,
            $this->totalPeriodDays
        );
    }

    /**
     * Reset report filters.
     */
    public function resetFilters(): void
    {
        $this->period = 'weekly';
        $this->outletId = null;

        $this->resetValidation();

        $this->setPeriodDates();
        $this->applyFilters();
    }

    /**
     * Build the base authorized report query.
     */
    protected function getReportQuery(): Builder
    {
        abort_unless(static::canAccess(), 403);

        $query = PermintaanBarangNasionalResource::getEloquentQuery();

        $filters = $this->appliedFilters;

        $model = $query->getModel();

        $dateColumn = $model->qualifyColumn('tanggal_permintaan');
        $outletColumn = $model->qualifyColumn('outlet_id');
        $statusColumn = $model->qualifyColumn('status');

        $start = Carbon::parse($filters['startDate'])
            ->startOfDay();

        $end = Carbon::parse($filters['endDate'])
            ->addDay()
            ->startOfDay();

        $query
            ->whereIn($statusColumn, [
                PbnStatus::Approved->value,
                PbnStatus::Rejected->value,
                PbnStatus::Draft->value,
            ])
            ->where($dateColumn, '>=', $start)
            ->where($dateColumn, '<', $end);

        // Enforce outlet isolation on the backend.
        if (!$this->canSelectOutlet) {
            $query->where(
                $outletColumn,
                $this->getRestrictedOutletId()
            );
        } elseif (filled($filters['outletId'] ?? null)) {
            $query->where(
                $outletColumn,
                $filters['outletId']
            );
        }

        return $query;
    }

    /**
     * Build a report query for approved PBN only.
     */
    protected function getApprovedReportQuery(): Builder
    {
        $query = $this->getReportQuery();

        $statusColumn = $query->getModel()
            ->qualifyColumn('status');

        return $query->where(
            $statusColumn,
            PbnStatus::Approved->value
        );
    }

    /**
     * Get paginated PBN records.
     */
    #[Computed]
    public function records(): LengthAwarePaginator
    {
        $query = $this->getReportQuery();

        $model = $query->getModel();

        return $query
            ->latest($model->qualifyColumn('tanggal_permintaan'))
            ->orderByDesc($model->getQualifiedKeyName())
            ->paginate(20);
    }

    /**
     * Count PBN records by status using a single query.
     */
    #[Computed]
    public function statusCounts(): array
    {
        $query = $this->getReportQuery();

        $statusColumn = $query->getModel()
            ->qualifyColumn('status');

        return $query
            ->reorder()
            ->select($statusColumn)
            ->selectRaw('COUNT(*) AS total')
            ->groupBy($statusColumn)
            ->toBase()
            ->pluck('total', 'status')
            ->toArray();
    }

    /**
     * Count all filtered PBN records.
     */
    #[Computed]
    public function totalPbn(): int
    {
        return $this->records->total();
    }

    /**
     * Count approved PBN records.
     */
    #[Computed]
    public function totalApprovedPbn(): int
    {
        return (int) (
            $this->statusCounts[PbnStatus::Approved->value] ?? 0
        );
    }

    /**
     * Count rejected PBN records.
     */
    #[Computed]
    public function totalRejectedPbn(): int
    {
        return (int) (
            $this->statusCounts[PbnStatus::Rejected->value] ?? 0
        );
    }

    /**
     * Count draft PBN records.
     */
    #[Computed]
    public function totalDraftPbn(): int
    {
        return (int) (
            $this->statusCounts[PbnStatus::Draft->value] ?? 0
        );
    }

    /**
     * Calculate approved quantities from PBN items.
     *
     * Only items belonging to approved PBN records
     * are included in the calculation.
     */
    #[Computed]
    public function totalApprovedQty(): int|float
    {
        $approvedPbnQuery = $this->getApprovedReportQuery();

        $primaryKey = $approvedPbnQuery
            ->getModel()
            ->getQualifiedKeyName();

        $approvedPbnIds = $approvedPbnQuery
            ->reorder()
            ->select($primaryKey);

        $itemsQuery = PermintaanBarangNasionalItem::query();

        $itemModel = $itemsQuery->getModel();

        return $itemsQuery
            ->whereIn(
                $itemModel->qualifyColumn(
                    'permintaan_barang_nasional_id'
                ),
                $approvedPbnIds
            )
            ->sum(
                $itemModel->qualifyColumn('qty_approved')
            ) + 0;
    }

    /**
     * Count outlets with filtered PBN records.
     */
    #[Computed]
    public function totalOutlets(): int
    {
        $query = $this->getReportQuery();

        $column = $query->getModel()
            ->qualifyColumn('outlet_id');

        return $query
            ->distinct()
            ->count($column);
    }

    /**
     * Calculate inclusive report period days.
     */
    #[Computed]
    public function totalPeriodDays(): int
    {
        $start = Carbon::parse(
            $this->appliedFilters['startDate']
        )->startOfDay();

        $end = Carbon::parse(
            $this->appliedFilters['endDate']
        )->startOfDay();

        return (int) $start->diffInDays($end) + 1;
    }
}