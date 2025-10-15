<div x-data="listViewData()" class="w-full">

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('listViewData', () => ({
                // 1. Get the state from the Alpine Store
                selectedBuildingId: Alpine.store('selectedBuildingId'),
                selectedUnit: null,
                unitData: null,
                activeTab: 'current', // Initial tab for unit details
                // 2. Load the full buildings data passed from ListView.php
                buildingsData: @json($buildings),

                /**
                 * Computed property to find the currently selected building's data and units
                 */
                get filteredUnits() {
                    return this.buildingsData.find(b => b.id === this.selectedBuildingId);
                },

                /**
                 * Selects a unit, fetches its full details, and resets the active tab.
                 */
                selectUnit(buildingId, unitId) {
                    this.selectedUnit = unitId;
                    const building = this.buildingsData.find(b => b.id === buildingId);
                    if (building) {
                        const unit = building.units.find(u => u.id === unitId);
                        if (unit) {
                            // Map the unit data for easy access in the template
                            this.unitData = {
                                building: building.name,
                                location: building.location,
                                name: unit.name,
                                status: unit.status,
                                specs: unit.specifications,
                                currentTenant: unit.currentTenant,
                                tenantPayment: unit.tenantPayment,
                                maintenanceRequests: unit.maintenanceRequests || []
                            };
                            this.activeTab = 'current'; // Reset to default tab
                        }
                    }
                },

                /**
                 * Initialization and Watcher
                 */
                init() {
                    // Watch for changes in the Alpine Store (when a building card is clicked)
                    this.$watch('$store.selectedBuildingId', (newId) => {
                        this.selectedBuildingId = newId;
                        this.selectedUnit = null;
                        this.unitData = null;

                        // If a new building is selected and it has units, automatically select the first unit
                        if (newId && this.filteredUnits && this.filteredUnits.units.length > 0) {
                            const firstUnit = this.filteredUnits.units[0];
                            this.selectUnit(newId, firstUnit.id);
                        }
                    });
                }
            }));
        });
    </script>

    <div x-show="selectedBuildingId" id="listview-container" class="flex gap-6 mt-8 w-full">

        <div id="units-sidebar" class="w-80 bg-white rounded-3xl shadow-lg p-6">
            <h3 id="units-title" class="text-xl font-bold text-gray-800 mb-6" x-text="filteredUnits ? filteredUnits.name + ' Units' : 'Units'"></h3>

            <div id="units-list-wrapper" class="space-y-3 max-h-[600px] overflow-y-auto pr-2 [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:bg-blue-300 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100">
                <template x-if="filteredUnits">
                    <template x-for="(unit, index) in filteredUnits.units" :key="unit.id">
                        <button :id="'unit-btn-' + unit.id"
                                class="unit-button w-full px-6 py-4 rounded-2xl text-left font-semibold text-white transition-all duration-300 hover:scale-105"
                                :class="selectedUnit === unit.id ? 'bg-[#0056DF]' : 'bg-[#0056DF]/80 hover:bg-[#0056DF]'"
                                @click="selectUnit(filteredUnits.id, unit.id)">
                            <span x-text="'UNIT ' + (index + 1) + ' (' + unit.status + ')'"></span>
                        </button>
                    </template>
                </template>
            </div>
        </div>

        <div id="unit-details-panel" class="flex-1 bg-white rounded-3xl shadow-lg p-8" x-show="selectedUnit" x-transition>
            <div class="bg-gray-50 p-6 rounded-2xl shadow-inner">
                <h4 class="text-2xl font-bold text-gray-800" x-text="unitData ? unitData.name : ''"></h4>
                <p class="text-gray-500 mb-4" x-text="unitData ? unitData.building + ' | ' + unitData.location : ''"></p>
                <div class="flex justify-between items-center">
                    <span class="text-lg font-semibold"
                          :class="unitData && unitData.status === 'Occupied' ? 'text-red-600' : 'text-green-600'"
                          x-text="unitData ? unitData.status : ''"></span>
                </div>

                <div class="flex space-x-4 border-b border-gray-200 mt-6 mb-4">
                    <button @click="activeTab = 'current'" :class="{'border-b-2 border-[#0056DF] text-[#0056DF] font-semibold': activeTab === 'current'}" class="py-2 px-1 text-gray-600 transition-colors duration-200">Current Tenant</button>
                    <button @click="activeTab = 'specs'" :class="{'border-b-2 border-[#0056DF] text-[#0056DF] font-semibold': activeTab === 'specs'}" class="py-2 px-1 text-gray-600 transition-colors duration-200">Specifications</button>
                    <button @click="activeTab = 'payment'" :class="{'border-b-2 border-[#0056DF] text-[#0056DF] font-semibold': activeTab === 'payment'}" class="py-2 px-1 text-gray-600 transition-colors duration-200">Payment</button>
                    <button @click="activeTab = 'maint'" :class="{'border-b-2 border-[#0056DF] text-[#0056DF] font-semibold': activeTab === 'maint'}" class="py-2 px-1 text-gray-600 transition-colors duration-200">Maintenance (<span x-text="unitData ? unitData.maintenanceRequests.length : 0"></span>)</button>
                </div>

                <div id="tab-content" class="mt-4">

                    <template x-if="activeTab === 'current'">
                        <div x-show="unitData && unitData.currentTenant" x-transition>
                            <h5 class="font-bold text-gray-700 mb-2">Tenant Details</h5>
                            <p><strong>Name:</strong> <span x-text="unitData.currentTenant.name"></span></p>
                            <p><strong>Phone:</strong> <span x-text="unitData.currentTenant.phone"></span></p>
                            <p><strong>Email:</strong> <span x-text="unitData.currentTenant.email"></span></p>
                            <p><strong>Lease:</strong> <span x-text="unitData.currentTenant.leaseStart + ' to ' + unitData.currentTenant.leaseEnd"></span></p>
                        </div>
                        <p x-show="unitData && !unitData.currentTenant" class="text-gray-500" x-transition>Unit is currently **Available** and has no tenant.</p>
                    </template>

                    <template x-if="activeTab === 'specs'">
                        <div x-show="unitData" x-transition>
                            <h5 class="font-bold text-gray-700 mb-2">Unit Specifications</h5>
                            <p><strong>Guests:</strong> <span x-text="unitData.specs.guests"></span></p>
                            <p><strong>Bedrooms:</strong> <span x-text="unitData.specs.bedrooms"></span></p>
                            <p><strong>Restrooms:</strong> <span x-text="unitData.specs.restrooms"></span></p>
                            <p><strong>Kitchen:</strong> <span x-text="unitData.specs.kitchen > 0 ? 'Yes' : 'No'"></span></p>
                            <p><strong>Area:</strong> <span x-text="unitData.specs.area + ' sq. ft.'"></span></p>
                        </div>
                    </template>

                    <template x-if="activeTab === 'payment'">
                        <div x-show="unitData && unitData.tenantPayment" x-transition>
                            <h5 class="font-bold text-gray-700 mb-2">Payment Details</h5>
                            <p><strong>Rental Price:</strong> ₱<span x-text="unitData.tenantPayment.rentalPrice"></span></p>
                            <p><strong>Deposit:</strong> ₱<span x-text="unitData.tenantPayment.deposit"></span></p>
                            <p><strong>Status:</strong> <span x-text="unitData.tenantPayment.status" :class="unitData.tenantPayment.status === 'Overdue' ? 'text-red-600 font-bold' : 'text-green-600'"></span></p>
                        </div>
                        <p x-show="unitData && !unitData.tenantPayment" class="text-gray-500" x-transition>No payment details available.</p>
                    </template>

                    <template x-if="activeTab === 'maint'">
                        <div x-show="unitData" x-transition>
                            <h5 class="font-bold text-gray-700 mb-2">Maintenance Requests</h5>
                            <template x-for="request in unitData.maintenanceRequests" :key="request.id">
                                <div class="p-3 mb-2 bg-gray-100 rounded-lg border-l-4" :class="request.status === 'Pending' ? 'border-orange-500' : 'border-green-500'">
                                    <p class="font-semibold" x-text="request.title"></p>
                                    <p class="text-sm text-gray-600">Date: <span x-text="request.date"></span> | Status: <span x-text="request.status"></span></p>
                                </div>
                            </template>
                            <p x-show="unitData.maintenanceRequests.length === 0" class="text-gray-500">No maintenance requests found.</p>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <div id="unit-placeholder-panel" class="flex-1 bg-white rounded-3xl shadow-lg p-8 flex items-center justify-center" x-show="!selectedUnit" x-transition>
             <p class="text-xl text-gray-400">👋 Select a unit on the left to view details.</p>
        </div>
    </div>
</div>
