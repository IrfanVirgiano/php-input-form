<?php
require_once 'Person.php';

$person = null;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['reset'])) {
    $firstname   = $_POST['firstname']   ?? '';
    $lastname    = $_POST['lastname']    ?? '';
    $phoneNumber = $_POST['phone_number'] ?? '';
    $address     = $_POST['address']     ?? '';

    if (empty(trim($firstname)))   $errors[] = 'Firstname is required.';
    if (empty(trim($lastname)))    $errors[] = 'Lastname is required.';
    if (empty(trim($phoneNumber))) $errors[] = 'Phone Number is required.';
    if (empty(trim($address)))     $errors[] = 'Address is required.';

    if (empty($errors)) {
        $person = new Person($firstname, $lastname, $phoneNumber, $address);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Form — PHP OOP</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f4f8;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .card {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.10);
            padding: 2.5rem 2rem;
            width: 100%;
            max-width: 480px;
        }

        h1 {
            font-size: 1.4rem;
            color: #1a3a5c;
            margin-bottom: 1.8rem;
            text-align: center;
            letter-spacing: 0.5px;
        }

        .form-group {
            margin-bottom: 1.1rem;
        }

        input[type="text"],
        input[type="tel"],
        textarea {
            width: 100%;
            padding: 0.65rem 0.85rem;
            border: 1.5px solid #c9d6e3;
            border-radius: 7px;
            font-size: 0.95rem;
            color: #333;
            outline: none;
            transition: border-color 0.2s;
            background: #f8fbff;
        }

        input[type="text"]:focus,
        input[type="tel"]:focus,
        textarea:focus {
            border-color: #2979c4;
            background: #fff;
        }

        textarea {
            resize: vertical;
            min-height: 90px;
        }

        ::placeholder { color: #aab4be; }

        .btn {
            display: block;
            width: 100%;
            padding: 0.7rem;
            border: none;
            border-radius: 7px;
            font-size: 1rem;
            cursor: pointer;
            margin-top: 0.5rem;
            transition: background 0.2s, transform 0.1s;
        }

        .btn-submit {
            background: #2979c4;
            color: #fff;
        }

        .btn-submit:hover { background: #1a5fa0; }

        .btn-reset {
            background: #e8edf3;
            color: #555;
            margin-top: 0.6rem;
        }

        .btn-reset:hover { background: #d0dae6; }

        /* Error messages */
        .error-box {
            background: #fff0f0;
            border: 1px solid #f5a5a5;
            border-radius: 7px;
            padding: 0.8rem 1rem;
            margin-bottom: 1.2rem;
            color: #c0392b;
            font-size: 0.88rem;
        }

        .error-box ul { padding-left: 1.2rem; }
        .error-box li { margin-top: 0.3rem; }

        /* Result box */
        .result-box {
            margin-top: 1.5rem;
            padding: 1.1rem 1.2rem;
            background: #f0f7ff;
            border-left: 4px solid #2979c4;
            border-radius: 0 8px 8px 0;
            font-size: 0.95rem;
            color: #222;
            line-height: 1.7;
        }

        .result-box p { margin-bottom: 0.2rem; }

        .divider {
            border: none;
            border-top: 1px solid #e2e8f0;
            margin: 1.4rem 0;
        }
    </style>
</head>
<body>
<div class="card">
    <h1>📋 Input Form</h1>

    <?php if (!empty($errors)): ?>
        <div class="error-box">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= $error ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <input
                type="text"
                name="firstname"
                placeholder="Firstname"
                value="<?= htmlspecialchars($_POST['firstname'] ?? '', ENT_QUOTES) ?>"
            >
        </div>
        <div class="form-group">
            <input
                type="text"
                name="lastname"
                placeholder="Lastname"
                value="<?= htmlspecialchars($_POST['lastname'] ?? '', ENT_QUOTES) ?>"
            >
        </div>
        <div class="form-group">
            <input
                type="tel"
                name="phone_number"
                placeholder="Phone Number"
                value="<?= htmlspecialchars($_POST['phone_number'] ?? '', ENT_QUOTES) ?>"
            >
        </div>
        <div class="form-group">
            <textarea
                name="address"
                placeholder="Address"
            ><?= htmlspecialchars($_POST['address'] ?? '', ENT_QUOTES) ?></textarea>
        </div>

        <button type="submit" class="btn btn-submit">Submit</button>

        <?php if ($person): ?>
            <hr class="divider">
            <div class="result-box">
                <p>Hi, my name is <strong><?= $person->getFullname() ?></strong></p>
                <p>Phone Number : <?= $person->getPhoneNumber() ?></p>
                <p>Address : <?= $person->getAddress() ?></p>
            </div>
            <button type="submit" name="reset" class="btn btn-reset">Reset</button>
        <?php endif; ?>
    </form>
</div>
</body>
</html>
