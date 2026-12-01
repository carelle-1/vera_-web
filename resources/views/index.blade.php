<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="icon" href="/image/vera1.png">
<title>VERA - Tableau de bord</title>
  <link rel="stylesheet" href="/styleI.css?v=3">
<link rel="stylesheet" href="/style_INFO.css?v=3">
<link rel="stylesheet" href="/style_L.css?v=11">
<link rel="stylesheet" href="/style_responsive.css?v=1">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  </head>
<body>

<div class="app">

  <!-- SIDEBAR -->
  <aside class="sidebar">
    <div class="brand">
        <!-- <div class="brand-logo"><img src="/image/veras1.png" alt="VERA" style="width:100%;height:100%;object-fit:contain;border-radius:8px;"></div> -->
      <div>
        <img class="brand-name-img" src="/image/vera3.png" alt="VERA">
        <div class="brand-tag">Real Opportunities, Smart Jobs</div>
      </div>
    </div>

    <nav class="nav">
      <a class="nav-item active" href="/tableau-de-bord">
        <img class="nav-icon" src="/image/home.png" alt="Tableau de bord">
        Tableau de bord
      </a>
      <a class="nav-item" href="/oppotunite">
        <img class="nav-icon" src="/image/3916670.png" alt="Opportunités">
        Opportunités
      </a>
      <a class="nav-item" href="/veille">
        <img class="nav-icon" src="/image/oeil.png" alt="Veille du marché">
        Veille du marché
      </a>
      <a class="nav-item" href="/candidatures">
        <img class="nav-icon" src="/image/3917512.png" alt="Candidatures">
        Candidatures
      </a>
      <a class="nav-item" href="/entretiens">
        <img class="nav-icon" src="/image/user.png" alt="Entretiens test">
        Entretiens test
      </a>
      <a class="nav-item" href="/profil">
        <img class="nav-icon" src="/image/user.png" alt="Profil">
        Profil
        <span class="pill">100%</span>
      </a>
      <a class="nav-item" href="/coaching">
        <img class="nav-icon" src="/image/3917385.png" alt="Coaching & Carrière">
        Coaching &amp; Carrière
      </a>
      <a class="nav-item" href="/formations">
        <img class="nav-icon" src="/image/3914133.png" alt="Formations">
        Formations
      </a>
      <a class="nav-item" href="/messages">
        <img class="nav-icon" src="/image/discussion.png" alt="Messages">
        Messages
        <span class="pill blue" id="navMsgUnread">12</span>
      </a>
      <a class="nav-item" href="/notifications">
        <img class="nav-icon" src="/image/3917270.png" alt="Notifications">
        Notifications
        <span class="pill red" id="navNotifUnread">8</span>
      </a>
      <a class="nav-item" href="/favoris">
        <img class="nav-icon" src="/image/3916579.png" alt="Favoris">
        Favoris
      </a>
      <a class="nav-item" href="/parametre">
        <img class="nav-icon" src="/image/3917058.png" alt="Paramètres">
        Paramètres
      </a>
    </nav>

    <!-- <div class="premium-card">
      <div class="premium-crown">&#128081;</div>
      <div class="premium-title">Passez à Premium</div>
      <div class="premium-text">Débloquez toutes les fonctionnalités et multipliez vos opportunités</div>
      <button class="premium-btn">Passer Premium &#10024;</button>
    </div> -->

    <div class="help">
      <a href="/messages?recipient=admin" style="text-decoration:none;color:inherit;display:flex;align-items:center;gap:10px;width:100%;">
        <div class="help-icon"><img src="/image/3917604.png" alt="Besoin d'aide" style="width:100%;height:100%;object-fit:contain;"></div>
        <div>
          <div class="help-title">Besoin d'aide ?</div>
          <div class="help-sub">Chattez avec notre support</div>
        </div>
      </a>
    </div>
  </aside>

  <!-- MAIN -->
  <main class="main">

    <!-- TOP BAR -->
    <header class="topbar">
      <button class="hamburger" id="sidebarToggle" aria-label="Menu">
        <img src="/image/list2.png" alt="Menu" style="width:22px;height:22px;object-fit:contain;">
      </button>
      <div class="sidebar-overlay" id="sidebarOverlay"></div>
      <div class="search">
        <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg>
        <input type="text" placeholder="Rechercher un emploi, compétence, entreprise...">
      </div>
      <div class="top-actions">
          <a class="icon-btn" href="/notifications">
            <img src="/image/3917270.png" alt="" style="width:20px;height:20px;object-fit:contain;">
            <span class="badge" id="topNotifUnread">8</span>
          </a>
          <!-- <div class="lang"><img src="/image/3917561.png" alt="" style="width:16px;height:16px;object-fit:contain;vertical-align:middle;"> FR </div> -->
          <div class="user">
            <img id="userAvatar" src="https://i.pravatar.cc/64?img=13" alt="avatar">
            <div class="user-text">
              <div id="userGreeting"></div>
              <!-- <div class="verified">Profil vérifié ✓</div> -->
            </div>
            <span class="chev"></span>
          </div>
          <button id="logoutBtn" style="margin-left:12px;background:#12b3c9;border:1px solid #12b3c9;color:#fff;padding:8px 14px;border-radius:10px;cursor:pointer;font-size:13px;font-weight:600;">Déconnexion</button>
        </div>
    </header>

    <!-- CONTENT GRID -->
    <div class="content">

      <!-- LEFT COLUMN -->
      <div class="col-left">

        <!-- HERO -->
        <section class="hero">
          <div class="hero-text">
            <h1>VERA travaille pour toi 24h/24</h1>
            <p>Nous analysons ton profil et te connectons aux meilleures opportunités.</p>

            <div class="hero-stats">
              <div class="stat">
                <div class="stat-icon blue"><img src="/image/3916670.png" alt="Opportunités"></div>
                <div>
                  <div class="stat-label">Opportunités trouvées</div>
                  <div class="stat-value" id="statOpportunities">— <span class="up" id="statOpportunitiesPct"></span></div>
                  <div class="stat-period">Cette semaine</div>
                </div>
              </div>
              <div class="stat">
                <div class="stat-icon teal"><img src="/image/3917512.png" alt="Candidatures"></div>
                <div>
                  <div class="stat-label">Candidatures envoyées</div>
                  <div class="stat-value" id="statApplications">— <span class="up" id="statApplicationsPct"></span></div>
                  <div class="stat-period">Cette semaine</div>
                </div>
              </div>
              <div class="stat">
                <div class="stat-icon purple"><img src="/image/oeil.png" alt="Vues"></div>
                <div>
                  <div class="stat-label">Vues de ton profil</div>
                  <div class="stat-value" id="statProfileViews">— <span class="up" id="statProfileViewsPct"></span></div>
                  <div class="stat-period">Cette semaine</div>
                </div>
              </div>
            </div>
          </div>
          <div class="hero-robot" aria-hidden="true">
            <img src="/image/1.png" alt="" style="width:100%;height:100%;object-fit:contain;">
            <div class="robot-loading-dots" aria-hidden="true">
              <span></span>
              <span></span>
              <span></span>
            </div>
            <div class="robot-status">Recherche en cours...</div>
          </div>
        </section>

        <!-- RECOMMENDATIONS -->
        <section class="reco">
          <div class="reco-head">
            <h2>Opportunités recommandées pour toi</h2>
            <a href="#" class="see-all">Voir toutes les offres &#8594;</a>
          </div>

          <div class="filters">
            <button class="chip active" data-filter="all"><img class="chip-icon" src="/image/list2.png" alt="Tout"> Tout</button>
            <select class="chip contract-filter" id="contractFilter" style="display:none;">
              <option value=""></option>
              <option value="CDI">CDI</option>
              <option value="CDD">CDD</option>
              <option value="Freelance">Freelance</option>
              <option value="Stage">Stage</option>
              <option value="Alternance">Alternance</option>
              <option value="Remote">Remote</option>
            </select>
            <div class="custom-select" id="contractFilterCustom" data-target="contractFilter">
              <div class="custom-select-trigger">
                <img class="chip-icon" src="/image/3917512.png" alt="Type de contrat"> <span class="custom-text">Type de contrat</span>
                <span class="chev">&#8964;</span>
              </div>
              <div class="custom-select-options">
                <div class="custom-select-option" data-value=""><img class="chip-icon" src="/image/3917512.png" alt="Type de contrat"> <span>Type de contrat</span></div>
                <div class="custom-select-option" data-value="CDI"><span>CDI</span></div>
                <div class="custom-select-option" data-value="CDD"><span>CDD</span></div>
                <div class="custom-select-option" data-value="Freelance"><span>Freelance</span></div>
                <div class="custom-select-option" data-value="Stage"><span>Stage</span></div>
                <div class="custom-select-option" data-value="Alternance"><span>Alternance</span></div>
                <div class="custom-select-option" data-value="Remote"><span>Remote</span></div>
              </div>
            </div>
            <select class="chip country-filter" id="countryFilter" style="display:none;">
              <option value=""></option>
            </select>
            <div class="custom-select" id="countryFilterCustom" data-target="countryFilter">
              <div class="custom-select-trigger">
                <img class="chip-icon" src="/image/3916880.png" alt="Tous pays"> <span class="custom-text">Tous pays</span>
                <span class="chev">&#8964;</span>
              </div>
              <div class="custom-select-options">
                <div class="custom-select-option" data-value=""><img class="chip-icon" src="/image/3916880.png" alt="Tous pays"> <span>Tous pays</span></div>
              </div>
            </div>
            <select class="chip company-filter" id="companyFilter" style="display:none;">
              <option value=""></option>
            </select>
            <div class="custom-select" id="companyFilterCustom" data-target="companyFilter">
              <div class="custom-select-trigger">
                <img class="chip-icon" src="/image/3914425.png" alt="Entreprise"> <span class="custom-text">Entreprise</span>
                <span class="chev">&#8964;</span>
              </div>
              <div class="custom-select-options">
                <div class="custom-select-option" data-value=""><img class="chip-icon" src="/image/3914425.png" alt="Entreprise"> <span>Entreprise</span></div>
              </div>
            </div>
          </div>

          <div class="jobs" id="jobsContainer">

          </div>

          <div class="pagination" id="jobsPagination"></div>
        </section>

      </div>

      <!-- RIGHT COLUMN -->
      <div class="col-right">

        <div class="card score-card">
          <div class="score-head">Score VERA <span class="info">&#9432;</span></div>
          <div class="score-ring">
            <svg viewBox="0 0 120 120">
              <circle cx="60" cy="60" r="52" class="ring-bg"></circle>
              <circle cx="60" cy="60" r="52" class="ring-fg" id="scoreRingIndex"></circle>
            </svg>
            <div class="score-num" id="scoreNumIndex"style="color: #207c04">0<span>/100</span></div>
          </div>
          <div class="score-badge" id="scoreBadgeIndex">&#9733; —</div>
          <div class="score-text" id="scoreTextIndex">—</div>
          <button class="btn-primary full" id="improveScoreBtn">&#8599; Améliorer encore</button>
        </div>

        <div class="card actions-card">
          <div class="card-head"><img class="head-icon" src="/image/mission.png" alt="Actions prioritaires" style="width:18px;height:18px;object-fit:contain;margin-right:6px;vertical-align:middle;"> Actions prioritaires</div>
          <div class="action-item" id="actionAddSkill">
            <div class="action-icon blue"><img src="/image/3917361.png" alt="Compétence" style="width:20px;height:20px;object-fit:contain;"></div>
            <div class="action-text">
              <div>Ajoute une nouvelle compétence clé</div>
              <div class="action-sub">+12% sur ton score</div>
            </div>
            <span class="chev">&#8250;</span>
          </div>
          <div class="action-item" id="actionValidateExp">
            <div class="action-icon orange"><img src="/image/3914133.png" alt="Formation" style="width:20px;height:20px;object-fit:contain;"></div>
            <div class="action-text">
              <div>Valide ton expérience actuelle</div>
              <div class="action-sub">+8% sur ton score</div>
            </div>
            <span class="chev">&#8250;</span>
          </div>
          <div class="action-item" id="actionFollowTraining">
            <div class="action-icon green"><img class="formation-icon" src="/image/3914260.png" alt="Formation" style="width:28px;height:28px;object-fit:contain;"></div>
            <div class="action-text">
              <div>Suis une formation recommandée</div>
              <div class="action-sub">+15% sur ton score</div>
            </div>
            <span class="chev">&#8250;</span>
          </div>
        </div>

        <div class="card coach-card">
          <div class="coach-head">
            <span><img src="/image/1.png" alt="VERA" style="width:50px;height:50px;object-fit:contain;vertical-align:middle;margin-right:6px;"> Coach IA VERA</span>
          </div>
          <p>Voici ce que je te recommande aujourd'hui :</p>
          <ul>
            <li>&#10004; Améliorer ton profil Linkedin</li>
            <li>&#10004; Développer la compétence Docker</li>
            <li>&#10004; Postuler à 5 nouvelles offres</li>
          </ul>
          <!-- <div class="coach-logo">V</div> -->
          <button class="btn-white full" onclick="window.location.href='/messages'">Discuter avec VERA &#8594;</button>
        </div>

      </div>

    </div>
  </main>
</div>

<!-- ============== MODAL DÉTAILS OFFRE ============== -->
<div class="modal-overlay" id="jobDetailOverlay">
  <div class="modal-card" id="jobDetailModal">
    <div class="modal-head">
      <div class="modal-title" id="jobDetailTitle">Détails de l'offre</div>
      <button class="modal-close" id="jobDetailClose" type="button">&#215;</button>
    </div>
    <div class="modal-body" id="jobDetailBody"></div>
  </div>
</div>

<!-- ============== MODAL DÉTAILS ENTREPRISE ============== -->
<div class="modal-overlay" id="companyDetailOverlay">
  <div class="modal-card company-detail-modal" id="companyDetailModal">
    <div class="modal-head">
      <div class="modal-title" id="companyDetailTitle">Détails de l'entreprise</div>
      <button class="modal-close" id="companyDetailClose" type="button">&#215;</button>
    </div>
    <div class="modal-body" id="companyDetailBody"></div>
  </div>
</div>

@include('partials.info-modal')

<!-- ============== FIREBASE JS SDK + GARDE DE SESSION ============== -->
<script src="https://www.gstatic.com/firebasejs/10.12.2/firebase-app-compat.js"></script>
<script src="https://www.gstatic.com/firebasejs/10.12.2/firebase-auth-compat.js"></script>
<script src="https://www.gstatic.com/firebasejs/10.12.2/firebase-database-compat.js"></script>
<script src="firebase-init.js"></script>
<script src="script_INFO.js"></script>
<script src="salutation.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script src="scriptI.js"></script>
<script>
  firebase.auth().onAuthStateChanged((user) => {
    if (!user) return;
    firebase.database().ref("users/" + user.uid).once("value").then((snap) => {
      const data = snap.val() || {};
      const role = (data.role || "").toString().toLowerCase();
      const adminNav = document.getElementById("adminNavItem");
      if (adminNav) {
        adminNav.style.display = role === "admin" ? "flex" : "none";
      }
    });

    const notifRef = firebase.database().ref("users/" + user.uid + "/notifications");
    notifRef.on("value", (snap) => {
      const raw = snap.val() || {};
      let unread = 0;
      Object.values(raw).forEach((n) => {
        if (n && n.unread) unread++;
      });
      const sidebarBadge = document.getElementById("navNotifUnread");
      const topBadge = document.getElementById("topNotifUnread");
      if (sidebarBadge) {
        sidebarBadge.textContent = unread > 0 ? unread : "0";
      }
      if (topBadge) {
        topBadge.textContent = unread > 0 ? unread : "0";
      }
    });

    const convRef = firebase.database().ref("conversations/" + user.uid);
    convRef.on("value", (snap) => {
      const convs = snap.val() || {};
      let msgUnread = 0;
      Object.values(convs).forEach((c) => {
        if (c && c.unread) msgUnread++;
      });
      const msgBadge = document.getElementById("navMsgUnread");
      if (msgBadge) {
        msgBadge.textContent = msgUnread > 0 ? msgUnread : "0";
      }
    });
  });

  (function setupSidebarToggle(){
    const sidebar = document.querySelector('.sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const toggle = document.getElementById('sidebarToggle');
    if (!sidebar || !toggle) return;

    function isMobile(){ return window.matchMedia('(max-width: 820px)').matches; }
    function closeSidebar(){
      document.body.classList.remove('sidebar-mobile-open');
      if (overlay) overlay.classList.remove('active');
    }
    function openSidebar(){
      document.body.classList.add('sidebar-mobile-open');
      if (overlay) overlay.classList.add('active');
    }

    toggle.addEventListener('click', (e) => {
      e.stopPropagation();
      if (document.body.classList.contains('sidebar-mobile-open')) {
        closeSidebar();
      } else {
        openSidebar();
      }
    });

    if (overlay) overlay.addEventListener('click', closeSidebar);

    sidebar.querySelectorAll('a').forEach((a) => {
      a.addEventListener('click', () => { if (isMobile()) closeSidebar(); });
    });

    window.addEventListener('resize', () => {
      if (!isMobile()) closeSidebar();
    });
  })();

// ============== RATING POPUP (5 min after login) ==============
(function() {
  const RATING_DELAY = 5 * 60 * 1000; // 5 minutes
  const STORAGE_KEY = 'vera_rating_shown';
  const STORAGE_TIME_KEY = 'vera_session_start';

  function getSessionStart() {
    const stored = localStorage.getItem(STORAGE_TIME_KEY);
    return stored ? parseInt(stored, 10) : null;
  }

  function setSessionStart() {
    localStorage.setItem(STORAGE_TIME_KEY, Date.now().toString());
  }

  function clearSessionStart() {
    localStorage.removeItem(STORAGE_TIME_KEY);
  }

  function hasRatedBefore() {
    return localStorage.getItem(STORAGE_KEY) === 'true';
  }

  function markRatingShown() {
    localStorage.setItem(STORAGE_KEY, 'true');
  }

  function createRatingPopup() {
    const popup = document.createElement('div');
    popup.id = 'ratingPopup';
    popup.className = 'rating-popup-overlay';
    popup.innerHTML = `
      <div class="rating-popup">
        <div class="rating-header">
          <h3>Évaluez VERA</h3>
          <button class="rating-close" aria-label="Fermer">×</button>
        </div>
        <div class="rating-body">
          <p class="rating-question">Quelle note donnez-vous à votre expérience sur VERA ?</p>
          <div class="rating-form">
            <div class="rating-options rating-stars" role="group" aria-label="Notez votre expérience de 1 à 5 étoiles">
              <button class="rating-star" type="button" data-rating="1" aria-label="1 étoile" aria-pressed="false">★</button>
              <button class="rating-star" type="button" data-rating="2" aria-label="2 étoiles" aria-pressed="false">★</button>
              <button class="rating-star" type="button" data-rating="3" aria-label="3 étoiles" aria-pressed="false">★</button>
              <button class="rating-star" type="button" data-rating="4" aria-label="4 étoiles" aria-pressed="false">★</button>
              <button class="rating-star" type="button" data-rating="5" aria-label="5 étoiles" aria-pressed="false">★</button>
            </div>
            <button class="rating-submit" type="button" disabled aria-busy="false">
              <span class="rating-submit-spinner" aria-hidden="true"></span>
              <span>Envoyer mon avis</span>
            </button>
            <p class="rating-error" role="alert" hidden></p>
          </div>
        </div>
      </div>
    `;
    document.body.appendChild(popup);
    return popup;
  }

  function showRatingPopup() {
    if (hasRatedBefore()) return;
    console.log('[Rating] Showing popup');
    
    const popup = createRatingPopup();
    const starButtons = Array.from(popup.querySelectorAll('.rating-star'));
    const closeBtn = popup.querySelector('.rating-close');
    const ratingStars = popup.querySelector('.rating-stars');
    const submitBtn = popup.querySelector('.rating-submit');
    const errorMsg = popup.querySelector('.rating-error');
    let selectedRating = 0;

    function highlightStars(rating) {
      starButtons.forEach((star, index) => {
        star.classList.toggle('is-active', index < rating);
      });
    }

    function selectRating(rating) {
      selectedRating = rating;
      starButtons.forEach((star) => {
        star.setAttribute('aria-pressed', String(Number(star.dataset.rating) === rating));
      });
      highlightStars(rating);
      submitBtn.disabled = false;
      errorMsg.hidden = true;
    }

    starButtons.forEach((star) => {
      const rating = Number(star.dataset.rating);
      star.addEventListener('click', () => selectRating(rating));
      star.addEventListener('mouseenter', () => highlightStars(rating));
      star.addEventListener('focus', () => highlightStars(rating));
    });

    ratingStars.addEventListener('mouseleave', () => highlightStars(selectedRating));
    ratingStars.addEventListener('focusout', (event) => {
      if (!event.currentTarget.contains(event.relatedTarget)) {
        highlightStars(selectedRating);
      }
    });

    function hidePopup() {
      popup.classList.add('hiding');
      setTimeout(() => popup.remove(), 300);
    }

    async function submitRating(score) {
      if (submitBtn.disabled || score < 1 || score > 5) return;

      const user = firebase.auth().currentUser;
      if (!user) {
        errorMsg.textContent = 'Votre session a expiré. Reconnectez-vous pour envoyer votre note.';
        errorMsg.hidden = false;
        return;
      }
      
      submitBtn.disabled = true;
      submitBtn.classList.add('is-loading');
      submitBtn.setAttribute('aria-busy', 'true');
      starButtons.forEach((star) => {
        star.disabled = true;
      });
      try {
        await firebase.database().ref('ratings/' + user.uid).set({
          score: score,
          timestamp: firebase.database.ServerValue.TIMESTAMP,
          userAgent: navigator.userAgent
        });
        markRatingShown();
        hidePopup();
      } catch (error) {
        console.error('Erreur envoi rating:', error);
        errorMsg.textContent = 'Impossible d’envoyer votre note pour le moment. Veuillez réessayer.';
        errorMsg.hidden = false;
        submitBtn.classList.remove('is-loading');
        submitBtn.setAttribute('aria-busy', 'false');
        submitBtn.disabled = false;
        starButtons.forEach((star) => {
          star.disabled = false;
        });
      }
    }

    submitBtn.addEventListener('click', () => {
      if (selectedRating > 0) submitRating(selectedRating);
    });
    closeBtn.addEventListener('click', hidePopup);
    popup.addEventListener('click', (e) => {
      if (e.target === popup) hidePopup();
    });
  }

  function initRatingTimer() {
    console.log('[Rating] initRatingTimer called');
    firebase.auth().onAuthStateChanged((user) => {
      console.log('[Rating] Auth state changed, user:', user ? user.uid : 'null');
      if (!user) {
        clearSessionStart();
        return;
      }
      
      if (hasRatedBefore()) {
        console.log('[Rating] Already rated before');
        return;
      }

      let sessionStart = getSessionStart();
      if (!sessionStart) {
        setSessionStart();
        sessionStart = Date.now();
      }

      const elapsed = Date.now() - sessionStart;
      const remaining = RATING_DELAY - elapsed;

      console.log('[Rating] Elapsed:', elapsed, 'Remaining:', remaining);

      if (remaining <= 0) {
        console.log('[Rating] Showing immediately');
        showRatingPopup();
      } else {
        console.log('[Rating] Will show in', remaining, 'ms');
        setTimeout(showRatingPopup, remaining);
      }
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initRatingTimer);
  } else {
    initRatingTimer();
  }
})();

// ============== REAL-TIME STATS ==============
(function() {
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
      firebase.database().ref('users').once('value').then(function(userSnap) {
        var users = userSnap.val() || {};
        var m = Object.keys(users).length;
        var c = Object.keys(users).reduce(function(total, id) {
          return total + ((users[id].role || '').toString().toLowerCase() === 'entreprise' ? 1 : 0);
        }, 0);
        updateAllStats(m, c, satisfaction);
      });
    });
  }
})();
</script>
</body>
</html>
