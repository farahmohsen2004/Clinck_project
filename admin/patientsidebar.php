
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="/clink/admin/pages/patientpages/patientadminpanel.php">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-user-injured"></i>
        </div>
        <div class="sidebar-brand-text mx-3">Patient Panel</div>
    </a>


   
    <hr class="sidebar-divider my-0">

    <?php
    
    define("MAIN_URL", "/clink/admin/pages/patientpages/");
    ?>

   
    <li class="nav-item active">
        <a class="nav-link" href="<?php echo MAIN_URL; ?>patientadminpanel.php">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Pages
    </div>
    <li class="nav-item">
  <a class="nav-link" href="<?php echo MAIN_URL; ?>profile.php">
    <i class="fas fa-user"></i>
    <span>Profile</span>
  </a>
</li>

<li>

    <a href="/clink/admin/pages/patientpages/notifications.php">
        🔔 Notifications
    </a>
</li>



    <!-- Disease -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseDiseases"
           aria-expanded="true" aria-controls="collapseDiseases">
            <i class="fas fa-fw fa-notes-medical"></i>
            <span>Disease</span>
        </a>
        <div id="collapseDiseases" class="collapse" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Disease:</h6>
                <a class="collapse-item" href="<?php echo MAIN_URL; ?>diseases/diseases.php">View Diseases</a>
            </div>
        </div>
    </li>
    <li class="nav-item">
  <a class="nav-link" href="/clink/admin/pages/patientpages/services/services.php">
    <i class="fas fa-stethoscope"></i>
    <span>Services</span>
  </a>
</li>


   
  

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Appointments (Available) -->
    <li class="nav-item">
        <a class="nav-link" href="<?php echo MAIN_URL; ?>appointments/appointments.php">
            <i class="fas fa-calendar-check"></i>
            <span>Appointments</span>
        </a>
    </li>

    <!-- My Bookings -->
    <li class="nav-item">
        <a class="nav-link" href="<?php echo MAIN_URL; ?>appointments/mybookings.php">
            <i class="fas fa-book-medical"></i>
            <span>My Bookings</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
