<?php

namespace Tests\Feature;

use App\Models\Airline;
use App\Models\Airport;
use App\Models\Flight;
use App\Models\FlightSeat;
use App\Models\User;
use Database\Seeders\AirlineSeeder;
use Database\Seeders\AirportSeeder;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Regresi halaman pilih kursi:
 *  - kursi harus bisa diklik (atribut Alpine ada di HTML),
 *  - form data penumpang dan ringkasan harus berada dalam satu <form>
 *    agar semua input ikut terkirim.
 */
class BookingPageTest extends TestCase
{
    use RefreshDatabase;

    private User $customer;

    private Flight $flight;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(AirportSeeder::class);
        $this->seed(AirlineSeeder::class);

        $this->customer = User::create([
            'name' => 'Customer Kursi', 'email' => 'kursi@example.com', 'role' => 'customer',
            'password' => bcrypt('password'),
        ]);

        $base = Airport::query()->firstOrFail();

        $this->flight = Flight::create([
            'flight_number' => 'TEST-SEAT-1',
            'airline_id' => Airline::query()->firstOrFail()->id,
            'origin_airport_id' => $base->id,
            'destination_airport_id' => Airport::query()->where('id', '!=', $base->id)->firstOrFail()->id,
            'departure_time' => now()->addDays(3)->setTime(9, 0),
            'arrival_time' => now()->addDays(3)->setTime(11, 0),
            'price' => 1_000_000,
            'total_seats' => 60,
            'status' => Flight::STATUS_SCHEDULED,
        ]);

        for ($row = 1; $row <= 10; $row++) {
            foreach (['A', 'B', 'C', 'D', 'E', 'F'] as $col) {
                FlightSeat::create([
                    'flight_id' => $this->flight->id,
                    'seat_number' => $row.$col,
                    'seat_class' => 'economy',
                    'status' => FlightSeat::STATUS_AVAILABLE,
                ]);
            }
        }
    }

    private function page(int $passengers = 1): string
    {
        return $this->actingAs($this->customer)
            ->get(route('bookings.create', ['flight' => $this->flight, 'passengers' => $passengers]))
            ->assertOk()
            ->getContent();
    }

    public function test_seat_buttons_are_clickable_and_passenger_form_is_rendered(): void
    {
        $html = $this->page();

        $this->assertStringContainsString('1. Pilih Kursi Kabin', $html);
        $this->assertStringContainsString('2. Data Penumpang', $html);
        $this->assertStringContainsString('@click="toggle(', $html);

        // Data kursi tidak lagi dikirim sebagai JSON yang membuat Alpine crash.
        $this->assertStringNotContainsString('JSON.parse(', $html);
    }

    public function test_passenger_fields_and_seat_inputs_are_inside_the_booking_form(): void
    {
        $dom = new DOMDocument;
        libxml_use_internal_errors(true);
        $dom->loadHTML($this->page(2));
        libxml_clear_errors();

        $xpath = new DOMXPath($dom);

        $forms = $xpath->query('//form[contains(@action, "/booking/")]');
        $this->assertSame(1, $forms->length, 'Halaman harus punya tepat satu form pemesanan.');

        $form = $forms->item(0);
        $this->assertNotNull($form);

        // Template data penumpang harus berada di dalam form yang sama.
        $this->assertGreaterThan(
            0,
            $xpath->query('.//template[@x-for]', $form)->length,
            'Form data penumpang harus berada di dalam form pemesanan.'
        );

        // Tombol kursi dan tombol submit juga harus di dalam form.
        $this->assertGreaterThan(0, $xpath->query('.//button[contains(@class, "h-9")]', $form)->length);
        $this->assertGreaterThan(0, $xpath->query('.//button[@type="submit"]', $form)->length);
    }
}
