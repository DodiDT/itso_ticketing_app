<?php $__env->startSection('title', 'My Profile'); ?>
<?php $__env->startSection('page-title', 'My Profile'); ?>

<?php $__env->startSection('content'); ?>
<div x-data="profileForm()" x-init="init()">
    <div class="max-w-4xl mx-auto">
        <!-- Profile Header -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-6">
            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 h-32"></div>
            <div class="px-6 pb-6">
                <div class="flex flex-col sm:flex-row items-center sm:items-end -mt-12">
                    <div class="w-24 h-24 rounded-full bg-white p-1 shadow-lg">
                        <div class="w-full h-full rounded-full bg-blue-500 flex items-center justify-center text-white text-3xl font-bold"
                             x-text="getInitials(user.name)">
                        </div>
                    </div>
                    <div class="mt-4 sm:mt-0 sm:ml-4 sm:pb-2 text-center sm:text-left">
                        <h2 class="text-2xl font-bold text-gray-900" x-text="user.name"></h2>
                        <p class="text-gray-500" x-text="user.email"></p>
                    </div>
                    <div class="mt-4 sm:mt-0 sm:ml-auto">
                        <span :class="user.is_admin ? 'bg-purple-100 text-purple-800' : 'bg-gray-100 text-gray-800'"
                              class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium">
                            <span x-text="user.is_admin ? 'Administrator' : 'Support Agent'"></span>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Stats Sidebar -->
            <div class="space-y-6">
                <!-- Stats Card -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Statistics</h3>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="text-gray-500">Tickets Assigned</span>
                            <span class="font-semibold text-gray-900" x-text="stats.assigned">0</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-500">In Progress</span>
                            <span class="font-semibold text-yellow-600" x-text="stats.in_progress">0</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-500">Resolved</span>
                            <span class="font-semibold text-green-600" x-text="stats.resolved">0</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-500">Resolution Rate</span>
                            <span class="font-semibold text-blue-600" x-text="stats.resolution_rate + '%'">0%</span>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
                    <div class="space-y-2">
                        <a href="<?php echo e(url('/tickets/my')); ?>" class="flex items-center p-3 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                            <span class="ml-3 text-sm font-medium text-gray-900">My Tickets</span>
                        </a>
                        <a href="<?php echo e(url('/dashboard')); ?>" class="flex items-center p-3 bg-green-50 rounded-lg hover:bg-green-100 transition-colors">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                            </svg>
                            <span class="ml-3 text-sm font-medium text-gray-900">Dashboard</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Main Form -->
            <div class="md:col-span-2 space-y-6">
                <!-- Edit Profile Form -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Edit Profile</h3>
                    <form @submit.prevent="updateProfile">
                        <?php echo csrf_field(); ?>
                        <div class="space-y-4">
                            <!-- Name -->
                            <div>
                                <label class="form-label">Full Name</label>
                                <input type="text" x-model="formData.name" class="form-input" required>
                            </div>

                            <!-- Telegram Chat ID -->
                            <div>
                                <label class="form-label">Telegram Chat ID</label>
                                <div class="flex gap-2">
                                    <input type="text" x-model="formData.telegram_chat_id" class="form-input" placeholder="Enter your Telegram Chat ID">
                                    <a href="https://t.me/<?php echo e(env('TELEGRAM_BOT_USERNAME')); ?>" target="_blank" 
                                       class="btn-secondary whitespace-nowrap"
                                       x-show="telegramBotUsername">
                                        <svg class="w-4 h-4 mr-1 inline" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/>
                                        </svg>
                                        Get Chat ID
                                    </a>
                                </div>
                                <p class="text-xs text-gray-500 mt-1">
                                    Link your Telegram to receive notifications. 
                                    <a href="#" @click.prevent="linkTelegram" class="text-blue-600 hover:underline" x-show="!formData.telegram_chat_id">Link now</a>
                                </p>
                            </div>

                            <!-- Current Password -->
                            <div>
                                <label class="form-label">Current Password <span class="text-red-500">*</span></label>
                                <input type="password" x-model="formData.current_password" class="form-input" placeholder="Required to change password">
                                <p class="text-xs text-gray-500 mt-1">Wajib diisi untuk mengubah password</p>
                            </div>

                            <!-- New Password -->
                            <div>
                                <label class="form-label">New Password <span class="text-red-500">*</span></label>
                                <input type="password" x-model="formData.password" class="form-input" placeholder="Min. 8 characters">
                                <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ingin mengubah</p>
                            </div>

                            <!-- Confirm Password -->
                            <div>
                                <label class="form-label">Confirm New Password <span class="text-red-500">*</span></label>
                                <input type="password" x-model="formData.password_confirmation" class="form-input" placeholder="Confirm your new password">
                                <p class="text-xs text-gray-500 mt-1">Harus sama dengan password baru</p>
                            </div>
                        </div>

                        <div class="mt-6 flex items-center justify-end gap-3">
                            <button type="button" @click="resetForm" class="btn-secondary">Reset</button>
                            <button type="submit" class="btn-primary" :disabled="submitting">
                                <span x-text="submitting ? 'Saving...' : 'Save Changes'"></span>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Telegram Notification Info -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Telegram Notifications</h3>
                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0">
                            <svg class="w-12 h-12 text-blue-500" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <p class="font-medium text-gray-900 mb-2">Receive notifications on Telegram</p>
                            <p class="text-sm text-gray-500 mb-3">
                                Link your Telegram account to receive instant notifications for:
                            </p>
                            <ul class="text-sm text-gray-600 space-y-1 mb-4">
                                <li class="flex items-center">
                                    <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                    New ticket assignments
                                </li>
                                <li class="flex items-center">
                                    <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                    Ticket status updates
                                </li>
                                <li class="flex items-center">
                                    <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                    New notes on your tickets
                                </li>
                            </ul>
                            <div x-show="formData.telegram_chat_id" class="bg-green-50 border border-green-200 rounded-lg p-3">
                                <p class="text-sm text-green-800">
                                    <strong>✓ Connected:</strong> Chat ID <code class="bg-green-100 px-2 py-0.5 rounded"><?php echo e(auth()->user()->telegram_chat_id ?? ''); ?></code>
                                </p>
                            </div>
                            <div x-show="!formData.telegram_chat_id" class="bg-blue-50 border border-blue-200 rounded-lg p-3">
                                <p class="text-sm text-blue-800">
                                    <strong>⚠ Not connected:</strong> Add your Telegram Chat ID above to receive notifications.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('alpine-components'); ?>
<script>
function profileForm() {
    return {
        user: {
            id: <?php echo e(auth()->id() ?? 0); ?>,
            name: '<?php echo e(auth()->user()->name ?? "User"); ?>',
            is_admin: <?php echo e(auth()->user()->is_admin ?? 0 ? 'true' : 'false'); ?>,
            telegram_chat_id: '<?php echo e(auth()->user()->telegram_chat_id ?? ""); ?>'
        },
        telegramBotUsername: '<?php echo e(env("TELEGRAM_BOT_USERNAME") ?? ""); ?>',
        stats: {
            assigned: 0,
            in_progress: 0,
            resolved: 0,
            resolution_rate: 0
        },
        formData: {
            name: '',
            telegram_chat_id: '',
            current_password: '',
            password: '',
            password_confirmation: ''
        },
        submitting: false,

        init() {
            this.formData.name = this.user.name;
            this.formData.telegram_chat_id = this.user.telegram_chat_id || '';
            this.fetchStats();
        },

        async fetchStats() {
            try {
                const response = await fetch(`/api/users/${this.user.id}/stats`);
                const data = await response.json();
                this.stats = data;
            } catch (error) {
                console.error('Error fetching stats:', error);
            }
        },

        async updateProfile() {
            this.submitting = true;
            try {
                const response = await fetch('<?php echo e(route("profile.update")); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        name: this.formData.name,
                        telegram_chat_id: this.formData.telegram_chat_id || null,
                        current_password: this.formData.current_password || null,
                        password: this.formData.password || null,
                        password_confirmation: this.formData.password_confirmation || null
                    })
                });

                const result = await response.json();

                if (response.ok) {
                    alert('Profile updated successfully');
                    this.formData.current_password = '';
                    this.formData.password = '';
                    this.formData.password_confirmation = '';
                    if (this.formData.telegram_chat_id) {
                        alert('Telegram linked successfully! You will now receive notifications.');
                    }
                } else {
                    if (result.errors) {
                        const errors = Object.values(result.errors).flat().join('\n');
                        alert('Validation errors:\n' + errors);
                    } else {
                        alert(result.message || 'Failed to update profile');
                    }
                }
            } catch (error) {
                console.error('Error updating profile:', error);
                alert('An error occurred while updating the profile');
            } finally {
                this.submitting = false;
            }
        },

        resetForm() {
            this.formData.name = this.user.name;
            this.formData.telegram_chat_id = this.user.telegram_chat_id || '';
            this.formData.current_password = '';
            this.formData.password = '';
            this.formData.password_confirmation = '';
        },

        linkTelegram() {
            if (!this.telegramBotUsername) {
                alert('Telegram bot not configured. Please contact administrator.');
                return;
            }
            window.open(`https://t.me/${this.telegramBotUsername}`, '_blank');
            alert('Please send any message to the bot, then save your profile with the Chat ID provided by the bot.');
        },

        getInitials(name) {
            if (!name) return '?';
            const parts = name.split(' ');
            if (parts.length === 1) return parts[0].charAt(0).toUpperCase();
            return (parts[0].charAt(0) + parts[parts.length - 1].charAt(0)).toUpperCase();
        }
    }
}
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\AARON ETHES\itsov2\resources\views/profile/index.blade.php ENDPATH**/ ?>