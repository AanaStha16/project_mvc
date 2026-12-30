<?php $__env->startSection('title', 'All Students'); ?>
<?php $__env->startSection('breadcrumb', 'All Students'); ?>

<?php $__env->startSection('content'); ?>
    <section class="page-heading">
        <div><p class="eyebrow">STUDENT MANAGEMENT</p><h1>Students overview</h1><p class="page-description">A simple place to manage your student directory.</p></div>
        <a class="button button-primary" href="<?php echo e(route('students.create')); ?>"><span class="button-symbol">＋</span> Add Student</a>
    </section>

    <div class="stats-grid">
        <div class="stat-card"><div class="stat-top"><span>Total Students</span><span class="stat-icon lavender">♙</span></div><div class="stat-value"><?php echo e($studentCount); ?></div><p>Records in your directory</p></div>
        <div class="stat-card"><div class="stat-top"><span>Departments</span><span class="stat-icon blue">▤</span></div><div class="stat-value"><?php echo e($departmentCount); ?></div><p>Unique departments</p></div>
        <div class="stat-card"><div class="stat-top"><span>Latest Addition</span><span class="stat-icon mint">↗</span></div><div class="stat-value latest-value"><?php echo e($latestStudent ? $latestStudent->name : 'None yet'); ?></div><p><?php echo e($latestStudent ? 'Most recently registered' : 'Add your first student'); ?></p></div>
    </div>

    <section class="panel table-panel" aria-labelledby="directory-title">
        <div class="panel-header">
            <div><h2 id="directory-title">Student directory <span class="count-pill"><?php echo e($students->total()); ?></span></h2><p>View and manage all your student records.</p></div>
            <form method="GET" action="<?php echo e(route('students.index')); ?>" class="search-form" role="search">
                <span class="search-symbol">⌕</span>
                <input type="search" name="search" placeholder="Search name, email, department..." aria-label="Search students" value="<?php echo e($search); ?>">
                <button type="submit">Search</button>
            </form>
        </div>
        <?php if($students->count()): ?>
        <div class="table-scroll">
            <table class="students-table">
                <thead><tr><th>STUDENT</th><th>EMAIL ADDRESS</th><th>DEPARTMENT</th><th>DATE ADDED</th><th class="actions-th">ACTIONS</th></tr></thead>
                <tbody>
                    <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><div class="student-cell"><span class="initials"><?php echo e(strtoupper(substr($student->name, 0, 1))); ?></span><div><a class="student-name" href="<?php echo e(route('students.show', $student)); ?>"><?php echo e($student->name); ?></a><span class="student-id">ID #<?php echo e(str_pad($student->id, 4, '0', STR_PAD_LEFT)); ?></span></div></div></td>
                        <td class="cell-email"><?php echo e($student->email); ?></td>
                        <td><span class="dept-tag"><?php echo e($student->department); ?></span></td>
                        <td class="muted-cell"><?php echo e($student->created_at->format('M d, Y')); ?></td>
                        <td><div class="table-actions">
                            <a class="action-link view-link" href="<?php echo e(route('students.show', $student)); ?>">View</a>
                            <a class="action-link edit-link" href="<?php echo e(route('students.edit', $student)); ?>">Edit</a>
                            <form method="POST" action="<?php echo e(route('students.destroy', $student)); ?>" class="delete-form" data-student-name="<?php echo e($student->name); ?>">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button class="action-link delete-link" type="submit">Delete</button>
                            </form>
                        </div></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <div class="table-footer"><span>Showing <?php echo e($students->firstItem()); ?>–<?php echo e($students->lastItem()); ?> of <?php echo e($students->total()); ?> student(s)</span><div class="pagination-links"><?php echo e($students->links('students.pagination')); ?></div></div>
        <?php else: ?>
        <div class="empty-state"><div class="empty-symbol">⌕</div><h3><?php echo e($search !== '' ? 'No matching students' : 'No students added yet'); ?></h3><p><?php echo e($search !== '' ? 'Try a different search term.' : 'Create your first student record to get started.'); ?></p><a href="<?php echo e($search !== '' ? route('students.index') : route('students.create')); ?>" class="button button-secondary"><?php echo e($search !== '' ? 'Clear Search' : 'Add a Student'); ?></a></div>
        <?php endif; ?>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/anandalakshmishrestha/Downloads/mvc/resources/views/students/index.blade.php ENDPATH**/ ?>