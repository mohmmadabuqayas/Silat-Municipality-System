<?php

session_start();

require_once "backend/db.php";

if (isset($_SESSION["admin_id"])) {
    header("Location: admin-complaints.php");
    exit();
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

$error = "";
$username = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $pdo->prepare(
        "SELECT id, username, password FROM admins 
         WHERE username = :username LIMIT 1"
    );

    $stmt->execute([":username" => $username]);

    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin && password_verify($password, $admin["password"])) {

        session_regenerate_id(true);

        $_SESSION["admin_id"] = $admin["id"];
        $_SESSION["admin_username"] = $admin["username"];

        header("Location: admin-complaints.php");
        exit();
    }

    $error = "اسم المستخدم أو كلمة المرور غير صحيحة";
}

?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>

  <meta charset="UTF-8">

  <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

  <meta name="description"
        content="تسجيل دخول إدارة شكاوى بوابة بلدية سيلة الظهر الإلكترونية.">

  <title>دخول الموظفين | بلدية سيلة الظهر</title>

  <style>

    :root {
      --primary: #19483c;
      --white: #ffffff;
      --soft: #edf5ed;
      --accent: #cde8d8;
      --ink: #1f2937;
      --muted: #64748b;
      --line: rgba(25, 72, 60, 0.15);
      --shadow: 0 20px 55px rgba(25, 72, 60, 0.15);
    }

    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      min-height: 100vh;
      direction: rtl;
      font-family: Tahoma, Arial, sans-serif;
      color: var(--ink);
      background: linear-gradient(
        145deg,
        #dcece2,
        #edf5ed,
        #ffffff
      );
      display: grid;
      place-items: center;
      padding: 24px;
    }

    .login-card {
      width: min(460px, 100%);
      padding: 35px;
      border: 1px solid var(--line);
      border-radius: 20px;
      background: var(--white);
      box-shadow: var(--shadow);
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 14px;
      margin-bottom: 28px;
      color: var(--primary);
      font-weight: 800;
      line-height: 1.7;
    }

    .brand-logo {
      width: 58px;
      height: 58px;
      flex-shrink: 0;
      display: grid;
      place-items: center;
      background: var(--primary);
      color: white;
      border-radius: 50%;
    }

    .brand-logo svg {
      width: 32px;
      height: 32px;
      fill: none;
      stroke: white;
      stroke-width: 1.8;
      stroke-linecap: round;
      stroke-linejoin: round;
    }

    .section-label {
      display: inline-block;
      padding: 6px 12px;
      border-radius: 8px;
      background: var(--accent);
      color: var(--primary);
      font-size: 0.85rem;
      font-weight: 800;
      margin-bottom: 12px;
    }

    h1 {
      margin: 0 0 10px;
      color: var(--primary);
      font-size: 1.9rem;
    }

    .login-copy {
      margin: 0 0 24px;
      color: var(--muted);
      line-height: 1.8;
    }

    label {
      display: grid;
      gap: 8px;
      margin-bottom: 18px;
      color: var(--primary);
      font-weight: 700;
    }

    input {
      width: 100%;
      min-height: 50px;
      border: 1px solid var(--line);
      border-radius: 10px;
      padding: 0 14px;
      color: var(--ink);
      background: #f9fcfa;
      font: inherit;
      outline: none;
      transition: 0.2s;
    }

    input:focus {
      border-color: var(--primary);
      box-shadow: 0 0 0 4px rgba(205, 232, 216, 0.65);
    }

    .error-message {
      margin: 0 0 16px;
      padding: 12px 14px;
      border-radius: 10px;
      color: #991b1b;
      background: #fee2e2;
      font-weight: 700;
    }

    .login-button {
      width: 100%;
      min-height: 52px;
      border: 0;
      border-radius: 10px;
      color: var(--white);
      background: var(--primary);
      font: inherit;
      font-weight: 800;
      cursor: pointer;
      transition: 0.2s;
    }

    .login-button:hover {
      background: #28634f;
    }

    .back-link {
      display: flex;
      justify-content: center;
      margin-top: 20px;
      color: var(--primary);
      font-weight: 800;
      text-decoration: none;
    }

    .back-link:hover {
      text-decoration: underline;
    }

    .copyright {
      margin-top: 25px;
      padding-top: 15px;
      text-align: center;
      border-top: 1px solid var(--line);
      font-size: 12px;
      color: var(--muted);
      line-height: 1.8;
    }

  </style>

</head>

<body>

  <main class="login-card">

    <div class="brand">

      <div class="brand-logo"><img src="images/silat-logo.png" alt="شعار بلدية سيلة الظهر" style="width:100%;height:100%;object-fit:contain;background:white;border-radius:50%;"></div>

      <span>بوابة بلدية سيلة الظهر الإلكترونية</span>

    </div>

    <span class="section-label">بوابة الموظفين</span>

    <h1>تسجيل الدخول</h1>

    <p class="login-copy">
      يرجى إدخال بيانات حسابك للوصول إلى لوحة إدارة الشكاوى.
    </p>

    <?php if ($error): ?>

      <p class="error-message">
        <?php echo e($error); ?>
      </p>

    <?php endif; ?>

    <form method="POST" action="admin-login.php">

      <label>

        <span>اسم المستخدم</span>

        <input
          type="text"
          name="username"
          placeholder="أدخل اسم المستخدم"
          value="<?php echo e($username); ?>"
          autocomplete="username"
          required
        >

      </label>

      <label>

        <span>كلمة المرور</span>

        <input
          type="password"
          name="password"
          placeholder="أدخل كلمة المرور"
          autocomplete="current-password"
          required
        >

      </label>

      <button class="login-button" type="submit">
        تسجيل الدخول
      </button>

    </form>

    <a class="back-link" href="index.php">
      العودة إلى البوابة الرئيسية
    </a>

    <div class="copyright">
      بوابة بلدية سيلة الظهر الإلكترونية<br>
      مشروع طلابي تجريبي غير رسمي - 2026
    </div>

  </main>

</body>

</html>
