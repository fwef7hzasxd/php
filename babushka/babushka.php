<?php

function randomYear(): int {
    return random_int(1930, 1950);
}

$pokaStreak = 0;

while (($line = fgets(STDIN)) !== false) {
    $input = trim($line);

    if (!str_ends_with($input, '!')) {
        echo "АСЬ?! ГОВОРИ ГРОМЧЕ, ВНУЧЕК!\n";
        $pokaStreak = 0;
        continue;
    }

    if (mb_strtolower($input) === 'пока!') {
        $pokaStreak++;
        if ($pokaStreak >= 3) {
            echo "ДО СВИДАНИЯ, МИЛЫЙ!\n";
            break;
        }
        echo 'НЕТ, НИ РАЗУ С ' . randomYear() . ' ГОДА!' . "\n";
        continue;
    }

    $pokaStreak = 0;
    echo 'НЕТ, НИ РАЗУ С ' . randomYear() . ' ГОДА!' . "\n";
}
