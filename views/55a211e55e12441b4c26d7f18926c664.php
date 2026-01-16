

<?php $__env->startSection('content'); ?>
    <h2>Edit Student</h2>
    <form action="?page=update&id=<?php echo e($student['id']); ?>" method="POST">
        <div class="mb-3">
            <label for="name" class="form-label">Student Name:</label>
            <input type="text" name="name" id="name" class="form-control" value="<?php echo e($student['name']); ?>" required>
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="?page=" class="btn btn-secondary">Back</a>
    </form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Workshop8\app\views/students/edit.blade.php ENDPATH**/ ?>