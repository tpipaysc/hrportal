

<?php $__env->startSection('content'); ?>
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>📄 Upload Letter Documents</h2>
        <a href="<?php echo e(route('hr.dashboard')); ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-upload me-2"></i>
                        Upload PDF Letter
                    </h5>
                </div>
                <div class="card-body">
                    <form id="uploadLetterForm" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="letter_type" class="form-label">Letter Type <span class="text-danger">*</span></label>
                                    <select class="form-select" id="letter_type" name="letter_type" required>
                                        <option value="">Select Letter Type</option>
                                        <option value="offer">Offer Letter</option>
                                        <option value="joining">Joining Letter</option>
                                        <option value="appointment">Appointment Letter</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="employee_name" class="form-label">Employee Name <span class="text-danger">*</span></label>
                                   <select class="form-select" id="employee_id" name="employee_id" required>
    <option value="">Select Employee</option>
    <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $emp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <option value="<?php echo e($emp->id); ?>"><?php echo e($emp->name); ?></option>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</select>

                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="title" name="title" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="pdf_file" class="form-label">PDF File <span class="text-danger">*</span></label>
                                    <input type="file" class="form-control" id="pdf_file" name="pdf_file" accept=".pdf" required>
                                    <div class="form-text">Max file size: 10MB</div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3" 
                                      placeholder="Optional description for this letter"></textarea>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-upload"></i> Upload Letter
                            </button>
                            <button type="reset" class="btn btn-secondary">
                                <i class="bi bi-arrow-clockwise"></i> Reset
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-info-circle me-2"></i>
                        Instructions
                    </h5>
                </div>
                <div class="card-body">
                    <h6>How to Upload:</h6>
                    <ol class="small">
                        <li>Select the letter type (Offer, Joining, or Appointment)</li>
                        <li>Choose the employee name from the dropdown</li>
                        <li>Provide a descriptive title</li>
                        <li>Choose the PDF file (max 10MB)</li>
                        <li>Click "Upload Letter"</li>
                    </ol>
                    
                    <div class="alert alert-info mt-3">
                        <strong>Note:</strong> Once uploaded, employees can immediately download their letters from their dashboard.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('uploadLetterForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    const formData = new FormData(this);

    try {
        const response = await fetch("<?php echo e(route('hr.letters.upload.store')); ?>", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
            body: formData
        });

        const data = await response.json();

        if (!response.ok) {
            console.log(data);
            alert(Object.values(data.errors ?? {}).flat().join("\n"));
            return;
        }

        alert(data.message);
        this.reset();

    } catch (err) {
        console.error(err);
        alert("Upload failed. Check console for details.");
    }
});
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\hrportal\resources\views/hr/letters/upload.blade.php ENDPATH**/ ?>