<!DOCTYPE html>
<html>
<head>
    <title>Student Registration Form</title>
</head>
<body>
    <h2>Student Registration Form</h2>

    <?php if(session('success')): ?>
        <p style="color: green;"><?php echo e(session('success')); ?></p>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div style="color: red;">
            <ul>
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('students.store')); ?>" method="POST">
        <?php echo csrf_field(); ?>

        <label>Name:</label><br>
        <input type="text" name="name" value="<?php echo e(old('name')); ?>"><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" value="<?php echo e(old('email')); ?>"><br><br>

        <label>Department:</label><br>
        <input type="text" name="department" value="<?php echo e(old('department')); ?>"><br><br>

        <button type="submit">Save Student</button>
    </form>
</body>
</html><?php /**PATH D:\laravel-project\mvc\resources\views/students/create.blade.php ENDPATH**/ ?>