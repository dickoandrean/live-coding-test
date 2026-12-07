<x-filament-panels::page>

    {{-- Report Filters --}}
    <x-filament::section heading="Filter Laporan" description="Pilih periode, rentang tanggal, dan outlet.">

        <form wire:submit="applyFilters" class="space-y-4">

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">

                {{-- Period --}}
                <div class="space-y-2">

                    <label for="period" class="text-sm font-medium">
                        Mode Periode
                    </label>

                    <x-filament::input.wrapper>
                        <x-filament::input.select id="period" wire:model.live="period">
                            <option value="weekly">
                                Mingguan
                            </option>

                            <option value="monthly">
                                Bulanan
                            </option>
                        </x-filament::input.select>
                    </x-filament::input.wrapper>

                    @error('period')
                        <p class="text-sm text-danger-600">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                {{-- Start Date --}}
                <div class="space-y-2">

                    <label for="startDate" class="text-sm font-medium">
                        Tanggal Mulai
                    </label>

                    <x-filament::input.wrapper>
                        <x-filament::input id="startDate" type="date" wire:model="startDate" />
                    </x-filament::input.wrapper>

                    @error('startDate')
                        <p class="text-sm text-danger-600">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                {{-- End Date --}}
                <div class="space-y-2">

                    <label for="endDate" class="text-sm font-medium">
                        Tanggal Akhir
                    </label>

                    <x-filament::input.wrapper>
                        <x-filament::input id="endDate" type="date" wire:model="endDate" />
                    </x-filament::input.wrapper>

                    @error('endDate')
                        <p class="text-sm text-danger-600">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                {{-- Outlet --}}
                <div class="space-y-2">

                    <label for="outletId" class="text-sm font-medium">
                        Outlet
                    </label>

                    <x-filament::input.wrapper :disabled="!$this->canSelectOutlet">
                        <x-filament::input.select id="outletId" wire:model="outletId"
                            :disabled="!$this->canSelectOutlet">

                            @if ($this->canSelectOutlet)
                                <option value="">
                                    Semua Outlet
                                </option>
                            @endif

                            @foreach ($this->outlets as $id => $name)
                                <option value="{{ $id }}">
                                    {{ $name }}
                                </option>
                            @endforeach

                        </x-filament::input.select>
                    </x-filament::input.wrapper>

                    @unless ($this->canSelectOutlet)
                        <p class="text-xs text-gray-500">
                            Outlet mengikuti penugasan akun Anda.
                        </p>
                    @endunless

                    @error('outletId')
                        <p class="text-sm text-danger-600">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

            </div>

            {{-- Filter Actions --}}
            <div class="flex justify-end gap-2">

                <x-filament::button type="button" color="gray" icon="heroicon-o-arrow-path" wire:click="resetFilters"
                    wire:loading.attr="disabled">
                    Reset
                </x-filament::button>

                <x-filament::button type="submit" icon="heroicon-o-funnel" wire:loading.attr="disabled">
                    Terapkan Filter
                </x-filament::button>

            </div>

        </form>

    </x-filament::section>

    {{-- Prepare Report Statistics --}}
    @php
        $statistics = [
            [
                'label' => 'Total PBN',
                'value' => $this->totalPbn,
                'description' => 'Total dokumen PBN',
                'icon' => 'heroicon-o-document-duplicate',
                'color' => 'text-primary-600',
            ],
            [
                'label' => 'Total Approved',
                'value' => $this->totalApprovedPbn,
                'description' => 'Dokumen disetujui',
                'icon' => 'heroicon-o-check-circle',
                'color' => 'text-success-600',
            ],
            [
                'label' => 'Total Rejected',
                'value' => $this->totalRejectedPbn,
                'description' => 'Dokumen ditolak',
                'icon' => 'heroicon-o-x-circle',
                'color' => 'text-danger-600',
            ],
            [
                'label' => 'Total Draft',
                'value' => $this->totalDraftPbn,
                'description' => 'Dokumen dalam draft',
                'icon' => 'heroicon-o-document-text',
                'color' => 'text-warning-600',
            ],
            [
                'label' => 'Total Qty Approved',
                'value' => $this->totalApprovedQty,
                'description' => 'Kuantitas barang disetujui',
                'icon' => 'heroicon-o-cube',
                'color' => 'text-success-600',
            ],
            [
                'label' => 'Total Outlet',
                'value' => $this->totalOutlets,
                'description' => 'Outlet dengan data PBN',
                'icon' => 'heroicon-o-building-storefront',
                'color' => 'text-primary-600',
            ],
        ];
    @endphp

    {{-- Report Statistics --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

        @foreach ($statistics as $index => $statistic)

            <x-filament::section>

                <div wire:key="statistic-{{ $index }}" class="flex items-start justify-between gap-3">

                    <div class="space-y-2">

                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            {{ $statistic['label'] }}
                        </p>

                        <h2 class="text-3xl font-bold {{ $statistic['color'] }}">
                            {{ $statistic['value'] }}
                        </h2>

                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            {{ $statistic['description'] }}
                        </p>

                    </div>

                    <x-filament::icon :icon="$statistic['icon']" class="h-6 w-6 shrink-0 {{ $statistic['color'] }}" />

                </div>

            </x-filament::section>

        @endforeach

    </div>

    {{-- Report Table --}}
    <x-filament::section heading="Data Laporan PBN"
        description="Data permintaan barang berdasarkan periode dan outlet.">

        @php
            $records = $this->records;
            $outlets = $this->outlets;

            $start = \Illuminate\Support\Carbon::parse(
                $this->appliedFilters['startDate']
            );

            $end = \Illuminate\Support\Carbon::parse(
                $this->appliedFilters['endDate']
            );
        @endphp

        {{-- Applied Filter Information --}}
        <div class="mb-4 flex flex-wrap items-center justify-between gap-2">

            <div class="flex flex-wrap items-center gap-2">

                <x-filament::badge color="gray">
                    {{ $start->format('d/m/Y') }}
                    -
                    {{ $end->format('d/m/Y') }}
                </x-filament::badge>

                <x-filament::badge color="gray">
                    {{ $this->totalPeriodDays }} Hari
                </x-filament::badge>

                <x-filament::badge color="primary">
                    {{ $this->totalPbn }} Dokumen
                </x-filament::badge>

            </div>

        </div>

        {{-- Loading State --}}
        <div wire:loading.delay wire:target="applyFilters,resetFilters" class="py-8 text-center">

            <x-filament::loading-indicator class="mx-auto mb-3 h-6 w-6" />

            <p class="text-sm text-gray-500">
                Memuat data laporan...
            </p>

        </div>

        {{-- Table Content --}}
        <div wire:loading.remove.delay wire:target="applyFilters,resetFilters">

            <div class="overflow-x-auto">

                <table class="w-full text-left text-sm">

                    <thead class="border-b bg-gray-50 dark:border-gray-700 dark:bg-gray-800">

                        <tr>

                            <th class="p-3 font-medium">
                                No.
                            </th>

                            <th class="p-3 font-medium">
                                ID PBN
                            </th>

                            <th class="p-3 font-medium">
                                Outlet
                            </th>

                            <th class="p-3 font-medium">
                                Tanggal
                            </th>

                            <th class="p-3 font-medium">
                                Status
                            </th>

                        </tr>

                    </thead>

                    <tbody class="divide-y dark:divide-gray-700">

                        @forelse ($records as $record)

                            @php
                                $status = $record->status instanceof \BackedEnum
                                    ? $record->status->value
                                    : $record->status;

                                $statusColor = match ($status) {
                                    \App\Enums\PbnStatus::Approved->value => 'success',
                                    \App\Enums\PbnStatus::Rejected->value => 'danger',
                                    \App\Enums\PbnStatus::Draft->value => 'warning',
                                    default => 'gray',
                                };

                                $statusLabel = match ($status) {
                                    \App\Enums\PbnStatus::Approved->value => 'Approved',
                                    \App\Enums\PbnStatus::Rejected->value => 'Rejected',
                                    \App\Enums\PbnStatus::Draft->value => 'Draft',
                                    default => ucfirst((string) $status),
                                };
                            @endphp

                            <tr wire:key="pbn-{{ $record->getKey() }}" class="hover:bg-gray-50 dark:hover:bg-gray-800">

                                <td class="p-3">
                                    {{ $records->firstItem() + $loop->index }}
                                </td>

                                <td class="p-3 font-medium">
                                    {{ $record->getKey() }}
                                </td>

                                <td class="p-3">
                                    {{ $outlets[$record->outlet_id] ?? '-' }}
                                </td>

                                <td class="p-3">
                                    {{ $record->created_at?->format('d/m/Y') ?? '-' }}
                                </td>

                                <td class="p-3">

                                    <x-filament::badge :color="$statusColor">
                                        {{ $statusLabel }}
                                    </x-filament::badge>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5" class="p-10 text-center">

                                    <x-filament::icon icon="heroicon-o-document-magnifying-glass"
                                        class="mx-auto mb-3 h-10 w-10 text-gray-400" />

                                    <p class="font-medium">
                                        Tidak ada data
                                    </p>

                                    <p class="mt-1 text-sm text-gray-500">
                                        Tidak ditemukan data PBN pada periode
                                        dan outlet yang dipilih.
                                    </p>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Pagination --}}
            <div class="mt-4">
                {{ $records->links() }}
            </div>

        </div>

    </x-filament::section>

</x-filament-panels::page>