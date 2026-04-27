<?php

$filedata = fopen('iso-639-3.cvs', 'r');
$migration_sql = fopen('languages.sql', 'w');




$head = fgets($filedata) . "<br>"; // echaper l'entete du fichier pour ne pas apparaitre dans la boucle while

try {

  while ($line = fgets($filedata)) {
    $line = explode("\t", $line);

    $lang_codes = $line[0]; //(1st column is the language code)
    $lang_types = $line[5]; //(6th column is the language type)
    $lang_names = $line[6]; //(7th column is the language name)



    if (empty($lang_codes) || empty($lang_types)) {
      var_dump($line);
      die('EMPTY LANG CODES OR LANG TYPES');
    } else if ($lang_types == "L") {
      $sql_create = 'INSERT INTO `languages` (`codes`, `types`, `names`) VALUES ("' . $lang_codes . '", "' . $lang_types . '", "' . $lang_names . '");' . PHP_EOL;
      fputs($migration_sql, $sql_create);

      echo $lang_codes . " &nbsp  &nbsp &nbsp &nbsp " . $lang_types . " &nbsp  &nbsp &nbsp &nbsp  " . $lang_names . "<br>";
    }

  }

} finally {
  fclose($filedata);
  fclose($migration_sql);
}





?>