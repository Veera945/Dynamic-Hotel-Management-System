

<!-- Preloader -->
    <div class="preloader">
        <div class="centered">
            <div class="cont">
                <div class="loader-circle"></div>
                <div class="loader-line-mask">
                    <div class="loader-line"></div>
                </div> <img src="assets/img/preloader.png" alt="">
            </div>
        </div>
    </div>
    <!-- Progress scroll totop -->
    <div class="progress-wrap cursor-pointer">
        <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
            <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
        </svg>
    </div>
    <!-- Navbar Top -->
    <div class="navbar-top">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="widget mr-30"><a href="tel:+12345678910"><i class="fa-solid fa-phone"></i>+1 234 567 8910</a></div>
                    <div class="widget"><a href="mailto:hi@rixoshotel.com"><i class="fa-solid fa-envelope"></i>hi@rixoshotel.com</a></div>
                </div>
                <div class="col-md-6 text-end">
                    <div class="social">
                        <ul>
                            <li><a href="#"><i class="fa-brands fa-youtube"></i></a></li>
                            <li><a href="#"><i class="fa-brands fa-linkedin-in"></i></a></li>
                            <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                            <li><a href="#"><i class="fa-brands fa-twitter"></i></a></li>
                            <li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <!-- Logo -->
            <div class="logo-wrapper">
                <a class="logo" href="index.php"> <img src="assets/img/logo.png" class="logo-img" alt=""> </a>
                <!-- <div class="logo"><h2>Rixos</h2></div> -->
            </div>
            <!-- Button -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar" aria-controls="navbar" aria-expanded="false" aria-label="Toggle navigation"> <span class="navbar-toggler-icon"><i class="fa-light fa-bars"></i></span> </button>
            <!-- Menu -->
            <div class="collapse navbar-collapse" id="navbar">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"> <a class="nav-link active" href="index.php" >Home </a></li>
                    <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                    <li class="nav-item "> <a class="nav-link" href="rooms.php">Rooms</a></li>
	                <li class="nav-item"><a class="nav-link" href="team.php">Team</a></li>
	                <li class="nav-item"><a class="nav-link" href="gallery-image.php">Gallery</a></li>
	                <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
	            </ul>

                <div class="navbar-right">
                    <a class="button" href="#"><i class="fa-solid fa-calendar-check"></i> Book Now</a>
                </div>
            </div>
        </div>
    </nav>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            let currentPage = window.location.pathname.split("/").pop();

            if (currentPage === "" || currentPage === null) {
                currentPage = "index.php";
            }

            let navLinks = document.querySelectorAll(".navbar-nav .nav-link");

            navLinks.forEach(link => {
                link.classList.remove("active");

                let linkPage = link.getAttribute("href");
                if (linkPage === currentPage) {
                    link.classList.add("active");
                }
            });
        });
</script>