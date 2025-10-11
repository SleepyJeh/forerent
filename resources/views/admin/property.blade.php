@extends ('components.layouts.app')

@section('content')
<div class="flex flex-row">
    <!-- Navigation -->
    <nav class="w-0 md:w-60">
        @include('components.layouts.adminnav')
    </nav>

    <section class="flex-1 mt-8 ml-4 min-h-screen">
        <div class="w-full h-full pl-12 pr-18 pt-6 rounded-tl-4xl bg-gray-200 flex flex-col gap-4">
            <div class="flex flex-col">
                <span class="font-extrabold text-2xl text-blue-900">PROPERTIES</span>
                <span>View and manage property listings</span>
            </div>
            @include('components.layouts.admingreeting')

            <!-- Listing Cards Section -->
            <div class="flex flex-col gap-4 w-full">
                <!-- First Listing -->
                <livewire:listing-card
                    unitNumber="Unit 103"
                    address="Taguig, 1634 Metro Manila, Philippines"
                    price="₱ 24,000"
                    vacantSince="June 28, 2025"
                    leaseType="Annually"
                    condition="Move-In Ready" />

                <!-- Second Listing -->
                <livewire:listing-card
                    unitNumber="Unit 205"
                    address="Makati, 1200 Metro Manila, Philippines"
                    price="₱ 32,000"
                    vacantSince="July 15, 2025"
                    leaseType="Monthly"
                    condition="Needs Repair" />

                <!-- Third Listing -->
                <livewire:listing-card
                    unitNumber="Unit 401"
                    address="Quezon City, 1100 Metro Manila, Philippines"
                    price="₱ 28,500"
                    vacantSince="August 1, 2025"
                    leaseType="Annually"
                    condition="Under Renovation" />
            </div>
        </div>
    </section>
</div>
@endsection
