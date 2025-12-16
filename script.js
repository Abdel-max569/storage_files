const uploadArea = document.getElementById('uploadArea');
const fileInput = document.getElementById('fileInput');
const subjectSelect = document.getElementById('subjectSelect');
const container = document.getElementById('categoriesContainer');
const filterBtns = document.querySelectorAll('.filter-btn');

let allFiles = {};
let currentFilter = 'all';

// Noms pour l'affichage des titres
const subjectLabels = {
    mathematiques: '📐 Probabilité', statistique: '📖 Statistique', Java: '💻 Java',
    PHP: '🐘 PHP', JS: '💛 JavaScript', Reseau_configuration: '⚙️ Réseau Config',
    Reseau_service: '🌐 Réseau Service', autres: '📁 Autres'
};

// --- CHARGEMENT ---
async function load() {
    try {
        const res = await fetch('upload.php?action=list');
        allFiles = await res.json();
        render();
    } catch (e) { console.error("Erreur chargement"); }
}

// --- ENVOI ---
async function upload(files) {
    if (!subjectSelect.value) return alert("Sélectionnez d'abord une matière !");
    
    const fd = new FormData();
    fd.append('subject', subjectSelect.value);
    for (let f of files) fd.append('fileInput[]', f);

    uploadArea.querySelector('.upload-text').innerText = "Envoi en cours...";

    try {
        const res = await fetch('upload.php', { method: 'POST', body: fd });
        const result = await res.json();
        if (result.status === 'success') await load();
    } catch (e) { alert("Erreur serveur"); }
    finally {
        uploadArea.querySelector('.upload-text').innerText = "Cliquez ou glissez vos fichiers ici";
    }
}

// --- SUPPRESSION ---
async function remove(id) {
    if (confirm("Supprimer ce fichier ?")) {
        await fetch(`upload.php?action=delete&id=${id}`);
        load();
    }
}

// --- RENDU ---
function render() {
    container.innerHTML = '';
    const grouped = {};

    Object.entries(allFiles).forEach(([id, f]) => {
        if (currentFilter === 'all' || currentFilter === f.subject) {
            if (!grouped[f.subject]) grouped[f.subject] = [];
            grouped[f.subject].push({ id, ...f });
        }
    });

    if (Object.keys(grouped).length === 0) {
        container.innerHTML = '<p style="text-align:center; padding:20px; color:#666;">Aucun fichier trouvé.</p>';
        return;
    }

    for (const [sbj, list] of Object.entries(grouped)) {
        const section = document.createElement('div');
        section.className = 'category-section';
        section.innerHTML = `
            <div class="category-header">
                <span class="category-title">${subjectLabels[sbj] || sbj}</span>
                <span class="category-count">${list.length}</span>
            </div>
            <div class="files-grid">
                ${list.map(f => `
                    <div class="file-card">
                        <div class="file-icon">📄</div>
                        <div class="file-name" title="${f.name}">${f.name}</div>
                        <div class="file-info">${f.date}</div>
                        <div class="file-actions">
                            <a href="${f.path}" target="_blank" class="btn-download">Ouvrir</a>
                            <button class="btn-delete" onclick="remove('${f.id}')">Supprimer</button>
                        </div>
                    </div>
                `).join('')}
            </div>`;
        container.appendChild(section);
    }
}

// --- EVENTS ---
uploadArea.onclick = () => subjectSelect.value ? fileInput.click() : alert("Choisissez une matière !");
fileInput.onchange = (e) => upload(e.target.files);

uploadArea.addEventListener('dragover', (e) => { e.preventDefault(); uploadArea.classList.add('drag-active'); });
uploadArea.addEventListener('dragleave', () => uploadArea.classList.remove('drag-active'));
uploadArea.addEventListener('drop', (e) => {
    e.preventDefault();
    uploadArea.classList.remove('drag-active');
    upload(e.dataTransfer.files);
});

filterBtns.forEach(btn => {
    btn.onclick = () => {
        filterBtns.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        currentFilter = btn.dataset.filter;
        render();
    };
});

load();
