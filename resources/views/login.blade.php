<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="icon" href="/image/vera1.png">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>VERA - Connexion / Inscription</title>
<link rel="stylesheet" href="/style_L.css?v=15">
<link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <script>
    window.onRecaptchaSuccess = function(token) {
      var btn = document.getElementById('signupSubmitBtn');
      var errorEl = document.getElementById('recaptchaError');
      var tokenInput = document.getElementById('recaptchaToken');
      if (btn) btn.disabled = false;
      if (errorEl) errorEl.textContent = '';
      if (tokenInput) tokenInput.value = token;
    };
    window.onRecaptchaExpired = function() {
      var btn = document.getElementById('signupSubmitBtn');
      var errorEl = document.getElementById('recaptchaError');
      if (btn) btn.disabled = true;
      if (errorEl) errorEl.textContent = 'reCAPTCHA expiré. Veuillez réessayer.';
    };
  </script>
  @if(config('services.recaptcha.enabled'))
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
  @endif
  </head>
<body>

<div class="auth-app">

  <!-- LEFT PANEL -->
  <aside class="brand-panel">
    <div class="brand-slider" id="brandSlider">
      <!-- Slide 1: Text content -->
      <div class="brand-slide active" data-slide="0">
        <div class="brand-panel-content">
          <h1 data-home-text="hero_title">Trouvez votre prochaine opportunité.</h1>
          <p data-home-text="hero_subtitle">VERA analyse ton profil et trouve les opportunités adaptées à ton profil pour booster ta carrière 24h/24, 7j/7 .</p>

          <ul class="feature-list">
            <li><span class="feature-icon"><span class="feature-glyph" style="-webkit-mask-image:url(/image/mission.png);mask-image:url(/image/mission.png);"></span></span> <span data-home-text="feature_1">Des offres qui correspondent vraiment à ton profil</span></li>
            <li><span class="feature-icon"><span class="feature-glyph" style="-webkit-mask-image:url(/image/3914260.png);mask-image:url(/image/3914260.png);"></span></span> <span data-home-text="feature_2">Les offres d'emploi boostées automatiquement par l'IA</span></li>
            <li><span class="feature-icon"><span class="feature-glyph" style="-webkit-mask-image:url(/image/3916740.png);mask-image:url(/image/3916740.png);"></span></span> <span data-home-text="feature_3">Un coaching carrière personnalisé</span></li>
          </ul>
        </div>
      </div>

      <!-- Slide 2: 1.png -->
      <div class="brand-slide" data-slide="1">
        <div class="brand-panel-content brand-slide-image">
          <div class="brand-slide-media">
            <img src="/image/1.png" alt="VERA" class="slide-image">
          </div>
          <p class="brand-slide-text">Vera simplifie votre quotidien professionnel</p>
        </div>
      </div>

      <!-- Slide 3: 2.png -->
      <div class="brand-slide" data-slide="2">
        <div class="brand-panel-content brand-slide-image">
          <div class="brand-slide-media">
            <img src="/image/2.png" alt="VERA" class="slide-image">
          </div>
          <p class="brand-slide-text">Trouvez des opportunités adaptées à votre profil</p>
        </div>
      </div>

      <!-- Slide 4: 3.png -->
      <div class="brand-slide" data-slide="3">
        <div class="brand-panel-content brand-slide-image">
          <div class="brand-slide-media">
            <img src="/image/3.png" alt="VERA" class="slide-image">
          </div>
          <p class="brand-slide-text">Connectez talents, entreprise, et opportunité</p>
        </div>
      </div>

      <!-- Slide 5: 4.png -->
      <div class="brand-slide" data-slide="4">
        <div class="brand-panel-content brand-slide-image">
          <div class="brand-slide-media">
            <img src="/image/4.png" alt="VERA" class="slide-image">
          </div>
          <p class="brand-slide-text">Construisons ensemble un avenir professionnel meilleur</p>
        </div>
      </div>
    </div>

    <!-- Static Stats Bar -->
    <div class="stats-bar">
      <div class="stat-block"><strong id="statMembers">10+</strong><span>Membres actifs</span></div>
      <div class="stat-block"><strong id="statCompanies">4+</strong><span>Entreprises partenaires</span></div>
      <div class="stat-block"><strong id="statSatisfaction">—</strong><span>Taux de satisfaction</span></div>
    </div>

    <!-- Slider Navigation -->
    <div class="slider-nav">
      <button class="slider-dot active" data-slide="0" aria-label="Slide 1"></button>
      <button class="slider-dot" data-slide="1" aria-label="Slide 2"></button>
      <button class="slider-dot" data-slide="2" aria-label="Slide 3"></button>
      <button class="slider-dot" data-slide="3" aria-label="Slide 4"></button>
      <button class="slider-dot" data-slide="4" aria-label="Slide 5"></button>
    </div>

    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
  </aside>

  <!-- RIGHT PANEL -->
  <main class="form-panel">
     <div class="form-wrap">

      <div class="form-brand-header">
        <img class="brand-name-img" src="/image/vera.png" alt="VERA">
      </div>

      <div class="auth-tabs">
        <button class="auth-tab active" data-form="login">Connexion</button>
        <button class="auth-tab" data-form="signup">Inscription</button>
        <span class="auth-tab-indicator" id="tabIndicator"></span>
      </div>

      <!-- LOGIN FORM -->
      <form class="auth-form active" id="loginForm" novalidate>
        <!-- <h2>Content de te revoir</h2> -->
        <p class="form-sub">Connecte-toi pour retrouver tes opportunités.</p>

        <div class="social-row">
          <button type="button" class="social-btn">
            <svg viewBox="0 0 48 48" width="18" height="18"><path fill="#FFC107" d="M43.6 20.5H42V20H24v8h11.3C33.7 32.9 29.3 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.9 1.2 8 3.1l5.7-5.7C34.5 6.1 29.5 4 24 4 12.9 4 4 12.9 4 24s8.9 20 20 20 20-8.9 20-20c0-1.3-.1-2.7-.4-3.5z"/><path fill="#FF3D00" d="M6.3 14.7l6.6 4.8C14.7 16 19 13 24 13c3.1 0 5.9 1.2 8 3.1l5.7-5.7C34.5 6.1 29.5 4 24 4 16.3 4 9.7 8.3 6.3 14.7z"/><path fill="#4CAF50" d="M24 44c5.2 0 9.9-2 13.4-5.2l-6.2-5.2C29.2 35.4 26.7 36 24 36c-5.2 0-9.6-3.1-11.3-7.6l-6.5 5C9.6 39.6 16.3 44 24 44z"/><path fill="#1976D2" d="M43.6 20.5H42V20H24v8h11.3c-.8 2.3-2.3 4.3-4.1 5.6l6.2 5.2C39.8 36.6 44 31 44 24c0-1.3-.1-2.7-.4-3.5z"/></svg>
            Google
          </button>
        </div>

        <div class="divider"><span>ou avec ton email</span></div>

        <div class="field-group">
          <label>Adresse email</label>
          <div class="input-wrap">
            <span class="input-icon"><img src="/image/3916651.png" alt="" style="width:16px;height:16px;object-fit:contain;"></span>
            <input type="email" id="loginEmail" placeholder="toi@exemple.com" autocomplete="email">
          </div>
          <span class="field-error" id="loginEmailError"></span>
        </div>

        <div class="field-group">
          <label>Mot de passe</label>
          <div class="input-wrap">
            <span class="input-icon"><img src="/image/3917606.png" alt="" style="width:16px;height:16px;object-fit:contain;"></span>
            <input type="password" id="loginPassword" placeholder="••••••••" autocomplete="current-password">
            <button type="button" class="toggle-pass" data-target="loginPassword"><i class="ph ph-eye"></i></button>
          </div>
          <span class="field-error" id="loginPasswordError"></span>
        </div>

        <div class="form-row">
          <label class="remember">
            <input type="checkbox"> Se souvenir de moi
          </label>
          <a href="#" class="link-forgot" id="forgotLink">Mot de passe oublié ?</a>
        </div>

        <button type="submit" class="btn-submit">Se connecter</button>

        <p class="switch-line">Pas encore de compte ? <button type="button" class="link-switch" data-form="signup">Créer un compte</button></p>

        <!-- <div class="store-badges">
          <a href="https://play.google.com/store/apps/details?id=veras.com&pcampaignid=web_share" target="_blank" rel="noopener" class="store-badge-link">
            <img src="{{ asset('image/google-play.png') }}" alt="Télécharger sur Google Play" class="store-badge store-badge-google">
          </a>
          <a href="https://apps.apple.com/" target="_blank" rel="noopener" class="store-badge-link">
            <img src="{{ asset('image/App-Store1.png') }}" alt="Télécharger sur l'App Store" class="store-badge store-badge-apple">
          </a>
        </div> -->
      </form>

      <!-- SIGNUP FORM -->
      <form class="auth-form" id="signupForm" novalidate>
        <h2>Crée ton compte</h2>
        <p class="form-sub">Rejoins VERA et laisse l'IA travailler pour toi.</p>

        <div class="social-row">
          <button type="button" class="social-btn">
            <svg viewBox="0 0 48 48" width="18" height="18"><path fill="#FFC107" d="M43.6 20.5H42V20H24v8h11.3C33.7 32.9 29.3 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.9 1.2 8 3.1l5.7-5.7C34.5 6.1 29.5 4 24 4 12.9 4 4 12.9 4 24s8.9 20 20 20 20-8.9 20-20c0-1.3-.1-2.7-.4-3.5z"/><path fill="#FF3D00" d="M6.3 14.7l6.6 4.8C14.7 16 19 13 24 13c3.1 0 5.9 1.2 8 3.1l5.7-5.7C34.5 6.1 29.5 4 24 4 16.3 4 9.7 8.3 6.3 14.7z"/><path fill="#4CAF50" d="M24 44c5.2 0 9.9-2 13.4-5.2l-6.2-5.2C29.2 35.4 26.7 36 24 36c-5.2 0-9.6-3.1-11.3-7.6l-6.5 5C9.6 39.6 16.3 44 24 44z"/><path fill="#1976D2" d="M43.6 20.5H42V20H24v8h11.3c-.8 2.3-2.3 4.3-4.1 5.6l6.2 5.2C39.8 36.6 44 31 44 24c0-1.3-.1-2.7-.4-3.5z"/></svg>
            Google
          </button>
        </div>

        <div class="divider"><span>ou avec ton email</span></div>

        <div class="field-row">
          <div class="field-group">
            <label>Prénom</label>
            <input type="text" id="signupFirstName" placeholder="Junior">
            <span class="field-error" id="signupFirstNameError"></span>
          </div>
          <div class="field-group">
            <label>Nom</label>
            <input type="text" id="signupLastName" placeholder="Tchouaka">
            <span class="field-error" id="signupLastNameError"></span>
          </div>
        </div>

        <div class="field-group">
          <label>Adresse email</label>
          <div class="input-wrap">
            <span class="input-icon"><img src="/image/3916651.png" alt="" style="width:16px;height:16px;object-fit:contain;"></span>
            <input type="email" id="signupEmail" placeholder="toi@exemple.com">
          </div>
          <span class="field-error" id="signupEmailError"></span>
        </div>

        <div class="field-group">
          <label>Mot de passe</label>
          <div class="input-wrap">
            <span class="input-icon"><img src="/image/3917606.png" alt="" style="width:16px;height:16px;object-fit:contain;"></span>
            <input type="password" id="signupPassword" placeholder="6 caractères minimum">
            <button type="button" class="toggle-pass" data-target="signupPassword"><i class="ph ph-eye"></i></button>
          </div>
          <div class="strength-bar"><span id="strengthFill"></span></div>
          <span class="field-hint" id="strengthLabel">Force du mot de passe</span>
          <span class="field-error" id="signupPasswordError"></span>
        </div>

<div class="field-group">
            <label>Confirmer le mot de passe</label>
            <div class="input-wrap">
              <span class="input-icon"><img src="/image/3917606.png" alt="" style="width:16px;height:16px;object-fit:contain;"></span>
              <input type="password" id="signupConfirm" placeholder="••••••••">
              <button type="button" class="toggle-pass" data-target="signupConfirm"><i class="ph ph-eye"></i></button>
            </div>
            <span class="field-error" id="signupConfirmError"></span>
            </div>

            <div class="company-toggle-section">
              <div class="toggle-switch-wrap" id="companyToggleWrap">
                <span class="toggle-switch-label">
                  <span class="toggle-icon">
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v2"/></svg>
                  </span>
                  Compte entreprise
                </span>
                <button type="button" class="toggle-switch" id="signupIsCompany" role="switch" aria-checked="false" aria-label="Activer le compte entreprise">
                  <span class="toggle-switch-knob" id="companyToggleKnob">—</span>
                </button>
              </div>

              <div class="company-doc-section" id="companyDocGroup">
                <div class="company-doc-card">
                  <div class="company-doc-header">
                    <div class="company-doc-icon">
                      <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                    </div>
                    <div class="company-doc-header-text">
                      <span class="company-doc-title">Ajouter un justificatif</span>
                      <span class="company-doc-sub">KBIS, attestation ou document officiel</span>
                    </div>
                  </div>
                  <div class="company-doc-drop" id="companyDocDrop" tabindex="0" role="button">
                    <input type="file" id="signupCompanyDoc" accept=".pdf,.jpg,.jpeg,.png" hidden>
                    <div class="company-doc-drop-content">
                      <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="var(--muted)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                      <span class="company-doc-drop-text"><strong>Cliquez pour importer</strong> ou glissez-déposez</span>
                      <span class="company-doc-drop-formats">PDF, JPG, PNG — Max 5 Mo</span>
                    </div>
                    <div class="company-doc-file-info" id="companyDocFileInfo" style="display:none;">
                      <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                      <span id="companyDocFileName"></span>
                      <button type="button" class="company-doc-remove" id="companyDocRemove" aria-label="Supprimer le fichier">&times;</button>
                    </div>
                  </div>
                  <span class="field-error" id="signupCompanyDocError"></span>
                </div>
              </div>
            </div>

<label class="remember terms">
            <input type="checkbox" id="termsCheckbox">
            J'accepte les <a href="#">Conditions d'utilisation</a> et la <a href="#">Politique de confidentialité</a>
          </label>
          <span class="field-error" id="termsError"></span>

          <div class="field-group">
            <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}" data-callback="onRecaptchaSuccess" data-expired-callback="onRecaptchaExpired"></div>
            <span class="field-error" id="recaptchaError"></span>
          </div>

          <input type="hidden" id="recaptchaToken" name="g-recaptcha-response">

          <button type="button" class="btn-submit" id="signupSubmitBtn" disabled>
          <span class="btn-state-icon" id="signupBtnIcon">—</span>
          <span class="btn-label">Créer mon compte</span>
        </button>

        <p class="switch-line">Déjà un compte ? <button type="button" class="link-switch" data-form="login">Se connecter</button></p>
      </form>

      <!-- FORGOT PASSWORD FORM -->
      <form class="auth-form" id="forgotForm" novalidate>
        <h2>Mot de passe oublié ?</h2>
        <p class="form-sub">Saisis ton adresse email : nous t'enverrons un lien pour réinitialiser ton mot de passe.</p>

        <div id="forgotFields">
          <div class="field-group">
            <label>Adresse email</label>
            <div class="input-wrap">
              <span class="input-icon"><img src="/image/3916651.png" alt="" style="width:16px;height:16px;object-fit:contain;"></span>
              <input type="email" id="forgotEmail" placeholder="toi@exemple.com">
            </div>
            <span class="field-error" id="forgotEmailError"></span>
          </div>

          <button type="submit" class="btn-submit">Envoyer le lien</button>

          <p class="switch-line"><button type="button" class="link-switch" data-form="login">Retour à la connexion</button></p>
        </div>

        <div id="forgotDone" style="display:none; text-align:center;">
          <div class="success-icon">✓</div>
          <h2>Email envoyé ✉</h2>
          <p class="form-sub">Un lien de réinitialisation a été envoyé à <strong id="forgotEmailShown"></strong>.</p>
          <button type="button" class="btn-submit" id="forgotBackBtn">Retour à la connexion</button>
        </div>
      </form>

      <!-- SUCCESS MESSAGE -->
      <div class="success-box" id="successBox">
        <div class="success-icon">✓</div>
        <h2 id="successTitle">C'est fait !</h2>
        <p id="successText">Ton compte a bien été créé.</p>
        <button class="btn-submit" id="successBtn">Continuer</button>
      </div>

    </div>
  </main>
</div>

<!-- ============== FIREBASE JS SDK ============== -->
<script src="https://www.gstatic.com/firebasejs/10.12.2/firebase-app-compat.js"></script>
<script src="https://www.gstatic.com/firebasejs/10.12.2/firebase-auth-compat.js"></script>
<script src="https://www.gstatic.com/firebasejs/10.12.2/firebase-database-compat.js"></script>
<script src="https://www.gstatic.com/firebasejs/10.12.2/firebase-storage-compat.js"></script>
<script src="firebase-init.js"></script>

<script src="script_L.js?v=2"></script>
<script>
  // Affiche les valeurs par défaut immédiatement
  (function() {
    var ids = ['statMembers', 'statMembers2', 'statMembers3',
               'statCompanies', 'statCompanies2', 'statCompanies3',
               'statSatisfaction', 'statSatisfaction2', 'statSatisfaction3'];
    ids.forEach(function(id) {
      var el = document.getElementById(id);
      if(el) el.textContent = '—';
    });
  })();

  function formatStat(value) {
    return value >= 1000 ? Math.round(value / 1000) + 'K+' : value + '+';
  }

  function updateAllStats(members, companies, satisfaction) {
    var formattedMembers = formatStat(members);
    var formattedCompanies = formatStat(companies);
    var formattedSatisfaction = satisfaction === null ? '—' : satisfaction + '%';
    
    ['statMembers', 'statMembers2', 'statMembers3'].forEach(function(id) {
      var el = document.getElementById(id);
      if (el) el.textContent = formattedMembers;
    });
    ['statCompanies', 'statCompanies2', 'statCompanies3'].forEach(function(id) {
      var el = document.getElementById(id);
      if (el) el.textContent = formattedCompanies;
    });
    ['statSatisfaction', 'statSatisfaction2', 'statSatisfaction3'].forEach(function(id) {
      var el = document.getElementById(id);
      if (el) el.textContent = formattedSatisfaction;
    });
  }

  function loadRealtimeStats() {
    if (typeof firebase === 'undefined' || !firebase.database) return;

    Promise.all([
      firebase.database().ref('users').once('value'),
      firebase.database().ref('ratings').once('value')
    ]).then(function(snapshots) {
      var users = snapshots[0].val() || {};
      var ratings = snapshots[1].val() || {};
      var members = Object.keys(users).length;
      var companies = Object.keys(users).reduce(function(total, id) {
        return total + ((users[id].role || '').toString().toLowerCase() === 'entreprise' ? 1 : 0);
      }, 0);
      var scores = Object.keys(ratings).map(function(id) {
        return Number(ratings[id].score);
      }).filter(function(score) {
        return Number.isFinite(score);
      });
      var satisfaction = null;
      if (scores.length) {
        var average = scores.reduce(function(sum, score) { return sum + score; }, 0) / scores.length;
        satisfaction = Math.round(average <= 5 ? average * 20 : average);
      }

      updateAllStats(members, companies, satisfaction);
    }).catch(function(error) {
      console.warn('Lecture des statistiques Firebase impossible :', error);
    });
  }

  loadRealtimeStats();

  // Listen for real-time rating updates
  if (typeof firebase !== 'undefined' && firebase.database) {
    firebase.database().ref('ratings').on('value', function(snap) {
      var ratings = snap.val() || {};
      var scores = Object.keys(ratings).map(function(id) {
        return Number(ratings[id].score);
      }).filter(function(score) {
        return Number.isFinite(score);
      });
      var satisfaction = null;
      if (scores.length) {
        var average = scores.reduce(function(sum, score) { return sum + score; }, 0) / scores.length;
        satisfaction = Math.round(average <= 5 ? average * 20 : average);
      }
      var members = document.getElementById('statMembers');
      var companies = document.getElementById('statCompanies');
      if (members && companies) {
        // Re-fetch user counts
        firebase.database().ref('users').once('value').then(function(userSnap) {
          var users = userSnap.val() || {};
          var m = Object.keys(users).length;
          var c = Object.keys(users).reduce(function(total, id) {
            return total + ((users[id].role || '').toString().toLowerCase() === 'entreprise' ? 1 : 0);
          }, 0);
          updateAllStats(m, c, satisfaction);
        });
      }
    });
  }

  fetch('/api/home-texts', { signal: AbortSignal.timeout(5000) })
    .then(function(r){return r.json();})
    .then(function(texts){
      Object.keys(texts || {}).forEach(function(key){
        var els = document.querySelectorAll('[data-home-text="' + key + '"]');
        els.forEach(function(el){ el.textContent = texts[key]; });
      });
    })
    .catch(function(err){
      console.warn('Home texts fallback active:', err);
    });
</script>
</body>
</html>