<?php $__env->startSection('title', 'User Management'); ?>
<?php $__env->startSection('page-title', 'User Management'); ?>

<?php $__env->startSection('content'); ?>
<div x-data="userManagement()" x-init="init()">
    <!-- Header Actions -->
    <div class="flex items-center justify-between mb-6">
        <div class="flex-1 max-w-md">
            <div class="relative">
                <input type="text" 
                       x-model="search"
                       @input.debounce.300ms="fetchUsers()"
                       placeholder="Search users..."
                       class="form-input pl-10">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>
        </div>
        <button @click="showCreateModal = true" class="btn-primary ml-4">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Add User
        </button>
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table-base">
                <thead class="table-header bg-gray-50">
                    <tr>
                        <th class="table-header-cell">User</th>
                        <th class="table-header-cell">Username</th>
                        <th class="table-header-cell">Role</th>
                        <th class="table-header-cell">Status</th>
                        <th class="table-header-cell text-center">Tickets Assigned</th>
                        <th class="table-header-cell">Joined</th>
                        <th class="table-header-cell text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    <!-- Loading State -->
                    <tr x-show="loading">
                        <td colspan="7" class="px-6 py-12 text-center">
                            <svg class="animate-spin mx-auto h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <p class="mt-2 text-gray-500">Loading users...</p>
                        </td>
                    </tr>

                    <!-- Empty State -->
                    <tr x-show="!loading && users.length === 0" x-cloak>
                        <td colspan="7" class="px-6 py-12 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                            <p class="mt-2 text-gray-500">No users found</p>
                        </td>
                    </tr>

                    <!-- Users -->
                    <template x-for="user in users" :key="user.id">
                        <tr class="table-row">
                            <td class="table-cell">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 rounded-full flex items-center justify-center text-white font-medium"
                                         :class="user.is_active ? 'bg-blue-500' : 'bg-gray-400'"
                                         x-text="getInitials(user.name)">
                                    </div>
                                    <div class="ml-4">
                                        <p class="font-medium text-gray-900" x-text="user.name"></p>
                                    </div>
                                </div>
                            </td>
                            <td class="table-cell text-gray-500 font-mono" x-text="user.username || '-'"></td>
                            <td class="table-cell">
                                <span :class="user.is_admin ? 'bg-purple-100 text-purple-800' : 'bg-gray-100 text-gray-800'"
                                      class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium">
                                    <span x-text="user.is_admin ? 'Admin' : 'Agent'"></span>
                                </span>
                            </td>
                            <td class="table-cell">
                                <span :class="user.is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'"
                                      class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium">
                                    <span x-text="user.is_active ? 'Active' : 'Inactive'"></span>
                                </span>
                            </td>
                            <td class="table-cell text-center font-semibold" x-text="user.tickets_count || 0"></td>
                            <td class="table-cell text-gray-500 text-sm" x-text="formatDate(user.created_at)"></td>
                            <td class="table-cell text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button @click="editUser(user)" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                        Edit
                                    </button>
                                    <button @click="resetPassword(user)" class="text-purple-600 hover:text-purple-800 text-sm font-medium">
                                        Reset
                                    </button>
                                    <button @click="deleteUser(user)" class="text-red-600 hover:text-red-800 text-sm font-medium">
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-between" x-show="users.length > 0 && !loading">
            <div class="text-sm text-gray-500">
                Menampilkan <span x-text="pagination.from"></span> sampai <span x-text="pagination.to"></span> dari <span x-text="pagination.total"></span> hasil
            </div>
            <div class="flex items-center gap-2">
                <button @click="changePage(pagination.current_page - 1)"
                        :disabled="pagination.current_page <= 1"
                        class="btn-secondary py-1.5 px-3 text-sm disabled:opacity-50 disabled:cursor-not-allowed">
                    Sebelumnya
                </button>

                <template x-for="page in pagination.last_page" :key="page">
                    <button @click="changePage(page)"
                            :class="page === pagination.current_page ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-50'"
                            class="w-8 h-8 rounded-lg text-sm font-medium transition-colors"
                            x-text="page">
                    </button>
                </template>

                <button @click="changePage(pagination.current_page + 1)"
                        :disabled="pagination.current_page >= pagination.last_page"
                        class="btn-secondary py-1.5 px-3 text-sm disabled:opacity-50 disabled:cursor-not-allowed">
                    Berikutnya
                </button>
            </div>
        </div>
    </div>

    <!-- Create/Edit User Modal -->
    <div x-show="showCreateModal || showEditModal"
         x-cloak
         @keydown.escape.window="showCreateModal = false; showEditModal = false;"
         class="fixed inset-0 z-50 overflow-y-auto"
         style="display: none;">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <!-- Backdrop -->
            <div x-show="showCreateModal || showEditModal"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75"
                 @click="showCreateModal = false; showEditModal = false;">
            </div>

            <!-- Modal Panel -->
            <div x-show="showCreateModal || showEditModal"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="inline-block w-full max-w-md p-6 my-8 overflow-hidden text-left align-middle transition-all transform bg-white shadow-xl rounded-2xl">

                <h3 class="text-lg font-semibold text-gray-900 mb-4" x-text="showEditModal ? 'Edit User' : 'Add New User'"></h3>

                <form @submit.prevent="submitUser">
                    <?php echo csrf_field(); ?>
                    <!-- Full Name -->
                    <div class="mb-4">
                        <label class="form-label">Full Name</label>
                        <input type="text" x-model="formData.name" class="form-input" required>
                    </div>

                    <!-- Username -->
                    <div class="mb-4">
                        <label class="form-label">Username</label>
                        <input type="text" x-model="formData.username" class="form-input" required
                               placeholder="e.g., john.doe">
                        <p class="mt-1 text-xs text-gray-500">Username harus unik dan tidak bisa diubah setelah dibuat.</p>
                    </div>

                    <!-- Password with Generate Button -->
                    <div class="mb-4" x-show="!showEditModal">
                        <label class="form-label">Password</label>
                        <div class="flex gap-2">
                            <input type="text" x-model="formData.password" readonly 
                                   class="form-input flex-1 font-mono"
                                   placeholder="Click Generate to create password">
                            <button type="button" @click="generatePassword()" 
                                    class="btn-primary bg-green-600 hover:bg-green-700 px-6">
                                Generate
                            </button>
                        </div>
                        <p class="mt-1 text-xs text-gray-500">Password akan di-generate otomatis. Klik tombol untuk generate baru.</p>
                    </div>

                    <!-- Role -->
                    <div class="mb-4">
                        <label class="form-label">Role</label>
                        <select x-model="formData.is_admin" class="form-input">
                            <option value="0">Agent</option>
                            <option value="1">Admin</option>
                        </select>
                    </div>

                    <!-- Telegram Chat ID -->
                    <div class="mb-4">
                        <label class="form-label">Telegram Chat ID</label>
                        <input type="text" x-model="formData.telegram_chat_id" class="form-input" placeholder="e.g., 289765875">
                    </div>

                    <!-- Status -->
                    <div class="mb-6">
                        <label class="flex items-center">
                            <input type="checkbox" x-model="formData.is_active" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <span class="ml-2 text-sm text-gray-700">Active</span>
                        </label>
                    </div>

                    <div class="flex justify-end gap-3">
                        <button type="button" @click="closeModal()" class="btn-secondary">Cancel</button>
                        <button type="submit" class="btn-primary" :disabled="submitting || (!showEditModal && !formData.password)">
                            <span x-text="submitting ? 'Saving...' : (showEditModal ? 'Update' : 'Create')"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div x-show="showDeleteModal" 
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto"
         style="display: none;">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div x-show="showDeleteModal"
                 class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75"
                 @click="showDeleteModal = false">
            </div>

            <div class="inline-block w-full max-w-md p-6 my-8 overflow-hidden text-left align-middle transition-all transform bg-white shadow-xl rounded-2xl">
                <div class="flex items-center gap-3 mb-4">
                    <div class="flex-shrink-0 w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">Delete User</h3>
                </div>
                
                <p class="text-gray-600 mb-6">
                    Are you sure you want to delete <strong x-text="userToDelete?.name"></strong>? This action cannot be undone.
                </p>

                <div class="flex justify-end gap-3">
                    <button type="button" @click="showDeleteModal = false" class="btn-secondary">Cancel</button>
                    <button type="button" @click="confirmDelete" class="btn-danger">Delete</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Reset Password Modal -->
    <div x-show="showResetModal"
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto"
         style="display: none;">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div x-show="showResetModal"
                 class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75"
                 @click="showResetModal = false">
            </div>

            <div class="inline-block w-full max-w-md p-6 my-8 overflow-hidden text-left align-middle transition-all transform bg-white shadow-xl rounded-2xl">
                <div class="flex items-center gap-3 mb-4">
                    <div class="flex-shrink-0 w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">Reset Password</h3>
                </div>

                <p class="text-gray-600 mb-4">
                    Apakah Anda yakin ingin mereset password untuk <strong x-text="userToReset?.name"></strong>?
                </p>

                <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6">
                    <div class="flex">
                        <svg class="w-5 h-5 text-yellow-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                        <p class="text-sm text-yellow-700">
                            <strong>Peringatan:</strong> Password baru akan ditampilkan sekali. Pastikan untuk segera menyimpannya!
                        </p>
                    </div>
                </div>

                <!-- Password Display (shown after reset) -->
                <div x-show="resetPasswordResult" x-cloak class="mb-6">
                    <label class="form-label text-sm text-gray-600">Password Baru:</label>
                    <div class="flex gap-2">
                        <input type="text" :value="resetPasswordResult" readonly 
                               class="form-input flex-1 font-mono text-lg">
                        <button type="button" @click="copyResetPassword()" 
                                class="btn-secondary px-3" title="Salin password">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                            </svg>
                        </button>
                    </div>
                    <p class="mt-1 text-xs text-red-600">⚠️ Simpan password ini! Tidak akan ditampilkan lagi.</p>
                </div>

                <div class="flex justify-end gap-3" x-show="!resetPasswordResult">
                    <button type="button" @click="showResetModal = false" class="btn-secondary">Batal</button>
                    <button type="button" @click="confirmResetPassword()" class="btn-primary bg-purple-600 hover:bg-purple-700">
                        Reset Password
                    </button>
                </div>

                <div class="flex justify-end" x-show="resetPasswordResult" x-cloak>
                    <button type="button" @click="showResetModal = false; resetPasswordResult = ''" class="btn-primary">
                        Selesai
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('alpine-components'); ?>
<script>
function userManagement() {
    return {
        users: [],
        loading: false,
        search: '',
        pagination: {
            current_page: 1,
            last_page: 1,
            per_page: 15,
            total: 0,
            from: 0,
            to: 0
        },
        showCreateModal: false,
        showEditModal: false,
        showDeleteModal: false,
        showResetModal: false,
        submitting: false,
        resetPasswordResult: '',
        formData: {
            id: null,
            name: '',
            username: '',
            password: '',
            is_admin: '0',
            is_active: true,
            telegram_chat_id: ''
        },
        userToDelete: null,
        userToReset: null,

        init() {
            this.fetchUsers();
        },

        closeModal() {
            this.showCreateModal = false;
            this.showEditModal = false;
            this.formData = { 
                id: null,
                name: '', 
                username: '',
                password: '',
                is_admin: '0', 
                is_active: true, 
                telegram_chat_id: '' 
            };
        },

        async fetchUsers() {
            this.loading = true;
            try {
                const params = new URLSearchParams();
                params.append('page', this.pagination.current_page);
                if (this.search) params.append('search', this.search);

                const response = await fetch(`/api/users?${params.toString()}`);
                const data = await response.json();
                
                this.users = data.data || data.users || [];
                this.pagination = {
                    current_page: data.current_page || 1,
                    last_page: data.last_page || 1,
                    per_page: data.per_page || 15,
                    total: data.total || 0,
                    from: data.from || 0,
                    to: data.to || 0
                };
            } catch (error) {
                console.error('Error fetching users:', error);
            } finally {
                this.loading = false;
            }
        },

        changePage(page) {
            if (page < 1 || page > this.pagination.last_page) return;
            this.pagination.current_page = page;
            this.fetchUsers();
        },

        editUser(user) {
            this.formData = {
                id: user.id,
                name: user.name,
                username: user.username || '',
                is_admin: user.is_admin ? '1' : '0',
                is_active: user.is_active,
                telegram_chat_id: user.telegram_chat_id || ''
            };
            this.showEditModal = true;
        },

        generatePassword() {
            const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789!@#$%';
            let password = '';
            for (let i = 0; i < 12; i++) {
                password += chars.charAt(Math.floor(Math.random() * chars.length));
            }
            this.formData.password = password;
        },

        copyPassword() {
            if (this.formData.password) {
                navigator.clipboard.writeText(this.formData.password);
                alert('Password copied to clipboard!');
            }
        },

        deleteUser(user) {
            this.userToDelete = user;
            this.showDeleteModal = true;
        },

        async confirmDelete() {
            try {
                const response = await fetch(`/api/users/${this.userToDelete.id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    }
                });

                if (response.ok) {
                    this.showDeleteModal = false;
                    this.fetchUsers();
                } else {
                    alert('Failed to delete user');
                }
            } catch (error) {
                console.error('Error deleting user:', error);
                alert('An error occurred while deleting the user');
            }
        },

        async submitUser() {
            this.submitting = true;
            try {
                const url = this.showEditModal
                    ? `/api/users/${this.formData.id}`
                    : '/api/users';
                const method = this.showEditModal ? 'PUT' : 'POST';

                const body = {
                    name: this.formData.name,
                    username: this.formData.username,
                    is_admin: this.formData.is_admin === '1',
                    is_active: this.formData.is_active,
                    telegram_chat_id: this.formData.telegram_chat_id || null
                };

                // Only send password for create (not for edit)
                if (!this.showEditModal) {
                    body.password = this.formData.password;
                }

                const response = await fetch(url, {
                    method: method,
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(body)
                });

                const result = await response.json();

                if (response.ok) {
                    alert(this.showEditModal ? 'User updated successfully!' : 'User created successfully!');
                    this.closeModal();
                    this.fetchUsers();
                } else {
                    if (result.errors) {
                        const errors = Object.values(result.errors).flat().join('\n');
                        alert('Validation errors:\n' + errors);
                    } else {
                        alert('Error: ' + (result.message || 'Failed to save user'));
                    }
                }
            } catch (error) {
                alert('An error occurred: ' + error.message);
            } finally {
                this.submitting = false;
            }
        },

        resetPassword(user) {
            this.userToReset = user;
            this.resetPasswordResult = '';
            this.showResetModal = true;
        },

        async confirmResetPassword() {
            if (!this.userToReset) return;
            
            try {
                const response = await fetch(`/api/users/${this.userToReset.id}/reset-password`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    }
                });

                const result = await response.json();

                if (response.ok) {
                    this.resetPasswordResult = result.password;
                } else {
                    alert('Error: ' + (result.message || 'Gagal mereset password'));
                }
            } catch (error) {
                alert('Terjadi kesalahan: ' + error.message);
            }
        },

        copyResetPassword() {
            if (this.resetPasswordResult) {
                navigator.clipboard.writeText(this.resetPasswordResult);
                alert('Password berhasil disalin ke clipboard!');
            }
        },

        copyPassword() {
            if (this.generatedPassword) {
                navigator.clipboard.writeText(this.generatedPassword);
                alert('Password copied to clipboard!');
            }
        },

        formatDate(dateString) {
            if (!dateString) return '-';
            const date = new Date(dateString);
            return date.toLocaleDateString('id-ID', {
                day: 'numeric',
                month: 'short',
                year: 'numeric'
            });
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

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\AARON ETHES\itsov2\resources\views/users/index.blade.php ENDPATH**/ ?>