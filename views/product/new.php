<?php $this->layout("layout", ["title" => "Nieuwe weg"]) ?>

<main class="container">
<h1>Nieuwe weg</h1>

<form method="post">
    <div>
        <label for="name">Naam van de weg</label>
        <input type="text" id="name" name="name" required>
    </div>
    <div>
        <label for="location">Locatie</label>
        <input type="text" id="location" name="location" required>
    </div>
    <div>
        <label for="duration_minutes">Duur strooien (minuten per beurt)</label>
        <input type="number" id="duration_minutes" name="duration_minutes" min="1" required>
    </div>
    <div>
        <label for="frequency_below_minus4">Frequentie bij temperatuur lager dan -4</label>
        <input type="number" id="frequency_below_minus4" name="frequency_below_minus4" min="0" value="3" required>
    </div>
    <div>
        <label for="frequency_minus4_to_minus1">Frequentie bij -4 t/m kleiner dan -1</label>
        <input type="number" id="frequency_minus4_to_minus1" name="frequency_minus4_to_minus1" min="0" value="2" required>
    </div>
    <div>
        <label for="frequency_minus1_to_1">Frequentie bij -1 t/m 1</label>
        <input type="number" id="frequency_minus1_to_1" name="frequency_minus1_to_1" min="0" value="1" required>
    </div>
    <div>
        <label for="frequency_above_1">Frequentie bij temperatuur boven 1</label>
        <input type="number" id="frequency_above_1" name="frequency_above_1" min="0" value="1" required>
    </div>

    <button type="submit">Weg opslaan</button>
</form>
</main>
