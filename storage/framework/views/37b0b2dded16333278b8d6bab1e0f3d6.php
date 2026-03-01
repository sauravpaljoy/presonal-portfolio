<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Saurav Pal - Professional WordPress Developer Portfolio. Specializing in custom themes, WooCommerce, and Elementor development.">
    <link rel="shortcut icon" type="image/x-icon" href="<?php echo e(asset('frontend/assets/images/favicon.svg')); ?>">
    <title><?php echo $__env->yieldContent('title', 'Saurav Pal - WordPress Developer'); ?></title>
    <!-- Bootstrap min css -->
    <link rel="stylesheet" href="<?php echo e(asset('frontend/assets/css/vendor/fontawesome.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('frontend/assets/css/plugins/swiper.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('frontend/assets/css/plugins/odometer.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('frontend/assets/css/vendor/animate.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('frontend/assets/css/vendor/bootstrap.min.css')); ?>">
    <!-- custom css -->
    <link rel="stylesheet" href="<?php echo e(asset('frontend/assets/css/style.css')); ?>">
    <?php echo $__env->yieldContent('extra_css'); ?>
</head>

<body class="<?php echo $__env->yieldContent('body_class', 'index-11'); ?>">

    <?php echo $__env->make('frontend.layouts.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php echo $__env->yieldContent('content'); ?>

    <?php echo $__env->make('frontend.layouts.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Scripts -->
    <script src="<?php echo e(asset('frontend/assets/js/vendor/jquery.js')); ?>"></script>
    <script src="<?php echo e(asset('frontend/assets/js/vendor/jquery-ui.min.js')); ?>"></script>
    <script src="<?php echo e(asset('frontend/assets/js/vendor/waypoints.min.js')); ?>"></script>
    <script src="<?php echo e(asset('frontend/assets/js/plugins/odometer.js')); ?>"></script>
    <script src="<?php echo e(asset('frontend/assets/js/vendor/appear.js')); ?>"></script>
    <script src="<?php echo e(asset('frontend/assets/js/vendor/jquery-one-page-nav.js')); ?>"></script>
    <script src="<?php echo e(asset('frontend/assets/js/plugins/swiper.js')); ?>"></script>
    <script src="<?php echo e(asset('frontend/assets/js/plugins/gsap.js')); ?>"></script>
    <script src="<?php echo e(asset('frontend/assets/js/plugins/splittext.js')); ?>"></script>
    <script src="<?php echo e(asset('frontend/assets/js/plugins/scrolltigger.js')); ?>"></script>
    <script src="<?php echo e(asset('frontend/assets/js/plugins/scrolltoplugins.js')); ?>"></script>
    <script src="<?php echo e(asset('frontend/assets/js/plugins/smoothscroll.js')); ?>"></script>
    <script src="<?php echo e(asset('frontend/assets/js/vendor/bootstrap.min.js')); ?>"></script>
    <script src="<?php echo e(asset('frontend/assets/js/vendor/waw.js')); ?>"></script>
    <script src="<?php echo e(asset('frontend/assets/js/plugins/isotop.js')); ?>"></script>
    <script src="<?php echo e(asset('frontend/assets/js/plugins/animation.js')); ?>"></script>
    <script src="<?php echo e(asset('frontend/assets/js/plugins/contact.form.js')); ?>"></script>
    <script src="<?php echo e(asset('frontend/assets/js/vendor/backtop.js')); ?>"></script>
    <script src="<?php echo e(asset('frontend/assets/js/vendor/particle.js')); ?>"></script>
    <script src="<?php echo e(asset('frontend/assets/js/plugins/text-type.js')); ?>"></script>
    <script src="<?php echo e(asset('frontend/assets/js/main.js')); ?>"></script>
    <?php echo $__env->yieldContent('extra_js'); ?>

</body>

</html>
<?php /**PATH /Users/sauravpal/Desktop/code/Personal-Portfolio/resources/views/frontend/layouts/main.blade.php ENDPATH**/ ?>