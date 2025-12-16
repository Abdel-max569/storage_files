<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CloudStore Scolaire 2025</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>📚 CloudStore Scolaire</h1>
            <p class="subtitle">Gestion de vos fichiers de cours (2025)</p>
        </header>

        <section class="upload-section">
            <div class="form-group">
                <label>1. Sélectionnez la matière :</label>
                <select id="subjectSelect">
                    <option value="">-- Choisir --</option>
                    <option value="mathematiques">📐 Probabilité</option>
                    <option value="statistique">📖 Statistique</option>
                    <option value="Java">💻 Java</option>
                    <option value="PHP">🐘 PHP</option>
                    <option value="JS">💛 JS</option>
                    <option value="Reseau_configuration">⚙️ Réseau Configuration</option>
                    <option value="Reseau_service">🌐 Réseau Service</option>
                    <option value="autres">📁 Autres</option>
                </select>
            </div>
            
            <div class="upload-area" id="uploadArea">
                <span class="upload-icon">☁️</span>
                <p class="upload-text">Cliquez ou glissez vos fichiers ici</p>
            </div>
            <input type="file" id="fileInput" multiple hidden>
        </section>

        <nav class="filters-section">
            <div class="filter-buttons">
                <button class="filter-btn active" data-filter="all">Toutes</button>
                <button class="filter-btn" data-filter="Java">Java</button>
                <button class="filter-btn" data-filter="PHP">PHP</button>
                <button class="filter-btn" data-filter="JS">JS</button>
                <button class="filter-btn" data-filter="Reseau_configuration">Réseau</button>
            </div>
        </nav>

        <div id="categoriesContainer"></div>
    </div>
    <script src="script.js"></script>
</body>
</html>
