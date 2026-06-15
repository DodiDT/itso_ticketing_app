<?php
    $myTickets = $myTickets ?? false;
?>

<?php $__env->startSection('title', $myTickets ? 'My Tickets' : 'Tickets'); ?>
<?php $__env->startSection('page-title', $myTickets ? 'My Tickets' : 'All Tickets'); ?>

<?php $__env->startSection('content'); ?>
<div x-data="ticketList(<?php echo e(json_encode($tickets)); ?>, <?php echo e(json_encode($filters)); ?>, <?php echo e(json_encode($sort)); ?>, <?php echo e($myTickets ?? 'false'); ?>)" x-init="init()">
    <?php if($myTickets ?? false): ?>
    <!-- Tabs for My Tickets -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 mb-6">
        <div class="border-b border-gray-200">
            <nav class="-mb-px flex">
                <button @click="switchDelegatedTab('assigned')"
                        :class="showDelegatedTab === 'assigned' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                        class="w-1/2 py-4 px-1 text-center border-b-2 font-medium text-sm">
                    📋 Assigned to Me
                </button>
                <button @click="switchDelegatedTab('delegated')"
                        :class="showDelegatedTab === 'delegated' ? 'border-red-500 text-red-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                        class="w-1/2 py-4 px-1 text-center border-b-2 font-medium text-sm">
                    🔄 Delegated by Me
                </button>
            </nav>
        </div>
    </div>
    <?php endif; ?>

    <!-- Filters & Search Bar -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-2 mb-6">
        <div class="flex flex-wrap items-center gap-2">
            <!-- Search -->
            <div>
                <input type="text"
                       x-model="search"
                       @input="fetchTickets()"
                       placeholder="Search..."
                       class="form-input text-xs w-40">
            </div>

            <!-- Status -->
            <select x-model="filters.status" @change="fetchTickets()" class="form-input text-xs py-1.5 w-auto min-w-[100px]">
                <option value="">Status</option>
                <option value="open">Open</option>
                <option value="assigned">Assigned</option>
                <option value="on_progress">In Progress</option>
                <option value="pending">Pending</option>
                <option value="delegated">Delegated</option>
                <option value="resolved">Resolved</option>
            </select>

            <!-- Priority -->
            <select x-model="filters.priority" @change="fetchTickets()" class="form-input text-xs py-1.5 w-auto min-w-[90px]">
                <option value="">Priority</option>
                <option value="low">Low</option>
                <option value="medium">Medium</option>
                <option value="high">High</option>
                <option value="critical">Critical</option>
            </select>

            <!-- Date Range -->
            <div class="flex items-center gap-1">
                <input type="date" x-model="filters.dateFrom" @change="fetchTickets()" class="form-input text-xs py-1.5 w-auto">
                <span class="text-gray-400 text-xs">-</span>
                <input type="date" x-model="filters.dateTo" @change="fetchTickets()" class="form-input text-xs py-1.5 w-auto">
            </div>

            <!-- Quick Date Buttons -->
            <button @click="setDateRange('today')" class="px-2 py-1.5 text-xs rounded bg-gray-100 hover:bg-gray-200 transition-colors">
                Today
            </button>
            <button @click="setDateRange('last7')" class="px-2 py-1.5 text-xs rounded bg-gray-100 hover:bg-gray-200 transition-colors">
                7 Days
            </button>
            <button @click="setDateRange('thisMonth')" class="px-2 py-1.5 text-xs rounded bg-gray-100 hover:bg-gray-200 transition-colors">
                Month
            </button>

            <!-- Spacer -->
            <div class="flex-1"></div>

            <!-- Right Side Actions -->
            <div class="flex items-center gap-2">
                <!-- Reset -->
                <button @click="resetFilters()" class="text-xs text-gray-500 hover:text-red-600 font-medium px-2 py-1.5 rounded hover:bg-red-50 transition-colors">
                    <svg class="w-3.5 h-3.5 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    Reset
                </button>

                <!-- Export -->
                <button @click="exportCsv()"
                   class="btn-secondary py-1.5 px-3 text-xs whitespace-nowrap inline-flex items-center">
                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                    </svg>
                    Export CSV
                </button>

                <!-- Create Ticket -->
                <?php if(!$myTickets): ?>
                <a href="<?php echo e(url('/tickets/create')); ?>" class="btn-primary py-1.5 px-3 text-xs whitespace-nowrap">
                    <svg class="w-3.5 h-3.5 mr-1 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    New Ticket
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Tickets Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table-base">
                <thead class="table-header bg-gray-50">
                    <tr>
                        <th class="table-header-cell cursor-pointer hover:bg-gray-100" @click="sortBy('id')">
                            <div class="flex items-center gap-1">
                                ID
                                <svg class="w-4 h-4" :class="sort.order === 'asc' ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-show="sort.field === 'id'">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </div>
                        </th>
                        <th class="table-header-cell">Channel</th>
                        <th class="table-header-cell cursor-pointer hover:bg-gray-100" @click="sortBy('created_at')">
                            <div class="flex items-center gap-1">
                                Created
                                <svg class="w-4 h-4" :class="sort.order === 'asc' ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-show="sort.field === 'created_at'">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </div>
                        </th>
                        <th class="table-header-cell">Pemohon</th>
                        <th class="table-header-cell">Lembaga</th>
                        <th class="table-header-cell">Permasalahan</th>
                        <th class="table-header-cell" x-show="!isMyTickets">Assigned</th>
                        <th class="table-header-cell cursor-pointer hover:bg-gray-100" @click="sortBy('status')">
                            <div class="flex items-center gap-1">
                                Status
                                <svg class="w-4 h-4" :class="sort.order === 'asc' ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-show="sort.field === 'status'">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </div>
                        </th>
                        <th class="table-header-cell">Priority</th>
                        <th class="table-header-cell cursor-pointer hover:bg-gray-100" @click="sortBy('updated_at')">
                            <div class="flex items-center gap-1">
                                Updated
                                <svg class="w-4 h-4" :class="sort.order === 'asc' ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-show="sort.field === 'updated_at'">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </div>
                        </th>
                        <th class="table-header-cell text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    <!-- Loading State -->
                    <tr x-show="loading">
                        <td :colspan="isMyTickets ? 10 : 11" class="px-6 py-12 text-center">
                            <svg class="animate-spin mx-auto h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <p class="mt-2 text-gray-500">Loading tickets...</p>
                        </td>
                    </tr>

                    <!-- Empty State -->
                    <tr x-show="!loading && tickets.length === 0" x-cloak>
                        <td :colspan="isMyTickets ? 10 : 11" class="px-6 py-12 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                            <p class="mt-2 text-gray-500" x-text="isMyTickets ? 'No tickets assigned to you' : 'No tickets found'"></p>
                            <a href="<?php echo e(url('/tickets/create')); ?>" class="mt-4 inline-block text-blue-600 hover:text-blue-700 font-medium">
                                Create your first ticket →
                            </a>
                        </td>
                    </tr>

                    <!-- Tickets -->
                    <template x-for="ticket in tickets" :key="ticket.id">
                        <tr class="table-row">
                            <td class="table-cell font-medium">
                                <a :href="`/tickets/${ticket.id}`" class="text-blue-600 hover:text-blue-800" x-text="`#${ticket.id}`"></a>
                            </td>
                            <td class="table-cell">
                                <span class="inline-flex items-center px-2 py-1 rounded-md text-xs font-medium bg-gray-100 text-gray-700" x-text="ticket.channel"></span>
                            </td>
                            <td class="table-cell text-gray-500" x-text="formatDate(ticket.created_at)"></td>
                            <td class="table-cell">
                                <div>
                                    <p class="font-medium text-gray-900" x-text="ticket.pemohon || 'N/A'"></p>
                                </div>
                            </td>
                            <td class="table-cell text-gray-500" x-text="ticket.lembaga || 'N/A'"></td>
                            <td class="table-cell max-w-xs">
                                <p class="truncate text-gray-700" x-text="ticket.permasalahan || ticket.subject || 'No description'"></p>
                            </td>
                            <td class="table-cell" x-show="!isMyTickets">
                                <select
                                    @change="updateAssignment(ticket.id, $event.target.value)"
                                    class="text-sm border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="">Unassigned</option>
                                    <template x-for="user in users" :key="user.id">
                                        <option :value="user.id" :selected="ticket.assigned_to == user.id" x-text="user.name"></option>
                                    </template>
                                </select>
                            </td>
                            <td class="table-cell">
                                <select
                                    @change="handleStatusChange(ticket, $event.target.value)"
                                    :class="getStatusClass(ticket.status)"
                                    class="badge-status text-xs cursor-pointer hover:opacity-75 status-dropdown">
                                    <option value="open" :selected="ticket.status === 'open'">Open</option>
                                    <option value="assigned" :selected="ticket.status === 'assigned'">Assigned</option>
                                    <option value="on_progress" :selected="ticket.status === 'on_progress'">On Progress</option>
                                    <option value="pending" :selected="ticket.status === 'pending'">Pending</option>
                                    <option value="delegated" :selected="ticket.status === 'delegated'">Delegated</option>
                                    <option value="resolved" :selected="ticket.status === 'resolved'">Resolved</option>
                                </select>
                            </td>
                            <td class="table-cell">
                                <select
                                    @change="updatePriority(ticket.id, $event.target.value)"
                                    :class="getPriorityClass(ticket.priority)"
                                    class="badge-priority text-xs cursor-pointer hover:opacity-75 priority-dropdown">
                                    <option value="low" :selected="ticket.priority === 'low'">Low</option>
                                    <option value="medium" :selected="ticket.priority === 'medium'">Medium</option>
                                    <option value="high" :selected="ticket.priority === 'high'">High</option>
                                    <option value="critical" :selected="ticket.priority === 'critical'">Critical</option>
                                </select>
                            </td>
                            <td class="table-cell text-gray-500" x-text="formatDate(ticket.updated_at)"></td>
                            <td class="table-cell text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a :href="`/tickets/${ticket.id}`" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                        View
                                    </a>
                                    <?php if(auth()->check() && (auth()->user()->is_admin || auth()->id() === ($ticket->assigned_to ?? null))): ?>
                                    <a :href="`/tickets/${ticket.id}/edit`" class="text-green-600 hover:text-green-800 text-sm font-medium">
                                        Edit
                                    </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-between" x-show="tickets.length > 0 && !loading">
            <div class="text-sm text-gray-500">
                Showing <span x-text="pagination.from"></span> to <span x-text="pagination.to"></span> of <span x-text="pagination.total"></span> results
            </div>
            <div class="flex items-center gap-2">
                <button @click="changePage(pagination.current_page - 1)" 
                        :disabled="pagination.current_page <= 1"
                        class="btn-secondary py-1.5 px-3 text-sm disabled:opacity-50 disabled:cursor-not-allowed">
                    Previous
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
                    Next
                </button>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
/**
 * Alpine.js component for ticket list page
 */
function ticketList(initialTickets, initialFilters, initialSort, isMyTickets) {
    return {
        isMyTickets: isMyTickets,
        tickets: initialTickets.data || [],
        users: [],
        loading: false,
        showDelegatedTab: 'assigned', // 'assigned' or 'delegated'
        search: initialFilters.search || '',
        filters: {
            status: initialFilters.status || '',
            priority: initialFilters.priority || '',
            channel: initialFilters.channel || '',
            dateFrom: initialFilters.date_from || '',
            dateTo: initialFilters.date_to || ''
        },
        sort: {
            field: initialSort.field || 'created_at',
            order: initialSort.order || 'desc'
        },
        pagination: {
            current_page: initialTickets.current_page || 1,
            last_page: initialTickets.last_page || 1,
            per_page: initialTickets.per_page || 15,
            total: initialTickets.total || 0,
            from: initialTickets.from || 0,
            to: initialTickets.to || 0
        },
        dateRangePreset: '',

        init() {
            if (!this.isMyTickets) {
                this.fetchUsers();
            }
        },

        switchDelegatedTab(tab) {
            this.showDelegatedTab = tab;
            this.pagination.current_page = 1;
            this.fetchTickets();
        },

        setDateRange(preset) {
            this.dateRangePreset = preset;
            const today = new Date();
            let from, to;

            switch(preset) {
                case 'today':
                    from = to = today;
                    break;
                case 'yesterday':
                    from = to = new Date(today.getTime() - 86400000);
                    break;
                case 'last7':
                    from = new Date(today.getTime() - 6 * 86400000);
                    to = today;
                    break;
                case 'last30':
                case 'thisMonth':
                    // 1 month back from today
                    from = new Date(today.getFullYear(), today.getMonth() - 1, today.getDate());
                    to = today;
                    break;
                case 'lastMonth':
                    // Full last month (1st to last day)
                    from = new Date(today.getFullYear(), today.getMonth() - 1, 1);
                    to = new Date(today.getFullYear(), today.getMonth(), 0);
                    break;
            }

            this.filters.dateFrom = from.toISOString().split('T')[0];
            this.filters.dateTo = to.toISOString().split('T')[0];
            this.fetchTickets();
        },

        async fetchUsers() {
            try {
                const response = await fetch('/api/users');
                if (response.ok) {
                    const data = await response.json();
                    this.users = data.data || data.users || [];
                }
            } catch (error) {
                console.error('Error fetching users:', error);
            }
        },

        async updateAssignment(ticketId, assignedTo) {
            const userId = assignedTo === '' ? null : assignedTo;
            try {
                const response = await fetch('/api/tickets/' + ticketId + '/status', {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        status: 'assigned',
                        assigned_to: userId
                    })
                });

                if (response.ok) {
                    const ticket = this.tickets.find(t => t.id === ticketId);
                    if (ticket) {
                        const user = this.users.find(u => u.id == userId);
                        ticket.assigned_to = userId;
                        ticket.assigned_to_name = user ? user.name : null;
                    }
                } else {
                    alert('Failed to update assignment');
                }
            } catch (error) {
                console.error('Error updating assignment:', error);
                alert('Failed to update assignment');
            }
        },

        async updateStatus(ticketId, newStatus) {
            try {
                const ticket = this.tickets.find(t => t.id === ticketId);
                const response = await fetch('/api/tickets/' + ticketId + '/status', {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        status: newStatus,
                        assigned_to: ticket ? ticket.assigned_to : null
                    })
                });

                if (response.ok) {
                    if (ticket) ticket.status = newStatus;
                } else {
                    alert('Failed to update status');
                }
            } catch (error) {
                console.error('Error updating status:', error);
                alert('Failed to update status');
            }
        },

        async handleStatusChange(ticket, newStatus) {
            // If status is delegated, redirect to detail page to complete delegation
            if (newStatus === 'delegated') {
                if (confirm('Delegasi tiket memerlukan pilihan agen dan notes. Redirect ke detail page?')) {
                    window.location.href = `/tickets/${ticket.id}`;
                } else {
                    // Revert to old status
                    this.fetchTickets();
                }
                return;
            }

            // For other statuses, update directly
            await this.updateStatus(ticket.id, newStatus);
        },

        async updatePriority(ticketId, newPriority) {
            try {
                const response = await fetch('/api/tickets/' + ticketId, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        priority: newPriority
                    })
                });

                if (response.ok) {
                    const ticket = this.tickets.find(t => t.id === ticketId);
                    if (ticket) ticket.priority = newPriority;
                } else {
                    alert('Failed to update priority');
                }
            } catch (error) {
                console.error('Error updating priority:', error);
                alert('Failed to update priority');
            }
        },

        async fetchTickets() {
            this.loading = true;
            try {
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

                const response = await fetch('/api/tickets?' + params.toString());
                const data = await response.json();

                this.tickets = data.data || data.tickets || [];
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

        resetFilters() {
            this.search = '';
            this.filters = { status: '', priority: '', channel: '', dateFrom: '', dateTo: '' };
            this.sort = { field: 'created_at', order: 'desc' };
            this.pagination.current_page = 1;
            this.dateRangePreset = '';
            window.location.href = '/tickets';
        },

        sortBy(field) {
            if (this.sort.field === field) {
                this.sort.order = this.sort.order === 'asc' ? 'desc' : 'asc';
            } else {
                this.sort.field = field;
                this.sort.order = 'desc';
            }
            this.pagination.current_page = 1;
            // Reload page with new sort params
            const params = new URLSearchParams(window.location.search);
            params.set('sort', field);
            params.set('order', this.sort.order);
            window.location.href = '/tickets?' + params.toString();
        },

        changePage(page) {
            if (page < 1 || page > this.pagination.last_page) return;
            // Reload page with new page param
            const params = new URLSearchParams(window.location.search);
            params.set('page', page);
            window.location.href = '/tickets?' + params.toString();
        },

        formatDate(dateString) {
            if (!dateString) return '-';
            const date = new Date(dateString);
            return date.toLocaleDateString('id-ID', {
                day: 'numeric', month: 'short', year: 'numeric',
                hour: '2-digit', minute: '2-digit'
            });
        },

        exportCsv() {
            const params = new URLSearchParams();
            params.append('sort', this.sort.field);
            params.append('order', this.sort.order);

            if (this.search) params.append('search', this.search);
            if (this.filters.status) params.append('status', this.filters.status);
            if (this.filters.priority) params.append('priority', this.filters.priority);
            if (this.filters.channel) params.append('channel', this.filters.channel);
            if (this.filters.dateFrom) params.append('date_from', this.filters.dateFrom);
            if (this.filters.dateTo) params.append('date_to', this.filters.dateTo);

            const baseUrl = this.isMyTickets ? '<?php echo e(route("tickets.my.export")); ?>' : '<?php echo e(route("tickets.export")); ?>';
            window.location.href = baseUrl + '?' + params.toString();
        },

        getStatusClass(status) {
            const classes = {
                open: 'badge-status-open',
                assigned: 'badge-status-assigned',
                on_progress: 'badge-status-on_progress',
                pending: 'badge-status-pending',
                resolved: 'badge-status-resolved'
            };
            return classes[status] || 'badge-status-open';
        },

        getPriorityClass(priority) {
            const classes = {
                low: 'badge-priority-low',
                medium: 'badge-priority-medium',
                high: 'badge-priority-high',
                critical: 'badge-priority-critical'
            };
            return classes[priority] || 'badge-priority-low';
        },

        formatStatus(status) {
            if (!status) return 'Open';
            return status.replace('_', ' ').split(' ').map(word =>
                word.charAt(0).toUpperCase() + word.slice(1)
            ).join(' ');
        },

        formatPriority(priority) {
            if (!priority) return 'Low';
            return priority.charAt(0).toUpperCase() + priority.slice(1);
        },

        getInitials(name) {
            if (!name) return '?';
            const parts = name.split(' ');
            if (parts.length === 1) return parts[0].charAt(0).toUpperCase();
            return (parts[0].charAt(0) + parts[parts.length - 1].charAt(0)).toUpperCase();
        }
    };
}
</script>
<?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\AARON ETHES\itsov2\resources\views/tickets/index.blade.php ENDPATH**/ ?>