<?php

namespace GlamourMakeup\Tests;

use PHPUnit\Framework\TestCase;

class BookingApiTest extends TestCase
{
    private string $apiUrl;

    protected function setUp(): void
    {
        $this->apiUrl = 'http://localhost/glamour_makeup/api/booking.php';
    }

    public function testApiFileExists(): void
    {
        $apiFile = dirname(__DIR__) . '/api/booking.php';
        $this->assertFileExists($apiFile, 'API file booking.php tidak ditemukan');
    }

    public function testApiFileIsReadable(): void
    {
        $apiFile = dirname(__DIR__) . '/api/booking.php';
        $this->assertFileIsReadable($apiFile, 'API file booking.php tidak bisa dibaca');
    }

    public function testApiFileHasPhpTag(): void
    {
        $apiFile = dirname(__DIR__) . '/api/booking.php';
        $content = file_get_contents($apiFile);
        $this->assertStringContainsString('<?php', $content, 'File harus memiliki PHP opening tag');
    }

    /**
     * @requires PHPUnit ^10.0
     */
    public function testBookingEndpointResponds(): void
    {
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $this->apiUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query([
                'name' => 'Test User',
                'email' => 'test@example.com',
                'phone' => '08123456789',
                'service' => 'wedding',
                'date' => '2026-08-01',
                'message' => 'Test booking'
            ]),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/x-www-form-urlencoded'
            ]
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            $this->markTestSkipped('Cannot connect to localhost: ' . $error);
            return;
        }

        $this->assertEquals(200, $httpCode, 'API harus merespon dengan HTTP 200');
        $this->assertJson($response, 'Response harus berupa JSON');

        $data = json_decode($response, true);
        $this->assertIsArray($data, 'Response harus berupa array JSON');
    }
}
