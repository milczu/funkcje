<?php

function suma() {
  $a = (int)readline();
  $b = (int)readline();
  echo $a + $b;
}

function podstawy() {
  $a = (float)readline();
  $b = (float)readline();
  echo ($a - $b) . "<br>" . ($a * $b) . "<br>" . ($a / $b);
}

function kalkulator() {
  $a = (float)readline();
  $b = (float)readline();
  $op = trim(readline());
  $w = match ($op) {
    "+" => $a + $b,
    "-" => $a - $b,
    "*" => $a * $b,
    "/" => $a / $b,
    default => null,
  };
  echo "<div id='wynik'>$w</div>";
}

function maks() {
  $a = (float)readline();
  $b = (float)readline();
  $c = (float)readline();
  echo max($a, $b, $c);
}

function wzrost() {
  $h = (float)readline();
  if ($h < 150) echo "niski";
  elseif ($h > 180) echo "wysoki";
  else echo "sredni";
}

function bmi() {
  $h = (float)readline() / 100;
  $w = (float)readline();
  $b = $w / ($h * $h);
  $k = "OK!";
  if ($b < 18.5) $k = "za malo!";
  elseif ($b > 25) $k = "za duzo!";
  echo "<div id='wynik'>" . number_format($b, 2) . " $k</div>";
}

function starszy() {
  $d1 = strtotime($_POST["d1"] ?? "");
  $d2 = strtotime($_POST["d2"] ?? "");
  if ($d1 < $d2) echo "pierwsza";
  elseif ($d2 < $d1) echo "druga";
  else echo "rowni";
}

function przestepny($rok) {
  $p = ($rok % 4 === 0 && $rok % 100 !== 0) || ($rok % 400 === 0);
  echo $p ? "przestepny" : "nieprzestepny";
}

function sila($haslo) {
  $cyfra = preg_match('/[0-9]/', $haslo);
  $duza = preg_match('/[A-Z]/', $haslo);
  $mala = preg_match('/[a-z]/', $haslo);
  $spec = preg_match('/[^a-zA-Z0-9]/', $haslo);
  $len = strlen($haslo);
  if ($len <= 4 || !$cyfra || !$duza || !$mala || !$spec) {
    echo "slabe";
  } elseif ($len < 8) {
    echo "srednie";
  } else {
    echo "mocne";
  }
}

function trojkat() {
  $a = (int)readline();
  $b = (int)readline();
  $c = (int)readline();
  $ok = $a + $b > $c && $a + $c > $b && $b + $c > $a;
  echo $ok ? "tak" : "nie";
}

function szyfr($tekst) {
  $res = "";
  for ($i = 0; $i < strlen($tekst); $i++) {
    $code = ord($tekst[$i]);
    if ($code >= 97 && $code <= 122) {
      $res .= chr((($code - 97 + 2) % 26) + 97);
    } elseif ($code >= 65 && $code <= 90) {
      $res .= chr((($code - 65 + 2) % 26) + 65);
    } else {
      $res .= $tekst[$i];
    }
  }
  echo $res;
}