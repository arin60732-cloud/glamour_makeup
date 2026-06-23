<!DOCTYPE html>
<html>
<head>
    <title>Test API Booking</title>
</head>
<body>
    <h2>Test API Booking</h2>
    <button onclick="testAPI()">Test Kirim Booking</button>
    <pre id="result"></pre>
    
    <script>
    async function testAPI() {
        const data = {
            name: 'Test User',
            phone: '08123456789',
            email: 'test@email.com',
            event_type: 'wedding',
            event_date: '2026-12-31',
            location: 'Jakarta',
            notes: 'Test booking from browser'
        };
        
        try {
            const response = await fetch('booking.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });
            const result = await response.json();
            document.getElementById('result').innerHTML = JSON.stringify(result, null, 2);
        } catch(error) {
            document.getElementById('result').innerHTML = 'Error: ' + error.message;
        }
    }
    </script>
</body>
</html>