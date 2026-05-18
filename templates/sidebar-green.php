<?php
function e($v){ return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }

$color = $resume['theme_color'] ?? '#2563eb';
$order = !empty($resume['section_order']) ? explode(',', $resume['section_order']) : ['summary','skills','experience','projects','education','certifications','languages'];

$sectionTitles = [
    'summary'=>'Professional Summary',
    'skills'=>'Skills',
    'experience'=>'Experience',
    'projects'=>'Projects',
    'education'=>'Education',
    'certifications'=>'Certifications',
    'languages'=>'Languages'
];

function renderSideSection($key, $resume, $sectionTitles){
    if(!isset($resume[$key]) || trim($resume[$key]) == '') return;
    echo "<h2>".$sectionTitles[$key]."</h2>";
    echo "<p>".htmlspecialchars($resume[$key], ENT_QUOTES, 'UTF-8')."</p>";
}
?>
<div class="resume-sheet t-two-column-sky" style="--resume-color: <?php echo e($color); ?>;">
    <div class="two-col">
        <div class="side">
            <?php if(!empty($resume['profile_photo'])){ ?>
                <img class="resume-photo side-photo" src="uploads/<?php echo e($resume['profile_photo']); ?>" alt="Profile Photo">
            <?php } ?>
            <h1><?php echo e($resume['full_name']); ?></h1>
            <div class="role"><?php echo e($resume['job_title']); ?></div>
            <h2>Contact</h2>
            <p><?php echo e($resume['email']); ?><br><?php echo e($resume['phone']); ?><br><?php echo e($resume['address']); ?><br><?php echo e($resume['website']); ?><br><?php echo e($resume['linkedin']); ?></p>
        </div>
        <div>
            <?php
            foreach($order as $section){
                renderSideSection(trim($section), $resume, $sectionTitles);
            }
            ?>
        </div>
    </div>
</div>
