<?php include 'admin-header.php'; ?>
<?php include '../includes/templates-data.php'; ?>

<div class="top">
    <div>
        <h1>Templates</h1>
        <p>All available ATS and Normal templates.</p>
    </div>
</div>

<table>
    <tr>
        <th>#</th>
        <th>Template Name</th>
        <th>Type</th>
        <th>Slug</th>
    </tr>

    <?php $i=1; foreach($templates as $t){ ?>
    <tr>
        <td><?php echo $i++; ?></td>
        <td><?php echo $t['name']; ?></td>
        <td><?php echo $t['type']; ?></td>
        <td><?php echo $t['slug']; ?></td>
    </tr>
    <?php } ?>
</table>

<?php include 'admin-footer.php'; ?>
