<?php $__env->startSection('title', 'Categories'); ?>
<?php $__env->startSection('page-title', 'Categories Management'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl" x-data="categoriesManager()">
    <!-- Action Bar -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
        <div class="flex items-center justify-between">
            <div class="flex-1 max-w-md">
                <input type="text" x-model="search" @input.debounce.300ms="filterData()" 
                       placeholder="Search categories..." class="form-input">
            </div>
            <button @click="showAddModal = true" class="btn-primary">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Add Category
            </button>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="table-base">
            <thead class="table-header bg-gray-50">
                <tr>
                    <th class="table-header-cell">ID</th>
                    <th class="table-header-cell">Name</th>
                    <th class="table-header-cell">Code</th>
                    <th class="table-header-cell">Description</th>
                    <th class="table-header-cell">Status</th>
                    <th class="table-header-cell text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
                <template x-for="item in filteredData" :key="item.id">
                    <tr class="table-row">
                        <td class="table-cell font-medium" x-text="item.id"></td>
                        <td class="table-cell" x-text="item.name"></td>
                        <td class="table-cell" x-text="item.code || '-'"></td>
                        <td class="table-cell max-w-xs truncate text-gray-500" x-text="item.description || '-'"></td>
                        <td class="table-cell">
                            <span :class="item.is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700'" 
                                  class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                                  x-text="item.is_active ? 'Active' : 'Inactive'">
                            </span>
                        </td>
                        <td class="table-cell text-right">
                            <button @click="editItem(item)" class="text-blue-600 hover:text-blue-800 text-sm font-medium mr-3">
                                Edit
                            </button>
                            <button @click="deleteItem(item)" class="text-red-600 hover:text-red-800 text-sm font-medium">
                                Delete
                            </button>
                        </td>
                    </tr>
                </template>
            </tbody>
        </table>
    </div>

    <!-- Add/Edit Modal -->
    <div x-show="showAddModal || showEditModal" x-cloak 
         class="fixed inset-0 z-50 overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75" @click="showAddModal = false; showEditModal = false"></div>
            
            <div class="relative bg-white rounded-xl shadow-xl max-w-md w-full p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4" x-text="showAddModal ? 'Add Category' : 'Edit Category'"></h3>
                
                <form @submit.prevent="submitForm">
                    <div class="space-y-4">
                        <div>
                            <label class="form-label">Name <span class="text-red-500">*</span></label>
                            <input type="text" x-model="form.name" class="form-input" required>
                        </div>
                        <div>
                            <label class="form-label">Code</label>
                            <input type="text" x-model="form.code" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Description</label>
                            <textarea x-model="form.description" class="form-input" rows="3"></textarea>
                        </div>
                        <div x-show="showEditModal">
                            <label class="flex items-center">
                                <input type="checkbox" x-model="form.is_active" class="rounded border-gray-300 text-blue-600">
                                <span class="ml-2 text-sm text-gray-700">Active</span>
                            </label>
                        </div>
                    </div>
                    
                    <div class="flex justify-end gap-3 mt-6">
                        <button type="button" @click="showAddModal = false; showEditModal = false" class="btn-secondary">
                            Cancel
                        </button>
                        <button type="submit" class="btn-primary" :disabled="submitting">
                            <span x-show="!submitting">Save</span>
                            <span x-show="submitting">Saving...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
function categoriesManager() {
    return {
        categories: <?php echo json_encode($categories->items()); ?>,
        search: '',
        filteredData: [],
        showAddModal: false,
        showEditModal: false,
        submitting: false,
        form: {
            id: null,
            name: '',
            code: '',
            description: '',
            is_active: true
        },

        init() {
            this.filterData();
        },

        filterData() {
            if (this.search) {
                this.filteredData = this.categories.filter(c => 
                    c.name.toLowerCase().includes(this.search.toLowerCase()) ||
                    (c.code && c.code.toLowerCase().includes(this.search.toLowerCase()))
                );
            } else {
                this.filteredData = this.categories;
            }
        },

        editItem(item) {
            this.form = { ...item };
            this.showEditModal = true;
        },

        async submitForm() {
            this.submitting = true;
            try {
                const url = this.showAddModal ? '/master-data/categories' : `/master-data/categories/${this.form.id}`;
                const method = this.showAddModal ? 'POST' : 'PUT';
                
                const formData = new FormData();
                formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);
                formData.append('_method', method);
                formData.append('name', this.form.name);
                formData.append('code', this.form.code || '');
                formData.append('description', this.form.description || '');
                if (this.showEditModal) {
                    formData.append('is_active', this.form.is_active ? '1' : '0');
                }

                const response = await fetch(url, {
                    method: 'POST',
                    body: formData
                });

                if (response.ok) {
                    location.reload();
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Failed to save category');
            } finally {
                this.submitting = false;
            }
        },

        async deleteItem(item) {
            if (!confirm(`Delete category "${item.name}"?`)) return;
            
            try {
                const formData = new FormData();
                formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);
                formData.append('_method', 'DELETE');

                const response = await fetch(`/master-data/categories/${item.id}`, {
                    method: 'POST',
                    body: formData
                });

                if (response.ok) {
                    location.reload();
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Failed to delete category');
            }
        },

        formatDate(dateString) {
            return new Date(dateString).toLocaleDateString('id-ID', {
                day: 'numeric', month: 'short', year: 'numeric'
            });
        }
    };
}
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\AARON ETHES\itsov2\resources\views/master-data/categories/index.blade.php ENDPATH**/ ?>