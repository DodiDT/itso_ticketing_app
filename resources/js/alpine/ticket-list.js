/**
 * Alpine.js component for ticket list page
 * Handles filtering, searching, sorting, and pagination
 */

export function ticketList() {
    return {
        // Ticket data
        tickets: [],
        loading: false,
        isMyTickets: false,
        showDelegatedTab: 'assigned', // 'assigned' or 'delegated'

        // Search & filters
        search: '',
        filters: {
            status: '',
            priority: '',
            channel: '',
            dateFrom: '',
            dateTo: ''
        },

        // Sorting
        sort: {
            field: 'created_at',
            order: 'desc'
        },

        // Pagination
        pagination: {
            current_page: 1,
            last_page: 1,
            per_page: 15,
            total: 0,
            from: 0,
            to: 0
        },

        /**
         * Initialize component
         */
        init() {
            this.fetchTickets();
        },

        /**
         * Fetch tickets from API
         */
        async fetchTickets() {
            this.loading = true;

            try {
                // Build query params
                const params = new URLSearchParams();
                params.append('page', this.pagination.current_page);
                params.append('sort', this.sort.field);
                params.append('order', this.sort.order);

                // My Tickets filters
                if (this.isMyTickets) {
                    if (this.showDelegatedTab === 'delegated') {
                        params.append('delegated_by_me', '1');
                    } else {
                        params.append('my_tickets', '1');
                    }
                }

                if (this.search) params.append('search', this.search);
                if (this.filters.status) params.append('status', this.filters.status);
                if (this.filters.priority) params.append('priority', this.filters.priority);
                if (this.filters.channel) params.append('channel', this.filters.channel);
                if (this.filters.dateFrom) params.append('date_from', this.filters.dateFrom);
                if (this.filters.dateTo) params.append('date_to', this.filters.dateTo);

                // Fetch from API
                const response = await fetch(`/api/tickets?${params.toString()}`);
                const data = await response.json();

                // Update data
                this.tickets = data.data || data.tickets || [];

                // Update pagination
                this.pagination = {
                    current_page: data.current_page || 1,
                    last_page: data.last_page || 1,
                    per_page: data.per_page || 15,
                    total: data.total || 0,
                    from: data.from || 0,
                    to: data.to || 0
                };
            } catch (error) {
                console.error('Error fetching tickets:', error);
            } finally {
                this.loading = false;
            }
        },

        /**
         * Switch delegated tab
         */
        switchDelegatedTab(tab) {
            this.showDelegatedTab = tab;
            this.pagination.current_page = 1;
            this.fetchTickets();
        },

        /**
         * Reset all filters
         */
        resetFilters() {
            this.search = '';
            this.filters = {
                status: '',
                priority: '',
                channel: '',
                dateFrom: '',
                dateTo: ''
            };
            this.sort = {
                field: 'created_at',
                order: 'desc'
            };
            this.pagination.current_page = 1;
            this.fetchTickets();
        },

        /**
         * Change sort field
         */
        sortBy(field) {
            if (this.sort.field === field) {
                // Toggle order
                this.sort.order = this.sort.order === 'asc' ? 'desc' : 'asc';
            } else {
                // New field, default to desc
                this.sort.field = field;
                this.sort.order = 'desc';
            }
            this.pagination.current_page = 1;
            this.fetchTickets();
        },

        /**
         * Change page
         */
        changePage(page) {
            if (page < 1 || page > this.pagination.last_page) return;
            this.pagination.current_page = page;
            this.fetchTickets();
        },

        /**
         * Format date for display
         */
        formatDate(dateString) {
            if (!dateString) return '-';
            const date = new Date(dateString);
            return date.toLocaleDateString('id-ID', {
                day: 'numeric',
                month: 'short',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        },

        /**
         * Get status badge class
         */
        getStatusClass(status) {
            const classes = {
                open: 'badge-status-open',
                assigned: 'badge-status-assigned',
                on_progress: 'badge-status-on_progress',
                pending: 'badge-status-pending',
                delegated: 'badge-status-delegated',
                resolved: 'badge-status-resolved'
            };
            return classes[status] || 'badge-status-open';
        },

        /**
         * Get priority badge class
         */
        getPriorityClass(priority) {
            const classes = {
                low: 'badge-priority-low',
                medium: 'badge-priority-medium',
                high: 'badge-priority-high',
                critical: 'badge-priority-critical'
            };
            return classes[priority] || 'badge-priority-low';
        },

        /**
         * Format status for display
         */
        formatStatus(status) {
            if (!status) return 'Open';
            return status.replace('_', ' ').split(' ').map(word => 
                word.charAt(0).toUpperCase() + word.slice(1)
            ).join(' ');
        },

        /**
         * Format priority for display
         */
        formatPriority(priority) {
            if (!priority) return 'Low';
            return priority.charAt(0).toUpperCase() + priority.slice(1);
        },

        /**
         * Get initials from name
         */
        getInitials(name) {
            if (!name) return '?';
            const parts = name.split(' ');
            if (parts.length === 1) return parts[0].charAt(0).toUpperCase();
            return (parts[0].charAt(0) + parts[parts.length - 1].charAt(0)).toUpperCase();
        }
    };
}

// Register with Alpine
if (typeof window.Alpine !== 'undefined') {
    window.Alpine.data('ticketList', ticketList);
}
