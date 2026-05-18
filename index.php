<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>
<?php include 'includes/templates-data.php'; ?>

<section class="hero">
    <div class="container hero-grid">
        <div>
            <span class="badge">100% Free Resume Builder</span>
            <h1>Create a professional resume in minutes.</h1>
            <p>Select from 25+ ATS and modern resume templates, fill your details, preview instantly, and download after login.</p>
            <div class="hero-actions">
                <a href="templates.php" class="btn-primary">Choose Template</a>
                <a href="#how" class="btn-light">How it Works</a>
            </div>
        </div>
        <div class="hero-preview">
            <div class="fake-resume">
                <h2>Mangesh Yadav</h2>
                <p>Full Stack PHP Developer</p>
                <hr>
                <h4>Summary</h4>
                <p>Passionate developer building real-world web applications using PHP, MySQL and JavaScript.</p>
                <h4>Skills</h4>
                <div class="chips"><span>PHP</span><span>MySQL</span><span>JS</span></div>
            </div>
        </div>
    </div>
</section>

<section class="stats">
    <div class="container stat-grid">
        <div><h3>25+</h3><p>Templates</p></div>
        <div><h3>13</h3><p>ATS Templates</p></div>
        <div><h3>15</h3><p>Modern Templates</p></div>
        <div><h3>Free</h3><p>No Payment</p></div>
    </div>
</section>

<section class="container section">
    <div class="section-title">
        <h2>Popular Templates</h2>
        <a href="templates.php">View All</a>
    </div>
    <div class="template-grid">
        <?php foreach(array_slice($templates,0,8) as $t){ ?>
            <div class="template-card">
                <div class="template-thumb <?php echo $t['type']=='ATS'?'ats':'normal'; ?>">
                    <div class="mini-paper">
                        <b><?php echo $t['name']; ?></b>
                        <span></span><span></span><span></span>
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

<section id="how" class="how">
    <div class="container">
        <h2>How it works</h2>
        <div class="how-grid">
            <div><span>1</span><h3>Select Template</h3><p>Choose ATS or normal creative resume templates.</p></div>
            <div><span>2</span><h3>Fill Details</h3><p>Enter summary, skills, experience, education and projects.</p></div>
            <div><span>3</span><h3>Download</h3><p>Login/register only when you click download.</p></div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
