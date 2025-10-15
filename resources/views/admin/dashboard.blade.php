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
                <span class=" font-extrabold text-2xl text-blue-900">DASHBOARD</span>
                <span>View and record property or unit</span>
            </div>
            @include('components.layouts.admingreeting')
            <div>
                <table class=" w-full bg-white">
                    <tr>
                        <td>
                            <div class=" bg-blue-950 flex justify-between items-center p-4">
                                <span class=" font-bold text-white text-xl">Announcements</span>
                                <livewire:AnnouncementModal
                                    :modal-id="'admin-panel'" />
                            </div>
                        </td>
                    </tr>
                    <!--<tr>
                        <td>
                            <div class=" grid grid-cols-5 py-4 text-blue-900">
                                <div class=" col-span-1 flex justify-center items-center">
                                    <span class=" font-bold">October 16 2025</span>
                                </div>
                                <div class=" col-span-3 flex flex-col">
                                    <span class=" font-extrabold text-xl">Title</span>
                                    <span>Description</span>
                                </div>
                                <div class=" col-span-1 flex justify-center items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-square-pen-icon lucide-square-pen">
                                        <path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                        <path d="M18.375 2.625a1 1 0 0 1 3 3l-9.013 9.014a2 2 0 0 1-.853.505l-2.873.84a.5.5 0 0 1-.62-.62l.84-2.873a2 2 0 0 1 .506-.852z" />
                                    </svg>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class=" grid grid-cols-5 py-4 text-blue-900">
                                <div class=" col-span-1 flex justify-center items-center">
                                    <span class=" font-bold">October 16 2025</span>
                                </div>
                                <div class=" col-span-3 flex flex-col">
                                    <span class=" font-extrabold text-xl">Title</span>
                                    <span>Description</span>
                                </div>
                                <div class=" col-span-1 flex justify-center items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-square-pen-icon lucide-square-pen">
                                        <path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                        <path d="M18.375 2.625a1 1 0 0 1 3 3l-9.013 9.014a2 2 0 0 1-.853.505l-2.873.84a.5.5 0 0 1-.62-.62l.84-2.873a2 2 0 0 1 .506-.852z" />
                                    </svg>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class=" grid grid-cols-5 py-4 text-blue-900">
                                <div class=" col-span-1 flex justify-center items-center">
                                    <span class=" font-bold">October 16 2025</span>
                                </div>
                                <div class=" col-span-3 flex flex-col">
                                    <span class=" font-extrabold text-xl">Title</span>
                                    <span>Description</span>
                                </div>
                                <div class=" col-span-1 flex justify-center items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-square-pen-icon lucide-square-pen">
                                        <path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                        <path d="M18.375 2.625a1 1 0 0 1 3 3l-9.013 9.014a2 2 0 0 1-.853.505l-2.873.84a.5.5 0 0 1-.62-.62l.84-2.873a2 2 0 0 1 .506-.852z" />
                                    </svg>
                                </div>
                            </div>
                        </td>
                    </tr>-->
                </table>
            </div>
            <div class=" flex justify-between">
                <div id="datepicker-inline" inline-datepicker data-date="{{ date('m-d-Y') }}" class=" flex-1/3"></div>
                <div class=" flex flex-col flex-2/3 bg-white rounded-xl overflow-hidden">
                    <div class=" bg-blue-800 text-white px-4 py-2 text-lg font-bold">
                        {{ date('l, F j, Y') }}
                    </div>
                    <div class=" flex flex-col">
                        <div class=" px-4 py-2">Sample Announcement</div>
                        <div class=" px-4 py-2">Sample Announcement</div>
                        <div class=" px-4 py-2">Sample Announcement</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection