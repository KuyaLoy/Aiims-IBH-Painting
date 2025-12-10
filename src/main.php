<header class="fixed top-4 md:top-6 lg:top-8 xl:top-12 left-1/2 -translate-x-1/2 w-full z-20">
    <div class="container">
        <div class="bg-white rounded-full shadow-xl pl-2.5 md:pl-4 lg:pl-6 xl:pl-12 py-1.5 pr-2.5 flex items-center justify-between gap-2">
            <a href="/" class="logo">
                <?php imgx('logo', 'Logo', 'logo max-w-[clamp(7.1875rem,6.429rem+3.2362vw,10.3125rem)] w-full object-contain'); ?>
            </a>

            <nav class="hidden xl:flex items-center justify-center">
                <ul class="flex items-center justify-between gap-12">
                    <li>
                        <a href="/" class="text-lg !text-secondary  capitalize font-coolvetica">Services</a>
                    </li>
                    <li>
                        <a href="/" class="text-lg !text-secondary  capitalize font-coolvetica">Why choose us</a>
                    </li>
                    <li>
                        <a href="/" class="text-lg !text-secondary  capitalize font-coolvetica">Specials</a>
                    </li>
                    <li>
                        <a href="/" class="text-lg !text-secondary  capitalize font-coolvetica">Projects</a>
                    </li>
                    <li>
                        <a href="/" class="text-lg !text-secondary  capitalize font-coolvetica">Testimonials</a>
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
    <section class="section-banner relative min-h-screen overflow-hidden flex justify-center items-center">
        <div class="bg-cover absolute top-0 left-0 w-full h-full flex justify-center items-center -z-1">
            <?php imgx('bg-banner', 'Banner', 'banner-img block absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full h-full object-cover', 'bg-banner-mobile', '', false); ?>
        </div>

        <div class="banner-content flex items-center justify-center flex-col relative gap-4 lg:gap-5">
            <h1 class="text-center font-normal leading-[100%] font-coolvetica text-secondary text-5xl sm:text-6xl md:text-7xl lg:text-8xl xl:text-9xl">IBH Painting</h1>
            <h2 class="text-center text-accent  max-w-[400px] sm:max-w-[700px] w-full font-coolvetica text-2xl sm:text-3xl md:text-4xl lg:text-[40px] font-normal leading-[110%]">Sydney's Most Experienced Residential and Commercial Painting Specialist</h2>

            <?php imgx('satisfaction', 'Satisfaction Guaranteed', 'w-full max-w-[245px] sm:max-w-[300px] md:max-w-[350px] lg:max-w-[400px] object-contain'); ?>
        </div>

    </section>

    <section class="section-contact min-h-[500px] bg-white">
        <div class="container">
            <div class="contact-content"></div>
        </div>
    </section>
</main>

<footer>
    <h3>Hello World</h3>
</footer>