<?php $this->layout("layout", ["title" => "Wegdetails"]) ?>

<main class="container">
    <h1><?= $this->e($product->getName()) ?></h1>

    <p><strong>ID:</strong> <?= $product->getId() ?></p>
    <p><strong>Locatie:</strong> <?= $this->e($product->getLocation()) ?></p>
    <p><strong>Duur per beurt:</strong> <?= $product->getDurationMinutes() ?> minuten</p>

    <h2>Strooifrequentie per temperatuur</h2>
    <ul>
        <li>Lager dan -4: <?= $product->getFrequencyBelowMinus4() ?>x</li>
        <li>-4 t/m kleiner dan -1: <?= $product->getFrequencyMinus4ToMinus1() ?>x</li>
        <li>-1 t/m 1: <?= $product->getFrequencyMinus1To1() ?>x</li>
        <li>Boven 1: <?= $product->getFrequencyAbove1() ?>x</li>
    </ul>

    <form method="post" action="/product/<?= $product->getId() ?>/delete" onsubmit="return confirm('Weet je zeker dat je deze weg wilt verwijderen?');">
        <button type="submit">Verwijder deze weg</button>
    </form>

    <p><a href="/products">Terug naar overzicht</a></p>
</main>
