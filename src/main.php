<header class="fixed top-4 md:top-6 lg:top-8 xl:top-12 left-1/2 -translate-x-1/2 w-full z-20">
    <div class="container">
        <div class="bg-white rounded-full shadow-xl pl-2.5 md:pl-4 lg:pl-6 xl:pl-12 py-1.5 pr-2.5 flex items-center justify-between gap-2">
            <a href="/" class="logo">
                <?php imgx('logo', 'Logo', 'logo max-w-[clamp(7.1875rem,6.429rem+3.2362vw,10.3125rem)] w-full object-contain'); ?>
            </a>

            <nav class="hidden xl:flex items-center justify-center">
                <ul class="flex items-center justify-between gap-12">
                    <li>
                        <a href="#services" class="text-lg !text-secondary  capitalize font-coolvetica">Services</a>
                    </li>
                    <li>
                        <a href="#why-choose-us" class="text-lg !text-secondary  capitalize font-coolvetica">Why choose us</a>
                    </li>
                    <li>
                        <a href="#specials" class="text-lg !text-secondary  capitalize font-coolvetica">Specials</a>
                    </li>
                    <li>
                        <a href="#projects" class="text-lg !text-secondary  capitalize font-coolvetica">Projects</a>
                    </li>
                    <li>
                        <a href="#testimonials" class="text-lg !text-secondary  capitalize font-coolvetica">Testimonials</a>
                    </li>
                </ul>
            </nav>

            <div class="btn-group">
                <a href="<?php echo $href_phone_number; ?>" class="btn btn-primary hidden sm:block"><?php echo $phone_number; ?></a>
                <a href="#contact" class="btn btn-secondary">Enquire Now</a>
            </div>

        </div>
    </div>
</header>

<main>
    <section class="section-banner relative min-h-[clamp(45.125rem,40.5437rem+19.5469vw,64rem)] overflow-hidden flex justify-center items-center">
        <div class="bg-cover absolute top-0 left-0 w-full h-full flex justify-center items-center -z-1">
            <?php imgx('bg-banner', 'Banner', 'banner-img block absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full h-full object-cover', 'bg-banner-mobile', '', false); ?>
        </div>

        <div class="container !-mt-24">
            <div class="banner-content flex items-center justify-center flex-col relative gap-4 lg:gap-5">
                <h1 class="text-center font-normal leading-[100%] font-coolvetica text-secondary text-5xl sm:text-6xl md:text-7xl lg:text-8xl xl:text-9xl">IBH Painting</h1>
                <h2 class="text-center text-accent  max-w-[400px] sm:max-w-[700px] w-full font-coolvetica text-2xl sm:text-3xl md:text-4xl lg:text-[40px] font-normal leading-[110%]">Sydney's Most Experienced Residential and Commercial Painting Specialist</h2>

                <?php imgx('satisfaction', 'Satisfaction Guaranteed', 'w-full max-w-[245px] sm:max-w-[300px] md:max-w-[350px] lg:max-w-[400px] object-contain'); ?>
            </div>
        </div>

    </section>

    <section class="section-contact bg-white">
        <div class="container">
            <div class="contact-content -mt-
            -mt-56 md:-mt-60 lg:-mt-64 xl:-mt-72">
                <form id="quoteForm" action="src/form.php" method="POST" class="quote-form w-full bg-[#fef8e8] relative rounded-[50px] md:rounded-[80px] shadow-xl border-solid border-[3px] border-primary pt-10 pb-10 sm:pb-12 md:pb-14 lg:pb-16 xl:pb-20  px-9 sm:px-12 md:px-15 lg:px-18 xl:px-24 flex flex-col  justify-center items-center lg:justify-start lg:items-start gap-6 overflow-hidden">
                    <div class="form-floating-image w-full h-full absolute top-0 left-0 flex justify-end items-stretch -z-1">
                        <?php imgx('form-floating-image', 'Floating Image', 'h-full object-cover'); ?>
                    </div>
                    <!-- Honeypot field (hidden from users) -->
                    <input type="text" name="honeypot" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">

                    <!-- reCAPTCHA token -->
                    <input type="hidden" name="token" class="recaptchaResponse" value="">

                    <!-- Form Title -->
                    <h2 class="font-coolvetica font-normal text-4xl md:text-5xl xl:text-6xl text-center lg:text-left leading-[110%] text-secondary capitalize relative z-1">Get Your Free Quote</h2>

                    <!-- Two Column Layout -->
                    <div class="form-layout flex flex-col lg:flex-row gap-10 sm:gap-12 md:gap-14 relative lg:gap-16 z-1 xl:gap-28">
                        <!-- Left Column: Options and Services -->
                        <div class="form-left-column flex flex-col gap-10 sm:gap-11 md:gap-12">
                            <!-- Which option describes you? -->
                            <div class="form-section flex flex-col gap-5 items-start justify-start">
                                <label class="font-semibold text-secondary text-base  sm:text-lg lg:text-xl capitalize">Which option describes you?</label>
                                <div class="radio-group flex flex-wrap gap-5 sm:gap-6 md:gap-8 lg:gap-9 xl:gap-10">
                                    <label class="radio-option flex items-center cursor-pointer gap-5">
                                        <input type="radio" name="option_type" value="Residential" class="sr-only peer" required checked>
                                        <span class="radio-custom inline-flex items-center justify-center w-4 h-4 rounded-full border-2 border-accent bg-accent peer-checked:bg-accent peer-checked:border-accent transition-all duration-200"></span>
                                        <span class="font-base font-poppins leading-[140%]text-text">Residential</span>
                                    </label>
                                    <label class="radio-option flex items-center cursor-pointer gap-5">
                                        <input type="radio" name="option_type" value="Commercial" class="sr-only peer" required>
                                        <span class="radio-custom inline-flex items-center justify-center w-4 h-4 rounded-full border-2 border-accent bg-accent peer-checked:bg-accent peer-checked:border-accent transition-all duration-200"></span>
                                        <span class="font-base font-poppins leading-[140%]text-text">Commercial</span>
                                    </label>
                                    <label class="radio-option flex items-center cursor-pointer gap-5">
                                        <input type="radio" name="option_type" value="Strata" class="sr-only peer" required>
                                        <span class="radio-custom inline-flex items-center justify-center w-4 h-4 rounded-full border-2 border-accent bg-accent peer-checked:bg-accent peer-checked:border-accent transition-all duration-200"></span>
                                        <span class="font-base font-poppins leading-[140%]text-text">Strata</span>
                                    </label>
                                    <label class="radio-option flex items-center cursor-pointer gap-5">
                                        <input type="radio" name="option_type" value="Government" class="sr-only peer" required>
                                        <span class="radio-custom inline-flex items-center justify-center w-4 h-4 rounded-full border-2 border-accent bg-accent peer-checked:bg-accent peer-checked:border-accent transition-all duration-200"></span>
                                        <span class="font-base font-poppins leading-[140%]text-text">Government</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Which Services Your Interested In? -->
                            <div class="form-section flex flex-col gap-5 items-start justify-start">
                                <label class="font-semibold text-secondary text-base  sm:text-lg lg:text-xl capitalize">Which Services Your Interested In?</label>
                                <div class="services-grid grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3 md:gap-4 w-full">
                                    <label class="service-option flex flex-col items-center justify-center p-3 md:p-4 border-2 rounded-xl cursor-pointer transition-all duration-200 bg-white group gap-1">
                                        <input type="checkbox" name="services[]" value="Painting Services" class="sr-only peer">

                                        <?php svgx('icon-painting-services', 'painting-services-icon', 'group-hover:hidden peer-checked:hidden w-full max-w-[72px]') ?>
                                        <?php svgx('icon-painting-services-hover', 'painting-services-icon', 'group-hover:block peer-checked:block hidden w-full max-w-[72px]') ?>

                                        <span class="service-text text-xs md:text-base font-poppins !leading-[100%] text-center w-[clamp(5.75rem,5.0218rem+3.1068vw,8.75rem)] group-hover:text-accent peer-checked:text-accent transition-all">Painting<br />Services</span>
                                    </label>
                                    <label class="service-option flex flex-col items-center justify-center p-3 md:p-4 border-2 rounded-xl cursor-pointer transition-all duration-200 bg-white group gap-1">
                                        <input type="checkbox" name="services[]" value="Strata Management" class="sr-only peer">

                                        <?php svgx('icon-strata-management', 'strata-management-icon', 'group-hover:hidden peer-checked:hidden w-full max-w-[80px]') ?>
                                        <?php svgx('icon-strata-management-hover', 'strata-management-icon', 'group-hover:block peer-checked:block hidden w-full max-w-[80px]') ?>

                                        <span class="service-text text-xs md:text-base font-poppins !leading-[100%] text-center w-[clamp(5.75rem,5.0218rem+3.1068vw,8.75rem)] group-hover:text-accent peer-checked:text-accent transition-all">Strata<br />Management</span>
                                    </label>
                                    <label class="service-option flex flex-col items-center justify-center p-3 md:p-4 border-2 rounded-xl cursor-pointer transition-all duration-200 bg-white group gap-1">
                                        <input type="checkbox" name="services[]" value="Remedial Work" class="sr-only peer">

                                        <?php svgx('icon-remedial-work', 'remedial-work-icon', 'group-hover:hidden peer-checked:hidden w-full max-w-[48px]') ?>
                                        <?php svgx('icon-remedial-work-hover', 'remedial-work-icon-hover', 'group-hover:block peer-checked:block hidden w-full max-w-[48px]') ?>

                                        <span class="service-text text-xs md:text-base font-poppins !leading-[100%] text-center w-[clamp(5.75rem,5.0218rem+3.1068vw,8.75rem)] group-hover:text-accent peer-checked:text-accent transition-all">Remedial<br />Work</span>
                                    </label>
                                    <label class="service-option flex flex-col items-center justify-center p-3 md:p-4 border-2 rounded-xl cursor-pointer transition-all duration-200 bg-white group gap-1">
                                        <input type="checkbox" name="services[]" value="Specialised Service" class="sr-only peer">

                                        <?php svgx('icon-specialised-service', 'specialised-service-icon', 'group-hover:hidden peer-checked:hidden w-full max-w-[38px]') ?>
                                        <?php svgx('icon-specialised-service-hover', 'specialised-service-icon', 'group-hover:block peer-checked:block hidden w-full max-w-[38px]') ?>

                                        <span class="service-text text-xs md:text-base font-poppins !leading-[100%] text-center w-[clamp(5.75rem,5.0218rem+3.1068vw,8.75rem)] group-hover:text-accent peer-checked:text-accent transition-all">Specialised<br />Service</span>
                                    </label>
                                    <label class="service-option flex flex-col items-center justify-center p-3 md:p-4 border-2 rounded-xl cursor-pointer transition-all duration-200 bg-white group gap-1">
                                        <input type="checkbox" name="services[]" value="Roof Re-spray" class="sr-only peer">

                                        <?php svgx('icon-roof-re-spray', 'roof-re-spray-icon', 'group-hover:hidden peer-checked:hidden max-w-[80px]') ?>
                                        <?php svgx('icon-roof-re-spray-hover', 'roof-re-spray-icon-hover', 'group-hover:block peer-checked:block hidden max-w-[80px]') ?>

                                        <span class="service-text text-xs md:text-base font-poppins !leading-[100%] text-center w-[clamp(5.75rem,5.0218rem+3.1068vw,8.75rem)] group-hover:text-accent peer-checked:text-accent transition-all">Roof<br />Re-spray</span>
                                    </label>
                                    <label class="service-option flex flex-col items-center justify-center p-3 md:p-4 border-2 rounded-xl cursor-pointer transition-all duration-200 bg-white group gap-1">
                                        <input type="checkbox" name="services[]" value="Custom Services" class="sr-only peer">

                                        <?php svgx('icon-custom-services', 'custom-services-icon', 'group-hover:hidden peer-checked:hidden w-full max-w-[42px]') ?>
                                        <?php svgx('icon-custom-services-hover', 'custom-services-icon', 'group-hover:block peer-checked:block hidden w-full max-w-[42px]') ?>

                                        <span class="service-text text-xs md:text-base font-poppins !leading-[100%] text-center w-[clamp(5.75rem,5.0218rem+3.1068vw,8.75rem)] group-hover:text-accent peer-checked:text-accent transition-all">Custom<br />Services</span>
                                    </label>
                                    <label class="service-option flex flex-col items-center justify-center p-3 md:p-4 border-2 rounded-xl cursor-pointer transition-all duration-200 bg-white group gap-1">
                                        <input type="checkbox" name="services[]" value="Graffiti removal" class="sr-only peer peer-checked:bg-accent peer-checked:border-accent">

                                        <?php svgx('icon-graffiti-removal', 'graffiti-removal-icon', 'group-hover:hidden peer-checked:hidden w-full max-w-[52px]') ?>
                                        <?php svgx('icon-graffiti-removal-hover', 'graffiti-removal-icon', 'group-hover:block peer-checked:block hidden w-full max-w-[52px]') ?>

                                        <span class="service-text text-xs md:text-base font-poppins !leading-[100%] text-center w-[clamp(5.75rem,5.0218rem+3.1068vw,8.75rem)] group-hover:text-accent peer-checked:text-accent transition-all ">Graffiti<br />Removal</span>
                                    </label>
                                    <label class="service-option flex flex-col items-center justify-center p-3 md:p-4 border-2 rounded-xl cursor-pointer transition-all duration-200 bg-white group gap-1">
                                        <input type="checkbox" name="services[]" value="Other Services" class="sr-only peer">

                                        <?php svgx('icon-other-services', 'other-services-icon', 'group-hover:hidden peer-checked:hidden w-full max-w-[56px]') ?>
                                        <?php svgx('icon-other-services-hover', 'other-services-icon', 'group-hover:block peer-checked:block hidden w-full max-w-[56px]') ?>

                                        <span class="service-text text-xs md:text-base font-poppins !leading-[100%] text-center w-[clamp(5.75rem,5.0218rem+3.1068vw,8.75rem)] group-hover:text-accent peer-checked:text-accent transition-all">Other<br />Services</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Right Column: Your Information -->
                        <div class="form-right-column">
                            <div class="form-section flex flex-col items-start justify-start">
                                <label class="font-semibold text-secondary text-base  sm:text-lg lg:text-xl capitalize mb-5">Your Information</label>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 md:gap-3 mb-2 md:mb-3 w-full">
                                    <div class="form-field">

                                        <input type="text" id="full_name" name="full_name" required class="w-full px-4 py-3   rounded-full focus:border-accent focus:outline-none transition-colors bg-white" placeholder="Full Name">
                                    </div>
                                    <div class="form-field">

                                        <input type="email" id="email" name="email" required class="w-full px-4 py-3   rounded-full focus:border-accent focus:outline-none transition-colors bg-white" placeholder="Email Address">
                                    </div>
                                    <div class="form-field">

                                        <input type="tel" id="contact_number" name="contact_number" required class="w-full px-4 py-3   rounded-full focus:border-accent focus:outline-none transition-colors bg-white" placeholder="Phone Number">
                                    </div>
                                    <div class="form-field">

                                        <input type="text" id="postcode" name="postcode" required class="w-full px-4 py-3   rounded-full focus:border-accent focus:outline-none transition-colors bg-white" placeholder="Postcode">
                                    </div>
                                </div>
                                <div class="form-field w-full">

                                    <textarea id="message" name="message" rows="6" class="w-full px-4 py-3   rounded-2xl focus:border-accent focus:outline-none transition-colors resize-none bg-white" placeholder="Message"></textarea>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="form-actions flex justify-end  mt-2 md:mt-3">
                                <button type="submit" class="btn bg-accent text-primary w-full !rounded-2xl lg:!rounded-3xl"><span class="font-coolvetica font-normal inline text-xl sm:text-2xl md:text-3xl lg:text-4xl">Get Your Free Quote</span></button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <section class="section-we-work-with pt-20 sm:pt-24 lg:pt-32 xl:pt-36 pb-2 sm:pb-5 md:pb-8 lg:pb-14 xl:pb-20 overflow-hidden">
        <div class="we-work-with-content w-full flex flex-col items-center justify-center gap-10 md:gap-16">
            <h2 class="font-coolvetica font-normal text-center text-4xl md:text-5xl xl:text-6xl leading-[110%] text-secondary capitalize">We work with the <span class="text-accent">best colours</span></h2>

            <!-- Desktop: Static display with original sizing and spacing -->
            <ul class="hidden md:flex items-center justify-center gap-14 lg:gap-40">
                <li>
                    <?php imgx('we-work-with-1', 'Dulux', 'w-auto object-contain max-h-12 md:max-h-20'); ?>
                </li>
                <li>
                    <?php imgx('we-work-with-2', 'Haynes Paint', 'w-auto object-contain md:max-h-20'); ?>
                </li>
                <li>
                    <?php imgx('we-work-with-3', 'Taubmans', 'w-auto object-contain md:max-h-20'); ?>
                </li>
                <li>
                    <?php imgx('we-work-with-4', 'Wattyl', 'w-auto object-contain md:max-h-20'); ?>
                </li>
            </ul>

            <!-- Mobile: Marquee loop -->
            <div class="block md:hidden w-full overflow-hidden">
                <div class="marquee-container">
                    <ul class="marquee-track">
                        <li>
                            <?php imgx('we-work-with-1', 'Dulux', 'w-auto object-contain max-h-20'); ?>
                        </li>
                        <li>
                            <?php imgx('we-work-with-2', 'Haynes Paint', 'w-auto object-contain max-h-20'); ?>
                        </li>
                        <li>
                            <?php imgx('we-work-with-3', 'Taubmans', 'w-auto object-contain max-h-20'); ?>
                        </li>
                        <li>
                            <?php imgx('we-work-with-4', 'Wattyl', 'w-auto object-contain max-h-20'); ?>
                        </li>
                        <!-- Duplicate for seamless loop -->
                        <li>
                            <?php imgx('we-work-with-1', 'Dulux', 'w-auto object-contain max-h-20'); ?>
                        </li>
                        <li>
                            <?php imgx('we-work-with-2', 'Haynes Paint', 'w-auto object-contain max-h-20'); ?>
                        </li>
                        <li>
                            <?php imgx('we-work-with-3', 'Taubmans', 'w-auto object-contain max-h-20'); ?>
                        </li>
                        <li>
                            <?php imgx('we-work-with-4', 'Wattyl', 'w-auto object-contain max-h-20'); ?>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section id="services" class="section-services pb-24 md:pb-56 pt-40 md:pt-32 relative xl:min-h-[1240px]">
        <div class="bg-cover absolute top-0 left-0 w-full h-full flex justify-center items-center -z-1">
            <?php imgx('services-bg', 'Services Background', 'services-bg-img block absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full h-full object-cover object-bottom', 'services-bg-mobile', '', false, 500); ?>
        </div>
        <div class="container relative z-1 overflow-hidden">
            <h2 class="font-coolvetica font-normal text-center text-4xl md:text-5xl xl:text-6xl leading-[110%] text-secondary capitalize mb-10 md:mb-16">Our Range of Painting Services</h2>

            <div class="w-full">
                <div class="services-swiper">
                    <div class="swiper-wrapper md:auto-rows-fr md:grid md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 md:gap-x-5 md:gap-y-8 items-stretch" id="servicesGrid">
                        <div class="swiper-slide flex items-center justify-center max-w-[clamp(13.75rem,8.9668rem+20.4082vw,18.75rem)] md:max-w-none w-full">
                            <div class="w-full h-full bg-white rounded-[clamp(3.125rem,2.6699rem+1.9417vw,5rem)] p-2 md:p-4 lg:p-5 flex flex-col items-stretch justify-start gap-2 sm:gap-3 lg:gap-4">
                                <?php imgx('service-1', 'Painting Services', 'w-full object-contain'); ?>
                                <p class="font-coolvetica text-[clamp(1.25rem,1.068rem+0.7767vw,2rem)] font-normal leading-normal text-text capitalize text-center">Painting Services</p>
                            </div>
                        </div>
                        <div class="swiper-slide flex items-center justify-center max-w-[clamp(13.75rem,8.9668rem+20.4082vw,18.75rem)] md:max-w-none w-full">
                            <div class="w-full h-full bg-white rounded-[clamp(3.125rem,2.6699rem+1.9417vw,5rem)] p-2 md:p-4 lg:p-5 flex flex-col items-stretch justify-start gap-2 sm:gap-3 lg:gap-4">
                                <?php imgx('service-2', 'Strata Management', 'w-full object-contain'); ?>
                                <p class="font-coolvetica text-[clamp(1.25rem,1.068rem+0.7767vw,2rem)] font-normal leading-normal text-text capitalize text-center">Strata Management</p>
                            </div>
                        </div>
                        <div class="swiper-slide flex items-center justify-center max-w-[clamp(13.75rem,8.9668rem+20.4082vw,18.75rem)] md:max-w-none w-full">
                            <div class="w-full h-full bg-white rounded-[clamp(3.125rem,2.6699rem+1.9417vw,5rem)] p-2 md:p-4 lg:p-5 flex flex-col items-stretch justify-start gap-2 sm:gap-3 lg:gap-4">
                                <?php imgx('service-3', 'Remedial Work', 'w-full object-contain'); ?>
                                <p class="font-coolvetica text-[clamp(1.25rem,1.068rem+0.7767vw,2rem)] font-normal leading-normal text-text capitalize text-center">Remedial Work</p>
                            </div>
                        </div>
                        <div class="swiper-slide flex items-center justify-center max-w-[clamp(13.75rem,8.9668rem+20.4082vw,18.75rem)] md:max-w-none w-full">
                            <div class="w-full h-full bg-white rounded-[clamp(3.125rem,2.6699rem+1.9417vw,5rem)] p-2 md:p-4 lg:p-5 flex flex-col items-stretch justify-start gap-2 sm:gap-3 lg:gap-4">
                                <?php imgx('service-4', 'Specialised Service', 'w-full object-contain'); ?>
                                <p class="font-coolvetica text-[clamp(1.25rem,1.068rem+0.7767vw,2rem)] font-normal leading-normal text-text capitalize text-center">Specialised Service</p>
                            </div>
                        </div>
                        <div class="swiper-slide flex items-center justify-center max-w-[clamp(13.75rem,8.9668rem+20.4082vw,18.75rem)] md:max-w-none w-full">
                            <div class="w-full h-full bg-white rounded-[clamp(3.125rem,2.6699rem+1.9417vw,5rem)] p-2 md:p-4 lg:p-5 flex flex-col items-stretch justify-start gap-2 sm:gap-3 lg:gap-4">
                                <?php imgx('service-5', 'Roof Re-spray', 'w-full object-contain'); ?>
                                <p class="font-coolvetica text-[clamp(1.25rem,1.068rem+0.7767vw,2rem)] font-normal leading-normal text-text capitalize text-center">Roof Re-spray</p>
                            </div>
                        </div>
                        <div class="swiper-slide flex items-center justify-center max-w-[clamp(13.75rem,8.9668rem+20.4082vw,18.75rem)] md:max-w-none w-full">
                            <div class="w-full h-full bg-white rounded-[clamp(3.125rem,2.6699rem+1.9417vw,5rem)] p-2 md:p-4 lg:p-5 flex flex-col items-stretch justify-start gap-2 sm:gap-3 lg:gap-4">
                                <?php imgx('service-6', 'Custom Services', 'w-full object-contain'); ?>
                                <p class="font-coolvetica text-[clamp(1.25rem,1.068rem+0.7767vw,2rem)] font-normal leading-normal text-text capitalize text-center">Custom Services</p>
                            </div>
                        </div>
                        <div class="swiper-slide flex items-center justify-center max-w-[clamp(13.75rem,8.9668rem+20.4082vw,18.75rem)] md:max-w-none w-full">
                            <div class="w-full h-full bg-white rounded-[clamp(3.125rem,2.6699rem+1.9417vw,5rem)] p-2 md:p-4 lg:p-5 flex flex-col items-stretch justify-start gap-2 sm:gap-3 lg:gap-4">
                                <?php imgx('service-7', 'Graffiti Removal', 'w-full object-contain'); ?>
                                <p class="font-coolvetica text-[clamp(1.25rem,1.068rem+0.7767vw,2rem)] font-normal leading-normal text-text capitalize text-center">Graffiti Removal</p>
                            </div>
                        </div>
                        <div class="swiper-slide items-center justify-center max-w-[clamp(13.75rem,8.9668rem+20.4082vw,18.75rem)] md:max-w-none w-full service-item-button !h-auto">
                            <div class="w-full bg-accent rounded-[clamp(3.125rem,2.6699rem+1.9417vw,5rem)] p-2 md:p-4 lg:p-5 flex flex-col items-center justify-center h-full">
                                <p class="text-primary font-coolvetica text-[clamp(3.375rem,2.9502rem+1.8123vw,5.125rem)] font-normal leading-[100%] text-center">Enquire Today</p>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Custom Scrollbar -->
                <div class="custom-scrollbar-wrapper my-16">
                    <div class="custom-scrollbar-track">
                        <div class="custom-scrollbar-thumb"></div>
                    </div>
                </div>
            </div>

            <div class="btn-group md:hidden">
                <a href="<?php echo $href_phone_number; ?>" class="btn btn-primary"><?php echo $phone_number; ?></a>
                <a href="#contact" class="btn btn-accent">Enquire Now</a>
            </div>
        </div>
    </section>

    <section id="why-choose-us" class="section-why-choose-us">
        <div class="container !p-0">
            <div class="why-choose-us-content min-h-[clamp(37.5rem,29.0049rem+36.246vw,72.5rem)] relative">
                <h2 class="font-coolvetica font-normal text-center text-4xl md:text-5xl xl:text-6xl leading-[110%] text-secondary capitalize mt-10 absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2">Why<br />Choose<br />Us</h2>
                <?php imgx('why-choose-us-1', '20+ Years of Professional Painting Services', 'absolute top-0 left-0 max-w-[clamp(16.25rem,9.5752rem+28.479vw,43.75rem)] w-full', 'why-choose-us-1-mobile',); ?>
                <?php imgx('why-choose-us-2', 'Trusted by Big Brands', 'absolute top-0 right-0 max-w-[clamp(10.625rem,4.2536rem+27.1845vw,36.875rem)] w-full', 'why-choose-us-2-mobile'); ?>
                <?php imgx('why-choose-us-3', 'Fully Licensed and Insured', 'absolute bottom-0 left-0 max-w-[clamp(12.5rem,5.3701rem+30.4207vw,41.875rem)] w-full', 'why-choose-us-3-mobile'); ?>
                <?php imgx('why-choose-us-4', 'Tailored to your Needs and Budgets', 'absolute bottom-0 right-0 max-w-[clamp(13.75rem,7.0752rem+28.479vw,41.25rem)] w-full', 'why-choose-us-4-mobile'); ?>
            </div>
        </div>
    </section>

    <section class="section-experience py-[clamp(3.125rem,2.3665rem+3.2362vw,6.25rem)]">
        <div class="experience-content min-h-[clamp(17.5rem,14.5419rem+12.6214vw,29.6875rem)]  relative max-w-[1920px] mx-auto flex flex-col items-center justify-center gap-5 sm:gap-8 md:gap-11 lg:gap-14 xl:gap-16">
            <div class="bg-cover absolute top-0 left-0 w-full h-full -z-1 flex justify-center items-center">
                <?php imgx('experience-bg', 'Experience Background', 'block absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full h-full object- object-fill', 'experience-bg-mobile'); ?>
            </div>

            <?php imgx('paint-1', 'paint brush', 'absolute left-0 top-1/2 -translate-y-1/2 object-cover max-w-[clamp(3.25rem,-3.3081rem+27.9812vw,21.875rem)] w-full', 'paint-1-mobile', '', true, 460) ?>

            <h2 class="font-coolvetica font-normal text-center text-3xl sm:text-4xl md:text-5xl lg:text-6xl xl:text-8xl leading-[110%] text-white capitalize  relative max-w-[clamp(16.875rem,3.0704rem+58.8997vw,73.75rem)] w-full">local, professional and experienced painting team.</h2>

            <div class="btn-group relative">
                <a href="<?php echo $href_phone_number; ?>" class="btn btn-light"><?php echo $phone_number; ?></a>
                <a href="#contact" class="btn btn-secondary">Enquire Now</a>
            </div>
        </div>
    </section>

    <section id="specials" class="section-specials py-[clamp(3.125rem,2.3665rem+3.2362vw,6.25rem)]">
        <div class="container">
            <div class="specials-content">
                <h2 class="font-coolvetica font-normal text-center text-4xl md:text-5xl xl:text-6xl leading-[110%] text-secondary capitalize">Special Deals</h2>

                <?php imgx('special-deals', 'Special Deals', 'mx-auto w-auto object-contain lg:-mt-24', 'special-deals-mobile', '', true, 1024); ?>

                <div class="btn-group relative lg:-mt-20">
                    <a href="<?php echo $href_phone_number; ?>" class="btn btn-secondary"><?php echo $phone_number; ?></a>
                    <a href="#contact" class="btn btn-primary">Enquire Now</a>
                </div>
            </div>
        </div>
    </section>

    <section id="projects" class="section-projects h-[50vh]">
        <div class="container">
            <div class="projects-content">
                <h2 class="font-coolvetica font-normal text-center text-4xl md:text-5xl xl:text-6xl leading-[110%] text-secondary capitalize">Our Projects</h2>
            </div>
        </div>
    </section>

    <section class="section-testimonial h-[50vh]">

    </section>
</main>

<footer class="bg-secondary">
    <div class="container">
        <div class="top-footer-content flex flex-wrap gap-y-20 md:gap-y-0 py-[clamp(3.125rem,2.3665rem+3.2362vw,6.25rem)]">
            <div class="coll-1 w-full md:w-2/4 ">
                <a href=" /" class="logo ">
                    <?php imgx('logo-footer', 'Logo', 'w-full max-w-[clamp(13.125rem,9.0291rem+17.4757vw,30rem)] object-contain mx-auto md:mx-0'); ?>
                </a>
            </div>
            <div class="coll-2 w-1/2 md:w-1/4 flex flex-col gap-6 md:gap-8">
                <p class="font-coolvetica font-normal text-primary text-2xl  lg:text-4xl">Quick Links</p>
                <ul class="flex flex-col gap-5">
                    <li>
                        <a href="/" class="font-coolvetica !font-normal text-primary text-base lg:text-xl !text-white">Services</a>
                    </li>
                    <li>
                        <a href="/" class="font-coolvetica !font-normal text-primary text-base lg:text-xl !text-white">Why Choose Us</a>
                    </li>
                    <li>
                        <a href="/" class="font-coolvetica !font-normal text-primary text-base lg:text-xl !text-white">Specials</a>
                    </li>
                    <li>
                        <a href="/" class="font-coolvetica !font-normal text-primary text-base lg:text-xl !text-white">Projects</a>
                    </li>
                    <li>
                        <a href="/" class="font-coolvetica !font-normal text-primary text-base lg:text-xl !text-white">Testimonials</a>
                    </li>
                </ul>
            </div>
            <div class="coll-3 w-1/2 md:w-1/4 flex flex-col gap-6 md:gap-8">
                <p class="font-coolvetica font-normal text-primary text-2xl lg:text-4xl">Contact Us</p>
                <ul class="flex flex-col gap-5">
                    <li>
                        <a href="<?php echo $href_phone_number; ?>" class="font-coolvetica !font-normal text-primary text-base lg:text-xl !text-white"><?php echo $phone_number; ?></a>
                    </li>
                    <li>
                        <a href="<?php echo $href_emailcont; ?>" class="font-coolvetica !font-normal text-primary text-base lg:text-xl !text-white"><?php echo $emailcont; ?></a>
                    </li>
                    <li>
                        <a href="javascript:void(0)" class="font-coolvetica !font-normal text-primary text-base lg:text-xl !text-white">123 street name, Suburb, NSW 1234</a>
                    </li>
                </ul>

                <div class="social-media-links flex items-center justify-start gap-5">
                    <a href="#" class="text-primary text-base lg:text-xl !text-white"><?php svg_inline('icon-fb') ?></a>
                    <a href="#" class="text-primary text-base lg:text-xl !text-white"><?php svg_inline('icon-twitter-x') ?></a>
                    <a href="#" class="text-primary text-base lg:text-xl !text-white"><?php svg_inline('icon-ig') ?></a>
                    <a href="#" class="text-primary text-base lg:text-xl !text-white"><?php svg_inline('icon-yt') ?></a>
                    <a href="#" class="text-primary text-base lg:text-xl !text-white"><?php svg_inline('icon-linkedin') ?></a>
                </div>
            </div>
        </div>
    </div>

    <div class="bottom-footer-content bg-black border-t-gray-400 border-t-2 border-solid">
        <div class=" container">
            <div class="flex flex-col sm:flex-row items-center justify-between py-[clamp(1.875rem,1.5716rem+1.2945vw,3.125rem)] gap-10 ">
                <ul class="flex sm:gap-5 gap-2  text-white flex-col sm:flex-row text-center">
                    <li>Copyright <?php echo date('Y'); ?></li>
                    <li class="hidden sm:inline">|</li>
                    <li>IBH Painting Group</li>
                    <li class="hidden sm:inline">|</li>
                    <li>All Rights Reserved</li>
                </ul>
                <a href="<?php echo $aiimsflogolinks; ?>" target="_blank" class="w-auto object-contain"><?php svgx('aiims', 'AIIMS Group', 'w-full max-w-[120px] object-contain'); ?></a>
            </div>
        </div>
    </div>

</footer>