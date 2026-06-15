<?php $__env->startSection('title', 'Edit Ticket #' . $ticket->id); ?>
<?php $__env->startSection('page-title', 'Edit Ticket #' . $ticket->id); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl mx-auto">
    <form method="POST" action="<?php echo e(route('tickets.update', $ticket)); ?>" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Channel -->
            <div>
                <label class="form-label">Channel</label>
                <select name="channel" class="form-input" required>
                    <option value="telegram" <?php echo e($ticket->channel == 'telegram' ? 'selected' : ''); ?>>Telegram</option>
                    <option value="whatsapp" <?php echo e($ticket->channel == 'whatsapp' ? 'selected' : ''); ?>>WhatsApp</option>
                    <option value="email" <?php echo e($ticket->channel == 'email' ? 'selected' : ''); ?>>Email</option>
                    <option value="phone" <?php echo e($ticket->channel == 'phone' ? 'selected' : ''); ?>>Phone</option>
                    <option value="web" <?php echo e($ticket->channel == 'web' ? 'selected' : ''); ?>>Web</option>
                </select>
            </div>

            <!-- Priority -->
            <div>
                <label class="form-label">Priority</label>
                <select name="priority" class="form-input" required>
                    <option value="low" <?php echo e($ticket->priority == 'low' ? 'selected' : ''); ?>>Low</option>
                    <option value="medium" <?php echo e($ticket->priority == 'medium' ? 'selected' : ''); ?>>Medium</option>
                    <option value="high" <?php echo e($ticket->priority == 'high' ? 'selected' : ''); ?>>High</option>
                    <option value="critical" <?php echo e($ticket->priority == 'critical' ? 'selected' : ''); ?>>Critical</option>
                </select>
            </div>

            <!-- Status -->
            <div>
                <label class="form-label">Status</label>
                <select name="status" class="form-input" required>
                    <option value="open" <?php echo e($ticket->status == 'open' ? 'selected' : ''); ?>>Open</option>
                    <option value="assigned" <?php echo e($ticket->status == 'assigned' ? 'selected' : ''); ?>>Assigned</option>
                    <option value="on_progress" <?php echo e($ticket->status == 'on_progress' ? 'selected' : ''); ?>>On Progress</option>
                    <option value="pending" <?php echo e($ticket->status == 'pending' ? 'selected' : ''); ?>>Pending</option>
                    <option value="resolved" <?php echo e($ticket->status == 'resolved' ? 'selected' : ''); ?>>Resolved</option>
                </select>
            </div>

            <!-- Assigned To -->
            <div>
                <label class="form-label">Assign To</label>
                <select name="assigned_to" class="form-input">
                    <option value="">Unassigned</option>
                    <?php $__currentLoopData = $users ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($user->id); ?>" <?php echo e($ticket->assigned_to == $user->id ? 'selected' : ''); ?>>
                        <?php echo e($user->name); ?>

                    </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <!-- Pemohon -->
            <div>
                <label class="form-label">Pemohon</label>
                <input type="text" name="pemohon" value="<?php echo e($ticket->pemohon); ?>" class="form-input" required>
            </div>

            <!-- Lembaga -->
            <div>
                <label class="form-label">Lembaga</label>
                <input type="text" name="lembaga" value="<?php echo e($ticket->lembaga); ?>" class="form-input" required>
            </div>
        </div>

        <!-- Permasalahan -->
        <div class="mt-6">
            <label class="form-label">Permasalahan</label>
            <textarea name="permasalahan" rows="6" class="form-input" required><?php echo e($ticket->permasalahan); ?></textarea>
        </div>

        <!-- Product, Category, Biller, Transaction Type -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
            <!-- Product -->
            <div>
                <label class="form-label">Product</label>
                <select name="product" class="form-input">
                    <option value="">Select Product</option>
                    <?php $__currentLoopData = $products ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($product->name); ?>" <?php echo e($ticket->product == $product->name ? 'selected' : ''); ?>>
                        <?php echo e($product->name); ?>

                    </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <!-- Category -->
            <div>
                <label class="form-label">Category</label>
                <select name="category" class="form-input">
                    <option value="">Select Category</option>
                    <?php $__currentLoopData = $categories ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($category->name); ?>" <?php echo e($ticket->category == $category->name ? 'selected' : ''); ?>>
                        <?php echo e($category->name); ?>

                    </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <!-- Biller -->
            <div>
                <label class="form-label">Biller</label>
                <select name="biller" class="form-input">
                    <option value="">Select Biller</option>
                    <?php $__currentLoopData = $billers ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $biller): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($biller->name); ?>" <?php echo e($ticket->biller == $biller->name ? 'selected' : ''); ?>>
                        <?php echo e($biller->name); ?>

                    </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <!-- Transaction Type -->
            <div>
                <label class="form-label">Transaction Type</label>
                <select name="transaction_type" class="form-input">
                    <option value="">Select Transaction Type</option>
                    <?php $__currentLoopData = $transactionTypes ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($type->name); ?>" <?php echo e($ticket->transaction_type == $type->name ? 'selected' : ''); ?>>
                        <?php echo e($type->name); ?>

                    </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex items-center justify-end gap-3 mt-8 pt-6 border-t">
            <a href="<?php echo e(route('tickets.show', $ticket)); ?>" class="btn-secondary">Cancel</a>
            <button type="submit" class="btn-primary">Update Ticket</button>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\AARON ETHES\itsov2\resources\views/tickets/edit.blade.php ENDPATH**/ ?>