

<?php $__env->startSection('content'); ?>
<div class="container">

<h2 class="mb-4">Upload My Documents</h2>

<?php if(session('success')): ?>
<div class="alert alert-success">
    <?php echo e(session('success')); ?>

</div>
<?php endif; ?>



<form method="POST"
      action="<?php echo e(route('certificates.store')); ?>"
      enctype="multipart/form-data">
<?php echo csrf_field(); ?>

<div class="row">

<div class="col-md-6 mb-3">
<label>Document Name</label>
<input type="text"
       name="doc_label"
       class="form-control"
       placeholder="Ex: Marksheet / Experience Letter"
       required>
</div>

<div class="col-md-6 mb-3">
<label>Upload Document</label>
<input type="file"
       name="doc_file"
       class="form-control"
       required>
</div>

</div>

<button class="btn btn-primary">
Upload Document
</button>

</form>

<hr class="my-5">



<h4>My Uploaded Documents</h4>

<table class="table table-bordered">
<thead>
<tr>
<th>ID</th>
<th>Document Name</th>
<th>File</th>
<th>Date</th>
</tr>
</thead>

<tbody>

<?php $__currentLoopData = $certificates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cert): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

<tr>
<td><?php echo e($cert->id); ?></td>
<td><?php echo e($cert->doc_label); ?></td>

<td>
<a href="<?php echo e(asset('storage/'.$cert->file_path)); ?>"
   target="_blank"
   class="btn btn-sm btn-success">
   View
</a>
</td>

<td><?php echo e($cert->created_at->format('d M Y')); ?></td>
</tr>

<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

</tbody>
</table>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/emptpipaygroup/hrsoft/resources/views/certificates/index.blade.php ENDPATH**/ ?>