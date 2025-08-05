@extends('layouts.app')

@section('title', 'Create Vouchers')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center space-x-4">
            <a href="{{ route('admin.vouchers.index') }}" 
               class="text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Create Vouchers</h1>
                <p class="mt-2 text-gray-600 dark:text-gray-400">Generate a batch of WiFi vouchers</p>
            </div>
        </div>
    </div>

    <!-- Form -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
        <form method="POST" action="{{ route('admin.vouchers.store') }}" class="space-y-6">
            @csrf

            <!-- Batch Information -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="batch_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Batch Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="batch_name" id="batch_name" value="{{ old('batch_name') }}" required
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:text-white @error('batch_name') border-red-500 @enderror"
                           placeholder="e.g., Guest WiFi - January 2024">
                    @error('batch_name')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="quantity" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Number of Vouchers <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="quantity" id="quantity" value="{{ old('quantity', 10) }}" min="1" max="1000" required
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:text-white @error('quantity') border-red-500 @enderror">
                    @error('quantity')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Maximum 1000 vouchers per batch</p>
                </div>
            </div>

            <!-- Voucher Configuration -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="value" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Voucher Value (USD) <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="text-gray-500 dark:text-gray-400">$</span>
                        </div>
                        <input type="number" name="value" id="value" value="{{ old('value', '5.00') }}" step="0.01" min="0.01" required
                               class="w-full pl-8 pr-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:text-white @error('value') border-red-500 @enderror">
                    </div>
                    @error('value')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="validity_hours" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Validity Period (Hours) <span class="text-red-500">*</span>
                    </label>
                    <select name="validity_hours" id="validity_hours" required
                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:text-white @error('validity_hours') border-red-500 @enderror">
                        <option value="1" {{ old('validity_hours') == 1 ? 'selected' : '' }}>1 Hour</option>
                        <option value="2" {{ old('validity_hours') == 2 ? 'selected' : '' }}>2 Hours</option>
                        <option value="4" {{ old('validity_hours') == 4 ? 'selected' : '' }}>4 Hours</option>
                        <option value="8" {{ old('validity_hours') == 8 ? 'selected' : '' }}>8 Hours</option>
                        <option value="24" {{ old('validity_hours', 24) == 24 ? 'selected' : '' }}>24 Hours (1 Day)</option>
                        <option value="72" {{ old('validity_hours') == 72 ? 'selected' : '' }}>72 Hours (3 Days)</option>
                        <option value="168" {{ old('validity_hours') == 168 ? 'selected' : '' }}>168 Hours (1 Week)</option>
                        <option value="720" {{ old('validity_hours') == 720 ? 'selected' : '' }}>720 Hours (1 Month)</option>
                    </select>
                    @error('validity_hours')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Optional Limits -->
            <div class="border-t border-gray-200 dark:border-gray-700 pt-6">
                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Optional Limits</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="data_limit_mb" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Data Limit (MB)
                        </label>
                        <input type="number" name="data_limit_mb" id="data_limit_mb" value="{{ old('data_limit_mb') }}" min="1"
                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:text-white @error('data_limit_mb') border-red-500 @enderror"
                               placeholder="e.g., 1024 for 1GB">
                        @error('data_limit_mb')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Leave empty for unlimited data</p>
                    </div>

                    <div>
                        <label for="speed_limit_kbps" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Speed Limit (Kbps)
                        </label>
                        <input type="number" name="speed_limit_kbps" id="speed_limit_kbps" value="{{ old('speed_limit_kbps') }}" min="1"
                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:text-white @error('speed_limit_kbps') border-red-500 @enderror"
                               placeholder="e.g., 1024 for 1 Mbps">
                        @error('speed_limit_kbps')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Leave empty for unlimited speed</p>
                    </div>
                </div>
            </div>

            <!-- Preview -->
            <div class="bg-gray-50 dark:bg-gray-900 rounded-lg p-4">
                <h4 class="text-sm font-medium text-gray-900 dark:text-white mb-2">Preview</h4>
                <div class="text-sm text-gray-600 dark:text-gray-400 space-y-1">
                    <div>Batch: <span id="preview-batch" class="font-medium">-</span></div>
                    <div>Quantity: <span id="preview-quantity" class="font-medium">-</span> vouchers</div>
                    <div>Value: $<span id="preview-value" class="font-medium">-</span> each</div>
                    <div>Total Value: $<span id="preview-total" class="font-medium">-</span></div>
                    <div>Validity: <span id="preview-validity" class="font-medium">-</span></div>
                    <div>Data Limit: <span id="preview-data" class="font-medium">Unlimited</span></div>
                    <div>Speed Limit: <span id="preview-speed" class="font-medium">Unlimited</span></div>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex flex-col sm:flex-row gap-3 sm:justify-end">
                <a href="{{ route('admin.vouchers.index') }}" 
                   class="w-full sm:w-auto px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 text-center">
                    Cancel
                </a>
                <button type="submit" 
                        class="w-full sm:w-auto px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Create Vouchers
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const inputs = {
        batch_name: document.getElementById('batch_name'),
        quantity: document.getElementById('quantity'),
        value: document.getElementById('value'),
        validity_hours: document.getElementById('validity_hours'),
        data_limit_mb: document.getElementById('data_limit_mb'),
        speed_limit_kbps: document.getElementById('speed_limit_kbps')
    };

    const preview = {
        batch: document.getElementById('preview-batch'),
        quantity: document.getElementById('preview-quantity'),
        value: document.getElementById('preview-value'),
        total: document.getElementById('preview-total'),
        validity: document.getElementById('preview-validity'),
        data: document.getElementById('preview-data'),
        speed: document.getElementById('preview-speed')
    };

    function updatePreview() {
        // Batch name
        preview.batch.textContent = inputs.batch_name.value || '-';
        
        // Quantity
        const quantity = parseInt(inputs.quantity.value) || 0;
        preview.quantity.textContent = quantity;
        
        // Value
        const value = parseFloat(inputs.value.value) || 0;
        preview.value.textContent = value.toFixed(2);
        
        // Total value
        preview.total.textContent = (quantity * value).toFixed(2);
        
        // Validity
        const hours = parseInt(inputs.validity_hours.value) || 0;
        let validityText = hours + ' hours';
        if (hours >= 24) {
            const days = Math.floor(hours / 24);
            validityText += ` (${days} day${days > 1 ? 's' : ''})`;
        }
        preview.validity.textContent = validityText;
        
        // Data limit
        const dataLimit = parseInt(inputs.data_limit_mb.value);
        if (dataLimit) {
            if (dataLimit >= 1024) {
                preview.data.textContent = (dataLimit / 1024).toFixed(1) + ' GB';
            } else {
                preview.data.textContent = dataLimit + ' MB';
            }
        } else {
            preview.data.textContent = 'Unlimited';
        }
        
        // Speed limit
        const speedLimit = parseInt(inputs.speed_limit_kbps.value);
        if (speedLimit) {
            if (speedLimit >= 1024) {
                preview.speed.textContent = (speedLimit / 1024).toFixed(1) + ' Mbps';
            } else {
                preview.speed.textContent = speedLimit + ' Kbps';
            }
        } else {
            preview.speed.textContent = 'Unlimited';
        }
    }

    // Add event listeners
    Object.values(inputs).forEach(input => {
        input.addEventListener('input', updatePreview);
        input.addEventListener('change', updatePreview);
    });

    // Initial update
    updatePreview();
});
</script>
@endsection
