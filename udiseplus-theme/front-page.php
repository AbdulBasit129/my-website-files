<?php
/**
 * Front Page Template
 *
 * @package UDISE_Plus
 */

get_header();
?>

<main id="primary" class="site-main">

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-particles" id="hero-particles"></div>
        <div class="hero-content">
            <div class="hero-grid">
                <div class="hero-text">
                    <h1><?php echo esc_html( get_theme_mod( 'hero_title', 'UDISE+ 2025-26' ) ); ?></h1>
                    <p class="subtitle">
                        <?php echo wp_kses_post( get_theme_mod( 'hero_subtitle', 'Empowering Education through Data-Driven Insights. The most comprehensive educational management information system covering all schools across India.' ) ); ?>
                    </p>
                    <div class="hero-buttons">
                        <a href="<?php echo esc_url( get_theme_mod( 'hero_button_1_url', '#features' ) ); ?>" class="btn btn-primary">
                            <?php echo esc_html( get_theme_mod( 'hero_button_1_text', 'Explore Features' ) ); ?>
                        </a>
                        <a href="<?php echo esc_url( get_theme_mod( 'hero_button_2_url', '#contact' ) ); ?>" class="btn btn-secondary">
                            <?php echo esc_html( get_theme_mod( 'hero_button_2_text', 'Get Started' ) ); ?>
                        </a>
                    </div>
                </div>
                <div class="hero-visual">
                    <div class="hero-image-wrapper">
                        <?php if ( get_theme_mod( 'hero_image' ) ) : ?>
                            <img src="<?php echo esc_url( get_theme_mod( 'hero_image' ) ); ?>" alt="<?php esc_attr_e( 'UDISE+ Dashboard', 'udiseplus' ); ?>" loading="eager">
                        <?php else : ?>
                            <svg viewBox="0 0 800 600" style="width: 100%; height: auto;">
                                <rect fill="#f3f4f6" width="800" height="600"/>
                                <rect fill="#2563eb" x="50" y="100" width="700" height="50" rx="10"/>
                                <rect fill="#60a5fa" x="50" y="200" width="450" height="350" rx="15"/>
                                <rect fill="#10b981" x="550" y="200" width="200" height="170" rx="15"/>
                                <rect fill="#f59e0b" x="550" y="380" width="200" height="170" rx="15"/>
                                <circle fill="#ffffff" cx="275" cy="300" r="50"/>
                                <circle fill="#ffffff" cx="275" cy="450" r="30"/>
                            </svg>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section" id="features">
        <div class="container">
            <div class="section-header">
                <span class="section-label">Features</span>
                <h2 class="section-title"><?php echo esc_html( get_theme_mod( 'features_title', 'Comprehensive Educational Data Management' ) ); ?></h2>
                <p class="section-description">
                    <?php echo wp_kses_post( get_theme_mod( 'features_description', 'Our platform provides powerful tools and insights for effective educational management across all levels.' ) ); ?>
                </p>
            </div>

            <div class="features-grid">
                <?php
                // Default features
                $default_features = array(
                    array(
                        'icon'        => '📊',
                        'title'       => 'Real-Time Data Analytics',
                        'description' => 'Access comprehensive dashboards with real-time insights into student enrollment, attendance, and performance metrics.',
                    ),
                    array(
                        'icon'        => '🏫',
                        'title'       => 'School Management',
                        'description' => 'Manage complete school information including infrastructure, facilities, and resources in one centralized system.',
                    ),
                    array(
                        'icon'        => '👨‍🎓',
                        'title'       => 'Student Information System',
                        'description' => 'Track student data from enrollment to graduation with detailed academic and demographic information.',
                    ),
                    array(
                        'icon'        => '📱',
                        'title'       => 'Mobile Responsive',
                        'description' => 'Access your data anytime, anywhere with our fully responsive design optimized for all devices.',
                    ),
                    array(
                        'icon'        => '🔒',
                        'title'       => 'Secure & Compliant',
                        'description' => 'Enterprise-grade security with role-based access control and complete data privacy compliance.',
                    ),
                    array(
                        'icon'        => '📈',
                        'title'       => 'Advanced Reporting',
                        'description' => 'Generate custom reports and export data in multiple formats for analysis and decision-making.',
                    ),
                );

                foreach ( $default_features as $index => $feature ) :
                    ?>
                    <div class="feature-card" data-aos="fade-up" data-aos-delay="<?php echo esc_attr( $index * 100 ); ?>">
                        <div class="feature-icon"><?php echo esc_html( $feature['icon'] ); ?></div>
                        <h3 class="feature-title"><?php echo esc_html( $feature['title'] ); ?></h3>
                        <p class="feature-description"><?php echo esc_html( $feature['description'] ); ?></p>
                    </div>
                    <?php
                endforeach;
                ?>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-card" data-aos="zoom-in">
                    <div class="stat-number" data-count="<?php echo esc_attr( get_theme_mod( 'stat_1_number', '1500000' ) ); ?>">0</div>
                    <div class="stat-label"><?php echo esc_html( get_theme_mod( 'stat_1_label', 'Schools Registered' ) ); ?></div>
                </div>
                <div class="stat-card" data-aos="zoom-in" data-aos-delay="100">
                    <div class="stat-number" data-count="<?php echo esc_attr( get_theme_mod( 'stat_2_number', '260000000' ) ); ?>">0</div>
                    <div class="stat-label"><?php echo esc_html( get_theme_mod( 'stat_2_label', 'Students Enrolled' ) ); ?></div>
                </div>
                <div class="stat-card" data-aos="zoom-in" data-aos-delay="200">
                    <div class="stat-number" data-count="<?php echo esc_attr( get_theme_mod( 'stat_3_number', '9500000' ) ); ?>">0</div>
                    <div class="stat-label"><?php echo esc_html( get_theme_mod( 'stat_3_label', 'Teachers' ) ); ?></div>
                </div>
                <div class="stat-card" data-aos="zoom-in" data-aos-delay="300">
                    <div class="stat-number" data-count="<?php echo esc_attr( get_theme_mod( 'stat_4_number', '750' ) ); ?>">0</div>
                    <div class="stat-label"><?php echo esc_html( get_theme_mod( 'stat_4_label', 'Districts' ) ); ?></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services/Modules Section -->
    <section class="services-section">
        <div class="container">
            <div class="section-header">
                <span class="section-label">Services</span>
                <h2 class="section-title">Key Modules & Services</h2>
                <p class="section-description">Comprehensive solutions for every aspect of educational administration</p>
            </div>

            <div class="services-grid">
                <?php
                $services = array(
                    array(
                        'title' => 'School Registration',
                        'desc'  => 'Complete digital registration process for new schools with automatic validation.',
                    ),
                    array(
                        'title' => 'Data Collection',
                        'desc'  => 'Streamlined annual data collection with built-in validation and quality checks.',
                    ),
                    array(
                        'title' => 'Report Generation',
                        'desc'  => 'Automated report generation for various administrative and analytical needs.',
                    ),
                    array(
                        'title' => 'Performance Tracking',
                        'desc'  => 'Monitor school and district performance with comprehensive metrics.',
                    ),
                    array(
                        'title' => 'Resource Planning',
                        'desc'  => 'Data-driven insights for optimal resource allocation and planning.',
                    ),
                    array(
                        'title' => 'Training & Support',
                        'desc'  => '24/7 helpdesk support with comprehensive training materials and webinars.',
                    ),
                );

                foreach ( $services as $service ) :
                    ?>
                    <div class="service-card" data-aos="fade-up">
                        <h3><?php echo esc_html( $service['title'] ); ?></h3>
                        <p><?php echo esc_html( $service['desc'] ); ?></p>
                        <a href="#" class="service-link">Learn More →</a>
                    </div>
                    <?php
                endforeach;
                ?>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-container" data-aos="zoom-in">
                <h2><?php echo esc_html( get_theme_mod( 'cta_title', 'Ready to Transform Education Management?' ) ); ?></h2>
                <p><?php echo wp_kses_post( get_theme_mod( 'cta_description', 'Join thousands of schools already benefiting from UDISE+ comprehensive data management system.' ) ); ?></p>
                <div class="hero-buttons">
                    <a href="<?php echo esc_url( get_theme_mod( 'cta_button_url', '/register' ) ); ?>" class="btn btn-primary btn-large">
                        <?php echo esc_html( get_theme_mod( 'cta_button_text', 'Get Started Today' ) ); ?>
                    </a>
                </div>
            </div>
        </div>
    </section>

</main>

<?php
get_footer();
