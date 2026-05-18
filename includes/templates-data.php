<?php
$templates = [
    ['slug'=>'ats-classic','name'=>'ATS Classic','type'=>'ATS','desc'=>'Simple one column ATS friendly resume'],
    ['slug'=>'ats-simple','name'=>'ATS Simple','type'=>'ATS','desc'=>'Clean resume for freshers'],
    ['slug'=>'ats-corporate','name'=>'ATS Corporate','type'=>'ATS','desc'=>'Professional corporate layout'],
    ['slug'=>'ats-developer','name'=>'ATS Developer','type'=>'ATS','desc'=>'Best for software developers'],
    ['slug'=>'ats-manager','name'=>'ATS Manager','type'=>'ATS','desc'=>'Strong leadership resume'],
    ['slug'=>'ats-engineer','name'=>'ATS Engineer','type'=>'ATS','desc'=>'Technical ATS layout'],
    ['slug'=>'ats-academic','name'=>'ATS Academic','type'=>'ATS','desc'=>'Education focused layout'],
    ['slug'=>'ats-minimal','name'=>'ATS Minimal','type'=>'ATS','desc'=>'Very clean black and white format'],
    ['slug'=>'ats-fresher','name'=>'ATS Fresher','type'=>'ATS','desc'=>'Perfect for internships and freshers'],
    ['slug'=>'ats-executive','name'=>'ATS Executive','type'=>'ATS','desc'=>'Senior profile resume'],
    ['slug'=>'ats-hr','name'=>'ATS HR','type'=>'ATS','desc'=>'Human resource profile layout'],
    ['slug'=>'ats-finance','name'=>'ATS Finance','type'=>'ATS','desc'=>'Finance and accounting resume'],
    ['slug'=>'ats-sales','name'=>'ATS Sales','type'=>'ATS','desc'=>'Sales and marketing resume'],

    ['slug'=>'modern-blue','name'=>'Modern Blue','type'=>'Normal','desc'=>'Modern colorful resume'],
    ['slug'=>'creative-purple','name'=>'Creative Purple','type'=>'Normal','desc'=>'Creative side accent design'],
    ['slug'=>'dark-pro','name'=>'Dark Pro','type'=>'Normal','desc'=>'Stylish dark resume'],
    ['slug'=>'sidebar-green','name'=>'Sidebar Green','type'=>'Normal','desc'=>'Two column sidebar resume'],
    ['slug'=>'gradient-orange','name'=>'Gradient Orange','type'=>'Normal','desc'=>'Premium gradient heading'],
    ['slug'=>'minimal-white','name'=>'Minimal White','type'=>'Normal','desc'=>'Elegant clean resume'],
    ['slug'=>'corporate-gold','name'=>'Corporate Gold','type'=>'Normal','desc'=>'Corporate premium design'],
    ['slug'=>'developer-black','name'=>'Developer Black','type'=>'Normal','desc'=>'Developer focused dark accent'],
    ['slug'=>'designer-pink','name'=>'Designer Pink','type'=>'Normal','desc'=>'Creative designer layout'],
    ['slug'=>'timeline-red','name'=>'Timeline Red','type'=>'Normal','desc'=>'Timeline style experience'],
    ['slug'=>'two-column-sky','name'=>'Two Column Sky','type'=>'Normal','desc'=>'Balanced two column resume'],
    ['slug'=>'elegant-serif','name'=>'Elegant Serif','type'=>'Normal','desc'=>'Classic elegant typography'],
    ['slug'=>'clean-gray','name'=>'Clean Gray','type'=>'Normal','desc'=>'Simple modern grayscale'],
    ['slug'=>'premium-indigo','name'=>'Premium Indigo','type'=>'Normal','desc'=>'Premium modern card layout'],
    ['slug'=>'startup-teal','name'=>'Startup Teal','type'=>'Normal','desc'=>'Startup and product role layout']
];

function getTemplateBySlug($slug, $templates){
    foreach($templates as $t){
        if($t['slug'] == $slug){
            return $t;
        }
    }
    return $templates[0];
}
?>
