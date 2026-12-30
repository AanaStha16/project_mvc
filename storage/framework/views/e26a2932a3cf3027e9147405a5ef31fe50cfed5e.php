
<?php $__env->startSection('title', 'Add Student'); ?>
<?php $__env->startSection('breadcrumb', 'Add Student'); ?>
<?php $__env->startSection('content'); ?>
    <a href="<?php echo e(route('students.index')); ?>" class="back-link">← &nbsp; Back to students</a>
    <section class="page-heading form-page-heading"><div><p class="eyebrow">STUDENT MANAGEMENT</p><h1>Add a new student</h1><p class="page-description">Fill out the form below to create a student record.</p></div></section>
    <div class="form-layout"><form method="POST" action="<?php echo e(route('students.store')); ?>"><?php echo csrf_field(); ?> <?php echo $__env->make('students._form', ['buttonText' => '＋ Create Student'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?></form><aside class="tip-panel"><div class="tip-circle">✦</div><h3>Before you begin</h3><p>Keep student information accurate and up to date. You can always edit or remove an entry later.</p><div class="tip-divider"></div><p class="tip-small">Records are saved securely through the Laravel controller and database model.</p></aside></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/anandalakshmishrestha/Downloads/mvc/resources/views/students/create.blade.php ENDPATH**/ ?>