<?php

include "db.php";

if ($_SERVER["REQUEST_METHOD"]==="POST") {
  $fullname = $_POST["fullname"];
  $contact = $_POST["contact"];
  $email = $_POST["email"];
  $services = $_POST["services"];
  
  $sql = $conn -> prepare("INSERT INTO request_consultation (fullname,contact,email,services) VALUES (?,?,?,?) ");

  $sql -> bind_param("sdss",$fullname,$contact,$email,$services);
  
  if ($sql->execute()) {
        echo "Data inserted successfully";
    } else {
        echo "Error: " . $sql->error;
    }

}


?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Urban Vastu Interior | Home</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap"
      rel="stylesheet">

<style>
:root {
  --green: #34483a;
  --dark: #202a23;
  --gold: #b38b55;
  --cream: #f7f4ee;
  --white: #ffffff;
}

* {
  box-sizing: border-box;
}

html {
  scroll-behavior: smooth;
  scroll-padding-top: 85px;
}

body {
  margin: 0;
  font-family: "DM Sans", Arial, sans-serif;
  color: var(--dark);
  background: var(--cream);
}

h1, h2, h3, h4 {
  font-family: "Playfair Display", Georgia, serif;
}

.navbar {
  background: white;
  padding: 12px 0;
  box-shadow: 0 2px 15px #0000000d;
}

.navbar-brand {
  color: var(--green);
  font-family: Georgia, serif;
  font-weight: 700;
}

.brand-logo {
  width: 45px;
  height: 45px;
  object-fit: contain;
  border-radius: 50%;
}

.nav-link {
  color: var(--dark);
  font-weight: 600;
}

.nav-link:hover {
  color: var(--gold);
}

.hero {
  position: relative;
  min-height: 620px;
  display: flex;
  align-items: center;
  overflow: hidden;
  background: var(--green);
  color: white;
}

.hero-image {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.hero::after {
  content: "";
  position: absolute;
  inset: 0;
  background: linear-gradient(90deg, #142018dd, #14201833);
}

.hero-content {
  position: relative;
  z-index: 1;
}

.hero h1 {
  max-width: 760px;
  font-size: clamp(2.8rem, 6vw, 5rem);
  line-height: 1.1;
}

.hero p {
  max-width: 550px;
  font-size: 1.15rem;
}

.eyebrow {
  color: var(--gold);
  font-size: .8rem;
  font-weight: 700;
  letter-spacing: 2px;
  text-transform: uppercase;
}

.btn-gold {
  background: var(--gold);
  color: white;
  border: 0;
  border-radius: 5px;
  padding: 12px 24px;
  font-weight: 600;
}

.btn-gold:hover {
  background: #916b3b;
  color: white;
}

.section {
  padding: 80px 0;
}

.section-title {
  font-size: clamp(2rem, 4vw, 3rem);
}

.card {
  border: 0;
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 8px 25px #00000012;
  transition: transform .25s;
}

.card:hover {
  transform: translateY(-5px);
}

.card-img-top {
  width: 100%;
  height: 230px;
  object-fit: cover;
  background: var(--green);
}

.card-body {
  padding: 22px;
}

.projects {
  background: #eae8df;
}

.filter-btn {
  border: 1px solid var(--green);
  color: var(--green);
  background: transparent;
  border-radius: 30px;
  padding: 8px 18px;
  margin: 4px;
}

.filter-btn.active,
.filter-btn:hover {
  background: var(--green);
  color: white;
}

.project[hidden] {
  display: none !important;
}

.preview-btn {
  display: block;
  width: 100%;
  border: 0;
  padding: 0;
  background: var(--green);
  overflow: hidden;
}

.preview-btn img {
  transition: transform .3s;
}

.preview-btn:hover img {
  transform: scale(1.05);
}

.contact {
  background: var(--green);
  color: white;
}

footer {
  background: var(--dark);
  color: #ddd;
  padding: 24px 0;
}

@media(max-width: 767px) {
  .hero {
    min-height: 520px;
  }

  .section {
    padding: 55px 0;
  }
}
</style>
</head>

<body>

<!-- NAVIGATION -->
<nav class="navbar navbar-expand-lg sticky-top">
  <div class="container">

    <a class="navbar-brand d-flex align-items-center gap-2" href="#home">
      <img class="brand-logo"
           src="https://i.ibb.co/WpyN85FJ/urbanvastuinterior-logo.jpg"
           alt="Urban Vastu Interior logo"
           data-fallback="logo">
      Urban Vastu Interior
    </a>

    <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#mainMenu"
            aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainMenu">
      <div class="navbar-nav ms-auto gap-lg-3">
        <a class="nav-link" href="#home">Home</a>
        <a class="nav-link" href="#services">Services</a>
        <a class="nav-link" href="#projects">Projects</a>
        <a class="nav-link" href="#contact">Contact</a>
        <a class="nav-link" href="login.php">Login</a>
      </div>
    </div>

  </div>
</nav>

<!-- HERO -->
<header id="home" class="hero">
  <img class="hero-image"
       src="https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1920&q=85"
       data-fallback="hero"
       alt="Elegant modern living room"
       fetchpriority="high">

  <div class="container hero-content py-5">
    <div class="eyebrow mb-3">Design · Comfort · Harmony</div>
    <h1>Beautiful interiors for the way you live.</h1>
    <p class="my-4">
      Discover thoughtfully designed spaces that blend modern elegance,
      functionality and Vastu principles.
    </p>
    <a href="#projects" class="btn btn-gold me-2 mb-2">Explore Projects</a>
    <a href="#contact" class="btn btn-outline-light px-4 mb-2">Get a Quote</a>
  </div>
</header>

<!-- SERVICES -->
<section id="services" class="section">
  <div class="container">

    <div class="text-center mb-5">
      <div class="eyebrow mb-2">What we do</div>
      <h2 class="section-title">Our Interior Services</h2>
      <p class="text-secondary">Beautiful spaces designed around your needs.</p>
    </div>

    <div class="row g-4">

      <div class="col-md-4">
        <div class="card h-100">
          <img class="card-img-top"
               src="https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=900&q=85"
               data-fallback="Living Room"
               alt="Living room interior" loading="lazy">
          <div class="card-body">
            <h3>Living Room</h3>
            <p class="text-secondary">
              Elegant living rooms with comfortable furniture and practical layouts.
            </p>
            <a href="#contact" class="text-decoration-none">Get a Quote →</a>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card h-100">
          <img class="card-img-top"
               src="https://images.unsplash.com/photo-1616594039964-ae9021a400a0?auto=format&fit=crop&w=900&q=85"
               data-fallback="Bedroom"
               alt="Bedroom interior" loading="lazy">
          <div class="card-body">
            <h3>Bedroom &amp; Wardrobe</h3>
            <p class="text-secondary">
              Relaxing bedrooms with custom storage and elegant wardrobes.
            </p>
            <a href="#contact" class="text-decoration-none">Get a Quote →</a>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card h-100">
          <img class="card-img-top"
               src="https://images.unsplash.com/photo-1556912172-45b7abe8b7e1?auto=format&fit=crop&w=900&q=85"
               data-fallback="Kitchen"
               alt="Modular kitchen interior" loading="lazy">
          <div class="card-body">
            <h3>Modular Kitchen</h3>
            <p class="text-secondary">
              Stylish and functional kitchens designed for everyday living.
            </p>
            <a href="#contact" class="text-decoration-none">Get a Quote →</a>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- PROJECTS -->
<section id="projects" class="section projects">
  <div class="container">

    <div class="text-center mb-4">
      <div class="eyebrow mb-2">Our Portfolio</div>
      <h2 class="section-title">Featured Projects</h2>
      <p class="text-secondary">Explore our interior design concepts.</p>

      <div id="filters">
        <button class="filter-btn active" data-filter="all">All</button>
        <button class="filter-btn" data-filter="living">Living Room</button>
        <button class="filter-btn" data-filter="bedroom">Bedroom</button>
        <button class="filter-btn" data-filter="kitchen">Kitchen</button>
      </div>
    </div>

    <div class="row g-4">

      <div class="col-md-4 project" data-category="living">
        <div class="card h-100">
          <button class="preview-btn" type="button"
                  data-title="Contemporary Lounge">
            <img class="card-img-top"
                 src="https://images.unsplash.com/photo-1600210492493-0946911123ea?auto=format&fit=crop&w=1000&q=85"
                 data-fallback="Living Room"
                 alt="Contemporary lounge" loading="lazy">
          </button>
          <div class="card-body">
            <small class="text-secondary">LIVING ROOM</small>
            <h3>Contemporary Lounge</h3>
            <p class="text-secondary mb-0">Click the image to enlarge.</p>
          </div>
        </div>
      </div>

      <div class="col-md-4 project" data-category="bedroom">
        <div class="card h-100">
          <button class="preview-btn" type="button"
                  data-title="Serene Bedroom">
            <img class="card-img-top"
                 src="https://images.unsplash.com/photo-1616594039964-ae9021a400a0?auto=format&fit=crop&w=1000&q=85"
                 data-fallback="Bedroom"
                 alt="Serene bedroom" loading="lazy">
          </button>
          <div class="card-body">
            <small class="text-secondary">BEDROOM</small>
            <h3>Serene Retreat</h3>
            <p class="text-secondary mb-0">Click the image to enlarge.</p>
          </div>
        </div>
      </div>

      <div class="col-md-4 project" data-category="kitchen">
        <div class="card h-100">
          <button class="preview-btn" type="button"
                  data-title="Modern Kitchen">
            <img class="card-img-top"
                 src="https://images.unsplash.com/photo-1556911220-bff31c812dba?auto=format&fit=crop&w=1000&q=85"
                 data-fallback="Kitchen"
                 alt="Modern kitchen" loading="lazy">
          </button>
          <div class="card-body">
            <small class="text-secondary">KITCHEN</small>
            <h3>Modern Kitchen</h3>
            <p class="text-secondary mb-0">Click the image to enlarge.</p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- CONTACT -->
<section id="contact" class="section contact">
    <div class="container" >
        <form action="" method = "POST">

        <div class="col-lg-6">
         <div class="eyebrow mb-2">Let's Work Together</div>
         <h2 class="section-title">Start Your Interior Project</h2>
         <p>Tell us about your space and let's create your dream interior.</p>
         <p>
          Email:
          <a class="text-white" href="mailto:urbanvastuinterior@gmail.com">
            urbanvastuinterior@gmail.com
          </a>
         </p>
        </div>
   
        <div class="col-lg-6">
         <h3 class="mb-3">Request a Consultation</h3>    
          
           
         <div class="mb-3">
          <label for="" class="form-label">FullName</label>
          <input
            type="text"
            class="form-control"
            name="fullname"
            id=""
            aria-describedby="helpId"
            placeholder="enter your full name"
          />
         
         </div>
         
          <div class="mb-3">
            <label for="" class="form-label">contact</label>
            <input
              type="text"
              class="form-control"
              name="contact"
              id=""
              aria-describedby="helpId"
              placeholder="enter your mobile number"
            />
            
          </div>
          
        
          <div class="mb-3">
            <label for="" class="form-label">Email</label>
            <input
                type="email"
                class="form-control"
                name="email"
                id=""
                aria-describedby="emailHelpId"
                placeholder="abc@mail.com"
            />
            
          </div>
          
          <div class="mb-3">
            <label for="service" class="form-label">Service</label>
            <select id="service" name="services"  class="form-select" required>
              <option value="">Choose a service</option>
              <option value="living room">Living Room</option>
              <option value="bedroom and wardrobe">Bedroom &amp; Wardrobe</option>
              <option value="modular kitchen">Modular Kitchen</option>
              <option value="complete interior">Complete Interior</option>
            </select>
          </div>

          <button type="submit" class="btn btn-gold w-100">
            Request Consultation
          </button>
        </div>   
        </form>
    </div>    
</section>


<!-- IMAGE PREVIEW MODAL -->
<div class="modal fade" id="imageModal" tabindex="-1"
     aria-labelledby="imageTitle" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content bg-dark">
      <div class="modal-header border-0">
        <h4 class="modal-title text-white" id="imageTitle">Project Preview</h4>
        <button type="button" class="btn-close btn-close-white"
                data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <img id="previewImage" class="img-fluid w-100"
             alt="Selected project preview">
      </div>
    </div>
  </div>
</div>

<!-- FOOTER -->
<footer class="text-center">
  <div class="container">
   Since © 1995 Urban Vastu Interior &nbsp; | &nbsp; Developed by Er. Rampratap Sahani  </div>
</footer>

<!-- Bootstrap JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
// 1. Create a built-in fallback image
function fallbackImage(label) {
  const svg = `
    <svg xmlns="http://www.w3.org/2000/svg" width="1200" height="700">
      <rect width="100%" height="100%" fill="#34483a"/>
      <rect x="35" y="35" width="1130" height="630"
            rx="12" fill="none" stroke="#b38b55" stroke-width="3"/>
      <text x="50%" y="47%" text-anchor="middle"
            font-family="Georgia" font-size="46" fill="#ffffff">
        Urban Vastu Interior
      </text>
      <text x="50%" y="56%" text-anchor="middle"
            font-family="Arial" font-size="25" fill="#d8c5a8">
        ${label}
      </text>
    </svg>`;
  return "data:image/svg+xml;charset=UTF-8," + encodeURIComponent(svg);
}

// 2. Handle failed online images
document.querySelectorAll("img[data-fallback]").forEach(function(img) {
  function replaceBrokenImage() {
    if (img.dataset.failed) return;
    img.dataset.failed = "true";
    img.src = fallbackImage(img.dataset.fallback);
  }

  img.addEventListener("error", replaceBrokenImage);

  if (img.complete && img.naturalWidth === 0) {
    replaceBrokenImage();
  }
});

// 3. Filter project cards
const filters = document.querySelectorAll(".filter-btn");
const projects = document.querySelectorAll(".project");

filters.forEach(function(button) {
  button.addEventListener("click", function() {
    filters.forEach(function(btn) {
      btn.classList.remove("active");
    });

    button.classList.add("active");

    projects.forEach(function(project) {
      project.hidden =
        button.dataset.filter !== "all" &&
        project.dataset.category !== button.dataset.filter;
    });
  });
});

// 4. Open project image preview
const modalElement = document.getElementById("imageModal");

document.querySelectorAll(".preview-btn").forEach(function(button) {
  button.addEventListener("click", function() {
    const img = button.querySelector("img");

    document.getElementById("previewImage").src =
      img.currentSrc || img.src;

    document.getElementById("imageTitle").textContent =
      button.dataset.title;

    if (window.bootstrap) {
      bootstrap.Modal.getOrCreateInstance(modalElement).show();
    } else {
      window.open(img.currentSrc || img.src, "_blank");
    }
  });
});

// 5. Consultation form: prepare an email
document.getElementById("contactForm").addEventListener("submit", function(e) {
  e.preventDefault();

  const name = document.getElementById("name").value;
  const email = document.getElementById("email").value;
  const service = document.getElementById("service").value;

  const subject = encodeURIComponent("Interior Consultation - " + service);
  const body = encodeURIComponent(
    "Name: " + name + "\nEmail: " + email + "\nService: " + service
  );

  document.getElementById("formMessage").textContent =
    "Your email app will open. Send the prepared message to complete your request.";

  window.location.href =
    "mailto:urbanvastuinterior@gmail.com?subject=" + subject + "&body=" + body;
});

// 6. Current year
document.getElementById("year").textContent = new Date().getFullYear();
</script>

</body>
</html>
