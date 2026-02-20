

<?php $__env->startSection('content'); ?>
<div class="ml-64 px-6 py-6"> 

    <div class="max-w-7xl mx-auto">

        <!-- PAGE HEADER -->
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Check-in / Check-out Records</h1>
            <p class="text-sm text-gray-500">Monitor employee attendance history</p>
        </div>

        <!-- SUCCESS MESSAGE -->
        <?php if(session('success')): ?>
            <div class="mb-4 rounded-md bg-green-50 border border-green-200 px-4 py-3 text-green-700">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <!-- FILTER CARD -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 mb-6">
            <h3 class="text-sm font-semibold text-gray-700 mb-4">Filter & Search</h3>

            <form method="GET" action="<?php echo e(route('checkin-checkout.index')); ?>"
                  class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">

                <!-- SEARCH -->
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Search Employee</label>
                    <input type="text" name="search" value="<?php echo e($search); ?>"
                           placeholder="Name, Email or ID"
                           class="w-full rounded-md border-gray-300 focus:ring-blue-500 focus:border-blue-500 text-sm">
                </div>

                <!-- EMPLOYEE -->
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Employee</label>
                    <select name="user_id"
                            class="w-full rounded-md border-gray-300 focus:ring-blue-500 focus:border-blue-500 text-sm">
                        <option value="">-- Select Employee --</option>
                        <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($user->id); ?>" <?php echo e($userId == $user->id ? 'selected' : ''); ?>>
                                <?php echo e($user->name); ?> (<?php echo e($user->employee->employee_id ?? 'N/A'); ?>)
                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <!-- DATE -->
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Date</label>
                    <input type="date" name="date" value="<?php echo e($date); ?>"
                           class="w-full rounded-md border-gray-300 focus:ring-blue-500 focus:border-blue-500 text-sm">
                </div>

                <!-- BUTTONS -->
                <div class="flex gap-2">
                    <button type="submit"
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold py-2 rounded-md">
                        Filter
                    </button>
                    <a href="<?php echo e(route('checkin-checkout.index')); ?>"
                       class="w-full text-center bg-gray-200 hover:bg-gray-300 text-gray-700 text-sm font-semibold py-2 rounded-md">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- ACTION BUTTONS -->
        <div class="flex flex-wrap gap-3 mb-4">
            <a href="<?php echo e(route('checkin-checkout.today')); ?>"
               class="bg-purple-600 hover:bg-purple-700 text-white text-sm font-semibold px-4 py-2 rounded-md">
                Today’s Summary
            </a>

            <a href="<?php echo e(route('checkin-checkout.export')); ?><?php echo e($date ? '?date='.$date : ''); ?>"
               class="bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-4 py-2 rounded-md">
                Export Excel
            </a>
        </div>

        <!-- TABLE -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="px-4 py-3 text-left">Date</th>
                        <th class="px-4 py-3 text-left">Employee</th>
                        <th class="px-4 py-3 text-left">ID</th>
                        <th class="px-4 py-3 text-left">Check-in</th>
                        <th class="px-4 py-3 text-left">Check-out</th>
                        <th class="px-4 py-3 text-center">Duration</th>
                        <th class="px-4 py-3 text-center">Status</th>
                        <th class="px-4 py-3 text-center">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    <?php $__empty_1 = true; $__currentLoopData = $checkinCheckout; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-2"><?php echo e($record->checkin->format('d M Y')); ?></td>
                            <td class="px-4 py-2">
                                <div class="font-medium"><?php echo e($record->user->name); ?></div>
                                <div class="text-xs text-gray-500"><?php echo e($record->user->email); ?></div>
                            </td>
                            <td class="px-4 py-2"><?php echo e($record->user->employee->employee_id ?? 'N/A'); ?></td>
                            <td class="px-4 py-2"><?php echo e($record->checkin->format('H:i')); ?></td>
                            <td class="px-4 py-2">
                                <?php echo e($record->checkout ? $record->checkout->format('H:i') : '—'); ?>

                            </td>
                            <td class="px-4 py-2 text-center">
                                <?php echo e($record->totaltime ?? '—'); ?>

                            </td>
                            <td class="px-4 py-2 text-center">
                                <?php if($record->checkout): ?>
                                    <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-700">Completed</span>
                                <?php else: ?>
                                    <span class="px-2 py-1 text-xs rounded bg-blue-100 text-blue-700">Ongoing</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-2 text-center">
                                <a href="<?php echo e(route('checkin-checkout.user-history',$record->user->id)); ?>"
                                   class="text-blue-600 hover:underline text-xs font-semibold">
                                    View
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="8" class="px-4 py-6 text-center text-gray-500">
                                No records found
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- PAGINATION -->
        <div class="mt-6">
            <?php echo e($checkinCheckout->links('pagination::tailwind')); ?>

        </div>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/emptpipaygroup/hrsoft/resources/views/checkin-checkout/index.blade.php ENDPATH**/ ?>