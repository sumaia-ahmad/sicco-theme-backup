<?php
/**
 * SICCO Theme - Main Template
 */

get_header();
?>

<!-- ===== القسم الرئيسي Hero ===== -->
<section id="hero">
    <div class="hero-slider">
        <div class="slide active" style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/hero/25346c11-13ff-4868-b2fb-819c7fbf1cb8.png')"></div>
        <div class="slide" style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/hero/806f5a6e-136c-428a-aa77-0ea596d14078.jpg')"></div>
        <div class="slide" style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/hero/df8ad81e-df37-4403-8c53-59ea62ebe0d2.jpg')"></div>
    </div>

    <div class="hero-overlay"></div>

    <!-- Floating Bubbles - WOW Effect -->
    <div class="bubbles">
        <div class="bubble"></div>
        <div class="bubble"></div>
        <div class="bubble"></div>
        <div class="bubble"></div>
        <div class="bubble"></div>
        <div class="bubble"></div>
        <div class="bubble"></div>
        <div class="bubble"></div>
    </div>

    <button class="slider-arrow prev" id="prev-btn">
        <i class="fas fa-chevron-right"></i>
    </button>
    <button class="slider-arrow next" id="next-btn">
        <i class="fas fa-chevron-left"></i>
    </button>

    <div class="content">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo/logo.png" alt="SICCO Logo" class="hero-logo">
        <p class="subtitle">الشركة السورية للصناعات الكيميائية</p>
        <p class="description">رائدون في صناعة المنظفات عالية الجودة منذ أكثر من 30 عاماً</p>

        <div class="buttons">
            <a href="#contact" class="btn-primary">
                <i class="fas fa-paper-plane"></i>
                <span>تواصل معنا</span>
            </a>
            <a href="#products" class="btn-secondary">
                <i class="fas fa-box-open"></i>
                <span>تصفح المنتجات</span>
            </a>
        </div>
    </div>

    <div class="slider-dots">
        <span class="dot active" data-slide="0"></span>
        <span class="dot" data-slide="1"></span>
        <span class="dot" data-slide="2"></span>
    </div>
</section>

<!-- ===== العلامات التجارية Brands ===== -->
<section id="brands">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <h2>علاماتنا التجارية</h2>
            <p>نفتخر بتقديم أفضل العلامات التجارية في عالم المنظفات</p>
        </div>

        <div class="cards stagger-grid">
            <div class="card hover-lift" data-aos="slide-up-fade" data-aos-delay="100">
                <div class="brand-logo">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/brands/c1440bf2-9f77-4120-8728-3bece8ddf943.png" alt="Prince">
                </div>
                <h3>Prince</h3>
                <p>منتجات عالية الجودة للعناية المنزلية، مصممة لتلبية احتياجات الأسرة العصرية بأعلى معايير النظافة</p>
                <div class="brand-stats">
                    <span><i class="fas fa-box"></i> 3 منتجات</span>
                </div>
            </div>

            <div class="card hover-lift" data-aos="slide-up-fade" data-aos-delay="200">
                <div class="brand-logo">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/brands/f19df8f7-4030-4c41-b48e-007ad51c64a1.png" alt="Super White">
                </div>
                <h3>Super White</h3>
                <p>تنظيف قوي وبياض ناصع للملابس، تركيبة متطورة تزيل البقع الصعبة وتحافظ على الألوان</p>
                <div class="brand-stats">
                    <span><i class="fas fa-box"></i> 3 منتجات</span>
                </div>
            </div>

            <div class="card hover-lift" data-aos="slide-up-fade" data-aos-delay="300">
                <div class="brand-logo">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/brands/990601e5-63c5-4e03-8f8e-c1bcfd1312ea.png" alt="Fami">
                </div>
                <h3>Fami</h3>
                <p>سائل جلي فعّال للأواني والصحون، تركيبة قوية على الدهون ولطيفة على اليدين مع رغوة غنية</p>
                <div class="brand-stats">
                    <span><i class="fas fa-box"></i> منتج واحد</span>
                </div>
            </div>
        </div>

        <div class="brands-cta" data-aos="fade-up">
            <a href="#products" class="btn-discover magnetic-btn">
                <span>اكتشف جميع المنتجات</span>
                <i class="fas fa-arrow-left"></i>
            </a>
        </div>
    </div>
</section>

<!-- ===== من نحن About ===== -->
<section id="about">
    <div class="container">
        <div class="about-content">
            <div class="about-text" data-aos="fade-left">
                <h2>من نحن</h2>
                <p class="lead">الشركة السورية للصناعات الكيماوية والمنظفات SICCO - تأسست عام 1991</p>
                <p>تأسست الشركة في العام 1991 على قانون الاستثمار رقم /10/ وبدأت إنتاجها الفعلي في عام 1993. تتألف الشركة من أربعة أقسام رئيسية تعمل بأحدث التقنيات العالمية.</p>
            </div>
            <div class="about-image img-reveal reveal" data-aos="fade-right">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/hero/806f5a6e-136c-428a-aa77-0ea596d14078.jpg" alt="SICCO Factory">
            </div>
        </div>

        <!-- أقسام الشركة -->
        <div class="about-sections" data-aos="fade-up">
            <div class="about-section-card">
                <div class="section-icon">
                    <i class="fas fa-industry"></i>
                </div>
                <div class="section-content">
                    <h4>قسم إنتاج البودرة</h4>
                    <p>إنتاج البودرة بكافة أنواعها، مزود بأفضل التقنيات العالمية من حيث التحكم الآلي وأنظمة مراقبة الجودة.</p>
                </div>
            </div>

            <div class="about-section-card">
                <div class="section-icon">
                    <i class="fas fa-flask"></i>
                </div>
                <div class="section-content">
                    <h4>قسم إنتاج السوائل</h4>
                    <p>إنتاج سوائل الجلي والصابون السائل والجل الأخضر ومعجون الجلي وغيرها من المنتجات السائلة.</p>
                </div>
            </div>

            <div class="about-section-card">
                <div class="section-icon">
                    <i class="fas fa-atom"></i>
                </div>
                <div class="section-content">
                    <h4>وحدة السلفنة (1996)</h4>
                    <p>إنتاج المواد الأولية (حمض السلفون - الصوديوم لوريل إيتر سلفات) التي تغطي احتياجات معامل المنظفات في سوريا بالإضافة للتصدير.</p>
                </div>
            </div>

            <div class="about-section-card">
                <div class="section-icon">
                    <i class="fas fa-box"></i>
                </div>
                <div class="section-content">
                    <h4>معمل البلاستيك (2009)</h4>
                    <p>إنتاج العبوات البلاستيكية بمختلف القياسات والنوعيات وفق معايير معتمدة عالمياً، يغطي احتياجات الشركة والسوق المحلية.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== المنتجات Products ===== -->
<section id="products">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <h2>منتجاتنا</h2>
            <p>مجموعة متكاملة من منتجات التنظيف عالية الجودة</p>
        </div>

        <div class="products-grid stagger-grid">
            <div class="product-card hover-lift" data-aos="zoom-in-custom" data-aos-delay="100">
                <div class="img-container">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/3a9e53a9-0509-4456-b66b-fd24acdd081e.png" alt="مسحوق غسيل">
                </div>
                <div class="content">
                    <h3>مسحوق غسيل</h3>
                    <a href="#contact" class="btn-order">
                        <i class="fas fa-shopping-cart"></i>
                        <span>اطلب الآن</span>
                    </a>
                </div>
            </div>

            <div class="product-card hover-lift" data-aos="zoom-in-custom" data-aos-delay="150">
                <div class="img-container">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/5d89bfcc-a657-4e0d-99d7-ec53fbfcb7d5.png" alt="منظف أرضيات">
                </div>
                <div class="content">
                    <h3>منظف أرضيات</h3>
                    <a href="#contact" class="btn-order">
                        <i class="fas fa-shopping-cart"></i>
                        <span>اطلب الآن</span>
                    </a>
                </div>
            </div>

            <div class="product-card hover-lift" data-aos="zoom-in-custom" data-aos-delay="200">
                <div class="img-container">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/79b3e1c6-6511-48bb-a96b-a4c68f0057e7.png" alt="معجون جلي">
                </div>
                <div class="content">
                    <h3>معجون جلي</h3>
                    <a href="#contact" class="btn-order">
                        <i class="fas fa-shopping-cart"></i>
                        <span>اطلب الآن</span>
                    </a>
                </div>
            </div>

            <div class="product-card hover-lift" data-aos="zoom-in-custom" data-aos-delay="250">
                <div class="img-container">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/7f56aae1-4601-4f59-a23d-3c812a1089db.png" alt="صابون سائل">
                </div>
                <div class="content">
                    <h3>صابون سائل</h3>
                    <a href="#contact" class="btn-order">
                        <i class="fas fa-shopping-cart"></i>
                        <span>اطلب الآن</span>
                    </a>
                </div>
            </div>

            <div class="product-card hover-lift" data-aos="zoom-in-custom" data-aos-delay="300">
                <div class="img-container">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/c7b39edc-545e-41e1-a142-1220f927bbf9.png" alt="سائل جلي">
                </div>
                <div class="content">
                    <h3>سائل جلي</h3>
                    <a href="#contact" class="btn-order">
                        <i class="fas fa-shopping-cart"></i>
                        <span>اطلب الآن</span>
                    </a>
                </div>
            </div>

            <div class="product-card hover-lift" data-aos="zoom-in-custom" data-aos-delay="350">
                <div class="img-container">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/dccb32de-ecaa-4196-babb-2c71ac51d0af.png" alt="معقم أيدي">
                </div>
                <div class="content">
                    <h3>معقم أيدي</h3>
                    <a href="#contact" class="btn-order">
                        <i class="fas fa-shopping-cart"></i>
                        <span>اطلب الآن</span>
                    </a>
                </div>
            </div>

            <div class="product-card hover-lift" data-aos="zoom-in-custom" data-aos-delay="400">
                <div class="img-container">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/e01b82d7-e785-4d2c-be69-68965e113d5f.png" alt="سائل جلي">
                </div>
                <div class="content">
                    <h3>سائل جلي</h3>
                    <a href="#contact" class="btn-order">
                        <i class="fas fa-shopping-cart"></i>
                        <span>اطلب الآن</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== لماذا نحن Features ===== -->
<section id="features">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <h2>لماذا تختار SICCO؟</h2>
            <p>نقدم لك أفضل المنتجات بأعلى معايير الجودة</p>
        </div>

        <div class="features-grid">
            <div class="feature-card" data-aos="fade-up" data-aos-delay="100">
                <div class="icon"><i class="fas fa-award"></i></div>
                <h3>جودة عالية</h3>
                <p>منتجات مصنعة وفق أعلى معايير الجودة العالمية</p>
            </div>

            <div class="feature-card" data-aos="fade-up" data-aos-delay="150">
                <div class="icon"><i class="fas fa-users"></i></div>
                <h3>ثقة العملاء</h3>
                <p>موثوق من آلاف العملاء والموزعين في جميع أنحاء سوريا</p>
            </div>

            <div class="feature-card" data-aos="fade-up" data-aos-delay="200">
                <div class="icon"><i class="fas fa-tags"></i></div>
                <h3>أسعار منافسة</h3>
                <p>أفضل جودة بأسعار مناسبة لجميع الفئات</p>
            </div>

            <div class="feature-card" data-aos="fade-up" data-aos-delay="250">
                <div class="icon"><i class="fas fa-truck"></i></div>
                <h3>توصيل سريع</h3>
                <p>خدمة توصيل سريعة لجميع المناطق</p>
            </div>

            <div class="feature-card" data-aos="fade-up" data-aos-delay="300">
                <div class="icon"><i class="fas fa-headset"></i></div>
                <h3>دعم فني</h3>
                <p>فريق دعم متخصص جاهز لمساعدتك</p>
            </div>

            <div class="feature-card" data-aos="fade-up" data-aos-delay="350">
                <div class="icon"><i class="fas fa-flask"></i></div>
                <h3>تركيبات مطورة</h3>
                <p>تركيبات كيميائية متطورة لأفضل نتائج تنظيف</p>
            </div>
        </div>
    </div>
</section>

<!-- ===== تواصل معنا Contact ===== -->
<section id="contact">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <h2>تواصل معنا</h2>
            <p>نحن هنا لمساعدتك - اطلب عرض سعر أو استفسر عن منتجاتنا</p>
        </div>

        <div class="contact-content">
            <div class="contact-info" data-aos="fade-left">
                <div class="info-card">
                    <div class="icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div class="details">
                        <h4>العنوان</h4>
                        <p>ريف دمشق - حوش بلاس - مقابل مشفى السلام</p>
                    </div>
                </div>

                <div class="info-card">
                    <div class="icon"><i class="fas fa-phone-alt"></i></div>
                    <div class="details">
                        <h4>الهاتف</h4>
                        <p dir="ltr">+963 11 635 2501/2/3/4</p>
                    </div>
                </div>

                <div class="info-card">
                    <div class="icon"><i class="fas fa-fax"></i></div>
                    <div class="details">
                        <h4>الفاكس</h4>
                        <p dir="ltr">+963 11 635 2500</p>
                    </div>
                </div>

                <div class="info-card">
                    <div class="icon"><i class="fas fa-envelope"></i></div>
                    <div class="details">
                        <h4>البريد الإلكتروني</h4>
                        <p>info@sicco-sy.com</p>
                    </div>
                </div>

                <div class="info-card">
                    <div class="icon"><i class="fas fa-clock"></i></div>
                    <div class="details">
                        <h4>ساعات العمل</h4>
                        <p>السبت - الخميس: 8 صباحاً - 7 مساءً</p>
                    </div>
                </div>
            </div>

            <div class="contact-form" data-aos="fade-right">
                <form>
                    <div class="form-group">
                        <input type="text" placeholder="الاسم الكامل" required>
                    </div>
                    <div class="form-group">
                        <input type="email" placeholder="البريد الإلكتروني" required>
                    </div>
                    <div class="form-group">
                        <input type="tel" placeholder="رقم الهاتف">
                    </div>
                    <div class="form-group">
                        <select>
                            <option value="">اختر نوع الاستفسار</option>
                            <option value="price">طلب عرض سعر</option>
                            <option value="product">استفسار عن منتج</option>
                            <option value="distribution">طلب توزيع</option>
                            <option value="other">أخرى</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <textarea rows="5" placeholder="رسالتك..." required></textarea>
                    </div>
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-paper-plane"></i>
                        <span>إرسال الرسالة</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- خريطة الموقع -->
        <div class="contact-map" data-aos="fade-up">
            <h3>موقعنا على الخريطة</h3>
            <div class="map-container">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3326.5!2d36.2708822!3d33.4472321!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1518e161b6437da7%3A0xe5a749114186e0c0!2sSICCO!5e0!3m2!1sar!2ssy!4v1706300000000!5m2!1sar!2ssy"
                    width="100%"
                    height="400"
                    style="border:0; border-radius: 15px;"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
