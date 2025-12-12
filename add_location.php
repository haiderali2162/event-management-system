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
                <span class="text-dark mt-5">Manage Locations</span>
            </h1>
        </blockquote>
    </figure>

    <div class="row">
        <div class="col-md-12">
            <div class="card mb-4">
                <div class="card-body">
                    <?php
                    // Handle Edit Mode
                    if (isset($_GET['edit'])) {
                        $edit_id = $_GET['edit'];
                        $edit = $db->query("SELECT * FROM locations WHERE location_id = '$edit_id'");
                        if ($edit->num_rows > 0) {
                            $location = $edit->fetch_assoc();
                        ?>
                            <form action="" method="post">
                                <input type="hidden" name="edit_id" value="<?= $location['location_id']; ?>">
                                <div class="form-floating mb-3">
                                    <input type="text" name="location_name" class="form-control" value="<?= $location['location_name']; ?>" required>
                                    <label>Location Name</label>
                                </div>
                                <div class="form-floating mb-3">
                                    <input type="text" name="address" class="form-control" value="<?= $location['address']; ?>" required>
                                    <label>Address</label>
                                </div>
                                <div class="form-floating mb-3">
                                    <input type="text" name="city" class="form-control" value="<?= $location['city']; ?>" required>
                                    <label>City</label>
                                </div>
                                <div class="form-floating mb-3">
                                    <input type="text" name="state" class="form-control" value="<?= $location['state']; ?>" required>
                                    <label>State</label>
                                </div>
                                <div class="form-floating mb-3">
                                    <input type="text" name="zip_code" class="form-control" value="<?= $location['zip_code']; ?>" required>
                                    <label>Zip Code</label>
                                </div>
                                <button type="submit" name="update_location" class="btn btn-success">Update Location</button>
                            </form>
                        <?php
                        }
                    } else {
                        ?>
                        <form action="" method="post">
                            <div class="form-floating mb-3">
                                <input type="text" name="location_name" class="form-control" required>
                                <label>Location Name</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="text" name="address" class="form-control" required>
                                <label>Address</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="text" name="city" class="form-control" required>
                                <label>City</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="text" name="state" class="form-control" required>
                                <label>State</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="text" name="zip_code" class="form-control" required>
                                <label>Zip Code</label>
                            </div>
                            <button type="submit" name="add_location" class="btn btn-primary">Add Location</button>
                        </form>
                    <?php } ?>
                </div>
            </div>

            <?php
            // Handle Insert
            if (isset($_POST['add_location'])) {
                $stmt = $db->prepare("INSERT INTO locations (location_name, address, city, state, zip_code) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("sssss", $_POST['location_name'], $_POST['address'], $_POST['city'], $_POST['state'], $_POST['zip_code']);
                if ($stmt->execute()) {
                    echo "<div class='alert alert-success'>Location added successfully</div>";
                } else {
                    echo "<div class='alert alert-danger'>Error: " . $stmt->error . "</div>";
                }
                $stmt->close();
            }

            // Handle Update
            if (isset($_POST['update_location'])) {
                $stmt = $db->prepare("UPDATE locations SET location_name=?, address=?, city=?, state=?, zip_code=? WHERE location_id=?");
                $stmt->bind_param("sssssi", $_POST['location_name'], $_POST['address'], $_POST['city'], $_POST['state'], $_POST['zip_code'], $_POST['edit_id']);
                if ($stmt->execute()) {
                    echo "<div class='alert alert-success'>Location updated successfully</div>";
                } else {
                    echo "<div class='alert alert-danger'>Error: " . $stmt->error . "</div>";
                }
                $stmt->close();
            }

            // Handle Delete
            if (isset($_GET['delete'])) {
                $delete_id = $_GET['delete'];
                $db->query("DELETE FROM locations WHERE location_id = '$delete_id'");
                echo "<script>window.location.href='add_location.php';</script>";
            }
            ?>

            <div class="card">
                <div class="card-body">
                    <h5 class="mb-3">All Locations</h5>
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Address</th>
                                <th>City</th>
                                <th>State</th>
                                <th>Zip</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $res = $db->query("SELECT * FROM locations");
                            if ($res->num_rows > 0) {
                                $i = 1;
                                while ($row = $res->fetch_assoc()) {
                                    echo "<tr>
                                            <td>{$i}</td>
                                            <td>{$row['location_name']}</td>
                                            <td>{$row['address']}</td>
                                            <td>{$row['city']}</td>
                                            <td>{$row['state']}</td>
                                            <td>{$row['zip_code']}</td>
                                            <td>
                                                <a href='add_location.php?edit={$row['location_id']}' class='btn btn-sm btn-primary'>Edit</a>
                                                <a href='add_location.php?delete={$row['location_id']}' class='btn btn-sm btn-danger' onclick=\"return confirm('Are you sure to delete?')\">Delete</a>
                                            </td>
                                          </tr>";
                                    $i++;
                                }
                            } else {
                                echo "<tr><td colspan='7' class='text-center'>No locations found</td></tr>";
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
