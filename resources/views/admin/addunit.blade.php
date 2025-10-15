@extends('components.layouts.app')

@section('content')
<div class="flex flex-row">
    <!-- Sidebar -->
    <nav class="w-0 md:w-60">
        @include('components.layouts.adminnav')
    </nav>

    <!-- Main Content -->
    {{--<section class="flex-1 mt-24 ml-4 min-h-screen">
        <div id="add-container" class="w-full h-full px-20 py-6 rounded-tl-3xl bg-[#F4F7FC] flex flex-col gap-4">

            <!-- Header -->
            <div class="flex flex-col mt-6">
                <span id="main-header" class="text-3xl font-bold text-blue-900">ADD NEW UNIT</span>
                <span class="text-gray-600">Fill in the details to predict rental price</span>
            </div>

            <!-- Admin Greeting -->
            @include('components.layouts.admingreeting')

            <!-- Livewire Component -->
            <livewire:add-unit />
        </div>
    </section>--}}
</div>

@push('scripts')
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
@endpush
@endsection