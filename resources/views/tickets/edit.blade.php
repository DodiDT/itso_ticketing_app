@extends('layouts.app')

@section('title', 'Edit Ticket #' . $ticket->id)
@section('page-title', 'Edit Ticket #' . $ticket->id)

@section('content')
<div class="max-w-4xl mx-auto">
    <form method="POST" action="{{ route('tickets.update', $ticket) }}" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Channel -->
            <div>
                <label class="form-label">Channel</label>
                <select name="channel" class="form-input" required>
                    <option value="telegram" {{ $ticket->channel == 'telegram' ? 'selected' : '' }}>Telegram</option>
                    <option value="whatsapp" {{ $ticket->channel == 'whatsapp' ? 'selected' : '' }}>WhatsApp</option>
                    <option value="email" {{ $ticket->channel == 'email' ? 'selected' : '' }}>Email</option>
                    <option value="phone" {{ $ticket->channel == 'phone' ? 'selected' : '' }}>Phone</option>
                    <option value="web" {{ $ticket->channel == 'web' ? 'selected' : '' }}>Web</option>
                </select>
            </div>

            <!-- Priority -->
            <div>
                <label class="form-label">Priority</label>
                <select name="priority" class="form-input" required>
                    <option value="low" {{ $ticket->priority == 'low' ? 'selected' : '' }}>Low</option>
                    <option value="medium" {{ $ticket->priority == 'medium' ? 'selected' : '' }}>Medium</option>
                    <option value="high" {{ $ticket->priority == 'high' ? 'selected' : '' }}>High</option>
                    <option value="critical" {{ $ticket->priority == 'critical' ? 'selected' : '' }}>Critical</option>
                </select>
            </div>

            <!-- Status -->
            <div>
                <label class="form-label">Status</label>
                <select name="status" class="form-input" required>
                    <option value="open" {{ $ticket->status == 'open' ? 'selected' : '' }}>Open</option>
                    <option value="assigned" {{ $ticket->status == 'assigned' ? 'selected' : '' }}>Assigned</option>
                    <option value="on_progress" {{ $ticket->status == 'on_progress' ? 'selected' : '' }}>On Progress</option>
                    <option value="pending" {{ $ticket->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="resolved" {{ $ticket->status == 'resolved' ? 'selected' : '' }}>Resolved</option>
                </select>
            </div>

            <!-- Assigned To -->
            <div>
                <label class="form-label">Assign To</label>
                <select name="assigned_to" class="form-input">
                    <option value="">Unassigned</option>
                    @foreach($users ?? [] as $user)
                    <option value="{{ $user->id }}" {{ $ticket->assigned_to == $user->id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <!-- Pemohon -->
            <div>
                <label class="form-label">Pemohon</label>
                <input type="text" name="pemohon" value="{{ $ticket->pemohon }}" class="form-input" required>
            </div>

            <!-- Lembaga -->
            <div>
                <label class="form-label">Lembaga</label>
                <input type="text" name="lembaga" value="{{ $ticket->lembaga }}" class="form-input" required>
            </div>
        </div>

        <!-- Permasalahan -->
        <div class="mt-6">
            <label class="form-label">Permasalahan</label>
            <textarea name="permasalahan" rows="6" class="form-input" required>{{ $ticket->permasalahan }}</textarea>
        </div>

        <!-- Product, Category, Biller, Transaction Type -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
            <!-- Product -->
            <div>
                <label class="form-label">Product</label>
                <select name="product" class="form-input">
                    <option value="">Select Product</option>
                    @foreach($products ?? [] as $product)
                    <option value="{{ $product->name }}" {{ $ticket->product == $product->name ? 'selected' : '' }}>
                        {{ $product->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <!-- Category -->
            <div>
                <label class="form-label">Category</label>
                <select name="category" class="form-input">
                    <option value="">Select Category</option>
                    @foreach($categories ?? [] as $category)
                    <option value="{{ $category->name }}" {{ $ticket->category == $category->name ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <!-- Biller -->
            <div>
                <label class="form-label">Biller</label>
                <select name="biller" class="form-input">
                    <option value="">Select Biller</option>
                    @foreach($billers ?? [] as $biller)
                    <option value="{{ $biller->name }}" {{ $ticket->biller == $biller->name ? 'selected' : '' }}>
                        {{ $biller->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <!-- Transaction Type -->
            <div>
                <label class="form-label">Transaction Type</label>
                <select name="transaction_type" class="form-input">
                    <option value="">Select Transaction Type</option>
                    @foreach($transactionTypes ?? [] as $type)
                    <option value="{{ $type->name }}" {{ $ticket->transaction_type == $type->name ? 'selected' : '' }}>
                        {{ $type->name }}
                    </option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex items-center justify-end gap-3 mt-8 pt-6 border-t">
            <a href="{{ route('tickets.show', $ticket) }}" class="btn-secondary">Cancel</a>
            <button type="submit" class="btn-primary">Update Ticket</button>
        </div>
    </form>
</div>
@endsection
