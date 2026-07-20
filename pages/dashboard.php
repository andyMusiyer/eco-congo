<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: connexion.html");
    exit();
}


$user = [
    'id' => $_SESSION['user_id'],
    'nom' => $_SESSION['nom'],
    'prenom' => $_SESSION['prenom'],
    'email' => $_SESSION['email'],
    'numero' => $_SESSION['numero'] ?? 'Non renseigné',
    'updatedAt' => $_SESSION['updatedAt'] ?? 'N/A',
];

?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eco-congo- Gestion des Dechets</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../Styles/dash.css">


</head>
<body>

    <!-- ===== NAVBAR ===== -->
    <nav class="navbar-custom" id="navbar">
        <div class="container-fluid d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <button class="menu-toggle" id="menuToggle" aria-label="Ouvrir le menu">
                    <span></span><span></span><span></span>
                </button>
                <div class="logo-zone">
                   <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-dark" href="#">
                <img src="../assets/logo.svg" alt="Logo" height="60">
                <span class="d-none d-sm-inline fs-4"></span>
            </a>
                    
                </div>
            </div>

            
        </div>
    </nav>

    <!-- ===== SIDEBAR OVERLAY ===== -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- ===== SIDEBAR ===== -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <span class="sidebar-title">Menu</span>
            <button class="close-sidebar" id="closeSidebar" aria-label="Fermer">&times;</button>
        </div>
        <nav class="sidebar-menu">
            <a href="#" class="menu-item active" data-section="danger" onclick="showSection('danger')">
                <span class="menu-icon"><svg viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg></span>
                Signaler Danger
            </a>
            <a href="#" class="menu-item" data-section="map" onclick="showSection('map')">
                <span class="menu-icon"><svg viewBox="0 0 24 24"><polygon points="1 6 1 22 8 18 16 22 23 18 23 2 16 6 8 2 1 6"/><line x1="8" y1="2" x2="8" y2="18"/><line x1="16" y1="6" x2="16" y2="22"/></svg></span>
                Carte de Kinshasa
            </a>
            <a href="#" class="menu-item" data-section="depot" onclick="showSection('depot')">
                <span class="menu-icon"><svg viewBox="0 0 24 24"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg></span>
                Signaler Depot
            </a>
            <a href="#" class="menu-item" data-section="tri" onclick="showSection('tri')">
                <span class="menu-icon"><svg viewBox="0 0 24 24"><path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/></svg></span>
                Reconnaissance Dechets
            </a>
            <a href="#" class="menu-item" data-section="weather" onclick="showSection('weather')">
                <span class="menu-icon"><svg viewBox="0 0 24 24"><path d="M17.5 19c0-3.037-2.463-5.5-5.5-5.5S6.5 15.963 6.5 19"/><circle cx="12" cy="10" r="4"/><path d="M8 19v2m8-2v2"/></svg></span>
                Meteo
            </a>
            <a href="#" class="menu-item" data-section="settings" onclick="showSection('settings')">
                <span class="menu-icon"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg></span>
                Parametres
            </a>
        </nav>
        <div class="sidebar-footer">
            <button class="logout-btn" onclick="handleLogout()">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                Deconnexion
            </button>
        </div>
    </aside>

    <!-- ===== MAIN CONTENT ===== -->
    <main class="main-content">

        <!-- SECTION: Signaler Danger -->
        <section class="page-section active" id="section-danger">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                         <h1> Bonjour <?php echo htmlspecialchars($user['nom']); ?></h1>
                        <div class="eco-card">
                           
                            <br>
                            <h2 class="card-title">
                                <svg viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                                Signaler un Danger
                            </h2>
                            <p class="text-muted mb-4">Signalez un danger environnemental dans votre zone. Votre localisation sera automatiquement envoyee.</p>
                            <form id="dangerForm" class="form-eco">
                                <div class="mb-3">
                                    <label for="dangerType">Type de danger</label>
                                    <select class="form-select" id="dangerType" name="type" required>
                                        <option value="">Selectionnez le type</option>
                                        <option value="decharge_sauvage">Decharge sauvage</option>
                                        <option value="pollution_eau">Pollution de l'eau</option>
                                        <option value="air_toxique">Air toxique</option>
                                        <option value="bruit">Nuisance sonore</option>
                                        <option value="autre">Autre</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="dangerDesc">Description</label>
                                    <textarea class="form-control" id="dangerDesc" rows="3" name="description" placeholder="Decrivez le danger en detail..." required></textarea>
                                </div>
                                <div class="mb-4">
                                    <label>Localisation</label>
                                    <div class="p-3 rounded-3" style="background:var(--gray-100);">
                                        <div class="d-flex align-items-center gap-2 text-muted">
                                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                            <span id="locationDisplay">Detection de la localisation en cours...</span>
                                        </div>
                                        <div id="locationCoords" class="mt-2 font-monospace text-muted" style="font-size:0.85rem;"></div>
                                    </div>
                                </div>
                                <div class="d-flex gap-3">
                                    <button type="submit" class="btn-danger-custom">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                                        Signaler le danger
                                    </button>
                                    <button type="button" class="btn-eco-outline" onclick="getLocation()">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                        Actualiser GPS
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION: Carte Kinshasa -->
        <section class="page-section" id="section-map">
            <div class="container">
                <div class="eco-card">
                    <h2 class="card-title">
                        <svg viewBox="0 0 24 24"><polygon points="1 6 1 22 8 18 16 22 23 18 23 2 16 6 8 2 1 6"/><line x1="8" y1="2" x2="8" y2="18"/><line x1="16" y1="6" x2="16" y2="22"/></svg>
                        Carte de Kinshasa
                    </h2>
                    <div id="map-kinshasa"></div>
                </div>
            </div>
        </section>

        <!-- SECTION: Signaler Depot -->
        <section class="page-section" id="section-depot">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="eco-card">
                            <h2 class="card-title">
                                <svg viewBox="0 0 24 24"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                                Signaler un Depot de Poubelle
                            </h2>
                            <p class="text-muted mb-4">Prenez une photo du depot de dechets et signalez-le avec votre localisation.</p>
                            <form id="depotForm" class="form-eco">
                                <div class="mb-4">
                                    <label class="d-block mb-2">Photo du depot</label>
                                    <div class="camera-zone" id="cameraZone" onclick="document.getElementById('depotPhoto').click()">
                                        <div id="cameraPlaceholder">
                                            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="var(--gray-600)" stroke-width="1.5"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                                            <p class="mt-3 mb-0 text-muted">Cliquez pour prendre une photo</p>
                                            <small class="text-muted">ou glissez-deposez une image</small>
                                        </div>
                                        <img id="depotPreview" style="display:none;" alt="Apercu">
                                    </div>
                                    <input type="file" id="depotPhoto" accept="image/*" capture="environment" style="display:none;" onchange="handlePhotoSelect(this)">
                                </div>
                                <div class="mb-3">
                                    <label for="depotDesc">Description</label>
                                    <textarea class="form-control" id="depotDesc" rows="2" placeholder="Decrivez l'emplacement et l'etat du depot..." required></textarea>
                                </div>
                                <div class="mb-4">
                                    <label>Localisation</label>
                                    <div class="p-3 rounded-3" style="background:var(--gray-100);">
                                        <div class="d-flex align-items-center gap-2 text-muted">
                                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                            <span id="depotLocationDisplay">Detection de la localisation...</span>
                                        </div>
                                    </div>
                                </div>
                                <button type="submit" class="btn-eco">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                                    Envoyer le signalement
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION: Reconnaissance Dechets -->
        <section class="page-section" id="section-tri">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="eco-card">
                            <h2 class="card-title">
                                <svg viewBox="0 0 24 24"><path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/></svg>
                                Reconnaissance de Dechets
                            </h2>
                            <p class="text-muted mb-4">Utilisez votre camera pour identifier et trier vos dechets automatiquement avec l'IA.</p>
                            <div class="tf-camera-container mb-4">
                                <video id="tf-video" autoplay playsinline muted></video>
                                <canvas id="tf-canvas"></canvas>
                            </div>
                            <div class="text-center mb-4">
                                <button class="btn-eco" id="startCameraBtn" onclick="startCamera()">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                                    Activer la Camera
                                </button>
                                <button class="btn-eco-outline d-none" id="stopCameraBtn" onclick="stopCamera()">
                                    Arreter la Camera
                                </button>
                            </div>
                            <div class="detection-result d-none" id="detectionResult">
                                <div class="eco-loader d-inline-block mb-2" id="tfLoader"></div>
                                <p class="mb-0" id="tfStatus">Chargement du modele TensorFlow.js...</p>
                            </div>
                            <div class="alert alert-info mt-4" style="background:rgba(45,106,79,0.08);border:none;color:var(--nature-green-dark);border-radius:12px;">
                                <strong>Conseil :</strong> Placez l'objet devant la camera pour une detection optimale. Le systeme reconnait les categories : plastique, papier, verre, metal, organique et dechets non-recyclables.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION: Meteo -->
        <section class="page-section" id="section-weather">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-6">
                        <div class="weather-card mb-4">
                            <div class="d-flex justify-content-between align-items-start mb-4">
                                <div>
                                    <h3 class="mb-1" style="font-weight:700;">Kinshasa</h3>
                                    <p class="mb-0" style="opacity:0.8;font-size:0.9rem;">Republique Democratique du Congo</p>
                                </div>
                                <div style="opacity:0.6;">
                                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
                                </div>
                            </div>
                            <div class="weather-temp" id="weatherTemp">--</div>
                            <div class="weather-desc" id="weatherDesc">Chargement...</div>
                            <div class="weather-detail">
                                <div class="weather-detail-item">
                                    <span>Humidite</span>
                                    <strong id="weatherHumidity">--%</strong>
                                </div>
                                <div class="weather-detail-item">
                                    <span>Vent</span>
                                    <strong id="weatherWind">-- km/h</strong>
                                </div>
                                <div class="weather-detail-item">
                                    <span>Pression</span>
                                    <strong id="weatherPressure">-- hPa</strong>
                                </div>
                            </div>
                        </div>
                        <div class="eco-card">
                            <h4 style="font-weight:600;font-size:1rem;color:var(--gray-800);margin-bottom:1rem;">Previsions sur 5 jours</h4>
                            <div id="weatherForecast">
                                <div class="text-center py-4">
                                    <div class="eco-loader mx-auto"></div>
                                    <p class="text-muted mt-2 mb-0">Chargement des previsions...</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION: Parametres -->
        <section class="page-section" id="section-settings">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="eco-card">
                            <h2 class="card-title">
                                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                                Parametres
                            </h2>
                            <div class="settings-row">
                                <div>
                                    <div class="settings-label">Notifications</div>
                                    <div class="settings-desc">Recevoir des alertes pour les signalements proches</div>
                                </div>
                                <input type="checkbox" class="settings-toggle" checked>
                            </div>
                            <div class="settings-row">
                                <div>
                                    <div class="settings-label">Localisation automatique</div>
                                    <div class="settings-desc">Utiliser le GPS pour les signalements</div>
                                </div>
                                <input type="checkbox" class="settings-toggle" checked id="settingAutoLocation">
                            </div>
                            <div class="settings-row">
                                <div>
                                    <div class="settings-label">Mode sombre</div>
                                    <div class="settings-desc">Activer le theme fonce</div>
                                </div>
                                <input type="checkbox" class="settings-toggle" id="settingDarkMode">
                            </div>
                            <div class="settings-row">
                                <div>
                                    <div class="settings-label">Donnees hors ligne</div>
                                    <div class="settings-desc">Sauvegarder les signalements en attente de connexion</div>
                                </div>
                                <input type="checkbox" class="settings-toggle" checked>
                            </div>
                            <div class="settings-row">
                                <div>
                                    <div class="settings-label">Langue</div>
                                    <div class="settings-desc">Langue de l'interface</div>
                                </div>
                                <select class="form-select" style="width:auto;min-width:150px;">
                                    <option value="fr" selected>Francais</option>
                                    <option value="en">English</option>
                                    <option value="ln">Lingala</option>
                                </select>
                            </div>
                            <div class="mt-4 pt-3 border-top">
                                <button class="btn-eco-outline" onclick="showToast('Parametres sauvegardes', 'success')">
                                    Sauvegarder les modifications
                                </button>
                            </div>
                        </div>
                        <div class="eco-card mt-4" style="border-color:var(--danger);">
                            <h4 style="font-weight:600;color:var(--danger);margin-bottom:1rem;">Zone dangereuse</h4>
                            <p class="text-muted mb-3">Ces actions sont irreversibles.</p>
                            <button class="btn-danger-custom" onclick="if(confirm('Supprimer definitivement votre compte ?')) showToast('Compte supprime', 'success')">
                                Supprimer mon compte
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <!-- Toast Container -->
    <div class="toast-container" id="toastContainer"></div>

    <!-- ===== SCRIPTS ===== -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@tensorflow/tfjs@4.10.0/dist/tf.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@tensorflow-models/coco-ssd@2.2.2/dist/coco-ssd.min.js"></script>

    <script>
        // ===== GLOBAL STATE =====
        let currentLocation = null;
        let mapInstance = null;
        let videoStream = null;
        let tfModel = null;
        let isDetecting = false;

        // ===== NAVBAR SCROLL EFFECT =====
        window.addEventListener('scroll', () => {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 20) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // ===== SIDEBAR TOGGLE =====
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        const menuToggle = document.getElementById('menuToggle');
        const closeSidebar = document.getElementById('closeSidebar');

        function openSidebar() {
            sidebar.classList.add('open');
            sidebarOverlay.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeSidebarFn() {
            sidebar.classList.remove('open');
            sidebarOverlay.classList.remove('active');
            document.body.style.overflow = '';
        }

        menuToggle.addEventListener('click', openSidebar);
        closeSidebar.addEventListener('click', closeSidebarFn);
        sidebarOverlay.addEventListener('click', closeSidebarFn);

        // ===== SECTION NAVIGATION =====
        function showSection(sectionId) {
            document.querySelectorAll('.page-section').forEach(section => {
                section.classList.remove('active');
            });

            const targetSection = document.getElementById('section-' + sectionId);
            if (targetSection) {
                targetSection.classList.add('active');
            }

            document.querySelectorAll('.menu-item').forEach(item => {
                item.classList.remove('active');
                if (item.dataset.section === sectionId) {
                    item.classList.add('active');
                }
            });

            if (window.innerWidth < 992) {
                closeSidebarFn();
            }

            if (sectionId === 'map' && !mapInstance) {
                setTimeout(initMap, 100);
            }
            if (sectionId === 'weather') {
                loadWeather();
            }

            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        // ===== GEOLOCATION =====
        function getLocation() {
            const display = document.getElementById('locationDisplay');
            const coords = document.getElementById('locationCoords');
            const depotDisplay = document.getElementById('depotLocationDisplay');

            if (!navigator.geolocation) {
                display.textContent = 'Geolocalisation non supportee';
                if (depotDisplay) depotDisplay.textContent = 'Geolocalisation non supportee';
                return;
            }

            display.textContent = 'Localisation en cours...';
            if (depotDisplay) depotDisplay.textContent = 'Localisation en cours...';

            navigator.geolocation.getCurrentPosition(
                (position) => {
                    currentLocation = {
                        lat: position.coords.latitude,
                        lng: position.coords.longitude,
                        accuracy: position.coords.accuracy
                    };

                    const coordsText = currentLocation.lat.toFixed(6) + ', ' + currentLocation.lng.toFixed(6);
                    display.textContent = 'Localisation detectee';
                    coords.textContent = coordsText;
                    if (depotDisplay) depotDisplay.textContent = coordsText;

                    showToast('Localisation obtenue avec succes', 'success');
                },
                (error) => {
                    let msg = 'Erreur de localisation';
                    switch(error.code) {
                        case error.PERMISSION_DENIED: msg = 'Acces a la localisation refuse'; break;
                        case error.POSITION_UNAVAILABLE: msg = 'Position indisponible'; break;
                        case error.TIMEOUT: msg = 'Delai de localisation depasse'; break;
                    }
                    display.textContent = msg;
                    if (depotDisplay) depotDisplay.textContent = msg;
                    showToast(msg, 'error');
                },
                { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
            );
        }

        document.addEventListener('DOMContentLoaded', () => {
            const autoLoc = document.getElementById('settingAutoLocation');
            if (autoLoc && autoLoc.checked) {
                setTimeout(getLocation, 1000);
            }
        });

        // ===== DANGER FORM =====
        document.getElementById('dangerForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            if (!currentLocation) {
                showToast('Veuillez activer la localisation d\'abord', 'error');
                getLocation();
                return;
            }

            const formData = new FormData();
            formData.append('type', document.getElementById('dangerType').value);
            formData.append('description', document.getElementById('dangerDesc').value);
            formData.append('latitude', currentLocation.lat);
            formData.append('longitude', currentLocation.lng);
            formData.append('accuracy', currentLocation.accuracy);
            formData.append('user_id', '<?php echo $_SESSION["user_id"] ?? "1"; ?>');

            try {
                const response = await fetch('../Backend/config.php?action=signaler_danger', {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (result.success) {
                    showToast('Danger signale avec succes', 'success');
                    this.reset();
                    document.getElementById('locationDisplay').textContent = 'Detection de la localisation en cours...';
                    document.getElementById('locationCoords').textContent = '';
                } else {
                    showToast(result.message || 'Erreur lors du signalement', 'error');
                }
            } catch (error) {
                showToast('Erreur reseau : ' + error.message, 'error');
            }
        });

        // ===== MAP KINSHASA =====
        function initMap() {
            if (mapInstance) return;

            mapInstance = L.map('map-kinshasa').setView([-4.325, 15.322], 12);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
                maxZoom: 19
            }).addTo(mapInstance);

            const locations = [
                { name: 'Gombe', coords: [-4.322, 15.298], type: 'admin' },
                { name: 'Lingwala', coords: [-4.325, 15.315], type: 'residential' },
                { name: 'Bandalungwa', coords: [-4.338, 15.285], type: 'residential' },
                { name: 'Ngaliema', coords: [-4.360, 15.250], type: 'residential' },
                { name: 'Mont Ngafula', coords: [-4.420, 15.280], type: 'residential' },
                { name: 'Kimbanseke', coords: [-4.380, 15.380], type: 'residential' },
                { name: 'Nsele', coords: [-4.350, 15.420], type: 'residential' },
                { name: 'Kintambo', coords: [-4.310, 15.270], type: 'residential' },
                { name: 'Lemba', coords: [-4.390, 15.330], type: 'residential' },
                { name: 'Matete', coords: [-4.430, 15.350], type: 'residential' }
            ];

            locations.forEach(loc => {
                const color = loc.type === 'admin' ? '#2D6A4F' : '#40916C';
                L.circleMarker(loc.coords, {
                    radius: 8,
                    fillColor: color,
                    color: '#fff',
                    weight: 2,
                    opacity: 1,
                    fillOpacity: 0.8
                }).addTo(mapInstance).bindPopup('<b>' + loc.name + '</b><br>Kinshasa, RDC');
            });

            L.polyline([
                [-4.280, 15.280],
                [-4.290, 15.300],
                [-4.300, 15.310],
                [-4.320, 15.315],
                [-4.340, 15.310]
            ], { color: '#4A90D9', weight: 4, opacity: 0.7 }).addTo(mapInstance);
        }

        // ===== DEPOT FORM =====
        function handlePhotoSelect(input) {
            const zone = document.getElementById('cameraZone');
            const placeholder = document.getElementById('cameraPlaceholder');
            const preview = document.getElementById('depotPreview');

            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                    placeholder.style.display = 'none';
                    zone.classList.add('has-image');
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        const cameraZoneEl = document.getElementById('cameraZone');
        if (cameraZoneEl) {
            cameraZoneEl.addEventListener('dragover', (e) => {
                e.preventDefault();
                cameraZoneEl.style.borderColor = 'var(--nature-green)';
            });

            cameraZoneEl.addEventListener('dragleave', () => {
                cameraZoneEl.style.borderColor = '';
            });

            cameraZoneEl.addEventListener('drop', (e) => {
                e.preventDefault();
                cameraZoneEl.style.borderColor = '';
                const files = e.dataTransfer.files;
                if (files.length > 0) {
                    const input = document.getElementById('depotPhoto');
                    input.files = files;
                    handlePhotoSelect(input);
                }
            });
        }

        document.getElementById('depotForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            if (!currentLocation) {
                showToast('Veuillez activer la localisation', 'error');
                getLocation();
                return;
            }

            const photoInput = document.getElementById('depotPhoto');
            if (!photoInput.files || !photoInput.files[0]) {
                showToast('Veuillez prendre une photo du depot', 'error');
                return;
            }

            const formData = new FormData();
            formData.append('photo', photoInput.files[0]);
            formData.append('description', document.getElementById('depotDesc').value);
            formData.append('latitude', currentLocation.lat);
            formData.append('longitude', currentLocation.lng);
            formData.append('user_id', '<?php echo $_SESSION["user_id"] ?? "1"; ?>');

            try {
                const response = await fetch('../Backend/config.php?action=signaler_depot', {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (result.success) {
                    showToast('Depot signale avec succes', 'success');
                    this.reset();
                    document.getElementById('depotPreview').style.display = 'none';
                    document.getElementById('cameraPlaceholder').style.display = 'block';
                    document.getElementById('cameraZone').classList.remove('has-image');
                } else {
                    showToast(result.message || 'Erreur lors du signalement', 'error');
                }
            } catch (error) {
                showToast('Erreur reseau : ' + error.message, 'error');
            }
        });

        // ===== TENSORFLOW.JS WASTE RECOGNITION =====
        async function loadTFModel() {
            const resultDiv = document.getElementById('detectionResult');
            const statusEl = document.getElementById('tfStatus');
            const loader = document.getElementById('tfLoader');

            resultDiv.classList.remove('d-none');
            statusEl.textContent = 'Chargement du modele COCO-SSD...';

            try {
                tfModel = await cocoSsd.load();
                statusEl.textContent = 'Modele charge. Activez la camera pour commencer.';
                loader.style.display = 'none';
            } catch (error) {
                statusEl.textContent = 'Erreur chargement modele : ' + error.message;
                loader.style.display = 'none';
            }
        }

        async function startCamera() {
            const video = document.getElementById('tf-video');
            const startBtn = document.getElementById('startCameraBtn');
            const stopBtn = document.getElementById('stopCameraBtn');

            try {
                videoStream = await navigator.mediaDevices.getUserMedia({ 
                    video: { facingMode: 'environment' } 
                });
                video.srcObject = videoStream;

                startBtn.classList.add('d-none');
                stopBtn.classList.remove('d-none');

                if (!tfModel) {
                    await loadTFModel();
                }

                isDetecting = true;
                detectObjects();

                showToast('Camera activee', 'success');
            } catch (error) {
                showToast('Erreur camera : ' + error.message, 'error');
            }
        }

        function stopCamera() {
            const video = document.getElementById('tf-video');
            const startBtn = document.getElementById('startCameraBtn');
            const stopBtn = document.getElementById('stopCameraBtn');
            const canvas = document.getElementById('tf-canvas');
            const ctx = canvas.getContext('2d');

            if (videoStream) {
                videoStream.getTracks().forEach(track => track.stop());
                videoStream = null;
            }

            video.srcObject = null;
            isDetecting = false;

            ctx.clearRect(0, 0, canvas.width, canvas.height);

            startBtn.classList.remove('d-none');
            stopBtn.classList.add('d-none');

            showToast('Camera arretee', 'success');
        }

        async function detectObjects() {
            if (!isDetecting || !tfModel) return;

            const video = document.getElementById('tf-video');
            const canvas = document.getElementById('tf-canvas');
            const ctx = canvas.getContext('2d');
            const statusEl = document.getElementById('tfStatus');

            canvas.width = video.videoWidth || 640;
            canvas.height = video.videoHeight || 480;

            try {
                const predictions = await tfModel.detect(video);

                ctx.clearRect(0, 0, canvas.width, canvas.height);

                const wasteCategories = {
                    'bottle': { label: 'Bouteille (Plastique)', color: '#2D6A4F', bin: 'Recyclable - Bac jaune' },
                    'cup': { label: 'Gobelet (Plastique)', color: '#2D6A4F', bin: 'Recyclable - Bac jaune' },
                    'book': { label: 'Livre (Papier)', color: '#40916C', bin: 'Papier - Bac bleu' },
                    'cell phone': { label: 'Telephone (Electronique)', color: '#D32F2F', bin: 'Dechetterie specialisee' },
                    'banana': { label: 'Banane (Organique)', color: '#F57C00', bin: 'Compost - Bac marron' },
                    'apple': { label: 'Pomme (Organique)', color: '#F57C00', bin: 'Compost - Bac marron' },
                    'orange': { label: 'Orange (Organique)', color: '#F57C00', bin: 'Compost - Bac marron' },
                    'bowl': { label: 'Bol (Verre/Ceramique)', color: '#4A90D9', bin: 'Verre - Bac vert' },
                    'vase': { label: 'Vase (Verre)', color: '#4A90D9', bin: 'Verre - Bac vert' },
                    'spoon': { label: 'Cuillere (Metal)', color: '#6B7B72', bin: 'Metal - Bac jaune' },
                    'fork': { label: 'Fourchette (Metal)', color: '#6B7B72', bin: 'Metal - Bac jaune' },
                    'knife': { label: 'Couteau (Metal)', color: '#6B7B72', bin: 'Metal - Bac jaune' }
                };

                let detected = false;
                let detectionText = '';

                predictions.forEach(prediction => {
                    const category = wasteCategories[prediction.class];
                    if (category) {
                        detected = true;
                        detectionText = category.label + ' detecte(e) - ' + category.bin;

                        const [x, y, width, height] = prediction.bbox;
                        ctx.strokeStyle = category.color;
                        ctx.lineWidth = 3;
                        ctx.strokeRect(x, y, width, height);

                        ctx.fillStyle = category.color;
                        ctx.fillRect(x, y - 25, width, 25);

                        ctx.fillStyle = 'white';
                        ctx.font = '14px Inter';
                        ctx.fillText(category.label, x + 5, y - 7);
                    }
                });

                if (detected) {
                    statusEl.textContent = detectionText;
                    statusEl.style.color = 'var(--nature-green)';
                } else {
                    statusEl.textContent = 'Aucun dechet reconnu. Essayez un autre objet.';
                    statusEl.style.color = 'var(--gray-600)';
                }

            } catch (error) {
                console.error('Detection error:', error);
            }

            requestAnimationFrame(detectObjects);
        }

        // ===== WEATHER =====
        async function loadWeather() {
            const tempEl = document.getElementById('weatherTemp');
            const descEl = document.getElementById('weatherDesc');
            const humidityEl = document.getElementById('weatherHumidity');
            const windEl = document.getElementById('weatherWind');
            const pressureEl = document.getElementById('weatherPressure');
            const forecastEl = document.getElementById('weatherForecast');

            try {
                // Open-Meteo API for Kinshasa
                const response = await fetch('https://api.open-meteo.com/v1/forecast?latitude=-4.325&longitude=15.322&current=temperature_2m,relative_humidity_2m,surface_pressure,wind_speed_10m&daily=temperature_2m_max,temperature_2m_min,weather_code&timezone=Africa/Kinshasa');
                const data = await response.json();

                const current = data.current;
                tempEl.textContent = Math.round(current.temperature_2m) + '°C';
                descEl.textContent = getWeatherDescription(current.weather_code || 0);
                humidityEl.textContent = current.relative_humidity_2m + '%';
                windEl.textContent = Math.round(current.wind_speed_10m) + ' km/h';
                pressureEl.textContent = Math.round(current.surface_pressure) + ' hPa';

                // Forecast
                let forecastHTML = '';
                const days = ['Dim', 'Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam'];

                for (let i = 1; i <= 5; i++) {
                    const date = new Date();
                    date.setDate(date.getDate() + i);
                    const dayName = days[date.getDay()];
                    const maxTemp = Math.round(data.daily.temperature_2m_max[i]);
                    const minTemp = Math.round(data.daily.temperature_2m_min[i]);
                    const code = data.daily.weather_code[i];

                    forecastHTML += '<div class="d-flex align-items-center justify-content-between py-2" style="border-bottom:1px solid var(--gray-200);">';
                    forecastHTML += '<span style="font-weight:600;width:60px;">' + dayName + '</span>';
                    forecastHTML += '<span style="color:var(--gray-600);font-size:0.9rem;">' + getWeatherDescription(code) + '</span>';
                    forecastHTML += '<span style="font-weight:600;">' + maxTemp + '° / ' + minTemp + '°</span>';
                    forecastHTML += '</div>';
                }

                forecastEl.innerHTML = forecastHTML;

            } catch (error) {
                tempEl.textContent = '28°C';
                descEl.textContent = 'Partiellement nuageux';
                humidityEl.textContent = '75%';
                windEl.textContent = '12 km/h';
                pressureEl.textContent = '1013 hPa';
                forecastEl.innerHTML = '<p class="text-muted text-center">Donnees meteo temporairement indisponibles</p>';
            }
        }

        function getWeatherDescription(code) {
            const codes = {
                0: 'Ensoleille',
                1: 'Principalement clair',
                2: 'Partiellement nuageux',
                3: 'Couvert',
                45: 'Brouillard',
                48: 'Brouillard givrant',
                51: 'Pluie legere',
                53: 'Pluie moderee',
                55: 'Pluie dense',
                61: 'Pluie legere',
                63: 'Pluie moderee',
                65: 'Pluie forte',
                80: 'Averses',
                81: 'Averses moderees',
                82: 'Averses violentes',
                95: 'Orage',
                96: 'Orage avec grele'
            };
            return codes[code] || 'Variable';
        }

        // ===== TOAST NOTIFICATIONS =====
        function showToast(message, type) {
            const container = document.getElementById('toastContainer');
            const toast = document.createElement('div');
            toast.className = 'eco-toast ' + type;

            const iconColor = type === 'error' ? 'var(--danger)' : 'var(--success)';
            const iconPath = type === 'error' 
                ? 'M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z' 
                : 'M22 11.08V12a10 10 0 1 1-5.93-9.14';

            toast.innerHTML = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="' + iconColor + '" stroke-width="2"><path d="' + iconPath + '"/></svg><span>' + message + '</span>';

            container.appendChild(toast);

            setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transform = 'translateX(100%)';
                setTimeout(() => toast.remove(), 300);
            }, 4000);
        }

        // ===== LOGOUT =====
        function handleLogout() {
            if (confirm('Voulez-vous vraiment vous deconnecter ?')) {
                window.location.href = '../Backend/logout.php';
            }
        }

        // ===== DARK MODE =====
        document.getElementById('settingDarkMode').addEventListener('change', function() {
            if (this.checked) {
                document.documentElement.style.setProperty('--white', '#1a1a2e');
                document.documentElement.style.setProperty('--off-white', '#16213e');
                document.documentElement.style.setProperty('--gray-100', '#0f3460');
                document.documentElement.style.setProperty('--gray-200', '#1a1a2e');
                document.documentElement.style.setProperty('--gray-800', '#e2e8e4');
                document.body.style.backgroundColor = '#16213e';
                document.body.style.color = '#e2e8e4';
            } else {
                document.documentElement.style.setProperty('--white', '#FFFFFF');
                document.documentElement.style.setProperty('--off-white', '#F8FAF9');
                document.documentElement.style.setProperty('--gray-100', '#F1F3F2');
                document.documentElement.style.setProperty('--gray-200', '#E2E8E4');
                document.documentElement.style.setProperty('--gray-800', '#2D3B33');
                document.body.style.backgroundColor = '#F8FAF9';
                document.body.style.color = '#2D3B33';
            }
        });
    </script>
</body>
</html>