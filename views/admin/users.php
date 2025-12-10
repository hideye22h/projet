<?php $pageTitle = 'Gestion des Utilisateurs'; ?>

<div style="background: var(--reclam-blue); color: white; padding: 20px; border-radius: 10px; display:flex; align-items:center; justify-content: space-between; margin-bottom: 2rem;">
    <div style="display:flex; align-items:center; gap:15px;">
        <h1 style="margin:0;">🐾 Gestion des Utilisateurs</h1>
    </div>
    
    <!-- Add Button -->
    <button onclick="openModal()" class="btn btn-light rounded-pill px-4 py-2 shadow-sm d-flex align-items-center gap-2 text-primary">
        <i class="fa-solid fa-plus circle-icon bg-primary text-white" style="width: 20px; height: 20px; display: flex; align-items: center; justify-content: center; border-radius: 50%; font-size: 0.8rem;"></i>
        <span class="fw-bold">Nouvel Utilisateur</span>
    </button>
</div>

<!-- Toolbar -->
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-2 p-md-3">
        <div class="row g-3 align-items-center">
            <!-- Tabs -->
            <div class="col-12 col-md-auto">
                <div class="btn-group w-100 w-md-auto" role="group">
                    <button type="button" class="btn btn-light fw-semibold text-dark active" onclick="filterRole('all', this)">Tous</button>
                    <button type="button" class="btn btn-light fw-semibold text-dark" onclick="filterRole('reclamant', this)">Réclamants</button>
                    <button type="button" class="btn btn-light fw-semibold text-dark" onclick="filterRole('gestionnaire', this)">Gestionnaires</button>
                    <button type="button" class="btn btn-light fw-semibold text-dark" onclick="filterRole('admin', this)">Admins</button>
                </div>
            </div>

            <!-- Spacer -->
            <div class="col d-none d-md-block"></div>

            <!-- Search -->
            <div class="col-12 col-md-auto position-relative">
                <i class="fa-solid fa-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                <input type="text" id="userSearch" class="form-control rounded-pill ps-5 bg-light border-0" placeholder="Rechercher..." onkeyup="filterUsers()">
            </div>
            
            <!-- Date Filter (Optional usage) -->
            <div class="col-12 col-md-auto">
                <input type="date" id="dateFilter" class="form-control rounded-pill bg-light border-0 text-muted" onchange="filterUsers()">
            </div>
        </div>
    </div>
</div>

<!-- Users Table -->
<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" style="min-width: 600px;">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4 py-3 text-uppercase text-muted small fw-bold">Utilisateur</th>
                    <th class="py-3 text-uppercase text-muted small fw-bold">Email</th>
                    <th class="py-3 text-uppercase text-muted small fw-bold">Rôle</th>
                    <th class="py-3 text-uppercase text-muted small fw-bold">Date création</th>
                    <th class="pe-4 py-3 text-end text-uppercase text-muted small fw-bold">Actions</th>
                </tr>
            </thead>
            <tbody id="usersTableBody">
                <?php if (empty($users)): ?>
                    <tr><td colspan="5" class="text-center py-5 text-muted">Aucun utilisateur trouvé.</td></tr>
                <?php else: ?>
                    <?php foreach ($users as $u): ?>
                        <tr class="user-row" data-role="<?= $u['role'] ?>" data-name="<?= strtolower($u['nom']) ?>" data-email="<?= strtolower($u['email']) ?>" data-date="<?= date('Y-m-d', strtotime($u['created_at'])) ?>">
                            <td class="ps-4 py-3">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center fw-bold fs-5" style="width: 45px; height: 45px;">
                                        <?php if(!empty($u['avatar'])): ?>
                                            <img src="<?= BASE_URL ?>../public/uploads/avatars/<?= htmlspecialchars($u['avatar']) ?>" class="rounded-circle w-100 h-100 object-fit-cover">
                                        <?php else: ?>
                                            <?= strtoupper(substr($u['nom'], 0, 1)) ?>
                                        <?php endif; ?>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark mb-0"><?= htmlspecialchars($u['nom']) ?></div>
                                        <div class="small text-muted">#<?= $u['id'] ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-muted fw-medium"><?= htmlspecialchars($u['email']) ?></td>
                            <td>
                                <?php 
                                $badges = [
                                    'admin' => 'bg-primary',
                                    'gestionnaire' => 'bg-warning',
                                    'reclamant' => 'bg-success'
                                ];
                                ?>
                                <span class="badge rounded-pill fw-normal px-3 py-2 <?= $badges[$u['role']] ?? 'bg-secondary' ?>">
                                    <?= ucfirst($u['role']) ?>
                                </span>
                            </td>
                            <td class="text-muted small"><?= date('d M Y', strtotime($u['created_at'])) ?></td>
                            <td class="pe-4 text-end">
                                <div class="d-flex justify-content-end gap-2">
                                    <button class="btn btn-sm btn-light text-primary rounded-circle shadow-sm" style="width: 32px; height: 32px;" 
                                            onclick='openModal(<?= json_encode($u) ?>)' title="Modifier">
                                        <i class="fa-solid fa-pen"></i>
                                    </button>
                                    <form method="post" onsubmit="return confirm('Supprimer cet utilisateur ?');" style="display:inline;">
                                        <input type="hidden" name="delete_id" value="<?= $u['id'] ?>">
                                        <button class="btn btn-sm btn-light text-danger rounded-circle shadow-sm" style="width: 32px; height: 32px;" title="Supprimer">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Form -->
<div id="userModal" class="modal-overlay" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); z-index: 2000; backdrop-filter: blur(5px);">
    <div class="modal-dialog d-flex align-items-center justify-content-center h-100" style="pointer-events: none;">
        <div class="bg-white rounded-4 shadow-lg p-0 overflow-hidden modal-content" style="width: 90%; max-width: 500px; animation: slideUp 0.3s ease-out; pointer-events: auto;">
            <div class="modal-header p-4 bg-light border-bottom d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold text-dark" id="modalTitle">Nouvel Utilisateur</h5>
                <button type="button" class="btn-close" onclick="closeModal()"></button>
            </div>
            <div class="modal-body p-4">
                <form method="post" id="userForm" class="vstack gap-3">
                    <input type="hidden" name="id" id="userId">
                    
                    <div>
                        <label class="form-label small text-muted fw-bold">NOM COMPLET</label>
                        <input type="text" name="nom" id="userNom" class="form-control rounded-3 bg-light border-0" required>
                    </div>

                    <div>
                        <label class="form-label small text-muted fw-bold">EMAIL</label>
                        <input type="email" name="email" id="userEmail" class="form-control rounded-3 bg-light border-0" required>
                    </div>

                    <div>
                        <label class="form-label small text-muted fw-bold">RÔLE</label>
                        <select name="role" id="userRole" class="form-select rounded-3 bg-light border-0">
                            <option value="reclamant">Réclamant</option>
                            <option value="gestionnaire">Gestionnaire</option>
                            <option value="admin">Administrateur</option>
                        </select>
                    </div>

                    <div>
                        <label class="form-label small text-muted fw-bold">MOT DE PASSE <span id="passHint" class="fw-normal text-muted">(Optionnel si modif)</span></label>
                        <input type="password" name="password" id="userPass" class="form-control rounded-3 bg-light border-0" placeholder="••••••••">
                    </div>

                    <div class="d-grid mt-2">
                        <button type="submit" class="btn btn-primary rounded-pill py-2 fw-bold">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
@keyframes slideUp {
    from { transform: translateY(20px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}
.modal-overlay { background: rgba(0,0,0,0.4); }
</style>

<script>
function openModal(user = null) {
    const modal = document.getElementById('userModal');
    const form = document.getElementById('userForm');
    const title = document.getElementById('modalTitle');
    const hint = document.getElementById('passHint');

    if (user) {
        // Edit Mode
        title.innerText = 'Modifier Utilisateur';
        document.getElementById('userId').value = user.id;
        document.getElementById('userNom').value = user.nom;
        document.getElementById('userEmail').value = user.email;
        document.getElementById('userRole').value = user.role;
        document.getElementById('userPass').required = false; // Optional pw on edit
        hint.style.display = 'inline';
    } else {
        // Create Mode
        title.innerText = 'Nouvel Utilisateur';
        form.reset();
        document.getElementById('userId').value = '';
        document.getElementById('userRole').value = 'reclamant';
        document.getElementById('userPass').required = true;
        hint.style.display = 'none';
    }
    
    modal.style.display = 'block';
}

function closeModal() {
    document.getElementById('userModal').style.display = 'none';
}

// Close on outside click
window.onclick = function(event) {
    const modal = document.getElementById('userModal');
    if (event.target == modal) {
        closeModal();
    }
}

// Filters logic
let currentRole = 'all';

function filterRole(role, btn) {
    currentRole = role;
    
    // Update active button
    const buttons = btn.parentElement.querySelectorAll('button');
    buttons.forEach(b => b.classList.remove('active', 'btn-primary', 'text-white'));
    buttons.forEach(b => b.classList.add('btn-light', 'text-dark'));
    
    btn.classList.remove('btn-light', 'text-dark');
    btn.classList.add('active', 'btn-primary', 'text-white'); // Highlight style

    filterUsers();
}

function filterUsers() {
    const search = document.getElementById('userSearch').value.toLowerCase();
    const date = document.getElementById('dateFilter').value;
    const rows = document.querySelectorAll('.user-row');

    rows.forEach(row => {
        const rRole = row.getAttribute('data-role');
        const rName = row.getAttribute('data-name');
        const rEmail = row.getAttribute('data-email');
        const rDate = row.getAttribute('data-date');

        let show = true;

        // Role
        if (currentRole !== 'all' && rRole !== currentRole) show = false;

        // Search
        if (search && !rName.includes(search) && !rEmail.includes(search)) show = false;

        // Date
        if (date && rDate !== date) show = false;

        row.style.display = show ? '' : 'none';
    });
}
</script>
