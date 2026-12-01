// ============== VEILLE DU MARCHÉ ==============
// Module de veille : analyse les offres (Firebase /jobs) et le profil du
// chercheur d'emploi (Firebase /users/{uid}) pour produire une veille marché.

(function () {
  "use strict";

  const DAY = 24 * 60 * 60 * 1000;
  const DEFAULT_PERIOD = 30;

  let period = DEFAULT_PERIOD;
  let jobs = [];
  let profile = null;

  // ============== SECTEURS ==============
  // Les offres n'ont pas de champ "secteur" : on le déduit des mots-clés
  // présents dans l'intitulé, les compétences et la description.
  const SECTORS = [
    {
      name: "Numérique & IT",
      keys: ["informatique", "logiciel", "web", "front-end", "frontend", "back-end", "backend", "fullstack", "full stack", "développeur", "developpeur", "devops", "data", "analyste", "cyber", "sécurité informatique", "reseau", "réseau", "cloud", "intelligence artificielle", "machine learning", "mobile", "sap", "erp", "java", "python", "react", "node", "php", "sql", "scrum", "agile", "ux", "ui", "product owner"]
    },
    {
      name: "Hôtellerie & Restauration",
      keys: ["hôtel", "hotel", "restaurant", "cuisinier", "serveur", "serveuse", "barman", "plongeur", "traiteur", "hôtelier", "chef de cuisine"]
    },
    {
      name: "Santé & Social",
      keys: ["santé", "sante", "infirmier", "infirmière", "médecin", "medecin", "clinique", "hôpital", "hopital", "pharmacie", "kinésithérapeute", "radiologue", "biologiste", "aide-soignant", "psychologue", "dentiste"]
    },
    {
      name: "BTP & Immobilier",
      keys: ["bâtiment", "batiment", "btp", "travaux publics", "maçon", "macon", "charpentier", "plombier", "carreleur", "génie civil", "immobilier", "agent immobilier", "architecte", "électricien bâtiment"]
    },
    {
      name: "Transport & Logistique",
      keys: ["logistique", "transport", "chauffeur", "livreur", "supply chain", "entrepôt", "entrepot", "douane", "magasinier", "expédit", "dispatcheur"]
    },
    {
      name: "Juridique & Conformité",
      keys: ["juriste", "avocat", "droit", "compliance", "conformité", "rgpd", "juridique", "notaire", "greffe", "audit social"]
    },
    {
      name: "Finance & Comptabilité",
      keys: ["comptable", "comptabilité", "finance", "audit", "fiscal", "banque", "assurance", "contrôleur de gestion", "trésorerie", "paie", "expert-comptable", "financier"]
    },
    {
      name: "Ressources Humaines & Recrutement",
      keys: ["recrutement", "recruteur", "ressources humaines", "talent", "sourcing", "chargé de recrutement", "charge de recrutement"]
    },
    {
      name: "Marketing & Communication",
      keys: ["marketing", "communication", "publicité", "seo", "sea", "google ads", "social media", "community manager", "branding", "graphiste", "content", "influenceur", "produit"]
    },
    {
      name: "Ingénierie & Production",
      keys: ["ingénieur", "ingenieur", "maintenance", "technicien", "mécanique", "mecanique", "électricité", "electricite", "qualité", "production", "industrie", "automatisme", "planification", "usine"]
    },
    {
      name: "Éducation & Formation",
      keys: ["professeur", "enseignant", "formateur", "éducation", "education", "pédagogie", "pedagogie", "école", "ecole", "université", "tutorat", "counselor", "surveillant scolaire"]
    },
    {
      name: "Agroalimentaire & Agriculture",
      keys: ["agroalimentaire", "agriculture", "agricole", "laitier", "bovin", "vigne", "industries alimentaires", "haccp", "quality control"]
    },
    {
      name: "Textile & Mode",
      keys: ["textile", "mode", "couture", "styliste", "confection", "tisseur", "tailleur"]
    },
    {
      name: "Sécurité & Défense",
      keys: ["sécurité", "securite", "agent de sécurité", "gardien", "surveillant", "pompier", "incendie", "militaire", "sûreté"]
    },
    {
      name: "Arts & Culture",
      keys: ["photographe", "musicien", "acteur", "artiste", "vidéaste", "monteur", "journaliste", "rédaction", "designer", "création artistique"]
    },
    {
      name: "Commerce & Vente",
      keys: ["commercial", "vente", "vendeur", "account manager", "sales", "relation client", "retail", "magasin", "téléspectation", "prospection"]
    }
  ];

  const CONTRACT_DEFAULT = "Non précisé";

  // ============== UTILITAIRES ==============
  function esc(text) {
    if (text === null || text === undefined) return "";
    return String(text).replace(/[&<>"']/g, (m) => ({
      "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#039;"
    }[m]));
  }

  function norm(text) {
    return (text === null || text === undefined ? "" : String(text)).toLowerCase().trim();
  }

  function normKey(text) {
    return norm(text).replace(/\s+/g, " ");
  }

  function toArray(value) {
    if (!value) return [];
    if (Array.isArray(value)) return value;
    if (typeof value === "object") return Object.values(value);
    return [value];
  }

  function jobSkills(job) {
    const raw = job && job.skills ? job.skills : "";
    if (Array.isArray(raw)) return raw.map(norm).filter(Boolean);
    return String(raw).split(",").map(norm).filter(Boolean);
  }

  function jobTimestamp(job) {
    const ts = job && (job.createdAt || job.postedAt || job.datePosted || job.updatedAt);
    const n = Number(ts);
    return Number.isFinite(n) && n > 0 ? n : 0;
  }

  function jobTitle(job) {
    return (job && (job.title || job.poste || job.intitule || job.role)) || "";
  }

  function jobDateText(ts) {
    if (!ts) return "Date inconnue";
    const days = Math.floor((Date.now() - ts) / DAY);
    if (days <= 0) return "Aujourd'hui";
    if (days === 1) return "Hier";
    if (days < 7) return days + " jours";
    if (days < 31) return Math.floor(days / 7) + " sem.";
    return Math.floor(days / 30) + " mois";
  }

  function jobLogo(job, index) {
    if (job && job.logo) return job.logo;
    return null;
  }

  function fallbackLogo(index) {
    return "/image/" + ((index % 4) + 1) + ".png";
  }

  function companyInitials(name) {
    if (!name) return "?";
    const parts = name.trim().split(/\s+/);
    if (parts.length === 1) return parts[0].charAt(0).toUpperCase();
    return (parts[0].charAt(0) + parts[parts.length - 1].charAt(0)).toUpperCase();
  }

  function emptyState(text, ctaHref, ctaLabel) {
    const cta = ctaHref
      ? '<a class="vl-cta" href="' + ctaHref + '">' + esc(ctaLabel) + "</a>"
      : "";
    return '<div class="vl-empty">' + esc(text) + cta + "</div>";
  }

  function detectSector(job) {
    const hay = norm([jobTitle(job), jobSkills(job).join(" "), (job && job.description) || ""].join(" "));
    for (let i = 0; i < SECTORS.length; i++) {
      const keys = SECTORS[i].keys;
      for (let k = 0; k < keys.length; k++) {
        if (hay.indexOf(keys[k]) !== -1) return SECTORS[i].name;
      }
    }
    return "Autres secteurs";
  }

  function growthInfo(current, previous) {
    if (!previous) {
      return { pct: current > 0 ? 100 : 0, cls: current > 0 ? "vl-delta-up" : "vl-delta-flat", label: current > 0 ? "Nouveau" : "—" };
    }
    const pct = Math.round(((current - previous) / previous) * 100);
    if (pct > 5) return { pct: pct, cls: "vl-delta-up", label: "+" + pct + "%" };
    if (pct < -5) return { pct: pct, cls: "vl-delta-down", label: pct + "%" };
    return { pct: 0, cls: "vl-delta-flat", label: "Stable" };
  }

  function bump(map, key) {
    if (!key) return;
    map[key] = (map[key] || 0) + 1;
  }

  // ============== CHARGEMENT ==============
  function loadJobs() {
    return firebase.database().ref("jobs").once("value").then(function (snapshot) {
      const data = snapshot.val() || {};
      jobs = Object.keys(data).map(function (id) {
        return Object.assign({ id: id }, data[id]);
      });
      return jobs;
    });
  }

  function loadProfile(uid) {
    return firebase.database().ref("users/" + uid).once("value").then(function (snapshot) {
      profile = snapshot.val() || {};
      return profile;
    });
  }

  // ============== PROFIL ==============
  function profileSkills() {
    if (!profile) return [];
    const out = [];
    toArray(profile.skills).forEach(function (s) {
      const name = norm(typeof s === "string" ? s : (s && (s.name || s.label || s.title)) || "");
      if (name) out.push(name);
    });
    return out;
  }

  function profileText() {
    if (!profile) return "";
    const parts = [profile.jobTitle, profile.title, profile.about, profile.summary];
    toArray(profile.experiences).forEach(function (e) {
      if (e && typeof e === "object") parts.push(e.title, e.position, e.company, e.description);
    });
    toArray(profile.formations).forEach(function (f) {
      if (f && typeof f === "object") parts.push(f.diploma, f.school, f.description);
    });
    toArray(profile.certifications).forEach(function (c) {
      if (c && typeof c === "object") parts.push(c.title, c.issuer);
    });
    toArray(profile.preferences).forEach(function (p) {
      if (p && typeof p === "object") parts.push(p.title, p.sector, p.jobTitle);
      else parts.push(p);
    });
    return norm(parts.filter(Boolean).join(" "));
  }

  function matchesSkill(a, b) {
    if (!a || !b) return false;
    return a === b || a.indexOf(b) !== -1 || b.indexOf(a) !== -1;
  }

  function jobMatchScore(job) {
    const mine = profileSkills();
    const required = jobSkills(job);
    if (!required.length) return 0;
    let matched = 0;
    required.forEach(function (req) {
      if (mine.some(function (m) { return matchesSkill(m, req); })) matched++;
    });
    return Math.round((matched / required.length) * 100);
  }

  // ============== CALCUL DE LA VEILLE ==============
  function computeVeille() {
    const now = Date.now();
    const curStart = now - period * DAY;
    const prevStart = now - period * 2 * DAY;

    const cur = { met: {}, metPrev: {}, skill: {}, skillPrev: {}, sector: {}, sectorPrev: {}, contract: {}, company: {}, location: {} };
    let curCount = 0;
    let prevCount = 0;
    let newLast7 = 0;
    const recentJobs = [];

    jobs.forEach(function (job) {
      const ts = jobTimestamp(job);
      // Sans date de publication, l'offre est considérée comme récente.
      const isCur = ts === 0 || ts >= curStart;
      const isPrev = ts > 0 && ts >= prevStart && ts < curStart;

      if (isCur) {
        curCount++;
        if (ts > 0 && ts >= now - 7 * DAY) newLast7++;
        bump(cur.met, normKey(jobTitle(job)) || "Poste non précisé");
        jobSkills(job).forEach(function (s) { bump(cur.skill, s); });
        bump(cur.sector, detectSector(job));
        bump(cur.contract, job.contractType || CONTRACT_DEFAULT);
        bump(cur.company, job.company || "Entreprise inconnue");
        bump(cur.location, job.location || "Non précisé");
        recentJobs.push(Object.assign({ ts: ts }, job));
      } else if (isPrev) {
        prevCount++;
        bump(cur.metPrev, normKey(jobTitle(job)) || "Poste non précisé");
        jobSkills(job).forEach(function (s) { bump(cur.skillPrev, s); });
        bump(cur.sectorPrev, detectSector(job));
      }
    });

    recentJobs.sort(function (a, b) {
      if (b.ts && a.ts && b.ts !== a.ts) return b.ts - a.ts;
      return normKey(jobTitle(a)).localeCompare(normKey(jobTitle(b)));
    });

    const metiers = Object.keys(cur.met).map(function (k) {
      return { label: k, cur: cur.met[k], prev: cur.metPrev[k] || 0 };
    }).sort(function (a, b) {
      if (b.cur !== a.cur) return b.cur - a.cur;
      return b.prev - a.prev;
    });

    const competences = Object.keys(cur.skill).map(function (k) {
      return { label: k, cur: cur.skill[k], prev: cur.skillPrev[k] || 0 };
    }).sort(function (a, b) {
      if (b.cur !== a.cur) return b.cur - a.cur;
      return b.prev - a.prev;
    });

    const secteurs = Object.keys(cur.sector).map(function (k) {
      return { label: k, cur: cur.sector[k], prev: cur.sectorPrev[k] || 0 };
    });

    return {
      curCount: curCount,
      prevCount: prevCount,
      newLast7: newLast7,
      metiers: metiers,
      competences: competences,
      secteurs: secteurs,
      contract: cur.contract,
      company: cur.company,
      location: cur.location,
      recentJobs: recentJobs
    };
  }

  // ============== RENDU ==============
  function renderKpis(v) {
    const box = document.getElementById("veilleKpis");
    if (!box) return;

    const volume = growthInfo(v.curCount, v.prevCount);
    const topMetier = v.metiers[0];
    const topMetierGrowth = topMetier ? growthInfo(topMetier.cur, topMetier.prev) : null;
    const topComp = v.competences[0];
    const enCroissance = v.secteurs.filter(function (s) { return growthInfo(s.cur, s.prev).pct > 5; }).length;

    box.innerHTML = [
      kpi("Offres analysées", String(v.curCount), "sur " + period + " jours", volume.label, volume.cls),
      kpi("Nouvelles offres", String(v.newLast7), "publiées ces 7 derniers jours", "", ""),
      kpi("Métier le plus recherché", topMetier ? titleCase(topMetier.label) : "—", topMetier ? topMetier.cur + " offre(s)" : "", topMetierGrowth ? topMetierGrowth.label : "", topMetierGrowth ? topMetierGrowth.cls : ""),
      kpi("Compétence la plus demandée", topComp ? titleCase(topComp.label) : "—", topComp ? topComp.cur + " offre(s)" : "", "", ""),
      kpi("Secteurs en croissance", String(enCroissance), "secteurs en hausse", "", "")
    ].join("");
  }

  function kpi(label, value, sub, delta, deltaCls) {
    return '<div class="vl-kpi">' +
      '<div class="vl-kpi-label">' + esc(label) + "</div>" +
      '<div class="vl-kpi-value">' + esc(value) + "</div>" +
      '<div class="vl-kpi-sub">' + esc(sub) + "</div>" +
      (delta ? '<div class="vl-kpi-delta ' + deltaCls + '">' + esc(delta) + "</div>" : "") +
      "</div>";
  }

  function renderBars(targetId, rows, options) {
    const box = document.getElementById(targetId);
    if (!box) return;
    const opts = options || {};
    const limit = opts.limit || 8;

    if (!rows.length) {
      box.innerHTML = emptyState(opts.emptyText || "Aucune donnée sur la période.", opts.ctaHref, opts.ctaLabel);
      return;
    }

    const max = Math.max.apply(null, rows.map(function (r) { return r.cur; })) || 1;
    box.innerHTML = rows.slice(0, limit).map(function (row, i) {
      const g = growthInfo(row.cur, row.prev);
      const width = Math.max(4, Math.round((row.cur / max) * 100));
      return '<div class="vl-row">' +
        '<div class="vl-row-rank">' + (i + 1) + "</div>" +
        '<div class="vl-row-main">' +
          '<div class="vl-row-top">' +
            '<span class="vl-row-title">' + esc(opts.format ? opts.format(row) : titleCase(row.label)) + "</span>" +
            '<span class="vl-row-value">' + row.cur + (opts.unit || "") + "</span>" +
          "</div>" +
          '<div class="vl-bar"><div class="vl-bar-fill' + (g.pct < 0 ? " down" : "") + '" style="width:' + width + '%"></div></div>' +
        "</div>" +
        '<div class="vl-delta ' + g.cls + '">' + esc(g.label) + "</div>" +
        "</div>";
    }).join("");
  }

  function renderSkills(targetId, rows, opts) {
    const box = document.getElementById(targetId);
    if (!box) return;
    const o = opts || {};
    const limit = o.limit || 12;

    if (!rows.length) {
      box.innerHTML = emptyState(o.emptyText || "Aucune compétence détectée sur la période.", "/oppotunite", "Explorer les offres");
      return;
    }

    const max = Math.max.apply(null, rows.map(function (r) { return r.cur; })) || 1;
    box.innerHTML = rows.slice(0, limit).map(function (row, i) {
      const g = growthInfo(row.cur, row.prev);
      const cls = o.stateOf ? o.stateOf(row.label) : "";
      const width = Math.max(4, Math.round((row.cur / max) * 100));
      const haveCls = cls === "have" ? " have" : "";
      const missCls = cls === "miss" ? " miss" : "";
      return '<div class="vl-row' + haveCls + missCls + '">' +
        '<div class="vl-row-rank">' + (i + 1) + '</div>' +
        '<div class="vl-row-main">' +
          '<div class="vl-row-top">' +
            '<span class="vl-row-title">' + esc(titleCase(row.label)) + '</span>' +
            '<span class="vl-row-value">' + row.cur + (row.cur > 1 ? ' offres' : ' offre') + '</span>' +
          '</div>' +
          '<div class="vl-bar"><div class="vl-bar-fill' + (g.pct < 0 ? ' down' : '') + '" style="width:' + width + '%"></div></div>' +
        '</div>' +
        '<div class="vl-delta ' + g.cls + '">' + esc(g.label) + '</div>' +
        '</div>';
    }).join("");
  }

  function renderJobs(targetId, list, emptyText, options) {
    const box = document.getElementById(targetId);
    if (!box) return;
    const opts = options || {};
    const limit = opts.limit || 4;
    const showViewMore = opts.showViewMore !== false;
    const viewMoreHref = opts.viewMoreHref || "/oppotunite";
    const viewMoreText = opts.viewMoreText || "Voir plus d'offres";

    if (!list.length) {
      box.innerHTML = emptyState(emptyText, viewMoreHref, "Explorer les offres");
      return;
    }

    const displayJobs = list.slice(0, limit);
    const hasMore = list.length > limit;

    let html = displayJobs.map(function (job, i) {
      const title = jobTitle(job) || "Poste non précisé";
      const company = job.company || "Entreprise inconnue";
      const location = job.location || "Lieu non précisé";
      const contract = job.contractType || "";
      const match = jobMatchScore(job);
      const logo = jobLogo(job, i);
      const initials = companyInitials(company);
      const when = jobDateText(job.ts || jobTimestamp(job));
      const isNew = job.ts && job.ts > Date.now() - 7 * DAY;
      const logoHtml = logo
        ? '<img class="vl-job-logo" src="' + esc(logo) + '" alt="" onerror="this.onerror=null;this.style.display=\'none\';this.nextElementSibling.style.display=\'flex\';">'
        : '';
      const placeholderHtml = logo
        ? '<div class="vl-job-logo-placeholder" style="display:none;">' + esc(initials) + '</div>'
        : '<div class="vl-job-logo-placeholder">' + esc(initials) + '</div>';
      return '<a class="vl-job" href="/oppotunite">' +
        '<div class="vl-job-logo-wrapper">' + logoHtml + placeholderHtml + '</div>' +
        '<div class="vl-job-main">' +
          '<div class="vl-job-header">' +
            '<h3 class="vl-job-title">' + esc(title) + '</h3>' +
            (isNew ? '<span class="vl-job-badge new">Nouveau</span>' : '') +
          '</div>' +
          '<div class="vl-job-meta">' +
            '<span class="vl-job-meta-item vl-job-company"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 21H2"/><path d="M6 21V5a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v16"/><path d="M6 9h12"/></svg>' + esc(company) + '</span>' +
            '<span class="vl-job-meta-item vl-job-location"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="10" r="3"/><path d="M12 21.7C17 21.7 21 18 21 13c0-5-4-7-9-7-5 0-9 2-9 7 0 5 4 8.7 9 8.7z"/></svg>' + esc(location) + '</span>' +
            (contract ? '<span class="vl-job-contract">' + esc(contract) + '</span>' : '') +
          '</div>' +
          '<div class="vl-job-footer">' +
            '<span class="vl-job-date">' + esc(when) + '</span>' +
            (match > 0 ? '<span class="vl-job-match">' + match + '% match</span>' : '') +
          '</div>' +
        '</div>' +
        '</a>';
    }).join("");

    if (showViewMore && hasMore) {
      html += '<a class="vl-view-more" href="' + esc(viewMoreHref) + '">' +
        '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>' +
        '<span>' + esc(viewMoreText) + ' (' + (list.length - limit) + ')</span>' +
        '</a>';
    }

    box.innerHTML = html;
  }

  function renderTrends(v) {
    const box = document.getElementById("tendances");
    if (!box) return;

    const volume = growthInfo(v.curCount, v.prevCount);
    const items = [];

    items.push(trend(
      volume.pct > 0 ? "\u{1F4C8}" : volume.pct < 0 ? "\u{1F4C9}" : "\u{1F4CA}",
      volume.pct > 0 ? "green" : volume.pct < 0 ? "red" : "",
      volume.pct > 0
        ? "Le volume d'offres a progressé de <strong>" + volume.pct + "%</strong> par rapport aux " + period + " jours précédents."
        : volume.pct < 0
          ? "Le volume d'offres a reculé de <strong>" + Math.abs(volume.pct) + "%</strong> par rapport aux " + period + " jours précédents."
          : "Le volume d'offres est <strong>stable</strong> par rapport aux " + period + " jours précédents."
    ));

    const contractEntries = Object.keys(v.contract || {}).filter(function (k) { return k !== CONTRACT_DEFAULT; });
    const topContract = contractEntries.length
      ? { key: contractEntries.sort(function (a, b) { return v.contract[b] - v.contract[a]; })[0], value: 0 }
      : null;
    if (topContract) topContract.value = v.contract[topContract.key];
    if (topContract) {
      const pct = Math.round((topContract.value / (v.curCount || 1)) * 100);
      items.push(trend("\u{1F4CB}", "", "Le type de contrat dominant est <strong>" + esc(topContract.key) + "</strong> (" + pct + "% des offres de la période)."));
    }

    const remoteLocations = Object.keys(v.location || {}).filter(function (k) {
      return /remote|t.l.travail/i.test(k);
    });
    const remote = remoteLocations.reduce(function (sum, k) { return sum + v.location[k]; }, 0) + (v.contract.Remote || 0);
    items.push(trend("\u{1F3E0}", remote > 0 ? "green" : "orange",
      remote > 0
        ? "Le télétravail est proposé sur <strong>" + remote + "</strong> offre(s) (" + Math.round((remote / (v.curCount || 1)) * 100) + "% des offres)."
        : "Aucune offre en <strong>télétravail</strong> n'a été publiée sur la période."));

    const topCompany = topOf(v.company);
    if (topCompany) {
      items.push(trend("\u{1F3E2}", "", "<strong>" + esc(topCompany.key) + "</strong> est l'entreprise qui recrute le plus (" + topCompany.value + " offre(s))."));
    }

    const topLocation = topOf(v.location);
    if (topLocation) {
      items.push(trend("\u{1F4CD}", "", "Le principal bassin de recrutement est <strong>" + esc(topLocation.key) + "</strong> (" + topLocation.value + " offre(s))."));
    }

    const dynamicMetier = mostDynamic(v.metiers);
    if (dynamicMetier) {
      items.push(trend("\u{1F680}", "green", "Le métier le plus dynamique est <strong>" + esc(titleCase(dynamicMetier.label)) + "</strong> (" + esc(growthInfo(dynamicMetier.cur, dynamicMetier.prev).label) + ", " + dynamicMetier.cur + " offre(s))."));
    }

    const risingSkill = mostDynamic(v.competences);
    if (risingSkill) {
      items.push(trend("\u{1F4A1}", "green", "La compétence en plus forte progression est <strong>" + esc(titleCase(risingSkill.label)) + "</strong> (" + esc(growthInfo(risingSkill.cur, risingSkill.prev).label) + ")."));
    }

    const growingSector = mostDynamic(v.secteurs);
    if (growingSector) {
      items.push(trend("\u{1F4C9}", "green", "Le secteur qui se développe le plus est <strong>" + esc(growingSector.label) + "</strong> (" + esc(growthInfo(growingSector.cur, growingSector.prev).label) + ")."));
    }

    if (!items.length) {
      items.push(trend("\u{2139}", "orange", "Pas assez de données pour établir des tendances sur la période."));
    }

    box.innerHTML = items.join("");
  }

  function trend(icon, color, text) {
    return '<div class="vl-trend">' +
      '<div class="vl-trend-icon ' + color + '">' + icon + "</div>" +
      '<div class="vl-trend-text">' + text + "</div>" +
      "</div>";
  }

  function renderPersonnalise(v) {
    const mine = profileSkills();
    const text = profileText();

    const manquantes = v.competences.filter(function (c) {
      return !mine.some(function (m) { return matchesSkill(m, c.label); });
    });

    renderSkills("skillsAApprendre", manquantes, {
      limit: 10,
      stateOf: function () { return "miss"; },
      emptyText: mine.length ? "Tes compétences couvrent les besoins du moment." : "Ajoute tes compétences dans ton profil pour recevoir des recommandations précises.",
    });

    const mySectors = [];
    SECTORS.forEach(function (sector) {
      let hits = 0;
      sector.keys.forEach(function (k) { if (text.indexOf(k) !== -1) hits++; });
      if (!hits) return;
      const count = v.secteurs.filter(function (s) { return s.label === sector.name; })[0];
      mySectors.push({ label: sector.name, cur: count ? count.cur : 0, prev: count ? count.prev : 0 });
    });
    mySectors.sort(function (a, b) { return b.cur - a.cur; });

    renderBars("secteursProfil", mySectors, {
      limit: 6,
      emptyText: mine.length ? "Aucun secteur ne correspond encore à ton profil." : "Complète ton profil pour savoir quels secteurs te correspondent.",
      ctaHref: "/profil",
      ctaLabel: "Compléter mon profil"
    });

    const matching = jobs.map(function (job) {
      return { job: job, score: jobMatchScore(job) };
    }).filter(function (r) { return r.score >= 30; })
      .sort(function (a, b) { return b.score - a.score; })
      .slice(0, 6)
      .map(function (r) { return r.job; });

    renderJobs("offresProfil", matching, "Aucune offre ne correspond fortement à ton profil pour le moment. Enrichis ton profil ou suis les compétences en forte demande.", { limit: 4 });

    const sub = document.getElementById("veillePersoSub");
    if (sub) {
      sub.textContent = mine.length
        ? mine.length + " compétence(s) dans ton profil · " + v.competences.length + " compétence(s) analysées sur la période"
        : "Aucune compétence dans ton profil : les recommandations se basent sur tes expériences";
    }
  }

  function titleCase(text) {
    return String(text || "").replace(/(^|[\s\-('])([a-zà-ÿ])/gi, function (m, sep, letter) {
      return sep + letter.toUpperCase();
    });
  }

  function topOf(map) {
    const keys = Object.keys(map || {});
    if (!keys.length) return null;
    keys.sort(function (a, b) { return map[b] - map[a]; });
    return { key: keys[0], value: map[keys[0]] };
  }

  function mostDynamic(rows) {
    let best = null;
    rows.forEach(function (r) {
      if (r.cur < 2) return;
      const g = growthInfo(r.cur, r.prev);
      if (!best || g.pct > growthInfo(best.cur, best.prev).pct) best = r;
    });
    return best;
  }

  // ============== ORCHESTRATION ==============
  function renderAll() {
    const v = computeVeille();
    lastVeilData = v;

    renderKpis(v);
    renderBars("topMetiers", v.metiers, { limit: 3, ctaHref: "/oppotunite", ctaLabel: "Explorer les offres" });
    renderSkills("topCompetences", v.competences, {
      limit: 6,
      stateOf: function (label) {
        const mine = profileSkills();
        return mine.some(function (m) { return matchesSkill(m, label); }) ? "have" : "";
      }
    });

    const sorted = v.secteurs.slice().sort(function (a, b) {
      return growthInfo(b.cur, b.prev).pct - growthInfo(a.cur, a.prev).pct;
    });
    const hausse = sorted.filter(function (s) { return growthInfo(s.cur, s.prev).pct > 5; });
    const baisse = sorted.slice().reverse().filter(function (s) { return growthInfo(s.cur, s.prev).pct < -5; });

    renderBars("secteursHausse", hausse, { limit: 3, emptyText: "Aucun secteur en forte croissance sur la période." });
    renderBars("secteursBaisse", baisse, { limit: 3, emptyText: "Aucun secteur en net recul sur la période." });

    renderJobs("nouvellesOffres", v.recentJobs, "Aucune nouvelle offre sur la période sélectionnée.", { limit: 4 });
    renderTrends(v);
    renderPersonnalise(v);

    const status = document.getElementById("veilleStatus");
    if (status) {
      status.classList.remove("error", "loading");
      status.textContent = "Dernière analyse : " + new Date().toLocaleString("fr-FR") +
        " · " + v.curCount + " offre(s) analysée(s) sur " + period + " jours";
    }
  }

  function showError(message) {
    const status = document.getElementById("veilleStatus");
    if (status) {
      status.classList.remove("loading");
      status.classList.add("error");
      status.textContent = message;
    }
    ["veilleKpis", "topMetiers", "topCompetences", "secteursHausse", "secteursBaisse", "nouvellesOffres", "tendances", "skillsAApprendre", "secteursProfil", "offresProfil"].forEach(function (id) {
      const el = document.getElementById(id);
      if (el) el.innerHTML = emptyState(message);
    });
  }

  function showAuthRequired() {
    showError("Connecte-toi pour accéder à la veille du marché personnalisée.");
    const kpis = document.getElementById("veilleKpis");
    if (kpis) kpis.innerHTML = '<a class="vl-cta" href="/">Se connecter</a>';
  }

  let loading = false;
  function load() {
    if (loading) return;
    const user = firebase.auth().currentUser;
    if (!user) {
      showAuthRequired();
      return;
    }
    loading = true;

    const btn = document.getElementById("veilleRefresh");
    if (btn) btn.disabled = true;
    const status = document.getElementById("veilleStatus");
    if (status) {
      status.classList.remove("error");
      status.classList.add("loading");
      status.textContent = "Analyse des offres en cours...";
    }

    // Show skeleton loaders
    showSkeletons();

    Promise.all([loadJobs(), loadProfile(user.uid)])
      .then(function () { 
        renderAll(); 
        closeSidebar();
      })
      .catch(function (err) {
        console.error("[VEILLE] erreur de chargement:", err);
        showError("Impossible d'analyser les offres pour le moment : " + (err && err.message ? err.message : "erreur inconnue"));
      })
      .then(function () {
        loading = false;
        const b = document.getElementById("veilleRefresh");
        if (b) b.disabled = false;
      });
  }

  function showSkeletons() {
    const skeletonKpi = '<div class="vl-kpi vl-skeleton-card"><div class="vl-skeleton-title"></div><div class="vl-skeleton vl-skeleton-kpi" style="height:36px;"></div><div class="vl-skeleton-text short"></div></div>';
    const kpis = document.getElementById("veilleKpis");
    if (kpis) kpis.innerHTML = skeletonKpi.repeat(6);

    const skeletonBar = '<div class="vl-row"><div class="vl-skeleton" style="width:28px;height:24px;border-radius:8px;"></div><div class="vl-row-main"><div class="vl-skeleton-text medium"></div><div class="vl-skeleton-bar"></div></div><div class="vl-skeleton" style="width:68px;height:20px;border-radius:6px;"></div></div>';
    ["topMetiers", "topCompetences", "secteursHausse", "secteursBaisse", "secteursProfil"].forEach(function(id) {
      const el = document.getElementById(id);
      if (el) el.innerHTML = skeletonBar.repeat(6);
    });

    const skeletonSkill = '<span class="vl-skeleton vl-skeleton-skill"></span>';
    const skills = document.getElementById("topCompetences");
    if (skills) skills.innerHTML = skeletonSkill.repeat(12);

    const skeletonJob = '<div class="vl-job-skeleton"><div class="vl-skeleton vl-skeleton-logo-wrapper"></div><div class="vl-job-main"><div class="vl-skeleton vl-skeleton-title"></div><div class="vl-skeleton vl-skeleton-meta"></div><div class="vl-skeleton vl-skeleton-meta short"></div><div class="vl-skeleton vl-skeleton-footer"></div></div></div>';
    ["nouvellesOffres", "offresProfil"].forEach(function(id) {
      const el = document.getElementById(id);
      if (el) el.innerHTML = skeletonJob.repeat(5);
    });

    const skeletonTrend = '<div class="vl-skeleton vl-skeleton-trend"></div>';
    const trends = document.getElementById("tendances");
    if (trends) trends.innerHTML = skeletonTrend.repeat(6);

    const skillsAApprendre = document.getElementById("skillsAApprendre");
    if (skillsAApprendre) skillsAApprendre.innerHTML = skeletonSkill.repeat(8);
  }

  // ============== SIDEBAR PANEL ==============
  const sidebar = document.getElementById("vlSidebar");
  const sidebarOverlay = document.getElementById("vlSidebarOverlay");
  const sidebarClose = document.getElementById("vlSidebarClose");
  const sidebarContent = document.getElementById("vlSidebarContent");
  const sidebarTitle = document.getElementById("sidebarTitle");
  const mainContent = document.querySelector(".vl-main");

  let lastVeilData = null;

  function openSidebar(panelType) {
    if (!lastVeilData) return;
    renderSidebarPanel(panelType, lastVeilData);
    sidebar.classList.add("open");
    sidebarOverlay.classList.add("open");
    mainContent.classList.add("sidebar-open");
    sidebar.setAttribute("aria-hidden", "false");
    sidebarOverlay.setAttribute("aria-hidden", "false");
    document.body.style.overflow = "hidden";
  }

  function closeSidebar() {
    sidebar.classList.remove("open");
    sidebarOverlay.classList.remove("open");
    mainContent.classList.remove("sidebar-open");
    sidebar.setAttribute("aria-hidden", "true");
    sidebarOverlay.setAttribute("aria-hidden", "true");
    document.body.style.overflow = "";
  }

  function renderSidebarPanel(panelType, v) {
    let html = "";
    let title = "";

    switch (panelType) {
      case "metiers":
        title = "Métiers qui recrutent le plus";
        html = renderDetailBars(v.metiers, { limit: 15, emptyText: "Aucun métier détecté sur la période." });
        break;
      case "competences":
        title = "Compétences les plus demandées";
        html = renderDetailSkills(v.competences, {
          limit: 20,
          stateOf: function (label) {
            const mine = profileSkills();
            return mine.some(function (m) { return matchesSkill(m, label); }) ? "have" : "";
          },
          emptyText: "Aucune compétence détectée sur la période."
        });
        break;
      case "secteursHausse":
        title = "Secteurs en croissance";
        const sortedH = v.secteurs.slice().sort(function (a, b) {
          return growthInfo(b.cur, b.prev).pct - growthInfo(a.cur, a.prev).pct;
        });
        const hausse = sortedH.filter(function (s) { return growthInfo(s.cur, s.prev).pct > 5; });
        html = renderDetailBars(hausse, { limit: 12, emptyText: "Aucun secteur en forte croissance sur la période." });
        break;
      case "secteursBaisse":
        title = "Secteurs en recul";
        const sortedB = v.secteurs.slice().sort(function (a, b) {
          return growthInfo(a.cur, a.prev).pct - growthInfo(b.cur, b.prev).pct;
        });
        const baisse = sortedB.filter(function (s) { return growthInfo(s.cur, s.prev).pct < -5; });
        html = renderDetailBars(baisse, { limit: 12, emptyText: "Aucun secteur en net recul sur la période." });
        break;
    }

    sidebarTitle.textContent = title;
    sidebarContent.innerHTML = html || '<div class="vl-detail-empty">Aucune donnée disponible pour cette période.</div>';
  }

  function renderDetailBars(rows, opts) {
    const o = opts || {};
    const limit = o.limit || 12;
    if (!rows.length) return '<div class="vl-detail-empty">' + esc(o.emptyText || "Aucune donnée.") + "</div>";

    const max = Math.max.apply(null, rows.map(function (r) { return r.cur; })) || 1;
    return '<div class="vl-detail-bars">' + rows.slice(0, limit).map(function (row, i) {
      const g = growthInfo(row.cur, row.prev);
      const width = Math.max(4, Math.round((row.cur / max) * 100));
      return '<div class="vl-row">' +
        '<div class="vl-row-rank">' + (i + 1) + "</div>" +
        '<div class="vl-row-main">' +
          '<div class="vl-row-top">' +
            '<span class="vl-row-title">' + esc(titleCase(row.label)) + "</span>" +
            '<span class="vl-row-value">' + row.cur + (o.unit || "") + "</span>" +
          "</div>" +
          '<div class="vl-bar"><div class="vl-bar-fill' + (g.pct < 0 ? " down" : "") + '" style="width:' + width + '%"></div></div>' +
        "</div>" +
        '<div class="vl-delta ' + g.cls + '">' + esc(g.label) + "</div>" +
        "</div>";
    }).join("") + "</div>";
  }

  function renderDetailSkills(rows, opts) {
    const o = opts || {};
    const limit = o.limit || 15;
    if (!rows.length) return '<div class="vl-detail-empty">' + esc(o.emptyText || "Aucune compétence.") + "</div>";

    return '<div class="vl-detail-skills">' + rows.slice(0, limit).map(function (row) {
      const g = growthInfo(row.cur, row.prev);
      const cls = o.stateOf ? o.stateOf(row.label) : "";
      return '<span class="vl-detail-skill ' + cls + '" title="' + esc(row.cur + " offre(s) — " + g.label) + '">' +
        esc(titleCase(row.label)) +
        '<span class="vl-detail-skill-count">' + row.cur + (row.cur > 1 ? " offres" : " offre") + "</span>" +
        '<span class="vl-detail-delta ' + g.cls + '">' + esc(g.label) + "</span>" +
        "</span>";
    }).join("") + "</div>";
  }

  // Bind sidebar events
  document.querySelectorAll(".vl-clickable").forEach(function (card) {
    card.addEventListener("click", function () {
      openSidebar(card.dataset.panel);
    });
    card.addEventListener("keydown", function (e) {
      if (e.key === "Enter" || e.key === " ") {
        e.preventDefault();
        openSidebar(card.dataset.panel);
      }
    });
  });

  if (sidebarClose) sidebarClose.addEventListener("click", closeSidebar);
  if (sidebarOverlay) sidebarOverlay.addEventListener("click", closeSidebar);

  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape" && sidebar.classList.contains("open")) closeSidebar();
  });

  function bindEvents() {
    const switcher = document.getElementById("periodSwitch");
    if (switcher) {
      switcher.querySelectorAll(".vl-period-btn").forEach(function (btn) {
        btn.addEventListener("click", function () {
          switcher.querySelectorAll(".vl-period-btn").forEach(function (b) { b.classList.remove("active"); });
          btn.classList.add("active");
          period = parseInt(btn.dataset.days, 10) || DEFAULT_PERIOD;
          load();
        });
      });
    }

    const refresh = document.getElementById("veilleRefresh");
    if (refresh) refresh.addEventListener("click", load);
  }

  function init() {
    bindEvents();

    if (typeof firebase === "undefined") {
      showError("Module Firebase indisponible : les offres ne peuvent pas être analysées pour le moment.");
      return;
    }

    firebase.auth().onAuthStateChanged(function (user) {
      if (!user) {
        showAuthRequired();
        return;
      }
      load();
    });
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", init);
  } else {
    init();
  }
})();