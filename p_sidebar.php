<!-- ======= SIDEBAR START ======= -->
<style>
  .main-sidebar {
    position: fixed;
    top: 0;
    left: 0;
    height: 100vh; /* Full height */
    width: 260px;
    background: linear-gradient(180deg, #0d1b25 0%, #9c5c1c 100%);
    color: #fff;
    overflow-y: auto;
    border-right: 2px solid #f3e58d;
  }

  .brand-link {
    display: block;
    text-align: center;
    font-weight: 700;
    font-size: 1.4rem;
    color: #f3e58d !important;
    text-transform: uppercase;
    padding: 18px 0;
    border-bottom: 2px solid rgba(255, 255, 255, 0.2);
    letter-spacing: 1px;
  }

  .nav-link {
    color: #fff !important;
    font-weight: 500;
    padding: 10px 20px;
    transition: all 0.3s ease;
  }

  .nav-link:hover {
    background: rgba(243, 229, 141, 0.2);
    color: #f3e58d !important;
    border-radius: 6px;
  }

  .nav-icon {
    margin-right: 10px;
  }

  .nav-treeview .nav-link {
    font-size: 0.95rem;
    padding-left: 40px;
  }


  .nav-treeview .nav-link:hover {
    background: rgba(243, 229, 141, 0.15);
  }

  .nav-item .disabled-link {
    cursor: default;
  }

  /* ===== Arrow / Toggle Icon Color ===== */
  .fa-angle-left, .fa-angle-down, .fa-bars {
    color: #9c5c1c !important;
  }

  /* Scrollbar styling */
  .main-sidebar::-webkit-scrollbar {
    width: 6px;
  }
  .main-sidebar::-webkit-scrollbar-thumb {
    background-color: rgba(243, 229, 141, 0.4);
    border-radius: 4px;
  }

  /* Content wrapper adjustment */
  .content-wrapper {
    margin-left: 260px; /* Matches sidebar width */
    padding: 30px;
    background-color: #fff;
    min-height: 100vh;
  }
</style>

<aside class="main-sidebar">
  <a href="admin_panel.php" class="brand-link">Emirates Foods</a>

  <div class="sidebar px-2">
    <nav class="mt-3">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">

        <!-- Dashboard -->
        <li class="nav-item">
          <a href="admin_panel.php" class="nav-link">
            <i class="nav-icon fas fa-tachometer-alt"></i>
            <p>Dashboard</p>
          </a>
        </li>

        <!-- Home -->
        <li class="nav-item has-treeview">
          <a href="#" class="nav-link disabled-link">
            <i class="nav-icon fas fa-home"></i>
            <p>Home <i class="right fas fa-angle-left"></i></p>
          </a>
          <ul class="nav nav-treeview ms-3">
  <li class="nav-item">
    <a href="site_header_read.php" class="nav-link">
      <i class="fas fa-image nav-icon"></i><p>Header</p>
    </a>
  </li>
  <li class="nav-item">
    <a href="manage_global_locations.php" class="nav-link">
      <i class="fas fa-globe-asia nav-icon"></i><p>Our Global Presence</p>
    </a>
  </li>
  <li class="nav-item">
    <a href="manage_core_services.php" class="nav-link">
      <i class="fas fa-cogs nav-icon"></i><p>Our Core Services</p>
    </a>
  </li>
  <li class="nav-item">
    <a href="testimonials.php" class="nav-link">
      <i class="fas fa-comment-dots nav-icon"></i><p>Our Client Say</p>
    </a>
  </li>
  <li class="nav-item">
    <a href="partners.php" class="nav-link">
      <i class="fas fa-handshake nav-icon"></i><p>Our Valued Partners</p>
    </a>
  </li>
</ul>

        </li>
<!-- About -->
<li class="nav-item has-treeview">
  <a href="#" class="nav-link disabled-link">
    <i class="nav-icon fas fa-building"></i>
    <p>About <i class="right fas fa-angle-left"></i></p>
  </a>
  <ul class="nav nav-treeview ms-3">
    <li class="nav-item">
      <a href="about_testimonials.php" class="nav-link">
        <i class="fas fa-smile-beam nav-icon"></i>
        <p>Happy Clients</p>
      </a>
    </li>
  </ul>
</li>


        <!-- Services -->
        <li class="nav-item has-treeview">
          <a href="#" class="nav-link disabled-link">
            <i class="nav-icon fas fa-cogs"></i>
            <p>Services <i class="right fas fa-angle-left"></i></p>
          </a>
          <ul class="nav nav-treeview ms-3">
            <li class="nav-item"><a href="s_services.php" class="nav-link"><i class="fas fa-concierge-bell nav-icon"></i><p>All Services</p></a></li>

            <li class="nav-item"><a href="service_categories.php" class="nav-link"><i class="fas fa-layer-group nav-icon"></i><p>Categories</p></a></li>
          </ul>
        </li>

        <!-- Portfolio -->
        <li class="nav-item has-treeview">
          <a href="#" class="nav-link disabled-link">
            <i class="nav-icon fas fa-briefcase"></i>
            <p>Portfolio <i class="right fas fa-angle-left"></i></p>
          </a>
          <ul class="nav nav-treeview ms-3">
            <li class="nav-item"><a href="projects.php" class="nav-link"><i class="fas fa-th-large nav-icon"></i><p>Projects</p></a></li>
             <li class="nav-item"><a href="stats.php" class="nav-link"><i class="fas fa-chart-bar nav-icon"></i><p>Company Stats</p></a></li>

          </ul>
        </li>

        <!-- Blog -->
<li class="nav-item has-treeview">
  <a href="#" class="nav-link disabled-link">
    <i class="nav-icon fas fa-blog"></i>
    <p>Blog <i class="right fas fa-angle-left"></i></p>
  </a>
  <ul class="nav nav-treeview ms-3">
    <li class="nav-item">
      <a href="blogs_read.php" class="nav-link">
        <i class="fas fa-pen-nib nav-icon"></i><p>All Blogs</p>
      </a>
    </li>
    <li class="nav-item">
      <a href="gallery.php" class="nav-link">
        <i class="fas fa-images nav-icon"></i><p>Gallery</p>
      </a>
    </li>
    <li class="nav-item">
      <a href="newsletter.php" class="nav-link">
        <i class="fas fa-envelope-open-text nav-icon"></i><p>Newsletter</p>
      </a>
    </li>
    <li class="nav-item">
      <a href="comments.php" class="nav-link">
        <i class="fas fa-comments nav-icon"></i><p>Comments</p>
      </a>
    </li>
  </ul>
</li>

<!-- Careers -->
<li class="nav-item has-treeview">
  <a href="#" class="nav-link disabled-link">
    <i class="nav-icon fas fa-user-tie"></i>
    <p>Careers <i class="right fas fa-angle-left"></i></p>
  </a>
  <ul class="nav nav-treeview ms-3">
    <li class="nav-item">
      <a href="job_openings.php" class="nav-link">
        <i class="fas fa-briefcase nav-icon"></i>
        <p>Current Opening</p>
      </a>
    </li>
    <li class="nav-item">
      <a href="job_requirements.php" class="nav-link">
        <i class="fas fa-clipboard-list nav-icon"></i>
        <p>Job Requirements</p>
      </a>
    </li>
    <li class="nav-item">
      <a href="career_applications.php" class="nav-link">
        <i class="fas fa-user-check nav-icon"></i>
        <p>Applicants</p>
      </a>
    </li>
  </ul>
</li>

<!-- Contact -->
<li class="nav-item has-treeview">
  <a href="#" class="nav-link disabled-link">
    <i class="nav-icon fas fa-address-book"></i>
    <p>Contact <i class="right fas fa-angle-left"></i></p>
  </a>
  <ul class="nav nav-treeview ms-3">
    <li class="nav-item">
      <a href="contact_info.php" class="nav-link">
        <i class="fas fa-id-card nav-icon"></i>
        <p>Details</p>
      </a>
    </li>
    <li class="nav-item">
      <a href="contact_messages.php" class="nav-link">
        <i class="fas fa-envelope-open-text nav-icon"></i>
        <p>Message</p>
      </a>
    </li>
  </ul>
</li>

         <!-- About -->
        <li class="nav-item has-treeview">
          <a href="#" class="nav-link disabled-link">
            <i class="nav-icon fas fa-info-circle"></i>
            <p>Footer<i class="right fas fa-angle-left"></i></p>
          </a>
          <ul class="nav nav-treeview ms-3">
            <li class="nav-item"><a href="read_footer_content.php" class="nav-link"><i class="fas fa-bullseye nav-icon"></i><p>Footer</p></a></li>
          </ul>
        </li>
        <!-- change password -->
         <li class="nav-item">
  <a href="change_credentials.php" class="nav-link">
    <i class="nav-icon fas fa-user-cog"></i>
    <p>Change Credentials</p>
  </a>
</li>

        <!-- Logout -->
        <li class="nav-item mt-3">
          <a href="logout.php" class="nav-link text-danger fw-bold">
            <i class="nav-icon fas fa-sign-out-alt"></i>
            <p>Logout</p>
          </a>
        </li>

      </ul>
    </nav>
  </div>
</aside>
<!-- ======= SIDEBAR END ======= -->

<!-- ======= CONTENT WRAPPER ======= -->
<div class="content-wrapper">
  <!-- Your main content starts here -->

