<?php include_once('header.php'); ?>
<?php include_once('validation.php'); ?>
<?php
if ($user_role == 'attende') {
    include_once('nav-user.php'); 
} else {
    header('location: logout.php');
    exit;
}

// Handle search keyword
$keyword = '';
if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $keyword = $db->real_escape_string(trim($_GET['search']));
}
?>

<div class="container mt-5 card py-3 my-3">
    <h2 class="text-center mb-4">All Events</h2>

    <!-- Search form -->
    <form method="GET" class="mb-4">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Search events by name..." value="<?= htmlspecialchars($keyword) ?>">
            <button class="btn btn-primary" type="submit">Search</button>
            <?php if ($keyword !== ''): ?>
                <a href="view_events.php" class="btn btn-secondary">Reset</a>
            <?php endif; ?>
        </div>
    </form>

    <div class="row">
        <?php
        // Prepare SQL with or without search filter
        if ($keyword !== '') {
            $sql = "SELECT e.*, l.location_name 
                    FROM events e 
                    JOIN locations l ON e.location_id = l.location_id 
                    WHERE e.event_name LIKE '%$keyword%' 
                    ORDER BY e.created_at DESC";
        } else {
            $sql = "SELECT e.*, l.location_name 
                    FROM events e 
                    JOIN locations l ON e.location_id = l.location_id 
                    ORDER BY e.created_at DESC";
        }

        $res = $db->query($sql);

        if ($res && $res->num_rows > 0) {
            while ($row = $res->fetch_assoc()) {
                $image = htmlspecialchars($row['image_url']);
                $event_name = htmlspecialchars($row['event_name']);
                $location_name = htmlspecialchars($row['location_name']);
                $event_id = $row['event_id'];
                $status = strtolower($row['status']);

                // Badge color
                $badgeClass = 'secondary';
                if ($status == 'upcoming') {
                    $badgeClass = 'info';
                } elseif ($status == 'cancelled') {
                    $badgeClass = 'danger';
                } elseif ($status == 'completed') {
                    $badgeClass = 'success';
                }
        ?>

        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow">
                <div class="position-relative">
                    <img src="<?= $image ?>" class="card-img-top" alt="Event Image" style="height: 200px; object-fit: cover;">
                    <span class="badge bg-<?= $badgeClass ?> position-absolute top-0 start-0 m-2 p-2 rounded">
                        <?= ucfirst($status) ?>
                    </span>
                </div>
                <div class="card-body">
                    <h5 class="card-title"><?= $event_name ?></h5>
                    <p class="card-text text-muted"><strong>Location:</strong> <?= $location_name ?></p>
                    <a href="view_event_details.php?event_id=<?= $event_id ?>" class="btn btn-primary">View Details</a>
                </div>
            </div>
        </div>

        <?php
            }
        } else {
            echo "<div class='col-12 text-center text-danger'>No events found.</div>";
        }
        ?>
    </div>
</div>

<?php include_once('footer.php'); ?>
