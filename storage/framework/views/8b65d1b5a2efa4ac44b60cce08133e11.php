<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('page-title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div x-data="dashboardStats()">
    <!-- Stats Grid -->
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4 mb-8">
        <!-- Total Tickets -->
        <div class="bg-white overflow-hidden rounded-xl shadow-sm border border-gray-100">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-blue-100 rounded-lg p-3">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Total Tickets</p>
                        <p class="text-2xl font-bold text-gray-900" x-text="stats.totalTickets">0</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Open Tickets -->
        <div class="bg-white overflow-hidden rounded-xl shadow-sm border border-gray-100">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-gray-100 rounded-lg p-3">
                        <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Open</p>
                        <p class="text-2xl font-bold text-gray-900" x-text="stats.open">0</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- In Progress -->
        <div class="bg-white overflow-hidden rounded-xl shadow-sm border border-gray-100">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-yellow-100 rounded-lg p-3">
                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">In Progress</p>
                        <p class="text-2xl font-bold text-gray-900" x-text="stats.inProgress">0</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Resolved -->
        <div class="bg-white overflow-hidden rounded-xl shadow-sm border border-gray-100">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-green-100 rounded-lg p-3">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Resolved</p>
                        <p class="text-2xl font-bold text-gray-900" x-text="stats.resolved">0</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Second Row Stats -->
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-3 mb-8">
        <!-- My Assigned Tickets -->
        <div class="bg-white overflow-hidden rounded-xl shadow-sm border border-gray-100">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-indigo-100 rounded-lg p-3">
                            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500">My Tickets</p>
                            <p class="text-2xl font-bold text-gray-900" x-text="stats.myTickets">0</p>
                        </div>
                    </div>
                    <a href="<?php echo e(url('/tickets/my')); ?>" class="text-sm text-blue-600 hover:text-blue-700 font-medium">
                        View →
                    </a>
                </div>
            </div>
        </div>

        <!-- Pending -->
        <div class="bg-white overflow-hidden rounded-xl shadow-sm border border-gray-100">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-orange-100 rounded-lg p-3">
                            <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500">Pending</p>
                            <p class="text-2xl font-bold text-gray-900" x-text="stats.pending">0</p>
                        </div>
                    </div>
                    <a href="<?php echo e(url('/tickets')); ?>?status=pending" class="text-sm text-blue-600 hover:text-blue-700 font-medium">
                        View →
                    </a>
                </div>
            </div>
        </div>

        <!-- Overdue -->
        <div class="bg-white overflow-hidden rounded-xl shadow-sm border border-gray-100">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-red-100 rounded-lg p-3">
                            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500">Overdue</p>
                            <p class="text-2xl font-bold text-red-600" x-text="stats.overdue">0</p>
                        </div>
                    </div>
                    <a href="<?php echo e(url('/tickets')); ?>?overdue=1" class="text-sm text-blue-600 hover:text-blue-700 font-medium">
                        View →
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Tickets & Quick Actions -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent Tickets Table -->
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900">Recent Tickets</h3>
                <a href="<?php echo e(url('/tickets')); ?>" class="text-sm text-blue-600 hover:text-blue-700 font-medium">
                    View All →
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="table-base">
                    <thead class="table-header">
                        <tr>
                            <th class="table-header-cell">ID</th>
                            <th class="table-header-cell">Subject</th>
                            <th class="table-header-cell">Status</th>
                            <th class="table-header-cell">Priority</th>
                            <th class="table-header-cell">Updated</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        <?php $__empty_1 = true; $__currentLoopData = $recentTickets ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ticket): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="table-row">
                            <td class="table-cell font-medium text-blue-600">
                                <a href="<?php echo e(url('/tickets/' . $ticket->id)); ?>">#<?php echo e($ticket->id); ?></a>
                            </td>
                            <td class="table-cell">
                                <div>
                                    <p class="font-medium text-gray-900"><?php echo e(Str::limit($ticket->subject ?? $ticket->permasalahan, 40)); ?></p>
                                    <p class="text-xs text-gray-500"><?php echo e($ticket->pemohon ?? 'N/A'); ?></p>
                                </div>
                            </td>
                            <td class="table-cell">
                                <span class="badge-status-<?php echo e($ticket->status ?? 'open'); ?>">
                                    <?php echo e(ucfirst(str_replace('_', ' ', $ticket->status ?? 'open'))); ?>

                                </span>
                            </td>
                            <td class="table-cell">
                                <span class="badge-priority-<?php echo e($ticket->priority ?? 'low'); ?>">
                                    <?php echo e(ucfirst($ticket->priority ?? 'low')); ?>

                                </span>
                            </td>
                            <td class="table-cell text-gray-500">
                                <?php echo e(\Carbon\Carbon::parse($ticket->updated_at ?? now())->diffForHumans()); ?>

                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                </svg>
                                <p class="mt-2 text-gray-500">No tickets yet</p>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="px-6 py-4 border-b border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900">Quick Actions</h3>
            </div>
            <div class="p-6 space-y-4">
                <a href="<?php echo e(url('/tickets/create')); ?>" class="flex items-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors group">
                    <div class="flex-shrink-0 bg-blue-600 rounded-lg p-2 group-hover:bg-blue-700">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-900">Create New Ticket</p>
                        <p class="text-xs text-gray-500">Submit a new support ticket</p>
                    </div>
                </a>

                <a href="<?php echo e(url('/tickets/my')); ?>" class="flex items-center p-4 bg-green-50 rounded-lg hover:bg-green-100 transition-colors group">
                    <div class="flex-shrink-0 bg-green-600 rounded-lg p-2 group-hover:bg-green-700">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-900">My Tickets</p>
                        <p class="text-xs text-gray-500">View your assigned tickets</p>
                    </div>
                </a>

                <a href="<?php echo e(url('/tickets')); ?>" class="flex items-center p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors group">
                    <div class="flex-shrink-0 bg-purple-600 rounded-lg p-2 group-hover:bg-purple-700">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-900">All Tickets</p>
                        <p class="text-xs text-gray-500">Browse all tickets</p>
                    </div>
                </a>

                <?php if(auth()->check() && auth()->user()->is_admin): ?>
                <a href="<?php echo e(url('/users')); ?>" class="flex items-center p-4 bg-orange-50 rounded-lg hover:bg-orange-100 transition-colors group">
                    <div class="flex-shrink-0 bg-orange-600 rounded-lg p-2 group-hover:bg-orange-700">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-900">Manage Users</p>
                        <p class="text-xs text-gray-500">Admin only</p>
                    </div>
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('alpine-components'); ?>
<script>
    function dashboardStats() {
        return {
            stats: {
                totalTickets: <?php echo e($stats['total'] ?? 0); ?>,
                open: <?php echo e($stats['open'] ?? 0); ?>,
                inProgress: <?php echo e($stats['on_progress'] ?? 0); ?>,
                resolved: <?php echo e($stats['resolved'] ?? 0); ?>,
                myTickets: <?php echo e($stats['my_tickets'] ?? 0); ?>,
                pending: <?php echo e($stats['pending'] ?? 0); ?>,
                overdue: <?php echo e($stats['overdue'] ?? 0); ?>

            }
        }
    }
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\AARON ETHES\itsov2\resources\views/dashboard/index.blade.php ENDPATH**/ ?>