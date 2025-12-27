<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Get the POST data (FormData)
$data = $_POST;

if (empty($data)) {
    echo json_encode(['success' => false, 'message' => 'Invalid data']);
    exit;
}

// Handle selected services (it comes as JSON string)
$selectedServices = [];
if (isset($data['selectedServices'])) {
    $selectedServices = json_decode($data['selectedServices'], true);
}

// Email configuration
$to = 'info@zurihub.co.ke';
$subject = 'New Professional Application - ' . ($data['fullName'] ?? 'Unknown');

// Build the email message
$message = "ZURI PROFESSIONAL APPLICATION\n";
$message .= "=============================\n\n";

$message .= "PERSONAL INFORMATION:\n";
$message .= "--------------------\n";
$message .= "Full Name: " . ($data['fullName'] ?? 'Not provided') . "\n";
$message .= "Email: " . ($data['email'] ?? 'Not provided') . "\n";
$message .= "Phone: " . ($data['phone'] ?? 'Not provided') . "\n";
$message .= "WhatsApp: " . ($data['whatsapp'] ?? 'Not provided') . "\n";
$message .= "Location: " . ($data['location'] ?? 'Not provided') . "\n";
$message .= "Experience: " . ($data['experience'] ?? 'Not provided') . "\n";
$message .= "Bio: " . ($data['bio'] ?? 'Not provided') . "\n\n";

$message .= "SELECTED SERVICES:\n";
$message .= "-----------------\n";
if (!empty($selectedServices)) {
    foreach ($selectedServices as $service) {
        $message .= "• " . ucwords(str_replace('-', ' ', $service)) . "\n";
    }
} else {
    $message .= "No services selected\n";
}
$message .= "\n";

$message .= "SERVICE COVERAGE:\n";
$message .= "----------------\n";
$message .= ($data['coverage'] ?? 'Not specified') . "\n\n";

$message .= "PROFESSIONAL SKILLS:\n";
$message .= "-------------------\n";
$skills = [];
if (!empty($data['skill1'])) $skills[] = $data['skill1'];
if (!empty($data['skill2'])) $skills[] = $data['skill2'];
if (!empty($data['skill3'])) $skills[] = $data['skill3'];
if (!empty($data['skill4'])) $skills[] = $data['skill4'];
if (!empty($skills)) {
    foreach ($skills as $skill) {
        $message .= "• " . $skill . "\n";
    }
} else {
    $message .= "No skills listed\n";
}
$message .= "\n";

$message .= "WORK EXPERIENCE:\n";
$message .= "---------------\n";
if (!empty($data['company1'])) {
    $message .= "1. " . $data['company1'] . " - " . ($data['position1'] ?? '') . " (" . ($data['duration1'] ?? '') . ")\n";
    $message .= "   " . ($data['description1'] ?? 'No description') . "\n\n";
}
if (!empty($data['company2'])) {
    $message .= "2. " . $data['company2'] . " - " . ($data['position2'] ?? '') . " (" . ($data['duration2'] ?? '') . ")\n";
    $message .= "   " . ($data['description2'] ?? 'No description') . "\n\n";
}
if (empty($data['company1']) && empty($data['company2'])) {
    $message .= "No work experience provided\n\n";
}

$message .= "PORTFOLIO LINKS:\n";
$message .= "---------------\n";
$portfolios = [];
if (!empty($data['portfolio1'])) $portfolios[] = $data['portfolio1'];
if (!empty($data['portfolio2'])) $portfolios[] = $data['portfolio2'];
if (!empty($data['portfolio3'])) $portfolios[] = $data['portfolio3'];
if (!empty($data['portfolio4'])) $portfolios[] = $data['portfolio4'];
if (!empty($portfolios)) {
    foreach ($portfolios as $portfolio) {
        $message .= "• " . $portfolio . "\n";
    }
} else {
    $message .= "No portfolio links provided\n";
}
$message .= "\n";

$message .= "ACHIEVEMENTS:\n";
$message .= "------------\n";
$message .= ($data['achievements'] ?? 'Not provided') . "\n\n";

$message .= "PROFESSIONAL REFERENCES:\n";
$message .= "-----------------------\n";
if (!empty($data['ref1Name'])) {
    $message .= "Reference 1:\n";
    $message .= "Name: " . $data['ref1Name'] . "\n";
    $message .= "Company: " . ($data['ref1Company'] ?? 'Not provided') . "\n";
    $message .= "Phone: " . ($data['ref1Phone'] ?? 'Not provided') . "\n";
    $message .= "Email: " . ($data['ref1Email'] ?? 'Not provided') . "\n\n";
}
if (!empty($data['ref2Name'])) {
    $message .= "Reference 2:\n";
    $message .= "Name: " . $data['ref2Name'] . "\n";
    $message .= "Company: " . ($data['ref2Company'] ?? 'Not provided') . "\n";
    $message .= "Phone: " . ($data['ref2Phone'] ?? 'Not provided') . "\n";
    $message .= "Email: " . ($data['ref2Email'] ?? 'Not provided') . "\n\n";
}
if (empty($data['ref1Name']) && empty($data['ref2Name'])) {
    $message .= "No references provided\n\n";
}

$message .= "APPLICATION DETAILS:\n";
$message .= "-------------------\n";
$message .= "Application Date: " . date('Y-m-d H:i:s') . "\n";
$message .= "Application ID: ZP" . time() . "\n";
$message .= "IP Address: " . $_SERVER['REMOTE_ADDR'] . "\n";
$message .= "User Agent: " . $_SERVER['HTTP_USER_AGENT'] . "\n\n";

$message .= "CONSENT & AGREEMENTS:\n";
$message .= "--------------------\n";
$message .= "Terms Accepted: " . (isset($data['terms']) ? 'Yes' : 'No') . "\n";
$message .= "Marketing Consent: " . (isset($data['marketing']) ? 'Yes' : 'No') . "\n";
$message .= "Background Check Consent: " . (isset($data['background']) ? 'Yes' : 'No') . "\n\n";

// Handle file uploads
$uploadedFiles = [];
if (!empty($_FILES)) {
    $message .= "UPLOADED FILES:\n";
    $message .= "--------------\n";
    foreach ($_FILES as $fieldName => $file) {
        if ($file['error'] === UPLOAD_ERR_OK) {
            $message .= "• " . ucwords(str_replace(['_', 'File'], [' ', ''], $fieldName)) . ": " . $file['name'] . " (" . round($file['size'] / 1024, 2) . " KB)\n";
            $uploadedFiles[] = $file['name'];
        }
    }
    if (empty($uploadedFiles)) {
        $message .= "No files uploaded successfully\n";
    }
    $message .= "\n";
}

// Email headers
$headers = [];
$headers[] = 'From: Zuri Professional Portal <noreply@zurihub.co.ke>';
$headers[] = 'Reply-To: ' . ($data['email'] ?? 'noreply@zurihub.co.ke');
$headers[] = 'X-Mailer: PHP/' . phpversion();
$headers[] = 'Content-Type: text/plain; charset=UTF-8';

// Send email
$success = mail($to, $subject, $message, implode("\r\n", $headers));

if ($success) {
    echo json_encode([
        'success' => true, 
        'message' => 'Application submitted successfully',
        'applicationId' => 'ZP' . time()
    ]);
} else {
    echo json_encode([
        'success' => false, 
        'message' => 'Failed to send email. Please try again.'
    ]);
}
?>