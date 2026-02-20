

<?php $__env->startSection('content'); ?>
<div class="container mx-auto px-4 py-6">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Check-in/Check-out History</h1>
            <p class="text-gray-600 mt-2">Employee: <span class="font-semibold"><?php echo e($user->name); ?></span></p>
            <p class="text-gray-600">ID: <span class="font-semibold"><?php echo e($user->employee->employee_id ?? 'N/A'); ?></span></p>
        </div>
        <a href="<?php echo e(route('checkin-checkout.index')); ?>" class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-2 px-4 rounded-lg transition">
            ← Back to Records
        </a>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow p-4">
            <p class="text-gray-600 text-sm">Total Check-ins</p>
            <p class="text-3xl font-bold text-blue-500"><?php echo e($checkinCheckout->total()); ?></p>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <p class="text-gray-600 text-sm">Completed</p>
            <p class="text-3xl font-bold text-green-500"><?php echo e($checkinCheckout->count()); ?></p>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <p class="text-gray-600 text-sm">Ongoing</p>
            <p class="text-3xl font-bold text-yellow-500"><?php echo e($checkinCheckout->where('checkout', null)->count()); ?></p>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <p class="text-gray-600 text-sm">Employee Email</p>
            <p class="text-sm font-medium truncate"><?php echo e($user->email); ?></p>
        </div>
    </div>

    <!-- Records Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-gray-600">
                <thead class="bg-gray-100 border-b">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold">Date</th>
                        <th class="px-4 py-3 text-left font-semibold">Check-in Time</th>
                        <th class="px-4 py-3 text-left font-semibold">Check-out Time</th>
                        <th class="px-4 py-3 text-left font-semibold">Total Duration</th>
                        <th class="px-4 py-3 text-center font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $checkinCheckout; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="border-b hover:bg-gray-50 transition">
                            <td class="px-4 py-3 font-medium"><?php echo e($record->checkin->format('Y-m-d (D)')); ?></td>
                            <td class="px-4 py-3"><?php echo e($record->checkin->format('H:i:s')); ?></td>
                            <td class="px-4 py-3">
                                <?php if($record->checkout): ?>
                                    <?php echo e($record->checkout->format('H:i:s')); ?>

                                <?php else: ?>
                                    <span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs font-medium rounded">Still Checked In</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-3">
                                <?php if($record->totaltime): ?>
                                    <span class="font-semibold text-gray-800"><?php echo e($record->totaltime); ?></span>
                                <?php else: ?>
                                    <span class="text-gray-400 text-xs">--</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <?php if($record->checkout): ?>
                                    <span class="px-3 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded inline-block">
                                        ✓ Completed
                                    </span>
                                <?php else: ?>
                                    <span class="px-3 py-1 bg-blue-100 text-blue-800 text-xs font-semibold rounded inline-block">
                                        ⟳ Ongoing
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-gray-500">
                                No check-in/check-out records found for this employee
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        <?php echo e($checkinCheckout->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/emptpipaygroup/hrsoft/resources/views/checkin-checkout/user-history.blade.php ENDPATH**/ ?>