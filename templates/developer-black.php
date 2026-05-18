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

function renderSection($key, $resume, $sectionTitles){
    if(!isset($resume[$key]) || trim($resume[$key]) == '') return;
    echo "<h2>".$sectionTitles[$key]."</h2>";
    echo "<p>".htmlspecialchars($resume[$key], ENT_QUOTES, 'UTF-8')."</p>";
}
?>
<div class="resume-sheet t-developer-black" style="--resume-color: <?php echo e($color); ?>;">
    <div class="resume-top">
        <?php if(!empty($resume['profile_photo'])){ ?>
            <img class="resume-photo" src="uploads/<?php echo e($resume['profile_photo']); ?>" alt="Profile Photo">
        <?php } ?>
        <div>
            <h1><?php echo e($resume['full_name']); ?></h1>
            <div class="role"><?php echo e($resume['job_title']); ?></div>
            <div class="contact">
                <?php echo e($resume['email']); ?> | <?php echo e($resume['phone']); ?> | <?php echo e($resume['address']); ?><br>
                <?php echo e($resume['website']); ?> <?php if($resume['linkedin']) echo " | ".e($resume['linkedin']); ?>
            </div>
        </div>
    </div>

    <?php
    foreach($order as $section){
        renderSection(trim($section), $resume, $sectionTitles);
    }
    ?>
</div>
