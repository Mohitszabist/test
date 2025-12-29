<!DOCTYPE html>
<html>
<head>
  <title>Password Strength Checker</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #eef2f3;
      padding: 30px;
    }
    h2 {
      color: #007bff;
      text-align: center;
    }
    .result {
      width: 70%;
      margin: 20px auto;
      background: white;
      padding: 15px;
      border-radius: 8px;
      box-shadow: 0 0 8px rgba(0,0,0,0.1);
    }
    p {
      font-size: 16px;
      margin: 8px 0;
    }
  </style>
</head>
<body>

<h2>Password Strength Checker</h2>

<?php
// ---------- FUNCTION ----------
function check_password(string $pwd): array {
    $length_ok = strlen($pwd) >= 8;
    $has_upper = preg_match('/[A-Z]/', $pwd);
    $has_digit = preg_match('/[0-9]/', $pwd);
    $has_special = preg_match('/[^A-Za-z0-9]/', $pwd);

    $score = $length_ok + $has_upper + $has_digit + $has_special;

    if ($score <= 1)
        $strength = "Weak";
    elseif ($score == 2)
        $strength = "Medium";
    else
        $strength = "Strong";

    return [
        "length_ok" => $length_ok,
        "has_upper" => $has_upper,
        "has_digit" => $has_digit,
        "has_special" => $has_special,
        "score" => $score,
        "strength" => $strength
    ];
}

// ---------- NEW SAMPLE PASSWORDS ----------
$passwords = [
    "apple",        // Weak: short, no caps, no digits, no special
    "Moonlight",    // Medium: has uppercase, long, but no digits/specials
    "Tech@2025",    // Strong: has all 4 (uppercase, digit, special, long)
    "hello123",     // Medium: has digits, long, but no uppercase/specials
    "Pass#Word9"    // Strong: full mix
];

// ---------- OUTPUT ----------
echo "<div class='result'>";
foreach ($passwords as $pwd) {
    $result = check_password($pwd);
    echo "<p><b>Password:</b> \"$pwd\" — <b>Score:</b> {$result['score']}/4 — <b>Strength:</b> {$result['strength']}</p>";
}
echo "</div>";
?>

</body>
</html>
