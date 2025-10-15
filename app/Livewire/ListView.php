<?php

namespace App\View\Components;

use Illuminate\View\Component;

class ListView extends Component
{
    public $buildings;

    public function __construct()
    {
        $this->buildings = $this->getBuildingsData();
    }

    /**
     * Get all buildings data
     */
    public function getBuildingsData()
    {
        // This is a sample data structure. Ensure your actual data matches this format.
        return [
            [
                'id' => 'building-1',
                'name' => 'The Ridge Wood',
                'location' => 'Taguig, 1634 Metro Manila, Philippines',
                'units' => [
                    [
                        'id' => 'unit-101',
                        'name' => 'Unit 101',
                        'status' => 'Occupied',
                        'specifications' => [
                            'guests' => 3,
                            'bedrooms' => 1,
                            'restrooms' => 1,
                            'kitchen' => 1,
                            'area' => '656'
                        ],
                        'currentTenant' => [
                            'name' => 'Nicole Candelaria',
                            'phone' => '09456570000',
                            'email' => 'nicole@gmail.com',
                            'leaseStart' => 'November 3, 2025',
                            'leaseEnd' => 'November 3, 2026'
                        ],
                        'tenantPayment' => [
                            'rentalPrice' => '25,000',
                            'deposit' => '25,000',
                            'status' => 'Paid Up'
                        ],
                        'maintenanceRequests' => [
                            [
                                'id' => 'maint-1',
                                'title' => 'Clogged Sink',
                                'date' => 'October 1, 2025',
                                'status' => 'Pending'
                            ]
                        ]
                    ],
                    [
                        'id' => 'unit-102',
                        'name' => 'Unit 102',
                        'status' => 'Available',
                        'specifications' => [
                            'guests' => 4,
                            'bedrooms' => 2,
                            'restrooms' => 2,
                            'kitchen' => 1,
                            'area' => '850'
                        ],
                        'currentTenant' => null, // null for available
                        'tenantPayment' => null,
                        'maintenanceRequests' => []
                    ]
                ]
            ],
            [
                'id' => 'building-2',
                'name' => 'The Grand Tower',
                'location' => 'Makati City, Philippines',
                'units' => [
                    [
                        'id' => 'unit-201',
                        'name' => 'Unit 201 (Penthouse)',
                        'status' => 'Occupied',
                        'specifications' => [
                            'guests' => 6,
                            'bedrooms' => 3,
                            'restrooms' => 3,
                            'kitchen' => 2,
                            'area' => '1500'
                        ],
                        'currentTenant' => [
                            'name' => 'Erika Santos',
                            'phone' => '09170001111',
                            'email' => 'erika@example.com',
                            'leaseStart' => 'September 1, 2025',
                            'leaseEnd' => 'August 31, 2026'
                        ],
                        'tenantPayment' => [
                            'rentalPrice' => '60,000',
                            'deposit' => '60,000',
                            'status' => 'Overdue'
                        ],
                        'maintenanceRequests' => []
                    ]
                ]
            ]
        ];
    }

    /**
     * Render the component
     */
    public function render()
    {
        // Renders the listview.blade.php file located in 'resources/views/components/'
        return view('components.listview');
    }
}
