<?php

session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: admin-login.php");
    exit();
}

require_once "backend/db.php";

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

$stats_stmt = $pdo->query("
    SELECT
        COUNT(*) AS total,
        SUM(CASE WHEN status = 'قيد المراجعة' THEN 1 ELSE 0 END) AS pending,
        SUM(CASE WHEN status = 'قيد التنفيذ' THEN 1 ELSE 0 END) AS progress,
        SUM(CASE WHEN status = 'تم الحل' THEN 1 ELSE 0 END) AS resolved
    FROM complaints
");

$stats = $stats_stmt->fetch(PDO::FETCH_ASSOC) ?: [];

$complaints_stmt = $pdo->query("
    SELECT id, citizen_name, phone, area,
           complaint_type, description,
           image_path, status, created_at
    FROM complaints
    ORDER BY created_at DESC, id DESC
");

$complaints = $complaints_stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>إدارة الشكاوى | بلدية سيلة الظهر</title>

<style>

:root {
    --primary: #19483c;
    --accent: #cde8d8;
    --background: #edf5ed;
    --white: #ffffff;
    --text: #1f2937;
    --muted: #64748b;
    --border: #dce7df;
}

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    background: var(--background);
    color: var(--text);
    font-family: Tahoma, Arial, sans-serif;
    line-height: 1.8;
}

.admin-header {
    background: var(--primary);
    color: white;
    padding: 15px 25px;
    box-shadow: 0 5px 20px #00000015;
}

.admin-nav {
    max-width: 1500px;
    margin: auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}

.brand {
    display: flex;
    align-items: center;
    gap: 15px;
    color: white;
    text-decoration: none;
    font-weight: bold;
}

.brand-logo {
    width: 55px;
    height: 55px;
    border-radius: 50%;
    background: var(--accent);
    display: grid;
    place-items: center;
}

.brand-logo svg {
    width: 32px;
    height: 32px;
    fill: none;
    stroke: var(--primary);
    stroke-width: 1.8;
    stroke-linejoin: round;
}

.nav-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.back-link,
.logout-link {
    padding: 9px 18px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
}

.back-link {
    background: var(--accent);
    color: var(--primary);
}

.logout-link {
    background: #b91c1c;
    color: white;
}

.admin-main {
    max-width: 1500px;
    margin: auto;
    padding: 30px 20px;
}

.page-heading {
    margin-bottom: 28px;
}

.section-label {
    display: inline-block;
    background: var(--accent);
    color: var(--primary);
    padding: 5px 14px;
    border-radius: 8px;
    font-weight: bold;
}

h1 {
    color: var(--primary);
    margin: 12px 0;
}

.page-heading p {
    color: var(--muted);
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    padding: 25px;
    border-radius: 15px;
    border: 1px solid var(--border);
    border-right: 5px solid var(--primary);
    box-shadow: 0 5px 20px #00000008;
}

.stat-card span {
    display: block;
    font-size: 15px;
    font-weight: bold;
    color: var(--muted);
}

.stat-card strong {
    display: block;
    margin-top: 15px;
    font-size: 35px;
    color: var(--primary);
}

.pending-card {
    border-right-color: #d97706;
}

.progress-card {
    border-right-color: #2563eb;
}

.resolved-card {
    border-right-color: #16a34a;
}

.table-shell {
    background: white;
    border-radius: 15px;
    border: 1px solid var(--border);
    overflow-x: auto;
    box-shadow: 0 5px 20px #00000008;
}

table {
    width: 100%;
    min-width: 1100px;
    border-collapse: collapse;
}

th {
    background: var(--primary);
    color: white;
    padding: 16px 12px;
    text-align: right;
    white-space: nowrap;
}

td {
    padding: 15px 12px;
    border-bottom: 1px solid var(--border);
    font-size: 14px;
    vertical-align: middle;
}

tbody tr:hover {
    background: #f5faf6;
}

.description-cell {
    min-width: 200px;
    max-width: 300px;
    overflow-wrap: anywhere;
}

.complaint-image {
    width: 75px;
    height: 75px;
    object-fit: cover;
    border-radius: 8px;
    border: 1px solid var(--border);
}

.empty-value {
    color: var(--muted);
}

.status-pill {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 20px;
    font-weight: bold;
    white-space: nowrap;
}

.status-pending {
    color: #92400e;
    background: #fef3c7;
}

.status-progress {
    color: #1d4ed8;
    background: #dbeafe;
}

.status-resolved {
    color: #166534;
    background: #dcfce7;
}

.status-actions {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.status-form {
    margin: 0;
}

.status-btn {
    width: 100%;
    border: none;
    padding: 9px 12px;
    border-radius: 7px;
    color: white;
    cursor: pointer;
    font-family: inherit;
    font-weight: bold;
    white-space: nowrap;
}

.progress-btn {
    background: #2563eb;
}

.done-btn {
    background: #15803d;
}

.status-btn:hover {
    opacity: 0.85;
}

.empty-state {
    padding: 50px;
    text-align: center;
    color: var(--muted);
    font-weight: bold;
}

.admin-footer {
    text-align: center;
    padding: 25px;
    margin-top: 25px;
    color: var(--muted);
    font-size: 13px;
}

@media (max-width: 900px) {
    .stats-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 500px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }

    .admin-main {
        padding: 20px 12px;
    }
}

</style>

</head>

<body>

<header class="admin-header">

    <nav class="admin-nav">

        <a class="brand" href="index.php">

            <div class="brand-logo"><img src="images/silat-logo.png" alt="شعار بلدية سيلة الظهر" style="width:100%;height:100%;object-fit:contain;background:white;border-radius:50%;"></div>

            <span>بوابة بلدية سيلة الظهر الإلكترونية</span>

        </a>

        <div class="nav-actions">

            <a class="back-link" href="index.php">
                العودة إلى البوابة
            </a>

            <a class="logout-link" href="admin-logout.php">
                تسجيل الخروج
            </a>

        </div>

    </nav>

</header>

<main class="admin-main">

    <section class="page-heading">

        <span class="section-label">
            لوحة الإدارة
        </span>

        <h1>إدارة شكاوى المواطنين</h1>

        <p>
            أهلاً وسهلاً،
            <?php echo e($_SESSION["admin_username"] ?? "المدير"); ?>
        </p>

        <p>
            متابعة الشكاوى الواردة من المواطنين
            وتحديث حالة المعالجة.
        </p>

    </section>

    <section class="stats-grid">

        <article class="stat-card">

            <span>إجمالي الشكاوى</span>

            <strong>
                <?php echo e($stats["total"] ?? 0); ?>
            </strong>

        </article>

        <article class="stat-card pending-card">

            <span>قيد المراجعة</span>

            <strong>
                <?php echo e($stats["pending"] ?? 0); ?>
            </strong>

        </article>

        <article class="stat-card progress-card">

            <span>قيد التنفيذ</span>

            <strong>
                <?php echo e($stats["progress"] ?? 0); ?>
            </strong>

        </article>

        <article class="stat-card resolved-card">

            <span>تم الحل</span>

            <strong>
                <?php echo e($stats["resolved"] ?? 0); ?>
            </strong>

        </article>

    </section>

    <h2>الشكاوى المسجلة</h2>

    <section class="table-shell">

        <?php if ($complaints): ?>

        <table>

            <thead>

                <tr>
                    <th>رقم الشكوى</th>
                    <th>اسم المواطن</th>
                    <th>رقم الهاتف</th>
                    <th>المنطقة</th>
                    <th>نوع الشكوى</th>
                    <th>الوصف</th>
                    <th>الصورة</th>
                    <th>الحالة</th>
                    <th>التاريخ</th>
                    <th>الإجراءات</th>
                </tr>

            </thead>

            <tbody>

            <?php foreach ($complaints as $complaint): ?>

                <?php

                $status = $complaint["status"] ?: "قيد المراجعة";

                $statusClass = "status-pending";

                if ($status === "قيد التنفيذ") {
                    $statusClass = "status-progress";
                }

                if ($status === "تم الحل") {
                    $statusClass = "status-resolved";
                }

                ?>

                <tr>

                    <td>
                        #<?php echo e($complaint["id"]); ?>
                    </td>

                    <td>
                        <?php echo e($complaint["citizen_name"]); ?>
                    </td>

                    <td>
                        <?php echo e($complaint["phone"]); ?>
                    </td>

                    <td>
                        <?php echo e($complaint["area"]); ?>
                    </td>

                    <td>
                        <?php echo e($complaint["complaint_type"]); ?>
                    </td>

                    <td class="description-cell">
                        <?php echo nl2br(e($complaint["description"])); ?>
                    </td>

                    <td>

                    <?php if (!empty($complaint["image_path"])): ?>

                        <a href="<?php echo e($complaint["image_path"]); ?>"
                           target="_blank" rel="noopener">

                            <img class="complaint-image"
                                 src="<?php echo e($complaint["image_path"]); ?>"
                                 alt="صورة الشكوى"
                                 loading="lazy">

                        </a>

                    <?php else: ?>

                        <span class="empty-value">
                            لا يوجد
                        </span>

                    <?php endif; ?>

                    </td>

                    <td>

                        <span class="status-pill <?php echo e($statusClass); ?>">

                            <?php echo e($status); ?>

                        </span>

                    </td>

                    <td>
                        <?php echo e($complaint["created_at"]); ?>
                    </td>

                    <td>

                        <div class="status-actions">

                            <form
                                action="backend/update-complaint-status.php"
                                method="POST"
                                class="status-form">

                                <input type="hidden"
                                       name="complaint_id"
                                       value="<?php echo e($complaint["id"]); ?>">

                                <input type="hidden"
                                       name="status"
                                       value="قيد التنفيذ">

                                <button type="submit"
                                        class="status-btn progress-btn">
                                    قيد التنفيذ
                                </button>

                            </form>

                            <form
                                action="backend/update-complaint-status.php"
                                method="POST"
                                class="status-form">

                                <input type="hidden"
                                       name="complaint_id"
                                       value="<?php echo e($complaint["id"]); ?>">

                                <input type="hidden"
                                       name="status"
                                       value="تم الحل">

                                <button type="submit"
                                        class="status-btn done-btn">
                                    إنهاء المهمة
                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

            <?php endforeach; ?>

            </tbody>

        </table>

        <?php else: ?>

            <div class="empty-state">
                لا توجد شكاوى مسجلة حتى الآن.
            </div>

        <?php endif; ?>

    </section>

</main>

<footer class="admin-footer">

    بوابة بلدية سيلة الظهر الإلكترونية
    <br>
    مشروع طلابي تجريبي غير رسمي - 2026

</footer>

</body>
</html>
