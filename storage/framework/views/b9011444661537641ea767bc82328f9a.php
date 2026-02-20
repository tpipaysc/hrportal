

<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-slate-50 py-8">
    <div class="container mx-auto px-4">
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex items-start justify-between">
                <div>
                    <h1 class="text-4xl font-bold text-gray-900 mb-2">Today's Attendance Summary</h1>
                    <p class="text-lg text-gray-600">
                        <svg class="w-5 h-5 inline mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span class="font-semibold text-gray-900"><?php echo e(now()->format('l, F d, Y')); ?></span>
                    </p>
                </div>
                <a href="<?php echo e(route('checkin-checkout.index')); ?>" class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white font-semibold rounded-lg transition shadow-md">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    Back to Records
                </a>
            </div>
        </div>

        <!-- Summary Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
            <!-- Total Checked In Card -->
            <div class="bg-white rounded-2xl shadow-lg border border-blue-200 p-6 hover:shadow-xl transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-600 text-sm font-bold uppercase tracking-wider">Total Present</p>
                        <p class="text-5xl font-bold text-blue-700 mt-2"><?php echo e($checkinCheckout->count()); ?></p>
                    </div>
                    <div class="bg-gradient-to-br from-blue-100 to-blue-200 rounded-full p-4">
                        <svg class="w-8 h-8 text-blue-600" fill="currentColor" viewBox="0 0 20 20"><path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"/></svg>
                    </div>
                </div>
            </div>

            <!-- Checked Out Card -->
            <div class="bg-white rounded-2xl shadow-lg border border-emerald-200 p-6 hover:shadow-xl transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-emerald-600 text-sm font-bold uppercase tracking-wider">Checked Out</p>
                        <p class="text-5xl font-bold text-emerald-700 mt-2"><?php echo e($checkinCheckout->where('checkout', '!=', null)->count()); ?></p>
                    </div>
                    <div class="bg-gradient-to-br from-emerald-100 to-emerald-200 rounded-full p-4">
                        <svg class="w-8 h-8 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    </div>
                </div>
            </div>

            <!-- Still Working Card -->
            <div class="bg-white rounded-2xl shadow-lg border border-amber-200 p-6 hover:shadow-xl transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-amber-600 text-sm font-bold uppercase tracking-wider">Still Working</p>
                        <p class="text-5xl font-bold text-amber-700 mt-2"><?php echo e($checkinCheckout->where('checkout', null)->count()); ?></p>
                    </div>
                    <div class="bg-gradient-to-br from-amber-100 to-amber-200 rounded-full p-4">
                        <svg class="w-8 h-8 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
            </div>

            <!-- Current Time Card -->
            <div class="bg-white rounded-2xl shadow-lg border border-purple-200 p-6 hover:shadow-xl transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-purple-600 text-sm font-bold uppercase tracking-wider">Current Time</p>
                        <p class="text-4xl font-bold text-purple-700 mt-2" id="current-time"><?php echo e(now()->format('H:i')); ?></p>
                    </div>
                    <div class="bg-gradient-to-br from-purple-100 to-purple-200 rounded-full p-4">
                        <svg class="w-8 h-8 text-purple-600" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v3.586L7.707 9.293a1 1 0 00-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 10.586V7z"/></svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Analytics Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <!-- Status Breakdown Chart -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-6 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    Attendance Status
                </h3>
                <div class="space-y-5">
                    <!-- Checked Out Progress -->
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-sm font-semibold text-gray-700 flex items-center gap-2">
                                <svg class="w-4 h-4 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                Checked Out
                            </span>
                            <span class="text-xl font-bold text-emerald-600">
                                <?php echo e(round(($checkinCheckout->where('checkout', '!=', null)->count() / max($checkinCheckout->count(), 1)) * 100)); ?>%
                            </span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-3">
                            <div class="bg-gradient-to-r from-emerald-400 to-emerald-600 h-3 rounded-full transition-all" 
                                style="width: <?php echo e(round(($checkinCheckout->where('checkout', '!=', null)->count() / max($checkinCheckout->count(), 1)) * 100)); ?>%">
                            </div>
                        </div>
                    </div>

                    <!-- Still Working Progress -->
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-sm font-semibold text-gray-700 flex items-center gap-2">
                                <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Still Working
                            </span>
                            <span class="text-xl font-bold text-amber-600">
                                <?php echo e(round(($checkinCheckout->where('checkout', null)->count() / max($checkinCheckout->count(), 1)) * 100)); ?>%
                            </span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-3">
                            <div class="bg-gradient-to-r from-amber-400 to-amber-600 h-3 rounded-full transition-all" 
                                style="width: <?php echo e(round(($checkinCheckout->where('checkout', null)->count() / max($checkinCheckout->count(), 1)) * 100)); ?>%">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Time Statistics -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-6 flex items-center gap-2">
                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    Today's Timeline
                </h3>
                <ul class="space-y-4">
                    <li class="flex justify-between items-center p-3 bg-blue-50 rounded-lg border border-blue-200">
                        <span class="text-sm font-semibold text-gray-700">Earliest Check-in:</span>
                        <span class="text-lg font-bold text-blue-600">
                            <?php if($checkinCheckout->first()): ?>
                                <?php echo e($checkinCheckout->sortBy('checkin')->first()->checkin->format('H:i:s')); ?>

                            <?php else: ?>
                                N/A
                            <?php endif; ?>
                        </span>
                    </li>
                    <li class="flex justify-between items-center p-3 bg-emerald-50 rounded-lg border border-emerald-200">
                        <span class="text-sm font-semibold text-gray-700">Latest Check-in:</span>
                        <span class="text-lg font-bold text-emerald-600">
                            <?php if($checkinCheckout->first()): ?>
                                <?php echo e($checkinCheckout->sortByDesc('checkin')->first()->checkin->format('H:i:s')); ?>

                            <?php else: ?>
                                N/A
                            <?php endif; ?>
                        </span>
                    </li>
                    <li class="flex justify-between items-center p-3 bg-purple-50 rounded-lg border border-purple-200">
                        <span class="text-sm font-semibold text-gray-700">Check-in Range:</span>
                        <span class="text-lg font-bold text-purple-600">
                            <?php if($checkinCheckout->first()): ?>
                                <?php echo e($checkinCheckout->sortBy('checkin')->first()->checkin->format('H:i')); ?> - 
                                <?php echo e($checkinCheckout->sortByDesc('checkin')->first()->checkin->format('H:i')); ?>

                            <?php else: ?>
                                N/A
                            <?php endif; ?>
                        </span>
                    </li>
                    <li class="flex justify-between items-center p-3 bg-orange-50 rounded-lg border border-orange-200">
                        <span class="text-sm font-semibold text-gray-700">Last Check-out:</span>
                        <span class="text-lg font-bold text-orange-600">
                            <?php
                                $lastCheckout = $checkinCheckout->where('checkout', '!=', null)->sortByDesc('checkout')->first();
                            ?>
                            <?php if($lastCheckout): ?>
                                <?php echo e($lastCheckout->checkout->format('H:i:s')); ?>

                            <?php else: ?>
                                N/A
                            <?php endif; ?>
                        </span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Detailed Records Table -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 bg-gradient-to-r from-gray-50 to-gray-100 border-b border-gray-200">
                <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Detailed Employee Records
                </h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50 border-b-2 border-gray-200">
                            <th class="px-6 py-4 text-left text-sm font-bold text-gray-700">Employee</th>
                            <th class="px-6 py-4 text-left text-sm font-bold text-gray-700">ID</th>
                            <th class="px-6 py-4 text-center text-sm font-bold text-gray-700">Check-in</th>
                            <th class="px-6 py-4 text-center text-sm font-bold text-gray-700">Check-out</th>
                            <th class="px-6 py-4 text-center text-sm font-bold text-gray-700">Duration</th>
                            <th class="px-6 py-4 text-center text-sm font-bold text-gray-700">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php $__empty_1 = true; $__currentLoopData = $checkinCheckout; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="hover:bg-blue-50 transition duration-200">
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-gray-900"><?php echo e($record->user->name); ?></div>
                                    <div class="text-xs text-gray-500"><?php echo e($record->user->email); ?></div>
                                </td>
                                <td class="px-6 py-4 font-semibold text-gray-700"><?php echo e($record->user->employee->employee_id ?? 'N/A'); ?></td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-block px-3 py-2 bg-blue-100 text-blue-700 text-xs font-bold rounded-full">
                                        <?php echo e($record->checkin->format('H:i:s')); ?>

                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <?php if($record->checkout): ?>
                                        <span class="inline-block px-3 py-2 bg-emerald-100 text-emerald-700 text-xs font-bold rounded-full">
                                            <?php echo e($record->checkout->format('H:i:s')); ?>

                                        </span>
                                    <?php else: ?>
                                        <span class="inline-block px-3 py-2 bg-yellow-100 text-yellow-700 text-xs font-bold rounded-full animate-pulse">
                                            Still Checked In
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 text-center font-bold text-gray-800">
                                    <?php if($record->totaltime): ?>
                                        <span class="inline-block px-3 py-2 bg-purple-100 text-purple-700 text-sm font-bold rounded-lg"><?php echo e($record->totaltime); ?></span>
                                    <?php else: ?>
                                        <span class="text-gray-400">--</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <?php if($record->checkout): ?>
                                        <span class="inline-flex items-center gap-1.5 px-3 py-2 rounded-full text-xs font-bold bg-green-100 text-green-700">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                            Completed
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center gap-1.5 px-3 py-2 rounded-full text-xs font-bold bg-blue-100 text-blue-700 animate-pulse">
                                            <svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            Ongoing
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <svg class="w-12 h-12 mx-auto text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <p class="text-gray-600 font-medium">No records found for today</p>
                                    <p class="text-gray-500 text-sm">Employees will appear here when they check in</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    // Update current time every second
    setInterval(function() {
        const now = new Date();
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        document.getElementById('current-time').innerText = hours + ':' + minutes;
    }, 1000);
</script>

<style>
    @keyframes pulse {
        0%, 100% {
            opacity: 1;
        }
        50% {
            opacity: 0.5;
        }
    }

    .animate-pulse {
        animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }

    @keyframes spin {
        to {
            transform: rotate(360deg);
        }
    }

    .animate-spin {
        animation: spin 1s linear infinite;
    }
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\hrportal\resources\views/checkin-checkout/today-summary.blade.php ENDPATH**/ ?>