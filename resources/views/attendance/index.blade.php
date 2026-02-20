@extends('layouts.app')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <div style="display: flex; gap: 10px; align-items: center;">
        <h2>{{ \Carbon\Carbon::create($year, $month)->format('F Y') }}</h2>
        <form method="GET" action="{{ route(Route::current()->getName()) }}" style="display: flex; gap: 5px;">
            <select name="month" onchange="this.form.submit()">
                @foreach(range(1,12) as $m)
                <option value="{{ $m }}" {{ $m == $month ? 'selected' : '' }}>
                    {{ \Carbon\Carbon::create()->month($m)->format('F') }}
                </option>
                @endforeach
            </select>
            <select name="year" onchange="this.form.submit()">
                @foreach(range(now()->year - 5, now()->year + 5) as $y)
                <option value="{{ $y }}" {{ $y == $year ? 'selected' : '' }}>
                    {{ $y }}
                </option>
                @endforeach
            </select>
        </form>
    </div>
</div>

{{-- Weekday headers --}}
<div style="display: grid; grid-template-columns: repeat(7, 1fr); gap: 10px; text-align: center; font-weight: bold;">
    <div>Sun</div>
    <div>Mon</div>
    <div>Tue</div>
    <div>Wed</div>
    <div>Thu</div>
    <div>Fri</div>
    <div>Sat</div>
</div>

{{-- Dates grid --}}
<div style="display: grid; grid-template-columns: repeat(7, 1fr); gap: 10px;">
    @php
    $firstDayOfMonth = \Carbon\Carbon::parse($dates[0])->dayOfWeek;
    $todayStr = now()->toDateString();
    @endphp

    {{-- Empty slots --}}
    @for ($i = 0; $i < $firstDayOfMonth; $i++) <div>
</div>
@endfor

@foreach($dates as $date)
@php
$record = $attendanceSummary[$date] ?? ['Present' => 0, 'Absent' => 0, 'On Leave' => 0];
$isPast = \Carbon\Carbon::parse($date)->isPast();
$isToday = $date === $todayStr;

// Get the proper route name based on current route
$routeName = Route::current()->getName();
$markRouteName = str_replace('.index', '.mark', $routeName);
@endphp

<a href="{{ route($markRouteName, $date) }}" style="text-decoration: none; color: inherit;">
    <div style="
                border:1px solid #ccc;
                padding:10px;
                border-radius: 8px;
                text-align: center;
                background: {{ $isToday ? '#87CEEB' : '#f9f9f9' }};
                transition: background 0.3s, box-shadow 0.3s;"
        onmouseover="this.style.background='{{ $isToday ? '#87CEEB' : '#eef' }}'; this.style.boxShadow='0 0 10px rgba(0,0,0,0.2)'"
        onmouseout="this.style.background='{{ $isToday ? '#87CEEB' : '#f9f9f9' }}'; this.style.boxShadow='none'">

        <div style="font-size: 24px; font-weight: bold;">{{ \Carbon\Carbon::parse($date)->day }}</div>
        <div style="font-size: 12px; color: gray;">{{ $date }}</div>

        @if($isPast)
        <div style="font-size: 12px; margin-top: 5px; display: flex; justify-content: center; gap: 6px;">
            <span>P: {{ $record['Present'] }}</span>
            <span>A: {{ $record['Absent'] }}</span>
            <span>L: {{ $record['On Leave'] }}</span>
        </div>
        @endif
    </div>
</a>
@endforeach
</div>
@endsection
