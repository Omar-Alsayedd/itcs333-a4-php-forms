<?php
declare(strict_types=1);

error_reporting(E_ALL);

require_once __DIR__ . '/../src/validate.php';

$name = '';
$email = '';
$message = '';
$errors = [];

function escape(string $value): string
{
    return htmlspecialchars(
        $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = is_string($_POST['name'] ?? null)
        ? $_POST['name'] : '';

    $email = is_string($_POST['email'] ?? null)
        ? $_POST['email'] : '';

    $message = is_string($_POST['message'] ?? null)
        ? $_POST['message'] : '';

    // Validate name
    if (!validate_required($name)) {
        $errors['name'] = 'Name is required.';
    } elseif (!validate_length(trim($name), 2, 60)) {
        $errors['name'] = 'Name must be 2-60 characters.';
    }

    // Validate email
    if (!validate_email(trim($email))) {
        $errors['email'] = 'Invalid email address.';
    }

    // Validate message
    if (!validate_required($message)) {
        $errors['message'] = 'Message is required.';
    } elseif (!validate_length(trim($message), 10, 1000)) {
        $errors['message'] = 'Message must be 10-1000 characters.';
    }

    // Redirect after successful validation
    if (empty($errors)) {
        header('Location: index.php?success=1', true, 303);
        exit;
    }

    http_response_code(200);
}

$success = ($_GET['success'] ?? '') === '1';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Contact Us</title>

    <style>
        .error {
            color: red;
        }

        .success {
            color: green;
        }
    </style>
</head>

<body>

    <h1>Contact Us</h1>

    <?php if ($success): ?>
        <p class="success">Form submitted successfully!</p>
    <?php endif; ?>

    <form method="post" action="index.php" novalidate>

        <label>
            Name
            <input type="text" name="name"
                   value="<?= escape($name) ?>">
        </label>

        <?php if (isset($errors['name'])): ?>
            <span class="error">
                <?= escape($errors['name']) ?>
            </span>
        <?php endif; ?>

        <br><br>

        <label>
            Email
            <input type="email" name="email"
                   value="<?= escape($email) ?>">
        </label>

        <?php if (isset($errors['email'])): ?>
            <span class="error">
                <?= escape($errors['email']) ?>
            </span>
        <?php endif; ?>

        <br><br>

        <label>
            Message
            <textarea name="message"><?= escape($message) ?></textarea>
        </label>

        <?php if (isset($errors['message'])): ?>
            <span class="error">
                <?= escape($errors['message']) ?>
            </span>
        <?php endif; ?>

        <br><br>

        <button type="submit">Send</button>

    </form>

</body>
</html>
