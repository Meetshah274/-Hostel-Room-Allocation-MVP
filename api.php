<?php
// api.php - single endpoint for simple MVP
header('Content-Type: application/json; charset=utf-8');
require_once 'db.php';
$action = $_REQUEST['action'] ?? '';

function json($data)
{
    echo json_encode($data);
    exit;
}

switch ($action) {
    case 'add_room':
        $block = $_POST['block'] ?? '';
        $room_no = $_POST['room_no'] ?? '';
        $capacity = intval($_POST['capacity'] ?? 1);
        if (!$block || !$room_no) json(['error' => 'Missing fields']);
        $stmt = $pdo->prepare('INSERT INTO rooms (block,room_no,capacity) VALUES (?,?,?)');
        $stmt->execute([$block, $room_no, $capacity]);
        json(['ok' => true]);
        break;

    case 'list_rooms':
        $rows = $pdo->query('SELECT * FROM rooms ORDER BY block,room_no')->fetchAll();
        json($rows);
        break;

    case 'add_student':
        $name = $_POST['name'] ?? '';
        $roll = $_POST['roll'] ?? '';
        $email = $_POST['email'] ?? '';
        $phone = $_POST['phone'] ?? '';
        if (!$name || !$roll) json(['error' => 'Missing fields']);
        $stmt = $pdo->prepare('INSERT INTO students (name,roll,email,phone) VALUES (?,?,?,?)');
        $stmt->execute([$name, $roll, $email, $phone]);
        json(['ok' => true, 'id' => $pdo->lastInsertId()]);
        break;

    case 'list_students':
        $rows = $pdo->query('SELECT s.*, a.room_id FROM students s LEFT JOIN allocations a ON s.id=a.student_id AND a.active=1')->fetchAll();
        json($rows);
        break;

    case 'allocate':
        // allocate student to room (simple check capacity)
        $student_id = intval($_POST['student_id'] ?? 0);
        $room_id = intval($_POST['room_id'] ?? 0);
        if (!$student_id || !$room_id) json(['error' => 'Missing fields']);

        // check if student already has active allocation
        $stmt = $pdo->prepare('SELECT * FROM allocations WHERE student_id=? AND active=1');
        $stmt->execute([$student_id]);
        if ($stmt->fetch()) json(['error' => 'Student already allocated (deallocate first)']);

        // check room capacity
        $stmt = $pdo->prepare('SELECT capacity,occupied FROM rooms WHERE id=?');
        $stmt->execute([$room_id]);
        $room = $stmt->fetch();
        if (!$room) json(['error' => 'Room not found']);
        if ($room['occupied'] >= $room['capacity']) json(['error' => 'No vacancy']);

        // allocate
        $pdo->beginTransaction();
        $pdo->prepare('INSERT INTO allocations (student_id,room_id) VALUES (?,?)')->execute([$student_id, $room_id]);
        $pdo->prepare('UPDATE rooms SET occupied=occupied+1 WHERE id=?')->execute([$room_id]);
        $pdo->commit();
        json(['ok' => true]);
        break;

    case 'deallocate':
        $alloc_id = intval($_POST['alloc_id'] ?? 0);
        if (!$alloc_id) json(['error' => 'Missing']);
        $stmt = $pdo->prepare('SELECT * FROM allocations WHERE id=? AND active=1');
        $stmt->execute([$alloc_id]);
        $a = $stmt->fetch();
        if (!$a) json(['error' => 'Allocation not found']);
        $pdo->beginTransaction();
        $pdo->prepare('UPDATE allocations SET active=0 WHERE id=?')->execute([$alloc_id]);
        $pdo->prepare('UPDATE rooms SET occupied=occupied-1 WHERE id=?')->execute([$a['room_id']]);
        $pdo->commit();
        json(['ok' => true]);
        break;

    case 'request_change':
        $student_id = intval($_POST['student_id'] ?? 0);
        $to_room = intval($_POST['to_room'] ?? 0);
        $reason = $_POST['reason'] ?? '';
        if (!$student_id || !$to_room) json(['error' => 'Missing fields']);
        $pdo->prepare('INSERT INTO change_requests (student_id, to_room, reason) VALUES (?,?,?)')->execute([$student_id, $to_room, $reason]);
        json(['ok' => true]);
        break;

    case 'list_change_requests':
        $rows = $pdo->query('SELECT cr.*, s.name, s.roll FROM change_requests cr JOIN students s ON cr.student_id=s.id ORDER BY requested_at DESC')->fetchAll();
        json($rows);
        break;

    case 'handle_change':
        // approve or reject
        $id = intval($_POST['id'] ?? 0);
        $action2 = $_POST['do'] ?? '';
        $notes = $_POST['notes'] ?? '';
        if (!$id || !$action2) json(['error' => 'Missing']);
        if ($action2 === 'approve') {
            // get request
            $req = $pdo->prepare('SELECT * FROM change_requests WHERE id=?')->execute([$id]);
            $req = $pdo->query('SELECT * FROM change_requests WHERE id=' . intval($id))->fetch();
            if (!$req) json(['error' => 'Not found']);
            // find student's current allocation
            $alloc = $pdo->prepare('SELECT * FROM allocations WHERE student_id=? AND active=1');
            $alloc->execute([$req['student_id']]);
            $a = $alloc->fetch();
            $to_room = intval($req['to_room']);
            // check vacancy
            $r = $pdo->prepare('SELECT capacity,occupied FROM rooms WHERE id=?');
            $r->execute([$to_room]);
            $rrow = $r->fetch();
            if (!$rrow) json(['error' => 'Target room not found']);
            if ($rrow['occupied'] >= $rrow['capacity']) json(['error' => 'Target no vacancy']);

            $pdo->beginTransaction();
            // deactivate old allocation if exists
            if ($a) {
                $pdo->prepare('UPDATE allocations SET active=0 WHERE id=?')->execute([$a['id']]);
                $pdo->prepare('UPDATE rooms SET occupied=occupied-1 WHERE id=?')->execute([$a['room_id']]);
            }
            // add new allocation
            $pdo->prepare('INSERT INTO allocations (student_id, room_id) VALUES (?,?)')->execute([$req['student_id'], $to_room]);
            $pdo->prepare('UPDATE rooms SET occupied=occupied+1 WHERE id=?')->execute([$to_room]);
            $pdo->prepare('UPDATE change_requests SET status="approved", handled_at=NOW(), handler_notes=? WHERE id=?')->execute([$notes, $id]);
            $pdo->commit();
            json(['ok' => true]);
        } else {
            $pdo->prepare('UPDATE change_requests SET status="rejected", handled_at=NOW(), handler_notes=? WHERE id=?')->execute([$notes, $id]);
            json(['ok' => true]);
        }
        break;

    case 'pay_fee':
        $student_id = intval($_POST['student_id'] ?? 0);
        $amt = floatval($_POST['amount'] ?? 0);
        $method = $_POST['method'] ?? '';
        if (!$student_id || $amt <= 0) json(['error' => 'Missing']);
        $pdo->prepare('INSERT INTO payments (student_id,amount,method,notes) VALUES (?,?,?,?)')->execute([$student_id, $amt, $method, $_POST['notes'] ?? '']);
        json(['ok' => true]);
        break;

    case 'reports':
        // basic occupancy report
        $rooms = $pdo->query('SELECT block, COUNT(*) total_rooms, SUM(capacity) total_capacity, SUM(occupied) total_occupied FROM rooms GROUP BY block')->fetchAll();
        $students = $pdo->query('SELECT COUNT(*) as total_students FROM students')->fetchAll();
        json(['rooms' => $rooms, 'students' => $students]);
        break;

    default:
        json(['error' => 'Unknown action']);
}
