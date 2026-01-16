

<?php $__env->startSection('content'); ?>
    <a href="?page=create" class="btn btn-primary mb-3">Add New Student</a>

    <?php if(!empty($students)): ?>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($student['id']); ?></td>
                    <td><?php echo e($student['name']); ?></td>
                    <td>
                        <a href="?page=edit&id=<?php echo e($student['id']); ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="?page=delete&id=<?php echo e($student['id']); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No students found.</p>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Workshop8\app\views/students/index.blade.php ENDPATH**/ ?>