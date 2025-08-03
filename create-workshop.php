 <?php
        require 'database.php';

        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['error' => 'Method not allowed']);
            exit;
        }

        $data = json_decode(file_get_contents('php://input'), true);

        // Validate input
        $required = ['title', 'description', 'price', 'date', 'time', 'duration', 'seats', 'location', 'image'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                http_response_code(400);
                echo json_encode(['error' => "Field $field is required"]);
                exit;
            }
        }

        try {
            $stmt = $pdo->prepare("INSERT INTO workshops (title, description, price, date, time, duration, seats, location, image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $data['title'],
                $data['description'],
                $data['price'],
                $data['date'],
                $data['time'],
                $data['duration'],
                $data['seats'],
                $data['location'],
                $data['image']
            ]);

            $workshopId = $pdo->lastInsertId();
            echo json_encode(['success' => true, 'workshopId' => $workshopId]);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
        }
        ?>