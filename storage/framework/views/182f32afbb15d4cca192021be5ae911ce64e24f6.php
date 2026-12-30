<?php $__env->startSection('title', 'Edit Student'); ?>
<?php $__env->startSection('breadcrumb', 'Edit Student'); ?>
<?php $__env->startSection('content'); ?>
    <a href="<?php echo e(route('students.index')); ?>" class="back-link">← &nbsp; Back to students</a>
    <section class="page-heading form-page-heading"><div><p class="eyebrow">STUDENT MANAGEMENT</p><h1>Edit student</h1><p class="page-description">Update the information for <?php echo e($student->name); ?>.</p></div></section>
    <div class="form-layout"><form method="POST" action="<?php echo e(route('students.update', $student)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?> <?php echo $__env->make('students._form', ['buttonText' => '✓ Save Changes'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?></form><aside class="tip-panel"><div class="tip-circle">✎</div><h3>Editing a record</h3><p>Any changes you save will update the existing student rather than adding another record.</p><div class="tip-divider"></div><p class="tip-small">Student ID #<?php echo e(str_pad($student->id, 4, '0', STR_PAD_LEFT)); ?></p></aside></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/anandalakshmishrestha/Downloads/mvc/resources/views/students/edit.blade.php ENDPATH**/ ?>