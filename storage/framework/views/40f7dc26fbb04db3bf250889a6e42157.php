<?php $__env->startSection('title', 'Create Ticket'); ?>
<?php $__env->startSection('page-title', 'Create New Ticket'); ?>

<?php $__env->startSection('content'); ?>
<div x-data="ticketForm()" x-init="init()">
    <div class="max-w-4xl mx-auto">
        <form @submit.prevent="submitTicket" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>

            <!-- Main Form Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                    <h3 class="text-lg font-semibold text-gray-900">Ticket Information</h3>
                    <p class="text-sm text-gray-500 mt-1">Fill in the details below to create a new support ticket</p>
                </div>

                <div class="p-6 space-y-6">
                    <!-- Channel & Priority Row -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Channel -->
                        <div>
                            <label for="channel" class="form-label">Channel <span class="text-red-500">*</span></label>
                            <select id="channel"
                                    x-model="form.channel"
                                    :class="{ 'border-red-500': errors.channel }"
                                    class="form-input"
                                    required>
                                <option value="">Select Channel</option>
                                <option value="telegram">Telegram</option>
                                <option value="whatsapp">WhatsApp</option>
                                <option value="email">Email</option>
                                <option value="phone">Phone</option>
                                <option value="web">Web</option>
                            </select>
                            <p x-show="errors.channel" class="mt-1 text-xs text-red-600" x-text="errors.channel" x-cloak></p>
                        </div>

                        <!-- Priority -->
                        <div>
                            <label for="priority" class="form-label">Priority <span class="text-red-500">*</span></label>
                            <select id="priority"
                                    x-model="form.priority"
                                    :class="{ 'border-red-500': errors.priority }"
                                    class="form-input"
                                    required>
                                <option value="">Select Priority</option>
                                <option value="low">Low</option>
                                <option value="medium">Medium</option>
                                <option value="high">High</option>
                                <option value="critical">Critical</option>
                            </select>
                            <p x-show="errors.priority" class="mt-1 text-xs text-red-600" x-text="errors.priority" x-cloak></p>
                        </div>
                    </div>

                    <!-- Product, Category, Biller Row -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Product -->
                        <div>
                            <label for="product" class="form-label">Product <span class="text-red-500">*</span></label>
                            <select id="product"
                                    x-model="form.product"
                                    :class="{ 'border-red-500': errors.product }"
                                    class="form-input"
                                    required>
                                <option value="">Select Product</option>
                                <template x-for="prod in products" :key="prod.id">
                                    <option :value="prod.name" x-text="prod.name"></option>
                                </template>
                            </select>
                            <p x-show="errors.product" class="mt-1 text-xs text-red-600" x-text="errors.product" x-cloak></p>
                        </div>

                        <!-- Category -->
                        <div>
                            <label for="category" class="form-label">Category <span class="text-red-500">*</span></label>
                            <select id="category"
                                    x-model="form.category"
                                    :class="{ 'border-red-500': errors.category }"
                                    class="form-input"
                                    required>
                                <option value="">Select Category</option>
                                <template x-for="cat in categories" :key="cat.id">
                                    <option :value="cat.name" x-text="cat.name"></option>
                                </template>
                            </select>
                            <p x-show="errors.category" class="mt-1 text-xs text-red-600" x-text="errors.category" x-cloak></p>
                        </div>

                        <!-- Biller -->
                        <div>
                            <label for="biller" class="form-label">Biller</label>
                            <select id="biller"
                                    x-model="form.biller"
                                    class="form-input">
                                <option value="">Select Biller</option>
                                <template x-for="bill in billers" :key="bill.id">
                                    <option :value="bill.name" x-text="bill.name"></option>
                                </template>
                            </select>
                        </div>
                    </div>

                    <!-- Transaction Type -->
                    <div>
                        <label for="transaction_type" class="form-label">Transaction Type</label>
                        <select id="transaction_type"
                                x-model="form.transaction_type"
                                class="form-input">
                            <option value="">Select Transaction Type</option>
                            <template x-for="type in transactionTypes" :key="type.id">
                                <option :value="type.name" x-text="type.name"></option>
                            </template>
                        </select>
                    </div>

                    <!-- Assign To -->
                    <div>
                        <label for="assigned_to" class="form-label">Assign To</label>
                        <select id="assigned_to"
                                x-model="form.assigned_to"
                                class="form-input">
                            <option value="">Unassigned</option>
                            <template x-for="user in users" :key="user.id">
                                <option :value="user.id" x-text="user.name"></option>
                            </template>
                        </select>
                        <p class="text-xs text-gray-500 mt-1">Leave unassigned to let admins distribute later</p>
                    </div>

                    <!-- Requester Info Row -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Pemohon -->
                        <div>
                            <label for="pemohon" class="form-label">Requester Name <span class="text-red-500">*</span></label>
                            <input type="text"
                                   id="pemohon"
                                   x-model="form.pemohon"
                                   :class="{ 'border-red-500': errors.pemohon }"
                                   class="form-input"
                                   placeholder="John Doe"
                                   required>
                            <p x-show="errors.pemohon" class="mt-1 text-xs text-red-600" x-text="errors.pemohon" x-cloak></p>
                        </div>

                        <!-- Lembaga -->
                        <div>
                            <label for="lembaga" class="form-label">Organization/Institution <span class="text-red-500">*</span></label>
                            <input type="text"
                                   id="lembaga"
                                   x-model="form.lembaga"
                                   :class="{ 'border-red-500': errors.lembaga }"
                                   class="form-input"
                                   placeholder="PT. Example Company"
                                   required>
                            <p x-show="errors.lembaga" class="mt-1 text-xs text-red-600" x-text="errors.lembaga" x-cloak></p>
                        </div>
                    </div>

                    <!-- Permasalahan -->
                    <div>
                        <label for="permasalahan" class="form-label">Permasalahan <span class="text-red-500">*</span></label>
                        <textarea id="permasalahan"
                                  x-model="form.permasalahan"
                                  rows="6"
                                  :class="{ 'border-red-500': errors.permasalahan }"
                                  class="form-input"
                                  placeholder="Describe the issue in detail..."
                                  required></textarea>
                        <p x-show="errors.permasalahan" class="mt-1 text-xs text-red-600" x-text="errors.permasalahan" x-cloak></p>
                    </div>

                    <!-- Attachments -->
                    <div>
                        <label class="form-label">Attachments</label>
                        <div class="flex items-center justify-center w-full">
                            <label class="flex flex-col items-center justify-center w-full h-32 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100">
                                <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                    <svg class="w-8 h-8 mb-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                    </svg>
                                    <p class="text-sm text-gray-500"><span class="font-semibold">Click to upload</span> or drag and drop</p>
                                    <p class="text-xs text-gray-500">JPG, PNG, PDF, DOC, XLS (Max 5MB per file, Max 5 files)</p>
                                </div>
                                <input type="file" @change="addFile" class="hidden" multiple accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.xls,.xlsx" />
                            </label>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Allowed: Images (JPG, PNG), Documents (PDF, DOC, DOCX), Spreadsheets (XLS, XLSX)</p>

                        <!-- File List -->
                        <div class="mt-4 space-y-2" x-show="files.length > 0">
                            <template x-for="(file, index) in files" :key="index">
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                    <div class="flex items-center gap-3">
                                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900" x-text="file.name"></p>
                                            <p class="text-xs text-gray-500" x-text="(file.size / 1024 / 1024).toFixed(2) + ' MB'"></p>
                                        </div>
                                    </div>
                                    <button type="button" @click="removeFile(index)" class="text-red-600 hover:text-red-700">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </button>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex items-center justify-end gap-3">
                    <a href="<?php echo e(url('/tickets')); ?>" class="btn-secondary">Cancel</a>
                    <button type="submit" class="btn-primary" :disabled="submitting">
                        <svg x-show="submitting" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span x-text="submitting ? 'Creating...' : 'Create Ticket'"></span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
function ticketForm() {
    return {
        form: {
            channel: '',
            product: '',
            category: '',
            biller: '',
            transaction_type: '',
            pemohon: '',
            lembaga: '',
            permasalahan: '',
            priority: '',
            assigned_to: ''
        },
        products: [],
        categories: [],
        billers: [],
        transactionTypes: [],
        users: [],
        files: [],
        errors: {},
        submitting: false,

        init() {
            this.fetchProducts();
            this.fetchCategories();
            this.fetchBillers();
            this.fetchTransactionTypes();
            this.fetchUsers();
        },

        async fetchProducts() {
            try {
                const response = await fetch('/api/products');
                const data = await response.json();
                this.products = data;
            } catch (error) {
                console.error('Error fetching products:', error);
            }
        },

        async fetchCategories() {
            try {
                const response = await fetch('/api/categories');
                const data = await response.json();
                this.categories = data;
            } catch (error) {
                console.error('Error fetching categories:', error);
            }
        },

        async fetchBillers() {
            try {
                const response = await fetch('/api/billers');
                const data = await response.json();
                this.billers = data;
            } catch (error) {
                console.error('Error fetching billers:', error);
            }
        },

        async fetchTransactionTypes() {
            try {
                const response = await fetch('/api/transaction-types');
                const data = await response.json();
                this.transactionTypes = data;
            } catch (error) {
                console.error('Error fetching transaction types:', error);
            }
        },

        async fetchUsers() {
            try {
                const response = await fetch('/api/users');
                const data = await response.json();
                this.users = data.data || data.users || [];
            } catch (error) {
                console.error('Error fetching users:', error);
            }
        },

        async submitTicket() {
            this.submitting = true;
            this.errors = {};

            try {
                const formData = new FormData();
                formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);
                formData.append('channel', this.form.channel);
                formData.append('product', this.form.product);
                formData.append('category', this.form.category);
                formData.append('biller', this.form.biller);
                formData.append('transaction_type', this.form.transaction_type);
                formData.append('pemohon', this.form.pemohon);
                formData.append('lembaga', this.form.lembaga);
                formData.append('permasalahan', this.form.permasalahan);
                formData.append('priority', this.form.priority);
                if (this.form.assigned_to) {
                    formData.append('assigned_to', this.form.assigned_to);
                }

                const response = await fetch('/tickets', {
                    method: 'POST',
                    body: formData
                });

                if (response.ok) {
                    window.location.href = '/tickets';
                } else {
                    const error = await response.json();
                    if (error.errors) {
                        this.errors = error.errors;
                    } else {
                        alert(error.message || 'Failed to create ticket');
                    }
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Failed to create ticket');
            } finally {
                this.submitting = false;
            }
        },

        addFile(event) {
            const files = Array.from(event.target.files);
            const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'application/pdf', 
                                  'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                  'application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'];
            const maxFileSize = 5 * 1024 * 1024; // 5MB
            const maxFiles = 5;

            files.forEach(file => {
                // Check file count
                if (this.files.length >= maxFiles) {
                    alert(`Maximum ${maxFiles} files allowed`);
                    return;
                }

                // Check file type
                if (!allowedTypes.includes(file.type)) {
                    alert(`File ${file.name} has invalid type. Allowed: JPG, PNG, PDF, DOC, XLS`);
                    return;
                }

                // Check file size
                if (file.size > maxFileSize) {
                    alert(`File ${file.name} exceeds 5MB limit`);
                    return;
                }

                this.files.push(file);
            });

            // Reset input
            event.target.value = '';
        },

        removeFile(index) {
            this.files.splice(index, 1);
        }
    };
}
</script>
<?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\AARON ETHES\itsov2\resources\views/tickets/create.blade.php ENDPATH**/ ?>