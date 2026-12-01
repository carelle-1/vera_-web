@extends('layouts.app')
@section('title', 'VERA - Veille du marché')
@section('styles')
<link rel="stylesheet" href="/style_V.css?v={{ time() }}">
@endsection

@section('content')
<div class="vl-wrapper">
  <!-- SIDEBAR PANEL -->
  <aside class="vl-sidebar" id="vlSidebar" aria-hidden="true">
    <div class="vl-sidebar-header">
      <h2 id="sidebarTitle">Détails</h2>
      <button class="vl-sidebar-close" id="vlSidebarClose" aria-label="Fermer">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
      </button>
    </div>
    <div class="vl-sidebar-content" id="vlSidebarContent">
      <div class="vl-sidebar-empty">Cliquez sur une carte pour voir les détails</div>
    </div>
  </aside>

  <!-- OVERLAY FOR MOBILE -->
  <div class="vl-sidebar-overlay" id="vlSidebarOverlay" aria-hidden="true"></div>

  <!-- MAIN CONTENT -->
  <main class="vl-main">
    <div class="vl">

      <!-- EN-TÊTE -->
      <div class="vl-head">
        <div class="vl-head-text">
          <h1>Veille du marché</h1>
          <p>Surveillance des évolutions du monde du travail : métiers qui recrutent, compétences demandées, nouveaux postes, secteurs en tension et tendances de recrutement, calculés à partir des offres et des profils présents dans la base VERA.</p>
        </div>
        <div class="vl-head-actions">
          <div class="vl-period" id="periodSwitch">
            <button class="vl-period-btn" data-days="7" type="button">7 jours</button>
            <button class="vl-period-btn active" data-days="30" type="button">30 jours</button>
            <button class="vl-period-btn" data-days="90" type="button">90 jours</button>
          </div>
          <button class="vl-refresh" id="veilleRefresh" type="button">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 4v6h-6"/><path d="M1 20v-6h6"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/></svg>
            Actualiser
          </button>
        </div>
      </div>

      <div class="vl-status" id="veilleStatus">Analyse des offres en cours...</div>

      <!-- INDICATEURS -->
      <div class="vl-kpis" id="veilleKpis"></div>

      <!-- 4 CARTES CLICABLES SUR UNE LIGNE -->
      <div class="vl-grid vl-grid-4">
        <!-- MÉTIERS QUI RECRUTENT LE PLUS -->
        <section class="vl-card vl-clickable" data-panel="metiers" tabindex="0" role="button" aria-label="Voir détails métiers">
          <div class="vl-card-head">
            <h2>Métiers qui recrutent le plus</h2>
            <span class="vl-card-sub">Postes les plus fréquents sur la période</span>
          </div>
          <div class="vl-list" id="topMetiers"></div>
          <span class="vl-card-click-hint">Cliquer pour détails</span>
        </section>

        <!-- COMPÉTENCES LES PLUS DEMANDÉES -->
        <section class="vl-card vl-clickable" data-panel="competences" tabindex="0" role="button" aria-label="Voir détails compétences">
          <div class="vl-card-head">
            <h2>Compétences les plus demandées</h2>
            <span class="vl-card-sub">Ce que les entreprises recherchent</span>
          </div>
          <div class="vl-skills" id="topCompetences"></div>
          <span class="vl-card-click-hint">Cliquer pour détails</span>
        </section>

        <!-- SECTEURS EN CROISSANCE -->
        <section class="vl-card vl-clickable" data-panel="secteursHausse" tabindex="0" role="button" aria-label="Voir détails secteurs en croissance">
          <div class="vl-card-head">
            <h2>Secteurs qui se développent</h2>
            <span class="vl-badge up">En croissance</span>
          </div>
          <div class="vl-list" id="secteursHausse"></div>
          <span class="vl-card-click-hint">Cliquer pour détails</span>
        </section>

        <!-- SECTEURS EN RECUL -->
        <section class="vl-card vl-clickable" data-panel="secteursBaisse" tabindex="0" role="button" aria-label="Voir détails secteurs en recul">
          <div class="vl-card-head">
            <h2>Secteurs qui diminuent</h2>
            <span class="vl-badge down">En recul</span>
          </div>
          <div class="vl-list" id="secteursBaisse"></div>
          <span class="vl-card-click-hint">Cliquer pour détails</span>
        </section>
      </div>

      <div class="vl-grid">
        <!-- NOUVELLES OFFRES -->
        <section class="vl-card vl-span2">
          <div class="vl-card-head">
            <h2>Nouvelles offres d'emploi</h2>
            <a class="vl-see-all" href="/oppotunite">Voir toutes les offres &#8594;</a>
          </div>
          <div class="vl-jobs" id="nouvellesOffres"></div>
        </section>

        <!-- TENDANCES -->
        <section class="vl-card vl-span2">
          <div class="vl-card-head">
            <h2>Tendances et changements dans les recrutements</h2>
            <span class="vl-card-sub">Comparaison avec la période précédente</span>
          </div>
          <div class="vl-trends" id="tendances"></div>
        </section>

        <!-- PERSONNALISÉ POUR LE PROFIL -->
        <section class="vl-card vl-span2 vl-card-perso">
          <div class="vl-card-head">
            <h2>Veille personnalisée</h2>
            <span class="vl-card-sub" id="veillePersoSub">En lien avec ton profil et les offres disponibles</span>
          </div>

          <div class="vl-perso-grid">
            <div class="vl-perso-col">
              <h3>Compétences en forte demande à ajouter à ton profil</h3>
              <div class="vl-skills inline" id="skillsAApprendre"></div>
            </div>
            <div class="vl-perso-col">
              <h3>Secteurs qui correspondent à ton profil</h3>
              <div class="vl-list" id="secteursProfil"></div>
            </div>
          </div>

          <h3 class="vl-perso-title">Offres en lien avec ton profil</h3>
          <div class="vl-jobs" id="offresProfil"></div>
        </section>

      </div>
    </div>
  </main>
</div>
@endsection

@section('scripts')
<script src="script_V.js?v={{ time() }}"></script>
@endsection