<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>teste</title>
    <link rel="stylesheet" href="style.css">

</head>
<body>

<?php 
    $books = [
        [
            'name' => 'Do Androids Dream of Electric Sheep',
            'author' => 'Philip K. Dick',
            'releaseYear' => '1968',
            'purchaseUrl' => 'http://example.com',
        ],

        [
            'name' => 'Project Hail Mary',
            'author' => 'Andy Weir',
            'releaseYear' => '2021',
            'purchaseUrl' => 'http://example.com',
        ],

        [
            'name' => 'The Martian',
            'author' => 'Andy Weir',
            'releaseYear' => '2011',
            'purchaseUrl' => 'http://example.com',
        ],

    ];


    $filteredBooks = array_filter($books, function ($book) {
        return $book['author'] === 'Andy Weir';
    });
?>

    <UL>
        <?php foreach ($filteredBooks as $book) : ?>
            <li>
                <a href="<?= $book['purchaseUrl'] ?>">
                    <?= $book['name']; ?> - <?= $book ['releaseYear'] ?> - by <?= $book ['author'] ?>
                </a>
            </li>
            <?php endforeach; ?>
    </UL>

</body>
</html>