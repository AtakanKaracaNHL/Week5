<?php
$errors = [];
$output = [];
$schoolAddress = "Schoolstraat 1, 1234 AB, Amsterdam";

// Verwerk formulier
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Invoer ophalen
    $firstName = filter_input(INPUT_POST, 'firstName');
    $lastName = filter_input(INPUT_POST, 'lastName');
    $email = filter_input(INPUT_POST, 'email');
    $areaCode = filter_input(INPUT_POST, 'areaCode');
    $phoneNumber = filter_input(INPUT_POST, 'phoneNumber');
    $company = filter_input(INPUT_POST, 'company');
    $address1 = filter_input(INPUT_POST, 'address1');
    $address2 = filter_input(INPUT_POST, 'address2');
    $city = filter_input(INPUT_POST, 'city');
    $state = filter_input(INPUT_POST, 'state');
    $postcode = filter_input(INPUT_POST, 'postcode');
    $website = filter_input(INPUT_POST, 'website');
    $gender = filter_input(INPUT_POST, 'gender');
    $terms = filter_input(INPUT_POST, 'terms');

    // Validatie
    if (empty($firstName) || strlen($firstName) < 5 || !preg_match('/[A-Z]/', $firstName)) {
        $errors[] = "Voornaam moet minstens 5 tekens lang zijn en een hoofdletter bevatten.";
    }

    if (empty($lastName) || strlen($lastName) < 5 || !preg_match('/[A-Z]/', $lastName)) {
        $errors[] = "Achternaam moet minstens 5 tekens lang zijn en een hoofdletter bevatten.";
    }

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL) || !str_ends_with($email, '.eu')) {
        $errors[] = "E-mailadres moet geldig zijn en eindigen op .eu.";
    }

    if (empty($address1)) {
        $errors[] = "Adresregel 1 is verplicht.";
    }

    if (empty($postcode) || !preg_match('/^[1-9][0-9]{3}\s?[A-Za-z]{2}$/', $postcode)) {
        $errors[] = "Postcode moet een geldig Nederlands formaat hebben (bijv. 1234 AB).";
    }

    if (empty($phoneNumber) || !preg_match('/^0[1-9][0-9]{8}$/', preg_replace('/\D/', '', $phoneNumber))) {
        $errors[] = "Telefoonnummer moet een geldig Nederlands nummer zijn (10 cijfers).";
    }

    if (empty($gender)) {
        $errors[] = "Selecteer een geslacht.";
    }

    if (empty($terms)) {
        $errors[] = "Je moet akkoord gaan met de voorwaarden.";
    }

    // Indien geen fouten
    if (empty($errors)) {
        $output = [
            "Voornaam" => htmlspecialchars($firstName),
            "Achternaam" => htmlspecialchars($lastName),
            "E-mail" => htmlspecialchars($email),
            "Telefoonnummer" => htmlspecialchars("({$areaCode}) {$phoneNumber}"),
            "Bedrijf" => htmlspecialchars($company),
            "Adresregel 1" => htmlspecialchars($address1),
            "Adresregel 2" => !empty($address2) ? htmlspecialchars($address2) : $schoolAddress,
            "Postcode" => htmlspecialchars($postcode),
            "Stad" => htmlspecialchars($city),
            "Provincie" => htmlspecialchars($state),
            "Website" => htmlspecialchars($website),
            "Geslacht" => htmlspecialchars($gender),
            "Voorwaarden" => "Akkoord"
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Webinar Subscription</title>
  <link rel="stylesheet" href="style/style.css">
</head>
<body>
  <div class="container">
    <h2>Webinar Subscription</h2>

    <?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
      <?php if (!empty($errors)): ?>
        <div class="error-box">
          <ul>
            <?php foreach ($errors as $error): ?>
              <li><?= $error ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php else: ?>
        <div class="success-box">
          <ul>
            <?php foreach ($output as $label => $value): ?>
              <li><strong><?= $label ?>:</strong> <?= $value ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>
    <?php endif; ?>

    <form method="POST" action="form.php">
      <div class="form name-fields">
        <div>
          <label for="firstName">First Name</label>
          <input type="text" id="firstName" name="firstName">
        </div>
        <div>
          <label for="lastName">Last Name</label>
          <input type="text" id="lastName" name="lastName">
        </div>
      </div>

      <div class="form">
        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" placeholder="EXAMPLE: email@example.eu">
        <small>example@example.eu</small>
      </div>

      <div class="form-group phone-fields">
        <div>
          <label for="areaCode">Area Code</label>
          <input type="text" id="areaCode" name="areaCode">
        </div>
        <div>
          <label for="phoneNumber">Phone Number</label>
          <input type="text" id="phoneNumber" name="phoneNumber">
        </div>
      </div>

      <div class="form">
        <label for="company">Company</label>
        <input type="text" id="company" name="company">
      </div>

      <div class="form">
        <label for="address1">Company Address</label>
        <input type="text" id="address1" name="address1" placeholder="Street Address">
        <input type="text" id="address2" name="address2" placeholder="Street Address Line 2">
      </div>

      <div class="form city-state-fields">
        <div>
          <label for="city">City</label>
          <input type="text" id="city" name="city">
        </div>
        <div>
          <label for="state">State / Province</label>
          <input type="text" id="state" name="state">
        </div>
      </div>

      <div class="form">
        <label for="postcode">Postal / Zip Code</label>
        <input type="text" id="postcode" name="postcode">
      </div>

      <div class="form">
        <label for="website">Company Website</label>
        <input type="url" id="website" name="website">
      </div>

      <div class="form">
        <label>Gender</label>
        <div class="radio-group">
          <label><input type="radio" name="gender" value="Man"> Man</label>
          <label><input type="radio" name="gender" value="Vrouw"> Vrouw</label>
          <label><input type="radio" name="gender" value="Anders"> Anders</label>
        </div>
      </div>

      <div class="form checkbox">
        <label><input type="checkbox" name="terms" value="1"> I agree to the terms and conditions</label>
      </div>

      <button type="submit">Submit</button>
    </form>
  </div>
</body>
</html>
