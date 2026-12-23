<?php
$PageTitle = 'Website Settings';
include 'includes/header.php';
include 'dashboard_dtl.php';
$result = mysqli_query($conn, "SELECT * FROM website_info ORDER BY id DESC LIMIT 1");
$website = mysqli_fetch_assoc($result);
$pofileresult = mysqli_query($conn, "SELECT * FROM profile_info ORDER BY id DESC LIMIT 1");
$profile = mysqli_fetch_assoc($pofileresult);

?>
<div class="container-fluid flex-grow-1 p-4">
    <div class="card custom-card">
        <div class="card-body">
            <?= alertmessage(); ?>

            <ul class="nav nav-tabs custom-tabs mb-4">
                <li class="nav-item">
                    <button class="btn btn-outline-primary active" data-bs-toggle="tab" data-bs-target="#general">
                        <i class="fas fa-globe me-2"></i> Website
                    </button>
                </li>
                <li class="nav-item">
                    <button class="btn btn-outline-primary ms-2" data-bs-toggle="tab" data-bs-target="#personal">
                        <i class="fas fa-user-circle me-2"></i> Personal
                    </button>
                </li>
                <li class="nav-item">
                    <button class="btn btn-outline-primary ms-2" data-bs-toggle="tab" data-bs-target="#security">
                        <i class="fas fa-lock me-2"></i> Security
                    </button>
                </li>
            </ul>

            <div class="tab-content">
                <div class="tab-pane fade show active" id="general">
                    <h5 class="text-primary mb-3">General Website Information</h5>
                    <label class="form-label text-cyan">Update at: <?= htmlspecialchars($website['updated_at']); ?></label>
                    <form method="POST" enctype="multipart/form-data" action="code.php">
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <label class="form-label text-cyan">Logo</label><br>
                                <?php if (!empty($website['logo'])): ?>
                                    <img src="assets/images/users/<?php echo $website['logo']; ?>" alt="Logo" style="height:60px; margin-bottom:5px;">
                                <?php endif; ?>
                                <input type="file" class="form-control" name="logo">
                            </div>

                            <div class="col-md-6 mb-2">
                                <label class="form-label text-cyan">Fav Icon</label><br>
                                <?php if (!empty($website['fav_icon'])): ?>
                                    <img src="assets/images/users/<?php echo $website['fav_icon']; ?>" alt="Fav Icon" style="height:40px; margin-bottom:5px;">
                                <?php endif; ?>
                                <input type="file" class="form-control" name="fav_icon">
                            </div>

                            <div class="col-md-6 mb-2">
                                <label class="form-label text-cyan">Address</label>
                                <input type="text" class="form-control" name="address" value="<?php echo htmlspecialchars($website['address']); ?>">
                            </div>

                            <div class="col-md-6 mb-2">
                                <label class="form-label text-cyan">Email</label>
                                <input type="text" class="form-control" name="email" value="<?php echo htmlspecialchars($website['email']); ?>">
                            </div>

                            <div class="col-12">
                                <button type="submit" class="btn btn-primary mt-3" name="add_web_info">
                                    <i class="fas fa-save me-2"></i> Save General Settings
                                </button>
                            </div>
                        </div>
                    </form>



                </div>


                <div class="tab-pane fade" id="personal">
                    <h5 class="text-primary mb-3">Your Profile Details</h5>
                    <label class="form-label text-cyan">Update at: <?= htmlspecialchars($profile['updated_at']); ?></label>
                    <form method="POST" action="code.php">
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <label class="form-label text-cyan">Contact Number</label>
                                <input type="text" class="form-control" name="contact_number" value="<?php echo htmlspecialchars($profile['contact_number'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6 mb-2">
                                <label class="form-label text-cyan">Contact Number 2</label>
                                <input type="text" class="form-control" name="contact_number_more" value="<?php echo htmlspecialchars($profile['contact_number_more'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6 mb-2">
                                <label class="form-label text-cyan">Microsoft Teams</label>
                                <input type="text" class="form-control" name="ms_team" value="<?php echo htmlspecialchars($profile['ms_team'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6 mb-2">
                                <label class="form-label text-cyan">Discord</label>
                                <input type="text" class="form-control" name="discord" value="<?php echo htmlspecialchars($profile['discord'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6 mb-2">
                                <label class="form-label text-cyan">LinkedIn</label>
                                <input type="text" class="form-control" name="linkedIn" value="<?php echo htmlspecialchars($profile['linkedIn'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6 mb-2">
                                <label class="form-label text-cyan">Instagram</label>
                                <input type="text" class="form-control" name="instagram" value="<?php echo htmlspecialchars($profile['instagram'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6 mb-2">
                                <label class="form-label text-cyan">Facebook</label>
                                <input type="text" class="form-control" name="facebook" value="<?php echo htmlspecialchars($profile['facebook'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6 mb-2">
                                <label class="form-label text-cyan">GitHub</label>
                                <input type="text" class="form-control" name="gitHub" value="<?php echo htmlspecialchars($profile['gitHub'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6 mb-2">
                                <label class="form-label text-cyan">Twitter</label>
                                <input type="text" class="form-control" name="twitter" value="<?php echo htmlspecialchars($profile['twitter'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6 mb-2">
                                <label class="form-label text-cyan">Zoom</label>
                                <input type="text" class="form-control" name="zoom" value="<?php echo htmlspecialchars($profile['zoom'] ?? ''); ?>">
                            </div>
                        </div>

                        <button type="submit" name="update_profile_info" class="btn btn-primary mt-3">
                            <i class="fas fa-save me-2"></i> Update Personal Info
                        </button>
                    </form>
                </div>

                <div class="tab-pane fade" id="security">
                    <h5 class="text-primary mb-3">Login & Security</h5>

                    <form>
                        <div class="mb-3">
                            <label class="form-label text-cyan">Current Password</label>
                            <input type="password" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-cyan">New Password</label>
                            <input type="password" class="form-control">
                        </div>

                        <button class="btn btn-danger">
                            <i class="fas fa-lock me-2"></i> Update Security
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>



<!-- <button class="btn btn-outline-info mt-3" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
    Add Field
</button>
<div class="modal fade" id="staticBackdrop" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content custom-modal-content">

            <div class="modal-header custom-modal-header">
                <h5 class="modal-title">Create Website Field</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form method="POST">
                <div class="modal-body">

                    <div class="mb-2">
                        <label class="form-label text-cyan">Field Name</label>
                        <input type="text" name="field_name" class="form-control" required>
                    </div>

                    <div class="mb-2">
                        <label class="form-label text-cyan">Field Value</label>
                        <input type="text" name="field_value" class="form-control" required>
                    </div>

                    <div class="mb-2">
                        <label class="form-label text-cyan">Field Type</label>
                        <select name="field_type" class="form-select" required>
                            <option value="INT">INTEGER</option>
                            <option value="VARCHAR">VARCHAR</option>
                            <option value="TEXT">TEXT</option>
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Field</button>
                </div>
            </form>

        </div>
    </div>
</div> -->

<?php include 'includes/footer.php'; ?>