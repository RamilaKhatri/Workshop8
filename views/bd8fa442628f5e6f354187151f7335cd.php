

<?php $__env->startSection('content'); ?>
    <h2>Add New Student</h2>
    <form action="?page=store" method="POST">
        <div class="mb-3">
            <label for="name" class="form-label">Student Name:</label>
            <input type="text" name="name" id="name" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Save</button>
        <a href="?page=" class="btn btn-secondary">Back</a>
    </form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Workshop8\app\views/students/create.blade.php ENDPATH**/ ?>