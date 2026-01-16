<?php

declare(strict_types=1);

namespace App\Mcp\Tool;

use App\Mcp\Data\FakeDataProvider;
use Mcp\Capability\Attribute\McpTool;

#[McpTool(name: 'book_delivery_appointment', description: 'Book a delivery appointment for a package awaiting customer scheduling. First check available slots with action=list_slots, then book with action=book.')]
class BookDeliveryAppointmentTool
{
    public function __construct(
        private readonly FakeDataProvider $dataProvider,
    ) {
    }

    /**
     * @param string $action Action to perform: list_slots to see available times, book to reserve a slot
     * @param string|null $date Date in YYYY-MM-DD format (e.g., 2024-12-11)
     * @param string|null $delivery_id The delivery ID (e.g., DEL002) - required for booking
     * @param string|null $time_slot Time slot to book (e.g., 09:00-12:00) - required for booking
     */
    public function __invoke(
        string $action,
        ?string $date = null,
        ?string $delivery_id = null,
        ?string $time_slot = null
    ): array {
        if ($action === 'list_slots') {
            $allSlots = $this->dataProvider->getAllAppointmentSlots();

            if ($date) {
                $slots = $this->dataProvider->getAppointmentSlots($date);
                if ($slots === null) {
                    return [
                        'error' => "No slots available for date: {$date}",
                        'available_dates' => array_keys($allSlots),
                    ];
                }
                return ['date' => $date, 'slots' => $slots];
            }

            $result = [];
            foreach ($allSlots as $d => $slots) {
                $availableSlots = array_filter($slots, fn($s) => $s['available']);
                $result[$d] = [
                    'total_slots' => count($slots),
                    'available_count' => count($availableSlots),
                    'available_times' => array_column($availableSlots, 'time'),
                ];
            }
            return ['dates' => $result];
        }

        if ($action === 'book') {
            if (!$delivery_id || !$date || !$time_slot) {
                return ['error' => 'delivery_id, date, and time_slot are required for booking'];
            }

            return $this->dataProvider->bookAppointment($delivery_id, $date, $time_slot);
        }

        return ['error' => "Invalid action: {$action}. Use 'list_slots' or 'book'"];
    }
}
