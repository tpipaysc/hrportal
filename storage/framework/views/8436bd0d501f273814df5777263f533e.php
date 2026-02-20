

<?php $__env->startSection('content'); ?>
<div class="ml-64 bg-gray-100 min-h-screen px-8 py-6">

    <div class="max-w-7xl mx-auto">

        <!-- HEADER -->
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-800">
                Today’s Attendance Summary
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                <?php echo e(now()->format('l, d F Y')); ?>

            </p>
        </div>

        <!-- KPI CARDS -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">

            <!-- Total Present -->
            <div class="bg-white rounded-xl border shadow-sm p-6">
                <p class="text-sm text-gray-500">Total Present</p>
                <p class="text-4xl font-bold text-blue-600 mt-2">
                    <?php echo e($checkinCheckout->count()); ?>

                </p>
            </div>

            <!-- Checked Out -->
            <div class="bg-white rounded-xl border shadow-sm p-6">
                <p class="text-sm text-gray-500">Checked Out</p>
                <p class="text-4xl font-bold text-green-600 mt-2">
                    <?php echo e($checkinCheckout->whereNotNull('checkout')->count()); ?>

                </p>
            </div>

            <!-- Still Working -->
            <div class="bg-white rounded-xl border shadow-sm p-6">
                <p class="text-sm text-gray-500">Still Working</p>
                <p class="text-4xl font-bold text-amber-600 mt-2">
                    <?php echo e($checkinCheckout->whereNull('checkout')->count()); ?>

                </p>
            </div>

            <!-- Current Time -->
            <div class="bg-white rounded-xl border shadow-sm p-6">
                <p class="text-sm text-gray-500">Current Time</p>
                <p id="current-time" class="text-3xl font-bold text-purple-600 mt-2">
                    <?php echo e(now()->format('H:i')); ?>

                </p>
            </div>

        </div>

        <!-- STATUS BREAKDOWN -->
        <?php
            $total = max($checkinCheckout->count(), 1);
            $checkedOut = $checkinCheckout->whereNotNull('checkout')->count();
            $stillWorking = $checkinCheckout->whereNull('checkout')->count();
        ?>

        <div class="bg-white rounded-xl border shadow-sm p-6 mb-10">
            <h2 class="text-lg font-semibold text-gray-700 mb-6">
                Attendance Status
            </h2>

            <div class="space-y-6">
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span>Checked Out</span>
                        <span><?php echo e(round(($checkedOut / $total) * 100)); ?>%</span>
                    </div>
                    <div class="h-2 bg-gray-200 rounded">
                        <div class="h-2 bg-green-500 rounded"
                             style="width: <?php echo e(round(($checkedOut / $total) * 100)); ?>%">
                        </div>
                    </div>
                </div>

                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span>Still Working</span>
                        <span><?php echo e(round(($stillWorking / $total) * 100)); ?>%</span>
                    </div>
                    <div class="h-2 bg-gray-200 rounded">
                        <div class="h-2 bg-blue-500 rounded"
                             style="width: <?php echo e(round(($stillWorking / $total) * 100)); ?>%">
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
                    <?php $__empty_1 = true; $__currentLoopData = $checkinCheckout; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <div class="font-medium"><?php echo e($row->user->name); ?></div>
                                <div class="text-xs text-gray-500"><?php echo e($row->user->email); ?></div>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <?php echo e($row->user->employee->employee_id ?? 'N/A'); ?>

                            </td>
                            <td class="px-4 py-3 text-center">
                                <?php echo e($row->checkin->format('H:i')); ?>

                            </td>
                            <td class="px-4 py-3 text-center">
                                <?php echo e($row->checkout ? $row->checkout->format('H:i') : '—'); ?>

                            </td>
                            <td class="px-4 py-3 text-center">
                                <?php echo e($row->totaltime ?? '—'); ?>

                            </td>
                            <td class="px-4 py-3 text-center">
                                <?php if($row->checkout): ?>
                                    <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-700">
                                        Completed
                                    </span>
                                <?php else: ?>
                                    <span class="px-2 py-1 text-xs rounded bg-blue-100 text-blue-700">
                                        Ongoing
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                                No attendance records for today
                            </td>
                        </tr>
                    <?php endif; ?>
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/emptpipaygroup/hrsoft/resources/views/checkin-checkout/today-summary.blade.php ENDPATH**/ ?>