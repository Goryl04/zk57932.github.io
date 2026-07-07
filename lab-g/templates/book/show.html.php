<?php
/** @var \App\Model\Book $book */
/** @var \App\Service\Router $router */

$title = "Book: {$book->getTitle()}";
$bodyClass = 'show';

ob_start(); ?>
    <h1><?= $book->getTitle() ?></h1>
    <article>
        <p><strong>Author:</strong> <?= $book->getAuthor() ?></p>
        <p><strong>Year Published:</strong> <?= $book->getYearPublished() ?></p>
    </article>

    <a href="<?= $router->generatePath('book-edit', ['id' => $book->getId()]) ?>">Edit</a>
    <form action="<?= $router->generatePath('book-delete') ?>" method="post" style="display:inline;">
        <input type="hidden" name="action" value="book-delete">
        <input type="hidden" name="id" value="<?= $book->getId() ?>">
        <button type="submit" onclick="return confirm('Are you sure?')">Delete</button>
    </form>
    <br><br>
    <a href="<?= $router->generatePath('book-index') ?>">Back to list</a>
<?php $main = ob_get_clean();

include __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'base.html.php';
