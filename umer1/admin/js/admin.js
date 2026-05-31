// ========== LOGIN SYSTEM ==========
const ADMIN_USER = "";
const ADMIN_PASS = ""; // Isay change kar lena

// Login Page ka code
if (document.getElementById('loginForm')) {
    document.getElementById('loginForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const u = document.getElementById('username').value;
        const p = document.getElementById('password').value;
        if (u === ADMIN_USER && p === ADMIN_PASS) {
            localStorage.setItem('umwerix_admin', 'true');
            window.location.href = 'dashboard.html';
        } else {
            document.getElementById('errorMsg').textContent = "Galat username ya password!";
        }
    });
}

// ========== DASHBOARD PROTECTION ==========
if (document.querySelector('.admin-body')) {
    if (localStorage.getItem('umwerix_admin') !== 'true') {
        window.location.href = 'index.html';
    }

    // Logout
    document.getElementById('logoutBtn').addEventListener('click', () => {
        localStorage.removeItem('umwerix_admin');
        window.location.href = 'index.html';
    });

    // Sidebar Navigation
    document.querySelectorAll('.nav-item').forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            document.querySelectorAll('.nav-item').forEach(i => i.classList.remove('active'));
            document.querySelectorAll('.content-section').forEach(s => s.classList.remove('active'));
            this.classList.add('active');
            const section = this.dataset.section;
            document.getElementById(section).classList.add('active');
            document.getElementById('pageTitle').textContent = this.textContent.trim();
        });
    });

    // Load Data
    loadContent();

    // Save Button
    document.getElementById('saveAllBtn').addEventListener('click', saveContent);
}

// ========== DATA LOAD / SAVE (localStorage based) ==========
function getDefaultContent() {
    return {
        hero: { title: "Welcome to Umwerix Studio", subtitle: "Creative Design Solutions", btnText: "Get Started", image: "" },
        services: [],
        portfolio: [],
        about: { title: "About Us", text: "" },
        testimonials: [],
        blog: [],
        contact: { email: "", phone: "", address: "" },
        settings: { logoText: "UMWERIX", primaryColor: "#6c63ff", facebook: "", instagram: "", whatsapp: "" }
    };
}

let content = JSON.parse(localStorage.getItem('umwerix_content')) || getDefaultContent();

function loadContent() {
    // Hero
    document.getElementById('heroTitle').value = content.hero.title;
    document.getElementById('heroSubtitle').value = content.hero.subtitle;
    document.getElementById('heroBtnText').value = content.hero.btnText;
    document.getElementById('heroImage').value = content.hero.image;
    // About
    document.getElementById('aboutTitle').value = content.about.title;
    document.getElementById('aboutText').value = content.about.text;
    // Contact
    document.getElementById('contactEmail').value = content.contact.email;
    document.getElementById('contactPhone').value = content.contact.phone;
    document.getElementById('contactAddress').value = content.contact.address;
    // Settings
    document.getElementById('logoText').value = content.settings.logoText;
    document.getElementById('primaryColor').value = content.settings.primaryColor;
    document.getElementById('facebook').value = content.settings.facebook;
    document.getElementById('instagram').value = content.settings.instagram;
    document.getElementById('whatsapp').value = content.settings.whatsapp;
    // Dynamic Lists
    renderList('services');
    renderList('portfolio');
    renderList('testimonials');
    renderList('blog');
}

// ========== DYNAMIC LIST RENDER ==========
function renderList(type) {
    const container = document.getElementById(type + 'List');
    container.innerHTML = '';
    content[type].forEach((item, index) => {
        const div = document.createElement('div');
        div.className = 'list-item';
        div.innerHTML = `
            <input type="text" placeholder="Title" value="${item.title || ''}" onchange="updateItem('${type}', ${index}, 'title', this.value)">
            <textarea placeholder="Description" onchange="updateItem('${type}', ${index}, 'desc', this.value)">${item.desc || ''}</textarea>
            <input type="text" placeholder="Image URL" value="${item.image || ''}" onchange="updateItem('${type}', ${index}, 'image', this.value)">
            <button class="btn-delete" onclick="deleteItem('${type}', ${index})">🗑️ Delete</button>
        `;
        container.appendChild(div);
    });
}

function addItem(type) {
    content[type].push({ title: '', desc: '', image: '' });
    renderList(type);
}

function updateItem(type, index, field, value) {
    content[type][index][field] = value;
}

function deleteItem(type, index) {
    if (confirm('Kya aap is item ko delete karna chahte hain?')) {
        content[type].splice(index, 1);
        renderList(type);
    }
}

// ========== SAVE ALL ==========
function saveContent() {
    content.hero = {
        title: document.getElementById('heroTitle').value,
        subtitle: document.getElementById('heroSubtitle').value,
        btnText: document.getElementById('heroBtnText').value,
        image: document.getElementById('heroImage').value
    };
    content.about = {
        title: document.getElementById('aboutTitle').value,
        text: document.getElementById('aboutText').value
    };
    content.contact = {
        email: document.getElementById('contactEmail').value,
        phone: document.getElementById('contactPhone').value,
        address: document.getElementById('contactAddress').value
    };
    content.settings = {
        logoText: document.getElementById('logoText').value,
        primaryColor: document.getElementById('primaryColor').value,
        facebook: document.getElementById('facebook').value,
        instagram: document.getElementById('instagram').value,
        whatsapp: document.getElementById('whatsapp').value
    };
    localStorage.setItem('umwerix_content', JSON.stringify(content));
    alert('✅ Sab kuch save ho gaya! Website refresh karein.');
}