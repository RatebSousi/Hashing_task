<?php
session_start();

$hashedPassword = "";
$result = "";
$error = "";

// زر التجزئة
if (isset($_POST['hash'])) {
    $password = $_POST['password'] ?? '';
    if (!empty($password)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $_SESSION['hash'] = $hashedPassword;
    } else {
        $error = "يرجى إدخال كلمة المرور";
    }
}

// زر التحقق
if (isset($_POST['verify'])) {
    $password = $_POST['password'] ?? '';
    if (!empty($password)) {
        if (isset($_SESSION['hash'])) {
            if (password_verify($password, $_SESSION['hash'])) {
                $result = "Match";
            } else {
                $result = "No Match";
            }
            $hashedPassword = $_SESSION['hash'];
        } else {
            $error = "الرجاء أولاً تجزئة كلمة المرور قبل التحقق";
        }
    } else {
        $error = "يرجى إدخال كلمة المرور";
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تجزئة والتحقق من كلمة المرور</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f0f0;
            direction: rtl;
        }

        .container {
            width: 500px;
            max-width: 95%;
            margin: 60px auto;
            background: #fff;
            padding: 20px;
            border-radius: 6px;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
        }

        h2 {
            text-align: center;
            margin-bottom: 15px;
        }

        input[type="text"] {
            width: 100%;
            padding: 12px;
            font-size: 16px;
            margin-bottom: 15px;
            border-radius: 6px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }

        .buttons {
            text-align: center;
            margin-bottom: 15px;
        }

        button {
            font-size: 15px;
            padding: 10px 20px;
            margin: 5px;
            cursor: pointer;
            border-radius: 6px;
            border: none;
            background-color: #007BFF;
            color: #fff;
            transition: background 0.3s;
        }

        button:hover {
            background-color: #0056b3;
        }

        .result, .error {
            background: #fafafa;
            padding: 10px;
            border: 1px solid #ddd;
            font-size: 15px;
            margin-top: 10px;
            border-radius: 4px;
            white-space: pre-wrap;
        }

        .error {
            background: #ffe4e4;
            color: #a00;
            border-color: #f5c2c2;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>تجزئة والتحقق من كلمة المرور</h2>

    <form method="post">
        <input type="text" name="password" placeholder="اكتب كلمة المرور هنا..." value="<?php echo htmlspecialchars($_POST['password'] ?? ''); ?>">

        <div class="buttons">
            <button type="submit" name="hash">تجزئة</button>
            <button type="submit" name="verify">التحقق</button>
        </div>
    </form>

    <?php if (!empty($error)) { ?>
        <div class="error"><?php echo $error; ?></div>
    <?php } ?>

    <?php if (!empty($hashedPassword)) { ?>
        <div class="result">
            <strong>كلمة المرور المدخلة:</strong><br>
            <?php echo htmlspecialchars($_POST['password']); ?><br><br>
            <strong>التجزئة (Hash):</strong><br>
            <?php echo $hashedPassword; ?>
        </div>
    <?php } ?>

    <?php if (!empty($result)) { ?>
        <div class="result">
            <strong>نتيجة التحقق:</strong><br>
            <?php echo $result; ?>
        </div>
    <?php } ?>
</div>

</body>
</html>



