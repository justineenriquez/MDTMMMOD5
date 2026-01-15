<?php

// Changing the Case of Characters
$schoolCharacter = 'Holy Angel University';

// Counting Characters and Words
$name = 'Justine Enriquez';

// Remove and Replacing Characters
$sentence = '!! I love Kim Chaewon !!';

// Other Built-in Functions
$sentence2 = 'They asked me about my last job, and I wasn’t sure what to say';
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Built-in Functiosns</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>TABLE 1 - Case of Characters  </h2>
<div class="table-wrapper">
    <table class="fl-table">
        <thead>
        <tr>
            <th>Changing the Case of Characters  </th>
            <th>Lowercase</th>
            <th>UpperCase</th>
            <th>Capitalized</th>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td><?= $schoolCharacter ?></td>
            <td><?= strtolower($schoolCharacter) ?></td>
            <td><?= strtoupper($schoolCharacter) ?></td>
            <td><?= ucwords($schoolCharacter) ?></td>
        </tr>
        <tr>
        </tr>
        <tbody>
    </table>
    
</div>

    <h2>TABLE 2 - Characters and Words</h2>
<div class="table-wrapper">
    <table class="fl-table">
        <thead>
        <tr>
            <th>Counting Characters and Words</th>
            <th>Number of Characters</th>
            <th>Number of Words</th>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td><?= $name ?></td>
            <td><?= strlen($name) ?></td>
            <td><?= str_word_count($name) ?></td>
        </tr>
        <tr>
        </tr>
        <tbody>
    </table>
</div>


    <h2>TABLE 3 - Characters</h2>
<div class="table-wrapper">
    <table class="fl-table">
        <thead>
        <tr>
            <th>Removing and Replacing Characters</th>
            <th>Remove whitespaces from left</th>
            <th>Remove whitespaces from right</th>
            <th>Remove whitespace from left and right.</th>
            <th>String replace</th>
            <th>String ireplace	</th>
            <th>String Repeat	</th>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td><?= $sentence ?></td>
            <td><?= ltrim($sentence, "!!")?></td>
            <td><?= rtrim($sentence, "!!")?></td>
            <td><?= trim($sentence, "!!")?></td>
            <td><?= str_replace("Kim Chaewon", "Ahn Yujin", $sentence)?></td>
            <td><?= str_ireplace("I", "we", $sentence)?></td>
            <td><?= str_repeat($sentence, 2)?></td>
        </tr>
        <tr>
        </tr>
        <tbody>
    </table>
</div>

<h2>TABLE 4 - Other Built-in Functions</h2>
<div class="table-wrapper">
    <table class="fl-table">
        <thead>
        <tr>
            <th>sentence</th>
            <th>substr</th>
            <th>mb_strtoupper</th>
            <th>str_contains</th>
            <th>stripos</th>
            <th>strstr</th>
            <th>str_ends_with</th>
            <th>str_starts_with</th>
            <th>strpos</th>
            <th>strrpos</th>


        </tr>
        </thead>
        <tbody>
        <tr>
            <td><?= $sentence2 ?></td>
            <td><?= substr($sentence2, 0, 15)?></td>
            <td><?= mb_strtoupper($sentence2) ?></td>
            <td><?= str_contains($sentence2, "job") ?></td>
            <td><?= stripos($sentence2, "asked")?></td>
            <td><?= strstr($sentence2, "job")?></td>
            <td><?= str_ends_with($sentence2, 'say')?></td>
            <td><?= str_starts_with($sentence2, 'They')?></td>
            <td><?= strpos($sentence2, 'job')?></td>
            <td><?= strrpos($sentence2, 'last')?></td>
        </tr>
        <tr>
        </tr>
        <tbody>
    </table>
</div>
</body>
</html>
