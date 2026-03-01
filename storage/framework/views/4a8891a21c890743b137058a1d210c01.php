    <!-- Start Footer Area  -->
    <footer class="footer-area footer-style-one-wrapper bg-color-footer bg_images tmp-section-gap">
        <div class="container">
            <div class="footer-main footer-style-one">
                <div class="row g-5">
                    <div class="col-lg-5 col-md-6 col-sm-12 col-12">
                        <div class="single-footer-wrapper border-right mr--20">
                            <div class="logo">
                                <a href="<?php echo e(route('home')); ?>">
                                    <img src="<?php echo e(asset('frontend/assets/images/logo/white-logo-reeni.png')); ?>" alt="Saurav Pal - WordPress Developer">
                                </a>
                            </div>
                            <p class="description mt--30">
                                Expert WordPress Developer specialized in creating premium, high-performance websites and custom solutions.
                            </p>
                            <div class="social-link footer mt--30">
                                <a href="#"><i class="fa-brands fa-instagram"></i></a>
                                <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
                                <a href="#"><i class="fa-brands fa-twitter"></i></a>
                                <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-12 col-12">
                        <div class="single-footer-wrapper quick-link-wrap">
                            <h5 class="ft-title">Quick Link</h5>
                            <ul class="ft-link tmp-link-animation">
                                <li><a href="<?php echo e(route('home')); ?>">Home</a></li>
                                <li><a href="#about">About Me</a></li>
                                <li><a href="#service">Service</a></li>
                                <li><a href="<?php echo e(route('projects')); ?>">Portfolio</a></li>
                                <li><a href="#contact">Contact Me</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 col-12">
                        <div class="single-footer-wrapper contact-wrap">
                            <h5 class="ft-title">Contact</h5>
                            <ul class="ft-link tmp-link-animation">
                                <li>
                                    <span class="ft-icon"><i class="fa-solid fa-envelope"></i></span>
                                    <a href="mailto:sauravpal@example.com">sauravpal@example.com</a>
                                </li>
                                <li>
                                    <span class="ft-icon"><i class="fa-solid fa-location-dot"></i></span>
                                    <span>West Bengal, India</span>
                                </li>
                                <li>
                                    <span class="ft-icon"><i class="fa-solid fa-phone"></i></span>
                                    <a href="tel:+8801234567890">+8801234567890</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <div class="copyright-area-one">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="main-wrapper">
                        <p class="copy-right-para tmp-link-animation">
                            &copy; <?php echo e(date('Y')); ?>. All rights reserved by <a href="<?php echo e(route('home')); ?>">Saurav Pal</a>
                        </p>
                        <ul class="tmp-link-animation">
                            <li><a href="#">Terms & Condition</a></li>
                            <li><a href="#">Privacy Policy</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Footer Area  -->

    <!-- ready chatting option via email -->
    <div class="ready-chatting-option tmp-ready-chat">
        <input type="checkbox" id="click">
        <label for="click">
            <i class="fa-regular fa-comment-dots open"></i>
            <i class="fa-solid fa-xmark close"></i>
        </label>
        <div class="chat-option-list">
            <a class="single-chat-option" href="mailto:sauravpal@example.com">
                <i class="fa-light fa-envelope"></i>
                <span>Mail</span>
            </a>
            <a class="single-chat-option" href="tel:+8801234567890">
                <i class="fa-light fa-phone"></i>
                <span>Call</span>
            </a>
        </div>
    </div>
    <!-- End ready chatting option  -->

    <!-- Back to top -->
    <div class="progress-wrap">
        <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
            <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
        </svg>
    </div>
    <!-- Back to top end -->
<?php /**PATH /Users/sauravpal/Desktop/code/Personal-Portfolio/resources/views/frontend/layouts/footer.blade.php ENDPATH**/ ?>