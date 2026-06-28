<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coffee Website</title>
     <!-- Linking Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="index.css">
</head>
<body>
    <?php  include 'header.php'; ?>

<!-- Contact section -->
<section class="contact-section" id="contact">
<h2 class="section-title">Contact Us</h2>
<div class="section-content">
<ul class="contact-info-list">
<li class="contact-info">
<i class="fa-solid fa-location-crosshairs"></i>
<p>123 Campsite Avenue, Wilderness, CA 98765</p>
</li>
<li class="contact-info">
<i class="fa-solid fa-envelope"></i>
<p>info@coffeeshopwebsite.com</p>
</li>
<li class="contact-info">
<i class="fa-solid fa-phone"></i>
<p>(123) 456-7890</p>
</li>
<li class="contact-info">
<i class="fa-regular fa-clock"></i>
<p>Monday - Friday: 9:00 AM - 5:00 PM</p>
</li>
<li class="contact-info">
<i class="fa-regular fa-clock"></i>
<p>Saturday: 10:00 AM - 3:00 PM</p>
</li>
<li class="contact-info">
<i class="fa-regular fa-clock"></i>
<p>Sunday:  Closed</p>
</li>
<li class="contact-info">
<i class="fa-solid fa-globe"></i>
<p><a href="https://www.codingnepalweb.com">www.codingnepalweb.com</a></p>
</li>
</ul>
<form action="#" class="contact-form">
    <input type="text" placeholder="Your name" class="form-input" required><br>
    <input type="email" placeholder="Your email" class="form-input" required><br>
    <textarea placeholder="Your message" class="form-input" required></textarea><br>
    <button type="submit" class="submit-button">Submit</button>
</form>
</div>
</section>

    <script src="index.js"></script>
</body>
</html>