<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>HR Software</title>
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<!-- Vite CSS/JS -->
<?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

<style>
  body {
    background: linear-gradient(120deg, #f2f4f7 0%, #e0e7ff 100%);
    font-family: "Inter", sans-serif;
    transition: background 0.5s;
  }

  .wrapper {
    display: flex;
    min-height: 100vh;
    transition: all 0.3s;
  }

  /* TOP NAVBAR */
  .top-navbar {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    z-index: 1040;
    background: #ffffffcc;
    backdrop-filter: blur(8px);
    border-bottom: 1px solid #e5e5e5;
    padding: 10px 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    transition: background 0.3s, box-shadow 0.3s;
  }
  .top-navbar img { height: 38px; transition: transform 0.3s; }
  .top-navbar img:hover { transform: scale(1.05); }
  .top-navbar .welcome-text { font-weight: 600; color: #2c3e50; }

  /* SIDEBAR */
  .sidebar {
    position: fixed;
    top: 60px;
    left: 0;
    width: 250px;
    height: calc(100vh - 60px);
    background: #ffffff;
    border-right: 1px solid #e0e0e0;
    padding: 20px 18px 25px;
    transition: width 0.3s, box-shadow 0.3s, padding 0.3s;
    box-shadow: 2px 0 12px rgba(0,0,0,0.08);
    z-index: 1030;
    overflow-y: auto;
  }
  
  .sidebar.hidden { width: 70px; padding: 20px 8px 25px; }
  .sidebar a {
    display: flex;
    align-items: center;
    padding: 10px 14px;
    border-radius: 10px;
    color: #333;
    margin-bottom: 12px;
    font-weight: 500;
    transition: 0.3s;
    position: relative;
    overflow: hidden;
    text-decoration: none;
  }
  .sidebar a::before {
    content: "";
    position: absolute;
    left: 0;
    top: 0;
    width: 0%;
    height: 100%;
    background: #0d6efd33;
    transition: 0.3s;
    border-radius: 10px;
    z-index: 0;
  }
  .sidebar a:hover::before { width: 100%; }
  .sidebar a:hover { color: #0d6efd; }
  .sidebar i { font-size: 1.3rem; margin-right: 12px; z-index: 1; transition: transform 0.3s; }
  .sidebar a:hover i { transform: scale(1.2); }
  .sidebar.hidden .link-text { display: none; }

  /* SIDEBAR TOGGLE BUTTON */
  #toggleSidebar {
    position: absolute;
    top: 50%;
    right: -15px;
    transform: translateY(-50%);
    z-index: 1050;
    background: linear-gradient(180deg,#0d6efd,#5a8dee);
    border: none;
    color: white;
    width: 35px;
    height: 55px;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 0 10px 10px 0;
    cursor: pointer;
    font-size: 1.3rem;
    box-shadow: 0 2px 10px rgba(0,0,0,0.2);
    transition: transform 0.3s, background 0.3s;
  }
  #toggleSidebar:hover { transform: scale-scale(1.05); background: linear-gradient(180deg,#0056d2,#3a6edc); }

  /* MAIN CONTENT */
  .main-content {
    flex-grow: 1;
    margin-left: 250px;
    padding: 90px 25px 25px;
    transition: margin-left 0.3s, transform 0.3s;
  }
  .sidebar.hidden ~ .main-content { margin-left: 70px; }

  /* MOBILE */
  @media (max-width: 768px) {
    .sidebar {
      width: 70px;
      padding: 20px 8px 25px;
    }
    .sidebar a .link-text { display: none; }
    #toggleSidebar { display: block; }

    .sidebar.show {
      width: 250px;
      padding: 20px 18px 25px;
    }
    .sidebar.show a .link-text { display: inline; }

    .main-content { margin-left: 70px; padding: 90px 18px 18px; }
  }

  /* Modern hover icons animation */
  .sidebar a span { transition: transform 0.3s; }
  .sidebar a:hover span { transform: translateX(5px); }
</style>
</head>
<body>

<!-- TOP NAVBAR -->
<div class="top-navbar">
  <a href="<?php echo e(route('dashboard')); ?>">
    <img src="/images/image.png" alt="Logo" style="cursor:pointer;">
  </a>
  <div class="d-flex align-items-center gap-3">
    <?php if(auth()->guard()->check()): ?>
      <span class="welcome-text"><?php echo e(auth()->user()->name); ?></span>
      <div class="dropdown">
        <button class="btn btn-outline-primary btn-sm dropdown-toggle" data-bs-toggle="dropdown">
          <i class="bi bi-person-circle"></i>
        </button>
        <ul class="dropdown-menu dropdown-menu-end shadow">
          <li><a class="dropdown-item" href="<?php echo e(route('profile.edit')); ?>">
            <i class="bi bi-pencil-square me-2"></i>Edit Profile</a></li>
          <li>
            <form method="POST" action="<?php echo e(route('logout')); ?>" class="d-inline">
              <?php echo csrf_field(); ?>
              <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
            </form>
          </li>
        </ul>
      </div>
    <?php else: ?>
      <a href="<?php echo e(route('login')); ?>" class="btn btn-sm btn-outline-dark">Login</a>
    <?php endif; ?>
  </div>
</div>

<div class="wrapper">
  <!-- SIDEBAR -->
  <div class="sidebar" id="sidebar">
    <button id="toggleSidebar" type="button"><</button>
    <a href="<?php echo e(route('dashboard')); ?>"><i class="bi bi-speedometer2"></i><span class="link-text">Dashboard</span></a>
    
    <?php if(auth()->guard()->check()): ?>
      <!-- Permission-Based Menu Items - Works for All Users -->
      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view branches')): ?>
        <a href="<?php echo e(route('branches.index')); ?>"><i class="bi bi-building"></i><span class="link-text">Branches</span></a>
      <?php endif; ?>
      
      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view roles')): ?>
        <a href="<?php echo e(route('roles.index')); ?>"><i class="bi bi-shield-check"></i><span class="link-text">Roles</span></a>
      <?php endif; ?>
      
      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('edit roles')): ?>
        <a href="<?php echo e(route('permissions.index')); ?>"><i class="bi bi-key"></i><span class="link-text">Permissions</span></a>
      <?php endif; ?>
      
      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view employees')): ?>
        <a href="<?php echo e(route('employee.index')); ?>"><i class="bi bi-people-fill"></i><span class="link-text">Employees</span></a>
      <?php endif; ?>
      
      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create employees')): ?>
        <a href="<?php echo e(route('employee.create')); ?>"><i class="bi bi-person-plus"></i><span class="link-text">Add Employee</span></a>
      <?php endif; ?>
      
      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view attendance')): ?>
        <a href="<?php echo e(route('attendance.index')); ?>"><i class="bi bi-calendar-check"></i><span class="link-text">Attendance Calendar</span></a>
        <a href="<?php echo e(route('attendance.list')); ?>"><i class="bi bi-list-check"></i><span class="link-text">Staff Attendance</span></a>
      <?php endif; ?>

      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view checkin checkout')): ?>
        <a href="<?php echo e(route('checkin-checkout.index')); ?>"><i class="bi bi-clock-history"></i><span class="link-text">Check-in/Check-out</span></a>
        <a href="<?php echo e(route('checkin-checkout.today')); ?>"><i class="bi bi-hourglass-split"></i><span class="link-text">Today's Summary</span></a>
      <?php endif; ?>
      
      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view payroll')): ?>
        <a href="<?php echo e(route('payroll.index')); ?>"><i class="bi bi-cash-stack"></i><span class="link-text">Payroll</span></a>
      <?php endif; ?>
      
      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view certificates')): ?>
        <a href="<?php echo e(route('certificates.index')); ?>"><i class="bi bi-file-earmark-text"></i><span class="link-text">Certificates</span></a>
      <?php endif; ?>
      
      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view leave requests')): ?>
        <a href="<?php echo e(route('hr.requests')); ?>"><i class="bi bi-envelope-open"></i><span class="link-text">Leave / Resignation</span></a>
      <?php endif; ?>
      
      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view assigned work')): ?>
        <a href="<?php echo e(route('assignwork.index')); ?>"><i class="bi bi-list-task"></i><span class="link-text">Assigned Work</span></a>
      <?php endif; ?>
      
      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view work reports')): ?>
        <a href="<?php echo e(route('workreport.index')); ?>"><i class="bi bi-journal-text"></i><span class="link-text">Work Reports</span></a>
      <?php endif; ?>
      
      <!-- Holiday Management - Check for relevant permissions -->
      <?php if(auth()->user()->can('view branches') || auth()->user()->can('view employees')): ?>
        <a href="<?php echo e(route('hr.holidays.index')); ?>"><i class="bi bi-calendar3"></i><span class="link-text">Holiday Management</span></a>
      <?php endif; ?>
      
      <!-- Document Management Section -->
      <?php if(auth()->user()->can('view branches') || auth()->user()->role === 'hr'): ?>
        <hr class="my-2">
        <small class="text-muted px-2">Document Management</small>
        <a href="<?php echo e(route('hr.letters.upload')); ?>"><i class="bi bi-upload"></i><span class="link-text">Upload Letter PDFs</span></a>
        <a href="<?php echo e(route('hr.policies.index')); ?>"><i class="bi bi-file-earmark-check"></i><span class="link-text">HR Policies</span></a>
      <?php endif; ?>
      
      <!-- HR Specific Menu -->
      <?php if(auth()->user()->role === 'hr'): ?>
        <a href="<?php echo e(route('hr.employee.index')); ?>"><i class="bi bi-people-fill"></i><span class="link-text">Employees</span></a>
        <a href="<?php echo e(route('hr.employee.create')); ?>"><i class="bi bi-person-plus"></i><span class="link-text">Add Employee</span></a>
        <a href="<?php echo e(route('hr.attendance.index')); ?>"><i class="bi bi-calendar-check"></i><span class="link-text">Attendance Calendar</span></a>
        <a href="<?php echo e(route('hr.attendance.list')); ?>"><i class="bi bi-list-check"></i><span class="link-text">Staff Attendance</span></a>
        <a href="<?php echo e(route('hr.checkin-checkout.index')); ?>"><i class="bi bi-clock-history"></i><span class="link-text">Check-in/Check-out</span></a>
        <a href="<?php echo e(route('hr.checkin-checkout.today')); ?>"><i class="bi bi-hourglass-split"></i><span class="link-text">Today's Summary</span></a>
        <a href="<?php echo e(route('hr.payroll.index')); ?>"><i class="bi bi-cash-stack"></i><span class="link-text">Payroll</span></a>
        <a href="<?php echo e(route('hr.leave.requests')); ?>"><i class="bi bi-envelope-open"></i><span class="link-text">Leave / Resignation</span></a>
        <a href="<?php echo e(route('hr.holidays.index')); ?>"><i class="bi bi-calendar3"></i><span class="link-text">Holiday Management</span></a>
        <a href="<?php echo e(route('hr.leave.request.form')); ?>"><i class="bi bi-calendar-plus"></i><span class="link-text">Leave Request</span></a>
        
        <!-- Complete Policy Management Section -->
        <hr class="my-2">
        <small class="text-muted px-2">Policy Management</small>
        <a href="<?php echo e(route('hr.policies.upload')); ?>"><i class="bi bi-upload"></i><span class="link-text">Upload New Policy</span></a>
        <a href="<?php echo e(route('hr.policies.index')); ?>"><i class="bi bi-file-earmark-check"></i><span class="link-text">Manage Policies</span></a>
        
        <!-- Letter Management Section -->
        <hr class="my-2">
        <small class="text-muted px-2">Letter Management</small>
        <a href="<?php echo e(route('hr.letters.upload')); ?>"><i class="bi bi-upload"></i><span class="link-text">Upload Letter PDFs</span></a>
        
      <?php elseif(auth()->user()->role === 'branch_manager'): ?>
        <!-- Branch Manager - Branch-specific Menu -->
        <a href="<?php echo e(route('branch_manager.employee.index')); ?>"><i class="bi bi-people-fill"></i><span class="link-text">Branch Employees</span></a>
        <a href="<?php echo e(route('branch_manager.checkin-checkout.index')); ?>"><i class="bi bi-clock-history"></i><span class="link-text">Check-in/Check-out</span></a>
        <a href="<?php echo e(route('branch_manager.checkin-checkout.today')); ?>"><i class="bi bi-hourglass-split"></i><span class="link-text">Today's Summary</span></a>
        <a href="<?php echo e(route('branch_manager.requests')); ?>"><i class="bi bi-envelope-open"></i><span class="link-text">Requests</span></a>
        
      <?php elseif(auth()->user()->role === 'assistant_manager'): ?>
        <!-- Assistant Manager - Team Management Menu -->
        <a href="<?php echo e(route('assistant_manager.team_work')); ?>"><i class="bi bi-list-task"></i><span class="link-text">Team Work</span></a>
        
      <?php elseif(auth()->user()->role === 'staff'): ?>
        <!-- Staff - Personal Menu with Documents Access -->
        <a href="<?php echo e(route('staff.attendance')); ?>"><i class="bi bi-calendar-check"></i><span class="link-text">My Attendance</span></a>
        <a href="<?php echo e(route('staff.certificates')); ?>"><i class="bi bi-file-earmark-text"></i><span class="link-text">My Certificates</span></a>
        <a href="<?php echo e(route('staff.assigned.work')); ?>"><i class="bi bi-check2-square"></i><span class="link-text">Assigned Work</span></a>
        <a href="<?php echo e(route('workreport.my')); ?>"><i class="bi bi-journal-text"></i><span class="link-text">My Work Reports</span></a>
        <a href="<?php echo e(route('staff.leave.request')); ?>"><i class="bi bi-calendar-plus"></i><span class="link-text">Leave Request</span></a>
        
        <!-- Document Access Section for Staff -->
        <hr class="my-2">
        <small class="text-muted px-2">Documents & Policies</small>
        <a href="<?php echo e(route('staff.documents')); ?>"><i class="bi bi-file-earmark-check"></i><span class="link-text">My Documents</span></a>
        <a href="<?php echo e(route('staff.policies.index')); ?>"><i class="bi bi-book"></i><span class="link-text">Company Policies</span></a>
        <a href="<?php echo e(route('staff.holidays.index')); ?>"><i class="bi bi-calendar3"></i><span class="link-text">Holiday Calendar</span></a>
      <?php endif; ?>
    <?php endif; ?>
  </div>

  <!-- MAIN CONTENT -->
  <div class="main-content" id="mainContent">
      <?php echo $__env->yieldContent('content'); ?>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('sidebar');
    const toggleSidebar = document.getElementById('toggleSidebar');

    // Toggle sidebar for both desktop and mobile
    if (toggleSidebar) {
      toggleSidebar.addEventListener('click', function() {
        sidebar.classList.toggle('hidden');
        sidebar.classList.toggle('show'); // mobile expand
        toggleSidebar.innerHTML = sidebar.classList.contains('hidden') ? '>' : '<';
      });
    }

    // Close mobile sidebar if clicked outside
    document.addEventListener('click', function(e){
      if (window.innerWidth <= 768) {
        if (!e.target.closest('.sidebar') && !e.target.closest('#toggleSidebar')) {
          sidebar.classList.remove('show');
        }
      }
    });
  });
</script>

</body>
</html>
<?php /**PATH /home/emptpipaygroup/hrsoft/resources/views/layouts/app.blade.php ENDPATH**/ ?>