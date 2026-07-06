/**
 * Smart Core Web Vitals Dashboard — home.js
 * Comportement de la page d'accueil :
 *  - validation de l'URL saisie (front-end, avant tout appel serveur)
 *  - état visuel du champ (neutre / valide / erreur)
 *  - état de chargement du bouton "Analyser"
 *
 * NOTE : aucun appel réseau n'est fait ici pour le moment.
 * Quand l'API sera prête (api/analyze.php), remplacer le
 * bloc "TODO: connecter au backend" ci-dessous par un fetch().
 */
(function () {
  "use strict";

  const form = document.getElementById("scan-form");
  const input = document.getElementById("url-input");
  const field = input.closest(".console__field");
  const button = document.getElementById("scan-button");
  const errorBox = document.getElementById("input-error");

  /**
   * Vérifie qu'une chaîne est une URL http(s) exploitable.
   * Accepte aussi les URL saisies sans protocole (ex: "exemple.com")
   * en tentant de les compléter avec "https://".
   * @param {string} value
   * @returns {string|null} URL normalisée ou null si invalide
   */
  function normalizeUrl(value) {
    const trimmed = value.trim();
    if (!trimmed) return null;

    const candidate = /^https?:\/\//i.test(trimmed) ? trimmed : `https://${trimmed}`;

    try {
      const parsed = new URL(candidate);
      // On exige au moins un point dans le nom d'hôte (ex: "exemple.com")
      if (!parsed.hostname.includes(".")) return null;
      return parsed.href;
    } catch (_error) {
      return null;
    }
  }

  function setFieldState(state) {
    field.classList.remove("has-error", "is-valid");
    if (state === "error") field.classList.add("has-error");
    if (state === "valid") field.classList.add("is-valid");
  }

  function showError(message) {
    errorBox.textContent = message;
    setFieldState("error");
    field.classList.add("shake");
    window.setTimeout(() => field.classList.remove("shake"), 320);
  }

  function clearError() {
    errorBox.textContent = "";
  }

  // Validation en direct pendant la saisie (sans agresser l'utilisateur
  // tant qu'il n'a encore rien tapé).
  input.addEventListener("input", () => {
    if (!input.value.trim()) {
      setFieldState("neutral");
      clearError();
      return;
    }
    const normalized = normalizeUrl(input.value);
    if (normalized) {
      setFieldState("valid");
      clearError();
    } else {
      setFieldState("neutral");
    }
  });

  form.addEventListener("submit", function (event) {
    event.preventDefault();

    const normalized = normalizeUrl(input.value);

    if (!normalized) {
      showError("Merci de saisir une URL valide, par exemple : https://votre-site.com");
      input.focus();
      return;
    }

    clearError();
    setFieldState("valid");
    startLoadingState();

    // TODO: connecter au backend — remplacer la simulation ci-dessous par :
    //
    // fetch("api/analyze.php", {
    //   method: "POST",
    //   headers: { "Content-Type": "application/json" },
    //   body: JSON.stringify({ url: normalized }),
    // })
    //   .then((response) => response.json())
    //   .then((data) => { /* rediriger vers pages/dashboard.php?id=... */ })
    //   .catch(() => showError("L'analyse a échoué. Veuillez réessayer."));

    window.setTimeout(() => {
      stopLoadingState();
      console.info("[Smart Core Web Vitals] URL prête à être analysée :", normalized);
    }, 1200);
  });

  function startLoadingState() {
    button.disabled = true;
    button.classList.add("is-loading");
    input.disabled = true;
  }

  function stopLoadingState() {
    button.disabled = false;
    button.classList.remove("is-loading");
    input.disabled = false;
  }
})();
