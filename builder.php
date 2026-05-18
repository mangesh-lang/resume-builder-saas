<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>
<?php include 'includes/templates-data.php'; ?>

<?php
$template = isset($_GET['template']) ? $_GET['template'] : 'ats-classic';
$current = getTemplateBySlug($template, $templates);

if(isset($_POST['save_resume'])){
    $template_slug = mysqli_real_escape_string($conn, $_POST['template_slug']);
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $job_title = mysqli_real_escape_string($conn, $_POST['job_title']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $website = mysqli_real_escape_string($conn, $_POST['website']);
    $linkedin = mysqli_real_escape_string($conn, $_POST['linkedin']);
    $summary = mysqli_real_escape_string($conn, $_POST['summary']);
    $skills = mysqli_real_escape_string($conn, $_POST['skills']);
    $education = mysqli_real_escape_string($conn, $_POST['education']);
    $experience = mysqli_real_escape_string($conn, $_POST['experience']);
    $projects = mysqli_real_escape_string($conn, $_POST['projects']);
    $certifications = mysqli_real_escape_string($conn, $_POST['certifications']);
    $languages = mysqli_real_escape_string($conn, $_POST['languages']);
    $theme_color = mysqli_real_escape_string($conn, $_POST['theme_color']);
    $section_order = mysqli_real_escape_string($conn, $_POST['section_order']);
    $share_token = bin2hex(random_bytes(16));

    $profile_photo = "";
    if(isset($_FILES['profile_photo']) && $_FILES['profile_photo']['name'] != ""){
        $ext = pathinfo($_FILES['profile_photo']['name'], PATHINFO_EXTENSION);
        $profile_photo = "profile_".time()."_".rand(1000,9999).".".$ext;
        move_uploaded_file($_FILES['profile_photo']['tmp_name'], "uploads/".$profile_photo);
    }

    $sql = "INSERT INTO resumes(template_slug, full_name, job_title, email, phone, address, website, linkedin, summary, skills, education, experience, projects, certifications, languages, profile_photo, theme_color, section_order, share_token)
    VALUES('$template_slug','$full_name','$job_title','$email','$phone','$address','$website','$linkedin','$summary','$skills','$education','$experience','$projects','$certifications','$languages','$profile_photo','$theme_color','$section_order','$share_token')";

    mysqli_query($conn, $sql);
    $resume_id = mysqli_insert_id($conn);
    header("location: preview.php?id=".$resume_id);
    exit();
}
?>

<section class="builder-page">
    <div class="container">
        <div class="builder-head">
            <div>
                <h1>Build Resume</h1>
                <p>Selected Template: <b><?php echo $current['name']; ?></b> (<?php echo $current['type']; ?>)</p>
            </div>
            <a href="templates.php" class="btn-light">Change Template</a>
        </div>

        <form method="POST" enctype="multipart/form-data" class="builder-form">
            <input type="hidden" name="template_slug" value="<?php echo $current['slug']; ?>">
            <input type="hidden" name="section_order" id="section_order" value="summary,skills,experience,projects,education,certifications,languages">

            <div class="form-grid">
                <div>
                    <label>Full Name</label>
                    <input type="text" name="full_name" id="full_name" placeholder="Your full name" required>
                </div>
                <div>
                    <label>Job Title</label>
                    <input type="text" name="job_title" id="job_title" placeholder="PHP Developer">
                </div>
                <div>
                    <label>Email</label>
                    <input type="email" name="email" placeholder="you@example.com">
                </div>
                <div>
                    <label>Phone</label>
                    <input type="text" name="phone" placeholder="9876543210">
                </div>
                <div>
                    <label>Website/Portfolio</label>
                    <input type="text" name="website" placeholder="portfolio link">
                </div>
                <div>
                    <label>LinkedIn</label>
                    <input type="text" name="linkedin" placeholder="linkedin profile">
                </div>
                <div>
                    <label>Profile Photo</label>
                    <input type="file" name="profile_photo" accept="image/*">
                </div>
                <div>
                    <label>Template Color</label>
                    <input type="color" name="theme_color" value="#2563eb">
                </div>
            </div>

            <label>Address</label>
            <textarea name="address" placeholder="City, State, Country"></textarea>

            <div class="ai-box">
                <h3>AI Summary Generator</h3>
                <p>Enter your job title and skills, then click Generate Summary.</p>
                <button type="button" onclick="generateSummary()" class="btn-ai">Generate AI Summary</button>
                <small id="aiStatus"></small>
            </div>

            <label>Professional Summary</label>
            <textarea name="summary" id="summary" placeholder="Write your professional summary"></textarea>

            <label>Skills</label>
            <textarea name="skills" id="skills" placeholder="PHP, MySQL, JavaScript, Bootstrap"></textarea>

            <div class="drag-box">
                <h3>Drag & Drop Section Order</h3>
                <p>Drag sections to change order in resume.</p>
                <ul id="sectionList">
                    <li draggable="true" data-section="summary">Professional Summary</li>
                    <li draggable="true" data-section="skills">Skills</li>
                    <li draggable="true" data-section="experience">Experience</li>
                    <li draggable="true" data-section="projects">Projects</li>
                    <li draggable="true" data-section="education">Education</li>
                    <li draggable="true" data-section="certifications">Certifications</li>
                    <li draggable="true" data-section="languages">Languages</li>
                </ul>
            </div>

            <label>Education</label>
            <textarea name="education" placeholder="Degree - College - Year"></textarea>

            <label>Experience</label>
            <textarea name="experience" placeholder="Company - Role - Work details"></textarea>

            <label>Projects</label>
            <textarea name="projects" placeholder="Project name - technology - description"></textarea>

            <label>Certifications</label>
            <textarea name="certifications" placeholder="Certification name - platform"></textarea>

            <label>Languages</label>
            <textarea name="languages" placeholder="English, Hindi"></textarea>

            <button name="save_resume" class="btn-primary">Save & Preview</button>
        </form>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
