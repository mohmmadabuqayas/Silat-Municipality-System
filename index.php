<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <meta name="description" content="بوابة بلدية سيلة الظهر الإلكترونية لخدمات المواطنين والشكاوى والإعلانات البلدية.">

  <title>بوابة بلدية سيلة الظهر</title>

  <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css">
  <link rel="stylesheet" href="style.css">
</head>

<body>

  <header class="site-header">
    <nav class="navbar" aria-label="التنقل الرئيسي">

      <a class="brand" href="#home">
        <img class="brand-logo" src="images/silat-logo.png" alt="شعار بلدية سيلة الظهر">

        <span class="brand-title">
          بوابة بلدية سيلة الظهر
        </span>
      </a>

      <button class="menu-toggle" type="button"
              aria-label="فتح القائمة"
              aria-expanded="false"
              aria-controls="navLinks">
        <span></span>
        <span></span>
        <span></span>
      </button>

      <ul class="nav-links" id="navLinks">
        <li><a href="#home">الرئيسية</a></li>
        <li><a href="#services">الخدمات الإلكترونية</a></li>
        <li><a href="#complaints">الشكاوى</a></li>
        <li><a href="#news">الأخبار والإعلانات</a></li>
        <li><a href="#map">الخريطة</a></li>
        <li><a href="#contact">تواصل معنا</a></li>

        <li>
          <a class="admin-login-btn" href="admin-login.php">
            دخول الموظفين
          </a>
        </li>

        <li class="theme-toggle-item">
          <button class="theme-toggle" type="button"
                  aria-label="تفعيل الوضع الليلي">
            <span class="theme-icon" aria-hidden="true"></span>
          </button>
        </li>
      </ul>

    </nav>
  </header>

  <main>

    <!-- الصفحة الرئيسية -->

    <section class="hero" id="home">

      <div class="hero-overlay"></div>

      <div class="hero-content">

        <p class="hero-kicker">&#1587;&#1610;&#1604;&#1577; &#1575;&#1604;&#1592;&#1607;&#1585; | &#1575;&#1604;&#1582;&#1583;&#1605;&#1575;&#1578; &#1575;&#1604;&#1576;&#1604;&#1583;&#1610;&#1577; &#1575;&#1604;&#1573;&#1604;&#1603;&#1578;&#1585;&#1608;&#1606;&#1610;&#1577;</p>

        <h1>بوابة بلدية سيلة الظهر الإلكترونية</h1>

        <p class="hero-subtitle">
          خدمات بلدية سهلة وسريعة للمواطنين في مكان واحد
        </p>

        <p class="hero-description">
          منصة إلكترونية لتقديم الشكاوى واستعراض الخدمات
          ومتابعة المعاملات والإعلانات البلدية،
          لخدمة أهالي سيلة الظهر.
        </p>

        <div class="hero-actions">

          <a class="btn btn-primary" href="#complaints">
            تقديم شكوى
          </a>

          <a class="btn btn-secondary" href="#services">
            استعراض الخدمات
          </a>

        </div>

      </div>

    </section>

    <section class="section quick-strip">

      <div class="container strip-grid">

        <div>
          <span class="section-label">خدمات قريبة</span>

          <h2>إنجاز معاملاتك البلدية بسرعة ووضوح</h2>
        </div>

        <p>
          صممت البوابة لتقليل وقت الانتظار
          وتسهيل التواصل بين المواطن والبلدية.
        </p>

      </div>

    </section>

    <!-- الخدمات الإلكترونية -->

    <section class="section services-section" id="services">

      <div class="container">

        <div class="section-heading reveal">

          <span class="section-label">
            الخدمات الإلكترونية
          </span>

          <h2>الخدمات البلدية</h2>

          <p>
            يمكن تقديم الشكاوى إلكترونياً،
            وباقي الخدمات قيد التطوير.
          </p>

        </div>

        <div class="services-grid">

          <article class="service-card">

            <div class="service-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24">
                <path d="M4 7h16M6 11h12M8 15h8M5 19h14M7 3h10"/>
              </svg>
            </div>

            <h3>دفع فواتير البلدية</h3>

            <p>استعراض المستحقات ودفع الفواتير البلدية.</p>

            <button class="btn-card service-action"
                    type="button"
                    data-service="دفع فواتير البلدية">
              قريباً
            </button>

          </article>

          <article class="service-card">

            <div class="service-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24">
                <path d="M12 3l9 5-9 5-9-5 9-5zM5 11v6l7 4 7-4v-6"/>
              </svg>
            </div>

            <h3>تقديم شكوى</h3>

            <p>إرسال شكوى مرفقة بالتفاصيل والصورة.</p>

            <button class="btn-card service-action"
                    type="button"
                    data-service="تقديم شكوى">
              ابدأ الخدمة
            </button>

          </article>

          <article class="service-card">

            <div class="service-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24">
                <path d="M4 20h16M6 20V9l6-5 6 5v11M10 20v-6h4v6"/>
              </svg>
            </div>

            <h3>طلب رخصة بناء</h3>

            <p>تقديم طلب رخصة بناء ومتابعة المعاملة.</p>

            <button class="btn-card service-action"
                    type="button"
                    data-service="طلب رخصة بناء">
              قريباً
            </button>

          </article>

          <article class="service-card">

            <div class="service-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24">
                <path d="M5 20V6h14v14M8 10h8M8 14h8M8 18h4M9 6V4h6v2"/>
              </svg>
            </div>

            <h3>طلب رخصة محل تجاري</h3>

            <p>تقديم طلب ترخيص النشاط التجاري.</p>

            <button class="btn-card service-action"
                    type="button"
                    data-service="طلب رخصة محل تجاري">
              قريباً
            </button>

          </article>

          <article class="service-card">

            <div class="service-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24">
                <path d="M5 12a7 7 0 0 1 12-5l2 2M19 12a7 7 0 0 1-12 5l-2-2M17 7h2V5M5 19v-2h2"/>
              </svg>
            </div>

            <h3>تجديد رخصة</h3>

            <p>تجديد الرخص البلدية القائمة.</p>

            <button class="btn-card service-action"
                    type="button"
                    data-service="تجديد رخصة">
              قريباً
            </button>

          </article>

          <article class="service-card">

            <div class="service-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24">
                <path d="M7 3v4M17 3v4M4 8h16M5 5h14v15H5zM8 12h3M13 12h3M8 16h3"/>
              </svg>
            </div>

            <h3>حجز موعد</h3>

            <p>اختيار موعد مناسب لمراجعة البلدية.</p>

            <button class="btn-card service-action"
                    type="button"
                    data-service="حجز موعد">
              قريباً
            </button>

          </article>

          <article class="service-card">

            <div class="service-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24">
                <path d="M6 3h9l3 3v15H6zM15 3v4h4M9 11h6M9 15h6M9 19h3"/>
              </svg>
            </div>

            <h3>طلب وثيقة رسمية</h3>

            <p>طلب الإفادات والوثائق البلدية.</p>

            <button class="btn-card service-action"
                    type="button"
                    data-service="طلب وثيقة رسمية">
              قريباً
            </button>

          </article>

          <article class="service-card">

            <div class="service-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24">
                <path d="M4 5h16v14H4zM7 9h10M7 13h6M7 17h4M16 15l2 2 3-4"/>
              </svg>
            </div>

            <h3>متابعة حالة الطلب</h3>

            <p>متابعة آخر تحديثات الطلبات والشكاوى.</p>

            <button class="btn-card service-action"
                    type="button"
                    data-service="متابعة حالة الطلب">
              قريباً
            </button>

          </article>

        </div>

      </div>

    </section>

    <!-- نظام الشكاوى -->

    <section class="section complaints-section" id="complaints">

      <div class="container split-layout complaints-layout">

        <div class="section-copy complaint-copy reveal">

          <span class="section-label">إدارة الشكاوى</span>

          <h2>نظام استقبال الشكاوى ومتابعتها</h2>

          <p>
            يتم تسجيل الشكوى مع بيانات المواطن والصورة،
            وتحويلها إلى لوحة الإدارة لمراجعتها ومعالجتها.
            استخدم بيانات تجريبية فقط.
          </p>

          <div class="status-grid">

            <div class="status-card reveal">
              <span class="status-dot"></span>
              <strong>قيد المراجعة</strong>
              <p>استلام الشكوى والتحقق من بياناتها.</p>
            </div>

            <div class="status-card reveal">
              <span class="status-dot"></span>
              <strong>قيد التنفيذ</strong>
              <p>العمل على معالجة الشكوى.</p>
            </div>

            <div class="status-card reveal">
              <span class="status-dot"></span>
              <strong>تم الحل</strong>
              <p>إغلاق الشكوى بعد إنجاز المعالجة.</p>
            </div>

          </div>

        </div>

        <form class="portal-form complaint-form reveal"
              id="complaintForm"
              action="backend/submit-complaint.php"
              method="POST"
              enctype="multipart/form-data"
              novalidate>

          <div class="form-grid">

            <label>
              <span>الاسم الكامل</span>

              <input type="text"
                     name="citizen_name"
                     required>
            </label>

            <label>
              <span>رقم الهاتف</span>

              <input type="tel"
                     name="phone"
                     required>
            </label>

            <label>

              <span>نوع الشكوى</span>

              <select name="complaint_type" required>

                <option value="">اختر نوع الشكوى</option>
                <option>نفايات ونظافة</option>
                <option>طرق وأرصفة</option>
                <option>إنارة عامة</option>
                <option>مياه وصرف صحي</option>
                <option>تعديات وتنظيم</option>

              </select>

            </label>

            <label>

              <span>رفع صورة</span>

              <input class="file-input"
                     type="file"
                     name="complaint_image"
                     id="photoInput"
                     accept="image/*">

              <span class="file-label" id="fileLabel">
                اختيار صورة
              </span>

            </label>

            <label class="full-row">

              <span>وصف المشكلة</span>

              <textarea name="description"
                        rows="5"
                        required></textarea>

            </label>

            <div class="full-row location-row">

              <span>تحديد الموقع</span>

              <button class="location-button"
                      type="button"
                      id="locationButton">
                تحديد الموقع التقريبي
              </button>

              <input type="hidden"
                     name="area"
                     id="areaInput"
                     value="غير محدد">

            </div>

          </div>

          <button class="btn btn-primary form-submit"
                  type="submit">
            إرسال الشكوى
          </button>

          <p class="form-message"
             id="complaintMessage"
             role="status">

            <?php
            echo (
              isset($_GET["complaint"]) &&
              $_GET["complaint"] === "success"
            ) ? "تم استلام الشكوى بنجاح." : "";
            ?>

          </p>

        </form>

      </div>

    </section>

    <!-- حساب المواطن -->

    <section class="section citizen-section" id="citizen">

      <div class="container dashboard-preview reveal">

        <div class="dashboard-copy">

          <span class="section-label">حساب المواطن</span>

          <h2>نموذج تجريبي للوحة المواطن</h2>

          <p>
            واجهة تعرض الطلبات والشكاوى والفواتير
            والتنبيهات والمواعيد.
          </p>

        </div>

        <div class="citizen-board">

          <div class="profile-chip">

            <span class="avatar">م</span>

            <div>
              <strong>محمد من سيلة الظهر</strong>
              <p>حساب مواطن تجريبي</p>
            </div>

          </div>

          <div class="citizen-grid">

            <div>
              <strong>طلباتي</strong>
              <span>٤ طلبات</span>
            </div>

            <div>
              <strong>شكاويي</strong>
              <span>٢ شكوى</span>
            </div>

            <div>
              <strong>الفواتير</strong>
              <span>فاتورة واحدة</span>
            </div>

            <div>
              <strong>الإشعارات</strong>
              <span>٧ تنبيهات</span>
            </div>

            <div>
              <strong>المواعيد</strong>
              <span>موعد قريب</span>
            </div>

            <div>
              <strong>بياناتي الشخصية</strong>
              <span>محدثة</span>
            </div>

          </div>

        </div>

      </div>

    </section>

    <!-- مؤشرات البلدية -->

    <section class="section admin-section" id="admin">

      <div class="container">

        <div class="section-heading reveal">

          <span class="section-label">لوحة البلدية</span>

          <h2>مؤشرات تجريبية للمعالجة</h2>

          <p>
            نموذج توضيحي للإحصائيات وحالات الطلبات.
          </p>

        </div>

        <div class="stats-grid reveal" id="statsGrid">

          <div class="stat-card">

            <span>عدد الشكاوى</span>

            <strong class="count" data-target="128">٠</strong>

          </div>

          <div class="stat-card">

            <span>الطلبات الجديدة</span>

            <strong class="count" data-target="42">٠</strong>

          </div>

          <div class="stat-card">

            <span>الطلبات المنجزة</span>

            <strong class="count" data-target="316">٠</strong>

          </div>

          <div class="stat-card">

            <span>متوسط أيام المعالجة</span>

            <strong class="count" data-target="3">٠</strong>

          </div>

          <div class="stat-card">

            <span>أكثر المناطق بلاغاً</span>

            <strong>وسط البلد</strong>

          </div>

        </div>

        <div class="requests-table reveal">

          <table>

            <thead>

              <tr>
                <th>رقم الطلب</th>
                <th>نوع الطلب</th>
                <th>المواطن</th>
                <th>الحالة</th>
                <th>التاريخ</th>
              </tr>

            </thead>

            <tbody>

              <tr>
                <td>١٠٢٤</td>
                <td>رخصة بناء</td>
                <td>مواطن تجريبي ١</td>
                <td><span class="badge">قيد المراجعة</span></td>
                <td>١١ حزيران ٢٠٢٦</td>
              </tr>

              <tr>
                <td>١٠٢٥</td>
                <td>شكوى إنارة</td>
                <td>مواطن تجريبي ٢</td>
                <td><span class="badge">قيد التنفيذ</span></td>
                <td>١٠ حزيران ٢٠٢٦</td>
              </tr>

              <tr>
                <td>١٠٢٦</td>
                <td>وثيقة رسمية</td>
                <td>مواطن تجريبي ٣</td>
                <td><span class="badge">تم الحل</span></td>
                <td>٩ حزيران ٢٠٢٦</td>
              </tr>

            </tbody>

          </table>

        </div>

      </div>

    </section>

    <!-- الأخبار والإعلانات -->

    <section class="section news-section" id="news">

      <div class="container">

        <div class="section-heading reveal">

          <span class="section-label">
            الأخبار والإعلانات
          </span>

          <h2>نماذج تجريبية للأخبار البلدية</h2>

          <p>هذه الإعلانات أمثلة وليست أخباراً رسمية.</p>

        </div>

        <div class="news-grid">

          <article class="news-card reveal">
            <time datetime="2026-06-11">١١ حزيران ٢٠٢٦</time>
            <h3>حملة نظافة</h3>
            <p>مثال على إعلان حملة نظافة في أحياء البلدة.</p>
          </article>

          <article class="news-card reveal">
            <time datetime="2026-06-10">١٠ حزيران ٢٠٢٦</time>
            <h3>صيانة الطرق</h3>
            <p>مثال على إعلان أعمال صيانة وتعبيد الطرق.</p>
          </article>

          <article class="news-card reveal">
            <time datetime="2026-06-08">٨ حزيران ٢٠٢٦</time>
            <h3>طلبات رخص البناء</h3>
            <p>نموذج إعلان لاستقبال طلبات رخص البناء.</p>
          </article>

          <article class="news-card reveal">
            <time datetime="2026-06-07">٧ حزيران ٢٠٢٦</time>
            <h3>إعلان للمواطنين</h3>
            <p>نموذج إعلان يتعلق بالخدمات الإلكترونية.</p>
          </article>

        </div>

      </div>

    </section>

    <!-- خريطة سيلة الظهر -->

    <section class="map-section" id="map">

      <div class="map-container">

        <div class="map-box reveal">

          <div id="qabatiyaMap"
               aria-label="خريطة بلدة سيلة الظهر">
          </div>

        </div>

        <div class="map-content reveal">

          <span class="section-badge">
            الخريطة التفاعلية
          </span>

          <h2>خريطة بلدة سيلة الظهر</h2>

          <p>
            خريطة تفاعلية تعرض موقع بلدة سيلة الظهر
            في محافظة جنين، والشوارع والمناطق
            الرئيسية المحيطة بها.
          </p>

          <ul class="map-legend">

            <li>
              <span class="legend-dot complaints"></span>
              مركز بلدة سيلة الظهر التقريبي
            </li>

          </ul>

          <p>
            يمكن تكبير الخريطة وتصغيرها والتنقل
            بين المناطق بسهولة.
          </p>

        </div>

      </div>

    </section>

    <!-- التواصل -->

    <section class="section contact-section" id="contact">

      <div class="container split-layout">

        <div class="section-copy reveal">

          <span class="section-label">
            تواصل معنا
          </span>

          <h2>معلومات بلدية سيلة الظهر</h2>

          <div class="contact-list">

            <p>
              <strong>رقم الهاتف</strong>
              <span>04-2505997</span>
            </p>

            <p>
              <strong>البريد الإلكتروني</strong>
              <span>selat.mun@gmail.com</span>
            </p>

            <p>
              <strong>العنوان</strong>
              <span>سيلة الظهر، محافظة جنين، فلسطين</span>
            </p>

            <p>
              <strong>أوقات الدوام</strong>
              <span>السبت إلى الخميس، 8 صباحاً - 2 ظهراً (بحاجة للتأكيد)</span>
            </p>

          </div>

          <button class="btn btn-secondary whatsapp-button"
                  type="button"
                  disabled>
            تواصل عبر واتساب - قريباً
          </button>

        </div>

        <form class="portal-form contact-form reveal">

          <p>نموذج تجريبي - خدمة التواصل قيد التطوير.</p>

          <div class="form-grid">

            <label>
              <span>الاسم</span>
              <input type="text" required>
            </label>

            <label>
              <span>رقم الهاتف</span>
              <input type="tel" required>
            </label>

            <label class="full-row">
              <span>موضوع الرسالة</span>
              <input type="text" required>
            </label>

            <label class="full-row">
              <span>نص الرسالة</span>
              <textarea rows="5" required></textarea>
            </label>

          </div>

          <button class="btn btn-primary form-submit"
                  type="submit">
            إرسال الرسالة
          </button>

        </form>

      </div>

    </section>

  </main>

  <!-- نهاية الموقع -->

  <footer class="site-footer">

    <div class="container footer-grid">

      <div class="footer-brand">

        <img src="images/silat-logo.png" alt="شعار بلدية سيلة الظهر">

        <h2>بلدية سيلة الظهر</h2>

        <p>
          بوابة إلكترونية لخدمة المواطنين
          وتعزيز التواصل البلدي.
        </p>

      </div>

      <div>

        <h3>روابط سريعة</h3>

        <a href="#home">الرئيسية</a>
        <a href="#news">الأخبار والإعلانات</a>
        <a href="#contact">تواصل معنا</a>

      </div>

      <div>

        <h3>الخدمات</h3>

        <a href="#services">الخدمات الإلكترونية</a>
        <a href="#complaints">تقديم شكوى</a>
        <a href="#citizen">حساب المواطن</a>

      </div>

      <div>

        <h3>معلومات التواصل</h3>

        <p>سيلة الظهر، محافظة جنين، فلسطين</p>

        <p>04-2505997</p>

        <p>selat.mun@gmail.com</p>

      </div>

    </div>

    <div class="copyright">

      بوابة بلدية سيلة الظهر الإلكترونية - 2026
      <br>
      مشروع طلابي تجريبي غير رسمي، تطوير مبني على
      <a href="https://github.com/Akthamturk/portal">
        المشروع الأصلي
      </a>

    </div>

  </footer>

  <!-- نافذة الخدمات -->

  <div class="modal" id="serviceModal" aria-hidden="true">

    <div class="modal-backdrop" data-close-modal></div>

    <div class="modal-panel"
         role="dialog"
         aria-modal="true"
         aria-labelledby="modalTitle">

      <button class="modal-close"
              type="button"
              aria-label="إغلاق النافذة"
              data-close-modal>
        ×
      </button>

      <span class="section-label">خدمة إلكترونية</span>

      <h2 id="modalTitle">بدء الخدمة</h2>

      <p id="modalText">
        هذه الخدمة قيد التطوير.
      </p>

      <button class="btn btn-primary"
              type="button"
              data-close-modal>
        حسناً
      </button>

    </div>

  </div>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>

  <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

  <script src="script.js"></script>

</body>
</html>
