<?php
$PageTitle = 'Dashboard';
include 'includes/header.php';
include 'dashboard_dtl.php';


?>









</h1>Welcome to the Admin Dashboard</h1>

<h1 class="mb-4"><i class="fas fa-tachometer-alt  text-cyan me-2"></i> Dashboard Overview</h1>

<div class="row">
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="card custom-card">
            <div class="card-header custom-card-header">Total Projects</div>
            <div class="card-body">
                <h2 class="text-white">28</h2>
                <p class="card-text text-cyan">Projects currently live and published.</p>
            </div>
        </div>
    </div>
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="card custom-card">
            <div class="card-header custom-card-header">Unread Messages</div>
            <div class="card-body">
                <h2 class="text-warning">3</h2>
                <p class="card-text text-cyan">New contacts or inquiries.</p>
            </div>
        </div>
    </div>
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="card custom-card">
            <div class="card-header custom-card-header">PHP Skill Progress</div>
            <div class="card-body">
                <div style="height: 10px; background: rgba(0, 0, 0, 0.2); border-radius: 10px;"
                    class="mb-2">
                    <div class="skill-progress-bar" style="width: 85%;"></div>
                </div>
                <small class=" d-block text-cyan">85% Proficiency</small>
            </div>
        </div>
    </div>
</div>
<textarea id="summernote" name="content" class="editor"></textarea>

<button class="btn btn-cyan mt-3"
    onclick="showCustomAlert('System Status', 'All portfolio services are running normally.')">
    <i class="fas fa-bell me-2"></i> Show Custom Alert
</button>

<?php  include 'includes/footer.php'; ?>


