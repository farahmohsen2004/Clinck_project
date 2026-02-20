<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="/clink/admin/doctoradminpanel.php">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-laugh-wink"></i>
        </div>
        <div class="sidebar-brand-text mx-3">SB Admin <sup>2</sup></div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Dashboard -->
    <li class="nav-item active">
        <a class="nav-link" href="/clink/admin/doctoradminpanel.php">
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

    <?php define("MAIN_URL", '/clink/admin/pages/doctorpages/'); ?>
    <li class="nav-item">
  <a class="nav-link" href="/clink/admin/pages/doctorpages/profile/profile.php">
    <i class="fas fa-user"></i>
    <span>Profile</span>
  </a>
</li>


    <!-- Diseases -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseDiseases"
            aria-expanded="true" aria-controls="collapseDiseases">
            <i class="fas fa-fw fa-cog"></i>
            <span>Diseases</span>
        </a>
        <div id="collapseDiseases" class="collapse" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Diseases:</h6>
              <a class="collapse-item" href="<?php echo MAIN_URL; ?>diseases/diseases.php">Diseases</a>


            </div>
        </div>
    </li>
    <!-- Services -->
<li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseServices"
        aria-expanded="true" aria-controls="collapseServices">
        <i class="fas fa-fw fa-stethoscope"></i>
        <span>Services</span>
    </a>

    <div id="collapseServices" class="collapse" data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Services:</h6>
            <a class="collapse-item" href="<?php echo MAIN_URL; ?>services/services.php">
                View Services
            </a>
        </div>
    </div>
</li>


   <!-- Patients -->
<li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePatients"
        aria-expanded="true" aria-controls="collapsePatients">
        <i class="fas fa-fw fa-user-injured"></i>
        <span>Patients</span>
        
    </a>

    <div id="collapsePatients" class="collapse" data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Patients:</h6>
            <a class="collapse-item" href="<?php echo MAIN_URL ?>patients/patients.php">Patients</a>
        </div>
    </div>
</li>

   
    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Appointments -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseAppointments"
            aria-expanded="true" aria-controls="collapseAppointments">
            <i class="fas fa-fw fa-calendar"></i>
            <span>Appointments</span>
        </a>
        <div id="collapseAppointments" class="collapse" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Appointments:</h6>

                <!-- عرض المواعيد -->
                <a class="collapse-item" href="<?php echo MAIN_URL ?>appointments/appointments.php">View Appointments</a>

                <!-- إضافة موعد -->
                <a class="collapse-item" href="<?php echo MAIN_URL ?>appointments/add.php">Add Appointment Slot</a>

            </div>
        </div>
    </li>
    <li class="nav-item">
  <a class="nav-link" href="/clink/admin/pages/doctorpages/sessions/sessions.php">
    <i class="fas fa-notes-medical"></i>
    <span>My Sessions</span>
  </a>
</li>



    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

</ul>