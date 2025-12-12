<?php
include_once('header.php');
include_once('validation.php');

if ($user_role == 'organizer') {
    include_once('nav-admin.php');
} else {
    header('location: logout.php');
    exit;
}

// 1. Fetch RSVP summary grouped by event and status
$sql = "SELECT 
            e.event_name,
            r.rvstatus,
            COUNT(*) AS total
        FROM rsvps r
        JOIN events e ON r.event_id = e.event_id
        GROUP BY r.event_id, r.rvstatus
        ORDER BY e.event_name";

$result = mysqli_query($db, $sql);

$data = [];

while ($row = mysqli_fetch_assoc($result)) {
    $event = $row['event_name'];
    $status = $row['rvstatus'];
    $count = $row['total'];

    if (!isset($data[$event])) {
        $data[$event] = ['attend' => 0, 'maybe' => 0, 'decline' => 0];
    }

    $data[$event][$status] = $count;
}

// 2. Fetch detailed RSVP data with guest relation
$detailsSql = "SELECT 
                    e.event_name,
                    u.name AS attendee_name,
                    r.rvstatus,
                    r.guest_relation
                FROM rsvps r
                JOIN events e ON r.event_id = e.event_id
                JOIN users u ON r.attendee_id = u.id
                ORDER BY e.event_name, u.name";

$detailsResult = mysqli_query($db, $detailsSql);

$eventWise = [];

while ($row = mysqli_fetch_assoc($detailsResult)) {
    $eventName = $row['event_name'];
    $eventWise[$eventName][] = $row;
}
?>

<div class="container mt-5">
    <div class="row">
        <figure class="text-center mb-5 mt-5">
            <blockquote class="blockquote">
                <h1 class="display-6 fw-bold text-muted">
                    <span class="text-dark"> View RSVP</span>
                </h1>
            </blockquote>
        </figure>

        <!-- RSVP Summary Table -->
        <h3 class="mb-3">RSVP Summary</h3>
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Event Name</th>
                    <th>Attend</th>
                    <th>Maybe</th>
                    <th>Decline</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data as $eventName => $statuses): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($eventName); ?></td>
                        <td><?php echo $statuses['attend']; ?></td>
                        <td><?php echo $statuses['maybe']; ?></td>
                        <td><?php echo $statuses['decline']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- RSVP Detail Table -->
        <h3 class="mt-5 mb-3">RSVP Details</h3>

        <?php foreach ($eventWise as $event => $attendees): ?>
            <h5 class="mt-4 text-primary"><?php echo htmlspecialchars($event); ?></h5>
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>Attendee Name</th>
                        <th>Status</th>
                        <th>Guest Relation</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($attendees as $row): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['attendee_name']); ?></td>
                            <td><?php echo ucfirst($row['rvstatus']); ?></td>
                            <td><?php echo !empty($row['guest_relation']) ? htmlspecialchars($row['guest_relation']) : 'N/A'; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endforeach; ?>
    </div>
</div>

<?php include_once('footer.php'); ?>
