<!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="home.php" class="brand-link">
      <img src="dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">Admin Panel</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="javascript:void(0)" class="d-block"><?php echo $_SESSION['username']; ?></a>
        </div>
      </div>

      <!-- SidebarSearch Form -->
      <div class="form-inline">
        <div class="input-group" data-widget="sidebar-search">
          <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
          <div class="input-group-append">
            <button class="btn btn-sidebar">
              <i class="fas fa-search fa-fw"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <li class="nav-item">
            <a href="home" class="nav-link">
              <i class="nav-icon fa-solid fa-grip text-info"></i>
              <p>Dashboard</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon text-info fas fa-house"></i>
              <p>
                Home
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="manageHome" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Hero Home</p>
                </a>
              </li>

              <li class="nav-item">
                <a href="manageOffers" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Offers</p>
                </a>
              </li>             
              
            </ul>
          </li>


          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon text-info fa-solid fa-user"></i>    
              <p>
                About
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="manageHero" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Hero section</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="manageAboutus" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>About us</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="manageAboutService" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Services</p>
                </a>
              </li>
            </ul>
          </li>  

          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon text-info fa-solid fa-bed"></i> 
              <p>
                Rooms
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="manageRooms" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Hero Rooms</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="manageRoomDetails" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Room Details</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="manageRoomService" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Room Service</p>
                </a>
              </li>
            </ul>
          </li> 

          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon text-info fa-solid fa-people-group"></i> 
              <p>
                Team
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="manageTeam" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Hero Team</p>
                </a>
              </li>              
              <li class="nav-item">
                <a href="manageTeamMembers" class="nav-link"> 
                  <i class="far fa-circle nav-icon"></i>
                  <p>Team Members</p>
                </a>
              </li>
            </ul>
          </li>

          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon text-info fa-solid fa-image"></i>
              <p>
                Gallery
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="manageGallery" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Hero Gallery</p>
                </a>
              </li>              
              <li class="nav-item">
                <a href="manageGalleryImages" class="nav-link"> 
                  <i class="far fa-circle nav-icon"></i>
                  <p>Gallery Images</p>
                </a>
              </li>
            </ul>
          </li>


          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon text-info fa-solid fa-phone"></i> 
              <p>
                Contact
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="manageContact" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Hero Contact</p>
                </a>
              </li>              
              <li class="nav-item">
                <a href="manageContactDetails" class="nav-link"> 
                  <i class="far fa-circle nav-icon"></i>
                  <p>Contact Details</p>
                </a>
              </li>
            </ul>
          </li>

          <li class="nav-item">
            <a href="changePassword" class="nav-link">
              <i class="nav-icon fas fa-key text-info"></i>
              <p>Change Password</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="logout" class="nav-link">
              <i class="nav-icon fas fa-sign-out-alt text-info"></i>
              <p>Logout</p>
            </a>
          </li>
        </ul>
      </nav>
    </div>
  </aside>