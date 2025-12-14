<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ECOSOUND AI - Environmental Sound Monitoring System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="public/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">
                <img src="public/images/denr-logo.png" alt="DENR Logo" class="me-2" style="height: 30px;">
                ECOSOUND AI
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#features">Features</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#how-it-works">How It Works</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>
                    <li class="nav-item ms-2">
                        <a class="btn btn-outline-light me-2" href="login.php">
                            <i class="fas fa-sign-in-alt me-1"></i>Login
                        </a>
                        <a class="btn btn-light" href="register.php">
                            <i class="fas fa-user-plus me-1"></i>Register
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="py-5 bg-light hero-section">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold text-success">Protect Forests Using AI</h1>
                    <p class="lead">ECOSOUND AI is a revolutionary web-based environmental monitoring system that detects illegal logging activities through advanced sound classification technology.</p>
                    <div class="mt-4">
                        <a href="login.php" class="btn btn-success btn-lg me-2">
                            <i class="fas fa-user-shield me-1"></i>Access Dashboard
                        </a>
                        <a href="#how-it-works" class="btn btn-outline-success btn-lg">
                            <i class="fas fa-info-circle me-1"></i>Learn More
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <img src="public/images/forest-protection.png" alt="Forest Protection" class="img-fluid rounded shadow">
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-5">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Key Features</h2>
                <p class="text-muted">Discover how ECOSOUND AI revolutionizes forest protection</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-success shadow-sm">
                        <div class="card-body text-center">
                            <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                <i class="fas fa-headphones text-success fa-2x"></i>
                            </div>
                            <h5 class="card-title mt-3">AI Sound Classification</h5>
                            <p class="card-text">Advanced machine learning algorithms detect illegal logging sounds like chainsaws, vehicles, and explosions with high accuracy.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-success shadow-sm">
                        <div class="card-body text-center">
                            <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                <i class="fas fa-bell text-success fa-2x"></i>
                            </div>
                            <h5 class="card-title mt-3">Real-Time Alerts</h5>
                            <p class="card-text">Instant notifications when suspicious activities are detected, enabling rapid response from forest rangers and authorities.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-success shadow-sm">
                        <div class="card-body text-center">
                            <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                <i class="fas fa-chart-line text-success fa-2x"></i>
                            </div>
                            <h5 class="card-title mt-3">Analytics & Reports</h5>
                            <p class="card-text">Comprehensive dashboards and detailed reports help authorities understand logging patterns and take preventive measures.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-success shadow-sm">
                        <div class="card-body text-center">
                            <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                <i class="fas fa-shield-alt text-success fa-2x"></i>
                            </div>
                            <h5 class="card-title mt-3">Role-Based Access</h5>
                            <p class="card-text">Secure access control with distinct roles for administrators and forest monitors, ensuring appropriate permissions.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-success shadow-sm">
                        <div class="card-body text-center">
                            <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                <i class="fas fa-cloud-upload-alt text-success fa-2x"></i>
                            </div>
                            <h5 class="card-title mt-3">Audio Upload & Streaming</h5>
                            <p class="card-text">Support for both file uploads and live audio streaming for continuous monitoring of forest environments.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-success shadow-sm">
                        <div class="card-body text-center">
                            <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                <i class="fas fa-cogs text-success fa-2x"></i>
                            </div>
                            <h5 class="card-title mt-3">Configurable Thresholds</h5>
                            <p class="card-text">Adjustable confidence thresholds for alerts, allowing customization based on specific forest environments.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section id="how-it-works" class="py-5 bg-light">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h2 class="fw-bold">How ECOSOUND AI Works</h2>
                <p class="text-muted">Our innovative approach to forest protection</p>
            </div>
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <img src="public/images/how-it-works.png" alt="How It Works" class="img-fluid rounded shadow">
                </div>
                <div class="col-lg-6">
                    <div class="step mb-4">
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">1</div>
                            <h5 class="ms-3 mb-0">Audio Collection</h5>
                        </div>
                        <p class="ms-5 ps-2 mt-2">Microphones placed strategically in forest areas continuously collect environmental sounds.</p>
                    </div>
                    <div class="step mb-4">
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">2</div>
                            <h5 class="ms-3 mb-0">AI Analysis</h5>
                        </div>
                        <p class="ms-5 ps-2 mt-2">Our advanced machine learning model analyzes sounds in real-time to identify potential illegal logging activities.</p>
                    </div>
                    <div class="step mb-4">
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">3</div>
                            <h5 class="ms-3 mb-0">Alert Generation</h5>
                        </div>
                        <p class="ms-5 ps-2 mt-2">When suspicious sounds are detected with high confidence, alerts are sent to forest rangers and authorities.</p>
                    </div>
                    <div class="step">
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">4</div>
                            <h5 class="ms-3 mb-0">Action & Reporting</h5>
                        </div>
                        <p class="ms-5 ps-2 mt-2">Authorities respond to alerts and our system generates detailed reports for long-term analysis and prevention strategies.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Technology Stack -->
    <section class="py-5">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Technology Stack</h2>
                <p class="text-muted">Built with modern technologies for reliability and scalability</p>
            </div>
            <div class="row g-4">
                <div class="col-md-3 col-6">
                    <div class="p-3 bg-light rounded text-center h-100">
                        <i class="fab fa-php fa-3x text-success mb-3"></i>
                        <h5>PHP</h5>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="p-3 bg-light rounded text-center h-100">
                        <i class="fab fa-js fa-3x text-success mb-3"></i>
                        <h5>JavaScript</h5>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="p-3 bg-light rounded text-center h-100">
                        <i class="fas fa-database fa-3x text-success mb-3"></i>
                        <h5>MySQL</h5>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="p-3 bg-light rounded text-center h-100">
                        <i class="fab fa-python fa-3x text-success mb-3"></i>
                        <h5>Python AI</h5>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-5 bg-light">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2 class="fw-bold">About ECOSOUND AI</h2>
                    <p>ECOSOUND AI bridges artificial intelligence and environmental protection by providing a proactive solution against illegal logging through real-time sound intelligence.</p>
                    <p>Our mission is to empower forest protection agencies with cutting-edge technology to preserve our planet's precious forests for future generations.</p>
                    <div class="row mt-4">
                        <div class="col-sm-6">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                <span>Real-time monitoring</span>
                            </div>
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                <span>High accuracy detection</span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                <span>User-friendly dashboard</span>
                            </div>
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                <span>Scalable deployment</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <img src="public/images/about-team.png" alt="Team" class="img-fluid rounded shadow">
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="py-5">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h2 class="fw-bold">What Our Users Say</h2>
                <p class="text-muted">Feedback from forest protection agencies</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <div class="text-warning mb-2">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                            <p class="card-text">"ECOSOUND AI has revolutionized our forest monitoring efforts. We've been able to detect and respond to illegal logging activities 3x faster than before."</p>
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    <i class="fas fa-user-circle fa-2x text-success"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0">Dr. Maria Santos</h6>
                                    <small class="text-muted">Chief Forest Officer, DENR</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <div class="text-warning mb-2">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                            </div>
                            <p class="card-text">"The accuracy of the sound classification is impressive. False positives are rare, and the real-time alerts have helped us prevent several illegal logging incidents."</p>
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    <i class="fas fa-user-circle fa-2x text-success"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0">James Rodriguez</h6>
                                    <small class="text-muted">Forest Ranger, Protected Areas Office</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <div class="text-warning mb-2">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                            <p class="card-text">"The reporting features have been invaluable for our monthly assessments. The data visualization makes it easy to identify trends and allocate resources effectively."</p>
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    <i class="fas fa-user-circle fa-2x text-success"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0">Dr. Robert Chen</h6>
                                    <small class="text-muted">Environmental Analyst</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-5 bg-light">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Contact Us</h2>
                <p class="text-muted">Get in touch with our team</p>
            </div>
            <div class="row">
                <div class="col-lg-6 mx-auto">
                    <form>
                        <div class="mb-3">
                            <input type="text" class="form-control" placeholder="Your Name" required>
                        </div>
                        <div class="mb-3">
                            <input type="email" class="form-control" placeholder="Your Email" required>
                        </div>
                        <div class="mb-3">
                            <textarea class="form-control" rows="5" placeholder="Your Message" required></textarea>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-success">Send Message</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-light py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4 mb-md-0">
                    <h5 class="fw-bold">
                        <img src="public/images/denr-logo.png" alt="DENR Logo" class="me-2" style="height: 20px;">
                        ECOSOUND AI
                    </h5>
                    <p>Protecting forests through advanced AI-powered sound monitoring technology.</p>
                    <div class="d-flex">
                        <a href="#" class="text-light me-3"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-light me-3"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-light me-3"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-light"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-md-4 mb-4 mb-md-0">
                    <h5 class="fw-bold">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-light text-decoration-none">Home</a></li>
                        <li><a href="#features" class="text-light text-decoration-none">Features</a></li>
                        <li><a href="#how-it-works" class="text-light text-decoration-none">How It Works</a></li>
                        <li><a href="#about" class="text-light text-decoration-none">About</a></li>
                        <li><a href="login.php" class="text-light text-decoration-none">Login</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5 class="fw-bold">Contact Info</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-map-marker-alt me-2"></i> Manila, Philippines</li>
                        <li class="mb-2"><i class="fas fa-envelope me-2"></i> info@ecoosound.ai</li>
                        <li class="mb-2"><i class="fas fa-phone me-2"></i> +63 912 345 6789</li>
                    </ul>
                </div>
            </div>
            <hr class="my-4">
            <div class="text-center">
                <p class="mb-0">&copy; 2025 ECOSOUND AI. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>