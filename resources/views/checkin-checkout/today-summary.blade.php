@extends('layouts.app')

@section('content')
<div class="ml-64 bg-gray-100 min-h-screen px-8 py-6">

    <div class="max-w-7xl mx-auto">

        <!-- HEADER -->
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-800">
                Today’s Attendance Summary
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                {{ now()->format('l, d F Y') }}
            </p>
        </div>

        <!-- KPI CARDS -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">

            <!-- Total Present -->
            <div class="bg-white rounded-xl border shadow-sm p-6">
                <p class="text-sm text-gray-500">Total Present</p>
                <p class="text-4xl font-bold text-blue-600 mt-2">
                    {{ $checkinCheckout->count() }}
                </p>
            </div>

            <!-- Checked Out -->
            <div class="bg-white rounded-xl border shadow-sm p-6">
                <p class="text-sm text-gray-500">Checked Out</p>
                <p class="text-4xl font-bold text-green-600 mt-2">
                    {{ $checkinCheckout->whereNotNull('checkout')->count() }}
                </p>
            </div>

            <!-- Still Working -->
            <div class="bg-white rounded-xl border shadow-sm p-6">
                <p class="text-sm text-gray-500">Still Working</p>
                <p class="text-4xl font-bold text-amber-600 mt-2">
                    {{ $checkinCheckout->whereNull('checkout')->count() }}
                </p>
            </div>

            <!-- Current Time -->
            <div class="bg-white rounded-xl border shadow-sm p-6">
                <p class="text-sm text-gray-500">Current Time</p>
                <p id="current-time" class="text-3xl font-bold text-purple-600 mt-2">
                    {{ now()->format('H:i') }}
                </p>
            </div>

        </div>

        <!-- STATUS BREAKDOWN -->
        @php
            $total = max($checkinCheckout->count(), 1);
            $checkedOut = $checkinCheckout->whereNotNull('checkout')->count();
            $stillWorking = $checkinCheckout->whereNull('checkout')->count();
        @endphp

        <div class="bg-white rounded-xl border shadow-sm p-6 mb-10">
            <h2 class="text-lg font-semibold text-gray-700 mb-6">
                Attendance Status
            </h2>

            <div class="space-y-6">
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span>Checked Out</span>
                        <span>{{ round(($checkedOut / $total) * 100) }}%</span>
                    </div>
                    <div class="h-2 bg-gray-200 rounded">
                        <div class="h-2 bg-green-500 rounded"
                             style="width: {{ round(($checkedOut / $total) * 100) }}%">
                        </div>
                    </div>
                </div>

                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span>Still Working</span>
                        <span>{{ round(($stillWorking / $total) * 100) }}%</span>
                    </div>
                    <div class="h-2 bg-gray-200 rounded">
                        <div class="h-2 bg-blue-500 rounded"
                             style="width: {{ round(($stillWorking / $total) * 100) }}%">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TABLE -->
        <div class="bg-white rounded-xl border shadow-sm overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="px-4 py-3 text-left">Employee</th>
                        <th class="px-4 py-3 text-center">ID</th>
                        <th class="px-4 py-3 text-center">Check-in</th>
                        <th class="px-4 py-3 text-center">Check-out</th>
                        <th class="px-4 py-3 text-center">Duration</th>
                        <th class="px-4 py-3 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($checkinCheckout as $row)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <div class="font-medium">{{ $row->user->name }}</div>
                                <div class="text-xs text-gray-500">{{ $row->user->email }}</div>
                            </td>
                            <td class="px-4 py-3 text-center">
                                {{ $row->user->employee->employee_id ?? 'N/A' }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                {{ $row->checkin->format('H:i') }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                {{ $row->checkout ? $row->checkout->format('H:i') : '—' }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                {{ $row->totaltime ?? '—' }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if($row->checkout)
                                    <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-700">
                                        Completed
                                    </span>
                                @else
                                    <span class="px-2 py-1 text-xs rounded bg-blue-100 text-blue-700">
                                        Ongoing
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                                No attendance records for today
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

<script>
setInterval(() => {
    const d = new Date();
    document.getElementById('current-time').innerText =
        d.getHours().toString().padStart(2,'0') + ':' +
        d.getMinutes().toString().padStart(2,'0');
}, 60000);
</script>
@endsection
