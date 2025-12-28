<!-- footer start -->

<div id="footer">

    <div class="container">
        <div class="row">

            <div class="footer-box-section">        

                </div>


                <div class="col-md-3 col-sm-12 footer-box">
                    <h6 style="color:gold">Psychic Services </h6>

                    <ul>
                        <li><a href="love-astrologer.php">Love Astrologer</a></li>
                        <li><a href="couple-disputes.php">Couple disputes</a></li>
                        <li><a href="love-marriage.php">Love marriage</a></li>
                        <li><a href="business-problem.php">Business problem</a></li>
                        <li><a href="evil-eye.php">Evil Eye Protection</a></li>
                        <li><a href="black-magic.php">Black magic</a></li>
                        <li><a href="negative-energy.php">Negitive energy</a></li>
                        <li><a href="palm-reading.php">Palm Reading</a></li>
                    </ul>

                </div>

                <div class="col-md-3 col-sm-12 footer-box">
                    <h6 style="color:gold">Quick Links </h6>

                    <ul>
                        <li> <a href="index.php">Home </a> </li>
                        <li> <a href="about-us.php">About Psychic </a> </li>
                        <li> <a href="contact-us.php">Contact Us </a> </li>
                    </ul>
                </div>

                <div class="col-md-3 col-sm-12 footer-box">
                    <h6 style="color:gold">Contact Us </h6>

                    <div class="foot-contact" style="position: relative; z-index: 10;">
                        <img src="images/footer-address-icon.png" alt="footer address">
                        <p style="margin: 0;">
                            <span>Address:</span>
                            <a href="https://www.google.com/maps/search/?api=1&query=<?php echo urlencode($address); ?>" 
                               target="_blank" 
                               style="color: inherit; text-decoration: none; display: inline-block; padding: 8px 0;">
                                <?php echo htmlspecialchars($address); ?>
                            </a>
                        </p>
                    </div>

                    <div class="foot-contact" style="position: relative; z-index: 10;">
                        <img src="images/footer-email-icon.png" alt="email-address">
                        <p style="margin: 0;">
                            <span>Email Support:</span>
                            <a href="mailto:<?php echo $email; ?>" 
                               style="color: inherit; text-decoration: none; display: inline-block; padding: 8px 0;">
                               <?php echo $email; ?>
                            </a>
                        </p>
                    </div>

                    <div class="foot-contact" style="position: relative; z-index: 10;">
                        <img src="images/footer-phone-icons.png" alt="phone address">
                        <p style="margin: 0;">
                            <span>Phone No: </span>
                            <a href="tel:<?php echo $linkphone; ?>" 
                               style="color: inherit; text-decoration: none; display: inline-block; padding: 8px 0;">
                               <?php echo $phone; ?>
                            </a>
                            <br>
                        </p>
                    </div>
                </div>

               

        </div>
    </div>
</div>

<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-MLMBVHJ9"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

</body>

<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
<script type="text/javascript" src="https://code.jquery.com/jquery-1.12.0.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/owl-carousel/1.3.3/owl.carousel.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/jssor.slider-27.5.0.min.js" type="text/javascript"></script>
<script type="text/javascript">jssor_1_slider_init();</script>
<script src="js/bootsnav.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/owl-carousel/1.3.3/owl.carousel.min.js"></script>
<script>
    $(document).ready(function() {
        $("#news-slider").owlCarousel({
            items: 3,
            itemsDesktop:[1199,2],
            itemsDesktopSmall:[980,2],
            itemsMobile:[600,1],
            pagination:false,
            navigationText:false,
            autoPlay:true
        });
    });
</script>
<script>
    $(document).ready(function(){
        $("#testimonial-slider").owlCarousel({
            items:3,
            itemsDesktop:[1000,1],
            itemsDesktopSmall:[979,1],
            itemsTablet:[768,1],
            pagination:false,
            navigation:true,
            navigationText:["",""],
            autoPlay:true
        });
    });
</script>

</html>
