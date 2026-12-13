<?php if ($pager->getPageCount() > 1): ?>
<nav class="flex justify-center mt-4">
    <ul class="inline-flex items-center space-x-1 text-sm">

        <!-- Previous -->
        <?php if ($pager->hasPreviousPage()): ?>
            <li>
                <a href="<?= $pager->getPreviousPage() ?>"
                   class="px-3 py-2 bg-gray-200 hover:bg-gray-300 rounded">
                    &laquo;
                </a>
            </li>
        <?php endif ?>

        <!-- Page Numbers -->
        <?php foreach ($pager->links() as $link): ?>
            <li>
                <a href="<?= $link['uri'] ?>"
                   class="px-3 py-2 rounded
                   <?= $link['active']
                       ? 'bg-purple-600 text-white'
                       : 'bg-gray-200 hover:bg-gray-300' ?>">
                    <?= $link['title'] ?>
                </a>
            </li>
        <?php endforeach ?>

        <!-- Next -->
        <?php if ($pager->hasNextPage()): ?>
            <li>
                <a href="<?= $pager->getNextPage() ?>"
                   class="px-3 py-2 bg-gray-200 hover:bg-gray-300 rounded">
                    &raquo;
                </a>
            </li>
        <?php endif ?>

    </ul>
</nav>
<?php endif ?>
