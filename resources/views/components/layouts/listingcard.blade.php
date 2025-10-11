<div class="bg-white border border-[#0939C6] rounded-2xl shadow-sm p-6 border-l-12 border-l-[#0939C6]">
    <!-- Header Section -->
    <div class="flex justify-between items-start mb-6">
        <div class="flex items-center gap-4">
            <span class="text-sm text-gray-600">Lease Type:</span>
            <span class="font-medium text-gray-900">{{ $leaseType }}</span>
        </div>
        <div class="flex items-center gap-4">
            <span class="text-sm text-gray-600">Overall Condition:</span>
            <span class="px-4 py-1 rounded-full text-sm font-medium {{ $this->getConditionBgColor() }} {{ $this->getConditionTextColor() }}">
                {{ $condition }}
            </span>
        </div>
    </div>

    <!-- Unit Number -->
    <h2 class="text-3xl font-bold text-gray-900 mb-6">{{ $unitNumber }}</h2>

    <!-- Info Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Address -->
        <div>
            <h3 class="text-sm font-semibold text-gray-900 mb-2">{{ $title ?: 'Address' }}</h3>
            <p class="text-base font-medium text-gray-900">{{ $address ?: $value }}</p>
        </div>

        <!-- Unit Price -->
        <div>
            <h3 class="text-sm font-semibold text-gray-900 mb-2">Unit Price</h3>
            <p class="text-base font-medium text-gray-900">{{ $price }}</p>
        </div>

        <!-- Vacant Since -->
        <div>
            <h3 class="text-sm font-semibold text-gray-900 mb-2">Vacant Since</h3>
            <p class="text-base font-medium text-gray-900">{{ $vacantSince }}</p>
            @if($subtitle)
                <div class="text-xs text-gray-500 mt-1">
                    {{ $subtitle }}
                </div>
            @endif
        </div>
    </div>
</div>
