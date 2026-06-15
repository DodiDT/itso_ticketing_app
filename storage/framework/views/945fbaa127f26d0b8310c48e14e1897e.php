<?php $__env->startSection('title', 'Ticket #' . ($ticket->id ?? 'Detail')); ?>
<?php $__env->startSection('page-title', 'Ticket #' . ($ticket->id ?? 'Detail')); ?>

<?php $__env->startSection('content'); ?>
<div x-data="ticketDetail(<?php echo e(json_encode($ticket ?? null)); ?>, <?php echo e(json_encode($ticket->assignee ?? null)); ?>, <?php echo e(json_encode($notes ?? [])); ?>, <?php echo e(json_encode($timeline ?? [])); ?>, <?php echo e(json_encode($attachments ?? [])); ?>, <?php echo e(auth()->id()); ?>, <?php echo e($notesTotal ?? 0); ?>, <?php echo e(json_encode($notesHasMore ?? false)); ?>, <?php echo e($timelineTotal ?? 0); ?>, <?php echo e(json_encode($timelineHasMore ?? false)); ?>)" x-init="init()">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content - Notes & Details -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Ticket Info Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <h2 class="text-xl font-semibold text-gray-900" x-text="ticket.permasalahan || ticket.subject"></h2>
                        <p class="text-sm text-gray-500 mt-1">
                            <span>Pemohon: <span x-text="ticket.pemohon"></span> dari <span x-text="ticket.lembaga"></span></span>
                            <span x-show="ticket.creator_name" class="ml-4 text-gray-400">| Dibuat oleh: <span x-text="ticket.creator_name"></span></span>
                        </p>
                    </div>
                    <div class="flex items-center gap-2">
                        <span :class="getStatusClass(ticket.status)" class="badge-status" x-text="formatStatus(ticket.status)"></span>
                        <span :class="getPriorityClass(ticket.priority)" class="badge-priority" x-text="formatPriority(ticket.priority)"></span>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="flex items-center gap-3 pt-4 border-t">
                    <?php if(auth()->check() && (auth()->user()->is_admin || auth()->id() === ($ticket->assigned_to ?? null))): ?>
                    <button @click="showStatusModal = true" class="btn-secondary text-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                        Update Status
                    </button>
                    <a href="<?php echo e(url('/tickets/' . $ticket->id . '/edit')); ?>" class="btn-primary text-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        Edit Ticket
                    </a>
                    <?php endif; ?>
                    <button @click="showAddNote = !showAddNote" class="btn-secondary text-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                        </svg>
                        Add Note
                    </button>
                </div>
            </div>

            <!-- Notes/Comments Section (Chat-like) -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900">💬 Discussion</h3>
                    <span class="text-xs text-gray-500" x-show="notesTotal > 0" x-text="notes.length + ' of ' + notesTotal + ' notes'"></span>
                </div>

                <!-- Add Note Form -->
                <div x-show="showAddNote" x-transition class="p-6 border-b border-gray-100 bg-gray-50" x-cloak>
                    <form @submit.prevent="addNote">
                        <?php echo csrf_field(); ?>
                        <textarea x-model="newNote"
                                  rows="3"
                                  placeholder="Add your note here..."
                                  class="form-input mb-3"
                                  required></textarea>
                        <div class="flex items-center justify-end gap-2">
                            <button type="button" @click="showAddNote = false" class="btn-secondary text-sm">Cancel</button>
                            <button type="submit" class="btn-primary text-sm">Post Note</button>
                        </div>
                    </form>
                </div>

                <!-- Notes List -->
                <div class="p-6 space-y-4 max-h-96 overflow-y-auto">
                    <template x-for="note in notes" :key="note.id">
                        <div class="flex gap-3" :class="note.user_id === authUserId ? 'flex-row-reverse' : ''">
                            <!-- Avatar -->
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 rounded-full flex items-center justify-center text-white font-medium"
                                     :class="note.user_id === authUserId ? 'bg-blue-500' : 'bg-gray-500'"
                                     x-text="getInitials(note.user?.name || 'U')">
                                </div>
                            </div>

                            <!-- Note Content -->
                            <div class="flex-1" :class="note.user_id === authUserId ? 'text-right' : ''">
                                <div class="flex items-center gap-2 mb-1" :class="note.user_id === authUserId ? 'flex-row-reverse' : ''">
                                    <span class="text-sm font-medium text-gray-900" x-text="note.user ? note.user.name : 'Unknown'"></span>
                                    <span class="text-xs text-gray-500" x-text="formatDate(note.created_at)"></span>
                                </div>
                                <div class="inline-block px-4 py-3 rounded-2xl"
                                     :class="note.user_id === authUserId ? 'bg-blue-600 text-white rounded-tr-none' : 'bg-gray-100 text-gray-900 rounded-tl-none'">
                                    <p class="text-sm" x-text="note.note"></p>
                                </div>
                            </div>
                        </div>
                    </template>

                    <!-- Empty State -->
                    <div x-show="notes.length === 0" class="text-center py-8" x-cloak>
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                        </svg>
                        <p class="mt-2 text-gray-500">No notes yet</p>
                    </div>
                    
                    <!-- Load More Button -->
                    <div x-show="notesHasMore" class="pt-4 border-t border-gray-200" x-cloak>
                        <button @click="loadMoreNotes()" 
                                :disabled="notesLoading"
                                class="w-full py-2 px-4 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm font-medium transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                            <span x-show="!notesLoading">💬 Load More Notes (10 more)</span>
                            <span x-show="notesLoading">⏳ Loading...</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Timeline/Activity Log -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900">📋 Activity Timeline</h3>
                    <span class="text-xs text-gray-500" x-show="timelineTotal > 0" x-text="timeline.length + ' of ' + timelineTotal + ' activities'"></span>
                </div>
                <div class="p-6">
                    <div class="flow-root">
                        <ul class="-mb-8">
                            <template x-for="(activity, index) in timeline" :key="activity.id">
                                <li>
                                    <div class="relative pb-8">
                                        <span x-show="index !== timeline.length - 1" class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200" aria-hidden="true"></span>
                                        <div class="relative flex space-x-3">
                                            <div>
                                                <span class="w-8 h-8 rounded-full flex items-center justify-center ring-8 ring-white"
                                                      :class="getActivityIconClass(activity.type)">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-show="activity.type === 'status_change'">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                                    </svg>
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-show="activity.type === 'note'">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                                    </svg>
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-show="activity.type === 'created'">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                                    </svg>
                                                </span>
                                            </div>
                                            <div class="flex min-w-0 flex-1 justify-between space-x-4">
                                                <div>
                                                    <p class="text-sm text-gray-900">
                                                        <span class="font-medium" x-text="activity.user?.name || 'System'"></span>
                                                        <span x-text="' - ' + activity.description"></span>
                                                    </p>
                                                    <p class="text-xs text-gray-500" x-text="formatDate(activity.created_at)"></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            </template>
                            <li x-show="timeline.length === 0" x-cloak>
                                <p class="text-gray-500 text-center py-4">No activity yet</p>
                            </li>
                        </ul>
                        
                        <!-- Load More Button -->
                        <div x-show="timelineHasMore" class="pt-6 border-t border-gray-200 mt-4" x-cloak>
                            <button @click="loadMoreTimeline()" 
                                    :disabled="timelineLoading"
                                    class="w-full py-2 px-4 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm font-medium transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                                <span x-show="!timelineLoading">📋 Load More (15 more)</span>
                                <span x-show="timelineLoading">⏳ Loading...</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar - Ticket Details -->
        <div class="space-y-6">
            <!-- Ticket Details Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Ticket Details</h3>
                <dl class="space-y-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Channel</dt>
                        <dd class="mt-1 text-sm text-gray-900" x-text="ticket.channel || 'N/A'"></dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Product</dt>
                        <dd class="mt-1 text-sm text-gray-900" x-text="ticket.product || 'N/A'"></dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Category</dt>
                        <dd class="mt-1 text-sm text-gray-900" x-text="ticket.category || 'N/A'"></dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Biller</dt>
                        <dd class="mt-1 text-sm text-gray-900" x-text="ticket.biller || 'N/A'"></dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Transaction Type</dt>
                        <dd class="mt-1 text-sm text-gray-900" x-text="ticket.transaction_type || 'N/A'"></dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Requester</dt>
                        <dd class="mt-1 text-sm text-gray-900" x-text="ticket.pemohon || 'N/A'"></dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Organization</dt>
                        <dd class="mt-1 text-sm text-gray-900" x-text="ticket.lembaga || 'N/A'"></dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Assignee</dt>
                        <dd class="mt-1">
                            <div class="flex items-center" x-show="ticket.assigned_to">
                                <div class="w-6 h-6 bg-blue-500 rounded-full flex items-center justify-center text-white text-xs font-medium" x-text="getInitials(ticket.assigned_to_name)"></div>
                                <span class="ml-2 text-sm text-gray-900" x-text="ticket.assigned_to_name"></span>
                            </div>
                            <span class="text-sm text-gray-500" x-show="!ticket.assigned_to">Unassigned</span>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Created</dt>
                        <dd class="mt-1 text-sm text-gray-900" x-text="formatDate(ticket.created_at)"></dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Last Updated</dt>
                        <dd class="mt-1 text-sm text-gray-900" x-text="formatDate(ticket.updated_at)"></dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 mb-1">
                            📝 Solution / Resolution Notes
                        </dt>
                        <dd class="mt-1">
                            <textarea
                                x-model="ticket.solution"
                                class="form-input text-sm"
                                rows="4"
                                placeholder="Dokumentasikan bagaimana solusi menyelesaikan tiket ini..."></textarea>
                            <div class="flex items-center justify-between mt-2">
                                <p class="text-xs text-gray-500">
                                    💡 Solution untuk dokumentasi cara penyelesaian tiket.
                                </p>
                                <button
                                    @click="updateSolution()"
                                    :disabled="solutionSaving"
                                    class="btn-primary py-1 px-3 text-xs"
                                    :class="solutionSaving ? 'opacity-50 cursor-not-allowed' : ''">
                                    <span x-show="!solutionSaving">💾 Simpan Solution</span>
                                    <span x-show="solutionSaving">⏳ Menyimpan...</span>
                                </button>
                            </div>
                        </dd>
                    </div>
                </dl>
            </div>

            <!-- Attachments -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">📎 Attachments</h3>
                    <span class="text-xs text-gray-500" x-show="attachments.length > 0" x-text="attachments.length + ' file(s)'"></span>
                </div>
                <div class="space-y-4">
                    <template x-for="attachment in attachments" :key="attachment.id">
                        <div class="border border-gray-200 rounded-lg overflow-hidden hover:border-gray-300 transition-colors">
                            <!-- Image Preview -->
                            <div x-show="isImage(attachment)" class="bg-gray-100 p-2">
                                <img :src="attachment.url" :alt="attachment.original_name" class="w-full h-auto rounded cursor-pointer hover:opacity-90" @click="openImagePreview(attachment.url)">
                            </div>
                            
                            <!-- PDF Preview -->
                            <div x-show="isPDF(attachment)" class="bg-gray-100 p-2">
                                <div class="border border-gray-300 rounded bg-white">
                                    <iframe :src="attachment.url + '#toolbar=0&navpanes=0'" class="w-full h-64 rounded" frameborder="0"></iframe>
                                </div>
                                <p class="text-xs text-gray-500 mt-1 text-center">📄 PDF Preview</p>
                            </div>
                            
                            <!-- File Info -->
                            <div class="p-3">
                                <div class="flex items-center gap-3 mb-2">
                                    <div class="flex-shrink-0">
                                        <svg x-show="!isImage(attachment) && !isPDF(attachment)" class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                        <svg x-show="isImage(attachment)" class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                        <svg x-show="isPDF(attachment)" class="w-8 h-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-gray-900 truncate" x-text="attachment.original_name"></p>
                                        <p class="text-xs text-gray-500" x-text="formatFileSize(attachment.size) + ' • ' + getFileExtension(attachment)"></p>
                                    </div>
                                </div>
                                
                                <!-- URL Display for Documents (Excel, Word, etc) -->
                                <div x-show="!isImage(attachment) && !isPDF(attachment)" class="mt-3 mb-3">
                                    <div class="bg-gray-50 border border-gray-200 rounded p-2">
                                        <p class="text-xs text-gray-600 mb-1 font-medium">🔗 File URL:</p>
                                        <p class="text-xs text-blue-600 break-all select-all" x-text="attachment.url"></p>
                                    </div>
                                </div>
                                
                                <!-- Action Buttons -->
                                <div class="flex items-center gap-2 flex-wrap">
                                    <button x-show="!isImage(attachment) && !isPDF(attachment)" 
                                            @click="copyToClipboard(attachment.url)"
                                            class="text-purple-600 hover:text-purple-800 text-xs font-medium px-2 py-1 rounded hover:bg-purple-50 transition-colors">
                                        📋 Copy Link
                                    </button>
                                    <a :href="attachment.url" target="_blank" class="text-blue-600 hover:text-blue-800 text-xs font-medium px-2 py-1 rounded hover:bg-blue-50 transition-colors">
                                        🔗 Open
                                    </a>
                                    <a :href="attachment.url" download class="text-green-600 hover:text-green-800 text-xs font-medium px-2 py-1 rounded hover:bg-green-50 transition-colors">
                                        ⬇️ Download
                                    </a>
                                </div>
                            </div>
                        </div>
                    </template>
                    <div x-show="attachments.length === 0" x-cloak>
                        <div class="text-center py-8 bg-gray-50 rounded-lg">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <p class="mt-2 text-sm text-gray-500">No attachments</p>
                            <p class="text-xs text-gray-400">Files can be added when creating a ticket</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Status Update Modal -->
    <div x-show="showStatusModal" 
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto"
         style="display: none;">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div x-show="showStatusModal"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75"
                 @click="showStatusModal = false">
            </div>

            <div x-show="showStatusModal"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="inline-block w-full max-w-md p-6 my-8 overflow-hidden text-left align-middle transition-all transform bg-white shadow-xl rounded-2xl">
                
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Update Status</h3>
                <form @submit.prevent="updateStatus">
                    <?php echo csrf_field(); ?>
                    <div class="space-y-3">
                        <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-gray-50"
                               :class="newStatus === 'open' ? 'border-gray-500 bg-gray-50' : 'border-gray-200'">
                            <input type="radio" x-model="newStatus" value="open" class="text-blue-600 focus:ring-blue-500">
                            <span class="ml-3 flex items-center">
                                <span class="w-3 h-3 bg-gray-500 rounded-full mr-2"></span>
                                Open
                            </span>
                        </label>
                        <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-gray-50"
                               :class="newStatus === 'assigned' ? 'border-gray-500 bg-gray-50' : 'border-gray-200'">
                            <input type="radio" x-model="newStatus" value="assigned" class="text-blue-600 focus:ring-blue-500">
                            <span class="ml-3 flex items-center">
                                <span class="w-3 h-3 bg-blue-500 rounded-full mr-2"></span>
                                Assigned
                            </span>
                        </label>
                        <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-gray-50"
                               :class="newStatus === 'on_progress' ? 'border-gray-500 bg-gray-50' : 'border-gray-200'">
                            <input type="radio" x-model="newStatus" value="on_progress" class="text-blue-600 focus:ring-blue-500">
                            <span class="ml-3 flex items-center">
                                <span class="w-3 h-3 bg-yellow-500 rounded-full mr-2"></span>
                                In Progress
                            </span>
                        </label>
                        <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-gray-50"
                               :class="newStatus === 'pending' ? 'border-gray-500 bg-gray-50' : 'border-gray-200'">
                            <input type="radio" x-model="newStatus" value="pending" class="text-blue-600 focus:ring-blue-500">
                            <span class="ml-3 flex items-center">
                                <span class="w-3 h-3 bg-orange-500 rounded-full mr-2"></span>
                                Pending
                            </span>
                        </label>
                        <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-gray-50"
                               :class="newStatus === 'delegated' ? 'border-red-500 bg-red-50' : 'border-gray-200'">
                            <input type="radio" x-model="newStatus" value="delegated" class="text-red-600 focus:ring-red-500">
                            <span class="ml-3 flex items-center">
                                <span class="w-3 h-3 bg-red-500 rounded-full mr-2"></span>
                                Delegated
                            </span>
                        </label>
                        <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-gray-50"
                               :class="newStatus === 'resolved' ? 'border-gray-500 bg-gray-50' : 'border-gray-200'">
                            <input type="radio" x-model="newStatus" value="resolved" class="text-blue-600 focus:ring-blue-500">
                            <span class="ml-3 flex items-center">
                                <span class="w-3 h-3 bg-green-500 rounded-full mr-2"></span>
                                Resolved
                            </span>
                        </label>
                    </div>

                    <!-- Assign To -->
                    <div class="mt-4">
                        <label class="form-label">Assign To</label>
                        <select x-model="newAssignee" class="form-input">
                            <option value="">Unassigned</option>
                            <?php $__currentLoopData = $users ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($user->id); ?>"><?php echo e($user->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div class="mt-6 flex justify-end gap-3">
                        <button type="button" @click="showStatusModal = false" class="btn-secondary">Cancel</button>
                        <button type="submit" class="btn-primary">Update Status</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delegation Modal -->
    <div x-show="showDelegationModal"
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto"
         style="display: none;">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div x-show="showDelegationModal"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75"
                 @click="showDelegationModal = false">
            </div>

            <div x-show="showDelegationModal"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="inline-block w-full max-w-md p-6 my-8 overflow-hidden text-left align-middle transition-all transform bg-white shadow-xl rounded-2xl">

                <h3 class="text-lg font-semibold text-gray-900 mb-4">🔄 Delegasi Tiket</h3>
                <p class="text-sm text-gray-600 mb-4">
                    Ticket: <span class="font-semibold" x-text="ticket.ticket_number"></span>
                </p>

                <form @submit.prevent="delegateTicket">
                    <?php echo csrf_field(); ?>
                    <!-- Delegasi Ke -->
                    <div class="mb-4">
                        <label class="form-label">Delegasi ke <span class="text-red-500">*</span></label>
                        <select x-model="delegation.toUserId" class="form-input" required>
                            <option value="">Pilih Agen</option>
                            <?php $__currentLoopData = $users ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if($user->id !== auth()->id()): ?>
                                <option value="<?php echo e($user->id); ?>"><?php echo e($user->name); ?></option>
                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <!-- Reason -->
                    <div class="mb-4">
                        <label class="form-label">
                            Notes/Reason <span class="text-red-500">*</span>
                        </label>
                        <textarea
                            x-model="delegation.reason"
                            class="form-input"
                            rows="4"
                            placeholder="Jelaskan alasan delegasi dan informasi penting untuk agen pengganti..."
                            required
                            minlength="10"></textarea>
                        <p class="mt-1 text-xs text-gray-500">
                            ⚠️ Notes ini akan terlihat oleh agen pengganti dan tercatat di timeline
                        </p>
                    </div>

                    <div class="mt-6 flex justify-end gap-3">
                        <button type="button" @click="showDelegationModal = false" class="btn-secondary">Batal</button>
                        <button type="submit" class="btn-primary bg-red-600 hover:bg-red-700 focus:ring-red-500">
                            Delegasi Tiket
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
function ticketDetail(initialTicket, initialAssignee, initialNotes, initialTimeline, initialAttachments, authUserId, notesTotal, notesHasMore, timelineTotal, timelineHasMore) {
    return {
        ticket: { ...initialTicket, assigned_to_name: initialAssignee ? initialAssignee.name : null },
        notes: initialNotes,
        timeline: initialTimeline,
        attachments: initialAttachments || [],
        showAddNote: false,
        showStatusModal: false,
        showDelegationModal: false,
        newNote: '',
        newStatus: initialTicket.status,
        newAssignee: initialTicket.assigned_to,
        submitting: false,
        solutionSaving: false,
        authUserId: authUserId,
        delegation: {
            toUserId: '',
            reason: ''
        },
        // Pagination state
        notesPage: 1,
        notesTotal: notesTotal || 0,
        notesHasMore: notesHasMore || false,
        notesLoading: false,
        timelinePage: 1,
        timelineTotal: timelineTotal || 0,
        timelineHasMore: timelineHasMore || false,
        timelineLoading: false,

        init() {},

        async addNote() {
            if (!this.newNote.trim()) return;

            this.submitting = true;
            try {
                const formData = new FormData();
                formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);
                formData.append('note', this.newNote);

                const response = await fetch(`/tickets/${this.ticket.id}/notes`, {
                    method: 'POST',
                    body: formData
                });

                if (response.ok) {
                    location.reload();
                } else {
                    const error = await response.json();
                    alert(error.message || 'Failed to add note');
                }
            } catch (error) {
                console.error('Error adding note:', error);
                alert('Failed to add note');
            } finally {
                this.submitting = false;
            }
        },

        async updateStatus() {
            // If status is delegated, show delegation modal instead
            if (this.newStatus === 'delegated') {
                this.showStatusModal = false;
                this.showDelegationModal = true;
                return;
            }

            try {
                const response = await fetch('/api/tickets/' + this.ticket.id + '/status', {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        status: this.newStatus,
                        assigned_to: this.newAssignee || null
                    })
                });

                if (response.ok) {
                    const data = await response.json();
                    this.ticket.status = data.status;
                    this.ticket.assigned_to = data.assigned_to;
                    this.ticket.assigned_to_name = data.assigned_to_name;
                    this.showStatusModal = false;
                    location.reload();
                } else {
                    const error = await response.json();
                    alert(error.message || 'Failed to update status');
                }
            } catch (error) {
                console.error('Error updating status:', error);
                alert('Failed to update status');
            }
        },

        async delegateTicket() {
            if (!this.delegation.toUserId || !this.delegation.reason.trim()) {
                alert('Mohon lengkapi semua field yang wajib diisi');
                return;
            }

            if (this.delegation.reason.length < 10) {
                alert('Reason minimal 10 karakter');
                return;
            }

            if (!confirm('Yakin ingin mendelegasikan tiket ini?')) {
                return;
            }

            this.submitting = true;
            try {
                const response = await fetch('/api/tickets/' + this.ticket.id + '/delegate', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        to_user_id: this.delegation.toUserId,
                        reason: this.delegation.reason
                    })
                });

                const data = await response.json();

                if (response.ok) {
                    alert('✅ Tiket berhasil didelegasikan');
                    location.reload();
                } else {
                    alert(data.message || 'Gagal mendelegasikan tiket');
                }
            } catch (error) {
                console.error('Error delegating ticket:', error);
                alert('Gagal mendelegasikan tiket');
            } finally {
                this.submitting = false;
            }
        },

        async loadMoreNotes() {
            if (this.notesLoading || !this.notesHasMore) return;
            
            this.notesLoading = true;
            this.notesPage++;
            
            try {
                const response = await fetch(`/api/tickets/${this.ticket.id}/notes?page=${this.notesPage}&per_page=10`);
                const data = await response.json();
                
                if (data.notes && data.notes.length > 0) {
                    this.notes = [...this.notes, ...data.notes];
                    this.notesHasMore = data.has_more;
                    this.notesTotal = data.total;
                } else {
                    this.notesHasMore = false;
                }
            } catch (error) {
                console.error('Error loading more notes:', error);
                alert('Gagal memuat notes');
                this.notesPage--;
            } finally {
                this.notesLoading = false;
            }
        },

        async loadMoreTimeline() {
            if (this.timelineLoading || !this.timelineHasMore) return;
            
            this.timelineLoading = true;
            this.timelinePage++;
            
            try {
                const response = await fetch(`/api/tickets/${this.ticket.id}/timeline?page=${this.timelinePage}&per_page=15`);
                const data = await response.json();
                
                if (data.activities && data.activities.length > 0) {
                    this.timeline = [...this.timeline, ...data.activities];
                    this.timelineHasMore = data.has_more;
                    this.timelineTotal = data.total;
                } else {
                    this.timelineHasMore = false;
                }
            } catch (error) {
                console.error('Error loading more timeline:', error);
                alert('Gagal memuat activities');
                this.timelinePage--;
            } finally {
                this.timelineLoading = false;
            }
        },

        async updateSolution() {
            if (!this.ticket.solution || this.ticket.solution.trim() === '') {
                alert('Solution tidak boleh kosong');
                return;
            }

            this.solutionSaving = true;
            try {
                const response = await fetch('/api/tickets/' + this.ticket.id, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        solution: this.ticket.solution
                    })
                });

                if (response.ok) {
                    alert('✅ Solution berhasil disimpan');
                } else {
                    const error = await response.json();
                    alert(error.message || 'Gagal menyimpan solution');
                }
            } catch (error) {
                console.error('Error updating solution:', error);
                alert('Gagal menyimpan solution');
            } finally {
                this.solutionSaving = false;
            }
        },

        formatDate(dateString) {
            if (!dateString) return '-';
            const date = new Date(dateString);
            return date.toLocaleDateString('id-ID', {
                day: 'numeric', month: 'short', year: 'numeric',
                hour: '2-digit', minute: '2-digit'
            });
        },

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
        },

        formatFileSize(bytes) {
            if (!bytes) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
        },

        isImage(attachment) {
            if (!attachment) return false;
            const mimeType = attachment.mime_type || '';
            const url = attachment.url || '';
            return mimeType.startsWith('image/') || 
                   url.match(/\.(jpg|jpeg|png|gif|webp|svg|bmp)$/i);
        },

        isPDF(attachment) {
            if (!attachment) return false;
            const mimeType = attachment.mime_type || '';
            const url = attachment.url || '';
            return mimeType === 'application/pdf' || 
                   url.match(/\.pdf$/i);
        },

        copyToClipboard(text) {
            if (!text) return;
            navigator.clipboard.writeText(text).then(() => {
                alert('✅ URL berhasil di-copy ke clipboard!');
            }).catch(err => {
                console.error('Failed to copy:', err);
                // Fallback for older browsers
                const textarea = document.createElement('textarea');
                textarea.value = text;
                document.body.appendChild(textarea);
                textarea.select();
                document.execCommand('copy');
                document.body.removeChild(textarea);
                alert('✅ URL berhasil di-copy ke clipboard!');
            });
        },

        getFileExtension(attachment) {
            if (!attachment) return '';
            if (attachment.original_name) {
                const parts = attachment.original_name.split('.');
                return parts.length > 1 ? '.' + parts.pop().toUpperCase() : '';
            }
            return '';
        },

        openImagePreview(url) {
            if (!url) return;
            window.open(url, '_blank');
        },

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
</script>
<?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\AARON ETHES\itsov2\resources\views/tickets/detail.blade.php ENDPATH**/ ?>