<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description"
        content="مقاول اسفلت بالقصيم يقدم خدمات سفلتة الطرق، توريد عمال أسفلت، تركيب بندورة وإنترلوك، وتكسير المباني باحترافية وجودة عالية.">
    <meta name="description"
        content="أفضل مقاول أسفلت في القصيم يقدم خدمات سفلتة، توريد عمال، تركيب إنترلوك وتكسير مباني بجودة عالية وأسعار تنافسية.">

    <meta name="keywords"
        content="مقاول اسفلت بالقصيم, سفلتة طرق القصيم, عمال اسفلت القصيم, انترلوك القصيم, تكسير مباني القصيم">
    <!-- Open Graph Meta -->
    <meta property="og:title" content="مقاول أسفلت بالقصيم | مشاريعنا" />
    <meta property="og:description" content="تنفيذ مشاريع سفلتة وطرق في مختلف مدن القصيم بجودة عالية." />
    <meta property="og:image" content="https://example.com/img/project-og.jpg" />
    <meta property="og:url" content="https://yourdomain.com/projects" />
    <meta property="og:type" content="website" />

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="مقاول أسفلت بالقصيم" />
    <meta name="twitter:description" content="خدمات سفلتة وتمهيد متميزة في منطقة القصيم." />
    <meta name="twitter:image" content="https://example.com/img/project-og.jpg" />

    <title>مقاول اسفلت بالقصيم | أفضل خدمات السفلتة</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <link rel="stylesheet" href="./main.css">
</head>

<body>

    <!-- Header -->
    <nav class="navbar navbar-expand-lg bg-light shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">مقاول اسفلت بالقصيم</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link active" href="#">الرئيسية</a></li>
                    <li class="nav-item"><a class="nav-link" href="#services">الخدمات</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">من نحن</a></li>
                    <li class="nav-item"><a class="nav-link" href="#projects">المشاريع</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">تواصل معنا</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('blog.index') }}">المدونات</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero d-flex align-items-center" dir="ltr">
        <div class="container">
            <div class="row ">
                <div class="col-lg-6 text-white " data-aos="fade-right">
                    <h1 class="display-4 fw-bold">مقاول اسفلت بالقصيم</h1>
                    <p class="lead mt-3">
                        خدمات اسفلت متكاملة – توريد عمال اسفلت – تركيب انترلوك – تكسير مباني بأفضل جودة.
                    </p>
                    <a href="#contact" class="btn btn-primary mt-4">تواصل معنا الآن</a>
                </div>
            </div>
        </div>
    </section>



    <!-- Services -->
    <section class="py-5" id="services" style="background-color: var(--thm-light); direction: rtl;">
        <div class="container">
            <div class="section-title text-center mb-5" data-aos="zoom-in">
                <h2 class="creative-heading">
                    <span class="highlight">خدماتنا</span>
                    <div class="divider mx-auto mt-2"></div>
                </h2>
                <p class="text-muted">مجموعة متكاملة من الخدمات الإنشائية لتلبية جميع احتياجات مشاريعكم بأعلى معايير
                    الجودة.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="0">
                    <div class="service-box">
                        <img src="./img/service-3@2x.jpg" alt="تنفيذ أعمال الأسفلت" class="service-img" />
                        <h4>تنفيذ أعمال الأسفلت</h4>
                        <p>نوفر خدمات سفلتة شاملة للطرق والممرات والمواقف بأحدث المعدات وبجودة معتمدة.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
                    <div class="service-box">
                        <img src="./img/service-1@2x.jpg" alt="توريد عمالة متخصصة" class="service-img" />
                        <h4>توريد عمالة متخصصة</h4>
                        <p>توفير عمال أسفلت مدربين لإنجاز الأعمال بسرعة وكفاءة واحترافية.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
                    <div class="service-box">
                        <img src="./img/project-6@2x-1100x500.jpg" alt="تركيب الإنترلوك والبندورة"
                            class="service-img" />
                        <h4>تركيب الإنترلوك والبندورة</h4>
                        <p>تركيب أنيق للإنترلوك والبندورات بإتقان ودقة عالية لنتائج فنية ومميزة.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
                    <div class="service-box">
                        <img src="./img/15.jpg" alt="تكسير وهدم المباني" class="service-img" />
                        <h4>تكسير وهدم المباني</h4>
                        <p>خدمة تكسير وهدم المباني بأمان باستخدام معدات متطورة ومعايير سلامة صارمة.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <!-- About -->
    <section class="rtl-hero-section" id="about">
        <div class="overlay-box">
            <div class="hero-text" data-aos="fade-left">
                <h1 style="color: #f7d76c;">نقدم خدمات الأسفلت <span class="highlight">الإحترافية</span> <span
                        style="color: #f7d76c;">بالقصيم</span></h1>
                <p>حلول متكاملة لسفلتة الطرق، تركيب الإنترلوك، وتكسير المباني بجودة عالية وأسعار منافسة.</p>
                <a href="#contact" class="btn-cta" style="text-align: center;">تواصل معنا الآن</a>
            </div>
        </div>
    </section>




    <!-- Projects -->
    <section class="mt-5 portfolio_style-2" dir="rtl" lang="ar" id="projects">
        <div class="section-title text-center mb-5" data-aos="zoom-in">
            <h2 class="creative-heading">
                <span class="highlight">مشاريعنا في القصيم</span>
                <div class="divider mx-auto mt-2"></div>
            </h2>
            <p class="text-muted">نفذنا العديد من مشاريع الأسفلت والتمهيد في منطقة القصيم، بما في ذلك بريدة، عنيزة،
                الرس، والمناطق المجاورة، بجودة عالية ومعايير تنفيذ دقيقة.</p>
        </div>

        <ul class="portfolio_grid">
            <li class="portfolio_grid--item">
                <div class="item">
                    <img src="./img/project-5@2x-420x312.jpg" alt="مشروع سفلتة خرسانية في بريدة القصيم" />
                    <div class="info">
                        <span class="category">أسفلت</span>
                        <a href="#">مشروع خرسانة أسفلتية ببريدة</a>
                    </div>
                </div>
            </li>
            <li class="portfolio_grid--item">
                <div class="item">
                    <img src="./img/project-4@2x-795x525.jpg" alt="سفلتة مواقف سيارات في عنيزة" />
                    <div class="info">
                        <span class="category">أسفلت</span>
                        <a href="#">مواقف سيارات في عنيزة</a>
                    </div>
                </div>
            </li>
            <li class="portfolio_grid--item">
                <div class="item">
                    <img src="./img/service-1@2x.jpg" alt="تمهيد مداخل منازل في الرس" />
                    <div class="info">
                        <span class="category">أسفلت</span>
                        <a href="#">مداخل منازل في الرس</a>
                    </div>
                </div>
            </li>
            <li class="portfolio_grid--item">
                <div class="item">
                    <img src="./img/project-6@2x-1100x500.jpg" alt="سفلتة مدخل منشأة صناعية بالقصيم" />
                    <div class="info">
                        <span class="category">أسفلت</span>
                        <a href="#">مدخل منشأة صناعية</a>
                    </div>
                </div>
            </li>
            <li class="portfolio_grid--item">
                <div class="item">
                    <img src="./img/work-2.jpg" alt="إنشاء ساحة عامة في البدائع القصيم" />
                    <div class="info">
                        <span class="category">أسفلت</span>
                        <a href="#">ساحة عامة في البدائع</a>
                    </div>
                </div>
            </li>
            <li class="portfolio_grid--item">
                <div class="item">
                    <img src="./img/project-6@2x-1100x500.jpg" alt="صيانة طرق في محافظة البكيرية بالقصيم" />
                    <div class="info">
                        <span class="category">أسفلت</span>
                        <a href="#">صيانة طرق بالبكيرية</a>
                    </div>
                </div>
            </li>
        </ul>
    </section>






    <!-- Contact -->
    <section class="py-5 bg-light" id="contact">
        <div class="container" data-aos="fade-up">
            <h2 class="text-center mb-5 fw-bold" style="color: var(--thm-dark);">تواصل معنا</h2>

            <!-- Contact Form -->
            <form id="contactForm" class="col-lg-8 mx-auto bg-white p-4 p-md-5 rounded-4 shadow-sm contact-form">
                <div class="mb-4" data-aos="fade-up" data-aos-delay="100">
                    <label class="form-label">الاسم <i class="bi bi-person-fill ms-2"></i></label>
                    <input type="text" class="form-control form-control-lg" id="name"
                        placeholder="اكتب اسمك" required>
                </div>
                <div class="mb-4" data-aos="fade-up" data-aos-delay="200">
                    <label class="form-label">رقم الجوال <i class="bi bi-phone-fill ms-2"></i></label>
                    <input type="tel" class="form-control form-control-lg" id="phone"
                        placeholder="05XXXXXXXX" required>
                </div>
                <div class="mb-4" data-aos="fade-up" data-aos-delay="300">
                    <label class="form-label">الخدمة المطلوبة <i class="bi bi-hammer ms-2"></i></label>
                    <select class="form-select form-select-lg" id="service" required>
                        <option selected disabled>اختر خدمة</option>
                        <option>سفلتة</option>
                        <option>توريد عمال</option>
                        <option>انترلوك</option>
                        <option>تكسير مباني</option>
                    </select>
                </div>
                <div class="text-center mt-4" data-aos="fade-up" data-aos-delay="400">
                    <button type="submit" class="btn btn-gold px-5 py-2 rounded-pill">إرسال الطلب</button>
                </div>
            </form>
        </div>

        <!-- Success Modal -->
        <div class="modal fade" id="successModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content text-center p-4">
                    <div class="modal-body">
                        <i class="bi bi-check-circle-fill text-success display-4 mb-3"></i>
                        <h5 class="mb-2">تم إرسال طلبك بنجاح!</h5>
                        <p>سوف يتم التواصل معك قريبًا عبر واتساب.</p>
                        <button type="button" class="btn btn-primary mt-2" data-bs-dismiss="modal">إغلاق</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>جميع الحقوق محفوظة © 2025 | مقاول اسفلت بالقصيم</p>
        </div>
    </footer>
    <!-- Scroll to Top Button -->
    <button id="scrollTopBtn" class="scroll-top rounded-circle">
        <i class="bi bi-arrow-up"></i>
    </button>

    <!-- Floating WhatsApp and Call Buttons -->
    <div class="floating-buttons">
        <a href="https://wa.me/966540744945" target="_blank" class="float-btn whatsapp" title="راسلنا واتساب">
            <i class="bi bi-whatsapp"></i>
        </a>
        <a href="tel:+966 54 074 4945" class="float-btn call" title="اتصل الآن">
            <i class="bi bi-telephone-fill"></i>
        </a>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000
        });
    </script>
    <script>
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const name = document.getElementById('name').value.trim();
            const phone = document.getElementById('phone').value.trim();
            const service = document.getElementById('service').value;

            // WhatsApp number to receive the message
            const recipientNumber = "966 54 074 4945";

            // Message format
            const message = `👤 الاسم: ${name}%0A📞 رقم الجوال: ${phone}%0A🛠️ الخدمة المطلوبة: ${service}`;

            // Open WhatsApp link
            const whatsappLink = `https://wa.me/${recipientNumber}?text=${message}`;
            window.open(whatsappLink, '_blank');

            // Show success modal
            const modal = new bootstrap.Modal(document.getElementById('successModal'));
            modal.show();

            // Optional: reset form after sending
            this.reset();
        });
    </script>
    <script>
        // Show or hide scroll-to-top button
        const scrollTopBtn = document.getElementById("scrollTopBtn");

        window.addEventListener("scroll", () => {
            if (window.scrollY > 200) {
                scrollTopBtn.style.display = "flex";
            } else {
                scrollTopBtn.style.display = "none";
            }
        });

        scrollTopBtn.addEventListener("click", () => {
            window.scrollTo({
                top: 0,
                behavior: "smooth"
            });
        });
    </script>


</body>

</html>
