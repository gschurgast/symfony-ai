<?php

declare(strict_types=1);

namespace App\Mcp\Data;

final class FakeDataProvider
{
    private array $customers = [
        'C001' => [
            'id' => 'C001',
            'name' => 'Jean Dupont',
            'email' => 'jean.dupont@email.com',
            'phone' => '+33612345678',
            'address' => '123 Rue de Paris, 75001 Paris',
            'created_at' => '2023-01-15',
        ],
            'C005' => [
            'id' => 'C005',
            'name' => 'Marcel Dupont',
            'email' => 'marcel.dupont@yahoo.com',
            'phone' => '+33612345678',
            'address' => '12 Rue du pont, 06600 Nice',
            'created_at' => '2023-02-28',
        ],
        'C002' => [
            'id' => 'C002',
            'name' => 'Marie Martin',
            'email' => 'marie.martin@email.com',
            'phone' => '+33698765432',
            'address' => '456 Avenue Lyon, 69001 Lyon',
            'created_at' => '2023-03-22',
        ],
        'C003' => [
            'id' => 'C003',
            'name' => 'Pierre Bernard',
            'email' => 'pierre.bernard@email.com',
            'phone' => '+33655443322',
            'address' => '789 Boulevard Marseille, 13001 Marseille',
            'created_at' => '2023-06-10',
        ],
    ];

    private array $orders = [
        'ORD001' => ['id' => 'ORD001', 'customer_id' => 'C001', 'date' => '2024-01-10', 'status' => 'delivered', 'total' => 299.99, 'items' => ['Laptop Stand', 'USB Hub']],
        'ORD002' => ['id' => 'ORD002', 'customer_id' => 'C001', 'date' => '2024-02-15', 'status' => 'shipped', 'total' => 149.50, 'items' => ['Wireless Mouse', 'Mouse Pad']],
        'ORD003' => ['id' => 'ORD003', 'customer_id' => 'C002', 'date' => '2024-01-20', 'status' => 'delivered', 'total' => 599.00, 'items' => ['Monitor 27"']],
        'ORD004' => ['id' => 'ORD004', 'customer_id' => 'C002', 'date' => '2024-03-05', 'status' => 'processing', 'total' => 89.99, 'items' => ['Keyboard']],
        'ORD005' => ['id' => 'ORD005', 'customer_id' => 'C003', 'date' => '2024-02-28', 'status' => 'delivered', 'total' => 1299.00, 'items' => ['Graphics Card RTX 4070']],
    ];

    private array $invoices = [
        'INV001' => ['id' => 'INV001', 'customer_id' => 'C001', 'order_id' => 'ORD001', 'date' => '2024-01-10', 'amount' => 299.99, 'status' => 'paid', 'due_date' => '2024-02-10'],
        'INV002' => ['id' => 'INV002', 'customer_id' => 'C001', 'order_id' => 'ORD002', 'date' => '2024-02-15', 'amount' => 149.50, 'status' => 'pending', 'due_date' => '2024-03-15'],
        'INV003' => ['id' => 'INV003', 'customer_id' => 'C002', 'order_id' => 'ORD003', 'date' => '2024-01-20', 'amount' => 599.00, 'status' => 'paid', 'due_date' => '2024-02-20'],
        'INV004' => ['id' => 'INV004', 'customer_id' => 'C002', 'order_id' => 'ORD004', 'date' => '2024-03-05', 'amount' => 89.99, 'status' => 'pending', 'due_date' => '2024-04-05'],
        'INV005' => ['id' => 'INV005', 'customer_id' => 'C003', 'order_id' => 'ORD005', 'date' => '2024-02-28', 'amount' => 1299.00, 'status' => 'paid', 'due_date' => '2024-03-28'],
    ];

    private array $products = [
        'PROD001' => ['id' => 'PROD001', 'name' => 'Laptop Stand', 'category' => 'Accessories', 'price' => 79.99],
        'PROD002' => ['id' => 'PROD002', 'name' => 'USB Hub', 'category' => 'Accessories', 'price' => 49.99],
        'PROD003' => ['id' => 'PROD003', 'name' => 'Wireless Mouse', 'category' => 'Peripherals', 'price' => 89.99],
        'PROD004' => ['id' => 'PROD004', 'name' => 'Monitor 27"', 'category' => 'Displays', 'price' => 599.00],
        'PROD005' => ['id' => 'PROD005', 'name' => 'Graphics Card RTX 4070', 'category' => 'Components', 'price' => 1299.00],
    ];

    private array $notices = [
        'NOT001' => ['id' => 'NOT001', 'product_id' => 'PROD001', 'title' => 'Installation Guide', 'content' => 'To install the laptop stand: 1) Unfold the base, 2) Adjust height settings, 3) Place laptop on top. Max weight: 5kg.'],
        'NOT002' => ['id' => 'NOT002', 'product_id' => 'PROD003', 'title' => 'Battery Replacement', 'content' => 'The wireless mouse uses 2x AA batteries. Expected battery life: 12 months. LED indicator will blink red when low.'],
        'NOT003' => ['id' => 'NOT003', 'product_id' => 'PROD004', 'title' => 'Calibration Instructions', 'content' => 'For optimal display: 1) Access OSD menu, 2) Select Color Settings, 3) Choose sRGB preset for general use or Adobe RGB for design work.'],
        'NOT004' => ['id' => 'NOT004', 'product_id' => 'PROD005', 'title' => 'Driver Installation', 'content' => 'Download latest drivers from manufacturer website. Recommended: Clean install using DDU (Display Driver Uninstaller) before installation.'],
        'NOT005' => ['id' => 'NOT005', 'product_id' => 'PROD005', 'title' => 'Thermal Guidelines', 'content' => 'Ensure proper case airflow. Recommended: 2 intake fans, 1 exhaust. Max operating temperature: 83°C. Consider undervolting for quieter operation.'],
    ];

    private array $incidents = [];

    private array $deliveries = [
        'DEL001' => [
            'id' => 'DEL001',
            'order_id' => 'ORD001',
            'customer_id' => 'C001',
            'status' => 'delivered',
            'carrier' => 'DHL',
            'tracking_number' => 'DHL123456789',
            'shipped_date' => '2024-01-11',
            'estimated_delivery' => '2024-01-14',
            'actual_delivery' => '2024-01-13',
            'delivery_address' => '123 Rue de Paris, 75001 Paris',
            'notes' => 'Delivered to reception desk',
        ],
        'DEL002' => [
            'id' => 'DEL002',
            'order_id' => 'ORD002',
            'customer_id' => 'C001',
            'status' => 'awaiting_appointment',
            'carrier' => 'Chronopost',
            'tracking_number' => 'CP987654321',
            'shipped_date' => '2024-02-16',
            'estimated_delivery' => '2024-02-19',
            'actual_delivery' => null,
            'delivery_address' => '123 Rue de Paris, 75001 Paris',
            'notes' => 'Customer must book a delivery appointment. 2 failed delivery attempts.',
            'failed_attempts' => 2,
            'last_attempt_date' => '2024-02-18',
        ],
        'DEL003' => [
            'id' => 'DEL003',
            'order_id' => 'ORD003',
            'customer_id' => 'C002',
            'status' => 'delivered',
            'carrier' => 'UPS',
            'tracking_number' => 'UPS456789123',
            'shipped_date' => '2024-01-21',
            'estimated_delivery' => '2024-01-24',
            'actual_delivery' => '2024-01-23',
            'delivery_address' => '456 Avenue Lyon, 69001 Lyon',
            'notes' => 'Signed by customer',
        ],
        'DEL004' => [
            'id' => 'DEL004',
            'order_id' => 'ORD004',
            'customer_id' => 'C002',
            'status' => 'lost',
            'carrier' => 'Colissimo',
            'tracking_number' => 'COL111222333',
            'shipped_date' => '2024-03-06',
            'estimated_delivery' => '2024-03-09',
            'actual_delivery' => null,
            'delivery_address' => '456 Avenue Lyon, 69001 Lyon',
            'notes' => 'Package lost in transit. Last scan at Lyon sorting center on 2024-03-07. Investigation opened.',
            'investigation_id' => 'INV-2024-0342',
            'investigation_status' => 'in_progress',
        ],
        'DEL005' => [
            'id' => 'DEL005',
            'order_id' => 'ORD005',
            'customer_id' => 'C003',
            'status' => 'delivered',
            'carrier' => 'FedEx',
            'tracking_number' => 'FX789012345',
            'shipped_date' => '2024-03-01',
            'estimated_delivery' => '2024-03-04',
            'actual_delivery' => '2024-03-03',
            'delivery_address' => '789 Boulevard Marseille, 13001 Marseille',
            'notes' => 'Signature required - delivered to customer',
        ],
    ];

    private array $appointmentSlots = [
        '2024-12-11' => [
            ['time' => '09:00-12:00', 'available' => true],
            ['time' => '12:00-14:00', 'available' => false, 'reason' => 'Fully booked'],
            ['time' => '14:00-17:00', 'available' => true],
            ['time' => '17:00-20:00', 'available' => true],
        ],
        '2024-12-12' => [
            ['time' => '09:00-12:00', 'available' => false, 'reason' => 'Fully booked'],
            ['time' => '12:00-14:00', 'available' => false, 'reason' => 'Fully booked'],
            ['time' => '14:00-17:00', 'available' => true],
            ['time' => '17:00-20:00', 'available' => false, 'reason' => 'Carrier unavailable'],
        ],
        '2024-12-13' => [
            ['time' => '09:00-12:00', 'available' => true],
            ['time' => '12:00-14:00', 'available' => true],
            ['time' => '14:00-17:00', 'available' => true],
            ['time' => '17:00-20:00', 'available' => true],
        ],
        '2024-12-14' => [
            ['time' => '09:00-12:00', 'available' => true],
            ['time' => '12:00-14:00', 'available' => false, 'reason' => 'Weekend limited service'],
            ['time' => '14:00-17:00', 'available' => false, 'reason' => 'Weekend limited service'],
            ['time' => '17:00-20:00', 'available' => false, 'reason' => 'Weekend limited service'],
        ],
        '2024-12-15' => [
            ['time' => '09:00-12:00', 'available' => false, 'reason' => 'Sunday - no delivery'],
            ['time' => '12:00-14:00', 'available' => false, 'reason' => 'Sunday - no delivery'],
            ['time' => '14:00-17:00', 'available' => false, 'reason' => 'Sunday - no delivery'],
            ['time' => '17:00-20:00', 'available' => false, 'reason' => 'Sunday - no delivery'],
        ],
    ];

    private array $bookedAppointments = [];

    public function findCustomerByContact(string $contact): ?array
    {
        foreach ($this->customers as $customer) {
            if (
                stripos($customer['email'], $contact) !== false ||
                stripos($customer['phone'], $contact) !== false ||
                stripos($customer['name'], $contact) !== false
            ) {
                return $customer;
            }
        }
        return null;
    }

    public function getCustomerById(string $customerId): ?array
    {
        return $this->customers[$customerId] ?? null;
    }

    public function listOrdersForCustomer(string $customerId): array
    {
        return array_values(array_filter(
            $this->orders,
            fn(array $order) => $order['customer_id'] === $customerId
        ));
    }

    public function getInvoicesForCustomer(string $customerId): array
    {
        return array_values(array_filter(
            $this->invoices,
            fn(array $invoice) => $invoice['customer_id'] === $customerId
        ));
    }

    public function findNoticeForProduct(string $productId): array
    {
        return array_values(array_filter(
            $this->notices,
            fn(array $notice) => $notice['product_id'] === $productId
        ));
    }

    public function getProductByName(string $name): ?array
    {
        foreach ($this->products as $product) {
            if (stripos($product['name'], $name) !== false) {
                return $product;
            }
        }
        return null;
    }

    public function getAllProducts(): array
    {
        return array_values($this->products);
    }

    public function createIncident(
        string $customerId,
        string $subject,
        string $description,
        string $priority = 'medium'
    ): array {
        $incidentId = 'INC' . str_pad((string)(count($this->incidents) + 1), 3, '0', STR_PAD_LEFT);

        $incident = [
            'id' => $incidentId,
            'customer_id' => $customerId,
            'subject' => $subject,
            'description' => $description,
            'priority' => $priority,
            'status' => 'open',
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $this->incidents[$incidentId] = $incident;

        return $incident;
    }

    public function getIncidents(): array
    {
        return array_values($this->incidents);
    }

    public function getDeliveryByOrderId(string $orderId): ?array
    {
        foreach ($this->deliveries as $delivery) {
            if ($delivery['order_id'] === $orderId) {
                return $delivery;
            }
        }
        return null;
    }

    public function getDeliveryByTrackingNumber(string $trackingNumber): ?array
    {
        foreach ($this->deliveries as $delivery) {
            if (strcasecmp($delivery['tracking_number'], $trackingNumber) === 0) {
                return $delivery;
            }
        }
        return null;
    }

    public function getDeliveriesForCustomer(string $customerId): array
    {
        return array_values(array_filter(
            $this->deliveries,
            fn(array $delivery) => $delivery['customer_id'] === $customerId
        ));
    }

    public function getDeliveryById(string $deliveryId): ?array
    {
        return $this->deliveries[$deliveryId] ?? null;
    }

    public function getAppointmentSlots(string $date): ?array
    {
        return $this->appointmentSlots[$date] ?? null;
    }

    public function getAvailableAppointmentSlots(string $date): array
    {
        $slots = $this->appointmentSlots[$date] ?? [];
        return array_values(array_filter($slots, fn($slot) => $slot['available'] === true));
    }

    public function getAllAppointmentSlots(): array
    {
        return $this->appointmentSlots;
    }

    public function bookAppointment(string $deliveryId, string $date, string $timeSlot): array
    {
        // Check if delivery exists
        $delivery = $this->deliveries[$deliveryId] ?? null;
        if ($delivery === null) {
            return ['success' => false, 'message' => "Delivery not found: {$deliveryId}"];
        }

        // Check if delivery requires appointment
        if ($delivery['status'] !== 'awaiting_appointment') {
            return ['success' => false, 'message' => "Delivery {$deliveryId} does not require an appointment. Status: {$delivery['status']}"];
        }

        // Check if date exists
        if (!isset($this->appointmentSlots[$date])) {
            return ['success' => false, 'message' => "No slots available for date: {$date}", 'available_dates' => array_keys($this->appointmentSlots)];
        }

        // Find the time slot
        $slotIndex = null;
        foreach ($this->appointmentSlots[$date] as $index => $slot) {
            if ($slot['time'] === $timeSlot) {
                $slotIndex = $index;
                break;
            }
        }

        if ($slotIndex === null) {
            return ['success' => false, 'message' => "Time slot not found: {$timeSlot}", 'available_slots' => array_column($this->appointmentSlots[$date], 'time')];
        }

        // Check if slot is available
        if (!$this->appointmentSlots[$date][$slotIndex]['available']) {
            $reason = $this->appointmentSlots[$date][$slotIndex]['reason'] ?? 'Slot not available';
            return ['success' => false, 'message' => "Time slot {$timeSlot} is not available: {$reason}"];
        }

        // Book the appointment
        $appointmentId = 'APT' . str_pad((string)(count($this->bookedAppointments) + 1), 3, '0', STR_PAD_LEFT);

        $appointment = [
            'id' => $appointmentId,
            'delivery_id' => $deliveryId,
            'order_id' => $delivery['order_id'],
            'customer_id' => $delivery['customer_id'],
            'date' => $date,
            'time_slot' => $timeSlot,
            'address' => $delivery['delivery_address'],
            'carrier' => $delivery['carrier'],
            'status' => 'confirmed',
            'booked_at' => date('Y-m-d H:i:s'),
        ];

        $this->bookedAppointments[$appointmentId] = $appointment;

        // Mark slot as unavailable
        $this->appointmentSlots[$date][$slotIndex]['available'] = false;
        $this->appointmentSlots[$date][$slotIndex]['reason'] = "Booked: {$appointmentId}";

        // Update delivery status
        $this->deliveries[$deliveryId]['status'] = 'appointment_scheduled';
        $this->deliveries[$deliveryId]['scheduled_date'] = $date;
        $this->deliveries[$deliveryId]['scheduled_time'] = $timeSlot;

        return [
            'success' => true,
            'message' => 'Appointment booked successfully',
            'appointment' => $appointment,
        ];
    }

    public function getBookedAppointments(): array
    {
        return array_values($this->bookedAppointments);
    }
}
