<?php
include('header.php');
include('config.php');

// Get current role data
if (!isset($_GET['up_id']) || !is_numeric($_GET['up_id'])) {
    echo "<script>alert('No role selected'); window.location.href='addrole.php';</script>";
    exit;
}

$id = intval($_GET['up_id']);
$query = "SELECT * FROM role WHERE id = $id";
$result = mysqli_query($connect, $query);
$role = mysqli_fetch_assoc($result);

if (!$role) {
    echo "<script>alert('Role not found'); window.location.href='addrole.php';</script>";
    exit;
}

// Handle update
if (isset($_POST['update'])) {
    $username = $_POST['name'];
    $Update  = "UPDATE role SET name = '$username' WHERE id = $id";
    $execute = mysqli_query($connect, $Update);
    if ($execute) {
        echo "<script>alert('Role Updated!'); window.location.href='addrole.php';</script>";
        exit;
    } else {
        echo "<script>alert('Update Failed: " . mysqli_error($connect) . "');</script>";
    }
}
?>

<div class="content">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="title">Update Role</h5>
                </div>
                <div class="card-body">
                    <form method="post">
                        <div class="row">
                            <div class="col-md-12 pr-md-1">
                                <div class="form-group">
                                    <label>Role Name</label>
                                    <input type="text" class="form-control" placeholder="update" name="name" value="<?= htmlspecialchars($role['name']) ?>" required>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <button type="submit" class="btn btn-fill btn-primary" name="update">UPDATE</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-user">
                <div class="card-body">
                    <p class="card-text">
                    <div class="author">
                        <div class="block block-one"></div>
                        <div class="block block-two"></div>
                        <div class="block block-three"></div>
                        <div class="block block-four"></div>
                        <a href="javascript:void(0)">
                            <h5 class="title">MUHAMMAD JAWAD HUSSAIN</h5>
                        </a>
                        <p class="description">
                            Ceo/Co-Founder
                        </p>
                    </div>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('footer.php') ?>
