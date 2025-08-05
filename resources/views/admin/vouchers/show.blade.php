@extends('layouts.app')

@section('title', 'Voucher Details')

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
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Voucher Details</h1>
                <p class="mt-2 text-gray-600 dark:text-gray-400">Code: {{ $voucher->code }}</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Information -->
        <div class="lg:col-span-2">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-6">Voucher Information</h2>
                
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Voucher Code</dt>
                        <dd class="mt-1 text-lg font-mono font-bold text-gray-900 dark:text-white">{{ $voucher->code }}</dd>
                    </div>
                    
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Status</dt>
                        <dd class="mt-1">
                            <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full
                                @if($voucher->status === 'active') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300
                                @elseif($voucher->status === 'used') bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300
                                @else bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300 @endif">
                                {{ ucfirst($voucher->status) }}
                            </span>
                        </dd>
                    </div>
                    
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Batch Name</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $voucher->batch_name }}</dd>
                    </div>
                    
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Value</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">${{ number_format($voucher->value, 2) }}</dd>
                    </div>
                    
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Validity Period</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">
                            {{ $voucher->validity_hours }} hours
                            @if($voucher->validity_hours >= 24)
                                <span class="text-gray-500 dark:text-gray-400">
                                    ({{ floor($voucher->validity_hours / 24) }} day{{ floor($voucher->validity_hours / 24) > 1 ? 's' : '' }})
                                </span>
                            @endif
                        </dd>
                    </div>
                    
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Data Limit</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">
                            @if($voucher->data_limit_mb)
                                @if($voucher->data_limit_mb >= 1024)
                                    {{ number_format($voucher->data_limit_mb / 1024, 1) }} GB
                                @else
                                    {{ $voucher->data_limit_mb }} MB
                                @endif
                            @else
                                Unlimited
                            @endif
                        </dd>
                    </div>
                    
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Speed Limit</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">
                            @if($voucher->speed_limit_kbps)
                                @if($voucher->speed_limit_kbps >= 1024)
                                    {{ number_format($voucher->speed_limit_kbps / 1024, 1) }} Mbps
                                @else
                                    {{ $voucher->speed_limit_kbps }} Kbps
                                @endif
                            @else
                                Unlimited
                            @endif
                        </dd>
                    </div>
                    
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Created Date</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $voucher->created_at->format('M j, Y g:i A') }}</dd>
                    </div>
                </dl>
            </div>

            <!-- Usage History -->
            @if($voucher->redemptions && $voucher->redemptions->count() > 0)
            <div class="mt-8 bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Usage History</h3>
                
                <div class="space-y-4">
                    @foreach($voucher->redemptions as $redemption)
                    <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                        <div>
                            <p class="text-sm font-medium text-gray-900 dark:text-white">
                                Redeemed on {{ $redemption->created_at->format('M j, Y g:i A') }}
                            </p>
                            @if($redemption->device_mac)
                                <p class="text-sm text-gray-500 dark:text-gray-400">Device: {{ $redemption->device_mac }}</p>
                            @endif
                            @if($redemption->ip_address)
                                <p class="text-sm text-gray-500 dark:text-gray-400">IP: {{ $redemption->ip_address }}</p>
                            @endif
                        </div>
                        <div class="text-right">
                            @if($redemption->session_duration)
                                <p class="text-sm text-gray-900 dark:text-white">
                                    Duration: {{ gmdate('H:i:s', $redemption->session_duration) }}
                                </p>
                            @endif
                            @if($redemption->data_used_mb)
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    Data: {{ number_format($redemption->data_used_mb) }} MB
                                </p>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="lg:col-span-1">
            <!-- QR Code -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">QR Code</h3>
                <div class="flex justify-center">
                    <div class="bg-white p-4 rounded-lg">
                        <!-- QR Code would be generated here -->
                        <div class="w-32 h-32 bg-gray-200 dark:bg-gray-600 rounded-lg flex items-center justify-center">
                            <span class="text-gray-400 dark:text-gray-500 text-xs text-center">QR Code<br>{{ $voucher->code }}</span>
                        </div>
                    </div>
                </div>
                <p class="text-xs text-gray-500 dark:text-gray-400 text-center mt-2">
                    Scan to redeem voucher
                </p>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Quick Actions</h3>
                <div class="space-y-3">
                    <button onclick="copyVoucherCode()" 
                            class="w-full px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        Copy Voucher Code
                    </button>
                    
                    <button onclick="printVoucher()" 
                            class="w-full px-4 py-2 bg-gray-600 text-white text-sm font-medium rounded-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                        Print Voucher
                    </button>
                    
                    @if($voucher->status !== 'used')
                    <form method="POST" action="{{ route('admin.vouchers.destroy', $voucher) }}" 
                          onsubmit="return confirm('Are you sure you want to delete this voucher?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="w-full px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                            Delete Voucher
                        </button>
                    </form>
                    @endif
                </div>
            </div>

            <!-- Statistics -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Statistics</h3>
                <div class="space-y-4">
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-500 dark:text-gray-400">Times Redeemed</span>
                        <span class="text-sm font-medium text-gray-900 dark:text-white">
                            {{ $voucher->redemptions ? $voucher->redemptions->count() : 0 }}
                        </span>
                    </div>
                    
                    @if($voucher->redemptions && $voucher->redemptions->count() > 0)
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-500 dark:text-gray-400">Total Data Used</span>
                        <span class="text-sm font-medium text-gray-900 dark:text-white">
                            {{ number_format($voucher->redemptions->sum('data_used_mb')) }} MB
                        </span>
                    </div>
                    
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-500 dark:text-gray-400">Total Session Time</span>
                        <span class="text-sm font-medium text-gray-900 dark:text-white">
                            {{ gmdate('H:i:s', $voucher->redemptions->sum('session_duration')) }}
                        </span>
                    </div>
                    
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-500 dark:text-gray-400">Last Used</span>
                        <span class="text-sm font-medium text-gray-900 dark:text-white">
                            {{ $voucher->redemptions->max('created_at')->format('M j, Y') }}
                        </span>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function copyVoucherCode() {
    const code = '{{ $voucher->code }}';
    navigator.clipboard.writeText(code).then(function() {
        // Show success notification
        const notification = document.createElement('div');
        notification.className = 'fixed top-4 right-4 bg-green-500 text-white px-4 py-2 rounded-lg shadow-lg z-50';
        notification.textContent = 'Voucher code copied to clipboard!';
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.remove();
        }, 3000);
    }).catch(function() {
        alert('Failed to copy voucher code');
    });
}

function printVoucher() {
    const printWindow = window.open('', '_blank');
    const voucherCode = '{{ $voucher->code }}';
    const batchName = '{{ $voucher->batch_name }}';
    const value = '{{ number_format($voucher->value, 2) }}';
    const validity = '{{ $voucher->validity_hours }}';
    
    printWindow.document.write(`
        <html>
        <head>
            <title>NetRator WiFi Voucher</title>
            <style>
                body { 
                    font-family: Arial, sans-serif; 
                    text-align: center; 
                    padding: 20px;
                    max-width: 400px;
                    margin: 0 auto;
                }
                .voucher {
                    border: 2px dashed #333;
                    padding: 20px;
                    border-radius: 10px;
                }
                .code {
                    font-size: 24px;
                    font-weight: bold;
                    letter-spacing: 2px;
                    margin: 20px 0;
                    font-family: monospace;
                }
                .info {
                    margin: 10px 0;
                    font-size: 14px;
                }
                .qr-placeholder {
                    width: 100px;
                    height: 100px;
                    border: 1px solid #ccc;
                    margin: 20px auto;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 12px;
                }
            </style>
        </head>
        <body>
            <div class="voucher">
                <h2>NetRator WiFi Access</h2>
                <div class="code">${voucherCode}</div>
                <div class="qr-placeholder">QR Code</div>
                <div class="info">Batch: ${batchName}</div>
                <div class="info">Value: $${value}</div>
                <div class="info">Valid for: ${validity} hours</div>
                <div class="info" style="margin-top: 20px; font-size: 12px;">
                    Connect to WiFi and enter this code when prompted
                </div>
            </div>
        </body>
        </html>
    `);
    
    printWindow.document.close();
    printWindow.print();
}
</script>
@endsection
