/**
 * Alpine.js component for ticket creation form
 * Handles dynamic cascading dropdowns and form submission
 */

export function ticketForm() {
    return {
        // Form data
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

        // Dropdown options
        products: [],
        categories: [],
        billers: [],
        transactionTypes: [],
        users: [],

        // File uploads
        files: [],

        // Validation errors
        errors: {},

        // Submitting state
        submitting: false,

        /**
         * Initialize component
         */
        init() {
            this.fetchProducts();
            this.fetchCategories();
            this.fetchBillers();
            this.fetchTransactionTypes();
            this.fetchUsers();
        },

        /**
         * Fetch products from API
         */
        async fetchProducts() {
            try {
                const response = await fetch('/api/products');
                const data = await response.json();
                this.products = data;
            } catch (error) {
                console.error('Error fetching products:', error);
            }
        },

        /**
         * Fetch categories from API
         */
        async fetchCategories() {
            try {
                const response = await fetch('/api/categories');
                const data = await response.json();
                this.categories = data;
            } catch (error) {
                console.error('Error fetching categories:', error);
            }
        },

        /**
         * Fetch billers from API
         */
        async fetchBillers() {
            try {
                const response = await fetch('/api/billers');
                const data = await response.json();
                this.billers = data;
            } catch (error) {
                console.error('Error fetching billers:', error);
            }
        },

        /**
         * Fetch transaction types from API
         */
        async fetchTransactionTypes() {
            try {
                const response = await fetch('/api/transaction-types');
                const data = await response.json();
                this.transactionTypes = data;
            } catch (error) {
                console.error('Error fetching transaction types:', error);
            }
        },

        /**
         * Fetch available users for assignment
         */
        async fetchUsers() {
            try {
                const response = await fetch('/api/users');
                const data = await response.json();
                this.users = data;
            } catch (error) {
                console.error('Error fetching users:', error);
            }
        },

        /**
         * Handle channel change
         */
        onChannelChange() {
            this.fetchProducts();
        },

        /**
         * Handle product change
         */
        onProductChange() {
            this.fetchCategories();
        },

        /**
         * Handle category change
         */
        onCategoryChange() {
            this.fetchBillers();
        },

        /**
         * Handle file input change
         */
        onFileChange(event) {
            const newFiles = Array.from(event.target.files);
            
            // Validate and add files
            newFiles.forEach(file => {
                // Check file size (10MB limit)
                if (file.size > 10 * 1024 * 1024) {
                    alert(`File ${file.name} exceeds 10MB limit`);
                    return;
                }
                
                // Check file type
                const allowedTypes = [
                    'application/pdf',
                    'application/msword',
                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                    'application/vnd.ms-excel',
                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                    'image/png',
                    'image/jpeg',
                    'image/jpg'
                ];
                
                if (!allowedTypes.includes(file.type)) {
                    alert(`File ${file.name} is not an allowed type`);
                    return;
                }
                
                this.files.push(file);
            });
        },

        /**
         * Remove a file from the upload list
         */
        removeFile(index) {
            this.files.splice(index, 1);
        },

        /**
         * Validate form before submission
         */
        validate() {
            this.errors = {};
            
            if (!this.form.channel) this.errors.channel = 'Channel is required';
            if (!this.form.product) this.errors.product = 'Product is required';
            if (!this.form.category) this.errors.category = 'Category is required';
            if (!this.form.pemohon) this.errors.pemohon = 'Requester name is required';
            if (!this.form.lembaga) this.errors.lembaga = 'Organization is required';
            if (!this.form.permasalahan) this.errors.permasalahan = 'Problem description is required';
            if (!this.form.priority) this.errors.priority = 'Priority is required';
            
            return Object.keys(this.errors).length === 0;
        },

        /**
         * Submit the ticket form
         */
        async submitTicket() {
            if (!this.validate()) {
                // Scroll to first error
                const firstError = document.querySelector('.border-red-500');
                if (firstError) firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return;
            }

            this.submitting = true;

            try {
                // Create FormData object
                const formData = new FormData();
                
                // Append form fields
                for (const [key, value] of Object.entries(this.form)) {
                    if (value) formData.append(key, value);
                }
                
                // Append files
                this.files.forEach((file, index) => {
                    formData.append(`attachments[${index}]`, file);
                });

                // Submit to server
                const response = await fetch('/tickets', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const result = await response.json();

                if (response.ok) {
                    // Redirect to ticket detail page
                    window.location.href = `/tickets/${result.ticket.id}`;
                } else {
                    // Handle validation errors
                    if (result.errors) {
                        this.errors = result.errors;
                    } else {
                        alert(result.message || 'Failed to create ticket');
                    }
                }
            } catch (error) {
                console.error('Error submitting ticket:', error);
                alert('An error occurred while creating the ticket');
            } finally {
                this.submitting = false;
            }
        }
    };
}

// Register with Alpine
if (typeof window.Alpine !== 'undefined') {
    window.Alpine.data('ticketForm', ticketForm);
}
