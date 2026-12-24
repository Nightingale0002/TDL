<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

function respond(array $payload, int $statusCode = 200): never
{
    http_response_code($statusCode);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

function requireId(): int
{
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    if ($id === false || $id === null || $id < 1) {
        respond(['success' => false, 'message' => 'Een geldig ID is verplicht.'], 400);
    }

    return $id;
}

try {
    $command = $_GET['cmd'] ?? '';
    $database = getDatabase();

    switch ($command) {
        case 'all':
            $statement = $database->query(
                'SELECT id, item, status, created_at FROM todos ORDER BY created_at DESC, id DESC'
            );
            respond(['success' => true, 'data' => $statement->fetchAll()]);

        case 'add':
            $item = trim((string) ($_GET['item'] ?? ''));

            if ($item === '' || mb_strlen($item) > 120) {
                respond(['success' => false, 'message' => 'Item moet 1 tot 120 tekens bevatten.'], 400);
            }

            $statement = $database->prepare(
                "INSERT INTO todos (item, status) VALUES (:item, 'NOT DONE')"
            );
            $statement->execute(['item' => $item]);
            $id = (int) $database->lastInsertId();

            $statement = $database->prepare(
                'SELECT id, item, status, created_at FROM todos WHERE id = :id'
            );
            $statement->execute(['id' => $id]);
            respond(['success' => true, 'message' => 'Item succesvol toegevoegd.', 'data' => $statement->fetch()], 201);

        case 'done':
            $id = requireId();
            $exists = $database->prepare('SELECT id FROM todos WHERE id = :id');
            $exists->execute(['id' => $id]);

            if (!$exists->fetch()) {
                respond(['success' => false, 'message' => 'To Do item niet gevonden.'], 404);
            }

            $statement = $database->prepare(
                "UPDATE todos SET status = 'DONE' WHERE id = :id"
            );
            $statement->execute(['id' => $id]);

            respond(['success' => true, 'message' => 'Item succesvol op DONE gezet.']);

        case 'remove':
            $id = requireId();
            $statement = $database->prepare('DELETE FROM todos WHERE id = :id');
            $statement->execute(['id' => $id]);

            if ($statement->rowCount() === 0) {
                respond(['success' => false, 'message' => 'To Do item niet gevonden.'], 404);
            }

            respond(['success' => true, 'message' => 'Item succesvol verwijderd.']);

        default:
            respond([
                'success' => false,
                'message' => 'Onbekend commando. Gebruik all, add, done of remove.',
            ], 400);
    }
} catch (PDOException $exception) {
    error_log($exception->getMessage());
    respond(['success' => false, 'message' => 'Databasefout. Controleer de databaseconfiguratie.'], 500);
} catch (Throwable $exception) {
    error_log($exception->getMessage());
    respond(['success' => false, 'message' => 'Er is een onverwachte fout opgetreden.'], 500);
}
