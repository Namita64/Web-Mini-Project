<?php
// Set headers for JSON response
header('Content-Type: application/json');

// Include database configuration
require_once 'config/database.php';

// Initialize response array
$response = [
    'success' => false,
    'message' => '',
    'errors' => []
];

// Check if the request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $response['message'] = 'Invalid request method';
    echo json_encode($response);
    exit;
}

// Get and sanitize form data
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

// Validate form data
if (empty($name)) {
    $response['errors'][] = 'Name is required';
}

if (empty($email)) {
    $response['errors'][] = 'Email is required';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $response['errors'][] = 'Please enter a valid email address';
}

if (empty($message)) {
    $response['errors'][] = 'Message is required';
}

// If there are validation errors, return them
if (!empty($response['errors'])) {
    $response['message'] = 'Please fix the following errors';
    echo json_encode($response);
    exit;
}

try {
    // Prepare SQL statement
    $stmt = $pdo->prepare("INSERT INTO contacts (name, email, phone, subject, message) VALUES (:name, :email, :phone, :subject, :message)");
    
    // Bind parameters
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':phone', $phone);
    $stmt->bindParam(':subject', $subject);
    $stmt->bindParam(':message', $message);
    
    // Execute the query
    if ($stmt->execute()) {
        $response['success'] = true;
        $response['message'] = 'Thank you for your message! We will get back to you soon.';
        
        // Send email notification (uncomment and configure if needed)
        /*
        $to = 'your-email@example.com';
        $email_subject = "New Contact Form Submission: $subject";
        $email_body = "You have received a new message from your website contact form.\n\n".
                     "Name: $name\n".
                     "Email: $email\n".
                     "Phone: $phone\n\n".
                     "Message:\n$message";
        $headers = "From: $email\r\n".
                  "Reply-To: $email\r\n".
                  'X-Mailer: PHP/' . phpversion();
        
        mail($to, $email_subject, $email_body, $headers);
        */
    } else {
        $response['message'] = 'Failed to save your message. Please try again later.';
    }
} catch (PDOException $e) {
    $response['message'] = 'Database error: ' . $e->getMessage();
    // Log the error for debugging
    error_log('Contact form error: ' . $e->getMessage());
}

// Return JSON response
echo json_encode($response);
?>
