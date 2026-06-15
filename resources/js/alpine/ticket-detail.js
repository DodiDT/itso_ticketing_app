/**
 * Alpine.js component for ticket detail page
 * Handles notes, status updates, and timeline
 */

export function ticketDetail(ticketData, notesData, timelineData) {
    return {
        // Ticket data
        ticket: ticketData || {},
        
        // Notes
        notes: notesData || [],
        newNote: '',
        noteIsInternal: false,
        showAddNote: false,

        // Timeline
        timeline: timelineData || [],

        // Status update
        showStatusModal: false,
        newStatus: '',
        newAssignee: '',

        // Attachments
        attachments: [],

        // Users for assignment
        users: [],

        /**
         * Initialize component
         */
        init() {
            if (this.ticket.id) {
                this.newStatus = this.ticket.status;
                this.newAssignee = this.ticket.assigned_to || '';
                this.fetchAttachments();
                this.fetchUsers();
            }
        },

        /**
         * Fetch attachments for this ticket
         */
        async fetchAttachments() {
            try {
                const response = await fetch(`/api/tickets/${this.ticket.id}/attachments`);
                const data = await response.json();
                this.attachments = data;
            } catch (error) {
                console.error('Error fetching attachments:', error);
            }
        },

        /**
         * Fetch users for assignment dropdown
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
         * Add a new note
         */
        async addNote() {
            if (!this.newNote.trim()) return;

            try {
                const response = await fetch(`/api/tickets/${this.ticket.id}/notes`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        note: this.newNote,
                        is_internal: this.noteIsInternal
                    })
                });

                if (response.ok) {
                    const newNote = await response.json();
                    this.notes.push(newNote);
                    this.newNote = '';
                    this.noteIsInternal = false;
                    this.showAddNote = false;
                    
                    // Refresh timeline
                    this.fetchTimeline();
                } else {
                    alert('Failed to add note');
                }
            } catch (error) {
                console.error('Error adding note:', error);
                alert('An error occurred while adding the note');
            }
        },

        /**
         * Update ticket status
         */
        async updateStatus() {
            try {
                const response = await fetch(`/api/tickets/${this.ticket.id}/status`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        status: this.newStatus,
                        assigned_to: this.newAssignee
                    })
                });

                if (response.ok) {
                    const result = await response.json();
                    this.ticket.status = result.status;
                    this.ticket.assigned_to = result.assigned_to;
                    this.ticket.assigned_to_name = result.assigned_to_name;
                    this.showStatusModal = false;
                    
                    // Refresh timeline
                    this.fetchTimeline();
                    
                    // Show success message
                    alert('Status updated successfully');
                } else {
                    alert('Failed to update status');
                }
            } catch (error) {
                console.error('Error updating status:', error);
                alert('An error occurred while updating the status');
            }
        },

        /**
         * Fetch timeline/activity log
         */
        async fetchTimeline() {
            try {
                const response = await fetch(`/api/tickets/${this.ticket.id}/timeline`);
                const data = await response.json();
                this.timeline = data;
            } catch (error) {
                console.error('Error fetching timeline:', error);
            }
        },

        /**
         * Format date for display
         */
        formatDate(dateString) {
            if (!dateString) return '-';
            const date = new Date(dateString);
            const now = new Date();
            const diffMs = now - date;
            const diffMins = Math.floor(diffMs / 60000);
            const diffHours = Math.floor(diffMs / 3600000);
            const diffDays = Math.floor(diffMs / 86400000);

            if (diffMins < 1) return 'Just now';
            if (diffMins < 60) return `${diffMins}m ago`;
            if (diffHours < 24) return `${diffHours}h ago`;
            if (diffDays < 7) return `${diffDays}d ago`;
            
            return date.toLocaleDateString('id-ID', {
                day: 'numeric',
                month: 'short',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        },

        /**
         * Format file size
         */
        formatFileSize(bytes) {
            if (!bytes) return 'Unknown size';
            const units = ['B', 'KB', 'MB', 'GB'];
            let i = 0;
            while (bytes >= 1024 && i < units.length - 1) {
                bytes /= 1024;
                i++;
            }
            return `${bytes.toFixed(1)} ${units[i]}`;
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
        },

        /**
         * Get activity icon class based on type
         */
        getActivityIconClass(type) {
            const classes = {
                status_change: 'bg-yellow-500 text-white',
                note: 'bg-blue-500 text-white',
                created: 'bg-green-500 text-white',
                assigned: 'bg-purple-500 text-white',
                delegation: 'bg-red-500 text-white',
                default: 'bg-gray-500 text-white'
            };
            return classes[type] || classes.default;
        }
    };
}

// Register with Alpine
if (typeof window.Alpine !== 'undefined') {
    window.Alpine.data('ticketDetail', ticketDetail);
}
