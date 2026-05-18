<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>
<?php include 'includes/templates-data.php'; ?>

<section class="page-head">
    <div class="container">
        <h1>Choose Resume Template</h1>
        <p>Filter ATS or normal templates and start building your resume.</p>
        <div class="filter-buttons">
            <button onclick="filterTemplates('all')" class="active">All</button>
            <button onclick="filterTemplates('ATS')">ATS</button>
            <button onclick="filterTemplates('Normal')">Normal</button>
        </div>
    </div>
</section>

<section class="container section">
    <div class="template-grid">
        <?php foreach($templates as $t){ ?>
            <div class="template-card filter-card" data-type="<?php echo $t['type']; ?>">
                <div class="template-thumb <?php echo $t['type']=='ATS'?'ats':'normal'; ?>">
                    <div class="mini-paper">
                        <b><?php echo $t['name']; ?></b>
                        <span></span><span></span><span></span><span></span>
                    </div>
                </div>
                <div class="template-content">
                    <span class="type"><?php echo $t['type']; ?></span>
                    <h3><?php echo $t['name']; ?></h3>
                    <p><?php echo $t['desc']; ?></p>
                    <a href="builder.php?template=<?php echo $t['slug']; ?>">Use Template</a>
                </div>
            </div>
        <?php } ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
