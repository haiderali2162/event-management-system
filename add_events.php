<?php include_once('header.php'); ?>
<?php include_once('validation.php'); ?>

<?php
if ($user_role == 'organizer') {
    include_once('nav-admin.php');
} else {
    header('location: logout.php');
}
?>

<div class="container mt-5">
    <figure class="text-center mb-5 mt-5">
        <blockquote class="blockquote">
            <h1 class="display-6 fw-bold text-muted mt-3">
                <span class="text-dark mt-5">Manage Events</span>
            </h1>
        </blockquote>
    </figure>

    <div class="row">
        <div class="col-md-12">
            <div class="card mb-4">
                <div class="card-body">
                    <?php
                    if (isset($_GET['edit'])) {
                        $edit_id = $_GET['edit'];
                        $edit = $db->query("SELECT * FROM events WHERE event_id = '$edit_id'");
                        if ($edit->num_rows > 0) {
                            $event = $edit->fetch_assoc();
                    ?>
                            <form method="post" enctype="multipart/form-data">
                                <input type="hidden" name="edit_id" value="<?= $event['event_id']; ?>">
                                <input type="hidden" name="old_image" value="<?= $event['image_url']; ?>">

                                <div class="form-floating mb-3">
                                    <input type="text" name="event_name" class="form-control" value="<?= $event['event_name'] ?? ''; ?>" required>
                                    <label>Event Name</label>
                                </div>
                                <div class="form-floating mb-3">
                                    <input type="date" name="event_date" class="form-control" value="<?= $event['event_date'] ?? ''; ?>" required>
                                    <label>Event Date</label>
                                </div>
                                <div class="form-floating mb-3">
                                    <input type="time" name="start_time" class="form-control" value="<?= $event['start_time'] ?? ''; ?>" required>
                                    <label>Start Time</label>
                                </div>
                                <div class="form-floating mb-3">
                                    <input type="time" name="end_time" class="form-control" value="<?= $event['end_time'] ?? ''; ?>" required>
                                    <label>End Time</label>
                                </div>
                                <div class="form-floating mb-3">
                                    <input type="text" name="category" class="form-control" value="<?= $event['category'] ?? ''; ?>" required>
                                    <label>Category</label>
                                </div>
                                <div class="form-floating mb-3">
                                    <textarea name="description" class="form-control" required><?= $event['description'] ?? ''; ?></textarea>
                                    <label>Description</label>
                                </div>
                                <div class="form-floating mb-3">
                                    <input type="file" name="image_url" class="form-control">
                                    <label>Upload New Image (optional)</label>
                                </div>
                                <p>Current Image: <strong><?= $event['image_url']; ?></strong></p>
                                <div class="form-floating mb-3">
                                    <input type="number" name="capacity" class="form-control" value="<?= $event['capacity'] ?? ''; ?>" required>
                                    <label>Capacity</label>
                                </div>
                                <div class="form-floating mb-3">
                                    <select name="location_id" class="form-select" required>
                                        <option value="">Select Location</option>
                                        <?php
                                        $locs = $db->query("SELECT * FROM locations");
                                        while ($loc = $locs->fetch_assoc()) {
                                            $selected = ($event['location_id'] == $loc['location_id']) ? 'selected' : '';
                                            echo "<option value='{$loc['location_id']}' $selected>{$loc['location_name']}</option>";
                                        }
                                        ?>
                                    </select>
                                    <label>Location</label>
                                </div>
                                <button type="submit" name="update_event" class="btn btn-success">Update Event</button>
                            </form>
                    <?php
                        }
                    } else {
                    ?>
                        <form method="post" enctype="multipart/form-data">
                            <div class="form-floating mb-3">
                                <input type="text" name="event_name" class="form-control" required>
                                <label>Event Name</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="date" name="event_date" class="form-control" required>
                                <label>Event Date</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="time" name="start_time" class="form-control" required>
                                <label>Start Time</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="time" name="end_time" class="form-control" required>
                                <label>End Time</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="text" name="category" class="form-control" required>
                                <label>Category</label>
                            </div>
                            <div class="form-floating mb-3">
                                <textarea name="description" class="form-control" required></textarea>
                                <label>Description</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="file" name="image_url" class="form-control" required>
                                <label>Upload Image</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="number" name="capacity" class="form-control" required>
                                <label>Capacity</label>
                            </div>
                            <div class="form-floating mb-3">
                                <select name="location_id" class="form-select" required>
                                    <option value="">Select Location</option>
                                    <?php
                                    $locs = $db->query("SELECT * FROM locations");
                                    while ($loc = $locs->fetch_assoc()) {
                                        echo "<option value='{$loc['location_id']}'>{$loc['location_name']}</option>";
                                    }
                                    ?>
                                </select>
                                <label>Location</label>
                            </div>
                            <button type="submit" name="add_event" class="btn btn-primary">Add Event</button>
                        </form>
                    <?php } ?>
                </div>
            </div>

            <?php
            if (isset($_POST['add_event'])) {
                $image_name = '';
                if (!empty($_FILES['image_url']['name'])) {
                    $image_name = "uploads/" . time() . "_" . basename($_FILES['image_url']['name']);
                    move_uploaded_file($_FILES['image_url']['tmp_name'], $image_name);
                }

                $stmt = $db->prepare("INSERT INTO events (organizer_id, location_id, event_name, event_date, start_time, end_time, category, description, image_url, capacity) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("iisssssssi", $user_id, $_POST['location_id'], $_POST['event_name'], $_POST['event_date'], $_POST['start_time'], $_POST['end_time'], $_POST['category'], $_POST['description'], $image_name, $_POST['capacity']);
                echo $stmt->execute() ? "<div class='alert alert-success'>Event added successfully</div>" : "<div class='alert alert-danger'>Error: {$stmt->error}</div>";
                $stmt->close();
            }

            if (isset($_POST['update_event'])) {
                $image_name = $_POST['old_image'];
                if (!empty($_FILES['image_url']['name'])) {
                    $image_name = "uploads/" . time() . "_" . basename($_FILES['image_url']['name']);
                    move_uploaded_file($_FILES['image_url']['tmp_name'], $image_name);
                }

                $stmt = $db->prepare("UPDATE events SET location_id=?, event_name=?, event_date=?, start_time=?, end_time=?, category=?, description=?, image_url=?, capacity=? WHERE event_id=?");
                $stmt->bind_param("issssssssi", $_POST['location_id'], $_POST['event_name'], $_POST['event_date'], $_POST['start_time'], $_POST['end_time'], $_POST['category'], $_POST['description'], $image_name, $_POST['capacity'], $_POST['edit_id']);
                echo $stmt->execute() ? "<div class='alert alert-success'>Event updated successfully</div>" : "<div class='alert alert-danger'>Error: {$stmt->error}</div>";
                $stmt->close();
            }

            if (isset($_GET['delete'])) {
                $delete_id = $_GET['delete'];
                $db->query("DELETE FROM events WHERE event_id = '$delete_id'");
                echo "<script>window.location.href='add_events.php';</script>";
            }
            ?>

            <div class="card">
                <div class="card-body">
                    <h5 class="mb-3">All Events</h5>
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Event Name</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Category</th>
                                <th>Location</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                           $res = $db->query("SELECT*FROM events
                                    JOIN locations ON events.location_id=locations.location_id");

                            if ($res->num_rows > 0) {
                                $i = 1;
                                while ($row = $res->fetch_assoc()) {
                                    $imageFilename = $row['image_url'];
                                    echo "<tr>
                                            <td>{$i}</td>
                                            <td>{$row['event_name']}</td>
                                            <td>{$row['event_date']}</td>
                                            <td>{$row['start_time']} - {$row['end_time']}</td>
                                            <td>{$row['category']}</td>
                                            <td>{$row['location_name']}</td>
                                             <td><img src='" . ($imageFilename) . "' alt='Location Image' width='100' height='100' style='object-fit: cover; border-radius: 6px;'></td>
                                            <td>
                                                <a href='add_events.php?edit={$row['event_id']}' class='btn btn-sm btn-primary'>Edit</a>
                                                <a href='add_events.php?delete={$row['event_id']}' class='btn btn-sm btn-danger' onclick=\"return confirm('Are you sure to delete?')\">Delete</a>
                                            </td>
                                          </tr>";
                                    $i++;
                                }
                            } else {
                                echo "<tr><td colspan='7' class='text-center'>No events found.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>
<?php include_once('footer.php'); ?>