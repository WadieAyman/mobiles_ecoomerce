<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نيكسوس - @yield('title')</title>
    @yield('styles')
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }

        body {
            background-color: #ffffff;
            color: #1f2937;
            overflow-x: hidden;
        }

        /* Navigation */
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem 8%;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid #f3f4f6;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 800;
            letter-spacing: 1px;
            color: #d97706;
            /* Primary Amber */
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            list-style: none;
        }

        .nav-links a {
            color: #4b5563;
            text-decoration: none;
            transition: color 0.3s;
        }

        .nav-links a:hover {
            color: #d97706;
        }

        .btn-primary {
            background: #f59e0b;
            /* Bright Amber */
            color: #ffffff;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 9999px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s, background-color 0.2s, box-shadow 0.2s;
        }

        .btn-primary:hover {
            background: #d97706;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(245, 158, 11, 0.4);
        }

        /* Hero Section */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8rem 8% 4rem;
            gap: 4rem;
        }

        .hero-text {
            flex: 1;
        }

        .badge {
            background: rgba(245, 158, 11, 0.1);
            color: #d97706;
            padding: 0.5rem 1rem;
            border-radius: 9999px;
            font-size: 0.875rem;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 1.5rem;
            border: 1px solid rgba(245, 158, 11, 0.2);
        }

        .hero-text h1 {
            font-size: 3.5rem;
            line-height: 1.2;
            margin-bottom: 1.5rem;
            font-weight: 800;
            color: #111827;
        }

        .hero-text p {
            color: #4b5563;
            font-size: 1.25rem;
            margin-bottom: 2.5rem;
            max-width: 500px;
            line-height: 1.6;
        }

        .cta-group {
            display: flex;
            gap: 1rem;
        }

        .btn-secondary {
            background: #f3f4f6;
            color: #1f2937;
            padding: 0.75rem 1.5rem;
            border: 1px solid #e5e7eb;
            border-radius: 9999px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
        }

        .btn-secondary:hover {
            background: #e5e7eb;
        }

        .hero-image {
            flex: 1;
            display: flex;
            justify-content: center;
            position: relative;
        }

        .phone-mockup {
            width: 300px;
            height: 600px;
            background: linear-gradient(145deg, #ffffff, #f9fafb);
            border-radius: 40px;
            border: 4px solid #e5e7eb;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .phone-notch {
            position: absolute;
            top: 15px;
            width: 100px;
            height: 20px;
            background-color: #111827;
            border-radius: 10px;
        }

        .glow {
            position: absolute;
            width: 350px;
            height: 350px;
            background: radial-gradient(circle, rgba(245, 158, 11, 0.15) 0%, rgba(255, 255, 255, 0) 70%);
            z-index: -1;
        }

        /* Products Section */
        .products {
            padding: 6rem 8%;
            background-color: #fafafa;
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
            color: #111827;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
        }

        .product-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 24px;
            padding: 2rem;
            transition: transform 0.3s, border-color 0.3s, box-shadow 0.3s;
        }

        .product-card:hover {
            transform: translateY(-5px);
            border-color: #f59e0b;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05);
        }

        .product-image {
            height: 200px;
            background: #f3f4f6;
            border-radius: 16px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #9ca3af;
        }

        .product-card h3 {
            font-size: 1.25rem;
            margin-bottom: 0.5rem;
            color: #111827;
        }

        .price {
            font-size: 1.5rem;
            font-weight: 700;
            color: #d97706;
            margin-bottom: 1rem;
        }

        .specs {
            list-style: none;
            color: #4b5563;
            font-size: 0.875rem;
            margin-bottom: 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        /* Footer Section */
        .footer {
            background-color: #ffffff;
            border-top: 1px solid #e5e7eb;
            padding: 4rem 8% 2rem;
            color: #4b5563;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 2.5rem;
            margin-bottom: 3rem;
        }

        .footer-col h4 {
            color: #111827;
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 1.25rem;
        }

        .footer-desc {
            font-size: 0.9rem;
            line-height: 1.6;
            margin-top: 1rem;
        }

        .footer-links {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .footer-links a {
            color: #4b5563;
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.2s;
        }

        .footer-links a:hover {
            color: #d97706;
        }

        .payment-subtext {
            font-size: 0.85rem;
            margin-bottom: 1rem;
        }

        .payment-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .pay-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.4rem 0.8rem;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 700;
            color: #1f2937;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
            user-select: none;
        }

        .pay-badge.mada {
            color: #005b41;
            border-color: #a7f3d0;
        }

        .pay-badge.applepay {
            color: #000000;
            font-weight: 600;
        }

        .pay-badge.stcpay {
            color: #4f008c;
            border-color: #ddd6fe;
        }

        .pay-badge.tamara {
            color: #000000;
            background: #fef08a;
            border-color: #fde047;
        }

        .pay-badge.tabby {
            color: #000000;
            background: #34d399;
            border-color: #10b981;
        }

        .pay-badge.card {
            color: #1e3a8a;
        }

        .footer-bottom {
            border-top: 1px solid #e5e7eb;
            padding-top: 2rem;
            text-align: center;
            font-size: 0.85rem;
            color: #9ca3af;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero {
                flex-direction: column;
                text-align: center;
                padding-top: 6rem;
            }

            .hero-text h1 {
                font-size: 2.5rem;
            }

            .cta-group {
                justify-content: center;
            }

            .nav-links {
                display: none;
            }
        }
    </style>
</head>

<body>

    <nav>
        <div class="logo">NEXUS</div>
        <ul class="nav-links">
            <li><a href="#home">الرئيسية</a></li>
            <li><a href="#models">المديلات</a></li>
            <li><a href="#features">المميزات</a></li>
            <li><a href="#specs">المواصفات</a></li>
        </ul>
        <button class="btn-primary">اشترِ الآن</button>
    </nav>

    @yield('content')

    <footer class="footer">
        <div class="footer-grid">
            <div class="footer-col">
                <div class="logo">NEXUS</div>
                <p class="footer-desc">وجهتك الأولى لأحدث الهواتف الذكية والتكنولوجيا الرائدة في المملكة العربية
                    السعودية.</p>
            </div>

            <div class="footer-col">
                <h4>روابط سريعة</h4>
                <ul class="footer-links">
                    <li><a href="#home">الرئيسية</a></li>
                    <li><a href="#models">الموديلات</a></li>
                    <li><a href="#features">المميزات</a></li>
                    <li><a href="#specs">المواصفات الفنية</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>العناية بالعملاء</h4>
                <ul class="footer-links">
                    <li><a href="#">تتبع الطلب</a></li>
                    <li><a href="#">سياسة الضمان</a></li>
                    <li><a href="#">الإرجاع والاسترداد</a></li>
                    <li><a href="#">تواصل معنا</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>طرق الدفع المتاحة (السعودية)</h4>
                <p class="payment-subtext">ندعم أفضل طرق الدفع الآمنة والسريعة داخل المملكة:</p>
                <div class="payment-badges">
                    <span class="pay-badge mada">مدى mada</span>
                    <span class="pay-badge applepay">Pay</span>
                    <span class="pay-badge stcpay">stc pay</span>
                    <span class="pay-badge tamara">تمارا tamara</span>
                    <span class="pay-badge tabby">تابي tabby</span>
                    <span class="pay-badge card">فيزا / ماستر</span>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; 2026 NEXUS السعودية. جميع الحقوق محفوظة.</p>
        </div>
    </footer>

</body>

</html>
