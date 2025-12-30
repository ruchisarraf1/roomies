<?php   
session_start();
include '../includes/db_connect.php';

//  Check admin authentication
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../admin_login.php?msg=Please+login+first&type=error");
    exit;
}

$admin_id = $_SESSION['admin_id']; //  store admin id

//  Get action and booking id
$action     = $_GET['action'] ?? '';
$booking_id = $_GET['id'] ?? '';

if (empty($booking_id) || empty($action)) {
    header("Location: bookings.php?msg=Invalid+request&type=error");
    exit;
}

//  Map actions to statuses
$status_map = [
    'approve' => 'Approved',
    'reject'  => 'Rejected',
    'delete'  => 'Deleted'
];

if (!array_key_exists($action, $status_map)) {
    header("Location: bookings.php?msg=Invalid+action&type=error");
    exit;
}

$new_status = $status_map[$action];

//  Detect user column (to show correct name)
$columns = ['name', 'fullname', 'username'];
$user_col = null;
$result = $conn->query("SHOW COLUMNS FROM users");
while ($row = $result->fetch_assoc()) {
    if (in_array($row['Field'], $columns)) {
        $user_col = $row['Field'];
        break;
    }
}
if (!$user_col) $user_col = 'id'; // fallback

//  Get booking details
$query = $conn->prepare("SELECT b.*, u.$user_col AS user_name, u.id AS user_id 
                         FROM bookings b 
                         JOIN users u ON b.user_id = u.id 
                         WHERE b.id = ?");
$query->bind_param("i", $booking_id);
$query->execute();
$booking = $query->get_result()->fetch_assoc();

if (!$booking) {
    header("Location: bookings.php?msg=Booking+not+found&type=error");
    exit;
}

$user_id = $booking['user_id'];
$item_name = $booking['item_name'] ?? 'Room/Hostel';
$user_name = $booking['user_name'] ?? 'User';

//  Handle DELETE separately
if ($action === 'delete') {
    $del = $conn->prepare("DELETE FROM bookings WHERE id = ?");
    $del->bind_param("i", $booking_id);

    if ($del->execute()) {

        //  User notification ()
        $msg_user = " Your booking for '$item_name' has been deleted by admin.";
        $type_user = 'danger';
        $note_user = $conn->prepare("
            INSERT INTO notifications (user_id, message, type, user_type, created_at) 
            VALUES (?, ?, ?, 'user', NOW())
        ");
        $note_user->bind_param("iss", $user_id, $msg_user, $type_user);
        $note_user->execute();

        //  Admin notification (ℹ)
        $msg_admin = "Booking for '$item_name' by '$user_name' was deleted by admin.";
        $type_admin = 'info';
        $note_admin = $conn->prepare("
            INSERT INTO notifications (user_id, message, type, user_type, created_at) 
            VALUES (?, ?, ?, 'admin', NOW())
        ");
        $note_admin->bind_param("iss", $admin_id, $msg_admin, $type_admin);
        $note_admin->execute();

        header("Location: bookings.php?msg=Booking+deleted+successfully&type=success");
        exit;
    } else {
        header("Location: bookings.php?msg=Failed+to+delete+booking&type=error");
        exit;
    }
}

//  Update booking status (approve/reject)
$update = $conn->prepare("UPDATE bookings SET status = ? WHERE id = ?");
$update->bind_param("si", $new_status, $booking_id);

if ($update->execute()) {

    // 🔔 Notify user
    if ($action === 'approve') {
        $msg_user = "✅ Your booking for '$item_name' has been Approved.";
        $type_user = 'success';
    } elseif ($action === 'reject') {
        $msg_user = "⚠️ Your booking for '$item_name' has been Rejected.";
        $type_user = 'warning';
    }

    $notify_user = $conn->prepare("
        INSERT INTO notifications (user_id, message, type, user_type, created_at) 
        VALUES (?, ?, ?, 'user', NOW())
    ");
    $notify_user->bind_param("iss", $user_id, $msg_user, $type_user);
    $notify_user->execute();

    //  Notify admin (with icons)
    if ($action === 'approve') {
        $msg_admin = "✅ Booking for '$item_name' by '$user_name' was approved by admin.";
    } else {
        $msg_admin = "⚠️ Booking for '$item_name' by '$user_name' was rejected by admin.";
    }
    $type_admin = 'info';
    $notify_admin = $conn->prepare("
        INSERT INTO notifications (user_id, message, type, user_type, created_at) 
        VALUES (?, ?, ?, 'admin', NOW())
    ");
    $notify_admin->bind_param("iss", $admin_id, $msg_admin, $type_admin);
    $notify_admin->execute();

    header("Location: bookings.php?msg=Booking+$new_status+successfully&type=success");
} else {
    header("Location: bookings.php?msg=Failed+to+update+status&type=error");
}
exit;
?>
