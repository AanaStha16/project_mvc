<div class="form-panel">
    <div class="form-panel-heading"><span class="form-step">01</span><div><h2>Student information</h2><p>Fields marked with * are required.</p></div></div>
    <div class="form-fields">
        <div class="form-field"><label for="name">Full Name <span>*</span></label><input id="name" name="name" type="text" maxlength="100" placeholder="e.g. Jamie Torres" value="<?php echo e(old('name', isset($student) ? $student->name : '')); ?>" required autocomplete="name" class="<?php echo e($errors->has('name') ? 'invalid' : ''); ?>"><small>Enter the student's first and last name.</small><?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="field-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
        <div class="form-field"><label for="email">Email Address <span>*</span></label><input id="email" name="email" type="email" maxlength="255" placeholder="e.g. jamie@example.test" value="<?php echo e(old('email', isset($student) ? $student->email : '')); ?>" required autocomplete="email" class="<?php echo e($errors->has('email') ? 'invalid' : ''); ?>"><small>Each student must have a unique email address.</small><?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="field-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
        <div class="form-field"><label for="department">Department <span>*</span></label><input id="department" name="department" type="text" maxlength="100" list="departments" placeholder="e.g. Computer Science" value="<?php echo e(old('department', isset($student) ? $student->department : '')); ?>" required class="<?php echo e($errors->has('department') ? 'invalid' : ''); ?>"><datalist id="departments"><option value="Computer Science"><option value="Physics"><option value="Mathematics"><option value="Engineering"><option value="Biology"><option value="Business"></datalist><small>You can select a suggestion or type another department.</small><?php $__errorArgs = ['department'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="field-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
    </div>
    <div class="form-actions"><a href="<?php echo e(route('students.index')); ?>" class="button button-secondary">Cancel</a><button type="submit" class="button button-primary"><?php echo e($buttonText); ?></button></div>
</div>
<?php /**PATH /Users/anandalakshmishrestha/Downloads/mvc/resources/views/students/_form.blade.php ENDPATH**/ ?>