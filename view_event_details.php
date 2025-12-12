<?php include_once('header.php'); ?>
<?php include_once('validation.php'); ?>
<?php
if ($user_role == 'attende') {
    include_once('nav-user.php'); 
} else {
    header('location: logout.php');
    exit;
}
?>

<div class="container mt-5 card py-4 px-4 my-3">
    <div class="row">
        <h2 class="text-center mb-4">Event Details</h2>

        <?php
        $event_id = $_GET['event_id'];

        // Handle RSVP Submission
        if (isset($_POST['submit_rsvp'])) {
            $rsvp_status = $_POST['rsvp_status'];
            $guest_name = isset($_POST['guest_name']) ? trim($_POST['guest_name']) : null;
            $guest_relation = isset($_POST['guest_relation']) ? trim($_POST['guest_relation']) : null;

            // Insert or Update RSVP
            $check = $db->query("SELECT * FROM rsvps WHERE event_id='$event_id' AND attendee_id='$user_id'");
            if ($check->num_rows > 0) {
                $db->query("UPDATE rsvps SET rvstatus='$rsvp_status', guest_name='$guest_name', guest_relation='$guest_relation', response_time=NOW() WHERE event_id='$event_id' AND attendee_id='$user_id'");
            } else {
                $db->query("INSERT INTO rsvps (event_id, attendee_id, rvstatus, guest_name, guest_relation) VALUES ('$event_id', '$user_id', '$rsvp_status', '$guest_name', '$guest_relation')");
            }

            echo "<div class='alert alert-success'>Your RSVP response has been saved.</div>";
        }

        // Fetch Event Details
        $res = $db->query("SELECT e.*, l.location_name FROM events e JOIN locations l ON e.location_id = l.location_id WHERE e.event_id = '$event_id'");
        if ($res->num_rows > 0) {
            $row = $res->fetch_assoc();
            $image = htmlspecialchars($row['image_url']);
            $event_name = htmlspecialchars($row['event_name']);
            $location_name = htmlspecialchars($row['location_name']);
            $event_date = $row['event_date'];
            $start_time = $row['start_time'];
            $end_time = $row['end_time'];
            $category = $row['category'];
            $description = $row['description'];
            $status = $row['status'];

            // RSVP status
            $rsvp_status = '';
            $guest_name = '';
            $guest_relation = '';
            $rsvp_check = $db->query("SELECT * FROM rsvps WHERE event_id='$event_id' AND attendee_id='$user_id'");
            if ($rsvp_check->num_rows > 0) {
                $rsvp_data = $rsvp_check->fetch_assoc();
                $rsvp_status = $rsvp_data['rvstatus'];
                $guest_name = $rsvp_data['guest_name'];
                $guest_relation = $rsvp_data['guest_relation'];
            }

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

        <div class="row">
            <div class="col-md-7">
                <h2 class="mb-3"><?= $event_name ?></h2>
                <p><strong>Date:</strong> <?= date("d M Y", strtotime($event_date)) ?></p>
                <p><strong>Time:</strong> <?= date("h:i A", strtotime($start_time)) ?> -
                    <?= date("h:i A", strtotime($end_time)) ?></p>
                <p><strong>Location:</strong> <?= $location_name ?></p>
                <p><strong>Category:</strong> <?= $category ?></p>
                <p><strong>Status:</strong> <span class="badge bg-<?= $badgeClass ?>"><?= ucfirst($status) ?></span></p>
                <p><strong>Description:</strong></p>
                <p><?= nl2br(htmlspecialchars($description)) ?></p>

                <!-- RSVP Form -->
                <?php if ($status == 'upcoming') { ?>
                <form action="" method="POST" class="mt-4">
                    <h5>Your RSVP Response:</h5>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="rsvp_status" id="attend" value="attend"
                            <?= $rsvp_status == 'attend' ? 'checked' : '' ?> required>
                        <label class="form-check-label" for="attend">Attend</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="rsvp_status" id="maybe" value="maybe"
                            <?= $rsvp_status == 'maybe' ? 'checked' : '' ?> required>
                        <label class="form-check-label" for="maybe">Maybe</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="rsvp_status" id="decline" value="decline"
                            <?= $rsvp_status == 'decline' ? 'checked' : '' ?> required>
                        <label class="form-check-label" for="decline">Decline</label>
                    </div>

                    <!-- Guest Info (shown only if RSVP is Attend) -->
                    <div id="guest-fields" class="mt-3" style="display: <?= $rsvp_status == 'attend' ? 'block' : 'none' ?>;">
                        <div class="mb-3">
                            <label for="guest_name" class="form-label">Guest Name</label>
                            <input type="text" class="form-control" id="guest_name" name="guest_name" value="<?= htmlspecialchars($guest_name) ?>">
                        </div>
                        <div class="mb-3">
                            <label for="guest_relation" class="form-label">Guest Relation</label>
                            <select class="form-select" name="guest_relation" id="guest_relation">
                                <option value="">-- Select Relation --</option>
                                <option value="Husband" <?= $guest_relation == 'Husband' ? 'selected' : '' ?>>Husband</option>
                                <option value="Wife" <?= $guest_relation == 'Wife' ? 'selected' : '' ?>>Wife</option>
                                <option value="Mother" <?= $guest_relation == 'Mother' ? 'selected' : '' ?>>Mother</option>
                                <option value="Father" <?= $guest_relation == 'Father' ? 'selected' : '' ?>>Father</option>
                                <option value="Brother" <?= $guest_relation == 'Brother' ? 'selected' : '' ?>>Brother</option>
                                <option value="Other" <?= $guest_relation == 'Other' ? 'selected' : '' ?>>Other</option>
                            </select>
                        </div>
                    </div>

                    <button type="submit" name="submit_rsvp" class="btn btn-primary mt-2">Submit Response</button>
                </form>

                <script>
                document.querySelectorAll('input[name="rsvp_status"]').forEach((el) => {
                    el.addEventListener('change', () => {
                        const guestFields = document.getElementById('guest-fields');
                        guestFields.style.display = el.value === 'attend' ? 'block' : 'none';
                    });
                });
                </script>

                <?php } else { ?>
                <div class="alert alert-warning mt-4">
                    RSVP is closed for this event as it is marked <strong><?= ucfirst($status) ?></strong>.
                </div>
                <?php } ?>
            </div>

            <div class="col-md-5">
                <img src="<?= $image ?>" class="img-fluid rounded shadow" alt="Event Image"
                    style="max-height: 400px; object-fit: cover; width: 100%;">
            </div>
        </div>

        <?php
        } else {
            echo "<div class='text-center text-danger'>No event found with the given ID.</div>";
        }
        ?>
    </div>
</div>

<?php include_once('footer.php'); ?>
