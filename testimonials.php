<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coffee Website</title>
     <!-- Linking Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <!-- Lining Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css"/>
    <link rel="stylesheet" href="index.css">
</head>
<body>
<?php  include 'header.php'; ?>
<!-- Testimonials Section -->
<main>
<section class="testimonials-section" id="testimonials">
<h2 class="section-title">Testimonials</h2>
<div class="section-content">
    <div class="slider-wrapper swiper">
        <ul class="testimonials-list swiper-wrapper">
            <li class="testimonial swiper-slide">
                <img src="image/user-1.jpg" alt="User" class="user-image">
                <h3 class="name">Sarah Johnson</h3>
                <i class="feedback">"Loved the French roast. Perfectly balanced and rich."</i>
            </li>
            <li class="testimonial swiper-slide">
                <img src="image/user-2.jpg" alt="User" class="user-image">
                <h3 class="name">James Wilson</h3>
                <i class="feedback">"Great espresso blend! Smooth and bold flavor. Fast shipping."</i>
            </li>
            <li class="testimonial swiper-slide">
                <img src="image/user-3.jpg" alt="User" class="user-image">
                <h3 class="name">Michael Brown</h3>
                <i class="feedback">"Fantastic mocha flavor. Fresh and aromatic. Quick shipping."</i>
            </li>
            <li class="testimonial swiper-slide">
                <img src="image/user-4.jpg" alt="User" class="user-image">
                <h3 class="name">Emily Harris</h3>
                <i class="feedback">"Excellent quality! Fresh beans and quick delivery. Highly recommend."</i>
            </li>
            <li class="testimonial swiper-slide">
                <img src="image/user-5.jpg" alt="User" class="user-image">
                <h3 class="name">Anthony Thompson</h3>
                <i class="feedback">"Best decaf I've tried! Smooth and Flavorful. Arrived promptly."</i>
            </li>
        </ul>

        <div class="swiper-pagination"></div>
        <div class="swiper-slide-button swiper-button-prev"></div>
        <div class="swiper-slide-button swiper-button-next"></div>
    </div> 

</div> 
</section>
</main>
<!-- Linkin Swiper scrip -->
<script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>
</body>
</html>