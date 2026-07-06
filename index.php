<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Smart Core Web Vitals Dashboard</title>
  <meta name="description" content="Analysez les Core Web Vitals (LCP, INP, CLS) de n'importe quelle URL en quelques secondes." />

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap"
    rel="stylesheet"
  />

  <link rel="stylesheet" href="assets/css/base.css" />
  <link rel="stylesheet" href="assets/css/home.css" />
</head>
<body>
  <div class="bg-grid" aria-hidden="true"></div>

  <main class="hero">
    <!-- Logo -->
    <div class="hero__logo">
      <span class="logo-mark">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M2 12h4l2 7 4-14 3 9 2-4h5" />
        </svg>
      </span>
      <span class="logo-word">SCWV</span>
    </div>

    <!-- Titre -->
    <p class="hero__eyebrow">Diagnostic de performance en temps réel</p>
    <h1 class="hero__title">
      Smart Core Web Vitals
      <span>Dashboard</span>
    </h1>
    <p class="hero__subtitle">
      Entrez une URL. Obtenez le LCP, l'INP et le CLS mesurés selon les standards de Google, en quelques secondes.
    </p>

    <!-- Formulaire de saisie de l'URL -->
    <form class="console" id="scan-form" novalidate>
      <svg class="console__pulse" viewBox="0 0 300 22" preserveAspectRatio="none" aria-hidden="true">
        <path class="pulse-base" pathLength="1" d="M0 11 H120 L128 3 L136 19 L144 11 H180 L188 3 L196 19 L204 11 H300" />
        <path class="pulse-trace" pathLength="1" d="M0 11 H120 L128 3 L136 19 L144 11 H180 L188 3 L196 19 L204 11 H300" />
      </svg>

      <div class="console__field">
        <span class="console__prompt" aria-hidden="true">&rarr;</span>
        <label for="url-input" class="visually-hidden">URL à analyser</label>
        <input
          type="text"
          id="url-input"
          name="url"
          class="console__input"
          placeholder="https://votre-site.com"
          autocomplete="off"
          autocapitalize="off"
          spellcheck="false"
          required
        />
        <button type="submit" class="console__button" id="scan-button">
          <span class="btn-label">Analyser</span>
          <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M5 12h14M13 6l6 6-6 6" />
          </svg>
        </button>
      </div>
    </form>
    <p class="console__error" id="input-error" role="alert" aria-live="polite"></p>

    <!-- Légende des statuts Core Web Vitals -->
    <ul class="legend">
      <li><span class="dot dot--good"></span>Bon</li>
      <li><span class="dot dot--mid"></span>À améliorer</li>
      <li><span class="dot dot--poor"></span>Mauvais</li>
    </ul>
  </main>

  <script src="assets/js/home.js"></script>
</body>
</html>
