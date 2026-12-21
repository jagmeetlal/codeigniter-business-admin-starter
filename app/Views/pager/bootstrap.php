<?php
/** @var \CodeIgniter\Pager\PagerRenderer $pager */
$pager->setSurroundCount(2);
?>
<?php if ($pager->hasPreviousPage() || $pager->hasNextPage()) : ?>
    <nav aria-label="Leads pages">
        <ul class="pagination mb-0">
            <?php if ($pager->hasPreviousPage()) : ?>
                <li class="page-item">
                    <a class="page-link" href="<?= esc($pager->getPreviousPage(), 'attr') ?>" aria-label="Previous">&laquo;</a>
                </li>
            <?php else : ?>
                <li class="page-item disabled"><span class="page-link">&laquo;</span></li>
            <?php endif; ?>

            <?php foreach ($pager->links() as $link) : ?>
                <li class="page-item <?= $link['active'] ? 'active' : '' ?>">
                    <a class="page-link" href="<?= esc($link['uri'], 'attr') ?>"><?= esc((string) $link['title']) ?></a>
                </li>
            <?php endforeach; ?>

            <?php if ($pager->hasNextPage()) : ?>
                <li class="page-item">
                    <a class="page-link" href="<?= esc($pager->getNextPage(), 'attr') ?>" aria-label="Next">&raquo;</a>
                </li>
            <?php else : ?>
                <li class="page-item disabled"><span class="page-link">&raquo;</span></li>
            <?php endif; ?>
        </ul>
    </nav>
<?php endif; ?>
