<?php
// find married people with 0 children

$data = json_decode(file_get_contents("dataset.json"));
$data = json_decode ($data);
foreach ($data as $person) {

    if (
        isset($person->children) &&
        isset($person->children) &&
        strtolower($person->children) === "married" &&
        (int)$person->children === 0
    ) {
        echo $person->id . " - " .
             $person->first_name . " " .
             $person->middle_name . " " .
             $person->last_name .
             " (Married, 0 children)";
        echo "\n";
    }
}

?>
