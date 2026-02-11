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
                    <li class="nav-item"><a class="nav-link active" href="/">الرئيسية</a></li>
                    <li class="nav-item"><a class="nav-link" href="/#services">الخدمات</a></li>
                    <li class="nav-item"><a class="nav-link" href="/#about">من نحن</a></li>
                    <li class="nav-item"><a class="nav-link" href="/#projects">المشاريع</a></li>
                    <li class="nav-item"><a class="nav-link" href="/#contact">تواصل معنا</a></li>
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
                    <a href="/#contact" class="btn btn-primary mt-4">تواصل معنا الآن</a>
                </div>
            </div>
        </div>
    </section>



    <!-- Services -->
    <section class="py-5" id="blog" style="background-color: var(--thm-light); direction: rtl;">
        <div class="container">

            <!-- عنوان السيكشن -->
            <div class="section-title text-center mb-5" data-aos="zoom-in">
                <h2 class="creative-heading">
                    <span class="highlight">مدوناتنا</span>
                    <div class="divider mx-auto mt-2"></div>
                </h2>
                <p class="text-muted">
                    اطلع على أحدث المقالات والنصائح في مجال الإنشاءات والتشطيبات.
                </p>
            </div>

            <div class="row g-4">

                <!-- كارت مقال -->
                @foreach ($blogs as $blog)
                    <div class="col-md-6 col-lg-4" data-aos="fade-up">
                        <div class="blog-card h-100 shadow-sm">

                            <div class="blog-image">
                                <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}"
                                    class="img-fluid w-100">
                            </div>

                            <div class="blog-content p-4">

                                <!-- تاريخ النشر -->
                                <span class="blog-date text-muted small d-block mb-2">
                                    {{ $blog->created_at->format('d M Y') }}
                                </span>

                                <!-- عنوان المقال -->
                                <h5 class="blog-title mb-3">
                                    {{ $blog->title }}
                                </h5>

                                <!-- وصف مختصر من المحتوى -->
                                <p class="blog-desc text-muted mb-3">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($blog->content), 120) }}
                                </p>

                                <!-- زرار التفاصيل -->
                                <a href="{{ route('blog.show', $blog->id) }}" class="btn btn-outline-primary btn-sm">
                                    اقرأ المزيد
                                </a>

                            </div>
                        </div>
                    </div>
                @endforeach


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
