<?php
header("Content-Type: application/json");

$api_key = getenv("OPENAI_API_KEY");

$job_title = $_POST['job_title'] ?? '';
$skills = $_POST['skills'] ?? '';

if(trim($job_title) == "" && trim($skills) == ""){
    echo json_encode(["status"=>"error","message"=>"Please enter job title or skills first."]);
    exit();
}

if(!$api_key){
    $fallback = "Motivated ".$job_title." with hands-on knowledge of ".$skills.". Skilled in building practical projects, solving problems, and working with modern web technologies. Passionate about learning, improving code quality, and creating user-friendly digital solutions.";
    echo json_encode(["status"=>"demo","summary"=>$fallback]);
    exit();
}

$prompt = "Write a short ATS-friendly professional resume summary for a candidate. Job title: $job_title. Skills: $skills. Keep it under 70 words.";

$data = [
    "model" => "gpt-4.1-mini",
    "input" => $prompt
];

$ch = curl_init("https://api.openai.com/v1/responses");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Authorization: Bearer ".$api_key
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

$response = curl_exec($ch);
curl_close($ch);

$result = json_decode($response, true);
$summary = $result['output'][0]['content'][0]['text'] ?? "";

if($summary == ""){
    $summary = "Unable to generate AI summary right now. Please try again.";
}

echo json_encode(["status"=>"success","summary"=>$summary]);
?>
