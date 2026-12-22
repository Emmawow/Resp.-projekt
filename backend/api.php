<?php
$username= trim($_POST["username"] ?? '');
$firstName= trim($_POST["first_name"] ?? '');
$age= trim($_POST["age"] ?? '');
$email= trim($_POST["email"] ?? '');
$playstyle= $_POST["playstyle"] ?? '';
$motivation= trim($_POST["motivation"] ?? '');
$rules= $_POST["rules"] ?? '';

$playstyleLabels = [
    'explore'=> 'Utforska och äventyra',
    'build'=> 'Bygga och designa',
    'redstone'=> 'Redstone och farmar',
    'social'=> 'Umgås och samarbeta med andra',
    'minigames'=> 'Minigames och aktiviteter',
    ];
$playstyleText = $playstyleLabels[$playstyle] ?? 'Inget valt.';

function printError($field, $error) {
    $safeId=htmlspecialchars($field, ENT_QUOTES, 'UTF-8');
    $safeError=htmlspecialchars($error, ENT_QUOTES, 'UTF-8');
    echo"<p id='{$safeId}-error' class='form-card__error' role='alert'>{$safeError}</p>";
}
?>
<!doctype html>
<html lang="sv">
  <head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta
      name="description"
      content="Bekräftelse på intresseanmälan till vår Minecraft SMP."
    />
    <title>Anmälan mottagen - Miemel Pixel</title>
    <link rel="stylesheet" href="../css/style.css"/>
    <script src="../js/script.js" defer></script>
  </head>
  <body>
    <a class="skip-link" href="#main">Hoppa till innehåll!</a>

    <header class="site-header">
      <nav class="main-nav" aria-label="Huvudmeny">
        <ul class="main-nav__list">
          <li class="main-nav__item">
            <a class="main-nav__link" href="../index.html#form">Tillbaka till formuläret</a>
          </li>
        </ul>
      </nav>
    </header>

    <main id="main">
      <article class="form-card form-card--confirmation" aria-labelledby="form-confirmation-heading">
        <h1 class="form-card__subtitle" id="form-confirmation-heading">Bekräftelse på intresseanmälan</h1>

        <?php if ($username === ''):?>
          <?php printError('username', 'Du måste fylla i ditt Minecraft-användarnamn!');?>
          <p class="form-card__text"><a href="../index.html#form">Gå tillbaka till formuläret.</a></p>

        <?php elseif ($firstName === ''):?>
          <?php printError('first-name', 'Du måste fylla i ditt förnamn!');?>
          <p class="form-card__text"><a href="../index.html#form">Gå tillbaka till formuläret.</a></p>

        <?php elseif ($age === '' || !filter_var($age, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 99]])):?>
          <?php printError('age', 'Du måste fylla i en giltig ålder (1–99)!');?>
          <p class="form-card__text"><a href="../index.html#form">Gå tillbaka till formuläret.</a></p>

        <?php elseif ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)):?>
          <?php printError('email', 'Du måste fylla i en giltig e-postadress!');?>
          <p class="form-card__text"><a href="../index.html#form">Gå tillbaka till formuläret.</a></p>

        <?php elseif ($motivation === ''):?>
          <?php printError('motivation', 'Du måste berätta kort varför du vill gå med!');?>
          <p class="form-card__text"><a href="../index.html#form">Gå tillbaka till formuläret.</a></p>

        <?php elseif ($rules !== 'yes'):?>
          <?php printError('rules', 'Du måste godkänna serverns regler för att kunna ansöka!');?>
          <p class="form-card__text"><a href="../index.html#form">Gå tillbaka till formuläret.</a></p>

        <?php else:?>
          <p class="form-card__text">Tack för din intresseanmälan, <?php echo htmlspecialchars($firstName, ENT_QUOTES, 'UTF-8'); ?>! Vi hör av oss via e-post så snart vi har gått igenom din ansökan.</p>
          <p class="form-card__text"><strong>Minecraft-användarnamn:</strong> <?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?></p>
          <p class="form-card__text"><strong>Förnamn:</strong> <?php echo htmlspecialchars($firstName, ENT_QUOTES, 'UTF-8'); ?></p>
          <p class="form-card__text"><strong>Ålder:</strong> <?php echo htmlspecialchars($age, ENT_QUOTES, 'UTF-8'); ?> år</p>
          <p class="form-card__text"><strong>E-post:</strong> <?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?></p>
          <p class="form-card__text"><strong>Intressen:</strong> <?php echo htmlspecialchars($playstyleText, ENT_QUOTES, 'UTF-8'); ?></p>
          <p class="form-card__text"><strong>Motivering:</strong> <?php echo htmlspecialchars($motivation, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif;?>
      </article>
    </main>

    <footer class="site-footer">
      <p class="site-footer__text">Tack för ditt besök!</p>
      <p class="site-footer__text">
        Detta är en fiktionell sida skapad för en uppgift. Miemel Pixel finns
        inte och texten bör inte tas på allvar.
    </footer>
  </body>
</html>
