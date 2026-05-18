<?php include 'admin-header.php'; ?>

<?php
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM resumes WHERE id='$id'");
}
?>

<div class="top">
    <div>
        <h1>Manage Resumes</h1>
        <p>View and delete created resumes.</p>
    </div>
</div>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Template</th>
        <th>Email</th>
        <th>Created</th>
        <th>Action</th>
    </tr>

    <?php
    $q = mysqli_query($conn, "SELECT * FROM resumes ORDER BY id DESC");
    while($row = mysqli_fetch_assoc($q)){
    ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['full_name']; ?></td>
        <td><?php echo $row['template_slug']; ?></td>
        <td><?php echo $row['email']; ?></td>
        <td><?php echo $row['created_at']; ?></td>
        <td>
            <a class="btn delete" href="resumes.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this resume?')">Delete</a>
        </td>
    </tr>
    <?php } ?>
</table>

<?php include 'admin-footer.php'; ?>
