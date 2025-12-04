<style>
    :root {
        --primary-color: #2563eb;
        --secondary-color: #1e40af;
        --accent-color: #f59e0b;
        --dark-color: #1e293b;
        --light-color: #f8fafc;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        overflow-x: hidden;
    }

    /* Navbar */
    .navbar {
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(10px);
        box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
        padding: 1rem 0;
        transition: all 0.3s ease;
    }

    .navbar-brand {
        font-weight: 700;
        font-size: 1.5rem;
        color: var(--primary-color) !important;
    }

    .nav-link {
        font-weight: 500;
        margin: 0 0.5rem;
        transition: color 0.3s ease;
    }

    .nav-link:hover {
        color: var(--primary-color) !important;
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        border: none;
        padding: 0.7rem 2rem;
        font-weight: 600;
        border-radius: 50px;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(37, 99, 235, 0.3);
    }

    /* Hero Section */
    .hero-section {
        background: linear-gradient(135deg, #002fff 0%, #000000 100%);
        min-height: 100vh;
        display: flex;
        align-items: center;
        position: relative;
        overflow: hidden;
    }

    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><defs><pattern id="grid" width="100" height="100" patternUnits="userSpaceOnUse"><path d="M 100 0 L 0 0 0 100" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="1"/></pattern></defs><rect width="100%" height="100%" fill="url(%23grid)"/></svg>');
        opacity: 0.3;
    }

    .hero-content {
        position: relative;
        z-index: 2;
        color: white;
    }

    .hero-title {
        font-size: 3.5rem;
        font-weight: 800;
        margin-bottom: 1.5rem;
        line-height: 1.2;
        animation: fadeInUp 0.8s ease;
    }

    .hero-subtitle {
        font-size: 1.3rem;
        margin-bottom: 2rem;
        opacity: 0.95;
        animation: fadeInUp 0.8s ease 0.2s backwards;
    }

    .hero-buttons {
        animation: fadeInUp 0.8s ease 0.4s backwards;
    }

    .btn-hero {
        padding: 1rem 2.5rem;
        font-size: 1.1rem;
        font-weight: 600;
        border-radius: 50px;
        margin: 0.5rem;
        transition: all 0.3s ease;
    }

    .btn-light {
        background: white;
        color: var(--primary-color);
    }

    .btn-light:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
    }

    .btn-outline-light:hover {
        background: white;
        color: var(--primary-color);
        transform: translateY(-3px);
    }

    /* Stats Section */
    .stats-section {
        background: var(--light-color);
        padding: 4rem 0;
        margin-top: -50px;
        position: relative;
        z-index: 3;
    }

    .stat-card {
        background: white;
        padding: 2rem;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        text-align: center;
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
    }

    .stat-number {
        font-size: 3rem;
        font-weight: 800;
        color: var(--primary-color);
        margin-bottom: 0.5rem;
    }

    .stat-label {
        color: #64748b;
        font-weight: 600;
    }

    /* Features Section */
    .features-section {
        padding: 6rem 0;
    }

    .section-title {
        font-size: 2.5rem;
        font-weight: 800;
        margin-bottom: 1rem;
        color: var(--dark-color);
    }

    .section-subtitle {
        color: #64748b;
        font-size: 1.1rem;
        margin-bottom: 4rem;
    }

    .feature-card {
        padding: 2.5rem;
        border-radius: 20px;
        background: white;
        border: 2px solid #e2e8f0;
        transition: all 0.3s ease;
        height: 100%;
    }

    .feature-card:hover {
        border-color: var(--primary-color);
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(37, 99, 235, 0.1);
    }

    .feature-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1.5rem;
        font-size: 2rem;
        color: white;
    }

    .feature-title {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 1rem;
        color: var(--dark-color);
    }

    /* Testimonial Section */
    .testimonial-section {
        background: linear-gradient(135deg, #002fff 0%, #363636 100%);
        padding: 6rem 0;
        color: white;
    }

    .testimonial-card {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        padding: 2.5rem;
        border: 1px solid rgba(255, 255, 255, 0.2);
        height: 100%;
    }

    .testimonial-text {
        font-size: 1.1rem;
        margin-bottom: 1.5rem;
        font-style: italic;
    }

    .testimonial-author {
        font-weight: 700;
        font-size: 1.1rem;
    }

    .testimonial-position {
        opacity: 0.9;
    }

    /* CTA Section */
    .cta-section {
        background: var(--dark-color);
        padding: 5rem 0;
        color: white;
    }

    .cta-title {
        font-size: 2.5rem;
        font-weight: 800;
        margin-bottom: 1rem;
    }

    /* Footer */
    .footer {
        background: #0f172a;
        color: white;
        padding: 4rem 0 2rem;
    }

    .footer-title {
        font-weight: 700;
        margin-bottom: 1.5rem;
        font-size: 1.2rem;
    }

    .footer-link {
        color: #94a3b8;
        text-decoration: none;
        display: block;
        margin-bottom: 0.7rem;
        transition: color 0.3s ease;
    }

    .footer-link:hover {
        color: white;
    }

    .social-icon {
        width: 40px;
        height: 40px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-right: 0.5rem;
        transition: all 0.3s ease;
    }

    .social-icon:hover {
        background: var(--primary-color);
        transform: translateY(-3px);
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (max-width: 768px) {
        .hero-title {
            font-size: 2.5rem;
        }

        .hero-subtitle {
            font-size: 1.1rem;
        }

        .stat-number {
            font-size: 2rem;
        }
    }
</style>
