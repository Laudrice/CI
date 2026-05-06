<!DOCTYPE html>
<html>
<head>
    <title>CRUD Users</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; margin: 0; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h2 { color: #333; border-bottom: 2px solid #007bff; padding-bottom: 10px; }
        .form-group { margin: 15px 0; display: flex; gap: 10px; }
        input { flex: 1; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; }
        button { padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; transition: 0.3s; }
        button:hover { background: #0056b3; }
        button.delete { background: #dc3545; }
        button.delete:hover { background: #c82333; }
        button.edit { background: #28a745; }
        button.edit:hover { background: #218838; }
        .alert { padding: 15px; margin: 15px 0; border-radius: 4px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .user-list { list-style: none; padding: 0; }
        .user-item { background: #f9f9f9; padding: 15px; margin: 10px 0; border-radius: 4px; display: flex; justify-content: space-between; align-items: center; border-left: 4px solid #007bff; }
        .user-info { flex: 1; }
        .user-email { color: #666; font-size: 12px; }
        .button-group { display: flex; gap: 10px; }
        #message { margin: 15px 0; }
    </style>
</head>
<body>

<div class="container">
    <h2>🔧 Gestion des Utilisateurs</h2>

    <div id="message"></div>

    <h3>Ajouter/Modifier un utilisateur</h3>
    <div class="form-group">
        <input id="name" placeholder="Nom" required>
        <input id="email" placeholder="Email" required>
        <button id="submitBtn" onclick="saveUser()">Ajouter</button>
    </div>

    <h3>Liste des utilisateurs</h3>
    <ul id="users" class="user-list"></ul>
</div>

<script>
// Base URL dynamique
const API = location.origin + "/users";

// 🔹 READ
function fetchUsers() {
    fetch(API)
        .then(res => res.json())
        .then(data => {
            const list = document.getElementById("users");
            list.innerHTML = "";

            if (!data || data.length === 0) {
                list.innerHTML = "<p style='text-align: center; color: #999;'>Aucun utilisateur</p>";
                return;
            }

            data.forEach(user => {
                list.innerHTML += `
                    <li class="user-item">
                        <div class="user-info">
                            <strong>${escapeHtml(user.name)}</strong>
                            <div class="user-email">${escapeHtml(user.email)}</div>
                        </div>
                        <div class="button-group">
                            <button class="edit" onclick="editUser(${user.id}, '${escapeHtml(user.name)}', '${escapeHtml(user.email)}')">Modifier</button>
                            <button class="delete" onclick="deleteUser(${user.id})">Supprimer</button>
                        </div>
                    </li>
                `;
            });
        })
        .catch(err => showMessage("Erreur lors de la lecture des utilisateurs: " + err, "error"));
}

// 🔹 CREATE/UPDATE
function saveUser() {
    const name = document.getElementById("name").value.trim();
    const email = document.getElementById("email").value.trim();

    if (!name || !email) {
        showMessage("Veuillez remplir tous les champs", "error");
        return;
    }

    const method = editingId ? "PUT" : "POST";
    const url = editingId ? `${API}/${editingId}` : API;

    fetch(url, {
        method: method,
        headers: {"Content-Type": "application/json"},
        body: JSON.stringify({ name, email })
    })
    .then(res => res.json())
    .then(data => {
        if (data.message) {
            showMessage(data.message, "success");
            fetchUsers();
            clearForm();
        } else {
            showMessage("Erreur: " + (data.error || JSON.stringify(data)), "error");
        }
    })
    .catch(err => showMessage("Erreur lors de la sauvegarde: " + err, "error"));
}

// 🔹 DELETE
function deleteUser(id) {
    if (confirm("Êtes-vous sûr de vouloir supprimer cet utilisateur?")) {
        fetch(`${API}/${id}`, {
            method: "DELETE"
        })
        .then(res => res.json())
        .then(data => {
            showMessage(data.message || "Utilisateur supprimé", "success");
            fetchUsers();
        })
        .catch(err => showMessage("Erreur lors de la suppression: " + err, "error"));
    }
}

// 🔹 UPDATE
let editingId = null;

function editUser(id, name, email) {
    editingId = id;
    document.getElementById("name").value = name;
    document.getElementById("email").value = email;
    document.getElementById("submitBtn").textContent = "Modifier";
    document.getElementById("submitBtn").style.background = "#28a745";
    document.getElementById("name").focus();
}

// 🔹 Reset form
function clearForm() {
    document.getElementById("name").value = "";
    document.getElementById("email").value = "";
    document.getElementById("submitBtn").textContent = "Ajouter";
    document.getElementById("submitBtn").style.background = "#007bff";
    editingId = null;
}

// 🔹 Afficher messages
function showMessage(msg, type) {
    const msgDiv = document.getElementById("message");
    msgDiv.className = `alert alert-${type}`;
    msgDiv.textContent = msg;
    setTimeout(() => msgDiv.textContent = "", 5000);
}

// 🔹 Sécurité XSS
function escapeHtml(text) {
    const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return text.replace(/[&<>"']/g, m => map[m]);
}

// 🔹 Init
fetchUsers();
</script>

</body>
</html>