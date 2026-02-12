<?php $this->layout("layout", ["title" => "Wegen en Dagplanning"]) ?>

<main class="container">
    <h1>Wegen en Dagplanning</h1>

    <p><a class="button-link" href="/product/new">Nieuwe weg toevoegen</a></p>

    <section class="card">
        <form method="get" action="/products" id="planning-form">
            <label for="planning_mode">Modus</label>
            <div class="row">
                <select id="planning_mode" name="planning_mode" onchange="document.getElementById('planning-form').submit();">
                    <option value="auto" <?= $planningMode === "auto" ? "selected" : "" ?>>Automatisch (Buienradar)</option>
                    <option value="manual" <?= $planningMode === "manual" ? "selected" : "" ?>>Handmatig</option>
                </select>
            </div>

            <?php if ($planningMode === "manual"): ?>
                <label for="temperature">Temperatuur in graden Celsius</label>
                <div class="row">
                    <input
                        type="number"
                        id="temperature"
                        name="temperature"
                        step="0.1"
                        value="<?= $manualTemperature !== null ? $this->e((string) $manualTemperature) : "" ?>"
                    >
                </div>
            <?php endif; ?>

            <label for="minutes_per_truck">Minuten per wagen per dag</label>
            <div class="row">
                <input
                    type="number"
                    id="minutes_per_truck"
                    name="minutes_per_truck"
                    min="1"
                    value="<?= $minutesPerTruck ?>"
                    required
                >
                <button type="submit">Bereken dagplanning</button>
            </div>
            <div class="row">
                <button type="submit" name="reset_auto" value="1">Reset naar automatisch</button>
            </div>
        </form>
        <?php if ($temperatureSource !== null): ?>
            <p><strong>Temperatuurbron:</strong> <?= $this->e($temperatureSource) ?></p>
        <?php endif; ?>
        <?php if ($temperatureError !== null): ?>
            <p><strong>Melding:</strong> <?= $this->e($temperatureError) ?></p>
        <?php endif; ?>
    </section>

    <h2>Ingevoerde wegen</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Naam</th>
                <th>Locatie</th>
                <th>Duur per beurt (min)</th>
                <th>Actie</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product): ?>
                <tr>
                    <td><?= $product->getId() ?></td>
                    <td>
                        <a href="/product/<?= $product->getId() ?>">
                            <?= $this->e($product->getName()) ?>
                        </a>
                    </td>
                    <td><?= $this->e($product->getLocation()) ?></td>
                    <td><?= $product->getDurationMinutes() ?></td>
                    <td>
                        <form method="post" action="/product/<?= $product->getId() ?>/delete" onsubmit="return confirm('Weet je zeker dat je deze weg wilt verwijderen?');">
                            <button type="submit">Verwijder</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <?php if ($temperature !== null): ?>
        <h2>Planning bij <?= $this->e((string) $temperature) ?> graden C</h2>
        <table>
            <thead>
                <tr>
                    <th>Weg</th>
                    <th>Frequentie</th>
                    <th>Totale minuten vandaag</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($planning as $item): ?>
                    <tr>
                        <td><?= $this->e($item["road"]->getName()) ?></td>
                        <td><?= $item["frequency"] ?>x</td>
                        <td><?= $item["minutesToday"] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <p><strong>Totale strooitijd:</strong> <?= $totalMinutes ?> minuten</p>
        <p><strong>Benodigde strooiwagens:</strong> <?= $trucksNeeded ?> (op basis van <?= $minutesPerTruck ?> minuten per wagen per dag)</p>
    <?php else: ?>
        <?php if ($planningMode === "manual"): ?>
            <p>Handmatige modus staat aan. Vul een temperatuur in om de planning te berekenen.</p>
        <?php else: ?>
            <p>Geen temperatuur beschikbaar. Controleer Buienradar of vul handmatig een temperatuur in.</p>
        <?php endif; ?>
    <?php endif; ?>
</main>
