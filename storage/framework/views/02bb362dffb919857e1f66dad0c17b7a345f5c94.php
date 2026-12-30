<?php if($paginator->hasPages()): ?>
    <nav aria-label="Pagination navigation" class="pagination">
        <?php if($paginator->onFirstPage()): ?><span class="page-link disabled">‹ Prev</span><?php else: ?><a class="page-link" href="<?php echo e($paginator->previousPageUrl()); ?>" rel="prev">‹ Prev</a><?php endif; ?>
        <span class="current-page">Page <?php echo e($paginator->currentPage()); ?> of <?php echo e($paginator->lastPage()); ?></span>
        <?php if($paginator->hasMorePages()): ?><a class="page-link" href="<?php echo e($paginator->nextPageUrl()); ?>" rel="next">Next ›</a><?php else: ?><span class="page-link disabled">Next ›</span><?php endif; ?>
    </nav>
<?php endif; ?>
<?php /**PATH /Users/anandalakshmishrestha/Downloads/mvc/resources/views/students/pagination.blade.php ENDPATH**/ ?>