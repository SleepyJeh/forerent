@extends ('components.layouts.app')

@section('content')
<div class=" flex flex-row">
    <!-- Navigation -->
    <nav class=" w-0 md:w-60">
        @include('components.layouts.adminnav')
    </nav>

    <section class=" flex-1 mt-8 ml-4 min-h-screen">
        <div class=" w-full h-full pl-12 pr-18 pt-6 rounded-tl-4xl bg-gray-200 flex flex-col gap-4">
            <div class=" flex flex-col">
                <span class=" font-extrabold text-2xl text-blue-900">PROPERTY MANAGEMENT</span>
                <span>View and record property or unit</span>
            </div>
            @include('components.layouts.admingreeting')
            <span class=" font-extrabold text-xl text-blue-900">BUILDINGS</span>
            <div class=" flex gap-4 overflow-x-auto pb-4 [&::-webkit-scrollbar]:hidden [-ms-overflow-style:none] [scrollbar-width:none]">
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
            <div class=" bg-white p-4">
                <div class=" flex justify-between">
                    <span>Units</span>
                    <!-- Insert dropdown -->
                    <button id="dropdownDefaultButton" data-dropdown-toggle="dropdown" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800" type="button">Dropdown button <svg class="w-2.5 h-2.5 ms-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4" />
                        </svg>
                    </button>
                    <!-- Dropdown menu -->
                    <div id="dropdown" class="z-10 hidden bg-white divide-y divide-gray-100 rounded-lg shadow-sm w-44 dark:bg-gray-700">
                        <ul class="py-2 text-sm text-gray-700 dark:text-gray-200" aria-labelledby="dropdownDefaultButton">
                            <li>
                                <a href="#" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Dashboard</a>
                            </li>
                            <li>
                                <a href="#" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Settings</a>
                            </li>
                            <li>
                                <a href="#" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Earnings</a>
                            </li>
                            <li>
                                <a href="#" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Sign out</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div>
                    <!-- Switch to foreach once data is ready -->
                </div>
            </div>
        </div>
    </section>
</div>