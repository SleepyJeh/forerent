@extends ('components.layouts.app')

@section('content')
<div class="flex flex-row">
    <!-- Navigation -->
    <nav class="w-0 md:w-60">
        @include('components.layouts.adminnav')
    </nav>

    <section class="flex-1 mt-25 ml-4 min-h-screen">
        <div id="pm-container" class="w-full h-full pl-20 pr-20 pt-6 pb-6 rounded-tl-4xl bg-[#F4F7FC] flex flex-col justify-center gap-4">
            <div class="flex flex-col mt-6">
                    <span id="main-header" class="header-title text-3xl text-blue-900">PROPERTY MANAGEMENT</span>
                <span class="sub-header">View and record property or unit</span>
            </div>
            @include('components.layouts.admingreeting')

            <!-- Buildings Section -->
            <span class="com-header text-xl text-blue-900">BUILDINGS</span>
            <div class="flex gap-4 overflow-x-auto pb-4 [&::-webkit-scrollbar]:hidden [-ms-overflow-style:none] [scrollbar-width:none]">
                <!-- place building cards here -->
                <!-- Use foreach loop for every building available -->
                <livewire:Buildings
                    title="Building 1"
                    address="3360 Ibarra St., Palanan, Makati" />
                <livewire:Buildings
                    image="https://media.istockphoto.com/id/1467597986/photo/professionally-landscaped-garden-flower-bed.jpg?s=2048x2048&w=is&k=20&c=EkSeVR74NXBQAgY7xgrUt27JP1sIJk51L3vUKT7RmvQ="
                    title="Building 1"
                    address="3360 Ibarra St., Palanan, Makati" />
                <livewire:Buildings
                    title="Building 1"
                    address="3360 Ibarra St., Palanan, Makati" />
                <livewire:Buildings
                    title="Building 1"
                    address="3360 Ibarra St., Palanan, Makati" />
                <livewire:Buildings
                    title="Building 1"
                    address="3360 Ibarra St., Palanan, Makati" />
                <livewire:Buildings
                    title="Building 1"
                    address="3360 Ibarra St., Palanan, Makati" />
                <livewire:Buildings
                    title="Building 1"
                    address="3360 Ibarra St., Palanan, Makati" />
            </div>

            <!-- Units Section -->
            <div class="bg-blue-100 p-4 flex flex-col gap-4">
                <div class="flex justify-between items-center open-sans-600">
                    <span class=" text-xl text-blue-900">UNITS</span>
                </div>
<<<<<<< HEAD
                <div>
                    <!-- Switch to foreach once data is ready -->
=======

                <!-- Listing Cards -->
                <div class="flex flex-col gap-4">
                    <!-- Switch to foreach once data is ready-->
                    <livewire:listing-card
                        unitNumber="Unit 103"
                        address="Taguig, 1634 Metro Manila, Philippines"
                        price="₱ 24,000"
                        vacantSince="June 28, 2025"
                        leaseType="Annually"
                        condition="Move-In Ready" />

                    <livewire:listing-card
                        unitNumber="Unit 205"
                        address="Makati, 1200 Metro Manila, Philippines"
                        price="₱ 32,000"
                        vacantSince="July 15, 2025"
                        leaseType="Monthly"
                        condition="Needs Repair" />

                    <livewire:listing-card
                        unitNumber="Unit 401"
                        address="Quezon City, 1100 Metro Manila, Philippines"
                        price="₱ 28,500"
                        vacantSince="August 1, 2025"
                        leaseType="Annually"
                        condition="Under Renovation" />
>>>>>>> e48ecb0a84384fb5c50d8a1c46a3b1e9ad7c78ca
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
